<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Services\ColombiaGeoService;
use App\Services\TrmService;

class CatalogoWebController extends Controller
{
    public function index(TrmService $trmService, ColombiaGeoService $geoService)
    {
        $trm = $trmService->obtenerTrmActual();
        $departamentos = $geoService->departamentos();
        $productos = Producto::where('activo', true)->get();

        $valorTrm = isset($trm['valor']) ? (float) $trm['valor'] : null;

        return view('catalogo.index', compact('productos', 'valorTrm', 'trm', 'departamentos'));
    }
}
