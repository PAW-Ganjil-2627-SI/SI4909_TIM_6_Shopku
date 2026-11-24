<?php $__env->startSection('title', 'Masuk - ShopKu'); ?>

<?php $__env->startSection('content'); ?>

<div class="login-page">

    <div class="login-card">

        <h2>Selamat datang kembali!</h2>

        <p class="login-description">
            Masuk ke akun ShopKu kamu untuk mulai berbelanja.
        </p>

        <?php if($errors->any()): ?>
            <div class="login-error">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(url('/login')); ?>" method="POST">

            <?php echo csrf_field(); ?>

            <div class="login-input-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="<?php echo e(old('email')); ?>"
                    autocomplete="username"
                    required
                    autofocus
                >

            </div>

            <div class="login-input-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit" class="login-submit-button">
                Masuk
            </button>

        </form>

        <p class="login-footer">
            Belum punya akun?
            <a href="<?php echo e(url('/register')); ?>">
                Daftar sekarang
            </a>
        </p>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/auth/login.blade.php ENDPATH**/ ?>