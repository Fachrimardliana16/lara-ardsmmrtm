<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityPathsTest extends TestCase
{
    public function test_private_api_files_are_not_served(): void
    {
        foreach ([
            '/api/storage/ardson.sqlite',
            '/api/storage/logs/app.log',
            '/api/data/seed.json',
            '/api/admin.php',
            '/api/make-admin.php',
            '/api/install.php',
        ] as $path) {
            $response = $this->get($path);
            $this->assertContains($response->getStatusCode(), [403, 404], $path);
        }
    }

    public function test_login_page_does_not_publish_demo_credentials(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('Demo credentials')
            ->assertDontSee('auth-demo');
    }

}
