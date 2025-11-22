<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Reservation;
use Faker\Factory as Faker;


class ReviewsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        //  arrived（来店済み）の予約だけ取得
        $arrivedReservations = Reservation::where('status', 'arrived')->get();

        if ($arrivedReservations->isEmpty()) {
            echo "No arrived reservations found. Seeder skipped.\n";
            return;
        }

        //  レビュー20件作成
        foreach (range(1, 20) as $i) {
            $reservation = $arrivedReservations->random();

            Review::create([
                'reservation_id' => $reservation->id,
                'user_id'        => $reservation->user_id,
                'shop_id'        => $reservation->shop_id,
                'rating'         => rand(1, 5),
                'comment'        => $faker->sentence(8),
            ]);
        }
    }
}
