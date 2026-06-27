<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'provet_admin',
                'name' => 'Provet Admin',
                'image_link' => '/uploads/provet-icon.png',
                'password' => '123',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                [
                    'name' => $user['name'],
                    'image_link' => $user['image_link'],
                    'password' => Hash::make($user['password']),
                ]
            );
        }
    }
}
