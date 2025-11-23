<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Shop;

class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // 既存ユーザー・ショップからランダムに選ぶ
        $userIds = User::pluck('id')->toArray();
        $shopIds = Shop::pluck('id')->toArray();

        return [
            'user_id' => $this->faker->randomElement($userIds),
            'shop_id' => $this->faker->randomElement($shopIds),
            'reservation_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'reservation_time' => $this->faker->time('H:i'),
            'people' => $this->faker->numberBetween(1, 4),
            'status' => $this->faker->randomElement(
                [
                    'reserved',
                    'reserved',
                    'reserved',
                    'arrived',
                    'canceled',
                ]),
        ];
    }
}
