<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function pay()
{
    $data = [
        'store_id' => env('SSLCZ_STORE_ID'),
        'store_passwd' => env('SSLCZ_STORE_PASSWORD'),

        'total_amount' => 100,
        'currency' => 'BDT',
        'tran_id' => uniqid(),

        'success_url' => route('payment.success'),
        'fail_url' => route('payment.fail'),
        'cancel_url' => route('payment.cancel'),

        'cus_name' => 'Sabbir',
        'cus_email' => 'test@test.com',
        'cus_add1' => 'Dhaka',
        'cus_city' => 'Dhaka',
        'cus_country' => 'Bangladesh',
        'cus_phone' => '01700000000',

        'shipping_method' => 'NO',
        'product_name' => 'Demo Product',
        'product_category' => 'Demo',
        'product_profile' => 'general',
    ];

    $response = Http::asForm()->post(
        'https://sandbox.sslcommerz.com/gwprocess/v4/api.php',
        $data
    )->json();

    if (!empty($response['GatewayPageURL'])) {
        return redirect()->away($response['GatewayPageURL']);
    }

    return $response; // debug fallback
}

    public function success()
    {
        return "Payment Success";
    }

    public function fail()
    {
        return "Payment Failed";
    }

    public function cancel()
    {
        return "Payment Cancelled";
    }
}
