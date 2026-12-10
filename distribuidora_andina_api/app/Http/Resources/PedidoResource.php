<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'estado' => $this->estado,
            'total_cop' => (float) $this->total_cop,
            'created_at' => $this->created_at?->toISOString(),
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'detalles' => $this->whenLoaded('detalles', function () {
                return $this->detalles->map(fn ($d) => [
                    'id' => $d->id,
                    'producto_id' => $d->producto_id,
                    'producto' => $d->producto?->nombre,
                    'cantidad' => $d->cantidad,
                    'precio_unitario' => (float) $d->precio_unitario,
                    'subtotal' => (float) ($d->cantidad * $d->precio_unitario),
                ]);
            }),
        ];
    }
}
