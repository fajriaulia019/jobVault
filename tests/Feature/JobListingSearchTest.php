<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobListingSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_search_and_status_filter_treat_input_as_values_not_sql(): void
    {
        JobListing::factory()->create([
            'company_name' => 'PT Aman',
            'job_position' => 'Backend Developer',
            'status' => 'saved',
        ]);

        $this->get(route('job-listings.index', ['search' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('PT Aman')
            ->assertSee('Belum ada arsip yang cocok');

        $this->get(route('job-listings.index', ['search' => '%']))
            ->assertOk()
            ->assertDontSee('PT Aman')
            ->assertSee('Belum ada arsip yang cocok');

        $this->get(route('job-listings.index', ['status' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('PT Aman');

        $this->get(route('job-listings.index', ['search' => 'Aman']))
            ->assertOk()
            ->assertSee('PT Aman');
    }
}
