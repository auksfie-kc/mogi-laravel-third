<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Http\Requests\ReservationRequest;
use App\Http\Requests\ReservationUpdateRequest;
use Illuminate\Support\Str;


class ReservationController extends Controller
{
    public function store(ReservationRequest $request)
    {
        $validated = $request->validated();

        // ログインユーザーを紐づけ
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'reserved';

        // 予約を作成して変数に格納
        $reservation = Reservation::create($validated);

        // 予約ごとにトークンを生成して保存
        $reservation->token = Str::random(40);
        $reservation->save();

        return redirect()->route('done');
    }

    // 既存の store() の下あたりに追記
    public function update(ReservationUpdateRequest $request, Reservation $reservation)
    {
        // ログインユーザー以外が更新できないように
        if ($reservation->user_id !== auth()->id()) {
            abort(403, '権限がありません。');
        }

        $reservation->update([
            'reservation_date' => $request->reservation_date,
            'reservation_time' => $request->reservation_time,
            'people' => $request->people,
        ]);

        return redirect()->route('mypage.index')->with('success', '予約情報を変更しました！');
    }

    public function destroy(Reservation $reservation)
    {
        // 自分の予約以外は削除できない
        if ($reservation->user_id !== auth()->id()) {
            abort(403, '権限がありません。');
        }

        $reservation->delete();

        return redirect()->route('mypage.index')->with('success', '予約をキャンセルしました。');
    }

    public function detail($id)
    {
        $reservation = Reservation::with('shop')->findOrFail($id);
        return view('user.reservation-detail', compact('reservation'));
    }
}