<?php

namespace App\Http\Controllers;

use App\Http\Requests\OwnerShopRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Shop;

class OwnerShopController extends Controller
{
    // 編集フォーム表示
    public function edit()
    {
        $owner = Auth::guard('owner')->user();
        $shop = $owner->shop; // オーナーが持つ店舗を取得

        return view('owner.owner-shop-edit', compact('shop'));
    }

    // 更新処理or店舗情報の登録
    public function update(OwnerShopRequest $request)
    {
        $owner = Auth::guard('owner')->user();
        $shop = $owner->shop;

        $data = $request->only(['name', 'area', 'genre', 'description', 'address', 'phone']);

        // 画像アップロード処理
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('shops', 'public');
            $data['image'] = 'storage/' . $path;
        }

        if ($shop) {
            // 既存店舗 → 更新
            $shop->update($data);
            $message = '店舗情報を更新しました。';
        } else {
            // 店舗未登録 → 新規作成
            $data['owner_id'] = $owner->id;
            Shop::create($data);
            $message = '店舗情報を登録しました。';
        }

        return redirect()->route('owner.shop.edit')->with('success', $message);
    }
}
