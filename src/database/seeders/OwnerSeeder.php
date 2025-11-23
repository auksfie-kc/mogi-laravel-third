<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Owner;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (app()->isLocal()) {

            Owner::query()->delete();
            //テスト用１件
            Owner::create([
                'name' => 'test_owner',
                'email' => 'owner@example.com',
                'password' => Hash::make('owner'),
            ]);

            // ダミー20件
            Owner::factory()
                ->count(20)
                ->sequence(function ($sequence) {
                    return [
                        'name' => sprintf('owner_%02d', $sequence->index + 1),
                        'email' => sprintf('owner%02d@example.com', $sequence->index + 1),
                        'password' => Hash::make('owner'), // 固定パスワード
                        'created_at' => '2024-01-01 10:00:00',
                        'updated_at' => '2024-01-01 10:00:00',
                    ];
                })
                ->create();
        }
    }
}