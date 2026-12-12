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
        Schema::create('emergencias', function (Blueprint $table) {

            $table->id();

            $table->string('nombre_paciente');

            $table->string('direccion');

            $table->string('tipo_emergencia')->nullable();

            $table->decimal('latitud', 10, 7)->nullable();

            $table->decimal('longitud', 10, 7)->nullable();

            $table->time('hora_solicitud')->nullable();

            $table->time('hora_despacho')->nullable();

            $table->time('hora_llegada_paciente')->nullable();

            $table->time('hora_salida_hospital')->nullable();

            $table->time('hora_llegada_hospital')->nullable();

            $table->string('estado')->default('Pendiente');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergencias');
    }
};