<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Online Library SI</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@php
    $role = auth()->user()->role;

    $menu = $role === 'admin'
        ? [
            ['label' => 'Dashboard',   'icon' => '🏠', 'url' => route('admin.dashboard'), 'match' => 'admin.dashboard'],
            ['label' => 'Daftar Buku', 'icon' => '📚', 'url' => url('/admin/buku'),       'match' => 'admin.books.*'],
            ['label' => 'Peminjaman',  'icon' => '🔄', 'url' => url('/admin/peminjaman'), 'match' => 'admin.loans.*'],
        ]
        : [
            ['label' => 'Dashboard',      'icon' => '🏠', 'url' => route('anggota.dashboard'), 'match' => 'anggota.dashboard'],
            ['label' => 'Katalog Buku',   'icon' => '📚', 'url' => url('/anggota/katalog'),    'match' => 'anggota.catalog.*'],
            ['label' => 'Riwayat Pinjam', 'icon' => '🕘', 'url' => url('/anggota/riwayat'),    'match' => 'anggota.history.*'],
        ];
@endphp

<header class="navbar">
    <div class="navbar-left">
        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
        <span class="brand">📖 Online Library SI</span>
    </div>

    <div class="navbar-right">
        <span class="user-name">{{ auth()->user()->name }}</span>
        <span class="badge badge-{{ $role }}">{{ $role }}</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline">Logout</button>
        </form>
    </div>
</header>

<div class="layout">
    <aside class="sidebar" id="sidebar">
        <nav>
            @foreach ($menu as $i => $item)
                <a href="{{ $item['url'] }}"
                   class="side-link {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                   style="--i: {{ $i }}">
                    <span class="side-icon">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="sidebar-overlay" id="overlay"></div>

    <main class="main">
        <div class="page">
            @yield('content')
        </div>

        <footer class="footer">
            © {{ date('Y') }} Online Library SI. Dibuat untuk tugas proyek framework.
        </footer>
    </main>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>