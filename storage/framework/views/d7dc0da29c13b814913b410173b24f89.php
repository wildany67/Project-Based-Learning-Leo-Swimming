<?php $home = route('home'); ?>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <span class="footer-logo">
                <img src="<?php echo e(asset('images/brand/logo.png')); ?>" alt="Leo Swimming Course" width="80" height="50">
            </span>
            <p>Les renang privat dan grup bersama Pak Leo. Seru, aman, dan bermakna, untuk pemula sampai mahir.</p>
        </div>

        <div>
            <h4>Halaman</h4>
            <ul>
                <li><a href="<?php echo e($home); ?>#beranda">Beranda</a></li>
                <li><a href="<?php echo e($home); ?>#program">Program dan Harga</a></li>
                <li><a href="<?php echo e($home); ?>#lokasi">Lokasi dan Jadwal</a></li>
                <li><a href="<?php echo e(route('daftar')); ?>">Daftar Sekarang</a></li>
            </ul>
        </div>

        <div>
            <h4>Wilayah</h4>
            <ul>
                <li>Surabaya Timur</li>
                <li>Surabaya Selatan</li>
            </ul>
        </div>

        <div>
            <h4>Kontak</h4>
            <ul>
                <li><a href="https://wa.me/<?php echo e(config('leo.whatsapp')); ?>" target="_blank" rel="noopener">WhatsApp <?php echo e(config('leo.whatsapp_display')); ?></a></li>
                <?php if(config('leo.whatsapp_second')): ?>
                    <li>WhatsApp kedua: <?php echo e(config('leo.whatsapp_second')); ?></li>
                <?php endif; ?>
                <li><a href="https://instagram.com/<?php echo e(config('leo.instagram')); ?>" target="_blank" rel="noopener">Instagram <?php echo e('@' . config('leo.instagram')); ?></a></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <?php echo e(date('Y')); ?> Leo Swimming Course. Surabaya.</p>
    </div>
</footer>
<?php /**PATH C:\Users\HP\Downloads\Leo-Swimming-Backend-Perbaikan (4)\Project-Based-Learning-Leo-Swimming\resources\views/partials/footer.blade.php ENDPATH**/ ?>