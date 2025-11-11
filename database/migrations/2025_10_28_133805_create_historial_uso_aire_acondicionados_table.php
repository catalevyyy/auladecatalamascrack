<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_uso_aire_acondicionados', function (Blueprint $table) {
            $table->id();
            
            // Relación 1:N con AireAcondicionado
            $table->foreignId('aire_acondicionado_id')->constrained('aire_acondicionados')->onDelete('cascade');
            
            $table->dateTime('fecha');
            $table->time('HoraInicio');
            $table->time('HoraFin')->nullable();
            $table->decimal('Temperatura', 4, 2); // E.g., 24.50
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_uso_aire_acondicionados');
    }
};