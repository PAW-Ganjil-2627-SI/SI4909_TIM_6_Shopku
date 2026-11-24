
@extends('layouts.app')

@section('title', 'Daftar - ShopKu')

@section('content')

<div class="login-page">

    <div class="login-card">

        <h2>Buat akun ShopKu</h2>

        <p class="login-description">
            Daftar sekarang dan mulai temukan barang favoritmu!
        </p>

        @if ($errors->any())
            <div class="login-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="login-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">

            @csrf

            {{-- NAMA LENGKAP --}}
            <div class="login-input-group">

                <label for="name">Nama lengkap</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                    autofocus
                >

            </div>

            {{-- EMAIL --}}
            <div class="login-input-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                >

            </div>

            {{-- PASSWORD --}}
            <div class="login-input-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    required
                >

            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="login-input-group">

                <label for="password_confirmation">
                    Konfirmasi password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password"
                    autocomplete="new-password"
                    required
                >

            </div>

            <button type="submit" class="login-submit-button">
                Daftar
            </button>

        </form>

        <p class="login-footer">
            Sudah punya akun?
            <a href="{{ route('admin.login') }}">
                Masuk sekarang
            </a>
        </p>

    </div>

</div>

@endsection
