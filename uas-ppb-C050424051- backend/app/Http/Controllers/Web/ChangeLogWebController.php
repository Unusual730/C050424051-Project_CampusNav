<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Admin;

class ChangeLogWebController extends Controller
{
    public function index()
    {
        $admins = Admin::orderBy('username')->get();
        return view('admin.change-logs.index', compact('admins'));
    }
}
