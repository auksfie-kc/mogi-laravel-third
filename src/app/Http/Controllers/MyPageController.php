<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Favorite;


class MyPageController extends Controller
{
    public function index()
    {
        // ログインユーザーの予約一覧を取得
        $user = auth()->user();

        $reservations = Reservation::where('user_id', $user->id)
            ->where('status', 'reserved')
            ->with('shop') // 店舗情報も同時取得
            ->orderBy('reservation_date', 'asc')
            ->get();

        // お気に入り店舗を取得（Shopモデルと一緒に）
        $favorites = Favorite::where('user_id', $user->id)
            ->with('shop')
            ->get();

        return view('user.mypage', compact('user', 'reservations', 'favorites'));
    }

    public function arrived()
    {
        $user = auth()->user();

        // 来店済みだけ表示
        $reservations = Reservation::where('user_id', $user->id)
            ->where('status','arrived')
            ->orderBy('reservation_date', 'desc')
            ->get();

        // お気に入り店舗を取得（Shopモデルと一緒に）
        $favorites = Favorite::where('user_id', $user->id)
            ->with('shop')
            ->get();

        return view('user.mypage-arrived', compact('user', 'reservations', 'favorites'));
    }
}
