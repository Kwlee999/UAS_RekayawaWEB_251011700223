<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }} - UAS Rekayasa Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        body { background-color: #f4f6fb; }
        .card-aplikasi img.card-img-top { height: 180px; object-fit: cover; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                 Data Aplikasi Mobile
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic" aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('aplikasi.index', 'aplikasi.show') ? 'active' : '' }}" href="{{ route('aplikasi.index') }}">Aplikasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact', 'contact.store') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                    </li>
                </ul>
                @auth
                    <span class="navbar-text text-white me-3">
                        {{ auth()->user()->username ?? auth()->user()->name }}
                    </span>
                    <a class="btn btn-light btn-sm me-2" href="{{ route('aplikasi-mobile.index') }}">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="btn btn-light btn-sm" href="{{ route('login') }}">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="py-4 mt-5 border-top bg-white">
        <div class="container text-center text-muted small">
            UAS Rekayasa Web &mdash; Data Aplikasi Mobile &mdash; NIM 251011700223 &copy; {{ date('Y') }}
            <div class="mt-2">
                <a href="{{ route('home') }}" class="text-decoration-none me-3">Beranda</a>
                <a href="{{ route('aplikasi.index') }}" class="text-decoration-none me-3">Aplikasi</a>
                <a href="{{ route('about') }}" class="text-decoration-none me-3">Tentang Kami</a>
                <a href="{{ route('contact') }}" class="text-decoration-none">Kontak</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
