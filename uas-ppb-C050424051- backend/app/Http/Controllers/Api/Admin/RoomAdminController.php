<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use App\Services\ChangeLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomAdminController extends Controller
{
    public function __construct(private ChangeLogService $log) {}

    public function index(Request $request): JsonResponse
    {
        $rooms = Room::with(['floor.building', 'facilities'])
            ->when($request->get('gedung'), fn($q, $v) => $q->whereHas('floor.building', fn($b) => $b->where('kode', $v)))
            ->when($request->get('status'), fn($q, $v) => $q->where('status', $v))
            ->orderBy('kode_ruangan')
            ->paginate(50);

        return response()->json(['success' => true, 'data' => $rooms]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'floor_id'      => 'required|exists:floors,id',
            'kode_ruangan'  => 'required|string|max:20|unique:rooms,kode_ruangan',
            'nama'          => 'required|string|max:255',
            'tipe'          => 'required|in:kelas,lab,aula,kantor,toilet,mushola,lainnya',
            'kapasitas'     => 'required|integer|min:0',
            'status'        => 'in:tersedia,digunakan,pemeliharaan',
            'alasan_status' => 'nullable|string',
            'posisi_x'      => 'nullable|numeric',
            'posisi_y'      => 'nullable|numeric',
            'fasilitas'     => 'nullable|array',
            'fasilitas.*'   => 'string|max:100',
        ]);

        $room = Room::create($validated);

        // Save facilities
        if (! empty($validated['fasilitas'])) {
            foreach ($validated['fasilitas'] as $f) {
                Facility::create(['room_id' => $room->id, 'nama_fasilitas' => $f]);
            }
        }

        $this->log->logTambah('rooms', $room->toArray(), $room->id);

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil ditambahkan.',
            'data'    => $room->load(['floor.building', 'facilities']),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $room = Room::findOrFail($id);
        $old  = $room->toArray();

        $validated = $request->validate([
            'floor_id'      => 'sometimes|exists:floors,id',
            'kode_ruangan'  => "sometimes|string|max:20|unique:rooms,kode_ruangan,{$id}",
            'nama'          => 'sometimes|string|max:255',
            'tipe'          => 'sometimes|in:kelas,lab,aula,kantor,toilet,mushola,lainnya',
            'kapasitas'     => 'sometimes|integer|min:0',
            'status'        => 'sometimes|in:tersedia,digunakan,pemeliharaan',
            'alasan_status' => 'nullable|string',
            'posisi_x'      => 'nullable|numeric',
            'posisi_y'      => 'nullable|numeric',
            'fasilitas'     => 'nullable|array',
            'fasilitas.*'   => 'string|max:100',
        ]);

        $room->update($validated);

        // Replace facilities if provided
        if (array_key_exists('fasilitas', $validated)) {
            $room->facilities()->delete();
            foreach ($validated['fasilitas'] ?? [] as $f) {
                Facility::create(['room_id' => $room->id, 'nama_fasilitas' => $f]);
            }
        }

        $this->log->logUbah('rooms', $id, $old, $room->fresh()->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil diperbarui.',
            'data'    => $room->load(['floor.building', 'facilities']),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $room = Room::findOrFail($id);
        $old  = $room->toArray();
        $room->delete();

        $this->log->logHapus('rooms', $id, $old);

        return response()->json([
            'success' => true,
            'message' => 'Ruangan berhasil dihapus.',
        ]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $room = Room::findOrFail($id);
        $old  = $room->only(['status', 'alasan_status']);

        $validated = $request->validate([
            'status'        => 'required|in:tersedia,digunakan,pemeliharaan',
            'alasan_status' => 'nullable|string',
        ]);

        $room->update($validated);

        $this->log->logUbah('rooms.status', $id, $old, $validated);

        return response()->json([
            'success'      => true,
            'message'      => 'Status ruangan berhasil diperbarui.',
            'status'       => $room->status,
            'alasan_status' => $room->alasan_status,
        ]);
    }
}
