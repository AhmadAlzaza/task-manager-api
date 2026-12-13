<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiErrorHandlingTest extends TestCase
{
    public function test_api_returns_method_not_allowed_for_unsupported_http_method(): void
    {
        $response = $this->postJson('/api/v1/tasks/1');

        $response->assertStatus(405)
            ->assertExactJson([
                'success' => false,
                'message' => 'Method Not Allowed',
                'errors' => null,
            ]);
    }
}
