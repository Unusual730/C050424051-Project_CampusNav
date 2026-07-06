<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $gda = Building::where('kode', 'GDA')->first();
        $gdb = Building::where('kode', 'GDB')->first();

        $gdaL1 = Floor::where('building_id', $gda->id)->where('nomor_lantai', 1)->first();
        $gdaL2 = Floor::where('building_id', $gda->id)->where('nomor_lantai', 2)->first();
        $gdaL3 = Floor::where('building_id', $gda->id)->where('nomor_lantai', 3)->first();
        $gdbL1 = Floor::where('building_id', $gdb->id)->where('nomor_lantai', 1)->first();
        $gdbL2 = Floor::where('building_id', $gdb->id)->where('nomor_lantai', 2)->first();

        // ── GDA Lantai 1 ──
        Room::create([
            'floor_id'     => $gdaL1->id,
            'kode_ruangan' => 'GDA-101',
            'nama'         => 'Kantor Jurusan Teknik Elektro',
            'tipe'         => 'kantor',
            'kapasitas'    => 10,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 125.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdaL1->id,
            'kode_ruangan' => 'GDA-102',
            'nama'         => 'Ruang Dosen 1',
            'tipe'         => 'kantor',
            'kapasitas'    => 8,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 275.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdaL1->id,
            'kode_ruangan' => 'GDA-103',
            'nama'         => 'Ruang Dosen 2',
            'tipe'         => 'kantor',
            'kapasitas'    => 8,
            'status'       => 'digunakan',
            'alasan_status' => 'Sedang ada rapat koordinasi dosen',
            'posisi_x'     => 425.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdaL1->id,
            'kode_ruangan' => 'GDA-104',
            'nama'         => 'Ruang Administrasi',
            'tipe'         => 'kantor',
            'kapasitas'    => 6,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 575.0,
            'posisi_y'     => 145.0,
        ]);

        // ── GDA Lantai 2 ──
        Room::create([
            'floor_id'     => $gdaL2->id,
            'kode_ruangan' => 'GDA-201',
            'nama'         => 'Ruang Kuliah A',
            'tipe'         => 'kelas',
            'kapasitas'    => 40,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 140.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdaL2->id,
            'kode_ruangan' => 'GDA-202',
            'nama'         => 'Ruang Kuliah B',
            'tipe'         => 'kelas',
            'kapasitas'    => 40,
            'status'       => 'digunakan',
            'alasan_status' => 'Kelas Pemrograman Perangkat Bergerak - SIKC 4A',
            'posisi_x'     => 320.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdaL2->id,
            'kode_ruangan' => 'GDA-203',
            'nama'         => 'Ruang Kuliah C',
            'tipe'         => 'kelas',
            'kapasitas'    => 35,
            'status'       => 'pemeliharaan',
            'alasan_status' => 'Renovasi AC dan proyektor',
            'posisi_x'     => 500.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdaL2->id,
            'kode_ruangan' => 'GDA-204',
            'nama'         => 'Ruang Seminar',
            'tipe'         => 'aula',
            'kapasitas'    => 80,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 140.0,
            'posisi_y'     => 360.0,
        ]);

        // ── GDA Lantai 3 ──
        Room::create([
            'floor_id'     => $gdaL3->id,
            'kode_ruangan' => 'GDA-301',
            'nama'         => 'Laboratorium Elektronika',
            'tipe'         => 'lab',
            'kapasitas'    => 30,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 185.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdaL3->id,
            'kode_ruangan' => 'GDA-302',
            'nama'         => 'Laboratorium Jaringan Komputer',
            'tipe'         => 'lab',
            'kapasitas'    => 25,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 455.0,
            'posisi_y'     => 145.0,
        ]);

        // ── GDB Lantai 1 ──
        Room::create([
            'floor_id'     => $gdbL1->id,
            'kode_ruangan' => 'GDB-101',
            'nama'         => 'Laboratorium Komputer 1',
            'tipe'         => 'lab',
            'kapasitas'    => 40,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 210.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdbL1->id,
            'kode_ruangan' => 'GDB-102',
            'nama'         => 'Laboratorium Komputer 2',
            'tipe'         => 'lab',
            'kapasitas'    => 40,
            'status'       => 'digunakan',
            'alasan_status' => 'Praktikum Basis Data - Kelas TI-3B',
            'posisi_x'     => 530.0,
            'posisi_y'     => 145.0,
        ]);

        // ── GDB Lantai 2 ──
        Room::create([
            'floor_id'     => $gdbL2->id,
            'kode_ruangan' => 'GDB-201',
            'nama'         => 'Ruang Kuliah TI-A',
            'tipe'         => 'kelas',
            'kapasitas'    => 40,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 160.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdbL2->id,
            'kode_ruangan' => 'GDB-202',
            'nama'         => 'Ruang Kuliah TI-B',
            'tipe'         => 'kelas',
            'kapasitas'    => 40,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 380.0,
            'posisi_y'     => 145.0,
        ]);

        Room::create([
            'floor_id'     => $gdbL2->id,
            'kode_ruangan' => 'GDB-203',
            'nama'         => 'Ruang Dosen Teknologi Informasi',
            'tipe'         => 'kantor',
            'kapasitas'    => 6,
            'status'       => 'tersedia',
            'alasan_status' => null,
            'posisi_x'     => 570.0,
            'posisi_y'     => 145.0,
        ]);
    }
}
