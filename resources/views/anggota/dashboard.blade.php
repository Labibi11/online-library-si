
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Anggota</title>
</head>
<body>

    <h1>Dashboard Anggota</h1>

    <h3>Selamat datang, {{ auth()->user()->name }}</h3>

    <p>Anda login sebagai Anggota Perpustakaan.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
