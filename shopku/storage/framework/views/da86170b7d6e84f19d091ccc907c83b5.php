<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-wrap product-detail-wrap">
    <a class="back-link" href="<?php echo e(route('home')); ?>">← Kembali ke katalog</a>
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="product-detail-card">
        <div class="detail-image"><img src="<?php echo e($product->imageUrl()); ?>" alt="<?php echo e($product->name); ?>"></div>
        <div class="detail-info">
            <p class="section-eyebrow"><?php echo e($product->category); ?></p>
            <h1><?php echo e($product->name); ?></h1>
            <p class="detail-price"><?php echo e(rupiah($product->price)); ?></p>
            <span class="detail-condition"><?php echo e($product->condition_label); ?><?php echo e($product->size_label !== '' && $product->size_label !== '-' ? ' · Ukuran '.$product->size_label : ''); ?></span>
            <p class="detail-description"><?php echo e($product->description); ?></p>
            <p class="vendor-line">📍 Dikirim dari <?php echo e($product->gudang->nama_gudang); ?></p>
            <p class="detail-stock"><?php echo e($product->stock > 0 ? 'Tersedia: '.$product->stock.' barang' : 'Stok habis'); ?></p>
            <?php if($product->stock > 0): ?>
            <form action="<?php echo e(route('cart.add')); ?>" method="post" class="detail-add-form">
                <?php echo csrf_field(); ?><input type="hidden" name="product_id" value="<?php echo e($product->id); ?>"><input type="hidden" name="return_to" value="product:<?php echo e($product->id); ?>">
                <label>Jumlah<input type="number" name="quantity" value="1" min="1" max="<?php echo e($product->stock); ?>"></label>
                <button class="button button-primary" type="submit">+ Tambah ke keranjang</button>
                <a class="button button-secondary" href="<?php echo e(route('cart.index')); ?>">Lihat keranjang</a>
            </form>
            <?php else: ?>
                <span class="sold-out">Stok habis</span>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/products/show.blade.php ENDPATH**/ ?>