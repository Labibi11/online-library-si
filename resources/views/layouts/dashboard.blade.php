<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Online Library SI</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <header class="topbar">
        <span class="brand">Online Library SI</span>

        <div class="user-box">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <span class="badge">{{ auth()->user()->role }}</span>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.categories.index') }}">
                    Manajemen Kategori
                </a>
            @endif

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>

</body>
</html>