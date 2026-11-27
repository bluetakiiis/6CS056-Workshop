<nav class="navbar">
    <div class="container navbar-content">
        <a href="{{ url('/') }}" class="navbar-brand">
            Training Institute
        </a>

        <div class="navbar-links">
            @guest
                <a
                    href="{{ route('register') }}"
                    class="{{ request()->routeIs('register') ? 'active' : '' }}"
                >
                    Register
                </a>

                <a
                    href="{{ route('login') }}"
                    class="{{ request()->routeIs('login') ? 'active' : '' }}"
                >
                    Login
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
                >
                    Courses
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
                >
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>