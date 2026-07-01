<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller

{
 
    public function dados()
{
    return response()->json([
        'clientes' => Cliente::count(),
        'produtos' => Produto::count(),
        'pedidos' => Pedido::count(),
    ]);
}
}
