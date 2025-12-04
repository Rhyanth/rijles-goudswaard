<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="{{ asset('img/fav.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://kit-pro.fontawesome.com/releases/v5.12.1/css/pro.min.css">
    <!-- script -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts" defer></script>
    <script src="{{ asset('js/scripts.js') }}" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>>
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <!-- end script -->
    <title>Laravel lessenserie</title>
</head>
<body class="bg-gray-100">


<!-- start navbar -->
<div class="md:fixed md:w-full md:top-0 md:z-20 flex flex-row flex-wrap items-center bg-white p-6 border-b border-gray-300">

    <!-- logo -->
    <div class="flex-none w-56 flex flex-row items-center">
        <img src="{{ asset('img/Logo-Rijschool-Goudswaard-Wit.png') }}" class="w-10 flex-none">
        <strong class="capitalize ml-1 flex-1"></strong>

    </div>
    <!-- end logo -->
    <!-- Desktop User Dropdown (alleen zichtbaar op desktop) -->
    <div class="flex-1"></div> <!-- spacer om de dropdown naar rechts te duwen -->

    <div class="hidden md:block relative" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center focus:outline-none">
            <div class="w-8 h-8 overflow-hidden rounded-full">
                <img class="w-full h-full object-cover" src="{{ asset('img/user.svg') }}">
            </div>
            <div class="ml-2">
                <h1 class="text-sm text-gray-800 font-semibold">{{ Auth::user()->name ?? 'Guest' }}</h1>
            </div>
            <i class="fad fa-chevron-down ml-2 text-xs"></i>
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
                @auth
                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                        <i class="fad fa-user-edit text-xs mr-2"></i>
                        Profiel Bewerken
                    </a>

                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                        <i class="fad fa-tachometer-alt text-xs mr-2"></i>
                        Admin Dashboard
                    </a>

                    <hr class="my-1">

                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form-desktop').submit();"
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                        <i class="fad fa-user-times text-xs mr-2"></i>
                        Uitloggen
                    </a>

                    <form id="logout-form-desktop" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
    <!-- End Desktop User Dropdown -->

</div>
<!-- end navbar -->
<!-- strat wrapper -->
<div class="h-screen flex flex-row flex-wrap">
    <!-- start sidebar -->
    <div id="sideBar" class="relative flex flex-col flex-wrap bg-white border-r border-gray-300 p-6 flex-none w-64 md:-ml-64 md:fixed md:top-0 md:z-30 md:h-screen md:shadow-xl animated faster">
        <!-- sidebar content -->
        <div class="flex flex-col">
            <!-- sidebar toggle -->
            <div class="text-right hidden md:block mb-4">
                <button id="sideBarHideBtn">
                    <i class="fad fa-times-circle"></i>
                </button>
            </div>
            <!-- end sidebar toggle -->
            @guest
                <!-- links for guests only -->
                <p class="uppercase text-xs text-gray-600 mb-4 tracking-wider">Guest</p>
                <a href="{{ route('login') }}" class="mb-3 capitalize font-medium text-sm hover:text-teal-600
                    transition ease-in-out duration-500">{{ __('Login') }}</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="mb-3 capitalize font-medium text-sm hover:text-teal-600
                    transition ease-in-out duration-500">{{ __('Register') }}</a>
                @endif
            @else

                <!-- links for sales & admins -->
                <p class="uppercase text-xs text-gray-600 mb-4 tracking-wider">Admin</p>
                <a href="{{ route('admin.routes.index') }}" class="mb-3 capitalize font-medium text-sm hover:text-teal-600
                    transition ease-in-out duration-500">Route admin</a>
{{--                <a href="{{ route('admin.pakketten.index') }}" class="mb-3 capitalize font-medium text-sm hover:text-teal-600 transition ease-in-out--}}
{{--                    duration-500">Pakketten admin</a>--}}


                <!-- links for logedin users -->
            @endguest
            <!-- links for every user -->
            <p class="uppercase text-xs text-gray-600 mb-4 mt-4 tracking-wider">Public</p>
            <a href="" class="mb-3 capitalize font-medium text-sm
                hover:text-teal-600 transition ease-in-out duration-500">Link1</a>
            <a href="#" class="mb-3 capitalize font-medium text-sm hover:text-teal-600 transition
                ease-in-out duration-500">Link2</a>
        </div>
        <!-- end sidebar content -->
    </div>
    <!-- end sidbar -->

    <!-- start content -->
    <div class="bg-gray-100 flex-1 p-6 md:mt-16">

        @yield('topmenu')
        @yield('breadcrumb')
        @yield('content')

    </div>
    <!-- end content -->
</div>
<!-- end wrapper -->
</body>
</html>

