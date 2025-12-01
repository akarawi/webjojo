@vite(['resources/css/navigation.css'])

<nav class="navbar">
    <div class="navbar-left">
        <a href="{{ route('dashboard') }}" class="logo">Plant</a>
        <button class="sidebar-toggle" style="font-size:24px; cursor:pointer;">&#9776;</button>
    </div>
    <div class="navbar-right">
        @guest
            <a href="{{ route('login') }}" class="btn">Login</a>
        @else
            <span class="username" style="margin-right:10px;">{{ Auth::user()->username }}</span>
            <form action="{{ route('logout') }}" method="POST" class="logout-form" style="display:inline;">
                @csrf
                <button type="submit" class="btn">Logout</button>
            </form>
        @endguest
    </div>
</nav>
