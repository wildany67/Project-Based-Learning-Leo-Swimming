<?php $home = route('home'); ?>

<header class="site-header">
    <div class="container nav">
        <a href="<?php echo e($home); ?>#beranda" class="brand" aria-label="Leo Swimming Course, ke beranda">
            <img src="<?php echo e(asset('images/brand/logo.png')); ?>" alt="Leo Swimming Course" width="100" height="62">
        </a>

        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu">
            <span></span><span></span><span></span>
        </button>

        <nav id="nav-menu" class="nav-menu" aria-label="Navigasi utama">
            <ul>
                <li><a href="<?php echo e($home); ?>#beranda" data-spy="beranda">Beranda</a></li>
                <li><a href="<?php echo e($home); ?>#program" data-spy="program">Program dan Harga</a></li>
                <li><a href="<?php echo e($home); ?>#lokasi" data-spy="lokasi">Lokasi</a></li>
                <li><a href="<?php echo e($home); ?>#kontak" data-spy="kontak">Kontak</a></li>
            </ul>
            <a href="<?php echo e(route('daftar')); ?>" class="btn btn--primary nav-cta">Daftar Sekarang</a>
        </nav>
    </div>
</header>
<?php /**PATH C:\Users\HP\Downloads\Leo-Swimming-Backend-Perbaikan (4)\Project-Based-Learning-Leo-Swimming\resources\views/partials/navbar.blade.php ENDPATH**/ ?>