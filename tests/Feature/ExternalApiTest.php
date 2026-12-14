<?php

namespace Tests\Feature;

use App\Services\ApiColombiaService;
use App\Services\TrmService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExternalApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_departments_and_cities_are_consumed_and_cached(): void
    {
        Http::fake([
            'api-colombia.com/api/v1/Department' => Http::response([
                ['id' => 3, 'name' => 'Arauca'],
            ]),
            'api-colombia.com/api/v1/Department/3/cities' => Http::response([
                ['id' => 1, 'name' => 'Arauquita'],
            ]),
        ]);

        $this->get('/departamentos')
            ->assertOk()
            ->assertSee('Arauca')
            ->assertSee('Consulta ciudades por departamento');

        $this->getJson('/departamentos/3/ciudades')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Arauquita');

        app(ApiColombiaService::class)->departamentos();
        app(ApiColombiaService::class)->ciudades(3);

        Http::assertSentCount(2);
    }

    public function test_department_service_returns_a_friendly_error_for_external_failures(): void
    {
        Http::fake([
            'api-colombia.com/api/v1/Department' => Http::response(['message' => 'offline'], 503),
            'api-colombia.com/api/v1/Department/3/cities' => Http::response(['message' => 'offline'], 503),
        ]);

        $this->get('/departamentos')
            ->assertOk()
            ->assertSee('No pudimos consultar el servicio');
        $this->getJson('/departamentos/3/ciudades')
            ->assertStatus(503)
            ->assertJsonPath('message', 'No fue posible consultar las ciudades en este momento.');
    }

    public function test_trm_service_reads_and_caches_a_numeric_rate(): void
    {
        Http::fake([
            'datos.gov.co/resource/mcec-87by.json*' => Http::response([
                ['valor' => '4000.50'],
            ]),
        ]);

        $service = app(TrmService::class);

        $this->assertSame(4000.5, $service->tasaActual());
        $this->assertSame(4000.5, $service->tasaActual());
        Http::assertSentCount(1);
    }

    public function test_trm_service_returns_null_when_the_provider_fails(): void
    {
        Http::fake([
            'datos.gov.co/resource/mcec-87by.json*' => Http::response([], 503),
        ]);

        $this->assertNull(app(TrmService::class)->tasaActual());
    }
}
