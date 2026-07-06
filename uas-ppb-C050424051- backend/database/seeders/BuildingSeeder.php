<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        // Based on Politeknik Negeri Banjarmasin (POLIBAN) campus layout
        Building::create([
            'kode'         => 'GDA',
            'nama'         => 'Gedung Dekanat A (Teknik Elektro)',
            'jumlah_lantai' => 3,
            'deskripsi'    => 'Gedung utama Jurusan Teknik Elektro yang terdiri dari ruang kuliah, laboratorium, dan kantor dosen. Terletak di sisi timur kampus Poliban.',
            'foto'         => null,
        ]);

        Building::create([
            'kode'         => 'GDB',
            'nama'         => 'Gedung Dekanat B (Teknologi Informasi)',
            'jumlah_lantai' => 2,
            'deskripsi'    => 'Gedung Jurusan Teknologi Informasi yang berisi ruang kuliah, laboratorium komputer, dan ruang dosen. Terletak bersebelahan dengan Gedung A.',
            'foto'         => null,
        ]);
    }
}
