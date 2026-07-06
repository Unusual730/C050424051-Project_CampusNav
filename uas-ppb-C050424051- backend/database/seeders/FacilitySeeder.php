<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Room;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilityMap = [
            'GDA-101' => ['AC', 'Meja Kerja', 'Kursi', 'Komputer', 'Printer', 'WiFi'],
            'GDA-102' => ['AC', 'Meja Kerja', 'Kursi', 'Komputer', 'WiFi'],
            'GDA-103' => ['AC', 'Meja Kerja', 'Kursi', 'WiFi'],
            'GDA-104' => ['AC', 'Meja Kerja', 'Kursi', 'Komputer', 'Printer', 'WiFi', 'Lemari Arsip'],
            'GDA-201' => ['AC', 'Proyektor', 'Papan Tulis', 'Kursi Kuliah', 'WiFi', 'Mikrofon'],
            'GDA-202' => ['AC', 'Proyektor', 'Papan Tulis', 'Kursi Kuliah', 'WiFi'],
            'GDA-203' => ['Proyektor', 'Papan Tulis', 'Kursi Kuliah'],
            'GDA-204' => ['AC', 'Proyektor', 'Sound System', 'Kursi', 'Podium', 'WiFi', 'Papan Tulis'],
            'GDA-301' => ['AC', 'Osiloskop', 'Power Supply', 'Multimeter', 'Breadboard', 'WiFi', 'Meja Lab'],
            'GDA-302' => ['AC', 'Switch Manageable', 'Router', 'Komputer', 'WiFi', 'Kabel UTP', 'Meja Lab'],
            'GDB-101' => ['AC', 'Komputer (40 unit)', 'Proyektor', 'WiFi', 'Papan Tulis', 'Server'],
            'GDB-102' => ['AC', 'Komputer (40 unit)', 'Proyektor', 'WiFi', 'Papan Tulis', 'Server', 'Printer'],
            'GDB-201' => ['AC', 'Proyektor', 'Papan Tulis', 'Kursi Kuliah', 'WiFi'],
            'GDB-202' => ['AC', 'Proyektor', 'Papan Tulis', 'Kursi Kuliah', 'WiFi', 'Mikrofon'],
            'GDB-203' => ['AC', 'Meja Kerja', 'Kursi', 'Komputer', 'WiFi'],
        ];

        foreach ($facilityMap as $kode => $facilities) {
            $room = Room::where('kode_ruangan', $kode)->first();
            if (! $room) {
                continue;
            }

            foreach ($facilities as $namaFasilitas) {
                Facility::create([
                    'room_id'        => $room->id,
                    'nama_fasilitas' => $namaFasilitas,
                ]);
            }
        }
    }
}
