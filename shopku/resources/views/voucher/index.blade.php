<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voucher ShopKu</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,Helvetica,sans-serif; color:#303030; background:#f5f5f5; }
        .shopku-v-header { background:#fff; border-bottom:1px solid #eee; padding:18px max(24px, calc((100% - 1200px)/2)); display:flex; align-items:center; justify-content:space-between; gap:20px; }
        .shopku-v-logo { color:#d6a322; font-size:28px; font-weight:700; text-decoration:none; }
        .shopku-v-nav { display:flex; gap:22px; flex-wrap:wrap; }
        .shopku-v-nav a { color:#555; text-decoration:none; font-size:14px; }
        .shopku-v-nav a:hover { color:#d6a322; }
        .voucher-page-wrap { width:min(1100px,calc(100% - 32px)); margin:34px auto; }
        .voucher-page-banner { background:#fff; padding:28px 30px; border:1px solid #eee; border-radius:12px; margin-bottom:22px; }
        .voucher-page-banner h1 { margin:0 0 8px; font-size:27px; }
        .voucher-page-banner p { margin:0; color:#777; }
        .voucher-list-card { background:#fff; border:1px solid #eee; border-radius:12px; overflow:hidden; }
        .voucher-list-head,.voucher-list-row { display:grid; grid-template-columns:minmax(0,2fr) minmax(140px,1fr) minmax(140px,1fr); gap:18px; align-items:center; padding:18px 22px; }
        .voucher-list-head { background:#faf8f2; font-size:14px; font-weight:700; color:#555; }
        .voucher-list-row { border-bottom:1px solid #eee; }
        .voucher-list-row:last-of-type { border-bottom:0; }
        .voucher-name { font-weight:700; margin-bottom:7px; }
        .voucher-min-spend { color:#777; font-size:13px; }
        .voucher-discount { color:#c09319; font-weight:700; }
        .voucher-status-available { display:inline-block; background:#fff4d2; color:#85630e; border-radius:20px; padding:8px 14px; font-size:13px; font-weight:600; }
        .voucher-status-claimed { border:0; background:#eee; color:#777; border-radius:7px; padding:9px 14px; font:inherit; font-size:13px; }
        .voucher-terms { padding:18px 22px; color:#777; font-size:13px; line-height:1.7; background:#fcfcfc; border-top:1px solid #eee; }
        .voucher-empty { padding:24px; color:#777; text-align:center; }
        .voucher-page-footer { text-align:center; margin:22px 0; }
        .voucher-page-footer a { color:#b38718; text-decoration:none; }
        @media(max-width:640px) {
            .shopku-v-header { padding:15px 18px; }
            .voucher-page-wrap { margin:20px auto; }
            .voucher-list-head { display:none; }
            .voucher-list-row { grid-template-columns:1fr 1fr; gap:12px; padding:17px; }
            .voucher-list-row .voucher-name-block { grid-column:1/-1; }
            .voucher-page-banner { padding:22px; }
        }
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
<div class="voucher-page-wrap">
    <div class="voucher-page-banner">
        <h1>Voucher</h1>
        <p>Klaim voucher spesial dari kami!</p>
    </div>
    <div class="voucher-list-card">
        <div class="voucher-list-head">
            <div>Nama Voucher</div><div>Potongan Harga</div><div>Status</div>
        </div>
        @forelse ($vouchers as $voucher)
            <div class="voucher-list-row">
                <div class="voucher-name-block">
                    <div class="voucher-name">{{ $voucher->nama_voucher }}</div>
                    <div class="voucher-min-spend">Minimal belanja Rp {{ number_format($voucher->minimal_belanja, 0, ',', '.') }}</div>
                </div>
                <div class="voucher-discount">Rp {{ number_format($voucher->potongan_harga, 0, ',', '.') }}</div>
                <div>
                    @if ($voucher->status_voucher === 'Tersedia')
                        <span class="voucher-status-available">Tersedia</span>
                    @else
                        <button class="voucher-status-claimed" disabled>Sudah Klaim</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="voucher-empty">Belum ada voucher tersedia.</div>
        @endforelse
        <div class="voucher-terms">
            Minimal pembelanjaan untuk setiap voucher berlaku.<br>
            Voucher hanya dapat digunakan satu kali per akun.<br>
            Syarat dan ketentuan dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya.
        </div>
    </div>
    <p class="voucher-page-footer"><a href="{{ route('voucher.admin') }}">Masuk ke pengelolaan voucher</a></p>
</div>
</body>
</html>
