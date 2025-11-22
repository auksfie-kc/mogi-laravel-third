<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Shop;
use Faker\Factory as Faker;

class ArrivedReservationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        $users = User::all();
        $shops = Shop::all();

        // ユーザー or ショップが0件なら実行しない
        if ($users->isEmpty() || $shops->isEmpty()) {
            echo "Users or Shops not found — ArrivedReservationsSeeder skipped.\n";
            return;
        }

        // 30件の来店済み予約を作成
        foreach (range(1, 30) as $i) {
            $user = $users->random();
            $shop = $shops->random();

            Reservation::create([
                'user_id'           => $user->id,
                'shop_id'           => $shop->id,
                'reservation_date'  => $faker->date(),
                'reservation_time'  => $faker->time(),
                'people'            => $faker->numberBetween(1, 4),
                'status'            => 'arrived',
            ]);
    }
}
}