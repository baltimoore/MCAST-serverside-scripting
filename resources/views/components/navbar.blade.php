<header id="topnav">
    <nav class="container">
        <!-- Logo and Brand -->
        <a class="logo" href="{{ route('index') }}">
            <img src="{{ asset('branding/logo.png') }}" alt="Logo">
            <span>
                <span class="transition-colors">Kind</span><span class="transition-colors">Bahn</span>
            </span>
        </a>

        <!-- Navigation Links -->
        <div class="links">
            <a href="{{ route('boards.index') }}" class="transition-colors">
                My Boards
            </a>
        </div>
    </nav>
</header>
