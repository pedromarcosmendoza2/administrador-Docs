<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('departamentos', function (Blueprint $table) {
            $table->tinyInteger('nivel')
                ->unsigned()
                ->after('nombre')
                ->comment('1=Dirección General, 2=Direcciones, 3=Subdirecciones, 4=Departamentos');

            $table->foreignId('departamento_padre_id')
                ->nullable()
                ->after('nivel')
                ->constrained('departamentos')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('departamentos', function (Blueprint $table) {
            $table->dropForeign(['departamento_padre_id']);
            $table->dropColumn(['nivel', 'departamento_padre_id']);
        });
    }
};
