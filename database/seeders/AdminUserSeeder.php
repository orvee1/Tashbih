<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['phone' => '01844466646'], // যেই ফোন দিয়ে লগইন করবে
            [
                'name'     => 'Khayrul Bashar',
                'email'    => 'me@kbashar.com',
                'password' => Hash::make('password123'), // পাসওয়ার্ড
                'is_admin' => true,
            ]
        );
    }
}
