<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TrmService
{
    public function tasaActual(): ?float
    {
        $cached = Cache::get('trm.valor_actual');

        if (is_numeric($cached)) {
            return (float) $cached;
        }

        try {
            $respuesta = Http::timeout(10)
                ->acceptJson()
                ->get(config('services.trm.url'), [
                    '$limit' => 1,
                    '$order' => 'vigenciadesde DESC',
                ]);

            if ($respuesta->failed()) {
                Log::warning('La TRM respondió con error', [
                    'status' => $respuesta->status(),
                ]);

                return null;
            }

            $valor = $respuesta->json('0.valor');

            if (! is_numeric($valor)) {
                Log::warning('La TRM devolvió un valor inválido');

                return null;
            }

            $tasa = (float) $valor;
            Cache::put('trm.valor_actual', $tasa, now()->addMinutes(10));

            return $tasa;
        } catch (ConnectionException $e) {
            Log::error('No se pudo consultar la TRM', [
                'mensaje' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
