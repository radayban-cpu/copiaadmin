<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('titulo_id')->constrained('titulo')->onDelete('cascade');
            $table->foreignId('tipo_imagen_id')->constrained('tipo_imagen')->onDelete('cascade');
            $table->string('url', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagen');
    }
};
