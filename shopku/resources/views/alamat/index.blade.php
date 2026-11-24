  @extends('layouts.app')

@section('title', 'Akun & Alamat - ShopKu')

@section('content')
<div class="page-title">
    <h1>Akun &amp; Alamat Pengiriman</h1>
</div>

{{-- PROFIL PELANGGAN --}}
<div class="kotak">
    <h2>Profil Akun Pembeli</h2>
    <form action="{{ route('profil.simpan') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama pelanggan"
                       value="{{ old('nama', $pelanggan->nama ?? '') }}">
                @error('nama') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="contoh@email.com"
                       value="{{ old('email', $pelanggan->email ?? '') }}">
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="nohp">No. Handphone</label>
                <input type="text" id="nohp" name="nohp" placeholder="08xxxxxxxxxx"
                       value="{{ old('nohp', $pelanggan->nohp ?? '') }}">
                @error('nohp') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="password">Password {{ $pelanggan ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" id="password" name="password" placeholder="********">
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>
        <button type="submit" class="button button-primary">Simpan Profil</button>
    </form>
</div>

{{-- FORM TAMBAH ALAMAT --}}
<div class="kotak">
    <h2>Tambah Alamat Pengiriman Baru</h2>
    <form action="{{ route('alamat.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label for="label">Label Alamat</label>
                <input type="text" id="label" name="label" value="{{ old('label') }}" placeholder="Rumah / Kantor">
                @error('label') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="penerima">Nama Penerima</label>
                <input type="text" id="penerima" name="penerima" value="{{ old('penerima') }}">
                @error('penerima') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group full-width">
                <label for="alamat_lengkap">Alamat Lengkap</label>
                <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3">{{ old('alamat_lengkap') }}</textarea>
                @error('alamat_lengkap') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="kota">Kota/Kabupaten</label>
                <input type="text" id="kota" name="kota" value="{{ old('kota') }}">
                @error('kota') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="kodepos">Kode Pos</label>
                <input type="text" id="kodepos" name="kodepos" value="{{ old('kodepos') }}">
                @error('kodepos') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>
        <button type="submit" class="button button-primary">+ Tambah Alamat</button>
    </form>
</div>

{{-- TABEL DAFTAR ALAMAT --}}
<div class="kotak">
    <h2>Direktori Daftar Alamat</h2>
    <p class="total-info">
        Total alamat: <strong>{{ $daftar_alamat->count() }}</strong>
    </p>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Label</th>
                <th>Penerima</th>
                <th>Kota & Kode Pos</th>
                <th>Alamat</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_alamat as $alamat)
            <tr>
                <td><strong>{{ $alamat->label }}</strong></td>
                <td>{{ $alamat->penerima }}</td>
                <td>{{ $alamat->kota }}, {{ $alamat->kodepos }}</td>
                <td>{{ $alamat->alamat_lengkap }}</td>
                <td>
    @if ($alamat->is_utama)
        <span class="badge">Utama</span>
    @endif
</td>
                <td>
  <div class="aksi-buttons">
    <a href="{{ route('alamat.edit', $alamat) }}" class="button button-secondary button-small">Edit</a>
                    <form action="{{ route('alamat.destroy', $alamat) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus alamat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button button-danger button-small">Hapus</button>
                    </form>
</div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty-row">Belum ada alamat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection
