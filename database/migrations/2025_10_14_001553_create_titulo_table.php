<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('titulo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->text('sinopsis')->nullable();
            $table->year('año')->nullable();
            $table->integer('duracion')->nullable(); // minutos
            $table->foreignId('tipo_titulo_id')->constrained('tipo_titulo')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('titulo');
    }
};
