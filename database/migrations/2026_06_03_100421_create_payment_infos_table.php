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
        Schema::create('payment_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->comment('企業ID');
            $table->string('stripe_id', 255)->comment('stripeのお客ID');
            $table->string('pm_name', 255)->nullable()->comment('カード名義人');
            $table->string('pm_last_four', 4)->comment('カードの下4桁');
            $table->string('pm_brand', 10)->comment('カードのブランド');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_infos');
    }
};
