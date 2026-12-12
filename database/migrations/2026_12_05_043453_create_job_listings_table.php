<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('company')->nullable();
            $table->string('location')->nullable();
            $table->string('employment_type')->nullable();
            $table->longText('description');
            $table->json('required_skills');
            $table->text('qualifications')->nullable();
            $table->date('posted_at')->nullable();
            $table->string('application_url')->nullable();
            $table->string('source_label');
            $table->string('source_url')->nullable();
            $table->boolean('is_sample')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'is_sample', 'posted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
