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
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique(); // Se recomienda 'unique' para un código de alumno
            $table->string('nombre');
            $table->string('correo')->unique(); // Requerimiento: único
            $table->date('fecha_nacimiento');
            $table->enum('sexo', ['M', 'F', 'Otro']); // Ejemplo con enum
            $table->string('carrera');
            $table->timestamps(); // Campos created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
