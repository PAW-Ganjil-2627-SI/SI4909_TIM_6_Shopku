
<header>
    <!-- TOP HEADER -->
    <div class="top-header">

        <!-- LOGO -->
        <div class="logo">
            <a href="/" style="text-decoration: none; color: inherit;">
                ShopKu
            </a>
        </div>

        <!-- SEARCH -->
        <div class="search-container">

            <button class="catalog-button" type="button">
                Katalog
                <span>▼</span>
            </button>

            <div class="search-box">
                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    placeholder="Cari Barang"
                >
            </div>

        </div>

        <!-- RIGHT MENU -->
        <div class="header-actions">

            <?php if(auth()->guard()->guest()): ?>
                <!-- TAMPILAN PENGUNJUNG -->
                <div class="auth-buttons">
                    <a class="login-button" href="<?php echo e(route('register')); ?>">Daftar</a>
                    <span class="divider">|</span>
                    <a href="<?php echo e(route('admin.login')); ?>" class="login-button">
                        Masuk
                    </a>
                    
                </div>

                <button class="sell-button" type="button">
                    Jual Barang-mu sekarang!
                </button>
            <?php else: ?>
                <!-- TAMPILAN PELANGGAN YANG SUDAH LOGIN -->
                <div class="customer-profile">

                    <details class="profile-dropdown">

                        <summary class="profile-trigger">
                            <div class="profile-avatar">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                            </div>

                            <span class="profile-name">
                                <?php echo e(auth()->user()->name); ?>

                            </span>

                            <span class="profile-arrow">▼</span>
                        </summary>

                        <div class="profile-menu">

                            <div class="profile-menu-heading">
                                <strong><?php echo e(auth()->user()->name); ?></strong>
                                <small><?php echo e(auth()->user()->email); ?></small>
                            </div>

                            <div class="profile-menu-divider"></div>

                            <a href="<?php echo e(route('alamat.index')); ?>" class="profile-menu-item">
                                <span>👤</span>
                                Pengaturan akun
                            </a>

                            <a href="<?php echo e(route('cart.index')); ?> " class="profile-menu-item">
                                <span>📦</span>
                                Pesanan saya
                            </a>

                            <div class="profile-menu-divider"></div>

                            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>

                                <button type="submit" class="profile-logout">
                                    <span>↪</span>
                                    Logout
                                </button>
                            </form>

                        </div>

                    </details>

                </div>
            <?php endif; ?>

            <!-- MENU BERSAMA -->
            <button class="help-button" type="button">
                ?
            </button>

            <button class="language-button" type="button">
                ID
                <span>▼</span>
            </button>

        </div>

    </div>

    <!-- CATEGORY NAVIGATION -->
    <nav class="category-nav">

        <a href="#">Wanita</a>
        <a href="#">Pria</a>
        <a href="#">Anak-anak</a>
        <a href="#">Home</a>
        <a href="#">Elektronik</a>
        <a href="#">Buku, Musik, Blu-Ray Film</a>
        <a href="#">Hobi & Barang Koleksi</a>
        <a href="#">Olahraga</a>

    </nav>
</header>
<?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/partials/header.blade.php ENDPATH**/ ?>