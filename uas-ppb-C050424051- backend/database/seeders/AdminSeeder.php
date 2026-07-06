<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'nama'     => 'Administrator',
            'username' => 'admin',
            'password' => bcrypt('admin123'),
        ]);

        Admin::create([
            'nama'     => 'Staff TU Poliban',
            'username' => 'tu_poliban',
            'password' => bcrypt('poliban2025'),
        ]);
    }
}
