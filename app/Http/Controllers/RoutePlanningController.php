<?php

namespace App\Http\Controllers;

use App\Exports\RoutePlanExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Phpml\Clustering\KMeans;

class RoutePlanningController extends Controller
{
    public function generateWeeklyRoutePlan(Request $request)
    {
        try {
            // Get data from database
            $data = DB::select("
                SELECT
                    a.ID_CLIENTE,
                    a.NOMBRE_CLIENTE,
                    a.UBI_CLIENTE,
                    b.name as NOMBRE_USUARIO,
                    c.ID_PEDIDO,
                    c.FECHA_CREACION,
                    c.ESTADO,
                    c.TOTAL
                FROM clientes a
                INNER JOIN users b ON a.ID_USUARIO = b.id
                INNER JOIN pedidos c ON a.ID_CLIENTE = c.ID_CLIENTE
                WHERE c.ESTADO = 'pendiente'
                ORDER BY c.FECHA_CREACION DESC
            ");

            if (empty($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No pending orders found',
                ]);
            }

            // Process data
            $processedData = $this->processClientData($data);

            // Cluster clients into 5 zones (days)
            $clusteredData = $this->clusterClients($processedData);

            // Generate route plan
            $routePlan = $this->generateRoutePlan($clusteredData);

            // Export to Excel if requested
            if ($request->has('export') && $request->export == 'excel') {
                return Excel::download(new RoutePlanExport($routePlan), 'plan_rutas_semanal.xlsx');
            }

            return response()->json([
                'success' => true,
                'data' => $routePlan,
                'message' => 'Weekly route plan generated successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Route planning error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error generating route plan: '.$e->getMessage(),
            ], 500);
        }
    }

    private function processClientData($data)
    {
        $processed = [];

        foreach ($data as $row) {
            // Parse coordinates from UBI_CLIENTE (assuming JSON format)
            $coordinates = json_decode($row->UBI_CLIENTE, true);
            if (! $coordinates || ! isset($coordinates['latitud']) || ! isset($coordinates['longitud'])) {
                continue; // Skip if no valid coordinates
            }

            $processed[] = [
                'id_cliente' => $row->ID_CLIENTE,
                'nombre_cliente' => $row->NOMBRE_CLIENTE,
                'nombre_usuario' => $row->NOMBRE_USUARIO,
                'id_pedido' => $row->ID_PEDIDO,
                'fecha_creacion' => $row->FECHA_CREACION,
                'estado' => $row->ESTADO,
                'total' => $row->TOTAL,
                'latitud' => $coordinates['latitud'],
                'longitud' => $coordinates['longitud'],
                'prioridad' => $this->calculatePriority($row->FECHA_CREACION),
            ];
        }

        return $processed;
    }

    private function calculatePriority($fechaCreacion)
    {
        $daysSinceCreation = now()->diffInDays(\Carbon\Carbon::parse($fechaCreacion));

        if ($daysSinceCreation <= 1) {
            return 5;
        } // Very high priority
        if ($daysSinceCreation <= 3) {
            return 4;
        } // High priority
        if ($daysSinceCreation <= 7) {
            return 3;
        } // Medium priority
        if ($daysSinceCreation <= 14) {
            return 2;
        } // Low priority

        return 1; // Very low priority
    }

    private function clusterClients($data)
    {
        if (count($data) < 5) {
            // If less than 5 clients, distribute evenly
            $clusters = array_fill(0, 5, []);
            foreach ($data as $index => $client) {
                $clusters[$index % 5][] = $client;
            }

            return $clusters;
        }

        // Extract coordinates for clustering
        $coordinates = [];
        foreach ($data as $client) {
            $coordinates[] = [$client['latitud'], $client['longitud']];
        }

        // Perform K-means clustering with 5 clusters
        $kmeans = new KMeans(5);
        $clusters = $kmeans->cluster($coordinates);

        // Assign clients to clusters
        $clusteredData = array_fill(0, 5, []);
        foreach ($data as $client) {
            $point = [$client['latitud'], $client['longitud']];
            $clusterIndex = $this->findClusterIndex($point, $clusters);
            $clusteredData[$clusterIndex][] = $client;
        }

        return $clusteredData;
    }

    private function findClusterIndex($point, $clusters)
    {
        $minDistance = PHP_FLOAT_MAX;
        $bestCluster = 0;

        foreach ($clusters as $index => $cluster) {
            foreach ($cluster as $clusterPoint) {
                $distance = $this->calculateDistance($point, $clusterPoint);
                if ($distance < $minDistance) {
                    $minDistance = $distance;
                    $bestCluster = $index;
                }
            }
        }

        return $bestCluster;
    }

    private function calculateDistance($point1, $point2)
    {
        // Haversine distance calculation
        $lat1 = deg2rad($point1[0]);
        $lon1 = deg2rad($point1[1]);
        $lat2 = deg2rad($point2[0]);
        $lon2 = deg2rad($point2[1]);

        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;

        $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return 6371 * $c; // Distance in kilometers
    }

    private function generateRoutePlan($clusteredData)
    {
        $days = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
        $routePlan = [];

        foreach ($clusteredData as $dayIndex => $clients) {
            // Sort clients by priority (highest first)
            usort($clients, function ($a, $b) {
                return $b['prioridad'] <=> $a['prioridad'];
            });

            $routePlan[$days[$dayIndex]] = array_map(function ($client) {
                return [
                    'id_cliente' => $client['id_cliente'],
                    'nombre_cliente' => $client['nombre_cliente'],
                    'nombre_usuario' => $client['nombre_usuario'],
                    'id_pedido' => $client['id_pedido'],
                    'fecha_creacion' => $client['fecha_creacion'],
                    'total' => $client['total'],
                    'prioridad' => $client['prioridad'],
                    'coordenadas' => [
                        'latitud' => $client['latitud'],
                        'longitud' => $client['longitud'],
                    ],
                ];
            }, $clients);
        }

        return $routePlan;
    }
}
