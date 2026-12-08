<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\CoreApi;

class MidtransQrisController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function chargeQris(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'gross_amount' => 'required|integer|min:100',
            'customer_name' => 'required|string',
            'customer_email' => 'nullable|email',
        ]);

        $params = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id' => $request->order_id,
                'gross_amount' => (int) $request->gross_amount,
            ],
            'customer_details' => [
                'first_name' => $request->customer_name,
                'email' => $request->customer_email ?? 'admin.leoswimming@gmail.com',
            ],
            'qris' => [
                'acquirer' => 'gopay',
            ],
        ];

        try {
            $response = CoreApi::charge($params);

            return response()->json([
                'status' => 'success',
                'order_id' => $response->order_id ?? $request->order_id,
                'transaction_status' => $response->transaction_status ?? null,
                'actions' => $response->actions ?? [],
                'raw' => $response,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}