<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Voucher ShopKu</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; font-family: Arial, Helvetica, sans-serif; color:#303030; background:#f5f5f5; }
        .shopku-v-header { background:#fff; border-bottom:1px solid #eee; padding:18px max(24px, calc((100% - 1200px)/2)); display:flex; align-items:center; justify-content:space-between; gap:20px; }
        .shopku-v-logo { color:#d6a322; font-size:28px; font-weight:700; text-decoration:none; }
        .shopku-v-nav { display:flex; gap:22px; flex-wrap:wrap; }
        .shopku-v-nav a { color:#555; text-decoration:none; font-size:14px; }
        .shopku-v-nav a:hover { color:#d6a322; }
        .voucher-admin-wrap { width:min(1100px, calc(100% - 32px)); margin:34px auto; }
        .voucher-admin-banner { background:#fff; padding:28px 30px; border-radius:12px; margin-bottom:20px; border:1px solid #eee; }
        .voucher-admin-banner h1 { margin:0 0 8px; font-size:26px; }
        .voucher-admin-banner p { margin:0; color:#777; }
        .voucher-admin-panel { background:#fff; border-radius:12px; padding:24px; margin:18px 0; border:1px solid #eee; }
        .voucher-admin-panel h2 { font-size:20px; margin:0 0 18px; }
        .voucher-admin-form { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:13px; }
        .voucher-admin-form input,.voucher-admin-form select { width:100%; min-width:0; padding:12px 14px; border:1px solid #d8d8d8; border-radius:7px; background:#fff; font:inherit; color:#333; }
        .voucher-admin-form input:focus,.voucher-admin-form select:focus { outline:none; border-color:#d6a322; box-shadow:0 0 0 2px #d6a32222; }
        .voucher-admin-form button { grid-column:1/-1; justify-self:start; }
        .voucher-gold-btn { border:0; background:#d6a322; color:#fff; padding:12px 20px; border-radius:7px; cursor:pointer; font-weight:600; text-decoration:none; display:inline-block; }
        .voucher-gold-btn:hover { background:#c29318; }
        .voucher-admin-table-wrap { overflow-x:auto; }
        .voucher-admin-table { width:100%; border-collapse:collapse; min-width:700px; }
        .voucher-admin-table th,.voucher-admin-table td { padding:13px 12px; border-bottom:1px solid #eee; text-align:left; }
        .voucher-admin-table th { background:#faf8f2; color:#444; font-size:14px; }
        .voucher-admin-table tr:hover td { background:#fffdf8; }
        .voucher-admin-actions { display:flex; align-items:center; gap:8px; }
        .voucher-admin-actions form { display:inline; margin:0; }
        .voucher-action { border:0; border-radius:6px; padding:8px 11px; cursor:pointer; font-size:13px; font-weight:600; text-decoration:none; display:inline-block; }
        .voucher-edit { background:#fff3d2; color:#8a6410; }
        .voucher-delete { background:#fde5e5; color:#a52a2a; }
        .voucher-cancel { background:#eee; color:#555; }
        .voucher-notice { padding:13px 16px; border-radius:8px; margin:14px 0; background:#e4f5e9; color:#24633a; }
        .voucher-notice-error { background:#fde8e8; color:#a22a2a; }
        .voucher-admin-footer-link { margin-top:20px; }
        .voucher-admin-footer-link a { color:#b38718; }
        @media(max-width:640px) { .voucher-admin-wrap { margin:20px auto; } .voucher-admin-panel { padding:17px; } .voucher-admin-form { grid-template-columns:1fr; } .voucher-admin-form button { grid-column:auto; } .shopku-v-header { padding:15px 18px; } }
    </style>
</head>
<body>
<header class="shopku-v-header">
    <a class="shopku-v-logo" href="{{ route('voucher.index') }}">ShopKu</a>
    <nav class="shopku-v-nav">
        <a href="{{ route('voucher.index') }}">Voucher</a>
        <a href="{{ route('voucher.admin') }}">Kelola Voucher</a>
    </nav>
</header>

<div class="voucher-admin-wrap">
    <div class="voucher-admin-banner">
        <h1>Kelola Voucher ShopKu</h1>
        <p>Tambah, edit, dan hapus voucher dari database.</p>
    </div>

    @if (session('success'))
        <div class="voucher-notice">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="voucher-notice voucher-notice-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="voucher-admin-panel">
        <h2>{{ $editVoucher ? 'Edit Voucher' : 'Tambah Voucher Baru' }}</h2>
        <form method="POST" action="{{ $editVoucher ? route('voucher.update', $editVoucher->id_voucher) : route('voucher.store') }}" class="voucher-admin-form">
            @csrf
            @if ($editVoucher)
                @method('PUT')
            @endif
            <input type="text" name="nama_voucher" maxlength="100" placeholder="Nama Voucher" required value="{{ old('nama_voucher', $editVoucher->nama_voucher ?? '') }}">
            <input type="number" name="potongan_harga" placeholder="Potongan (Rp)" min="0" required value="{{ old('potongan_harga', $editVoucher->potongan_harga ?? '') }}">
            <input type="number" name="minimal_belanja" placeholder="Minimal Belanja (Rp)" min="0" required value="{{ old('minimal_belanja', $editVoucher->minimal_belanja ?? '') }}">
            <select name="status_voucher" required>
                <option value="Tersedia" {{ old('status_voucher', $editVoucher->status_voucher ?? 'Tersedia') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Sudah Klaim" {{ old('status_voucher', $editVoucher->status_voucher ?? '') === 'Sudah Klaim' ? 'selected' : '' }}>Sudah Klaim</option>
            </select>
            <button class="voucher-gold-btn" type="submit">{{ $editVoucher ? 'Simpan Perubahan' : 'Tambah Voucher' }}</button>
            @if ($editVoucher)
                <a class="voucher-action voucher-cancel" href="{{ route('voucher.admin') }}">Batal Edit</a>
            @endif
        </form>
    </section>

    <section class="voucher-admin-panel">
        <h2>Daftar Voucher ({{ $vouchers->count() }})</h2>
        <div class="voucher-admin-table-wrap">
            <table class="voucher-admin-table">
                <thead><tr><th>ID</th><th>Nama Voucher</th><th>Potongan</th><th>Minimal Belanja</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($vouchers as $row)
                    <tr>
                        <td>{{ $row->id_voucher }}</td>
                        <td>{{ $row->nama_voucher }}</td>
                        <td>Rp {{ number_format($row->potongan_harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($row->minimal_belanja, 0, ',', '.') }}</td>
                        <td>{{ $row->status_voucher }}</td>
                        <td>
                            <div class="voucher-admin-actions">
                                <a class="voucher-action voucher-edit" href="{{ route('voucher.admin', ['edit' => $row->id_voucher]) }}">Edit</a>
                                <form method="POST" action="{{ route('voucher.destroy', $row->id_voucher) }}" onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="voucher-action voucher-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada data voucher. Tambahkan voucher melalui formulir di atas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <p class="voucher-admin-footer-link"><a href="{{ route('voucher.index') }}">Lihat halaman klaim voucher</a></p>
    </section>
</div>
</body>
</html>
