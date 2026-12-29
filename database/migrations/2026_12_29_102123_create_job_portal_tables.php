<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // up() builds the tables. Parents come before children.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('candidate');
            $table->string('status', 20)->default('active');
            $table->index(['role', 'status']);
        });

        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('headline')->nullable();
            $table->string('city')->nullable();
            $table->unsignedTinyInteger('experience_years')->default(0);
            $table->string('resume_path')->nullable();
            $table->timestamps();
            $table->index(['city', 'experience_years']);
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->unique()->constrained('users')->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('city')->nullable();
            $table->string('verification_status', 20)->default('pending');
            $table->timestamps();
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('type', 20);
            $table->string('city')->nullable();
            $table->string('status', 20)->default('draft'); // draft, active, closed
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'type', 'city', 'published_at']);
        });

        Schema::create('opportunity_skill', function (Blueprint $table) {
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->primary(['opportunity_id', 'skill_id']);
            $table->index(['skill_id', 'opportunity_id']);
        });

        Schema::create('candidate_skill', function (Blueprint $table) {
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->primary(['candidate_profile_id', 'skill_id']);
            $table->index(['skill_id', 'candidate_profile_id']);
        });

        Schema::create('candidate_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->string('institution');
            $table->string('degree');
            $table->year('start_year');
            $table->year('end_year')->nullable();
            $table->timestamps();
        });

        Schema::create('candidate_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('job_title');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('opportunity_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('submitted');
            $table->timestamps();
            $table->unique(['candidate_profile_id', 'opportunity_id']); // no duplicate applications
            $table->index(['opportunity_id', 'status']);
        });

        Schema::create('application_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->constrained('users')->restrictOnDelete();
            $table->string('to_status', 20);
            $table->timestamps();
            $table->index(['application_id', 'created_at']);
        });
    }

    // down() undoes everything, children first.
    public function down(): void
    {
        Schema::dropIfExists('application_status_histories');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('candidate_experiences');
        Schema::dropIfExists('candidate_educations');
        Schema::dropIfExists('candidate_skill');
        Schema::dropIfExists('opportunity_skill');
        Schema::dropIfExists('opportunities');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('candidate_profiles');

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'status']);
            $table->dropColumn(['role', 'status']);
        });
    }
};