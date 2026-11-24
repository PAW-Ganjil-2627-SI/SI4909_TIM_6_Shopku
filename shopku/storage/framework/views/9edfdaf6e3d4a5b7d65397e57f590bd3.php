
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'ShopKu'); ?></title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link rel="stylesheet" href="<?php echo e(asset('css/ecommerce.css')); ?>">
    <?php echo $__env->yieldPushContent('head'); ?>
</head>

<body>

    
    <?php if(request()->routeIs('admin.dashboard', 'admin.products.*')): ?>
        <?php echo $__env->make('admin.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php else: ?>
        <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php if(!request()->routeIs('admin.dashboard', 'admin.products.*')): ?>

        <footer class="shopku-footer">

            <div class="footer-container">

                <div class="footer-columns">

                    <div class="footer-column">
                        <h3>ShopKu</h3>
                        <a href="#">About Us</a>
                    </div>

                    <div class="footer-column">
                        <h3>Find out more</h3>
                        <a href="#">How does it work?</a>
                    </div>

                </div>

                <div class="footer-bottom">
                    <a href="#">Privacy Center</a>
                </div>

            </div>

        </footer>

    <?php endif; ?>

    <?php echo $__env->yieldContent('scripts'); ?>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\WAD_MFAR_E-COMMERCE_SI4909\shopku\resources\views/layouts/app.blade.php ENDPATH**/ ?>