<?php

// database/migrations/xxxx_xx_xx_create_archivos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('archivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nombre_archivo');
            $table->string('ruta');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('archivos');
    }
};
