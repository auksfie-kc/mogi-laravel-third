<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Shop::all();

        $areas = Shop::select('area')->distinct()->pluck('area');
        $genres = Shop::select('genre')->distinct()->pluck('genre');

        return view('user.shop-index', compact('shops', 'areas', 'genres'));
    }

    public function detail($id)
    {
        $shop = Shop::findOrFail($id);

        $reviews = $shop->reviews()
            ->with('user')                     // レビューしたユーザー情報
            ->orderBy('created_at', 'desc')    // 新しい順
            ->get();

        // ● 平均評価
        $averageRating = $shop->reviews()->avg('rating');

        return view('user.shop-detail', compact('shop', 'reviews', 'averageRating'));
    }

    public function search(Request $request)
    {
        $area = $request->input('area');
        $genre = $request->input('genre');
        $shopName = $request->input('shop_name');

        $areas = Shop::select('area')->distinct()->pluck('area');
        $genres = Shop::select('genre')->distinct()->pluck('genre');

        $shops = Shop::categorySearch($area, $genre)
            ->keywordSearch($shopName)
            ->get();

        return view('user.shop-index', compact('shops', 'areas', 'genres'));
    }
}
