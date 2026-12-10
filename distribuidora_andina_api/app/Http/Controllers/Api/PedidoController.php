<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdateEstadoPedidoRequest;
use App\Http\Resources\PedidoResource;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $pedidos = Pedido::with(['cliente', 'detalles.producto'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return PedidoResource::collection($pedidos);
    }

    public function store(StorePedidoRequest $request)
    {
        $datos = $request->validated();

        $pedido = DB::transaction(function () use ($datos, $request) {
            $pedido = Pedido::create([
                'cliente_id' => $datos['cliente_id'],
                'user_id' => $request->user()->id,
                'estado' => 'pendiente',
                'total_cop' => 0,
            ]);

            $total = 0;

            foreach ($datos['items'] as $item) {
                $producto = Producto::lockForUpdate()->findOrFail($item['producto_id']);

                if ($producto->stock < $item['cantidad']) {
                    abort(422, "Stock insuficiente de {$producto->nombre}");
                }

                $producto->decrement('stock', $item['cantidad']);

                $pedido->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $producto->precio_cop,
                ]);

                $total += $producto->precio_cop * $item['cantidad'];
            }

            $pedido->update(['total_cop' => $total]);

            return $pedido->load(['cliente', 'detalles.producto']);
        });

        return (new PedidoResource($pedido))
            ->response()
            ->setStatusCode(201);
    }

    public function actualizarEstado(UpdateEstadoPedidoRequest $request, Pedido $pedido)
    {
        $pedido->update(['estado' => $request->validated()['estado']]);

        return new PedidoResource($pedido->load(['cliente', 'detalles.producto']));
    }
}
