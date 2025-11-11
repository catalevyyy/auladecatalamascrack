<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('focos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('Tipo'); // E.g., "LED", "Fluorescente"
            $table->string('Ubicacion'); // E.g., "Pizarra", "Fondo"
            $table->integer('Intensidad')->default(100); // En porcentaje (0-100)
            
            // Relación 1:N con Aula (Un foco pertenece a un aula)
            $table->foreignId('aula_id')->constrained('aulas')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focos');
    }
};