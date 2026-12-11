<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ClimaService
{
    public function actual(float $lat = 4.71, float $lon = -74.07): ?array
    {
        $url = config('services.clima.url');
        if (!$url) {
            return null;
        }

        try {
            $respuesta = Http::timeout(10)->get($url, [
                'latitude' => $lat,
                'longitude' => $lon,
                'current_weather' => true,
            ]);

            if ($respuesta->failed()) {
                return null;
            }

            return $respuesta->json('current_weather');
        } catch (\Throwable $e) {
            return null;
        }
    }
}