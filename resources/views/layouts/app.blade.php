<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.ico') }}">
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('style')
    <title>@yield('title', 'MangoMap')</title>
</head>
<body class="@yield('bodyClass')" data-session-status-url="{{ route('account.session-status') }}">
    
    <div
        id="page-loader"
        class="page-loader"
    >
        <div class="page-loader-content">

            <strong class="page-loader-brand">MangoMap</strong>

            <div class="page-loader-spinner"></div>

            <div class="page-loader-text" id="page-loader-status">
                Loading...
            </div>

            <div class="page-loader-error" id="page-loader-error" aria-live="assertive">
                <strong>Something went wrong.</strong>
                <span>MangoMap could not finish loading.</span>
            </div>

            <div class="page-loader-actions">
                <button type="button" class="btn btn-success" id="page-loader-retry">Try Again</button>
                <button type="button" class="btn btn-outline-secondary" id="page-loader-dismiss">Continue to Website</button>
            </div>

        </div>
    </div>

    <script src="{{ asset('js/page-loader.js') }}"></script>

    <aside id="sidebar">

        <div class="sidebar-header">
            <a
                href="{{ route('profile') }}"
                class="sidebar-profile-link {{ request()->routeIs('profile', 'password.change') ? 'active' : '' }}"
                aria-label="View profile"
            >
                <span class="sidebar-profile-avatar" aria-hidden="true">
                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                </span>
                <span class="sidebar-profile-info">
                    <span class="sidebar-profile-name">{{ auth()->user()->username }}</span>
                    <span class="sidebar-profile-role">{{ auth()->user()->role }}</span>
                </span>
                <span class="material-icons sidebar-profile-open" aria-hidden="true">open_in_new</span>
            </a>
        </div>

        <nav class="sidebar-menu">
            <!-- -->
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="material-icons">dashboard</span>
                <span class="menu-text show-expanded">Dashboard</span>
            </a>

            <a href="{{ route('map.index') }}" class="{{ request()->routeIs('map.*') ? 'active' : '' }}">
                <span class="material-icons">map</span>
                <span class="menu-text show-expanded">Map</span>
            </a>

            <a href="{{ route('lots.index') }}" class="{{ request()->routeIs('lots.*') ? 'active' : '' }}">
                <span class="material-icons">park</span>
                <span class="menu-text show-expanded">Lots</span>
            </a>

            <a href="{{ route('activities.index') }}" class="{{ request()->routeIs('activities.*') ? 'active' : '' }}">
                <span class="material-icons">event</span>
                <span class="menu-text show-expanded">Activities</span>
            </a>

            <a href="{{ route('users.index')}}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="material-icons">group</span>
                <span class="menu-text show-expanded">Users</span>
            </a>

        </nav>

        <div class="sidebar-footer">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="sidebar-menu-item logout-btn">

                    <span class="material-icons">logout</span>

                    <span class="menu-text show-expanded">
                        Logout
                    </span>

                </button>

            </form>

        </div>

    </aside>

    <main>

        @yield('content')

    </main>
<script>
    window.usersIndexUrl = "{{ route('users.index') }}";

    window.successMessage =
        @json(session('success'));

    window.errorMessage =
        @json($errors->first());

    window.temporaryPassword =
        @json(session('temporary_password'));

    window.temporaryPasswordUsername =
        @json(session('temporary_password_username'));

    window.temporaryPasswordEmail =
        @json(session('temporary_password_email'));
</script>
@stack('scripts')
</body>
</html>
