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
        Schema::create('schedule_notifications', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // creator/admin
            $table->string('title');
            $table->text('message');
            $table->string('type')->nullable();
            $table->string('url')->nullable();
            $table->json('all_data')->nullable(); // store groups, filters, etc.
            $table->timestamp('schedule_at')->nullable();
            $table->enum('status', ['scheduled', 'sent', 'cancelled'])->default('scheduled');
            // $table->boolean('send_mail')->default(0)->comment('0 = Not Send, 1 = Sent');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_notifications');
    }
};
