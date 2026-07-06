<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;

class BuildingWebController extends Controller
{
    public function index()
    {
        $buildings = Building::withCount('rooms')->orderBy('kode')->get();
        return view('admin.buildings.index', compact('buildings'));
    }

    public function floors(Building $building)
    {
        $floors = Floor::where('building_id', $building->id)
            ->orderBy('nomor_lantai')
            ->get();

        return view('admin.buildings.floors', compact('building', 'floors'));
    }
}
