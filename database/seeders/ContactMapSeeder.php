<?php

namespace Database\Seeders;

use App\Models\ContactMap;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactMapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contactMapData = [
            [
                'address' => 'House-10, Road-7/A, Sector-3, Uttara, Dhaka-1230, Bangladesh',
                'google_map_link' => 'https://www.google.com/maps/place/Afsana+Tower/@23.8744889,90.402338,653m/data=!3m2!1e3!4b1!4m6!3m5!1s0x3755c52c6e283fd5:0x8501c1ceb7db0932!8m2!3d23.8744889!4d90.402338!16s%2Fg%2F11h_47lzzc!5m1!1e1?hl=en-US&entry=ttu',
                'map_embed_code' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d34696.54356660495!2d90.29529209220885!3d23.8975825642811!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c2518319a6b5%3A0x9a63951cef538e78!2sAshulia%20Bazar!5e0!3m2!1sen!2sbd!4v1779203186249!5m2!1sen!2sbd',
            ],
        ];

        foreach ($contactMapData as $data) {
            ContactMap::firstOrCreate(
                ['address' => $data['address']],
                [
                    'google_map_link' => $data['google_map_link'],
                    'map_embed_code' => $data['map_embed_code'],
                ]
            );
        }
    }
}
