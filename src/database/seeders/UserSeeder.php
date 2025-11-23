<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // 固定のテストユーザー1件
        User::create([
            'name' => 'test_user',
            'email' => 'test_user@example.com',
            'password' => Hash::make('password'),
        ]);

        // 10人のダミーユーザーを作成
        User::factory()->count(10)->create();
    }
}