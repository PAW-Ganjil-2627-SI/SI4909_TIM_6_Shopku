@extends('layouts.app')

@section('title', 'Masuk - ShopKu')

@section('content')

<div class="login-page">

    <div class="login-card">

        <h2>Selamat datang kembali!</h2>

        <p class="login-description">
            Masuk ke akun ShopKu kamu untuk mulai berbelanja.
        </p>

        @if ($errors->any())
            <div class="login-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">

            @csrf

            <div class="login-input-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                >

            </div>

            <div class="login-input-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit" class="login-submit-button">
                Masuk
            </button>

        </form>

        <p class="login-footer">
            Belum punya akun?
            <a href="{{ url('/register') }}">
                Daftar sekarang
            </a>
        </p>

    </div>

</div>

@endsection
