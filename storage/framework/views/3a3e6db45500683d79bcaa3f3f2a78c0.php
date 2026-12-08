<?php $__env->startSection('title', 'Daftar | Leo Swimming Course'); ?>
<?php $__env->startSection('body_class', 'page-daftar'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/daftar.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="daftar">
    <div class="container daftar-grid">

        <div class="daftar-intro">
            <p class="eyebrow">Siap memulai?</p>
            <h1 class="daftar-title">Langkah pertamamu dimulai <span class="text-blue">hari ini.</span></h1>
            <p>Isi data singkat untuk memulai konsultasi program dan jadwal latihan melalui WhatsApp.</p>
            <ul class="checks">
                <li>Konsultasi program</li>
                <li>Konfirmasi jadwal &amp; lokasi</li>
                <li>Informasi biaya sebelum latihan</li>
            </ul>
        </div>

        <?php if($closed): ?>
            <div class="form-card form-closed" role="status">
                <h2>Pendaftaran sedang ditutup</h2>
                <p>Mohon maaf, saat ini kami belum menerima pendaftar baru. Silakan hubungi kami lewat WhatsApp untuk informasi jadwal berikutnya.</p>
                <a href="https://wa.me/<?php echo e(config('leo.whatsapp')); ?>" class="btn btn--whatsapp" target="_blank" rel="noopener">Hubungi lewat WhatsApp</a>
            </div>
        <?php else: ?>
            <form class="form-card" method="POST" action="<?php echo e(route('daftar.kirim')); ?>" novalidate>
                <?php echo csrf_field(); ?>

                <?php if($errors->any()): ?>
                    <div class="form-alert" role="alert">
                        <strong>Mohon lengkapi data berikut:</strong>
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <fieldset>
                    <legend>Data Orang Tua</legend>
                    <div class="form-row">
                        <label class="field">
                            <span>Nama orang tua</span>
                            <input type="text" name="parent_name" value="<?php echo e(old('parent_name')); ?>" placeholder="Masukkan nama lengkap orang tua" autocomplete="name" required>
                        </label>
                        <label class="field">
                            <span>Nomor HP</span>
                            <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="Contoh: 081234567890" inputmode="tel" autocomplete="tel" required>
                        </label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Data Anak</legend>
                    <div class="form-row">
                        <label class="field">
                            <span>Nama anak</span>
                            <input type="text" name="child_name" value="<?php echo e(old('child_name')); ?>" placeholder="Masukkan nama lengkap anak" required>
                        </label>
                        <div class="field">
                            <span>Jenis kelamin</span>
                            <div class="pills">
                                <?php $__currentLoopData = ['Laki-laki', 'Perempuan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="pill">
                                        <input type="radio" name="gender" value="<?php echo e($g); ?>" <?php if(old('gender') === $g): echo 'checked'; endif; ?> required>
                                        <b><?php echo e($g); ?></b>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                        <label class="field">
                            <span>Usia anak</span>
                            <input type="text" name="age" value="<?php echo e(old('age')); ?>" placeholder="Contoh: 6 tahun" required>
                        </label>
                        <label class="field">
                            <span>Pilih paket</span>
                            <select name="package" required>
                                <option value="">Pilih paket</option>
                                <?php $__currentLoopData = $packageOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>" <?php if(old('package', $selectedPackage) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Pilihan Kelas</legend>
                    <div class="form-row">
                        <label class="field">
                            <span>Lokasi kolam</span>
                            <select name="location" required>
                                <option value="">Pilih lokasi</option>
                                <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($loc['pool']); ?>" <?php if(old('location') === $loc['pool']): echo 'selected'; endif; ?>><?php echo e($loc['pool']); ?> (<?php echo e($loc['area']); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </label>
                        <div class="field">
                            <span>Jadwal</span>
                            <div class="pills">
                                <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="pill">
                                        <input type="checkbox" name="schedule[]" value="<?php echo e($day); ?>" <?php if(in_array($day, old('schedule', []))): echo 'checked'; endif; ?>>
                                        <b><?php echo e($day); ?></b>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                    <label class="field">
                        <span>Kapan ingin mulai?</span>
                        <input type="date" name="start_date" value="<?php echo e(old('start_date')); ?>" min="<?php echo e(date('Y-m-d')); ?>" required>
                    </label>
                </fieldset>

                <!-- Tombol Submit Form -->
            <div class="form-submit">
                <button type="submit" class="btn btn--primary btn--lg">Daftar Sekarang</button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\Leo-Swimming-Backend-Perbaikan (4)\Project-Based-Learning-Leo-Swimming\resources\views/daftar.blade.php ENDPATH**/ ?>