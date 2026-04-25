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
        Schema::create('event_content_likes', function (Blueprint $table) {
            $table->id();
            $table->uuid();

            $table->unsignedBigInteger('event_content_id')->nullable();
            $table->unsignedBigInteger('member_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('event_content_id')->references('id')->on('event_contents');
            $table->foreign('member_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_content_likes');
    }
};
