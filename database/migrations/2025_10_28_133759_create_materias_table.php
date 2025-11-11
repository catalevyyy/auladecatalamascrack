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
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->string('Nombre');
            $table->string('Carrera');
            $table->integer('Año');
            $table->string('TipoCursada'); // E.g., "Anual", "Cuatrimestral"
            
            // --- LA LÍNEA CORREGIDA ESTÁ AQUÍ ---
            // Se agregó ->nullable() para permitir que 'onDelete('set null')' funcione.
            $table->foreignId('docente_id')->nullable()->constrained('docentes')->onDelete('set null');
            // --- FIN DE LA CORRECCIÓN ---
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materias');
    }
};