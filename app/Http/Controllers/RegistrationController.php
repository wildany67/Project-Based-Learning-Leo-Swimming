<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Support\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Throwable;
use Shuchkin\SimpleXLSXGen;

class RegistrationController extends Controller
{
    /** Menampilkan halaman pembayaran dan membuat Snap Token. */
    public function showPayment(Registration $registration)
    {
        if ($registration->payment_status === 'paid') {
            return view('payment', [
                'registration' => $registration,
                'snapToken' => null,
                'clientKey' => config('midtrans.client_key'),
                'alreadyPaid' => true,
                'errorMessage' => null,
            ]);
        }

        try {
            $this->configureMidtrans();
            $amount = $this->amountForPackage($registration->package_key);

            if (! $registration->midtrans_order_id || in_array($registration->payment_status, ['failed', 'expired'], true)) {
                $registration->midtrans_order_id = 'LSC-' . $registration->id . '-' . now()->format('YmdHis');
                $registration->snap_token = null;
                $registration->midtrans_transaction_id = null;
                $registration->payment_status = 'pending';
            }
            $registration->payment_amount = $amount;
            $registration->save();

            if ($registration->snap_token) {
                $token = $registration->snap_token;
            } else {
                $params = [
                'transaction_details' => [
                    'order_id' => $registration->midtrans_order_id,
                    'gross_amount' => $amount,
                ],
                'customer_details' => [
                    'first_name' => $registration->parent_name,
                    'phone' => $registration->phone,
                ],
                'item_details' => [[
                    'id' => $registration->package_key,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => mb_substr($registration->package_label, 0, 50),
                ]],
            ];

                $token = Snap::getSnapToken($params);
                $registration->snap_token = $token;
                $registration->save();
            }

            return view('payment', [
                'registration' => $registration,
                'snapToken' => $token,
                'clientKey' => config('midtrans.client_key'),
                'alreadyPaid' => false,
                'errorMessage' => null,
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal membuat transaksi Midtrans', [
                'registration_id' => $registration->id,
                'message' => $e->getMessage(),
            ]);

            return view('payment', [
                'registration' => $registration,
                'snapToken' => null,
                'clientKey' => config('midtrans.client_key'),
                'alreadyPaid' => false,
                'errorMessage' => 'Pembayaran belum dapat dibuat. Periksa konfigurasi Midtrans Sandbox atau hubungi admin.',
            ]);
        }
    }

    /** Endpoint notifikasi server-ke-server dari Midtrans. */
    public function notification(Request $request)
    {
        $payload = $request->all();
        $serverKey = (string) config('midtrans.server_key');

        if ($serverKey === '') {
            return response()->json(['message' => 'Midtrans server key belum diatur.'], 500);
        }

        $expected = hash('sha512',
            ($payload['order_id'] ?? '') .
            ($payload['status_code'] ?? '') .
            ($payload['gross_amount'] ?? '') .
            $serverKey
        );

        if (! isset($payload['signature_key']) || ! hash_equals($expected, (string) $payload['signature_key'])) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $registration = Registration::where('midtrans_order_id', $payload['order_id'] ?? '')->first();
        if (! $registration) {
            return response()->json(['message' => 'Pendaftaran tidak ditemukan.'], 404);
        }

        $receivedAmount = (int) round((float) ($payload['gross_amount'] ?? 0));
        if ($registration->payment_amount !== null && $receivedAmount !== (int) $registration->payment_amount) {
            return response()->json(['message' => 'Nominal transaksi tidak sesuai.'], 422);
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? 'pending');
        $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');

        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
            $wasAlreadyPaid = $registration->payment_status === 'paid';
            $registration->payment_status = 'paid';
            $registration->payment_checked = true;
            $registration->midtrans_transaction_id = $payload['transaction_id'] ?? null;
            $registration->payment_type = $payload['payment_type'] ?? null;
            $registration->paid_at = now();
            $registration->save();
            if (! $wasAlreadyPaid) {
                $registration->log('Pembayaran Midtrans berhasil.');
            }
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
            $registration->payment_status = $transactionStatus === 'expire' ? 'expired' : 'failed';
            $registration->midtrans_transaction_id = $payload['transaction_id'] ?? null;
            $registration->save();
            $registration->log('Pembayaran Midtrans ' . $registration->payment_status . '.');
        } else {
            $registration->payment_status = 'pending';
            $registration->midtrans_transaction_id = $payload['transaction_id'] ?? null;
            $registration->save();
        }

        return response()->json(['message' => 'Notifikasi berhasil diproses.']);
    }

    private function configureMidtrans(): void
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '' || (string) config('midtrans.client_key') === '') {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY wajib diisi.');
        }

        MidtransConfig::$serverKey = $serverKey;
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;
    }

    /** Ambil harga dari daftar paket aktif, bukan dari input harga browser. */
    private function amountForPackage(string $packageKey): int
    {
        foreach (SiteContent::packages() as $package) {
            foreach ($package['prices'] as $index => $row) {
                $number = preg_match('/\d+/', $row['label'], $matches) ? $matches[0] : (string) ($index + 1);
                $key = $package['key'] . '-' . $number;
                if ($key === $packageKey) {
                    $digits = preg_replace('/\D+/', '', (string) $row['price']);
                    $amount = (int) $digits;
                    if ($amount < 1) {
                        break;
                    }
                    return $amount;
                }
            }
        }

        throw new \RuntimeException('Harga paket tidak ditemukan. Periksa pengaturan paket di dashboard admin.');
    }
    public function exportExcel()
{
    $registrations = Registration::latest()->get();

    $rows = [
        [
            'No',
            'Kode Pendaftaran',
            'Nama Lengkap',
            'Usia',
            'No. WhatsApp',
            'Paket / Program',
            'Lokasi Kolam',
            'Total Biaya',
            'Status Pembayaran',
            'Tanggal Daftar',
        ]
    ];

    foreach ($registrations as $index => $item) {
        $rows[] = [
            $index + 1,
            $item->registration_code ?? ('REG-' . $item->id),
            $item->full_name ?? $item->name ?? '-',
            $item->age ?? '-',
            $item->phone ?? $item->whatsapp ?? '-',
            $item->program ?? $item->package ?? '-',
            $item->location ?? '-',
            $item->total_amount ?? $item->amount ?? 0,
            $item->payment_status ?? 'pending',
            optional($item->created_at)->format('d-m-Y H:i'),
        ];
    }

    $fileName = 'Data-Pendaftaran-Leo-Swimming-' . date('Y-m-d') . '.xlsx';

    return SimpleXLSXGen::fromArray($rows)->downloadAs($fileName);
}
}
