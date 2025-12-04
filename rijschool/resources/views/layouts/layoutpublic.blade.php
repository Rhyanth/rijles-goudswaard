<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://kit-pro.fontawesome.com/releases/v6.1.2/css/pro.min.css">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <title>Laravel lessenserie</title>

</head>
<body>
<!-- Navbar -->
<nav class="flex items-center justify-between px-8 py-4 bg-white shadow">
    <div class="flex items-center space-x-4">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('img/Logo-Rijschool-Goudswaard-Wit.png') }}" alt="Rijschool Goudswaard" class="h-10 hover:opacity-80 transition-opacity cursor-pointer">
        </a>
    </div>

    <div class="flex items-center space-x-6 text-sm font-medium">
        <a href="{{ route('home') }}" class="hover:text-blue-700">Home</a>
        <a href="{{ route('about') }}" class="hover:text-blue-700">Over Ons</a>
        <a href="{{ route('tarieven') }}" class="hover:text-blue-700">Tarieven</a>
<<<<<<< HEAD
=======
        <a href="{{ route('tarieven') }}" class="hover:text-blue-700">Tarieven*</a>
>>>>>>> 14417e9509b30b4f92bdc0ac7cb9e96413493ddc
        <a href="{{ route('contact') }}" class="hover:text-blue-700">Contact</a>




    @guest
            <!-- Dit deel wordt ALLEEN getoond als je NIET bent ingelogd -->

            <!-- Winkelmandje Link met Badge -->
            <a href="{{ route('cart.show') }}" class="relative inline-flex items-center text-gray-700 hover:text-teal-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                @php
                    $cartCount = count(session()->get('cart', []));
                @endphp
                @if($cartCount > 0)
                    <span class="absolute -top-2 -right-2 bg-teal-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('register') }}" class="border border-blue-600 text-blue-600 px-4 py-1 rounded hover:bg-blue-600 hover:text-white transition">Register</a>
            <a href="{{ route('login') }}" class="border border-blue-600 text-blue-600 px-4 py-1 rounded hover:bg-blue-600 hover:text-white transition">Login</a>
        @else
            <!-- Dit deel wordt ALLEEN getoond als je WEL bent ingelogd -->

            <!-- User Dropdown Menu -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                    <div class="w-8 h-8 overflow-hidden rounded-full">
                        <img class="w-full h-full object-cover" src="{{ asset('img/user.svg') }}">
                    </div>
                    <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="open"
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                            <i class="fad fa-user-edit text-xs mr-2"></i>
                            Profiel Bewerken
                        </a>

                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                                <i class="fad fa-tachometer-alt text-xs mr-2"></i>
                                Admin Dashboard
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}"
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                                <i class="fad fa-home text-xs mr-2"></i>
                                Mijn Dashboard
                            </a>
                        @endif

                        <hr class="my-1">

                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                            <i class="fad fa-user-times text-xs mr-2"></i>
                            Uitloggen
                        </a>

                        <form id="logout-form-navbar" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        @endguest
    </div>
</nav>


<!-- Main content -->
<main class="min-h-screen">
    @yield('content')
</main>

<!-- footer -->
<!-- Footer -->
<footer class="bg-white border-t py-4 text-center text-sm text-gray-500">
    &copy; {{ date('Y') }} Rijschool Goudswaard. All rights reserved.
</footer>
<!-- /footer -->


</body>
</html>
