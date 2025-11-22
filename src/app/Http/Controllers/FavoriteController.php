<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Shop;

class FavoriteController extends Controller
{
    public function store(Shop $shop)
    {
        $user = auth()->user();

        // すでにお気に入り登録済みならスキップ
        $exists = Favorite::where('user_id', $user->id)
            ->where('shop_id', $shop->id)
            ->exists();

        if (! $exists) {
            Favorite::create([
                'user_id' => $user->id,
                'shop_id' => $shop->id,
            ]);
        }

        return back();
    }

    // お気に入り解除（削除）
    public function destroy(Shop $shop)
    {
        $user = auth()->user();

        Favorite::where('user_id', $user->id)
            ->where('shop_id', $shop->id)
            ->delete();

        return back();
    }
}
