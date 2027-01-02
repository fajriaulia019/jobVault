<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobListingSlugTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'company_name' => 'PT Contoh',
            'job_position' => 'Backend Developer',
            'job_description' => 'Membangun layanan backend.',
            'requirements' => 'Menguasai PHP dan Laravel.',
            'date_discovered' => '2026-12-29',
            'status' => 'saved',
        ], $overrides);
    }

    public function test_slug_is_generated_from_company_and_position_and_used_by_route(): void
    {
        $this->post(route('job-listings.store'), $this->validPayload())
            ->assertRedirect(route('job-listings.index'));

        $job = JobListing::query()->sole();

        $this->assertSame('pt-contoh-backend-developer', $job->slug);
        $this->get('/job-listings/pt-contoh-backend-developer')
            ->assertOk()
            ->assertSee('Backend Developer');
        $this->get('/job-listings/'.$job->id)->assertNotFound();
    }

    public function test_duplicate_company_and_position_get_unique_slug_suffix(): void
    {
        $first = JobListing::factory()->create([
            'company_name' => 'PT Contoh',
            'job_position' => 'Backend Developer',
        ]);
        $second = JobListing::factory()->create([
            'company_name' => 'PT Contoh',
            'job_position' => 'Backend Developer',
        ]);

        $this->assertSame('pt-contoh-backend-developer', $first->slug);
        $this->assertSame('pt-contoh-backend-developer-2', $second->slug);
    }

    public function test_updating_company_or_position_regenerates_slug(): void
    {
        $job = JobListing::factory()->create([
            'company_name' => 'PT Contoh',
            'job_position' => 'Backend Developer',
        ]);

        $this->put(route('job-listings.update', $job), $this->validPayload([
            'company_name' => 'PT Baru',
            'job_position' => 'Data Analyst',
        ]))->assertRedirect('/job-listings/pt-baru-data-analyst');

        $this->assertDatabaseHas('job_listings', [
            'id' => $job->id,
            'slug' => 'pt-baru-data-analyst',
        ]);
    }
}
