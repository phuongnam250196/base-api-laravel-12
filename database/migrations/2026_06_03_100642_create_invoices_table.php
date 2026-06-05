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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->comment('企業ID');
            $table->string('code', 255)->comment('請求書番号');
            $table->integer('amount')->nullable()->comment('請求金額');
            $table->date('issued_date')->nullable()->comment('請求書発行日');
            $table->date('payment_date')->nullable()->comment('お支払期限');
            $table->boolean('status')->nullable()->comment('支払状況');
            $table->integer('declare_amount')->nullable()->comment('申告金額');
            $table->text('declare_content')->nullable()->comment('内容');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
