<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Aula',         'description' => 'Ruangan besar untuk acara atau kegiatan dengan kapasitas banyak peserta.'],
            ['name' => 'Ruang Rapat',  'description' => 'Ruangan khusus untuk rapat dan pertemuan internal maupun eksternal.'],
            ['name' => 'Ruang Kelas',  'description' => 'Ruangan yang dipersiapkan untuk kegiatan belajar mengajar atau pelatihan.'],
        ];

        foreach ($types as $data) {
            RoomType::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
