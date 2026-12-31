@extends('layouts.app')

@section('title', 'Akun & Alamat - ShopKu')

@push('head')
<link rel="stylesheet" href="{{ asset('css/alamat.css') }}">
@endpush

@section('content')
<div class="akun">
    <h1>Akun &amp; alamat</h1>
    <p class="ak-sub">Atur profil dan tujuan pengiriman pesananmu.</p>

    @if (session('success'))
        <div class="ak-sukses">{{ session('success') }}</div>
    @endif

    <div class="ak-grid">
        <section>
            <h2>Alamat tersimpan ({{ $daftar_alamat->count() }})</h2>

            @forelse ($daftar_alamat->sortByDesc('is_utama') as $alamat)
                <article class="ak-alamat {{ $alamat->is_utama ? 'utama' : '' }}">
                    <div class="ak-info">
                        <strong>{{ $alamat->label }}</strong>
                        @if ($alamat->is_utama) <span class="ak-tag">Utama</span> @endif
                        <p>{{ $alamat->penerima }}</p>
                        <p>{{ $alamat->alamat_lengkap }}</p>
                        <p>{{ $alamat->kota }}, {{ $alamat->kodepos }}</p>
                    </div>
                    <div class="ak-aksi">
                        <a href="{{ route('alamat.edit', $alamat) }}" class="ak-btn garis">Edit</a>
                        <form action="{{ route('alamat.destroy', $alamat) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus alamat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ak-btn hapus">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <p>Belum ada alamat. Tambahkan alamat pertamamu di bawah.</p>
            @endforelse

            {{-- Terbuka otomatis kalau ada kesalahan isian alamat --}}
            <details {{ $errors->hasAny(['label', 'penerima', 'alamat_lengkap', 'kota', 'kodepos']) ? 'open' : '' }}>
                <summary>Tambah alamat baru</summary>
                <form action="{{ route('alamat.store') }}" method="POST">
                    @csrf
                    <div class="ak-fields">
                        @foreach (['label' => 'Label alamat', 'penerima' => 'Nama penerima', 'alamat_lengkap' => 'Alamat lengkap', 'kota' => 'Kota/Kabupaten', 'kodepos' => 'Kode pos'] as $nama => $judul)
                            <label class="{{ $nama === 'alamat_lengkap' ? 'lebar' : '' }}">{{ $judul }}
                                @if ($nama === 'alamat_lengkap')
                                    <textarea name="{{ $nama }}" rows="3" required>{{ old($nama) }}</textarea>
                                @else
                                    <input type="text" name="{{ $nama }}" value="{{ old($nama) }}" required>
                                @endif
                                @error($nama) <span class="ak-error">{{ $message }}</span> @enderror
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="ak-btn">Tambah alamat</button>
                </form>
            </details>
        </section>

        <aside class="ak-panel">
            <h2>Profil pembeli</h2>
            <form action="{{ route('profil.simpan') }}" method="POST">
                @csrf
                <div class="ak-fields">
                    <label>Nama lengkap
                        <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama ?? '') }}">
                        @error('nama') <span class="ak-error">{{ $message }}</span> @enderror
                    </label>
                    <label>Email
                        <input type="email" name="email" value="{{ old('email', $pelanggan->email ?? '') }}">
                        @error('email') <span class="ak-error">{{ $message }}</span> @enderror
                    </label>
                    <label>No. handphone
                        <input type="tel" name="nohp" value="{{ old('nohp', $pelanggan->nohp ?? '') }}" placeholder="08xxxxxxxxxx">
                        @error('nohp') <span class="ak-error">{{ $message }}</span> @enderror
                    </label>
                    <label>Password {{ $pelanggan ? '(kosongkan jika tidak diubah)' : '' }}
                        <input type="password" name="password">
                        @error('password') <span class="ak-error">{{ $message }}</span> @enderror
                    </label>
                </div>
                <button type="submit" class="ak-btn">Simpan profil</button>
            </form>
        </aside>
    </div>
</div>
@endsection