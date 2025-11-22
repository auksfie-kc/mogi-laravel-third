<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Reservation;
use Illuminate\Http\Request;

class StripeController extends Controller
{
    // 決済ページへリダイレクト
    public function checkout($reservation_id)
    {
        // 予約情報を取得
        $reservation = Reservation::findOrFail($reservation_id);

        // Stripeの秘密鍵をセット
        Stripe::setApiKey(config('services.stripe.secret'));

        // Stripe Checkout セッション作成
        $session = Session::create([
            'payment_method_types' => ['card'],

            'line_items' => [[
                'price_data' => [
                    'currency' => 'jpy',
                    'product_data' => [
                        'name' => '予約料金', // 商品名
                    ],
                    'unit_amount' => 1000, // 金額（1000円）
                ],
                'quantity' => 1,
            ]],

            'mode' => 'payment',

            // 決済成功後に戻るURL
            'success_url' => route('checkout.success'),

            // キャンセル時に戻るURL
            'cancel_url'  => route('checkout.cancel'),
        ]);

        // Stripeの決済画面に飛ばす
        return redirect($session->url);
    }

    // 決済成功
    public function success()
    {
        return view('checkout.success');
    }

    // 決済キャンセル
    public function cancel()
    {
        return view('checkout.cancel');
    }
}
