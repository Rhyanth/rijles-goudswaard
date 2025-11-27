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
    <!-- end script -->
    <title>Laravel lessenserie</title>
</head>
<body class="bg-gray-100">


<!-- start navbar -->
<div class="md:fixed md:w-full md:top-0 md:z-20 flex flex-row flex-wrap items-center bg-white p-6 border-b border-gray-300">

    <!-- logo -->
    <div class="flex-none w-56 flex flex-row items-center">
        <img src="{{ asset('img/Logo-Rijschool-Goudswaard-Wit.png') }}" class="w-10 flex-none">
        <strong class="capitalize ml-1 flex-1">Rijschool</strong>

        <button id="sliderBtn" class="flex-none text-right text-gray-900 hidden md:block">
            <i class="fad fa-list-ul"></i>
        </button>
    </div>
    <!-- end logo -->

    <!-- navbar content toggle -->
    <button id="navbarToggle" class="hidden md:block md:fixed right-0 mr-6">
        <i class="fad fa-chevron-double-down"></i>
    </button>
    <!-- end navbar content toggle -->

    <!-- navbar content -->
    <div id="navbar" class="animated md:hidden md:fixed md:top-0 md:w-full md:left-0 md:mt-16 md:border-t md:border-b md:border-gray-200 md:p-10 md:bg-white flex-1 pl-3 flex flex-row flex-wrap justify-between items-center md:flex-col md:items-center">
        <!-- left -->
        <div class="text-gray-600 md:w-full md:flex md:flex-row md:justify-evenly md:pb-10 md:mb-10 md:border-b md:border-gray-200">
        </div>
        <!-- end left -->

        <!-- right -->
        <div class="flex flex-row-reverse items-center">
            @guest
                <div class="w-8 h-8 overflow-hidden rounded-full">
                    <img class="w-full h-full object-cover" src="{{ asset('img/user.svg') }}" >
                </div>
                <div class="ml-2 capitalize flex pr-3">
                    <h1 class="text-sm text-gray-800 font-semibold m-0 p-0 leading-none">Guest</h1>
                </div>
            @else
                <!-- user -->
                <div class="dropdown relative md:static">

                    <button class="menu-btn focus:outline-none focus:shadow-outline flex flex-wrap items-center">
                        <div class="w-8 h-8 overflow-hidden rounded-full">
                            <img class="w-full h-full object-cover" src="{{ asset('img/user.svg') }}" >
                        </div>

                        <div class="ml-2 capitalize flex ">
                            <h1 class="text-sm text-gray-800 font-semibold m-0 p-0 leading-none">{{ Auth::user()->name }}</h1>
                            <i class="fad fa-chevron-down ml-2 text-xs leading-none"></i>
                        </div>
                    </button>
                    <button class="hidden fixed top-0 left-0 z-10 w-full h-full menu-overflow"></button>

                    <!-- DEZE DIV ONTBREEKT BIJ JOU! -->
                    <div class="text-gray-500 menu hidden md:mt-10 md:w-full rounded bg-white shadow-md absolute z-20 right-0 w-40 mt-5 py-2 animated faster">
                        <a href="{{ route('profile.edit') }}" class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out">
                            <i class="fad fa-user-edit text-xs mr-1"></i>
                            edit my profile
                        </a>
                        <a href="#" class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out">
                            <i class="fad fa-inbox-in text-xs mr-1"></i>
                            my inbox
                        </a>
                        <a href="#" class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out">
                            <i class="fad fa-badge-check text-xs mr-1"></i>
                            tasks
                        </a>
                        <a href="#" class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out">
                            <i class="fad fa-comment-alt-dots text-xs mr-1"></i>
                            chats
                        </a>
                        <hr>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="px-4 py-2 block capitalize font-medium text-sm tracking-wide bg-white hover:bg-gray-200 hover:text-gray-900 transition-all duration-300 ease-in-out">
                            <i class="fad fa-user-times text-xs mr-1"></i>
                            log out
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div> <!-- SLUIT TAG HIER -->
                </div>
            @endguest
            <!-- end user -->

        </div>
        <!-- end right -->
    </div>
    <!-- end navbar content -->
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
        @yield('content')

    </div>
    <!-- end content -->
</div>
<!-- end wrapper -->
</body>
</html>

