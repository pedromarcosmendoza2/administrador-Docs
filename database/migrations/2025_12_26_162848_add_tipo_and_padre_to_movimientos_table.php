<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('movimientos', function (Blueprint $table) {
            // Tipo de movimiento
            $table->enum('tipo_movimiento', ['turnado', 'respuesta', 'reasignacion'])
                ->after('a_departamento_id');

            // Movimiento padre para rastrear la ruta
            $table->unsignedBigInteger('movimiento_padre_id')->nullable()->after('tipo_movimiento');

            // Relación con la misma tabla
            $table->foreign('movimiento_padre_id')
                ->references('id')
                ->on('movimientos')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('movimientos', function (Blueprint $table) {
            $table->dropForeign(['movimiento_padre_id']);
            $table->dropColumn(['tipo_movimiento', 'movimiento_padre_id']);
        });
    }
};
