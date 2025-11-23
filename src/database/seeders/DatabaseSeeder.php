<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AdminSeeder::class,
            UserSeeder::class,
            OwnerSeeder::class,
            ShopSeeder::class,
            ReservationSeeder::class,
            FavoriteSeeder::class,
            ReviewsTableSeeder::class,
        ]);

    }
}
