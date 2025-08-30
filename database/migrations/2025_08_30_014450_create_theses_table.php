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
        Schema::create('theses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->text('keywords')->nullable(); // Para las palabras clave
            $table->integer('publication_year'); // El año de la tesis
            $table->string('file_path'); // Ruta del archivo PDF
            $table->string('cover_image_path'); // Ruta de la portada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theses');
    }
};