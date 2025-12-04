<nav class="bg-white shadow p-4 mb-6">
    <div class="container mx-auto flex justify-between items-center">
        <a href="{{ route('user.packages') }}" class="text-xl font-bold">mijnpakketten</a>
        <div>
            <span>{{ Auth::user()->name }}</span>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="ml-4 text-red-600">Logout</a>
        </div>
    </div>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
