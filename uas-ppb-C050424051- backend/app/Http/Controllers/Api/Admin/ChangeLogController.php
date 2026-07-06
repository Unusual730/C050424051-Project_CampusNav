<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChangeLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChangeLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $logs = ChangeLog::with('admin:id,nama,username')
            ->when($request->get('tabel'), fn($q, $v) => $q->where('tabel', 'like', "{$v}%"))
            ->when($request->get('aksi'),  fn($q, $v) => $q->where('aksi', $v))
            ->when($request->get('admin_id'), fn($q, $v) => $q->where('admin_id', $v))
            ->orderByDesc('created_at')
            ->paginate(30);

        return response()->json([
            'success' => true,
            'data'    => $logs,
        ]);
    }
}
