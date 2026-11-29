<?php

namespace App\Http\Controllers;

use App\Models\PayKas;
use App\Services\Midtrans\CallbackService;
use App\Services\Midtrans\CreateSnapTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $payKas = PayKas::create([
            'id_user' => Auth::id(),
            'price' => $validated['price'],
            'order_code' => 'ORD-'.now()->format('ymdHis').'-'.strtoupper(Str::random(4)),
            'status' => 'Pending',
            'payment_method' => 'QRIS',
        ]);

        $snapToken = (new CreateSnapTokenService($payKas))->getSnapToken();

        $payKas->update(['snap_code' => $snapToken]);

        return response()->json([
            'snap_token' => $snapToken,
            'order_code' => $payKas->order_code,
        ]);
    }

    public function receive(Request $request)
    {
        $callback = new CallbackService;

        if (! $callback->isSignatureKeyVerified()) {
            return response()->json([
                'error' => true,
                'message' => 'Signature key not verified.',
            ], 403);
        }

        $payKas = $callback->getPayKas();

        if (! $payKas) {
            return response()->json([
                'error' => true,
                'message' => 'Order not found.',
            ], 404);
        }

        $notification = $callback->getNotification();

        if ($callback->isSuccess()) {
            $payKas->update([
                'status' => 'Done',
                'paid_code' => $notification->transaction_id ?? $payKas->paid_code,
                'paid_date' => now(),
                'payment_method' => $callback->getPaymentType() ?: $payKas->payment_method,
            ]);
        } elseif ($callback->isExpire() || $callback->isCancelled()) {
            $payKas->update(['status' => 'Pending']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification successfully processed.',
        ]);
    }
}
