<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->string('id', 50)->primary();
            $table->string('name', 200);
            $table->string('name_ar', 200)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('city_ar', 100)->nullable();
            $table->string('category', 50)->nullable();
            $table->string('category_ar', 50)->nullable();
            $table->double('lat')->nullable();
            $table->double('lng')->nullable();
            $table->integer('year_established')->nullable();
            $table->string('era', 100)->nullable();
            $table->string('era_ar', 100)->nullable();
            $table->text('image')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
