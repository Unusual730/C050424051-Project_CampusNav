<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Room;

class ScheduleWebController extends Controller
{
    public function index()
    {
        $rooms = Room::with('floor.building')->orderBy('kode_ruangan')->get();
        return view('admin.schedules.index', compact('rooms'));
    }
}
