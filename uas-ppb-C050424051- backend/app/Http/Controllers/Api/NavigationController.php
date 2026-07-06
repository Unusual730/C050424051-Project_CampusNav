<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NavigationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    public function __construct(private NavigationService $nav) {}

    /**
     * GET /api/navigation/route?from_node=GDA-L1-PINTU&to_room=5
     */
    public function route(Request $request): JsonResponse
    {
        $request->validate([
            'from_node' => 'required|string',
            'to_room'   => 'required|integer|min:1',
        ]);

        $result = $this->nav->getRoute(
            $request->get('from_node'),
            (int) $request->get('to_room')
        );

        $status = $result['success'] ? 200 : 422;

        return response()->json($result, $status);
    }

    /**
     * GET /api/navigation/start-points
     */
    public function startPoints(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $this->nav->getStartPoints(),
        ]);
    }
}
