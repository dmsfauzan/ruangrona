<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Down Payment
    |--------------------------------------------------------------------------
    |
    | Persentase DP yang harus dibayar customer saat booking, dan batas waktu
    | pembayaran sebelum pesanan otomatis kedaluwarsa.
    |
    */

    'dp_percent' => (int) env('PAYMENT_DP_PERCENT', 50),

    'due_hours' => (int) env('PAYMENT_DUE_HOURS', 24),

    /*
    |--------------------------------------------------------------------------
    | Rekening Studio
    |--------------------------------------------------------------------------
    */

    'bank' => [
        'name' => env('PAYMENT_BANK_NAME', 'BCA'),
        'number' => env('PAYMENT_BANK_NUMBER', '2730408334'),
        'holder' => env('PAYMENT_BANK_HOLDER', 'Dimas Fauzan Dwiputra'),
    ],

    'whatsapp' => env('PAYMENT_WHATSAPP', '6281281330073'),
];
