<?php

namespace Database\Factories;

use App\Models\JobListing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobListing>
 */
class JobListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['saved', 'interested', 'applied', 'assessment', 'interview', 'offered', 'rejected', 'withdrawn'];
        $status = fake()->randomElement($statuses);
        
        $companies = [
            'PT Teknologi Maju Indonesia',
            'PT Digital Nusantara',
            'PT Inovasi Solusi Global',
            'PT Mitra Karya Sejahtera',
            'PT Berkah Teknologi',
            'PT Cahaya Digital',
            'Gojek Indonesia',
            'Tokopedia',
            'Bukalapak',
            'Shopee Indonesia',
            'Traveloka',
            'PT Bank Mandiri',
            'PT Telkom Indonesia',
            'PT Astra International',
        ];

        $positions = [
            'Frontend Developer',
            'Backend Developer',
            'Full Stack Developer',
            'Mobile Developer',
            'DevOps Engineer',
            'Data Analyst',
            'Product Manager',
            'UI/UX Designer',
            'QA Engineer',
            'Business Analyst',
        ];

        $platforms = ['JobStreet', 'LinkedIn', 'Glints', 'Kalibrr', 'Indeed', 'Website Perusahaan', 'Referral'];
        $locations = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Semarang', 'Remote', 'Hybrid'];

        $dateDiscovered = fake()->dateTimeBetween('-3 months', 'now');
        $deadlineDate = fake()->optional(0.7)->dateTimeBetween($dateDiscovered, '+30 days');

        return [
            'company_name' => fake()->randomElement($companies),
            'job_position' => fake()->randomElement($positions),
            'job_description' => fake()->paragraphs(3, true),
            'requirements' => fake()->paragraphs(2, true),
            'location' => fake()->randomElement($locations),
            'source_platform' => fake()->randomElement($platforms),
            'source_url' => fake()->optional(0.8)->url(),
            'date_discovered' => $dateDiscovered,
            'application_deadline' => $deadlineDate,
            'personal_notes' => fake()->optional(0.5)->sentence(),
            'status' => $status,
            'date_applied' => in_array($status, ['applied', 'assessment', 'interview', 'offered', 'rejected']) 
                ? fake()->dateTimeBetween($dateDiscovered, 'now') 
                : null,
        ];
    }
}
