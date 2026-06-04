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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->comment('企業ID');
            $table->string('stripe_subscription_id', 255)->comment('stripeのサブスクリプションID');
            $table->integer('price')->comment('月額料金');
            $table->date('trial_ends_at')->comment('トライアル終了日');
            $table->date('ends_at')->comment('サブスクリプション終了日');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
