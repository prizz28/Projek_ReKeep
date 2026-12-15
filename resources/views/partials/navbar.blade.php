@php
    $homeUrl = auth()->check()
        ? (auth()->user()->role === 'admin'
            ? route('admin.dashboard')
            : route('user.dashboard'))
        : url('/');
@endphp

<header class="navbar">
    <div class="container nav-content">

        <a href="{{ $homeUrl }}" class="logo">
            <span class="logo-icon">♻</span>
            ReKeep
        </a>

        <nav class="nav-menu">

            {{-- BERANDA --}}
            @auth
                <a href="{{ $homeUrl }}"
                   class="{{ request()->routeIs('admin.dashboard', 'user.dashboard') ? 'active' : '' }}">
                    Beranda
                </a>
            @else
                <a href="/"
                   class="{{ request()->is('/') ? 'active' : '' }}">
                    Beranda
                </a>
            @endauth

            {{-- MATERIAL --}}
            <a href="{{ route('materials.index') }}"
               class="{{ request()->routeIs('materials.*') ? 'active' : '' }}">
                Material
            </a>

            {{-- WANTED POSTS --}}
            <a href="{{ route('wanted-posts.index') }}"
               class="{{ request()->routeIs('wanted-posts.*') ? 'active' : '' }}">
                Wanted Posts
            </a>

            {{-- PERMINTAAN --}}
            @auth
                <a href="{{ route('requests.history') }}"
                   class="{{ request()->routeIs('requests.*') ? 'active' : '' }}">
                    Permintaan
                </a>

                {{-- PROFIL SAYA --}}
                <a href="{{ route('user.profile') }}"
                   class="{{ request()->routeIs('user.profile*') ? 'active' : '' }}">
                    Profil Saya
                </a>
            @endauth

            {{-- LEADERBOARD --}}
            <a href="{{ route('appreciation.leaderboard') }}"
               class="{{ request()->routeIs('appreciation.leaderboard') ? 'active' : '' }}">
                Leaderboard
            </a>

            {{-- BADGE SAYA --}}
            <a href="{{ route('appreciation.badges') }}"
               class="{{ request()->routeIs('appreciation.badges') ? 'active' : '' }}">
                Badge Saya
            </a>

        </nav>

        {{-- USER --}}
        <div class="nav-user">

            @auth
                <a href="{{ route('user.profile') }}" class="user-name profile-link">
                    {{ Auth::user()->name }}
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn-logout">
                        Logout
                    </button>
                </form>
            @endauth

        </div>

    </div>
</header>
