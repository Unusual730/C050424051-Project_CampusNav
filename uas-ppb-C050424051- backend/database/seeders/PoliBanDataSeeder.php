<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoliBanDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // ── Hapus data lama (urutan reverse FK) ─────────────────────────────────
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('change_logs')->truncate();
        DB::table('navigation_edges')->truncate();
        DB::table('navigation_nodes')->truncate();
        DB::table('schedules')->truncate();
        DB::table('facilities')->truncate();
        DB::table('rooms')->truncate();
        DB::table('floors')->truncate();
        DB::table('buildings')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('Tabel lama dibersihkan. Memulai insert data POLIBAN...');

        // ════════════════════════════════════════════════════════════════════════
        // 1. BUILDINGS
        // ════════════════════════════════════════════════════════════════════════
        $buildingsData = [
            ['kode' => 'A', 'nama' => 'Kantor Pusat POLIBAN',                           'jumlah_lantai' => 2, 'lat' => -3.4385, 'lng' => 114.8438, 'deskripsi' => 'Pusat administrasi, rektorat, dan layanan akademik POLIBAN.'],
            ['kode' => 'B', 'nama' => 'Jurusan Teknik Sipil',                           'jumlah_lantai' => 3, 'lat' => -3.4390, 'lng' => 114.8432, 'deskripsi' => 'Gedung utama jurusan Teknik Sipil beserta ruang kuliah dan dosen.'],
            ['kode' => 'C', 'nama' => 'Gedung Teori Teknik Mesin',                      'jumlah_lantai' => 2, 'lat' => -3.4395, 'lng' => 114.8430, 'deskripsi' => 'Ruang kuliah teori untuk mahasiswa Teknik Mesin.'],
            ['kode' => 'D', 'nama' => 'Jurusan Teknik Elektro',                         'jumlah_lantai' => 3, 'lat' => -3.4388, 'lng' => 114.8440, 'deskripsi' => 'Gedung utama jurusan Teknik Elektro beserta lab komputer dan ruang jurusan.'],
            ['kode' => 'E', 'nama' => 'Gedung Teori Administrasi Bisnis',               'jumlah_lantai' => 2, 'lat' => -3.4368, 'lng' => 114.8455, 'deskripsi' => 'Ruang kuliah teori untuk mahasiswa Administrasi Bisnis.'],
            ['kode' => 'F', 'nama' => 'Jurusan Administrasi Bisnis',                    'jumlah_lantai' => 2, 'lat' => -3.4365, 'lng' => 114.8448, 'deskripsi' => 'Gedung utama jurusan Administrasi Bisnis.'],
            ['kode' => 'G', 'nama' => 'Gedung Teori Teknik Sipil',                      'jumlah_lantai' => 3, 'lat' => -3.4375, 'lng' => 114.8440, 'deskripsi' => 'Ruang kuliah teori untuk mahasiswa Teknik Sipil.'],
            ['kode' => 'H', 'nama' => 'Gedung Teori Teknik Elektro',                    'jumlah_lantai' => 3, 'lat' => -3.4370, 'lng' => 114.8438, 'deskripsi' => 'Ruang kuliah teori untuk mahasiswa Teknik Elektro.'],
            ['kode' => 'I', 'nama' => 'Bengkel Teknik Sipil',                           'jumlah_lantai' => 1, 'lat' => -3.4380, 'lng' => 114.8443, 'deskripsi' => 'Bengkel praktikum Teknik Sipil.'],
            ['kode' => 'J', 'nama' => 'Gedung J',                                       'jumlah_lantai' => 2, 'lat' => -3.4372, 'lng' => 114.8448, 'deskripsi' => 'Gedung serbaguna untuk kelas, seminar, dan pertemuan.'],
            ['kode' => 'K', 'nama' => 'Laboratorium Teknik Elektro',                    'jumlah_lantai' => 2, 'lat' => -3.4373, 'lng' => 114.8443, 'deskripsi' => 'Laboratorium elektronika, sistem tenaga, telekomunikasi, dan kendali.'],
            ['kode' => 'L', 'nama' => 'Bengkel Teknik Mesin Produksi',                  'jumlah_lantai' => 1, 'lat' => -3.4370, 'lng' => 114.8442, 'deskripsi' => 'Bengkel produksi mesin dan manufaktur.'],
            ['kode' => 'M', 'nama' => 'Bengkel Teknik Hidrolika Sipil',                 'jumlah_lantai' => 1, 'lat' => -3.4368, 'lng' => 114.8444, 'deskripsi' => 'Bengkel hidrolika dan konstruksi sipil.'],
            ['kode' => 'N', 'nama' => 'Teknik Pertambangan',                            'jumlah_lantai' => 2, 'lat' => -3.4378, 'lng' => 114.8460, 'deskripsi' => 'Gedung jurusan Teknik Pertambangan beserta laboratorium.'],
            ['kode' => 'O', 'nama' => 'Teknik Otomotif',                                'jumlah_lantai' => 2, 'lat' => -3.4378, 'lng' => 114.8458, 'deskripsi' => 'Gedung jurusan Teknik Otomotif.'],
            ['kode' => 'P', 'nama' => 'Teknik Alat Berat',                              'jumlah_lantai' => 2, 'lat' => -3.4365, 'lng' => 114.8450, 'deskripsi' => 'Gedung jurusan Teknik Alat Berat.'],
            ['kode' => 'Q', 'nama' => 'Gedung Serba Guna',                              'jumlah_lantai' => 1, 'lat' => -3.4370, 'lng' => 114.8458, 'deskripsi' => 'Gedung serbaguna untuk kegiatan kampus berskala besar.'],
            ['kode' => 'R', 'nama' => 'Gedung Pusat Penelitian dan P3M',                'jumlah_lantai' => 2, 'lat' => -3.4372, 'lng' => 114.8436, 'deskripsi' => 'Pusat Penelitian, Pengabdian, dan Penjaminan Mutu (P3M) POLIBAN.'],
            ['kode' => 'S', 'nama' => 'UPT PP, Koperasi, Lab ALKS & Komputer Bisnis',  'jumlah_lantai' => 1, 'lat' => -3.4378, 'lng' => 114.8434, 'deskripsi' => 'Unit Pelaksana Teknis pengembangan dan koperasi mahasiswa.'],
            ['kode' => 'T', 'nama' => 'UPT Lab Bahasa',                                 'jumlah_lantai' => 1, 'lat' => -3.4382, 'lng' => 114.8430, 'deskripsi' => 'Unit Pelaksana Teknis Laboratorium Bahasa POLIBAN.'],
            ['kode' => 'U', 'nama' => 'Jurusan Teknik Mesin',                           'jumlah_lantai' => 3, 'lat' => -3.4388, 'lng' => 114.8428, 'deskripsi' => 'Gedung utama jurusan Teknik Mesin beserta ruang kuliah dan jurusan.'],
            ['kode' => 'V', 'nama' => 'Bengkel Otomotif Modifikasi',                    'jumlah_lantai' => 1, 'lat' => -3.4382, 'lng' => 114.8458, 'deskripsi' => 'Bengkel modifikasi dan perawatan kendaraan bermotor.'],
            ['kode' => 'W', 'nama' => 'Jurusan Akuntansi',                              'jumlah_lantai' => 3, 'lat' => -3.4365, 'lng' => 114.8452, 'deskripsi' => 'Gedung utama jurusan Akuntansi beserta lab akuntansi.'],
            ['kode' => 'X', 'nama' => 'UPT TIK dan Lab Komputer Rekayasa',              'jumlah_lantai' => 2, 'lat' => -3.4372, 'lng' => 114.8446, 'deskripsi' => 'Pusat Teknologi Informasi dan Komunikasi serta laboratorium komputer rekayasa.'],
            ['kode' => 'Y', 'nama' => 'Perpustakaan POLIBAN',                           'jumlah_lantai' => 2, 'lat' => -3.4383, 'lng' => 114.8438, 'deskripsi' => 'Perpustakaan pusat POLIBAN dengan koleksi buku, jurnal, dan referensi digital.'],
        ];

        $buildingIds = [];
        foreach ($buildingsData as $b) {
            $buildingIds[$b['kode']] = DB::table('buildings')->insertGetId([
                'kode'          => $b['kode'],
                'nama'          => $b['nama'],
                'jumlah_lantai' => $b['jumlah_lantai'],
                'latitude'      => $b['lat'],
                'longitude'     => $b['lng'],
                'deskripsi'     => $b['deskripsi'],
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
        $this->command->info('  25 buildings inserted.');

        // ════════════════════════════════════════════════════════════════════════
        // 2. FLOORS
        // ════════════════════════════════════════════════════════════════════════
        $floorIds = []; // $floorIds['A'][1] = floor_id
        foreach ($buildingsData as $b) {
            for ($lantai = 1; $lantai <= $b['jumlah_lantai']; $lantai++) {
                $floorIds[$b['kode']][$lantai] = DB::table('floors')->insertGetId([
                    'building_id' => $buildingIds[$b['kode']],
                    'nomor_lantai' => $lantai,
                    'label'        => 'Lantai ' . $lantai,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }
        $this->command->info('  Floors inserted for all buildings.');

        // ════════════════════════════════════════════════════════════════════════
        // 3. ROOMS
        // ════════════════════════════════════════════════════════════════════════
        // Gedung tanpa ruangan: I, L, M, Q, V
        // Format: ['gedung', lantai, 'kode', 'nama', 'tipe', kapasitas]
        $allRooms = [
            // ── A: Kantor Pusat (2 lantai) ──────────────────────────────────────
            ['A', 1, 'A-101', 'Ruang Tata Usaha',           'kantor',  20],
            ['A', 1, 'A-102', 'Ruang Kepegawaian',          'kantor',  15],
            ['A', 1, 'A-103', 'Ruang Keuangan',             'kantor',  15],
            ['A', 2, 'A-201', 'Ruang Rektor',               'kantor',  10],
            ['A', 2, 'A-202', 'Ruang Wakil Rektor',         'kantor',  10],
            ['A', 2, 'A-203', 'Ruang Rapat Utama',          'aula',    30],

            // ── B: Jurusan Teknik Sipil (3 lantai) ──────────────────────────────
            ['B', 1, 'B-101', 'Kelas B-101',                'kelas',   40],
            ['B', 1, 'B-102', 'Kelas B-102',                'kelas',   40],
            ['B', 1, 'B-103', 'Ruang Dosen Teknik Sipil',   'kantor',  20],
            ['B', 2, 'B-201', 'Kelas B-201',                'kelas',   40],
            ['B', 2, 'B-202', 'Kelas B-202',                'kelas',   40],
            ['B', 2, 'B-203', 'Ruang Jurusan Teknik Sipil', 'kantor',  15],
            ['B', 3, 'B-301', 'Kelas B-301',                'kelas',   40],
            ['B', 3, 'B-302', 'Ruang Dosen Lantai 3',       'kantor',  15],

            // ── C: Gedung Teori Teknik Mesin (2 lantai) ─────────────────────────
            ['C', 1, 'C-101', 'Kelas C-101',                'kelas',   40],
            ['C', 1, 'C-102', 'Kelas C-102',                'kelas',   40],
            ['C', 2, 'C-201', 'Kelas C-201',                'kelas',   40],
            ['C', 2, 'C-202', 'Ruang Dosen Teknik Mesin',   'kantor',  15],

            // ── D: Jurusan Teknik Elektro (3 lantai) ────────────────────────────
            ['D', 1, 'D-101', 'Kelas D-101',                'kelas',   40],
            ['D', 1, 'D-102', 'Kelas D-102',                'kelas',   40],
            ['D', 1, 'D-103', 'Lab Komputer Elektro',       'lab',     30],
            ['D', 2, 'D-201', 'Kelas D-201',                'kelas',   40],
            ['D', 2, 'D-202', 'Kelas D-202',                'kelas',   40],
            ['D', 2, 'D-203', 'Ruang Jurusan Teknik Elektro','kantor', 15],
            ['D', 3, 'D-301', 'Kelas D-301',                'kelas',   40],
            ['D', 3, 'D-302', 'Ruang Dosen Teknik Elektro', 'kantor',  15],

            // ── E: Gedung Teori ADM Bisnis (2 lantai) ───────────────────────────
            ['E', 1, 'E-101', 'Kelas E-101',                'kelas',   40],
            ['E', 1, 'E-102', 'Kelas E-102',                'kelas',   40],
            ['E', 2, 'E-201', 'Kelas E-201',                'kelas',   40],
            ['E', 2, 'E-202', 'Ruang Dosen ADM Bisnis',     'kantor',  15],

            // ── F: Jurusan Administrasi Bisnis (2 lantai) ───────────────────────
            ['F', 1, 'F-101', 'Kelas F-101',                'kelas',   40],
            ['F', 1, 'F-102', 'Ruang Jurusan ADM Bisnis',   'kantor',  15],
            ['F', 2, 'F-201', 'Kelas F-201',                'kelas',   40],
            ['F', 2, 'F-202', 'Ruang Dosen ADM Bisnis',     'kantor',  15],

            // ── G: Gedung Teori Teknik Sipil (3 lantai) ─────────────────────────
            ['G', 1, 'G-101', 'Kelas G-101',                'kelas',   40],
            ['G', 1, 'G-102', 'Kelas G-102',                'kelas',   40],
            ['G', 2, 'G-201', 'Kelas G-201',                'kelas',   40],
            ['G', 2, 'G-202', 'Kelas G-202',                'kelas',   40],
            ['G', 3, 'G-301', 'Kelas G-301',                'kelas',   40],
            ['G', 3, 'G-302', 'Ruang Dosen Teknik Sipil',   'kantor',  15],

            // ── H: Gedung Teori Teknik Elektro (3 lantai) ───────────────────────
            ['H', 1, 'H-101', 'Kelas H-101',                'kelas',   40],
            ['H', 1, 'H-102', 'Kelas H-102',                'kelas',   40],
            ['H', 2, 'H-201', 'Kelas H-201',                'kelas',   40],
            ['H', 2, 'H-202', 'Kelas H-202',                'kelas',   40],
            ['H', 3, 'H-301', 'Kelas H-301',                'kelas',   40],
            ['H', 3, 'H-302', 'Ruang Dosen Teknik Elektro', 'kantor',  15],

            // ── J: Gedung J (2 lantai) ───────────────────────────────────────────
            ['J', 1, 'J-101', 'Kelas J-101',                'kelas',   40],
            ['J', 1, 'J-102', 'Ruang Seminar J',            'aula',    60],
            ['J', 2, 'J-201', 'Aula Kecil Gedung J',        'aula',    80],
            ['J', 2, 'J-202', 'Ruang Pertemuan J',          'aula',    40],

            // ── K: Lab Teknik Elektro (2 lantai) ────────────────────────────────
            ['K', 1, 'K-101', 'Lab Elektronika',            'lab',     30],
            ['K', 1, 'K-102', 'Lab Sistem Tenaga',          'lab',     30],
            ['K', 2, 'K-201', 'Lab Telekomunikasi',         'lab',     30],
            ['K', 2, 'K-202', 'Lab Kendali & Otomasi',      'lab',     30],

            // ── N: Teknik Pertambangan (2 lantai) ───────────────────────────────
            ['N', 1, 'N-101', 'Kelas N-101',                'kelas',   40],
            ['N', 1, 'N-102', 'Ruang Dosen Pertambangan',   'kantor',  15],
            ['N', 2, 'N-201', 'Kelas N-201',                'kelas',   40],
            ['N', 2, 'N-202', 'Lab Pertambangan',           'lab',     25],

            // ── O: Teknik Otomotif (2 lantai) ───────────────────────────────────
            ['O', 1, 'O-101', 'Kelas O-101',                'kelas',   40],
            ['O', 1, 'O-102', 'Ruang Dosen Otomotif',       'kantor',  15],
            ['O', 2, 'O-201', 'Kelas O-201',                'kelas',   40],
            ['O', 2, 'O-202', 'Ruang Jurusan Teknik Otomotif','kantor', 15],

            // ── P: Teknik Alat Berat (2 lantai) ─────────────────────────────────
            ['P', 1, 'P-101', 'Kelas P-101',                'kelas',   40],
            ['P', 1, 'P-102', 'Ruang Dosen Alat Berat',     'kantor',  15],
            ['P', 2, 'P-201', 'Kelas P-201',                'kelas',   40],
            ['P', 2, 'P-202', 'Ruang Workshop Alat Berat',  'lainnya', 30],

            // ── R: Gedung P3M (2 lantai) ─────────────────────────────────────────
            ['R', 1, 'R-101', 'Ruang Penelitian 1',         'kantor',  20],
            ['R', 1, 'R-102', 'Ruang Rapat P3M',            'aula',    30],
            ['R', 2, 'R-201', 'Ruang Penelitian 2',         'kantor',  20],
            ['R', 2, 'R-202', 'Ruang Arsip dan Dokumen',    'kantor',  10],

            // ── S: UPT Koperasi & Lab ALKS (1 lantai) ───────────────────────────
            ['S', 1, 'S-101', 'Lab ALKS',                   'lab',     30],
            ['S', 1, 'S-102', 'Koperasi Mahasiswa',         'kantor',  10],
            ['S', 1, 'S-103', 'Gudang Perlengkapan',        'lainnya',  5],

            // ── T: UPT Lab Bahasa (1 lantai) ────────────────────────────────────
            ['T', 1, 'T-101', 'Lab Bahasa 1',               'lab',     30],
            ['T', 1, 'T-102', 'Lab Bahasa 2',               'lab',     30],

            // ── U: Jurusan Teknik Mesin (3 lantai) ──────────────────────────────
            ['U', 1, 'U-101', 'Kelas U-101',                'kelas',   40],
            ['U', 1, 'U-102', 'Kelas U-102',                'kelas',   40],
            ['U', 2, 'U-201', 'Kelas U-201',                'kelas',   40],
            ['U', 2, 'U-202', 'Ruang Jurusan Teknik Mesin', 'kantor',  15],
            ['U', 3, 'U-301', 'Kelas U-301',                'kelas',   40],
            ['U', 3, 'U-302', 'Ruang Dosen Teknik Mesin',   'kantor',  15],

            // ── W: Jurusan Akuntansi (3 lantai) ─────────────────────────────────
            ['W', 1, 'W-101', 'Kelas W-101',                'kelas',   40],
            ['W', 1, 'W-102', 'Lab Akuntansi',              'lab',     30],
            ['W', 2, 'W-201', 'Kelas W-201',                'kelas',   40],
            ['W', 2, 'W-202', 'Ruang Dosen Akuntansi',      'kantor',  15],
            ['W', 3, 'W-301', 'Kelas W-301',                'kelas',   40],
            ['W', 3, 'W-302', 'Ruang Jurusan Akuntansi',    'kantor',  15],

            // ── X: UPT TIK & Lab Komputer (2 lantai) ────────────────────────────
            ['X', 1, 'X-101', 'Lab Komputer 1',             'lab',     30],
            ['X', 1, 'X-102', 'Lab Komputer 2',             'lab',     30],
            ['X', 2, 'X-201', 'Lab Komputer Rekayasa',      'lab',     30],
            ['X', 2, 'X-202', 'Ruang Server',               'kantor',   5],
            ['X', 2, 'X-203', 'Ruang TIK',                  'kantor',  10],

            // ── Y: Perpustakaan (2 lantai) ───────────────────────────────────────
            ['Y', 1, 'Y-101', 'Ruang Baca Umum',            'lainnya', 50],
            ['Y', 1, 'Y-102', 'Ruang Referensi',            'lainnya', 30],
            ['Y', 2, 'Y-201', 'Ruang Digital & Multimedia',  'lab',    30],
            ['Y', 2, 'Y-202', 'Ruang Diskusi',              'aula',    20],
        ];

        // Fasilitas berdasarkan tipe ruangan
        $fasilitasByTipe = [
            'kelas'   => ['AC', 'Proyektor', 'Papan Tulis', 'Kursi Mahasiswa'],
            'lab'     => ['AC', 'Peralatan Lab', 'Papan Tulis'],
            'aula'    => ['AC', 'Proyektor', 'Sound System', 'Podium'],
            'kantor'  => ['AC', 'Komputer', 'Meja Kerja'],
            'lainnya' => ['AC'],
            'mushola' => ['Sajadah', 'Mukena', 'Al-Quran'],
            'toilet'  => [],
        ];

        // Fasilitas khusus per kode ruangan (override)
        $fasilitasKhusus = [
            'D-103' => ['AC', 'Komputer (30 Unit)', 'Proyektor', 'Papan Tulis'],
            'K-101' => ['AC', 'Peralatan Elektronika', 'Osiloskop', 'Power Supply', 'Papan Tulis'],
            'K-102' => ['AC', 'Panel Listrik Praktikum', 'Transformer', 'Peralatan Kelistrikan'],
            'K-201' => ['AC', 'Perangkat Telekomunikasi', 'Spectrum Analyzer', 'Antena'],
            'K-202' => ['AC', 'PLC (Programmable Logic Controller)', 'Peralatan Kendali', 'HMI'],
            'S-101' => ['AC', 'Peralatan Lab ALKS', 'Komputer', 'Papan Tulis'],
            'T-101' => ['AC', 'Headphone', 'Monitor Siswa', 'Software Bahasa', 'Papan Tulis'],
            'T-102' => ['AC', 'Headphone', 'Monitor Siswa', 'Software Bahasa', 'Papan Tulis'],
            'W-102' => ['AC', 'Komputer Akuntansi (30 Unit)', 'Proyektor', 'Software Akuntansi'],
            'X-101' => ['AC', 'Komputer (30 Unit)', 'Proyektor', 'Papan Tulis'],
            'X-102' => ['AC', 'Komputer (30 Unit)', 'Proyektor', 'Papan Tulis'],
            'X-201' => ['AC', 'Komputer Rekayasa (30 Unit)', 'Proyektor', 'Software Engineering'],
            'X-202' => ['AC', 'Server Rack', 'UPS', 'Jaringan Fiber'],
            'Y-201' => ['AC', 'Komputer Akses Digital', 'Proyektor', 'Wi-Fi'],
        ];

        $statusCycle = ['tersedia', 'tersedia', 'tersedia', 'tersedia', 'tersedia', 'tersedia', 'digunakan', 'digunakan', 'digunakan', 'pemeliharaan'];
        $si = 0;

        $roomIds = []; // kode => id

        foreach ($allRooms as [$gedung, $lantai, $kode, $nama, $tipe, $kapasitas]) {
            $floorId = $floorIds[$gedung][$lantai];
            $status  = $statusCycle[$si % 10];
            $si++;

            $roomId = DB::table('rooms')->insertGetId([
                'floor_id'      => $floorId,
                'kode_ruangan'  => $kode,
                'nama'          => $nama,
                'tipe'          => $tipe,
                'kapasitas'     => $kapasitas,
                'status'        => $status,
                'alasan_status' => $status === 'pemeliharaan' ? 'Sedang dalam perbaikan dan perawatan.' : null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            $roomIds[$kode] = ['id' => $roomId, 'tipe' => $tipe];

            // Fasilitas
            $fasilitas = $fasilitasKhusus[$kode] ?? ($fasilitasByTipe[$tipe] ?? ['AC']);
            foreach ($fasilitas as $f) {
                DB::table('facilities')->insert([
                    'room_id'        => $roomId,
                    'nama_fasilitas' => $f,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }
        }

        $this->command->info('  ' . count($allRooms) . ' rooms + fasilitas inserted.');

        // ════════════════════════════════════════════════════════════════════════
        // 4. SCHEDULES (10 jadwal di beberapa ruangan kelas)
        // ════════════════════════════════════════════════════════════════════════
        $schedulesData = [
            // [kode_ruangan, hari, jam_mulai, jam_selesai, nama_kegiatan, nama_pengguna, tipe]
            ['B-101', 'senin',  '08:00', '10:00', 'Mekanika Tanah',          'Ir. Ahmad Fauzi, M.T.',      'rutin'],
            ['B-101', 'selasa', '10:00', '12:00', 'Struktur Beton I',        'Dr. Hj. Sari Dewi, M.T.',   'rutin'],
            ['B-201', 'rabu',   '13:00', '15:00', 'Hidrolika',               'Ir. Budiman, M.T.',          'rutin'],
            ['G-101', 'senin',  '10:00', '12:00', 'Matematika Teknik',       'Dr. Rahmat, M.Si.',          'rutin'],
            ['G-102', 'kamis',  '08:00', '10:00', 'Fisika Terapan',          'Drs. Hendra, M.T.',          'rutin'],
            ['D-101', 'selasa', '08:00', '10:00', 'Elektronika Dasar',       'Ir. Wulandari, M.T.',        'rutin'],
            ['D-201', 'rabu',   '10:00', '12:00', 'Sistem Kontrol',          'Dr. Suryadi, M.T.',          'rutin'],
            ['H-102', 'jumat',  '08:00', '10:00', 'Rangkaian Listrik',       'Ir. Yusuf Halim, M.T.',      'rutin'],
            ['E-101', 'senin',  '13:00', '15:00', 'Manajemen Bisnis',        'Dra. Nurhayati, M.M.',       'rutin'],
            ['F-101', 'kamis',  '10:00', '12:00', 'Pemasaran Jasa',          'Dr. Hj. Fitriani, M.M.',     'rutin'],
            ['W-101', 'selasa', '13:00', '15:00', 'Akuntansi Keuangan I',    'Drs. Sutrisno, M.Ak.',       'rutin'],
            ['W-201', 'rabu',   '08:00', '10:00', 'Auditing',                'Dr. Marlina, M.Ak.',         'rutin'],
            ['X-101', 'senin',  '10:00', '12:00', 'Pemrograman Web',         'Ir. Fadhlan, M.Kom.',        'rutin'],
            ['X-102', 'kamis',  '13:00', '15:00', 'Jaringan Komputer',       'Dr. Rizky, M.T.',            'rutin'],
            ['U-101', 'jumat',  '10:00', '12:00', 'Termodinamika',           'Ir. Bambang Setiawan, M.T.', 'rutin'],
            ['J-101', 'rabu',   '13:00', '15:00', 'Seminar Teknik Sipil',    'Tim Dosen',                  'rutin'],
            ['N-101', 'selasa', '08:00', '10:00', 'Teknik Eksplorasi',       'Ir. Syahdan, M.T.',          'rutin'],
            ['O-101', 'senin',  '08:00', '10:00', 'Motor Bakar',             'Ir. Gunawan, M.T.',          'rutin'],
            ['P-101', 'kamis',  '08:00', '10:00', 'Hydraulic System',        'Ir. Ferdiansyah, M.T.',      'rutin'],
            ['C-101', 'jumat',  '13:00', '15:00', 'Manufaktur Dasar',        'Ir. Dedy Kurniawan, M.T.',   'rutin'],
        ];

        $schedulesInserted = 0;
        foreach ($schedulesData as [$kode, $hari, $mulai, $selesai, $kegiatan, $pengguna, $tipe]) {
            if (!isset($roomIds[$kode])) {
                continue;
            }
            DB::table('schedules')->insert([
                'room_id'       => $roomIds[$kode]['id'],
                'hari'          => $hari,
                'jam_mulai'     => $mulai,
                'jam_selesai'   => $selesai,
                'nama_kegiatan' => $kegiatan,
                'nama_pengguna' => $pengguna,
                'tipe'          => $tipe,
                'tanggal'       => null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $schedulesInserted++;
        }

        $this->command->info("  {$schedulesInserted} schedules inserted.");

        // ════════════════════════════════════════════════════════════════════════
        // 5. NAVIGATION NODES
        // ════════════════════════════════════════════════════════════════════════
        // Start points kampus (dilampirkan ke floor 1 gedung A agar FK terpenuhi)
        $floorA1 = $floorIds['A'][1];

        $startPointNodes = [
            // [node_id, tipe, x, y, label, floor_key]
            ['POLIBAN-GERBANG-UTAMA',  'pintu_masuk', 0, 0, 'Gerbang Utama POLIBAN', $floorA1],
            ['POLIBAN-PARKIRAN-MOTOR', 'parkiran',     0, 0, 'Parkiran Motor',         $floorA1],
            ['POLIBAN-PARKIRAN-MOBIL', 'parkiran',     0, 0, 'Parkiran Mobil',         $floorA1],
            ['POLIBAN-LAPANGAN',       'pintu_masuk', 0, 0, 'Lapangan POLIBAN',       $floorA1],
        ];

        $nodeMap = []; // node_id => (exists)

        foreach ($startPointNodes as [$nodeId, $tipe, $x, $y, $label, $floorId]) {
            DB::table('navigation_nodes')->insert([
                'floor_id'   => $floorId,
                'node_id'    => $nodeId,
                'tipe'       => $tipe,
                'x'          => $x,
                'y'          => $y,
                'label'      => $label,
                'room_id'    => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $nodeMap[$nodeId] = true;
        }

        // Pintu masuk tiap gedung → dilampirkan ke floor 1 masing-masing gedung
        $buildingCodes = array_column($buildingsData, 'kode');
        foreach ($buildingCodes as $kode) {
            $nodeId  = "{$kode}-PINTU";
            $floorId = $floorIds[$kode][1];
            $namaGedung = collect($buildingsData)->firstWhere('kode', $kode)['nama'];

            DB::table('navigation_nodes')->insert([
                'floor_id'   => $floorId,
                'node_id'    => $nodeId,
                'tipe'       => 'pintu_masuk',
                'x'          => 0,
                'y'          => 0,
                'label'      => "Pintu Masuk {$namaGedung}",
                'room_id'    => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $nodeMap[$nodeId] = true;
        }

        $this->command->info('  Navigation nodes inserted (' . count($nodeMap) . ' nodes).');

        // ════════════════════════════════════════════════════════════════════════
        // 6. NAVIGATION EDGES
        // ════════════════════════════════════════════════════════════════════════
        // Koneksi antar node berdasarkan kedekatan posisi gedung di kampus.
        // Jarak dalam meter (perkiraan dari koordinat).
        $edges = [
            // Gerbang ke gedung terdekat
            ['POLIBAN-GERBANG-UTAMA', 'A-PINTU',  50],
            ['POLIBAN-GERBANG-UTAMA', 'D-PINTU',  55],
            ['POLIBAN-GERBANG-UTAMA', 'B-PINTU',  70],

            // Parkiran motor → gedung terdekat
            ['POLIBAN-PARKIRAN-MOTOR', 'D-PINTU',  60],
            ['POLIBAN-PARKIRAN-MOTOR', 'I-PINTU',  80],
            ['POLIBAN-PARKIRAN-MOTOR', 'A-PINTU',  90],

            // Parkiran mobil → gedung terdekat
            ['POLIBAN-PARKIRAN-MOBIL', 'A-PINTU',  100],
            ['POLIBAN-PARKIRAN-MOBIL', 'E-PINTU',  150],

            // Lapangan → gedung sekitar
            ['POLIBAN-LAPANGAN', 'I-PINTU',  30],
            ['POLIBAN-LAPANGAN', 'K-PINTU',  60],
            ['POLIBAN-LAPANGAN', 'G-PINTU',  55],
            ['POLIBAN-LAPANGAN', 'X-PINTU',  45],

            // Cluster inti (A, D, B, Y, S, R)
            ['A-PINTU', 'D-PINTU',  40],
            ['A-PINTU', 'Y-PINTU',  22],
            ['A-PINTU', 'R-PINTU',  45],
            ['A-PINTU', 'B-PINTU',  87],
            ['D-PINTU', 'B-PINTU',  50],
            ['D-PINTU', 'G-PINTU',  45],
            ['D-PINTU', 'S-PINTU',  65],
            ['D-PINTU', 'I-PINTU',  94],
            ['B-PINTU', 'C-PINTU',  61],
            ['B-PINTU', 'U-PINTU',  55],
            ['C-PINTU', 'U-PINTU',  82],
            ['C-PINTU', 'T-PINTU',  65],
            ['U-PINTU', 'T-PINTU',  25],

            // Cluster tengah (G, H, K, L, R, S, Y, T, I)
            ['G-PINTU', 'H-PINTU',  24],
            ['G-PINTU', 'K-PINTU',  24],
            ['G-PINTU', 'I-PINTU',  56],
            ['H-PINTU', 'L-PINTU',  44],
            ['H-PINTU', 'R-PINTU',  30],
            ['K-PINTU', 'L-PINTU',  15],
            ['K-PINTU', 'X-PINTU',  33],
            ['L-PINTU', 'X-PINTU',  45],
            ['S-PINTU', 'Y-PINTU',  51],
            ['S-PINTU', 'I-PINTU',  24],
            ['S-PINTU', 'T-PINTU',  56],
            ['T-PINTU', 'Y-PINTU',  56],
            ['R-PINTU', 'Y-PINTU',  22],
            ['R-PINTU', 'S-PINTU',  67],

            // Cluster timur (X, J, M, E, F, P, W)
            ['X-PINTU', 'J-PINTU',  25],
            ['J-PINTU', 'M-PINTU',  50],
            ['M-PINTU', 'E-PINTU',  125],
            ['E-PINTU', 'F-PINTU',  85],
            ['E-PINTU', 'Q-PINTU',  35],
            ['F-PINTU', 'P-PINTU',  25],
            ['P-PINTU', 'W-PINTU',  25],
            ['W-PINTU', 'E-PINTU',  45],

            // Cluster ujung timur (N, O, Q, V)
            ['Q-PINTU', 'N-PINTU',  90],
            ['Q-PINTU', 'O-PINTU',  90],
            ['N-PINTU', 'O-PINTU',  25],
            ['O-PINTU', 'V-PINTU',  45],
            ['V-PINTU', 'N-PINTU',  50],
        ];

        $edgesInserted = 0;
        foreach ($edges as [$from, $to, $jarak]) {
            if (!isset($nodeMap[$from]) || !isset($nodeMap[$to])) {
                continue;
            }
            DB::table('navigation_edges')->insert([
                'node_from'  => $from,
                'node_to'    => $to,
                'jarak'      => $jarak,
                'dua_arah'   => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $edgesInserted++;
        }

        $this->command->info("  {$edgesInserted} navigation edges inserted.");
        $this->command->info('✓ PoliBan data seeded successfully! Database siap digunakan.');
    }
}
