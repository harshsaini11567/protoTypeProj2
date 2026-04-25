<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_subscriptions', function (Blueprint $table) {
            $table->id();

           $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade'); // 

            $table->foreignId('plan_id')
                ->constrained('subscription_plans')
                ->onDelete('cascade'); // 

            $table->string('stripe_subscription_id')->nullable();

            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();

            $table->json('plan_details')->nullable();
            
            $table->enum('status', array_keys(config('constant.subscription_status')))->default('active');

            $table->timestamp('cancel_at')->nullable();
            $table->timestamp('canceled_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_subscriptions');
    }
};
