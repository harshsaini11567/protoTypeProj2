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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->uuid();

            $table->string('name')->nullable();
            $table->datetime('event_date_time')->nullable();
            $table->datetime('event_end_date_time')->nullable();
            $table->integer('member_limit')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->text('description')->nullable();
            $table->text('location')->nullable();
            $table->boolean('generate_qr')->default(0)->comment('0 => No Need to Generate, 1 => Need to Generate');

            $table->enum('status', array_keys(config('constant.event_status')))->default('pending');

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
