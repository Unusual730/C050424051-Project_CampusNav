<?php

namespace App\Services;

use App\Models\NavigationEdge;
use App\Models\NavigationNode;
use App\Models\Room;

class NavigationService
{
    /**
     * Find shortest path using BFS (unweighted) or Dijkstra (weighted).
     * Returns path details for the Flutter client.
     */
    public function getRoute(string $fromNodeId, int $toRoomId): array
    {
        // Resolve destination: find the navigation node for the target room
        $toNode = NavigationNode::where('room_id', $toRoomId)->first();
        if (! $toNode) {
            return ['success' => false, 'message' => 'Node navigasi untuk ruangan tujuan tidak ditemukan.'];
        }

        if ($fromNodeId === $toNode->node_id) {
            return [
                'success'       => true,
                'path_nodes'    => [$toNode->node_id],
                'instruksi'     => ['Anda sudah berada di ruangan tujuan.'],
                'koordinat'     => [['node_id' => $toNode->node_id, 'x' => $toNode->x, 'y' => $toNode->y, 'floor_id' => $toNode->floor_id]],
                'total_jarak'   => 0,
                'lintas_gedung' => false,
            ];
        }

        // Build adjacency graph from all edges
        $graph = $this->buildGraph();

        // Run Dijkstra to find shortest weighted path
        $result = $this->dijkstra($graph, $fromNodeId, $toNode->node_id);

        if (! $result) {
            return ['success' => false, 'message' => 'Rute tidak ditemukan. Pastikan titik awal dan tujuan terhubung.'];
        }

        [$pathNodeIds, $totalJarak] = $result;

        // Load node details for the path
        $nodes = NavigationNode::whereIn('node_id', $pathNodeIds)
            ->with(['floor.building', 'room'])
            ->get()
            ->keyBy('node_id');

        $koordinat    = [];
        $instruksi    = [];
        $lintasGedung = false;
        $prevFloorId  = null;
        $prevBuilding = null;

        foreach ($pathNodeIds as $i => $nodeId) {
            $node = $nodes[$nodeId] ?? null;
            if (! $node) {
                continue;
            }

            $koordinat[] = [
                'node_id'   => $node->node_id,
                'x'         => $node->x,
                'y'         => $node->y,
                'floor_id'  => $node->floor_id,
                'tipe'      => $node->tipe,
                'label'     => $node->label,
            ];

            $currentBuilding = $node->floor->building->kode ?? null;

            // Detect floor/building changes for instructions
            if ($i === 0) {
                $instruksi[] = "Mulai dari {$node->label}.";
            } else {
                $prevNode = $nodes[$pathNodeIds[$i - 1]] ?? null;

                if ($prevFloorId !== null && $node->floor_id !== $prevFloorId) {
                    // Floor changed
                    if ($prevBuilding !== $currentBuilding) {
                        $lintasGedung = true;
                        $instruksi[]  = "Keluar gedung {$prevBuilding}, berjalan menuju gedung {$currentBuilding}.";
                    } else {
                        $lantai = $node->floor->nomor_lantai ?? '?';
                        $instruksi[] = match ($node->tipe) {
                            'tangga' => "Gunakan tangga menuju Lantai {$lantai}.",
                            'lift'   => "Gunakan lift menuju Lantai {$lantai}.",
                            default  => "Pindah ke Lantai {$lantai}.",
                        };
                    }
                } else {
                    $instruksi[] = $this->buildInstruction($node, $prevNode);
                }
            }

            $prevFloorId  = $node->floor_id;
            $prevBuilding = $currentBuilding;
        }

        // Final instruction at destination
        $destinationRoom = Room::find($toRoomId);
        if ($destinationRoom) {
            $instruksi[] = "Anda telah tiba di {$destinationRoom->nama} ({$destinationRoom->kode_ruangan}).";
        }

        return [
            'success'       => true,
            'path_nodes'    => $pathNodeIds,
            'instruksi'     => $instruksi,
            'koordinat'     => $koordinat,
            'total_jarak'   => round($totalJarak),
            'lintas_gedung' => $lintasGedung,
        ];
    }

    /**
     * Build adjacency list from navigation_edges table.
     * Returns: [ node_id => [ [neighbor, weight], ... ] ]
     */
    private function buildGraph(): array
    {
        $edges = NavigationEdge::all();
        $graph = [];

        foreach ($edges as $edge) {
            $graph[$edge->node_from][] = ['node' => $edge->node_to,   'jarak' => $edge->jarak];
            if ($edge->dua_arah) {
                $graph[$edge->node_to][] = ['node' => $edge->node_from, 'jarak' => $edge->jarak];
            }
        }

        return $graph;
    }

    /**
     * Dijkstra's algorithm — returns [pathNodeIds[], totalDistance] or null if no path.
     */
    private function dijkstra(array $graph, string $start, string $end): ?array
    {
        $dist    = [$start => 0];
        $prev    = [];
        $visited = [];

        // Simple priority queue using sorted array (adequate for campus scale)
        $queue = [[$start, 0]];

        while (! empty($queue)) {
            // Pop node with smallest distance
            usort($queue, fn($a, $b) => $a[1] <=> $b[1]);
            [$current, $currentDist] = array_shift($queue);

            if (isset($visited[$current])) {
                continue;
            }
            $visited[$current] = true;

            if ($current === $end) {
                break;
            }

            foreach ($graph[$current] ?? [] as $neighbor) {
                $neighborId   = $neighbor['node'];
                $newDist      = $currentDist + $neighbor['jarak'];

                if (! isset($dist[$neighborId]) || $newDist < $dist[$neighborId]) {
                    $dist[$neighborId] = $newDist;
                    $prev[$neighborId] = $current;
                    $queue[]           = [$neighborId, $newDist];
                }
            }
        }

        if (! isset($dist[$end])) {
            return null; // No path found
        }

        // Reconstruct path
        $path    = [];
        $current = $end;
        while (isset($prev[$current])) {
            array_unshift($path, $current);
            $current = $prev[$current];
        }
        array_unshift($path, $start);

        return [$path, $dist[$end]];
    }

    /**
     * Generate a human-readable instruction for moving to a node.
     */
    private function buildInstruction(NavigationNode $node, ?NavigationNode $prev): string
    {
        if (! $prev) {
            return "Menuju {$node->label}.";
        }

        return match ($node->tipe) {
            'tangga'      => "Lanjutkan ke tangga — {$node->label}.",
            'lift'        => "Gunakan lift — {$node->label}.",
            'pintu_masuk' => "Masuk melalui {$node->label}.",
            'ruangan'     => "Ruangan tujuan berada di sebelah Anda — {$node->label}.",
            'parkiran'    => "Menuju area parkiran — {$node->label}.",
            default       => "Ikuti koridor menuju {$node->label}.",
        };
    }

    /**
     * Return all available start points (entrance, parking, lobbies).
     */
    public function getStartPoints(): array
    {
        $nodes = NavigationNode::whereIn('tipe', ['pintu_masuk', 'parkiran'])
            ->with('floor.building')
            ->get();

        return $nodes->map(fn($n) => [
            'node_id'  => $n->node_id,
            'label'    => $n->label,
            'tipe'     => $n->tipe,
            'gedung'   => $n->floor->building->nama ?? null,
            'x'        => $n->x,
            'y'        => $n->y,
            'floor_id' => $n->floor_id,
        ])->toArray();
    }
}
