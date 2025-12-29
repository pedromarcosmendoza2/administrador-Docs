<?php
// database/migrations/xxxx_xx_xx_create_documentos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('folio');
            $table->date('fecha');
            $table->string('tipo_documento');
            $table->string('remitente');
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['pendiente', 'en_proceso', 'atendido', 'cerrado'])->default('pendiente');
            $table->foreignId('departamento_actual_id')->constrained('departamentos');
            $table->foreignId('creado_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('documentos');
    }
};
