<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk | Admin Leo Swimming</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=DM+Sans:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
</head>
<body class="admin auth">

    <main class="auth-shell">
        <form method="POST" action="<?php echo e(route('admin.login.post')); ?>" class="auth-card" novalidate>
            <?php echo csrf_field(); ?>

            <span class="auth-logo"><img src="<?php echo e(asset('images/brand/logo.png')); ?>" alt="Leo Swimming Course"></span>

            <h1>Masuk ke Panel Admin</h1>
            <p class="auth-sub">Khusus Pak Leo dan asisten</p>

            <?php if(session('success')): ?>
                <div class="flash flash--success" role="status">
                    <?php if (isset($component)) { $__componentOriginal906aaa6a63a2f5f8b29c23c3195c96dd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal906aaa6a63a2f5f8b29c23c3195c96dd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.icon','data' => ['name' => 'check','size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','size' => 18]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal906aaa6a63a2f5f8b29c23c3195c96dd)): ?>
<?php $attributes = $__attributesOriginal906aaa6a63a2f5f8b29c23c3195c96dd; ?>
<?php unset($__attributesOriginal906aaa6a63a2f5f8b29c23c3195c96dd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal906aaa6a63a2f5f8b29c23c3195c96dd)): ?>
<?php $component = $__componentOriginal906aaa6a63a2f5f8b29c23c3195c96dd; ?>
<?php unset($__componentOriginal906aaa6a63a2f5f8b29c23c3195c96dd); ?>
<?php endif; ?>
                    <span><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <div class="field <?php echo e($errors->has('email') ? 'field--error' : ''); ?>">
                <label for="f-email">Email</label>
                <input id="f-email" type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="leo@contoh.com" autocomplete="username" autofocus>
                <?php if($errors->has('email')): ?>
                    <p class="field-error"><?php echo e($errors->first('email')); ?></p>
                <?php endif; ?>
            </div>

            <div class="field <?php echo e($errors->has('password') ? 'field--error' : ''); ?>">
                <label for="f-password">Kata sandi</label>
                <div class="input-affix">
                    <input id="f-password" type="password" name="password" placeholder="••••••••" autocomplete="current-password">
                    <button type="button" class="affix-btn" data-toggle-password="f-password" aria-controls="f-password">Tampilkan</button>
                </div>
                <?php if($errors->has('password')): ?>
                    <p class="field-error"><?php echo e($errors->first('password')); ?></p>
                <?php endif; ?>
            </div>
 
    <!-- Math Captcha -->
    <div class="field <?php echo e($errors->has('captcha') ? 'field--error' : ''); ?>">
        <label for="captcha">Berapa hasil dari <?php echo e(session('captcha_num1')); ?> + <?php echo e(session('captcha_num2')); ?>?</label>
        <input id="captcha" type="number" name="captcha" placeholder="Masukkan jawaban angka" required>
        <?php if($errors->has('captcha')): ?>
            <p class="field-error"><?php echo e($errors->first('captcha')); ?></p>
        <?php endif; ?>
    </div>

            <label class="check">
                <input type="checkbox" name="remember" value="1">
                <span>Tetap masuk di perangkat ini</span>
            </label>

            <button type="submit" class="btn btn--navy btn--block">Masuk</button>

            <p class="auth-note">Lupa kata sandi? Hubungi orang yang membantu mengelola website lewat WhatsApp.</p>
        </form>
    </main>

    <script src="<?php echo e(asset('js/admin.js')); ?>" defer></script>
</body>
</html>
<?php /**PATH C:\Users\HP\Downloads\Leo-Swimming-Backend-Perbaikan (4)\Project-Based-Learning-Leo-Swimming\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>