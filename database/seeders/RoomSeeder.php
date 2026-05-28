<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $aula        = RoomType::where('name', 'Aula')->first();
        $ruangRapat  = RoomType::where('name', 'Ruang Rapat')->first();
        $ruangKelas  = RoomType::where('name', 'Ruang Kelas')->first();

        $rooms = [
            [
                'room_type_id' => $aula->id,
                'name'         => 'Aula Utama',
                'code'         => 'AU-01',
                'capacity'     => 200,
                'location'     => 'Gedung A, Lantai 1',
                'description'  => 'Aula serbaguna berkapasitas besar, cocok untuk seminar dan acara resmi.',
                'is_active'    => true,
                'facilities'   => ['AC', 'Sound System', 'Microphone', 'Proyektor', 'Layar Proyektor',
                                   'WiFi', 'Meja Rapat', 'Kursi Lipat', 'Podium/Panggung'],
            ],
            [
                'room_type_id' => $ruangRapat->id,
                'name'         => 'Ruang Rapat Kecil',
                'code'         => 'RR-01',
                'capacity'     => 20,
                'location'     => 'Gedung B, Lantai 2',
                'description'  => 'Ruang rapat nyaman untuk pertemuan tim kecil dan diskusi internal.',
                'is_active'    => true,
                'facilities'   => ['AC', 'WiFi', 'TV/Monitor', 'Whiteboard', 'Spidol & Penghapus', 'Meja Rapat'],
            ],
            [
                'room_type_id' => $ruangKelas->id,
                'name'         => 'Ruang Kelas Pelatihan',
                'code'         => 'RK-01',
                'capacity'     => 40,
                'location'     => 'Gedung C, Lantai 1',
                'description'  => 'Ruang kelas yang dilengkapi komputer untuk pelatihan dan workshop.',
                'is_active'    => true,
                'facilities'   => ['AC', 'Proyektor', 'Layar Proyektor', 'WiFi', 'Komputer',
                                   'Whiteboard', 'Spidol & Penghapus', 'Kursi Lipat'],
            ],
        ];

        foreach ($rooms as $data) {
            $facilityNames = $data['facilities'];
            unset($data['facilities']);

            $room = Room::firstOrCreate(['code' => $data['code']], $data);

            $facilityIds = Facility::whereIn('name', $facilityNames)->pluck('id');
            $room->facilities()->sync($facilityIds);
        }
    }
}
