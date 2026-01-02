<nav x-data="{ scrolled: false }"
     @scroll.window="scrolled = window.scrollY > 10"
     :class="scrolled ? 'bg-white/80 backdrop-blur border-b' : 'bg-white'"
     class="sticky top-0 z-40 transition-all">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- LEFT --}}
            <div class="flex items-center gap-8">
                {{-- Logo --}}
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2 font-semibold text-gray-900">
                    <div class="w-8 h-8 rounded-lg bg-gray-900 text-black flex items-center justify-center">
                        <x-application-logo class="w-5 h-5 fill-white"/>
                    </div>
                    <span class="hidden sm:inline">Laravel Shop</span>
                </a>

                {{-- Nav --}}
                <div class="hidden md:flex items-center gap-1">
                    @php
                        $links = [
                            ['route' => 'dashboard', 'label' => 'Dashboard'],
                            ['route' => 'products.index', 'label' => 'Products'],
                            ['route' => 'orders.index', 'label' => 'Orders'],
                            ['route' => 'cart.index', 'label' => 'Cart'],
                        ];
                    @endphp

                    @foreach($links as $link)
                        <a href="{{ route($link['route']) }}"
                           class="px-4 py-2 rounded-lg text-sm font-medium transition
                           {{ request()->routeIs($link['route'].'*')
                                ? 'bg-gray-900 text-black'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="flex items-center gap-4">

                {{-- Cart badge --}}
                <x-cart-badge :count="$cartItemCount ?? 0" class="hidden sm:inline-flex"/>

                {{-- User --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 rounded-lg border px-3 py-2
                                       text-sm font-medium text-gray-700 hover:bg-gray-50">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link href="#"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Log out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
