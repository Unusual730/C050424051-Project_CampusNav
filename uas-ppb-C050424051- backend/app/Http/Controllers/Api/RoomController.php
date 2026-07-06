<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = Room::with(['floor.building', 'facilities'])
            ->select('rooms.*');

        // Keyword search: kode, nama, or tipe
        if ($q = $request->get('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('rooms.kode_ruangan', 'like', "%{$q}%")
                    ->orWhere('rooms.nama', 'like', "%{$q}%")
                    ->orWhere('rooms.tipe', 'like', "%{$q}%");
            });
        }

        // Filter by gedung (building kode or id)
        if ($gedung = $request->get('gedung')) {
            $query->whereHas('floor.building', function ($b) use ($gedung) {
                $b->where('kode', $gedung)->orWhere('id', $gedung);
            });
        }

        // Filter by lantai number
        if ($lantai = $request->get('lantai')) {
            $query->whereHas('floor', fn($f) => $f->where('nomor_lantai', $lantai));
        }

        // Filter by tipe
        if ($tipe = $request->get('tipe')) {
            $query->where('tipe', $tipe);
        }

        // Filter by minimum kapasitas
        if ($kapasitas = $request->get('kapasitas')) {
            $query->where('kapasitas', '>=', (int) $kapasitas);
        }

        // Filter by status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $rooms = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $rooms->map(fn($r) => $this->formatRoom($r, false)),
            'meta'    => [
                'total'        => $rooms->total(),
                'per_page'     => $rooms->perPage(),
                'current_page' => $rooms->currentPage(),
                'last_page'    => $rooms->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $room = Room::with(['floor.building', 'facilities', 'navigationNode'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $this->formatRoom($room, true),
        ]);
    }

    public function schedule(Request $request, int $id): JsonResponse
    {
        $room = Room::findOrFail($id);

        $today   = strtolower(Carbon::now()->locale('id')->isoFormat('dddd'));
        $hariMap = [
            'senin' => 'senin', 'selasa' => 'selasa', 'rabu' => 'rabu',
            'kamis' => 'kamis', 'jumat' => 'jumat', 'sabtu' => 'sabtu', 'minggu' => 'minggu',
        ];
        $hari = $hariMap[$today] ?? 'senin';

        // Override day via query param
        if ($request->get('hari')) {
            $hari = $request->get('hari');
        }

        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());

        $schedules = Schedule::where('room_id', $id)
            ->where(function ($q) use ($hari, $tanggal) {
                $q->where(function ($r) use ($hari) {
                    // Recurring schedules
                    $r->where('tipe', 'rutin')->where('hari', $hari);
                })->orWhere(function ($r) use ($tanggal) {
                    // One-time schedules on this specific date
                    $r->where('tipe', 'sekali')->where('tanggal', $tanggal);
                });
            })
            ->orderBy('jam_mulai')
            ->get();

        return response()->json([
            'success' => true,
            'room_id' => $id,
            'hari'    => $hari,
            'tanggal' => $tanggal,
            'data'    => $schedules,
        ]);
    }

    public function status(int $id): JsonResponse
    {
        $room = Room::findOrFail($id);

        return response()->json([
            'success'       => true,
            'room_id'       => $id,
            'kode_ruangan'  => $room->kode_ruangan,
            'status'        => $room->status,
            'alasan_status' => $room->alasan_status,
            'warna_badge'   => $this->badgeColor($room->status),
        ]);
    }

    private function formatRoom(Room $room, bool $withFull): array
    {
        $base = [
            'id'            => $room->id,
            'kode_ruangan'  => $room->kode_ruangan,
            'nama'          => $room->nama,
            'tipe'          => $room->tipe,
            'kapasitas'     => $room->kapasitas,
            'status'        => $room->status,
            'alasan_status' => $room->alasan_status,
            'warna_badge'   => $this->badgeColor($room->status),
            'posisi_x'      => $room->posisi_x,
            'posisi_y'      => $room->posisi_y,
            'foto'          => $room->foto,
            'floor'         => [
                'id'           => $room->floor->id,
                'nomor_lantai' => $room->floor->nomor_lantai,
                'label'        => $room->floor->label,
            ],
            'gedung' => [
                'id'   => $room->floor->building->id,
                'kode' => $room->floor->building->kode,
                'nama' => $room->floor->building->nama,
            ],
        ];

        if ($withFull) {
            $base['fasilitas']        = $room->facilities->pluck('nama_fasilitas');
            $base['navigation_node'] = $room->navigationNode
                ? ['node_id' => $room->navigationNode->node_id]
                : null;
        } else {
            $base['fasilitas'] = $room->facilities->pluck('nama_fasilitas')->take(5);
        }

        return $base;
    }

    private function badgeColor(string $status): string
    {
        return match ($status) {
            'tersedia'     => '#4CAF50',
            'digunakan'    => '#F44336',
            'pemeliharaan' => '#FF9800',
            default        => '#9E9E9E',
        };
    }
}
