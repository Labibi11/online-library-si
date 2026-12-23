<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Online Library SI</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

    <div class="auth-card">

        <aside class="auth-side">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            <h1>Online Library SI</h1>
            <p>Sistem informasi perpustakaan online. Cari buku, pinjam, dan kembalikan dengan mudah.</p>
        </aside>

        <main class="auth-form">
            @yield('content')
        </main>

    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>