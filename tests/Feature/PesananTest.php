<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PesananTest extends TestCase
{
    public function test_pesan_page_displays_provinces_from_api(): void
    {
        Http::fake([
            'https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json' => Http::response([
                ['id' => '11', 'name' => 'ACEH'],
                ['id' => '31', 'name' => 'DKI JAKARTA'],
            ], 200),
        ]);

        $response = $this->get('/pesan');

        $response->assertOk();
        $response->assertSee('ACEH');
        $response->assertSee('DKI JAKARTA');
    }

    public function test_pesan_page_handles_api_failure_gracefully(): void
    {
        Http::fake([
            'https://emsifa.github.io/*' => function (): never {
                throw new ConnectionException('Network unreachable');
            },
        ]);

        $response = $this->get('/pesan');

        $response->assertOk();
        $response->assertSee('Form Pesanan Souvenir');
    }

    public function test_kota_endpoint_returns_regencies_json(): void
    {
        Http::fake([
            'https://emsifa.github.io/api-wilayah-indonesia/api/regencies/11.json' => Http::response([
                ['id' => '1101', 'province_id' => '11', 'name' => 'KABUPATEN SIMEULUE'],
            ], 200),
        ]);

        $response = $this->getJson('/pesan/kota/11');

        $response->assertOk()
            ->assertJsonFragment([
                'id' => '1101',
                'name' => 'KABUPATEN SIMEULUE',
            ]);
    }

    public function test_landing_page_renders_weather_banner_when_open_meteo_succeeds(): void
    {
        Http::fake([
            'https://api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 30.4,
                    'wind_speed_10m' => 7.2,
                ],
            ], 200),
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Cuaca Jakarta saat ini:');
        $response->assertSee('30.4');
    }

    public function test_landing_page_handles_weather_api_failure_gracefully(): void
    {
        Http::fake([
            'https://api.open-meteo.com/*' => function (): never {
                throw new ConnectionException('Timeout');
            },
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Cuaca Jakarta saat ini:');
    }
}
