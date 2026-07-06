<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Floor;
use Illuminate\Database\Seeder;

class FloorSeeder extends Seeder
{
    public function run(): void
    {
        $gda = Building::where('kode', 'GDA')->first();
        $gdb = Building::where('kode', 'GDB')->first();

        // GDA - 3 lantai
        Floor::create([
            'building_id'  => $gda->id,
            'nomor_lantai' => 1,
            'label'        => 'Lantai 1 - Pintu Masuk & Kantor',
            'denah_svg'    => $this->getSvgGDA1(),
            'denah_image'  => null,
        ]);

        Floor::create([
            'building_id'  => $gda->id,
            'nomor_lantai' => 2,
            'label'        => 'Lantai 2 - Ruang Kuliah',
            'denah_svg'    => $this->getSvgGDA2(),
            'denah_image'  => null,
        ]);

        Floor::create([
            'building_id'  => $gda->id,
            'nomor_lantai' => 3,
            'label'        => 'Lantai 3 - Laboratorium',
            'denah_svg'    => $this->getSvgGDA3(),
            'denah_image'  => null,
        ]);

        // GDB - 2 lantai
        Floor::create([
            'building_id'  => $gdb->id,
            'nomor_lantai' => 1,
            'label'        => 'Lantai 1 - Pintu Masuk & Lab Komputer',
            'denah_svg'    => $this->getSvgGDB1(),
            'denah_image'  => null,
        ]);

        Floor::create([
            'building_id'  => $gdb->id,
            'nomor_lantai' => 2,
            'label'        => 'Lantai 2 - Ruang Kuliah & Dosen',
            'denah_svg'    => $this->getSvgGDB2(),
            'denah_image'  => null,
        ]);
    }

    // Simple SVG floor plans for GDA Lantai 1
    private function getSvgGDA1(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500">
  <!-- Background -->
  <rect width="800" height="500" fill="#f5f5f5" stroke="#333" stroke-width="2"/>
  <!-- Corridor horizontal -->
  <rect x="50" y="220" width="700" height="60" fill="#e0e0e0" stroke="#999" stroke-width="1"/>
  <text x="380" y="255" text-anchor="middle" font-size="12" fill="#666">Koridor Utama</text>
  <!-- Rooms top row -->
  <rect id="GDA-101" x="60" y="80" width="130" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="125" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-101</text>
  <text x="125" y="158" text-anchor="middle" font-size="10" fill="#666">Kantor Jurusan</text>
  <rect id="GDA-102" x="210" y="80" width="130" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="275" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-102</text>
  <text x="275" y="158" text-anchor="middle" font-size="10" fill="#666">R. Dosen 1</text>
  <rect id="GDA-103" x="360" y="80" width="130" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="425" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-103</text>
  <text x="425" y="158" text-anchor="middle" font-size="10" fill="#666">R. Dosen 2</text>
  <rect id="GDA-104" x="510" y="80" width="130" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="575" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-104</text>
  <text x="575" y="158" text-anchor="middle" font-size="10" fill="#666">R. Administrasi</text>
  <!-- Stairs -->
  <rect x="660" y="80" width="80" height="130" fill="#ccc" stroke="#555" stroke-width="2" rx="4"/>
  <text x="700" y="140" text-anchor="middle" font-size="10" fill="#333">Tangga</text>
  <!-- Entrance -->
  <rect x="350" y="420" width="100" height="60" fill="#4CAF50" stroke="#388E3C" stroke-width="2" rx="4"/>
  <text x="400" y="455" text-anchor="middle" font-size="11" fill="#fff">Pintu Masuk</text>
  <!-- Toilets bottom -->
  <rect x="60" y="295" width="80" height="90" fill="#e3f2fd" stroke="#555" stroke-width="2" rx="4"/>
  <text x="100" y="345" text-anchor="middle" font-size="10" fill="#333">Toilet</text>
</svg>
SVG;
    }

    private function getSvgGDA2(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500">
  <rect width="800" height="500" fill="#f5f5f5" stroke="#333" stroke-width="2"/>
  <rect x="50" y="220" width="700" height="60" fill="#e0e0e0" stroke="#999" stroke-width="1"/>
  <text x="380" y="255" text-anchor="middle" font-size="12" fill="#666">Koridor Lantai 2</text>
  <rect id="GDA-201" x="60" y="80" width="160" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="140" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-201</text>
  <text x="140" y="158" text-anchor="middle" font-size="10" fill="#666">Ruang Kuliah A</text>
  <rect id="GDA-202" x="240" y="80" width="160" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="320" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-202</text>
  <text x="320" y="158" text-anchor="middle" font-size="10" fill="#666">Ruang Kuliah B</text>
  <rect id="GDA-203" x="420" y="80" width="160" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="500" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-203</text>
  <text x="500" y="158" text-anchor="middle" font-size="10" fill="#666">Ruang Kuliah C</text>
  <rect x="600" y="80" width="80" height="130" fill="#ccc" stroke="#555" stroke-width="2" rx="4"/>
  <text x="640" y="140" text-anchor="middle" font-size="10" fill="#333">Tangga</text>
  <rect id="GDA-204" x="60" y="295" width="160" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="140" y="360" text-anchor="middle" font-size="11" fill="#333">GDA-204</text>
  <text x="140" y="378" text-anchor="middle" font-size="10" fill="#666">Ruang Seminar</text>
  <rect x="240" y="295" width="80" height="130" fill="#e3f2fd" stroke="#555" stroke-width="2" rx="4"/>
  <text x="280" y="360" text-anchor="middle" font-size="10" fill="#333">Toilet</text>
</svg>
SVG;
    }

    private function getSvgGDA3(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500">
  <rect width="800" height="500" fill="#f5f5f5" stroke="#333" stroke-width="2"/>
  <rect x="50" y="220" width="700" height="60" fill="#e0e0e0" stroke="#999" stroke-width="1"/>
  <text x="380" y="255" text-anchor="middle" font-size="12" fill="#666">Koridor Lantai 3</text>
  <rect id="GDA-301" x="60" y="80" width="250" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="185" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-301</text>
  <text x="185" y="158" text-anchor="middle" font-size="10" fill="#666">Lab Elektronika</text>
  <rect id="GDA-302" x="330" y="80" width="250" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="455" y="140" text-anchor="middle" font-size="11" fill="#333">GDA-302</text>
  <text x="455" y="158" text-anchor="middle" font-size="10" fill="#666">Lab Jaringan</text>
  <rect x="600" y="80" width="80" height="130" fill="#ccc" stroke="#555" stroke-width="2" rx="4"/>
  <text x="640" y="140" text-anchor="middle" font-size="10" fill="#333">Tangga</text>
</svg>
SVG;
    }

    private function getSvgGDB1(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500">
  <rect width="800" height="500" fill="#f5f5f5" stroke="#333" stroke-width="2"/>
  <rect x="50" y="220" width="700" height="60" fill="#e0e0e0" stroke="#999" stroke-width="1"/>
  <text x="380" y="255" text-anchor="middle" font-size="12" fill="#666">Koridor GDB Lantai 1</text>
  <rect id="GDB-101" x="60" y="80" width="300" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="210" y="140" text-anchor="middle" font-size="11" fill="#333">GDB-101</text>
  <text x="210" y="158" text-anchor="middle" font-size="10" fill="#666">Lab Komputer 1</text>
  <rect id="GDB-102" x="380" y="80" width="300" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="530" y="140" text-anchor="middle" font-size="11" fill="#333">GDB-102</text>
  <text x="530" y="158" text-anchor="middle" font-size="10" fill="#666">Lab Komputer 2</text>
  <rect x="350" y="420" width="100" height="60" fill="#4CAF50" stroke="#388E3C" stroke-width="2" rx="4"/>
  <text x="400" y="455" text-anchor="middle" font-size="11" fill="#fff">Pintu Masuk</text>
  <rect x="660" y="80" width="80" height="130" fill="#ccc" stroke="#555" stroke-width="2" rx="4"/>
  <text x="700" y="140" text-anchor="middle" font-size="10" fill="#333">Tangga</text>
</svg>
SVG;
    }

    private function getSvgGDB2(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500">
  <rect width="800" height="500" fill="#f5f5f5" stroke="#333" stroke-width="2"/>
  <rect x="50" y="220" width="700" height="60" fill="#e0e0e0" stroke="#999" stroke-width="1"/>
  <text x="380" y="255" text-anchor="middle" font-size="12" fill="#666">Koridor GDB Lantai 2</text>
  <rect id="GDB-201" x="60" y="80" width="200" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="160" y="140" text-anchor="middle" font-size="11" fill="#333">GDB-201</text>
  <text x="160" y="158" text-anchor="middle" font-size="10" fill="#666">Ruang Kuliah TI-A</text>
  <rect id="GDB-202" x="280" y="80" width="200" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="380" y="140" text-anchor="middle" font-size="11" fill="#333">GDB-202</text>
  <text x="380" y="158" text-anchor="middle" font-size="10" fill="#666">Ruang Kuliah TI-B</text>
  <rect id="GDB-203" x="500" y="80" width="140" height="130" fill="#fff" stroke="#555" stroke-width="2" rx="4"/>
  <text x="570" y="140" text-anchor="middle" font-size="11" fill="#333">GDB-203</text>
  <text x="570" y="158" text-anchor="middle" font-size="10" fill="#666">R. Dosen TI</text>
  <rect x="660" y="80" width="80" height="130" fill="#ccc" stroke="#555" stroke-width="2" rx="4"/>
  <text x="700" y="140" text-anchor="middle" font-size="10" fill="#333">Tangga</text>
</svg>
SVG;
    }
}
