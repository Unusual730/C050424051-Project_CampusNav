<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixBuildingDataSeeder extends Seeder
{
    public function run(): void
    {
        $buildings = [
            ['kode' => 'A', 'nama' => 'Kantor Pusat POLIBAN',                        'jumlah_lantai' => 3, 'latitude' => -3.296548,           'longitude' => 114.582129,          'deskripsi' => 'Gedung kantor pusat administrasi POLIBAN'],
            ['kode' => 'B', 'nama' => 'Jurusan Teknik Sipil',                        'jumlah_lantai' => 3, 'latitude' => -3.2969850092165838,  'longitude' => 114.58156949704009,  'deskripsi' => 'Gedung jurusan Teknik Sipil dan Kebumian POLIBAN'],
            ['kode' => 'C', 'nama' => 'Gedung Teori Teknik Mesin',                   'jumlah_lantai' => 2, 'latitude' => -3.297113585702511,   'longitude' => 114.58200158855588,  'deskripsi' => 'Gedung kuliah teori Jurusan Teknik Mesin'],
            ['kode' => 'D', 'nama' => 'Jurusan Teknik Elektro',                      'jumlah_lantai' => 3, 'latitude' => -3.296837719016367,   'longitude' => 114.58137374706912,  'deskripsi' => 'Gedung jurusan Teknik Elektro POLIBAN'],
            ['kode' => 'E', 'nama' => 'Gedung Teori Administrasi Bisnis',            'jumlah_lantai' => 2, 'latitude' => -3.294458819987141,   'longitude' => 114.58269541149278,  'deskripsi' => 'Gedung kuliah teori Jurusan Administrasi Bisnis'],
            ['kode' => 'F', 'nama' => 'Jurusan Administrasi Bisnis',                 'jumlah_lantai' => 2, 'latitude' => -3.2944258770231984,  'longitude' => 114.58242078717174,  'deskripsi' => 'Gedung jurusan Administrasi Bisnis POLIBAN'],
            ['kode' => 'G', 'nama' => 'Gedung Teori Teknik Sipil',                   'jumlah_lantai' => 3, 'latitude' => -3.2960735324306727,  'longitude' => 114.58195438283425,  'deskripsi' => 'Gedung kuliah teori Jurusan Teknik Sipil'],
            ['kode' => 'H', 'nama' => 'Gedung Teori Teknik Elektro',                 'jumlah_lantai' => 3, 'latitude' => -3.2957489100749777,  'longitude' => 114.58170815447058,  'deskripsi' => 'Gedung kuliah teori Jurusan Teknik Elektro'],
            ['kode' => 'I', 'nama' => 'Bengkel Teknik Sipil',                        'jumlah_lantai' => 1, 'latitude' => -3.29599644315099,    'longitude' => 114.58250429849205,  'deskripsi' => 'Bengkel praktikum Jurusan Teknik Sipil'],
            ['kode' => 'J', 'nama' => 'Bengkel Teknik Mesin Produksi',               'jumlah_lantai' => 1, 'latitude' => -3.2956242220358685,  'longitude' => 114.58261117181434,  'deskripsi' => 'Bengkel produksi Jurusan Teknik Mesin'],
            ['kode' => 'K', 'nama' => 'Laboratorium Teknik Elektro',                 'jumlah_lantai' => 2, 'latitude' => -3.295780895433764,   'longitude' => 114.58217658729859,  'deskripsi' => 'Laboratorium praktikum Jurusan Teknik Elektro'],
            ['kode' => 'L', 'nama' => 'Bengkel Teknik Elektro',                      'jumlah_lantai' => 1, 'latitude' => -3.295438198909104,   'longitude' => 114.58194366693346,  'deskripsi' => 'Bengkel Jurusan Teknik Elektro'],
            ['kode' => 'M', 'nama' => 'Bengkel Teknik Hidrolika Sipil',              'jumlah_lantai' => 1, 'latitude' => -3.295183532082267,   'longitude' => 114.58213339397467,  'deskripsi' => 'Bengkel hidrolika Jurusan Teknik Sipil'],
            ['kode' => 'N', 'nama' => 'Teknik Pertambangan',                         'jumlah_lantai' => 2, 'latitude' => -3.2953267929997883,  'longitude' => 114.58229030320305,  'deskripsi' => 'Gedung Jurusan Teknik Pertambangan POLIBAN'],
            ['kode' => 'O', 'nama' => 'Teknik Otomotif',                             'jumlah_lantai' => 2, 'latitude' => -3.295506555074883,   'longitude' => 114.58327551036164,  'deskripsi' => 'Gedung Jurusan Teknik Otomotif POLIBAN'],
            ['kode' => 'P', 'nama' => 'Teknik Alat Berat',                           'jumlah_lantai' => 2, 'latitude' => -3.2946657544803646,  'longitude' => 114.58255799490355,  'deskripsi' => 'Gedung Jurusan Teknik Alat Berat POLIBAN'],
            ['kode' => 'Q', 'nama' => 'Gedung Serbaguna (GSG POLIBAN)',              'jumlah_lantai' => 1, 'latitude' => -3.294776961191795,   'longitude' => 114.5831846914639,   'deskripsi' => 'Gedung Serbaguna POLIBAN untuk kegiatan mahasiswa'],
            ['kode' => 'R', 'nama' => 'Gedung P3M',                                  'jumlah_lantai' => 2, 'latitude' => -3.2962419590917427,  'longitude' => 114.58169152302362,  'deskripsi' => 'Pusat Penelitian dan Pengabdian Masyarakat POLIBAN'],
            ['kode' => 'S', 'nama' => 'UPT PP, Koperasi, Lab ALKS, Komp Bisnis',   'jumlah_lantai' => 1, 'latitude' => -3.296489347572449,   'longitude' => 114.58171293269692,  'deskripsi' => 'Unit Pelayanan Terpadu, Koperasi, dan Laboratorium Bisnis'],
            ['kode' => 'T', 'nama' => 'UPT Lab Bahasa',                              'jumlah_lantai' => 1, 'latitude' => -3.29719201882629,    'longitude' => 114.58117966173559,  'deskripsi' => 'Unit Pelaksana Teknis Laboratorium Bahasa POLIBAN'],
            ['kode' => 'U', 'nama' => 'Jurusan Teknik Mesin',                        'jumlah_lantai' => 3, 'latitude' => -3.2970728581016795,  'longitude' => 114.58112132368905,  'deskripsi' => 'Gedung jurusan Teknik Mesin POLIBAN'],
            ['kode' => 'V', 'nama' => 'Bengkel Otomotif Modifikasi',                 'jumlah_lantai' => 1, 'latitude' => -3.295150509128137,   'longitude' => 114.58358777985846,  'deskripsi' => 'Bengkel modifikasi kendaraan Jurusan Teknik Otomotif'],
            ['kode' => 'W', 'nama' => 'Jurusan Akuntansi',                           'jumlah_lantai' => 3, 'latitude' => -3.2945881763280798,  'longitude' => 114.582929968094,    'deskripsi' => 'Gedung jurusan Akuntansi POLIBAN'],
            ['kode' => 'X', 'nama' => 'UPT TIK (PUSKOM), Lab Komputer Rekayasa',   'jumlah_lantai' => 2, 'latitude' => -3.2955871977693114,  'longitude' => 114.58233602473406,  'deskripsi' => 'Unit Pelaksana Teknis TIK dan Laboratorium Komputer'],
            ['kode' => 'Y', 'nama' => 'Perpustakaan',                                'jumlah_lantai' => 2, 'latitude' => -3.2963314147225313,  'longitude' => 114.58182357598288,  'deskripsi' => 'Perpustakaan POLIBAN Banjarmasin'],
        ];

        // UPDATE buildings (preserves FK-linked rows in floors/rooms/schedules)
        foreach ($buildings as $b) {
            DB::table('buildings')->where('kode', $b['kode'])->update([
                'nama'          => $b['nama'],
                'jumlah_lantai' => $b['jumlah_lantai'],
                'latitude'      => $b['latitude'],
                'longitude'     => $b['longitude'],
                'deskripsi'     => $b['deskripsi'],
                'updated_at'    => now(),
            ]);
        }

        // Add missing floors per building (never delete existing floors — rooms may reference them)
        foreach ($buildings as $b) {
            $building = DB::table('buildings')->where('kode', $b['kode'])->first();
            if (!$building) continue;

            $existingNomors = DB::table('floors')
                ->where('building_id', $building->id)
                ->pluck('nomor_lantai')
                ->toArray();

            for ($n = 1; $n <= $b['jumlah_lantai']; $n++) {
                if (!in_array($n, $existingNomors)) {
                    DB::table('floors')->insert([
                        'building_id'  => $building->id,
                        'nomor_lantai' => $n,
                        'label'        => 'Lantai ' . $n,
                        'denah_svg'    => null,
                        'denah_image'  => null,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                }
            }
        }

        $this->command->info('✓ 25 gedung diupdate, lantai disesuaikan.');
    }
}
