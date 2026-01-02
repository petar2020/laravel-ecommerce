# Laravel Ecommerce Demo

A portfolio-ready ecommerce demo built with Laravel. It showcases a realistic shopping flow with authentication, product catalog, cart, checkout, mock payment confirmation, and order tracking.

## Key features
- **Authentication & profiles** powered by Laravel Breeze.
- **Product catalog** with prices stored in cents for precision.
- **Cart & checkout** flow with stock-aware quantity handling.
- **Order lifecycle** including pending, paid, and cancelled statuses (with mock payment confirmation).
- **User dashboard** summarizing cart, recent orders, and paid revenue.
- **Polished UI** using Blade and Tailwind CSS components.

## Tech stack
- Laravel 11
- Blade & Tailwind CSS
- Laravel Breeze authentication scaffolding
- MySQL (or SQLite for quick local runs)
- Vite for asset bundling

## Local setup
1. Install PHP, Composer, Node.js, and a database (MySQL or SQLite).
2. Clone the repo and install dependencies:
   ```bash
   composer install
   npm install
   ```
3. Copy the environment file and generate an app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configure your database in `.env`, then run migrations and seed demo data:
   ```bash
   php artisan migrate --seed
   ```
5. Build frontend assets (or run Vite in dev mode):
   ```bash
   npm run build
   # or
   npm run dev
   ```
6. Start the application:
   ```bash
   php artisan serve
   ```
7. Visit `http://localhost:8000`, register a user, and start shopping.

## Demo flow
1. Browse products and add items to the cart.
2. Proceed to checkout to create a **pending** order.
3. Confirm payment (mock step) to mark the order as **paid** and reduce stock.
4. View order details and track status from the Orders page or dashboard.

## Notes
- Prices are stored as integer cents to avoid floating-point rounding issues.
- The payment confirmation step is mocked—no external gateways or real charges.

## Suggested screenshots (optional)
- Product catalog
- Cart and checkout summary
- Payment confirmation screen
- Orders list and order detail view

## License
MIT
