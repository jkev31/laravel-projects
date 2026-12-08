<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Laravel')</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f4f6f9; }
        .navbar { background: #1e293b; color: white; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .nav-links { display: flex; gap: 18px; align-items: center; }
        .nav-links a { color: #cbd5e1; text-decoration: none; font-size: 15px; }
        .nav-links a.active { color: #ffffff; font-weight: bold; border-bottom: 2px solid #38bdf8; padding-bottom: 4px; }
        .user-menu { display: flex; align-items: center; gap: 14px; }
        .btn-logout { background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
        .container { max-width: 1100px; margin: 24px auto; padding: 20px; background: white; border-radius: 8px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-links">
            <strong style="margin-right: 12px;">MyApp</strong>

            @auth
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('products.index') }}"
                   class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    Produk
                </a>
                <a href="{{ route('employees.index') }}"
                   class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
                    Karyawan
                </a>
            @endauth
        </div>

        <div class="user-menu">
            @auth
                <span>Halo, <strong>{{ auth()->user()->name }}</strong></span>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" style="color: white;">Login</a>
            @endguest
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>