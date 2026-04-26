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
        Schema::create('bitacoras', function (Blueprint $table) {
            $table->id();
            // Relación con tu tabla de usuarios (quién hizo el cambio)
            $table->unsignedBigInteger('user_id')->nullable();

            // Tipo de acción: INSERTAR, MODIFICAR, ELIMINAR
            $table->string('accion');

            // Nombre de la tabla afectada: 'plots', 'users_plot', etc.
            $table->string('tabla');

            // Detalles técnicos del cambio (puedes guardar el JSON de los datos)
            $table->text('detalles');

            // IP desde donde se hizo el movimiento
            $table->ipAddress('ip')->nullable();

            // Fecha y hora del movimiento (created_at)
            $table->timestamps();

            // LLAVE FORÁNEA: Ajustada a tu tabla 'users_plot' y su columna 'Id'
            $table->foreign('user_id')
                ->references('Id')
                ->on('users_plot')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitacoras');
    }
};
