<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Floor;
use App\Models\NavigationEdge;
use App\Models\NavigationNode;
use App\Models\Room;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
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

        // ─────────────────────────────────────────────────
        // GDA LANTAI 1 – Nodes
        // ─────────────────────────────────────────────────
        $this->node('GDA-L1-PINTU', $gdaL1, 'pintu_masuk', 400, 460, 'Pintu Masuk Utama GDA');
        $this->node('GDA-L1-C1',    $gdaL1, 'koridor',     400, 380, 'Koridor GDA L1 - Tengah Bawah');
        $this->node('GDA-L1-C2',    $gdaL1, 'koridor',     200, 250, 'Koridor GDA L1 - Kiri');
        $this->node('GDA-L1-C3',    $gdaL1, 'koridor',     400, 250, 'Koridor GDA L1 - Tengah');
        $this->node('GDA-L1-C4',    $gdaL1, 'koridor',     575, 250, 'Koridor GDA L1 - Kanan');
        $this->node('GDA-L1-TANGGA',$gdaL1, 'tangga',      700, 145, 'Tangga GDA L1 ke L2');

        // Room nodes GDA L1
        $this->roomNode('GDA-L1-R101', $gdaL1, 'GDA-101', 125, 145, 'Kantor Jurusan TE');
        $this->roomNode('GDA-L1-R102', $gdaL1, 'GDA-102', 275, 145, 'Ruang Dosen 1');
        $this->roomNode('GDA-L1-R103', $gdaL1, 'GDA-103', 425, 145, 'Ruang Dosen 2');
        $this->roomNode('GDA-L1-R104', $gdaL1, 'GDA-104', 575, 145, 'Ruang Administrasi');

        // GDA L1 Edges
        $this->edge('GDA-L1-PINTU', 'GDA-L1-C1', 80);
        $this->edge('GDA-L1-C1',    'GDA-L1-C3', 130);
        $this->edge('GDA-L1-C3',    'GDA-L1-C2', 200);
        $this->edge('GDA-L1-C3',    'GDA-L1-C4', 175);
        $this->edge('GDA-L1-C4',    'GDA-L1-TANGGA', 125);
        $this->edge('GDA-L1-C2',    'GDA-L1-R101', 105);
        $this->edge('GDA-L1-C2',    'GDA-L1-R102', 30);
        $this->edge('GDA-L1-C3',    'GDA-L1-R103', 105);
        $this->edge('GDA-L1-C4',    'GDA-L1-R104', 105);

        // ─────────────────────────────────────────────────
        // GDA LANTAI 2 – Nodes
        // ─────────────────────────────────────────────────
        $this->node('GDA-L2-TANGGA', $gdaL2, 'tangga',  640, 145, 'Tangga GDA L2');
        $this->node('GDA-L2-C1',     $gdaL2, 'koridor', 400, 250, 'Koridor GDA L2 - Tengah');
        $this->node('GDA-L2-C2',     $gdaL2, 'koridor', 140, 250, 'Koridor GDA L2 - Kiri');
        $this->node('GDA-L2-C3',     $gdaL2, 'koridor', 580, 250, 'Koridor GDA L2 - Kanan');
        $this->node('GDA-L2-C4',     $gdaL2, 'koridor', 200, 360, 'Koridor GDA L2 - Bawah');

        $this->roomNode('GDA-L2-R201', $gdaL2, 'GDA-201', 140, 145, 'Ruang Kuliah A');
        $this->roomNode('GDA-L2-R202', $gdaL2, 'GDA-202', 320, 145, 'Ruang Kuliah B');
        $this->roomNode('GDA-L2-R203', $gdaL2, 'GDA-203', 500, 145, 'Ruang Kuliah C');
        $this->roomNode('GDA-L2-R204', $gdaL2, 'GDA-204', 140, 360, 'Ruang Seminar');

        $this->edge('GDA-L2-TANGGA', 'GDA-L2-C3', 110);
        $this->edge('GDA-L2-C3',     'GDA-L2-C1', 180);
        $this->edge('GDA-L2-C1',     'GDA-L2-C2', 260);
        $this->edge('GDA-L2-C1',     'GDA-L2-C4', 120);
        $this->edge('GDA-L2-C2',     'GDA-L2-R201', 105);
        $this->edge('GDA-L2-C1',     'GDA-L2-R202', 105);
        $this->edge('GDA-L2-C3',     'GDA-L2-R203', 105);
        $this->edge('GDA-L2-C4',     'GDA-L2-R204', 105);

        // Cross-floor: GDA L1 Tangga <-> GDA L2 Tangga
        $this->edge('GDA-L1-TANGGA', 'GDA-L2-TANGGA', 50);

        // ─────────────────────────────────────────────────
        // GDA LANTAI 3 – Nodes
        // ─────────────────────────────────────────────────
        $this->node('GDA-L3-TANGGA', $gdaL3, 'tangga',  640, 145, 'Tangga GDA L3');
        $this->node('GDA-L3-C1',     $gdaL3, 'koridor', 400, 250, 'Koridor GDA L3 - Tengah');
        $this->node('GDA-L3-C2',     $gdaL3, 'koridor', 185, 250, 'Koridor GDA L3 - Kiri');

        $this->roomNode('GDA-L3-R301', $gdaL3, 'GDA-301', 185, 145, 'Lab Elektronika');
        $this->roomNode('GDA-L3-R302', $gdaL3, 'GDA-302', 455, 145, 'Lab Jaringan');

        $this->edge('GDA-L3-TANGGA', 'GDA-L3-C1', 110);
        $this->edge('GDA-L3-C1',     'GDA-L3-C2', 215);
        $this->edge('GDA-L3-C2',     'GDA-L3-R301', 105);
        $this->edge('GDA-L3-C1',     'GDA-L3-R302', 105);

        // Cross-floor: GDA L2 Tangga <-> GDA L3 Tangga
        $this->edge('GDA-L2-TANGGA', 'GDA-L3-TANGGA', 50);

        // ─────────────────────────────────────────────────
        // GDB LANTAI 1 – Nodes
        // ─────────────────────────────────────────────────
        $this->node('GDB-L1-PINTU',  $gdbL1, 'pintu_masuk', 400, 460, 'Pintu Masuk Utama GDB');
        $this->node('GDB-L1-C1',     $gdbL1, 'koridor',     400, 380, 'Koridor GDB L1 - Bawah');
        $this->node('GDB-L1-C2',     $gdbL1, 'koridor',     210, 250, 'Koridor GDB L1 - Kiri');
        $this->node('GDB-L1-C3',     $gdbL1, 'koridor',     530, 250, 'Koridor GDB L1 - Kanan');
        $this->node('GDB-L1-TANGGA', $gdbL1, 'tangga',      700, 145, 'Tangga GDB L1 ke L2');

        $this->roomNode('GDB-L1-R101', $gdbL1, 'GDB-101', 210, 145, 'Lab Komputer 1');
        $this->roomNode('GDB-L1-R102', $gdbL1, 'GDB-102', 530, 145, 'Lab Komputer 2');

        $this->edge('GDB-L1-PINTU',  'GDB-L1-C1', 80);
        $this->edge('GDB-L1-C1',     'GDB-L1-C2', 190);
        $this->edge('GDB-L1-C1',     'GDB-L1-C3', 130);
        $this->edge('GDB-L1-C3',     'GDB-L1-TANGGA', 175);
        $this->edge('GDB-L1-C2',     'GDB-L1-R101', 105);
        $this->edge('GDB-L1-C3',     'GDB-L1-R102', 105);

        // ─────────────────────────────────────────────────
        // GDB LANTAI 2 – Nodes
        // ─────────────────────────────────────────────────
        $this->node('GDB-L2-TANGGA', $gdbL2, 'tangga',  700, 145, 'Tangga GDB L2');
        $this->node('GDB-L2-C1',     $gdbL2, 'koridor', 380, 250, 'Koridor GDB L2 - Tengah');
        $this->node('GDB-L2-C2',     $gdbL2, 'koridor', 160, 250, 'Koridor GDB L2 - Kiri');
        $this->node('GDB-L2-C3',     $gdbL2, 'koridor', 570, 250, 'Koridor GDB L2 - Kanan');

        $this->roomNode('GDB-L2-R201', $gdbL2, 'GDB-201', 160, 145, 'Ruang Kuliah TI-A');
        $this->roomNode('GDB-L2-R202', $gdbL2, 'GDB-202', 380, 145, 'Ruang Kuliah TI-B');
        $this->roomNode('GDB-L2-R203', $gdbL2, 'GDB-203', 570, 145, 'Ruang Dosen TI');

        $this->edge('GDB-L2-TANGGA', 'GDB-L2-C3', 130);
        $this->edge('GDB-L2-C3',     'GDB-L2-C1', 190);
        $this->edge('GDB-L2-C1',     'GDB-L2-C2', 220);
        $this->edge('GDB-L2-C2',     'GDB-L2-R201', 105);
        $this->edge('GDB-L2-C1',     'GDB-L2-R202', 105);
        $this->edge('GDB-L2-C3',     'GDB-L2-R203', 105);

        // Cross-floor: GDB L1 Tangga <-> GDB L2 Tangga
        $this->edge('GDB-L1-TANGGA', 'GDB-L2-TANGGA', 50);

        // ─────────────────────────────────────────────────
        // OUTDOOR – Nodes connecting GDA and GDB
        // ─────────────────────────────────────────────────
        // Outdoor nodes represent the path between buildings
        // We attach them to GDA-L1 floor for reference but mark as outdoor
        $this->node('OUTDOOR-PARKIRAN', $gdaL1, 'parkiran',    50,  460, 'Area Parkiran Motor');
        $this->node('OUTDOOR-JALAN-A',  $gdaL1, 'koridor',     400, 520, 'Jalan Depan GDA (Outdoor)');
        $this->node('OUTDOOR-JALAN-B',  $gdaL1, 'koridor',     800, 520, 'Jalan Depan GDB (Outdoor)');

        $this->edge('OUTDOOR-PARKIRAN', 'OUTDOOR-JALAN-A',  350);
        $this->edge('OUTDOOR-JALAN-A',  'GDA-L1-PINTU',     60);
        $this->edge('OUTDOOR-JALAN-A',  'OUTDOOR-JALAN-B',  400);
        $this->edge('OUTDOOR-JALAN-B',  'GDB-L1-PINTU',     60);
    }

    private function node(string $nodeId, Floor $floor, string $tipe, float $x, float $y, string $label): void
    {
        NavigationNode::create([
            'floor_id' => $floor->id,
            'node_id'  => $nodeId,
            'tipe'     => $tipe,
            'x'        => $x,
            'y'        => $y,
            'label'    => $label,
            'room_id'  => null,
        ]);
    }

    private function roomNode(string $nodeId, Floor $floor, string $kodeRuangan, float $x, float $y, string $label): void
    {
        $room = Room::where('kode_ruangan', $kodeRuangan)->firstOrFail();

        NavigationNode::create([
            'floor_id' => $floor->id,
            'node_id'  => $nodeId,
            'tipe'     => 'ruangan',
            'x'        => $x,
            'y'        => $y,
            'label'    => $label,
            'room_id'  => $room->id,
        ]);
    }

    private function edge(string $from, string $to, float $jarak): void
    {
        NavigationEdge::create([
            'node_from' => $from,
            'node_to'   => $to,
            'jarak'     => $jarak,
            'dua_arah'  => true,
        ]);
    }
}
