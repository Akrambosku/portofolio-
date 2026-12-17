<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Throwable;

class PesananController extends Controller
{
    private string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    /**
     * Show the souvenir order form populated with Indonesian provinces.
     */
    public function create(): View
    {
        $provinsi = $this->fetchJson("{$this->baseUrl}/provinces.json");

        return view('pesan', compact('provinsi'));
    }

    /**
     * Return regencies/cities JSON for the selected province ID.
     */
    public function kota(string $idProvinsi): JsonResponse
    {
        if (! preg_match('/^\d+$/', $idProvinsi)) {
            return response()->json([]);
        }

        $kota = $this->fetchJson("{$this->baseUrl}/regencies/{$idProvinsi}.json");

        return response()->json($kota);
    }

    /**
     * Fetch a JSON array from an external endpoint with graceful offline fallback.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchJson(string $url): array
    {
        try {
            $res = Http::timeout(5)->get($url);

            if ($res->successful() && is_array($res->json())) {
                return $res->json();
            }
        } catch (Throwable) {
            return [];
        }

        return [];
    }
}
