<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,      // admin tidak dihapus
            PoliBanDataSeeder::class, // data real POLIBAN (buildings, floors, rooms, dll)
        ]);
    }
}
