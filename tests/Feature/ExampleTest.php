<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_with_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee("Lost Something?");
        $response->assertSee("Let's Find It.");
        $response->assertSee('Recently Approved Found Items');
        $response->assertSee('Recently Approved Lost Items');
    }
}
