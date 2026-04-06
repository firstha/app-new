<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;
  use Midtrans\Notification;

class PaymentController extends Controller
{
    public function createTransaction($loanId)
    {
        $loan = Loan::findOrFail($loanId);

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'LOAN-' . $loan->id . '-' . time(),
                'gross_amount' => $loan->amount,
            ],
            'customer_details' => [
                'name' => $loan->user->name,
                'email' => $loan->user->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $loan->update([
            'payment_token' => $snapToken
        ]);

        return response()->json([
            'snap_token' => $snapToken
        ]);
    }
  

    public function callback(Request $request)
    {
        $notif = new Notification();

        $orderId = $notif->order_id;
        $status = $notif->transaction_status;

        $loanId = explode('-', $orderId)[1];
        $loan = Loan::find($loanId);

        if ($status == 'settlement') {
            $loan->update(['payment_status' => 'paid']);
        } elseif ($status == 'pending') {
            $loan->update(['payment_status' => 'pending']);
        } else {
            $loan->update(['payment_status' => 'failed']);
        }

        return response()->json(['message' => 'OK']);
    }
    public function pay($id)
{
    try {
        return $this->createTransaction($id);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ], 500);
    }
}
}