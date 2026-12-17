<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Datos de ejemplo. Reemplaza con consultas reales a ventas y clientes cuando las tengas.
        return response()->json([
            'total_sales' => 0,       // sum de ventas del día
            'customer_balance' => 0,  // sum de créditos pendientes
        ]);
    }
}
