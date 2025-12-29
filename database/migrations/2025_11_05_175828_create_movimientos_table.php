<?php

// database/migrations/xxxx_xx_xx_create_movimientos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->cascadeOnDelete();
            $table->foreignId('de_departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('a_departamento_id')->constrained('departamentos')->cascadeOnDelete();
            $table->timestamp('fecha_turnado')->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('atendido_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_atendido')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('movimientos');
    }
};
