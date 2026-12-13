<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Klinik Rawat Jalan</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <div class="brand-mark">KR</div>
        <div>
            <h1>Sistem Informasi Klinik Rawat Jalan</h1>
            <p>Manajemen operasional klinik dalam satu website</p>
        </div>
    </div>
</header>

<nav class="navbar" aria-label="Navigasi utama">
    <div class="nav-inner">
        @auth
            <div class="nav-links">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="{{ request()->routeIs('ruangan.*') ? 'active' : '' }}" href="{{ route('ruangan.index') }}">Ruangan</a>
                <a class="{{ request()->routeIs('dokter.*') ? 'active' : '' }}" href="{{ route('dokter.index') }}">Dokter</a>
                <a class="{{ request()->routeIs('pasien.*') ? 'active' : '' }}" href="{{ route('pasien.index') }}">Pasien</a>
                <a class="{{ request()->routeIs('obat.*') ? 'active' : '' }}" href="{{ route('obat.index') }}">Obat</a>
            </div>
            <div class="nav-account">
                <span class="user-info">{{ Auth::user()->name }}</span>
                <span class="role-badge">{{ ucfirst(Auth::user()->role) }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-small">Logout</button>
                </form>
            </div>
        @else
            <div class="nav-links"><a href="{{ route('login') }}">Login</a></div>
        @endauth
    </div>
</nav>

<main class="page-container">
    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error" role="alert">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error" role="alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
    @yield('isi')
</main>

<footer class="site-footer">&copy; {{ date('Y') }} Sistem Informasi Klinik Rawat Jalan</footer>
</body>
</html>
