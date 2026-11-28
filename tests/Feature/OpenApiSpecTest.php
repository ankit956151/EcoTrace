<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class OpenApiSpecTest extends TestCase
{
    public function test_openapi_json_is_valid_and_grouped_for_customer_and_seller(): void
    {
        $spec = json_decode(file_get_contents(base_path('docs/openapi.json')), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('3.0.3', $spec['openapi']);
        $this->assertSame('EcoTrace E-Waste Management API', $spec['info']['title']);
        $this->assertContains('Customer API', array_column($spec['tags'], 'name'));
        $this->assertContains('Seller API', array_column($spec['tags'], 'name'));
        $this->assertSame(['/api'], array_column($spec['servers'], 'url'));
        $this->assertArrayHasKey('bearerAuth', $spec['components']['securitySchemes']);
    }

    public function test_openapi_paths_match_registered_api_routes(): void
    {
        $spec = json_decode(file_get_contents(base_path('docs/openapi.json')), true, 512, JSON_THROW_ON_ERROR);

        $documented = [];
        foreach ($spec['paths'] as $path => $operations) {
            foreach ($operations as $method => $operation) {
                if (in_array(strtoupper($method), ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
                    $documented[] = strtoupper($method) . ' ' . $path;
                }
            }
        }

        $registered = [];
        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();

            if (! str_starts_with($uri, 'api/')) {
                continue;
            }

            foreach ($route->methods() as $method) {
                if (in_array($method, ['HEAD', 'OPTIONS'], true)) {
                    continue;
                }

                $registered[] = $method . ' /' . substr($uri, 4);
            }
        }

        sort($documented);
        sort($registered);

        $this->assertSame($registered, $documented);
    }

    public function test_openapi_documents_uuid_parameters_and_no_numeric_resource_ids(): void
    {
        $spec = json_decode(file_get_contents(base_path('docs/openapi.json')), true, 512, JSON_THROW_ON_ERROR);
        $encoded = json_encode($spec, JSON_THROW_ON_ERROR);

        $this->assertStringNotContainsString('/requests/{id}', $encoded);
        $this->assertStringNotContainsString('/assignments/{id}', $encoded);
        $this->assertArrayHasKey('uuid', $spec['components']['parameters']);
        $this->assertSame('uuid', $spec['components']['parameters']['uuid']['schema']['format']);
    }
}
