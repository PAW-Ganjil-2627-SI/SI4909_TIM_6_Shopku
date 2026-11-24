<?php $__env->startSection('title', 'Pesanan saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-wrap">
    <div class="page-heading"><p class="section-eyebrow">AKUNMU</p><h1>Pesanan saya</h1><p>20 pesanan terbaru beserta status pengirimannya.</p></div>
    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="order-card">
            <div class="order-card-head">
                <div><strong><?php echo e($o->order_number); ?></strong><span class="muted"> · <?php echo e($o->created_at->translatedFormat('d F Y H:i')); ?></span></div>
                <div><span class="status-badge"><?php echo e($o->status); ?></span></div>
            </div>
            <?php $__currentLoopData = $o->pengiriman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ship-block">
                <div class="order-card-head"><div class="ship-title">📦 Dikirim dari <?php echo e($s->gudang->nama_gudang); ?> → <?php echo e($s->alamat->zona->nama_zona); ?></div><span class="status-badge status-ship">Kirim: <?php echo e($s->status); ?></span></div>
                <ul class="order-items">
                    <?php $__currentLoopData = $o->items->where('id_gudang', $s->id_gudang); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><span><?php echo e($it->product_name); ?> × <?php echo e($it->quantity); ?></span><strong><?php echo e(rupiah($it->subtotal)); ?></strong></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <div class="order-ship"><div class="muted"><?php echo e($s->kurir->nama_kurir); ?> (<?php echo e($s->kurir->estimasi); ?>) · ongkir <?php echo e(rupiah($s->tarif_ongkir)); ?><?php echo e($s->biaya_antar_pulau > 0 ? ' (termasuk antar pulau '.rupiah($s->biaya_antar_pulau).')' : ''); ?></div><div class="muted">📍 <?php echo e($s->alamat->alamat); ?></div></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="order-totals">
                <span>Barang <?php echo e(rupiah($o->subtotal)); ?> + Ongkir <?php echo e(rupiah($o->ongkir)); ?></span>
                <strong>Total <?php echo e(rupiah($o->total)); ?></strong>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state"><div class="empty-icon">📦</div><h2>Belum ada pesanan</h2><p>Pesanan yang kamu buat akan muncul di sini.</p><a class="button button-primary" href="<?php echo e(route('home')); ?>">Mulai belanja</a></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/orders/index.blade.php ENDPATH**/ ?>