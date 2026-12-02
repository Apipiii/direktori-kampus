<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Direktori Kampus') — RuangKampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/direktori.css') }}">
</head>

<body>
    <header class="topbar">
        <div class="container nav-wrap">
            <a href="{{ route('direktori.index') }}" class="brand">
                <span class="brand-mark">R</span>
                <span>ruang<span class="brand-light">kampus</span></span>
            </a>
            <nav>
                <a href="{{ route('direktori.index') }}">Direktori</a>

                @auth
                @if(auth()->user()->is_admin)
                <a href="{{ route('admin.ruang.index') }}">
                    Dashboard Admin
                </a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="nav-logout">
                        Logout
                    </button>
                </form>
                @endif
                @else
                <a href="{{ route('login') }}">Login Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <span>RuangKampus</span>
            <span>Informasi ruang dan fasilitas kampus</span>
        </div>
    </footer>
    <script src="{{ asset('js/direktori.js') }}" defer></script>
</body>

</html>