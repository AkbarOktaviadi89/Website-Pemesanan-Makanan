<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Transaction;
use Carbon\Carbon;
use Exception;

class XenditWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            // Log webhook payload untuk debugging
            Log::info('Xendit webhook received', $request->all());

            // Verifikasi sumber webhook
            $token = $request->header('x-callback-token') ?? $request->header('X-CALLBACK-TOKEN');
            if ($token !== config('xendit.callback_token')) {
                Log::warning('Invalid webhook token', ['token' => $token]);
                return response()->json(['message' => 'Invalid token'], 401);
            }

            $payload = $request->all();
            $code    = $payload['external_id'] ?? null;
            $status  = strtoupper($payload['status'] ?? '');

            if (!$code) {
                Log::error('No external_id in webhook payload', $payload);
                return response()->json(['message' => 'No external_id'], 422);
            }

            Log::info("Processing webhook for code: {$code}, status: {$status}");

            // Gunakan database transaction untuk atomicity
            DB::beginTransaction();

            if ($status === 'PAID') {
                // Cek apakah order ada
                $orders = Order::where('code', $code)->with('menu')->get();
                if ($orders->isEmpty()) {
                    Log::error("No orders found for code: {$code}");
                    DB::rollback();
                    return response()->json(['message' => 'Order not found'], 404);
                }

                // Hitung total
                $totalAmount = $orders->sum(function ($order) {
                    return $order->quantity * $order->menu->price;
                });

                $paidAt = isset($payload['paid_at']) ? Carbon::parse($payload['paid_at']) : now();

                // Update orders
                foreach ($orders as $order) {
                    $order->update([
                        'status'             => 'Done',
                        'payment_status'     => 'PAID',
                        'paid_at'            => $paidAt,
                        'xendit_invoice_id'  => $payload['id'] ?? null,
                        'xendit_invoice_url' => $payload['invoice_url'] ?? null,
                        'paid_amount'        => $totalAmount,
                        'change_amount'      => 0,
                    ]);
                }

                // Update atau create transaksi
                $transactionData = [
                    'status'         => 'Done',
                    'payment_status' => 'PAID',
                    'paid_at'        => $paidAt,
                    'paid_amount'    => $totalAmount,
                    'change_amount'  => 0,
                    'xendit_invoice_id' => $payload['id'] ?? null,
                ];

                $transaction = Transaction::where('code', $code)->first();
                if ($transaction) {
                    $transaction->update($transactionData);
                    Log::info("Transaction updated for code: {$code}");
                } else {
                    // Jika transaksi belum ada, buat baru
                    $transactionData['code'] = $code;
                    $transactionData['total_amount'] = $totalAmount;
                    // Tambahkan field lain yang diperlukan sesuai model Transaction Anda
                    
                    Transaction::create($transactionData);
                    Log::info("Transaction created for code: {$code}");
                }

            } elseif ($status === 'EXPIRED') {
                Order::where('code', $code)->update([
                    'status'         => 'Canceled',
                    'payment_status' => 'EXPIRED',
                ]);

                // Update atau create transaksi untuk status expired
                $transaction = Transaction::where('code', $code)->first();
                if ($transaction) {
                    $transaction->update([
                        'status'         => 'Canceled',
                        'payment_status' => 'EXPIRED',
                    ]);
                } else {
                    Log::warning("Transaction not found for expired order: {$code}");
                }

                Log::info("Order and transaction marked as expired for code: {$code}");

            } else {
                // Status lain (PENDING, CREATED, dll)
                Order::where('code', $code)->update([
                    'payment_status' => $status,
                ]);

                $transaction = Transaction::where('code', $code)->first();
                if ($transaction) {
                    $transaction->update([
                        'payment_status' => $status,
                    ]);
                }

                Log::info("Payment status updated to {$status} for code: {$code}");
            }

            DB::commit();
            Log::info("Webhook processed successfully for code: {$code}");

            // Response cepat untuk Xendit
            return response()->json(['message' => 'ok'], 200);

        } catch (Exception $e) {
            DB::rollback();
            Log::error('Webhook processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payload' => $request->all()
            ]);

            // Tetap return 200 agar Xendit tidak retry jika error adalah business logic
            // Kecuali jika Anda ingin Xendit retry pada error tertentu
            return response()->json(['message' => 'ok'], 200);
        }
    }
}