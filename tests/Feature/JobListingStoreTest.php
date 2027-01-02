<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobListingStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'company_name' => 'PT Contoh',
            'job_position' => 'Backend Developer',
            'job_description' => 'Membangun layanan backend.',
            'requirements' => 'Menguasai PHP dan Laravel.',
            'location' => 'Jakarta',
            'source_platform' => 'LinkedIn',
            'source_url' => 'https://example.com/lowongan/123',
            'date_discovered' => '2026-12-29',
            'application_deadline' => '2027-01-10',
            'personal_notes' => 'Catatan pribadi.',
            'status' => 'saved',
        ], $overrides);
    }

    public function test_valid_job_listing_is_stored_with_default_status(): void
    {
        $payload = $this->validPayload();
        unset($payload['status']);

        $response = $this->post(route('job-listings.store'), $payload);

        $response->assertRedirect(route('job-listings.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('job_listings', [
            'company_name' => 'PT Contoh',
            'job_position' => 'Backend Developer',
            'status' => 'saved',
            'date_applied' => null,
        ]);
    }

    public function test_applied_status_records_date_applied_when_empty(): void
    {
        $response = $this->post(route('job-listings.store'), $this->validPayload([
            'status' => 'applied',
            'date_applied' => '',
        ]));

        $response->assertRedirect(route('job-listings.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('job_listings', [
            'company_name' => 'PT Contoh',
            'status' => 'applied',
        ]);
        $this->assertSame(now()->toDateString(), JobListing::query()->sole()->date_applied->toDateString());
    }

    public function test_job_listing_requires_mandatory_fields(): void
    {
        $response = $this->from(route('job-listings.create'))->post(route('job-listings.store'), []);

        $response->assertRedirect(route('job-listings.create'));
        $response->assertSessionHasErrors([
            'company_name',
            'job_position',
            'job_description',
            'requirements',
            'date_discovered',
        ]);
        $this->assertSame('Nama perusahaan wajib diisi.', session('errors')->first('company_name'));
    }

    public function test_invalid_status_url_scheme_and_dates_are_rejected(): void
    {
        $response = $this->from(route('job-listings.create'))->post(route('job-listings.store'), $this->validPayload([
            'status' => 'hacked',
            'source_url' => 'javascript:alert(1)',
            'date_discovered' => '2026-12-29',
            'application_deadline' => '2026-12-20',
            'date_applied' => '2026-12-01',
        ]));

        $response->assertRedirect(route('job-listings.create'));
        $response->assertSessionHasErrors(['status', 'source_url', 'application_deadline', 'date_applied']);
        $this->assertDatabaseCount('job_listings', 0);
    }

    public function test_dangerous_input_is_escaped_on_detail_page(): void
    {
        $response = $this->post(route('job-listings.store'), $this->validPayload([
            'company_name' => '</title><script>alert("xss")</script>',
            'job_position' => 'Posisi <b>Uji</b>',
            'job_description' => 'Deskripsi <img src=x onerror=alert(1)>',
        ]));

        $response->assertRedirect(route('job-listings.index'));
        $this->assertDatabaseCount('job_listings', 1);

        $job = JobListing::query()->sole();
        $response = $this->get(route('job-listings.show', $job));

        $response->assertOk();
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertDontSee('<img src=x onerror=alert(1)>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_unexpected_fields_are_not_mass_assigned(): void
    {
        $response = $this->post(route('job-listings.store'), $this->validPayload([
            'id' => 9999,
            'created_at' => '2000-01-01 00:00:00',
        ]));

        $response->assertRedirect(route('job-listings.index'));

        $job = JobListing::query()->sole();
        $this->assertNotSame(9999, $job->id);
        $this->assertNotSame('2000-01-01 00:00:00', $job->created_at->format('Y-m-d H:i:s'));
    }
}
