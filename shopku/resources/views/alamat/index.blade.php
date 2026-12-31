
@extends('layouts.app')

@section('title', 'Settings - ShopKu')

@section('content')

<div class="settings-page">

    <div class="settings-layout">

        {{-- SIDEBAR SETTINGS --}}
        <aside class="settings-sidebar">

            <h1>Settings</h1>

            <nav class="settings-nav">
                <a href="#profile" class="active">Profile details</a>
                <a href="{{ route('orders.index') }}">Pesanan Saya</a>
            </nav>

        </aside>

        {{-- MAIN SETTINGS --}}
        <main class="settings-main">

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="settings-alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- PROFILE DETAILS --}}
            <section id="profile">

                <h2 class="settings-heading">Profile details</h2>

                <p class="settings-description">
                    Manage your personal information and profile details.
                </p>

                <form action="{{ route('profil.simpan') }}" method="POST">
                    @csrf

                    <div class="settings-card">

                        {{-- FULL NAME --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Full name
                            </div>

                            <div class="settings-field">
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    placeholder="Enter your full name"
                                    value="{{ old('nama', $pelanggan->nama ?? '') }}"
                                >

                                @error('nama')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Email address
                            </div>

                            <div class="settings-field">
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="example@email.com"
                                    value="{{ old('email', $pelanggan->email ?? '') }}"
                                >

                                @error('email')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- PHONE NUMBER --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Phone number
                            </div>

                            <div class="settings-field">
                                <input
                                    type="text"
                                    id="nohp"
                                    name="nohp"
                                    placeholder="08xxxxxxxxxx"
                                    value="{{ old('nohp', $pelanggan->nohp ?? '') }}"
                                >

                                @error('nohp')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- PASSWORD --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Password
                            </div>

                            <div class="settings-field">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Enter a new password"
                                >

                                <p class="settings-hint">
                                    Leave blank if you don't want to change your password.
                                </p>

                                @error('password')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="settings-actions">
                        <button type="submit" class="settings-button">
                            Update profile
                        </button>
                    </div>

                </form>

            </section>

            {{-- SHIPPING ADDRESS --}}
            <section id="shipping" class="address-section">

                <h2 class="settings-heading">Shipping address</h2>

                <p class="settings-description">
                    Manage your delivery addresses for your purchases.
                </p>

                {{-- ADD ADDRESS FORM --}}
                <form action="{{ route('alamat.store') }}" method="POST">
                    @csrf

                    <div class="settings-card">

                        {{-- ADDRESS LABEL --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Address label
                            </div>

                            <div class="settings-field">
                                <input
                                    type="text"
                                    id="label"
                                    name="label"
                                    placeholder="Home / Office"
                                    value="{{ old('label') }}"
                                >

                                @error('label')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- RECIPIENT --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Recipient name
                            </div>

                            <div class="settings-field">
                                <input
                                    type="text"
                                    id="penerima"
                                    name="penerima"
                                    placeholder="Recipient's full name"
                                    value="{{ old('penerima') }}"
                                >

                                @error('penerima')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- FULL ADDRESS --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Full address
                            </div>

                            <div class="settings-field">
                                <textarea
                                    id="alamat_lengkap"
                                    name="alamat_lengkap"
                                    placeholder="Enter your complete delivery address"
                                >{{ old('alamat_lengkap') }}</textarea>

                                @error('alamat_lengkap')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- CITY --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                City / Regency
                            </div>

                            <div class="settings-field">
                                <input
                                    type="text"
                                    id="kota"
                                    name="kota"
                                    placeholder="Enter your city"
                                    value="{{ old('kota') }}"
                                >

                                @error('kota')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- POSTAL CODE --}}
                        <div class="settings-row">
                            <div class="settings-label">
                                Postal code
                            </div>

                            <div class="settings-field">
                                <input
                                    type="text"
                                    id="kodepos"
                                    name="kodepos"
                                    placeholder="Postal code"
                                    value="{{ old('kodepos') }}"
                                >

                                @error('kodepos')
                                    <span class="settings-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="settings-actions">
                        <button
                            type="submit"
                            class="settings-button settings-button-outline"
                        >
                            + Add new address
                        </button>
                    </div>

                </form>

                {{-- SAVED ADDRESSES --}}
                <div class="address-header">
                    <h2>Saved addresses</h2>
                </div>

                <p class="address-count">
                    {{ $daftar_alamat->count() }} saved address(es)
                </p>

                <div class="settings-card">

                    @forelse ($daftar_alamat as $alamat)

                        <div class="address-item">

                            <div class="address-top">

                                <span class="address-name">
                                    {{ $alamat->label }}
                                </span>

                                @if ($alamat->is_utama)
                                    <span class="address-badge">
                                        Default address
                                    </span>
                                @endif

                            </div>

                            <div class="address-recipient">
                                {{ $alamat->penerima }}
                            </div>

                            <p class="address-detail">
                                {{ $alamat->alamat_lengkap }}
                                <br>
                                {{ $alamat->kota }}, {{ $alamat->kodepos }}
                            </p>

                            <div class="address-actions">

                                <a
                                    href="{{ route('alamat.edit', $alamat) }}"
                                    class="settings-button settings-button-outline"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('alamat.destroy', $alamat) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this address?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="settings-button settings-button-danger"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    @empty

                        <div class="empty-address">
                            You haven't added any delivery addresses yet.
                        </div>

                    @endforelse

                </div>

            </section>

        </main>

    </div>

</div>

@endsection
