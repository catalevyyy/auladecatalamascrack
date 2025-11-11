<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_focos', function (Blueprint $table) {
            $table->id();
            
            // Relación 1:N con Foco
            $table->foreignId('foco_id')->constrained('focos')->onDelete('cascade');
            
            $table->dateTime('fecha');
            $table->time('HoraInicio');
            $table->time('HoraFin')->nullable();
            $table->string('estado'); // E.g., "encendido", "apagado"
            // $table->integer('intensidad_usada')->nullable(); // Opcional
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_focos');
    }
};