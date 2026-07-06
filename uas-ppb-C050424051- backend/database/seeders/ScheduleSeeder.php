<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $scheduleData = [
            // GDA-201 - Ruang Kuliah A
            ['kode' => 'GDA-201', 'hari' => 'senin',  'mulai' => '07:30', 'selesai' => '10:00', 'kegiatan' => 'Matematika Teknik',       'pengguna' => 'Dr. Ahmad Fauzi',      'tipe' => 'rutin'],
            ['kode' => 'GDA-201', 'hari' => 'senin',  'mulai' => '10:15', 'selesai' => '12:45', 'kegiatan' => 'Elektronika Analog',      'pengguna' => 'Ir. Bambang Santoso',  'tipe' => 'rutin'],
            ['kode' => 'GDA-201', 'hari' => 'selasa', 'mulai' => '07:30', 'selesai' => '10:00', 'kegiatan' => 'Fisika Terapan',          'pengguna' => 'Dr. Siti Rahma',       'tipe' => 'rutin'],
            ['kode' => 'GDA-201', 'hari' => 'rabu',   'mulai' => '13:00', 'selesai' => '15:30', 'kegiatan' => 'Rangkaian Listrik',       'pengguna' => 'M. Ridwan, M.T.',      'tipe' => 'rutin'],
            ['kode' => 'GDA-201', 'hari' => 'kamis',  'mulai' => '07:30', 'selesai' => '10:00', 'kegiatan' => 'Kalkulus',                'pengguna' => 'Dr. Ahmad Fauzi',      'tipe' => 'rutin'],
            ['kode' => 'GDA-201', 'hari' => 'jumat',  'mulai' => '07:30', 'selesai' => '09:30', 'kegiatan' => 'Bahasa Inggris Teknik',   'pengguna' => 'Dewi Agustina, S.S.',  'tipe' => 'rutin'],

            // GDA-202 - Ruang Kuliah B
            ['kode' => 'GDA-202', 'hari' => 'senin',  'mulai' => '07:30', 'selesai' => '10:00', 'kegiatan' => 'Algoritma & Pemrograman','pengguna' => 'Reza Fauzan, S.Kom.',  'tipe' => 'rutin'],
            ['kode' => 'GDA-202', 'hari' => 'senin',  'mulai' => '10:15', 'selesai' => '12:45', 'kegiatan' => 'Sistem Operasi',          'pengguna' => 'M. Iqbal, M.Kom.',     'tipe' => 'rutin'],
            ['kode' => 'GDA-202', 'hari' => 'selasa', 'mulai' => '10:15', 'selesai' => '12:45', 'kegiatan' => 'Basis Data',             'pengguna' => 'Siti Noor, M.Kom.',    'tipe' => 'rutin'],
            ['kode' => 'GDA-202', 'hari' => 'rabu',   'mulai' => '07:30', 'selesai' => '10:00', 'kegiatan' => 'PPB (Pemrog. Mobile)',   'pengguna' => 'Dr. Reza Fauzan',      'tipe' => 'rutin'],
            ['kode' => 'GDA-202', 'hari' => 'kamis',  'mulai' => '10:15', 'selesai' => '12:45', 'kegiatan' => 'Jaringan Komputer',      'pengguna' => 'Arif Rahman, M.T.',    'tipe' => 'rutin'],

            // GDA-204 - Ruang Seminar
            ['kode' => 'GDA-204', 'hari' => 'senin',  'mulai' => '08:00', 'selesai' => '12:00', 'kegiatan' => 'Seminar Tugas Akhir',    'pengguna' => 'Panitia Jurusan',      'tipe' => 'sekali', 'tanggal' => '2026-06-16'],
            ['kode' => 'GDA-204', 'hari' => 'rabu',   'mulai' => '09:00', 'selesai' => '11:00', 'kegiatan' => 'Workshop IoT',           'pengguna' => 'Tim IoT Lab',          'tipe' => 'sekali', 'tanggal' => '2026-06-18'],

            // GDB-101 - Lab Komputer 1
            ['kode' => 'GDB-101', 'hari' => 'senin',  'mulai' => '07:30', 'selesai' => '10:00', 'kegiatan' => 'Praktikum Web',          'pengguna' => 'Reza Fauzan, S.Kom.',  'tipe' => 'rutin'],
            ['kode' => 'GDB-101', 'hari' => 'selasa', 'mulai' => '10:15', 'selesai' => '12:45', 'kegiatan' => 'Praktikum Algoritma',    'pengguna' => 'M. Iqbal, M.Kom.',     'tipe' => 'rutin'],
            ['kode' => 'GDB-101', 'hari' => 'rabu',   'mulai' => '13:00', 'selesai' => '15:30', 'kegiatan' => 'Praktikum Sistem Pakar', 'pengguna' => 'Dr. Siti Rahma',       'tipe' => 'rutin'],

            // GDB-102 - Lab Komputer 2
            ['kode' => 'GDB-102', 'hari' => 'senin',  'mulai' => '10:15', 'selesai' => '12:45', 'kegiatan' => 'Praktikum Basis Data',   'pengguna' => 'Siti Noor, M.Kom.',    'tipe' => 'rutin'],
            ['kode' => 'GDB-102', 'hari' => 'selasa', 'mulai' => '07:30', 'selesai' => '10:00', 'kegiatan' => 'Praktikum RPL',          'pengguna' => 'Arif Rahman, M.T.',    'tipe' => 'rutin'],
            ['kode' => 'GDB-102', 'hari' => 'kamis',  'mulai' => '13:00', 'selesai' => '15:30', 'kegiatan' => 'Praktikum Jaringan',     'pengguna' => 'Bambang Santoso',      'tipe' => 'rutin'],
        ];

        foreach ($scheduleData as $data) {
            $room = Room::where('kode_ruangan', $data['kode'])->first();
            if (! $room) {
                continue;
            }

            Schedule::create([
                'room_id'       => $room->id,
                'hari'          => $data['hari'],
                'jam_mulai'     => $data['mulai'],
                'jam_selesai'   => $data['selesai'],
                'nama_kegiatan' => $data['kegiatan'],
                'nama_pengguna' => $data['pengguna'],
                'tipe'          => $data['tipe'],
                'tanggal'       => $data['tanggal'] ?? null,
            ]);
        }
    }
}
