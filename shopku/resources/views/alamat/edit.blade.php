    @extends('layouts.app')

@section('title', 'Edit Alamat - ShopKu')

@section('content')
<div class="page-title">
    <h1>Akun &amp; Alamat Pengiriman</h1>
    <a class="button button-secondary" href="{{ route('alamat.index') }}">Kembali ke Daftar Alamat</a>
</div>
<div class="kotak">
    <h2>Edit Alamat Pengiriman</h2>
    <form action="{{ route('alamat.update', $alamat) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label for="label">Label Alamat</label>
                <input type="text" id="label" name="label" value="{{ old('label', $alamat->label) }}">
                @error('label') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="penerima">Nama Penerima</label>
                <input type="text" id="penerima" name="penerima" value="{{ old('penerima', $alamat->penerima) }}">
                @error('penerima') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group full-width">
                <label for="alamat_lengkap">Alamat Lengkap</label>
                <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3">{{ old('alamat_lengkap', $alamat->alamat_lengkap) }}</textarea>
                @error('alamat_lengkap') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="kota">Kota/Kabupaten</label>
                <input type="text" id="kota" name="kota" value="{{ old('kota', $alamat->kota) }}">
                @error('kota') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="kodepos">Kode Pos</label>
                <input type="text" id="kodepos" name="kodepos" value="{{ old('kodepos', $alamat->kodepos) }}">
                @error('kodepos') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>
        <button type="submit" class="button button-primary">Update Alamat</button>
 <a href="{{ route('alamat.index') }}" class="button button-secondary">Batal</a>
    </form>
</div>
@endsection

