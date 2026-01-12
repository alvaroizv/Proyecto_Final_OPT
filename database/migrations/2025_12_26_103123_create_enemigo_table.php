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
        Schema::create('enemigo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('vida_T');
            $table->integer('ataque_T');
            $table->foreignId('zona_id')->constrained('zona');
            $table->foreignId('arma_id')->constrained('arma');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enemigo');
    }
};
