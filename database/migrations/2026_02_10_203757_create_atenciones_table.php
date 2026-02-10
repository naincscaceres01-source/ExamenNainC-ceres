<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atenciones', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->time('hora');
            $table->text('motivo')->nullable();
            $table->foreignId('paciente_id')
                  ->constrained('pacientes')
                  ->onDelete('restrict');
            $table->foreignId('profesional_id')
                  ->constrained('profesionales')
                  ->onDelete('restrict');
            $table->foreignId('categoria_motivo_id')
                  ->constrained('categorias_motivos')
                  ->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atenciones');
    }
};