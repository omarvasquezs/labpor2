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
            $table->string('titulo');
            $table->string('cliente');
            $table->string('tipo_trabajo');
            $table->foreignId('designer_id')->nullable()->constrained('users');
            $table->string('estado')->default('pendiente'); // pendiente, en_progreso, revision, aprobado, rechazado
            $table->date('fecha_solicitud');
            $table->date('fecha_entrega')->nullable();
            $table->string('prioridad')->nullable();
            $table->string('archivo_path')->nullable();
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
