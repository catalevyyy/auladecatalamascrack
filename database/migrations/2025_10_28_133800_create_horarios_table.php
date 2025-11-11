<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->string('código')->unique();
            $table->string('Dia'); // E.g., "Lunes", "Martes"
            $table->string('Turno'); // E.g., "Mañana", "Tarde"
            $table->time('HoraInicio');
            $table->time('HoraFin');
            $table->string('Periodo'); // E.g., "Primer Cuatrimestre"
            $table->boolean('necesitaReserva')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};