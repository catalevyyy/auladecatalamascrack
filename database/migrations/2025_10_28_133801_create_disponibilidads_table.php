<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disponibilidads', function (Blueprint $table) {
            $table->id();
            
            // Relación 1:N con Aula
            $table->foreignId('aula_id')->constrained('aulas')->onDelete('cascade');
            
            // Relación 1:N con Horario (Esta disponibilidad es generada por un horario)
            $table->foreignId('horario_id')->constrained('horarios')->onDelete('cascade');
            
            $table->date('fecha');
            $table->time('hora'); // O `horaInicio` y `horaFin` si es un bloque
            $table->string('estado'); // E.g., "Ocupado", "Disponible", "Reservado"

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disponibilidads');
    }
};