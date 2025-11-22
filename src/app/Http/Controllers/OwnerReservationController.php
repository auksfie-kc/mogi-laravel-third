<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use Illuminate\Http\Request;

class OwnerReservationController extends Controller
{
    public function index()
    {
        $owner = Auth::guard('owner')->user();
        $shop = $owner->shop;

        // shop経由でreservationsを取得
        $reservations = $shop
            ? $shop->reservations()->with('user')->orderBy('reservation_date', 'asc')->get()
            : collect();

        return view('owner.owner-reservations-index', compact('reservations'));
    }

    public function confirm(Request $request, $reservation_id)
    {
        // 1. 予約を取得（shop と user の情報も一緒に）
        $reservation = Reservation::with(['shop', 'user'])->findOrFail($reservation_id);

        // 2. token が一致しているかチェック
        if ($request->token !== $reservation->token) {
            abort(403, '無効なQRコードです。'); // 不正アクセス防止
        }

        // 3. 確認画面に予約情報を渡す
        return view('owner.owner-reservations-confirm', compact('reservation'));
    }

    public function arrived($reservation_id)
    {
        // 1. 予約を取得
        $reservation = Reservation::findOrFail($reservation_id);

        // 2. ステータスを arrived に変更
        $reservation->status = 'arrived';
        $reservation->save();

        // 3. 完了メッセージとともに元の画面へ戻す
        return redirect()
            ->back()
            ->with('success', '来店確認を完了しました。（ステータス: arrived）');
    }
}
