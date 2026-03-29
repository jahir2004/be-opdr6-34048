<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ProductEinddatumLevering', function (Blueprint $table) {
            $table->integer('Id')->primary();
            $table->integer('ProductId')->nullable();
            $table->date('EinddatumLevering')->nullable();
            $table->foreign('ProductId')->references('Id')->on('Product')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ProductEinddatumLevering');
    }
};
