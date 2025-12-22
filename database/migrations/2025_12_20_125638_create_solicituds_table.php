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
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('ordenes')->onDelete('cascade');
            $table->foreignId('designer_id')->nullable()->constrained('users');
            $table->string('estado')->default('pendiente');
            $table->date('fecha_inicio')->nullable(); // "Iniciado"
            $table->date('fecha_aprobacion')->nullable(); // "Aprobado"
            $table->string('archivo_path')->nullable();
            
            // Legacy/Optional fields kept nullable for safety or specific use cases
            $table->string('titulo')->nullable(); 
            $table->string('cliente')->nullable(); 
            $table->string('tipo_trabajo')->nullable();
            $table->date('fecha_solicitud')->default(now()); // Backend default
            $table->date('fecha_entrega')->nullable();
            $table->string('prioridad')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicituds');
    }
};
