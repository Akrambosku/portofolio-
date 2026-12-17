<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Http;
use Throwable;

class PortfolioController extends Controller
{
    /**
     * Display the landing page with a live Jakarta weather banner.
     */
    public function index(): View
    {
        $suhu = null;

        try {
            $res = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.21,
                'longitude' => 106.85,
                'current' => 'temperature_2m,wind_speed_10m',
            ]);

            if ($res->successful()) {
                $suhu = $res->json('current.temperature_2m');
            }
        } catch (Throwable) {
            $suhu = null;
        }

        return view('portfolio', compact('suhu'));
    }
}
