<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Services\ChangeLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleAdminController extends Controller
{
    public function __construct(private ChangeLogService $log) {}

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id'       => 'required|exists:rooms,id',
            'hari'          => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai'     => 'required|date_format:H:i',
            'jam_selesai'   => 'required|date_format:H:i|after:jam_mulai',
            'nama_kegiatan' => 'required|string|max:255',
            'nama_pengguna' => 'nullable|string|max:255',
            'tipe'          => 'required|in:sekali,rutin',
            'tanggal'       => 'nullable|date|required_if:tipe,sekali',
        ]);

        $schedule = Schedule::create($validated);
        $this->log->logTambah('schedules', $schedule->toArray(), $schedule->id);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil ditambahkan.',
            'data'    => $schedule,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $schedule = Schedule::findOrFail($id);
        $old      = $schedule->toArray();

        $validated = $request->validate([
            'room_id'       => 'sometimes|exists:rooms,id',
            'hari'          => 'sometimes|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai'     => 'sometimes|date_format:H:i',
            'jam_selesai'   => 'sometimes|date_format:H:i',
            'nama_kegiatan' => 'sometimes|string|max:255',
            'nama_pengguna' => 'nullable|string|max:255',
            'tipe'          => 'sometimes|in:sekali,rutin',
            'tanggal'       => 'nullable|date',
        ]);

        $schedule->update($validated);
        $this->log->logUbah('schedules', $id, $old, $schedule->fresh()->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil diperbarui.',
            'data'    => $schedule,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $schedule = Schedule::findOrFail($id);
        $old      = $schedule->toArray();
        $schedule->delete();

        $this->log->logHapus('schedules', $id, $old);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil dihapus.',
        ]);
    }
}
