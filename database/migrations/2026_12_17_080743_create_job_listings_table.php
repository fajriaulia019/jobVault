<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('job_position');
            $table->text('job_description');
            $table->text('requirements');
            $table->string('location')->nullable();
            $table->string('source_platform')->nullable();
            $table->string('source_url')->nullable();
            $table->date('date_discovered');
            $table->date('application_deadline')->nullable();
            $table->text('personal_notes')->nullable();
            $table->enum('status', [
                'saved',
                'interested',
                'applied',
                'assessment',
                'interview',
                'offered',
                'rejected',
                'withdrawn'
            ])->default('saved');
            $table->date('date_applied')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
