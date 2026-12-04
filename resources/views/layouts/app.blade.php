<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title')</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
  <header>
    <h1>Klinik Sehat Bersama</h1>
    <nav>
      @auth
        <a href="{{ route('dokter.index') }}">Beranda</a>
        <a href="{{ route('dokter.create') }}">Tambah Dokter</a>
        <span style="margin-left:15px">
          {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
        </span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
          @csrf
          <button type="submit" style="margin-left:10px;cursor:pointer">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}">Login</a>
      @endauth
    </nav>
  </header>

  <main>
    @if (session('success'))
      <p style="color:#266535;font-weight:bold">{{ session('success') }}</p>
    @endif
    @if ($errors->any())
      <ul style="color:#b00020">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    @endif

    @yield('content')
  </main>

  <footer>
    <h3>Identitas Pengerjaan Tugas</h3>
    <p>
      Nama: Nebi Rayyan Ziyad<br>
      NIM: 102022500037<br>
      Kelas: SI-49-07<br>
      Kelompok: 2<br>
      Modul: Modul Dokter &amp; Medis - Individu B
    </p>
  </footer>
</body>
</html>
