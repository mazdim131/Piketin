<?php

namespace App\Services\Midtrans;

use App\Models\PayKas;
use Midtrans\Snap;

class CreateSnapTokenService extends Midtrans
{
    public function __construct(protected PayKas $payKas)
    {
        parent::__construct();
    }

    public function getSnapToken(): string
    {
        // mengambil relasi:
        // with (dijalankan sebelum base query dieksekusi/sbelum proses pengambil data)
        // load dan loadMissing (mengambil relasi dari collection atau instance model/setelah base query dieksekusi)

        $this->payKas->loadMissing('user');
        $user = $this->payKas->user;

        $params = [
            'transaction_details' => [
                'order_id' => $this->payKas->order_code,
                'gross_amount' => (int) $this->payKas->price,
            ],

            'item_details' => [
                [
                    'id' => (string) $this->payKas->id,
                    'price' => (int) $this->payKas->price,
                    'quantity' => 1,
                    'name' => 'Pembayaran Kas',
                ],
            ],

            'customer_details' => [
                'first_name' => $user?->firstName ?? $user?->username ?? '-',
                'email' => $user?->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return $snapToken;
    }
}
