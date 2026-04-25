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
        Schema::create('event_members', function (Blueprint $table) {
            $table->id();
            $table->uuid();

            $table->unsignedBigInteger('event_id')->nullable();
            $table->unsignedBigInteger('member_id')->nullable();

            $table->string('qr_id')->nullable();

            $table->unsignedBigInteger('invited_by')->nullable();
            // $table->enum('invite_type', ['bulk', 'manual'])
            //     ->default('manual')
            //     ->comment('bulk = basic plan monthly invite, manual = premium invite');
            
            $table->enum('status', array_keys(config('constant.event_member_status')))->default('pending');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('event_id')->references('id')->on('events');
            $table->foreign('member_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_members');
    }
};
