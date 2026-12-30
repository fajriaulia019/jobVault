<?php

namespace App\Models;

use Database\Factories\JobListingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JobListing extends Model
{
    /** @use HasFactory<JobListingFactory> */
    use HasFactory;

    protected $fillable = [
        'company_name',
        'job_position',
        'job_description',
        'requirements',
        'location',
        'source_platform',
        'source_url',
        'date_discovered',
        'application_deadline',
        'personal_notes',
        'status',
        'date_applied',
    ];

    protected function casts(): array
    {
        return [
            'date_discovered' => 'date',
            'application_deadline' => 'date',
            'date_applied' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (JobListing $jobListing): void {
            if (! $jobListing->slug || $jobListing->isDirty(['company_name', 'job_position'])) {
                $jobListing->slug = static::generateUniqueSlug(
                    $jobListing->company_name,
                    $jobListing->job_position,
                    $jobListing->exists ? $jobListing->id : null,
                );
            }
        });
    }

    public static function generateUniqueSlug(string $companyName, string $jobPosition, ?int $ignoreId = null): string
    {
        $base = trim(Str::slug($companyName.' '.$jobPosition), '-');
        $base = $base !== '' ? rtrim(Str::limit($base, 220, ''), '-') : 'lowongan';

        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getDeadlineUrgencyAttribute(): ?string
    {
        if (! $this->application_deadline || $this->status === 'applied') {
            return null;
        }

        $now = now();
        $deadline = $this->application_deadline;
        $daysUntilDeadline = $now->diffInDays($deadline, false);

        if ($daysUntilDeadline < 0) {
            return 'expired';
        } elseif ($daysUntilDeadline < 1) {
            return 'critical';
        } elseif ($daysUntilDeadline <= 3) {
            return 'high';
        } elseif ($daysUntilDeadline <= 7) {
            return 'medium';
        }

        return 'normal';
    }

    public function scopeWithDeadline($query)
    {
        return $query->whereNotNull('application_deadline');
    }

    public function scopeNotApplied($query)
    {
        return $query->whereNotIn('status', ['applied', 'assessment', 'interview', 'offered', 'rejected', 'withdrawn']);
    }

    public function scopeSearch($query, string $search)
    {
        $escaped = addcslashes($search, '\\%_');

        return $query->where(function ($q) use ($escaped) {
            $q->where('company_name', 'like', "%{$escaped}%")
                ->orWhere('job_position', 'like', "%{$escaped}%");
        });
    }
}
