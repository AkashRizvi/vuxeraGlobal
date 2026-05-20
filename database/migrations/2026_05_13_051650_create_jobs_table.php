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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();$table->string('title');
            $table->string('company');
            $table->string('company_logo')->nullable();
            $table->string('location');
            $table->string('country');
            $table->enum('type', ['full-time', 'part-time', 'remote','remote', 'hybrid', 'contract', 'internship']);
            $table->string('category');
            $table->longText('description');
            $table->string('salary_range')->nullable();
            $table->string('experience_level')->nullable(); // junior, mid, senior
            $table->date('deadline');
            $table->string('apply_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('slug')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
