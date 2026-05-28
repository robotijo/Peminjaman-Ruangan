<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            // Kenyamanan
            ['name' => 'AC',             'icon' => 'ti-snowflake',     'category' => 'Kenyamanan'],
            ['name' => 'Kipas Angin',    'icon' => 'ti-wind',          'category' => 'Kenyamanan'],
            ['name' => 'Toilet',         'icon' => 'ti-toilet-paper',  'category' => 'Kenyamanan'],

            // Teknologi
            ['name' => 'WiFi',           'icon' => 'ti-wifi',          'category' => 'Teknologi'],
            ['name' => 'Webcam',         'icon' => 'ti-camera',        'category' => 'Teknologi'],
            ['name' => 'TV/Monitor',     'icon' => 'ti-device-tv',     'category' => 'Teknologi'],
            ['name' => 'Komputer',       'icon' => 'ti-device-desktop','category' => 'Teknologi'],

            // Presentasi
            ['name' => 'Proyektor',           'icon' => 'ti-video',         'category' => 'Presentasi'],
            ['name' => 'Layar Proyektor',     'icon' => 'ti-screen-share',  'category' => 'Presentasi'],
            ['name' => 'Whiteboard',          'icon' => 'ti-writing',       'category' => 'Presentasi'],
            ['name' => 'Spidol & Penghapus',  'icon' => 'ti-pencil',        'category' => 'Presentasi'],

            // Audio
            ['name' => 'Sound System', 'icon' => 'ti-volume',       'category' => 'Audio'],
            ['name' => 'Microphone',   'icon' => 'ti-microphone',   'category' => 'Audio'],

            // Furnitur
            ['name' => 'Meja Rapat',       'icon' => 'ti-armchair',  'category' => 'Furnitur'],
            ['name' => 'Kursi Lipat',      'icon' => 'ti-armchair-2','category' => 'Furnitur'],
            ['name' => 'Podium/Panggung',  'icon' => 'ti-microphone-2','category' => 'Furnitur'],
        ];

        foreach ($facilities as $data) {
            Facility::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['is_active' => true])
            );
        }
    }
}
