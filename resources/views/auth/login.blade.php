@extends('auth.layout')

@section('title', 'Login')

@section('content')
    <h2>Selamat datang</h2>
    <p class="subtitle">Masuk ke akun perpustakaanmu.</p>

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <p class="auth-link">
        Belum memiliki akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
@endsection