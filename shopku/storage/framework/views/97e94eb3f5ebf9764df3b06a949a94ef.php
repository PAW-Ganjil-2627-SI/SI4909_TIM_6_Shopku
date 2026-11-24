<?php $__env->startSection('title', 'Pesanan berhasil'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-wrap"><div class="success-card"><div class="success-icon">✓</div><p class="section-eyebrow">PESANAN TERCATAT</p><h1>Terima kasih!</h1>
<?php if($order): ?>
    <p>Pesanan dan pengirimanmu berhasil disimpan.</p>
    <div class="order-code"><span>Nomor pesanan</span><strong><?php echo e($order['order_number']); ?></strong></div>
    <div class="success-lines">
        <?php $__currentLoopData = $order['pengiriman']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="summary-line"><span>📦 <?php echo e($p['nama_gudang']); ?> (<?php echo e($p['nama_pulau']); ?>) → <?php echo e($order['nama_zona']); ?>, <?php echo e($order['provinsi']); ?> (<?php echo e($order['nama_pulau']); ?>)<br><small><?php echo e($p['nama_kurir']); ?> · <?php echo e($p['estimasi']); ?> · <?php echo e(number_format((int) $p['jarak_km'], 0, ',', '.')); ?> km<br>Dasar <?php echo e(rupiah($p['biaya_dasar'])); ?> + jarak <?php echo e(rupiah($p['biaya_jarak'])); ?><?php echo e((float) $p['biaya_antar_pulau'] > 0 ? ' + antar pulau '.rupiah($p['biaya_antar_pulau']) : ''); ?></small></span><strong><?php echo e(rupiah($p['harga'])); ?></strong></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="summary-line"><span>Subtotal barang</span><strong><?php echo e(rupiah($order['subtotal'])); ?></strong></div>
        <div class="summary-line"><span>Total ongkir (<?php echo e(count($order['pengiriman'])); ?> pengiriman)</span><strong><?php echo e(rupiah($order['ongkir'])); ?></strong></div>
    </div>
    <div class="success-total"><span>Total bayar</span><strong><?php echo e(rupiah($order['total'])); ?></strong></div>
<?php else: ?>
    <p>Checkout belum dilakukan dalam sesi ini.</p>
<?php endif; ?>
<p class="small-muted">Ini hanya demo. Belum ada pembayaran yang dilakukan.</p>
<a class="button button-primary" href="<?php echo e(route('orders.index')); ?>">Lihat pesanan saya</a> <a class="button button-secondary" href="<?php echo e(route('home')); ?>">Kembali ke toko</a></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/orders/success.blade.php ENDPATH**/ ?>