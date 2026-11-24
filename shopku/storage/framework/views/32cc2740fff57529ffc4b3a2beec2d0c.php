<?php $__env->startSection('title', 'Daftar - ShopKu'); ?>

<?php $__env->startSection('content'); ?>

<div class="login-page">

    <div class="login-card">

        <h2>Buat akun ShopKu</h2>

        <p class="login-description">
            Daftar sekarang dan mulai temukan barang favoritmu!
        </p>

        <?php if($errors->any()): ?>
            <div class="login-error">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="login-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('register.submit')); ?>" method="POST">

            <?php echo csrf_field(); ?>

            
            <div class="login-input-group">

                <label for="name">Nama lengkap</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    value="<?php echo e(old('name')); ?>"
                    autocomplete="name"
                    required
                    autofocus
                >

            </div>

            
            <div class="login-input-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="<?php echo e(old('email')); ?>"
                    autocomplete="email"
                    required
                >

            </div>

            
            <div class="login-input-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    required
                >

            </div>

            
            <div class="login-input-group">

                <label for="password_confirmation">
                    Konfirmasi password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password"
                    autocomplete="new-password"
                    required
                >

            </div>

            <button type="submit" class="login-submit-button">
                Daftar
            </button>

        </form>

        <p class="login-footer">
            Sudah punya akun?
            <a href="<?php echo e(route('admin.login')); ?>">
                Masuk sekarang
            </a>
        </p>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/auth/register.blade.php ENDPATH**/ ?>