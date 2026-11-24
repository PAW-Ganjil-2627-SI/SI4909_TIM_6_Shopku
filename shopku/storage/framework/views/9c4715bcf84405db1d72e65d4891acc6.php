<?php $__env->startSection('title', 'ShopKu - Temukan Barang Favoritmu'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $selectedAudiences = (array) request()->query('audience', []);
?>


<section class="hero">

    <div class="hero-content">

        <h1>
            Mau jual baju bekas atau barang bekas?
        </h1>

        <button class="hero-button">
            Mulai jualan sekarang
        </button>

        <a href="#" class="hero-link">
            Mau tahu gimana caranya? Cek di sini
        </a>

    </div>

</section>



<section class="product-section">

    <div class="product-container">

        
        <div class="product-header">

            <h2>Temukan barang favoritmu</h2>

            <a href="<?php echo e(route('home')); ?>" class="see-all">
                Lihat semua
            </a>

        </div>


        
        <?php if(request()->hasAny(['audience', 'category', 'subcategory', 'brand'])): ?>

            <div class="active-filter">

                <div class="active-filter-info">

                    <span class="active-filter-label">
                        Filter:
                    </span>

                    
                    <?php $__currentLoopData = $selectedAudiences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $audience): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <span class="filter-chip">
                            <?php echo e($audience === 'Anak' ? 'Anak-anak' : $audience); ?>

                        </span>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php if(request('category')): ?>
                        <span class="filter-chip">
                            <?php echo e(request('category')); ?>

                        </span>
                    <?php endif; ?>

                    
                    <?php if(request('subcategory')): ?>
                        <span class="filter-chip">
                            <?php echo e(request('subcategory')); ?>

                        </span>
                    <?php endif; ?>

                    
                    <?php if(request('brand')): ?>
                        <span class="filter-chip">
                            <?php echo e(request('brand')); ?>

                        </span>
                    <?php endif; ?>

                </div>

                <a href="<?php echo e(route('home')); ?>" class="clear-filter">
                    <span>&times;</span>
                    Hapus semua filter
                </a>

            </div>

        <?php endif; ?>


        
        <div class="product-grid">

            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <div class="product-card">

                    
                    <div class="product-image">

                        <a href="<?php echo e(route('products.show', $product->id)); ?>" class="product-link">

                            <img
                                src="<?php echo e($product->imageUrl()); ?>"
                                alt="<?php echo e($product->name); ?>"
                            >

                        </a>

                        
                        <button class="like-button" type="button">

                            <span class="heart-icon">♡</span>

                            <span class="like-count">
                                <?php echo e($product->likes); ?>

                            </span>

                        </button>

                    </div>


                    
                    <div class="product-info">

                        <h3> 
                            <a href="<?php echo e(route('products.show', $product->id)); ?>" style="color: inherit; text-decoration: none;">
                                      <?php echo e($product->name); ?>

                            </a>
                        </h3>

                        <p class="product-condition">
                            <?php echo e($product->product_condition); ?>

                        </p>

                        <p class="product-price">
                            Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?>

                        </p>

                        <p class="product-size">
                            <?php echo e($product->size ?? '-'); ?>

                        </p>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                
                <div class="empty-products">

                    <div class="empty-products-icon">
                        <span>⌕</span>
                    </div>

                    <h3>Produk tidak ditemukan</h3>

                    <p>
                        Belum ada produk yang sesuai dengan filter pilihanmu.
                    </p>

                    <a
                        href="<?php echo e(route('home')); ?>"
                        class="empty-products-button"
                    >
                        Lihat semua produk
                    </a>

                </div>

            <?php endif; ?>

        </div>


        
        <div class="see-more-container">

            <button class="see-more-button">
                Lihat lebih banyak
            </button>

        </div>


        
        <div class="discovery-section">


            
            <div class="discovery-box">

                <h2>
                    Most popular categories
                </h2>

                <div class="tag-container">

                    
                    <a
                        href="<?php echo e(request()->fullUrlWithQuery([
                            'audience' => array_values(array_unique(array_merge(
                                $selectedAudiences,
                                ['Wanita']
                            )))
                        ])); ?>"
                        class="category-tag"
                    >
                        Wanita
                    </a>


                    
                    <a
                        href="<?php echo e(request()->fullUrlWithQuery([
                            'audience' => array_values(array_unique(array_merge(
                                $selectedAudiences,
                                ['Pria']
                            )))
                        ])); ?>"
                        class="category-tag"
                    >
                        Pria
                    </a>


                    
                    <a
                        href="<?php echo e(request()->fullUrlWithQuery([
                            'audience' => array_values(array_unique(array_merge(
                                $selectedAudiences,
                                ['Anak']
                            )))
                        ])); ?>"
                        class="category-tag"
                    >
                        Anak-anak
                    </a>


                    
                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['subcategory' => 'Sepatu'])); ?>"
                        class="category-tag"
                    >
                        Sepatu
                    </a>

                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['subcategory' => 'Tas'])); ?>"
                        class="category-tag"
                    >
                        Tas
                    </a>

                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['subcategory' => 'Atasan'])); ?>"
                        class="category-tag"
                    >
                        Tops
                    </a>

                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['subcategory' => 'Jaket'])); ?>"
                        class="category-tag"
                    >
                        Jackets
                    </a>

                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['subcategory' => 'Dress'])); ?>"
                        class="category-tag"
                    >
                        Dresses
                    </a>


                    
                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['category' => 'Elektronik'])); ?>"
                        class="category-tag"
                    >
                        Elektronik
                    </a>

                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['category' => 'Rumah'])); ?>"
                        class="category-tag"
                    >
                        Beranda
                    </a>

                    <a
                        href="<?php echo e(request()->fullUrlWithQuery(['category' => 'Olahraga'])); ?>"
                        class="category-tag"
                    >
                        Olahraga
                    </a>

                </div>

            </div>


            
            <div class="discovery-box">

                <h2>
                    Best selling brands
                </h2>

                <div class="tag-container">

                    <?php $__currentLoopData = [
                        'Nike',
                        'Adidas',
                        'Uniqlo',
                        'H&M',
                        'Zara',
                        "Levi's",
                        'Converse',
                        'Vans',
                        'Puma',
                        'New Balance'
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <a
                            href="<?php echo e(request()->fullUrlWithQuery(['brand' => $brand])); ?>"
                            class="brand-tag"
                        >
                            <?php echo e($brand); ?>

                        </a>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            </div>


        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>

<script>

const likeButtons = document.querySelectorAll(".like-button");

likeButtons.forEach(function(button) {

    button.addEventListener("click", function(event) {

        event.preventDefault();
        event.stopPropagation();

        // Ambil jumlah like
        const countElement = button.querySelector(".like-count");

        // Ambil angka
        let currentCount = parseInt(countElement.textContent);

        // Cek apakah produk sudah di-like
        if (button.classList.contains("liked")) {

            // UNLIKE
            currentCount--;

            // Tampilkan jumlah baru
            countElement.textContent = currentCount;

            // Hapus status liked
            button.classList.remove("liked");

            // Kembalikan icon menjadi outline
            button.querySelector(".heart-icon").textContent = "♡";

        } else {

            // LIKE
            currentCount++;

            // Tampilkan jumlah baru
            countElement.textContent = currentCount;

            // Tambahkan status liked
            button.classList.add("liked");

            // Ubah icon menjadi hati penuh
            button.querySelector(".heart-icon").textContent = "♥";

        }

    });

});

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/index.blade.php ENDPATH**/ ?>