<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Reservation;
use App\Http\Requests\ReviewRequest;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create($reservation_id)
    {
        $reservation = Reservation::findOrFail($reservation_id);

        // 来店済み以外は評価できない
        if ($reservation->status !== 'arrived') {
            abort(403, '来店後にのみ評価できます。');
        }

        // 既にレビュー済みならエラー
        if ($reservation->review) {
            abort(403, 'この予約はすでにレビュー済みです。');
        }

        return view('user.shop-review', compact('reservation'));
    }

    public function store(ReviewRequest $request)
    {

        Review::create([
            'reservation_id' => $request->reservation_id,
            'user_id' => auth()->id(),
            'shop_id' => $request->shop_id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return redirect()->route('mypage.arrived')->with('success', 'レビューを投稿しました！');
    }
}
