<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use App\Services\ChangeLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FloorAdminController extends Controller
{
    public function __construct(private ChangeLogService $log) {}

    /**
     * POST /api/admin/floors/{id}/upload-denah
     * Accepts: multipart/form-data with file=<svg/png> OR raw_svg=<string>
     */
    public function uploadDenah(Request $request, int $id): JsonResponse
    {
        $floor = Floor::findOrFail($id);
        $old   = $floor->only(['denah_image', 'denah_svg']);

        // Option 1: Upload file (SVG or PNG)
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'required|file|mimes:svg,png,jpg,jpeg|max:5120',
            ]);

            // Delete old file if exists
            if ($floor->denah_image) {
                Storage::disk('public')->delete($floor->denah_image);
            }

            $path = $request->file('file')->store("denah/{$floor->building_id}", 'public');
            $floor->update(['denah_image' => $path, 'denah_svg' => null]);

            $this->log->logUbah('floors.denah', $id, $old, ['denah_image' => $path]);

            return response()->json([
                'success'     => true,
                'message'     => 'Denah berhasil diunggah.',
                'denah_image' => Storage::url($path),
            ]);
        }

        // Option 2: Raw SVG string
        if ($request->has('raw_svg')) {
            $request->validate(['raw_svg' => 'required|string']);
            $floor->update(['denah_svg' => $request->raw_svg, 'denah_image' => null]);

            $this->log->logUbah('floors.denah', $id, $old, ['denah_svg' => 'updated']);

            return response()->json([
                'success' => true,
                'message' => 'Denah SVG berhasil diperbarui.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Harap unggah file atau kirimkan raw_svg.',
        ], 422);
    }
}
