<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller

{
    public function index()
    {
        $usuarios = 150;
        $produtos = 80;
        $vendas = 230;

        return view('dashboard', compact(
            'usuarios',
            'produtos',
            'vendas'
        ));
    }
}
