<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Shop;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'reservation_id' => null,
            'user_id'        => null,
            'shop_id'        => null,
            'rating'         => $this->faker->numberBetween(1, 5),
            'comment'        => $this->faker->sentence(10),
        ];
    }
}
