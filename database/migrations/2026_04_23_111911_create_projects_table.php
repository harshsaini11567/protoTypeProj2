<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // core
            $table->string('title');

            // SIMPLE CLIENT NAME (NOT RELATION)
            $table->string('client')->nullable();

            // type
            $table->enum('type', ['web', 'mobile', 'both'])->default('web');

            // people
            $table->foreignId('pre_sales_person_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('post_sales_person_id')->nullable()->constrained('users')->nullOnDelete();

            // duration
            $table->string('duration_value')->nullable();
            $table->enum('duration_type', ['days', 'hours'])->default('days');

            // dates
            $table->date('award_date')->nullable();
            $table->date('estimated_delivery_date')->nullable();

            // tech stack
            $table->json('tech_stack')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};