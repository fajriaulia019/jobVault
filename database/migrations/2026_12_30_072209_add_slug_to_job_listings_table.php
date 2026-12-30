<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('job_position');
        });

        $usedSlugs = [];

        DB::table('job_listings')
            ->orderBy('id')
            ->get(['id', 'company_name', 'job_position'])
            ->each(function (object $job) use (&$usedSlugs): void {
                $base = trim(Str::slug($job->company_name.' '.$job->job_position), '-');
                $base = $base !== '' ? rtrim(Str::limit($base, 220, ''), '-') : 'lowongan';

                $slug = $base;
                $suffix = 2;

                while (isset($usedSlugs[$slug])) {
                    $slug = $base.'-'.$suffix;
                    $suffix++;
                }

                $usedSlugs[$slug] = true;

                DB::table('job_listings')
                    ->where('id', $job->id)
                    ->update(['slug' => $slug]);
            });

        Schema::table('job_listings', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
