<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function index(): View
    {
        $cart = auth()->user()->cart?->load('items.product');

        return view('cart.index', compact('cart'));
    }

    public function store(StoreCartItemRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        try {
            $result = $this->cartService->addProduct(
                auth()->id(),
                $product,
                (int) $request->input('quantity')
            );

            $message = $result['wasClamped']
                ? "Added to cart, but limited to {$result['quantity']} due to stock."
                : 'Added to cart.';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'quantity' => $result['quantity'],
                ]);
            }

            return back()->with('success', $message);
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'errors'  => ['cart' => [$e->getMessage()]],
                ], 422);
            }

            return back()->withErrors(['cart' => $e->getMessage()]);
        }
    }

    protected function respondWithCartError(UpdateCartItemRequest $request, string $message, int $status = 400): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'errors' => ['cart' => [$message]]], $status);
        }

        return back()->withErrors(['cart' => $message]);
    }

    public function update(UpdateCartItemRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        $cart = auth()->user()->cart?->load('items.product');

        if (! $cart) {
            return $this->respondWithCartError($request, 'Cart not found.', 404);
        }

        if (! $cart->items->firstWhere('product_id', $product->id)) {
            return $this->respondWithCartError($request, 'This product is not in your cart.', 404);
        }

        try {
            $result = $this->cartService->updateQuantity(
                auth()->id(),
                $product,
                (int) $request->input('quantity')
            );

            if (! $result) {
                return $this->respondWithCartError($request, 'Unable to update this cart item.');
            }

            $cart->refresh()->load('items.product');

            $lineItem = $cart->items->firstWhere('product_id', $product->id);
            $lineTotal = $lineItem ? $lineItem->quantity * $lineItem->product->price : 0;
            $cartTotal = $cart->items->sum(fn ($item) => $item->quantity * $item->product->price);

            $message = $result['quantity'] === 0
                ? 'Item removed from your cart.'
                : ($result['wasClamped'] ?? false
                    ? "Quantity adjusted to available stock ({$result['quantity']})."
                    : 'Quantity updated.');

            if ($request->expectsJson()) {
                return response()->json([
                    'message'     => $message,
                    'quantity'    => $result['quantity'],
                    'line_total'  => $lineTotal,
                    'cart_total'  => $cartTotal,
                    'removed'     => $result['removed'] ?? false,
                ]);
            }

            return back()->with('success', $message);
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'errors'  => ['cart' => [$e->getMessage()]],
                ], 422);
            }

            return back()->withErrors(['cart' => $e->getMessage()]);
        }
    }

    public function destroy(Product $product): RedirectResponse|JsonResponse
    {
        $cart = auth()->user()->cart;

        if (! $cart || ! $cart->items()->where('product_id', $product->id)->exists()) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'This product is not in your cart.',
                    'errors'  => ['cart' => ['This product is not in your cart.']],
                ], 404);
            }

            return back()->withErrors(['cart' => 'This product is not in your cart.']);
        }

        $this->cartService->removeProduct(auth()->id(), $product);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Item removed from your cart.']);
        }

        return back()->with('success', 'Item removed from your cart.');
    }
}
