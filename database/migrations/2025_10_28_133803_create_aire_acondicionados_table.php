<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aire_acondicionados', function (Blueprint $table) {
            $table->id();
            $table->string('MarcaModelo');
            $table->string('Estado'); // E.g., "encendido", "apagado", "mantenimiento"
            $table->date('mantenimiento')->nullable(); // Próxima fecha de mantenimiento
            
            // Relación 1:1 con Aula (Un AA pertenece a un aula)
            $table->foreignId('aula_id')->unique()->constrained('aulas')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aire_acondicionados');
    }
};