<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Shop;
use App\Models\Favorite;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::all();
        $shops = Shop::all();

        // 各ユーザーがランダムに数店舗をお気に入り登録
        foreach ($users as $user) {
            $favoriteShops = $shops->random(rand(1, min(3, $shops->count()))); // 各ユーザー1〜3店舗をランダム登録

            foreach ($favoriteShops as $shop) {
                Favorite::firstOrCreate([
                    'user_id' => $user->id,
                    'shop_id' => $shop->id,
                ]);
            }
        }
    }
}
