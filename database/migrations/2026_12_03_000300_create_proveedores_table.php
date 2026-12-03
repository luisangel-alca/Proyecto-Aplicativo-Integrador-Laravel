<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_documento_id')->constrained('tipos_documento')->restrictOnDelete();
            $table->string('numero_documento', 15);
            $table->string('nombres', 100);               // contacto o razón social
            $table->string('apellidos', 100)->nullable();
            $table->string('nombre_comercial', 120);
            $table->string('direccion', 150)->nullable();
            $table->foreignId('ciudad_id')->constrained('ciudades')->restrictOnDelete();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tipo_documento_id', 'numero_documento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
