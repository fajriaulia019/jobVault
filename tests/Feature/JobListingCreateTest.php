<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobListingCreateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_create_page_renders_form_and_existing_platform_suggestions(): void
    {
        JobListing::factory()->create(['source_platform' => 'LinkedIn']);

        $response = $this->get(route('job-listings.create'));

        $response->assertOk();
        $response->assertSee('Tambah Lowongan');
        $response->assertSee('name="company_name"', false);
        $response->assertSee('data-completeness-bar', false);
        $response->assertSee('<option value="LinkedIn"></option>', false);
    }

    public function test_edit_page_renders_shared_form_with_existing_data(): void
    {
        $job = JobListing::factory()->create([
            'company_name' => 'PT Lama',
            'job_position' => 'Data Analyst',
            'source_platform' => 'Glints',
        ]);

        $response = $this->get(route('job-listings.edit', $job));

        $response->assertOk();
        $response->assertSee('Ubah Lowongan');
        $response->assertSee('value="PT Lama"', false);
        $response->assertSee('value="Data Analyst"', false);
        $response->assertSee('value="Glints"', false);
        $response->assertSee('data-completeness-bar', false);
        $response->assertSee('5 dari 5 terisi');
    }
}
