<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PPDB Online')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .hero { background: linear-gradient(135deg, #3b5bdb, #5f3dc4); color: #fff; }
        .card { border: 0; box-shadow: 0 2px 12px rgba(0,0,0,.06); border-radius: 14px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#3b5bdb">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">PPDB Online</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            @auth
                <span class="text-white small">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn btn-sm btn-light">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-light">Daftar Akun</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
