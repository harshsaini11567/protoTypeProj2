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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid();
            $table->string('name')->nullable();            
            $table->string('company_name')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('contact_number')->nullable(); // already exists            
            $table->string('instagram_handle')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('venue_name')->nullable();
            $table->unsignedBigInteger('venue_type')->nullable();
            $table->longText('venue_description')->nullable();
            $table->string('password');

            $table->string('stripe_user_id')->nullable();

            $table->enum('status', array_keys(config('constant.status')))
                ->default('active');
                

            $table->text('device_token')->nullable();    
            $table->tinyInteger('approval_status')->default(0)->comment('0 = pending, 1 = approved, 2 = rejected');
            $table->boolean('is_paused')->default(0)->index()->comment('0 => Not Paused, 1 => Paused');
            $table->boolean('is_first_login')->default(0)->comment('0 => Not login yet, 1 => First Login Complete');

            $table->text('fcm_token')->nullable();
            
            $table->timestamp('consent_at')->nullable()->comment('User accepted T&C and Privacy Policy');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
