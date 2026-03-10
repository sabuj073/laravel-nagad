<?php

return [
    'sandbox' => env('NAGAD_SANDBOX', true),

    'merchant_id' => env('NAGAD_MERCHANT_ID'),
    'merchant_number' => env('NAGAD_MERCHANT_NUMBER'),
    'public_key' => env('NAGAD_PUBLIC_KEY'),
    'private_key' => env('NAGAD_PRIVATE_KEY'),

    'callback_url' => env('NAGAD_CALLBACK_URL', url('/nagad/callback')),
    'success_url' => env('NAGAD_SUCCESS_URL', url('/nagad/success')),
    'fail_url' => env('NAGAD_FAIL_URL', url('/nagad/fail')),
];
