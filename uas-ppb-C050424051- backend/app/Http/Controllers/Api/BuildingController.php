<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\JsonResponse;

class BuildingController extends Controller
{
    public function index(): JsonResponse
    {
        $buildings = Building::with(['floors' => function ($q) {
            $q->select('id', 'building_id', 'nomor_lantai', 'label', 'denah_image')
              ->orderBy('nomor_lantai');
        }])->orderBy('kode', 'asc')->get();

        return response()->json([
            'success' => true,
            'data'    => $buildings,
        ]);
    }

    public function floor(int $id): JsonResponse
    {
        $floor = \App\Models\Floor::select(
            'id', 'building_id', 'nomor_lantai', 'label', 'denah_svg', 'denah_image'
        )->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $floor,
        ]);
    }

    public function floors(int $id): JsonResponse
    {
        $building = Building::with(['floors' => function ($q) {
            $q->withCount('rooms')->orderBy('nomor_lantai');
        }])->findOrFail($id);

        // Include SVG inline per floor
        $floors = $building->floors->map(function ($floor) {
            return [
                'id'           => $floor->id,
                'nomor_lantai' => $floor->nomor_lantai,
                'label'        => $floor->label,
                'denah_svg'    => $floor->denah_svg,
                'denah_image'  => $floor->denah_image,
                'rooms_count'  => $floor->rooms_count,
            ];
        });

        return response()->json([
            'success'  => true,
            'building' => [
                'id'           => $building->id,
                'kode'         => $building->kode,
                'nama'         => $building->nama,
                'jumlah_lantai' => $building->jumlah_lantai,
                'deskripsi'    => $building->deskripsi,
            ],
            'data' => $floors,
        ]);
    }
}
