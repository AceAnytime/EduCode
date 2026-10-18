<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class RoutePlanExport implements WithMultipleSheets
{
    protected $routePlan;

    public function __construct($routePlan)
    {
        $this->routePlan = $routePlan;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->routePlan as $day => $clients) {
            $sheets[] = new RoutePlanSheet($day, $clients);
        }

        return $sheets;
    }
}

class RoutePlanSheet implements FromArray, WithHeadings, WithTitle
{
    protected $day;

    protected $clients;

    public function __construct($day, $clients)
    {
        $this->day = $day;
        $this->clients = $clients;
    }

    public function title(): string
    {
        return $this->day;
    }

    public function headings(): array
    {
        return [
            'ID Cliente',
            'Nombre Cliente',
            'Nombre Usuario',
            'ID Pedido',
            'Fecha Creación',
            'Total',
            'Prioridad',
            'Latitud',
            'Longitud',
        ];
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->clients as $client) {
            $data[] = [
                $client['id_cliente'],
                $client['nombre_cliente'],
                $client['nombre_usuario'],
                $client['id_pedido'],
                $client['fecha_creacion'],
                $client['total'],
                $client['prioridad'],
                $client['coordenadas']['latitud'],
                $client['coordenadas']['longitud'],
            ];
        }

        return $data;
    }
}
