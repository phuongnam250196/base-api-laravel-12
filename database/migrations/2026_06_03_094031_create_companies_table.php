<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Company;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('ユーザーID');
            $table->string('code', 255)->nullable()->comment('企業番号');
            $table->string('name', 255)->nullable()->comment('企業名');
            $table->string('post_code', 8)->nullable()->comment('郵便番号');
            $table->string('prefecture', 255)->nullable()->comment('都道府県');
            $table->string('address_1', 500)->nullable()->comment('市区町村番地');
            $table->string('address_2', 255)->nullable()->comment('建物名／部屋番号');
            $table->boolean('is_active')->default(Company::ACTIVE)->nullable()->comment('ステータス');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
