<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->time('HoraInicio');
            $table->time('HoraFin');
            $table->string('tipoOrigen'); // E.g., "Horario", "Ad-hoc", "Receso"
            
            // Relación 1:N con Aula
            $table->foreignId('aula_id')->constrained('aulas')->onDelete('cascade');
            
            // Relación 1:N con Materia
            $table->foreignId('materia_id')->constrained('materias')->onDelete('cascade');
            
            // Relación con Horario (puede ser nula si es una reserva ad-hoc)
            $table->foreignId('horario_id')->nullable()->constrained('horarios')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};