<?php $__env->startSection('title', 'Keranjang'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-wrap">
    <div class="page-heading"><p class="section-eyebrow">PESANANMU</p><h1>Keranjang belanja</h1><p>Periksa barang dan jumlah sebelum checkout.</p></div>
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if($items->isEmpty()): ?>
        <div class="empty-state"><div class="empty-icon">🛒</div><h2>Keranjang masih kosong</h2><p>Tambahkan barang dari katalog untuk mulai berbelanja.</p><a class="button button-primary" href="<?php echo e(route('home')); ?>">Lihat produk</a></div>
    <?php else: ?>
    <div class="cart-layout"><section class="cart-panel"><form action="<?php echo e(route('cart.update')); ?>" method="post"><?php echo csrf_field(); ?>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="cart-item"><img class="cart-product-image" src="<?php echo e($item->product->imageUrl()); ?>" alt=""><div class="cart-product-details"><h3><?php echo e($item->product->name); ?></h3><p><?php echo e(rupiah($item->product->price)); ?> / barang</p><span class="muted">Stok: <?php echo e($item->product->stock); ?></span><p class="vendor-line">📍 Dikirim dari <?php echo e($item->product->gudang->nama_gudang); ?></p></div><label class="quantity-label">Jumlah<input type="number" name="qty[<?php echo e($item->product->id); ?>]" min="0" max="<?php echo e(max(1, $item->product->stock)); ?>" value="<?php echo e($item->quantity); ?>"></label><div class="cart-subtotal"><strong><?php echo e(rupiah($item->subtotal())); ?></strong><button class="text-button" type="submit" name="remove_id" value="<?php echo e($item->product->id); ?>">Hapus</button></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <button class="button button-secondary" type="submit">Perbarui jumlah</button>
    </form></section><aside class="summary-card"><h2>Ringkasan</h2><div class="summary-line"><span>Jumlah barang</span><strong><?php echo e($jumlah); ?></strong></div><div class="summary-line"><span>Subtotal</span><strong><?php echo e(rupiah($total)); ?></strong></div><p class="summary-note">Barang dari gudang berbeda dikirim terpisah. Ongkir dihitung per gudang saat checkout, setelah kamu menandai lokasi tujuan di peta.</p><div class="summary-total"><span>Total</span><strong><?php echo e(rupiah($total)); ?></strong></div><a href="<?php echo e(route('checkout.show')); ?>" class="button button-primary button-full">Lanjut checkout</a><a href="<?php echo e(route('home')); ?>" class="back-link">← Lanjut belanja</a></aside></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/cart/index.blade.php ENDPATH**/ ?>