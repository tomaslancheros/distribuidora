<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiColombiaService
{
    public function departamentos(): ?array
    {
        return $this->cachedGet('api_colombia.departamentos', 'Department');
    }

    public function ciudades(int $departmentId): ?array
    {
        return $this->cachedGet(
            "api_colombia.departamento.{$departmentId}.ciudades",
            "Department/{$departmentId}/cities"
        );
    }

    private function cachedGet(string $key, string $path): ?array
    {
        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        try {
            $respuesta = Http::timeout(10)
                ->acceptJson()
                ->get(rtrim(config('services.api_colombia.url'), '/').'/'.$path);

            if ($respuesta->failed()) {
                Log::warning('API Colombia respondió con error', [
                    'status' => $respuesta->status(),
                    'path' => $path,
                ]);

                return null;
            }

            $datos = $respuesta->json();

            if (! is_array($datos)) {
                Log::warning('API Colombia devolvió una respuesta JSON inválida', [
                    'path' => $path,
                ]);

                return null;
            }

            Cache::put($key, $datos, now()->addMinutes(10));

            return $datos;
        } catch (ConnectionException $e) {
            Log::error('No se pudo conectar con API Colombia', [
                'mensaje' => $e->getMessage(),
                'path' => $path,
            ]);

            return null;
        }
    }
}
