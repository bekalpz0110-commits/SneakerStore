<nav x-data="{ open: false }" class="bg-black border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-white font-bold text-xl tracking-tighter">
                        Sneaker<span class="text-orange-600">Store</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="text-gray-300 hover:text-white">
                        {{ __('Inicio') }}
                    </x-nav-link>

                    <x-nav-link :href="route('sneakers.category', 'Hombres')" :active="request()->is('sneakers/category/Hombres')" class="text-gray-300 hover:text-white">
                        {{ __('Hombres') }}
                    </x-nav-link>

                    <x-nav-link :href="route('sneakers.category', 'Mujeres')" :active="request()->is('sneakers/category/Mujeres')" class="text-gray-300 hover:text-white">
                        {{ __('Mujeres') }}
                    </x-nav-link>

                    <x-nav-link :href="route('sneakers.category', 'Niños')" :active="request()->is('sneakers/category/Niños')" class="text-gray-300 hover:text-white">
                        {{ __('Niños') }}
                    </x-nav-link>

                    @auth
                        @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('sneakers.create')" :active="request()->routeIs('sneakers.create')" class="text-orange-500 font-bold">
                            {{ __('+ AGREGAR') }}
                        </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                {{-- Icono del carrito (visible para todos) --}}
                <a href="{{ route('cart.index') }}" class="relative flex items-center text-gray-300 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm7 0a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                    @php $cartCount = collect(session('cart', []))->sum('cantidad'); @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-2 -right-2 bg-orange-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-300 bg-black hover:text-white focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')" class="bg-gray-900 text-gray-200 hover:bg-gray-800">
                                {{ __('Perfil') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();" class="bg-gray-900 text-gray-200 hover:bg-gray-800">
                                    {{ __('Cerrar Sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white underline">Log in</a>
                        <a href="{{ route('register') }}" class="text-sm text-gray-300 hover:text-white underline">Register</a>
                    </div>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-300 hover:bg-gray-900 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-black border-t border-gray-800">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" class="text-gray-300">
                {{ __('Inicio') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('sneakers.category', 'Hombres')" :active="request()->is('sneakers/category/Hombres')" class="text-gray-300">
                Hombres
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('sneakers.category', 'Mujeres')" :active="request()->is('sneakers/category/Mujeres')" class="text-gray-300">
                Mujeres
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('sneakers.category', 'Niños')" :active="request()->is('sneakers/category/Niños')" class="text-gray-300">
                Niños
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('cart.index')" class="text-gray-300">
                Carrito ({{ collect(session('cart', []))->sum('cantidad') }})
            </x-responsive-nav-link>
        </div>
    </div>
</nav>