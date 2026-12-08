<?php $__env->startSection('title', 'Pembayaran Pendaftaran | Leo Swimming Course'); ?>

<?php $__env->startSection('content'); ?>
<section class="section" style="padding: 56px 16px;">
    <div class="container" style="max-width: 680px; margin: 0 auto;">
        <div class="form-card" style="padding: 28px;">
            <p class="eyebrow">Leo Swimming Course</p>
            <h1>Selesaikan Pembayaran</h1>
            <p>Terima kasih, <strong><?php echo e($registration->parent_name); ?></strong>. Data pendaftaran untuk <strong><?php echo e($registration->child_name); ?></strong> sudah tersimpan.</p>

            <dl style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:24px 0;">
                <div><dt>Kode pendaftaran</dt><dd><strong><?php echo e($registration->code); ?></strong></dd></div>
                <div><dt>Paket</dt><dd><?php echo e($registration->package_label); ?></dd></div>
                <div><dt>Lokasi</dt><dd><?php echo e($registration->location); ?></dd></div>
                <div><dt>Total pembayaran</dt><dd><strong>Rp<?php echo e(number_format((int) $registration->payment_amount, 0, ',', '.')); ?></strong></dd></div>
            </dl>

            <?php if($alreadyPaid): ?>
                <div role="status" style="padding:14px;border-radius:8px;background:#e8f7ed;color:#176b35;">Pembayaran untuk pendaftaran ini sudah berhasil diterima.</div>
            <?php elseif($errorMessage): ?>
                <div role="alert" style="padding:14px;border-radius:8px;background:#fff1f0;color:#a12820;"><?php echo e($errorMessage); ?></div>
                <p>Silakan hubungi admin melalui WhatsApp untuk bantuan pembayaran.</p>
            <?php else: ?>
                <p>Status pembayaran: <strong><?php echo e(ucfirst($registration->payment_status)); ?></strong></p>
                <button id="pay-button" type="button" class="btn btn--primary btn--lg">Bayar Sekarang</button>
                <p style="font-size:13px;margin-top:12px;">Pembayaran diproses melalui Midtrans Sandbox untuk pengujian.</p>
            <?php endif; ?>

            <button type="button" id="btn-bayar-qris" class="btn btn-secondary btn-lg" style="margin-top:10px;">Bayar pakai QRIS</button>
            <div id="qris-result" style="margin-top: 12px;"></div>

            <a class="btn btn--whatsapp" style="display:inline-block;margin-top:18px;" target="_blank" rel="noopener"
               href="https://wa.me/<?php echo e(config('leo.whatsapp')); ?>?text=<?php echo e(rawurlencode('Halo Pak Leo, saya sudah mengisi pendaftaran Leo Swimming Course. Kode pendaftaran: '.$registration->code.'. Nama anak: '.$registration->child_name.'. Mohon informasi selanjutnya.')); ?>">Hubungi Pak Leo melalui WhatsApp</a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<?php if(!empty($snapToken)): ?>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo e(config('services.midtrans.client_key')); ?>"></script>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Tombol Bayar Sekarang (Midtrans Snap)
    const btnSnap = document.getElementById('pay-button') || document.getElementById('btn-bayar-sekarang');
    if (btnSnap) {
        btnSnap.addEventListener('click', function () {
            const snapToken = "<?php echo e($snapToken ?? ''); ?>";
            if (!snapToken || typeof window.snap === 'undefined') {
                alert('Snap token belum tersedia atau skrip Midtrans belum termuat.');
                return;
            }
            window.snap.pay(snapToken, {
                onSuccess: function () { window.location.reload(); },
                onPending: function () { window.location.reload(); },
                onError: function () { alert('Pembayaran gagal, silakan coba lagi.'); }
            });
        });
    }

    // 2. Tombol Bayar pakai QRIS
    const btnQris = document.getElementById('btn-bayar-qris');
    const resultBox = document.getElementById('qris-result');

    if (!btnQris || !resultBox) return;

    btnQris.addEventListener('click', async function () {
        btnQris.disabled = true;
        resultBox.innerHTML = '<p>Membuat kode QRIS...</p>';

        try {
            const response = await fetch("<?php echo e(route('midtrans.qris.charge')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    order_id: "<?php echo e($registration->code ?? ('LEO-' . $registration->id)); ?>-QR-" + Date.now(),
                    gross_amount: <?php echo e((int) ($registration->payment_amount ?? 10000)); ?>,
                    customer_name: "<?php echo e($registration->parent_name ?? 'Peserta Leo Swimming'); ?>",
                    customer_email: "<?php echo e($registration->email ?? 'admin.leoswimming@gmail.com'); ?>"
                })
            });

            const data = await response.json();

            if (!response.ok || data.status !== 'success') {
                resultBox.innerHTML = '<p style="color:#b91c1c;">Gagal membuat QRIS: ' + (data.message || 'Terjadi kesalahan') + '</p>';
                btnQris.disabled = false;
                return;
            }

            const qrAction = (data.actions || []).find(function (item) {
                return item.name === 'generate-qr-code';
            });

            if (qrAction && qrAction.url) {
                resultBox.innerHTML =
                    '<p>Scan QRIS di bawah ini (Order ID: <strong>' + data.order_id + '</strong>):</p>' +
                    '<img src="' + qrAction.url + '" alt="QR Code Midtrans" style="max-width:240px;border:1px solid #ddd;border-radius:8px;padding:6px;">';
            } else {
                resultBox.innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
            }
        } catch (err) {
            resultBox.innerHTML = '<p style="color:#b91c1c;">Error jaringan: ' + err.message + '</p>';
        } finally {
            btnQris.disabled = false;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Downloads\Leo-Swimming-Backend-Perbaikan (4)\Project-Based-Learning-Leo-Swimming\resources\views/payment.blade.php ENDPATH**/ ?>