<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TrmService
{
    public function obtenerTrmActual(): ?array
    {
        return Cache::remember('trm_actual', 600, function () {
            $respuesta = Http::timeout(10)->get(config('services.trm.url'), [
                '$order' => 'vigenciadesde DESC',
                '$limit' => 1,
            ]);

            if ($respuesta->failed()) {
                return null;
            }

            $data = $respuesta->json();
            return $data[0] ?? null;
        });
    }
}
