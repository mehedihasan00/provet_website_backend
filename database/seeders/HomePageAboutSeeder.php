<?php

namespace Database\Seeders;

use App\Models\HomePageAbout;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomePageAboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homeAboutData = [
            [
                'title' => 'About Provet',
                'slug' => 'about-provet',
                'description' => 'Provet Resources Ltd is committed to delivering premium-quality poultry feed and nutrition solutions to the agricultural industry. With decades of expertise, we specialize in formulating balanced, high-performance feeds that support healthy growth, improved immunity, and optimal productivity in poultry. At Provet Resources Ltd, we are dedicated to supporting the success of our partners through reliable products, technical expertise, and a strong commitment to innovation in poultry nutrition.',
                'image' => 'uploads/home-banner.jpg',
                'status' => 1
            ],
        ];

        foreach ($homeAboutData as $data) {
            HomePageAbout::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'image' => $data['image'],
                    'status' => $data['status']
                ]
            );
        }

    }
}
