<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas maestras (catálogos) del diagrama original:
 * tipo_de_documento, ciudad, tipo_articulo y forma_de_pago.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_documento', function (Blueprint $table) {
            $table->id();
            $table->string('abreviatura', 10)->unique();   // DNI, RUC, CE...
            $table->string('descripcion', 60);
            $table->unsignedTinyInteger('longitud')->nullable(); // dígitos esperados
            $table->timestamps();
        });

        Schema::create('ciudades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60)->unique();
            $table->timestamps();
        });

        Schema::create('tipos_articulo', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 60)->unique();
            $table->timestamps();
        });

        Schema::create('formas_pago', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 40)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formas_pago');
        Schema::dropIfExists('tipos_articulo');
        Schema::dropIfExists('ciudades');
        Schema::dropIfExists('tipos_documento');
    }
};
