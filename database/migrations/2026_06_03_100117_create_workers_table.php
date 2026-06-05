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
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->comment('企業ID');
            $table->string('name', 255)->nullable()->comment('名前');
            $table->date('date_of_birth')->nullable()->comment('生年月日');
            $table->string('post_code', 8)->nullable()->comment('郵便番号');
            $table->string('prefecture', 255)->nullable()->comment('都道府県');
            $table->string('address_1', 500)->nullable()->comment('市区町村番地');
            $table->string('address_2', 255)->nullable()->comment('建物名／部屋番号');
            $table->date('expiry_of_stay')->nullable()->comment('在留期限');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};
