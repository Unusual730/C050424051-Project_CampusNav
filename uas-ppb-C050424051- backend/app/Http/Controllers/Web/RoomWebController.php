<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;

class RoomWebController extends Controller
{
    public function index()
    {
        return view('admin.rooms.index');
    }

    public function create()
    {
        $buildings = Building::orderBy('nama')->get();
        return view('admin.rooms.create', compact('buildings'));
    }

    public function edit(Room $room)
    {
        $buildings = Building::orderBy('nama')->get();
        $floors    = Floor::where('building_id', $room->floor->building_id)->orderBy('nomor_lantai')->get();

        return view('admin.rooms.edit', compact('room', 'buildings', 'floors'));
    }
}
