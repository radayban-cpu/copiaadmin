<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('episodio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('titulo_id')->constrained('titulo')->onDelete('cascade');
            $table->integer('numero')->nullable();
            $table->string('nombre', 100);
            $table->integer('duracion')->nullable(); // minutos o segundos
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('episodio');
    }
};
