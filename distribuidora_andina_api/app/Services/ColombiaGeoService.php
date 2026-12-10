<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ColombiaGeoService
{
    public function departamentos(): ?array
    {
        return Cache::remember('colombia_departamentos', 3600, function () {
            $respuesta = Http::timeout(10)->get(config('services.colombia.url') . '/Department');

            if ($respuesta->failed()) {
                return null;
            }

            return $respuesta->json();
        });
    }

    public function ciudadesPorDepartamento(int $departmentId): ?array
    {
        $respuesta = Http::timeout(10)->get(config('services.colombia.url') . "/Department/{$departmentId}/cities");

        if ($respuesta->failed()) {
            return null;
        }

        return $respuesta->json();
    }
}
