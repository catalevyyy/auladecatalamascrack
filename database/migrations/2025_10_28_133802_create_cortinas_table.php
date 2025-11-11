<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cortinas', function (Blueprint $table) {
            $table->id();
            $table->string('Ubicacion'); // E.g., "Ventana Izquierda"
            $table->string('Estado'); // E.g., "extendida", "media altura", "guardada"
            
            // Relación 1:N con Aula (Una cortina pertenece a un aula)
            $table->foreignId('aula_id')->constrained('aulas')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cortinas');
    }
};