<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('muebles', function (Blueprint $table) {
            $table->id();
            $table->string('nroInventario')->unique();
            $table->string('nombre'); // E.g., "Silla", "Mesa", "Proyector"
            $table->boolean('EsProyector')->default(false);
            $table->string('Estado'); // E.g., "funcional", "en mantenimiento", "fuera de servicio", "sin cable HDMI"
            
            // Relación 1:N con Aula (Un mueble pertenece a un aula)
            $table->foreignId('aula_id')->constrained('aulas')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('muebles');
    }
};