<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    /** @use HasFactory<\Database\Factories\JobListingFactory> */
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

    public function getDeadlineUrgencyAttribute(): ?string
    {
        if (!$this->application_deadline || $this->status === 'applied') {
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

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
                ->orWhere('job_position', 'like', "%{$search}%");
        });
    }
}
