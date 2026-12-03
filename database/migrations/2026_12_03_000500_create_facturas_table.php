<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique();          // F001-00000001
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete(); // empleado que factura
            $table->foreignId('forma_pago_id')->constrained('formas_pago')->restrictOnDelete();
            $table->dateTime('fecha_facturacion');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('igv', 12, 2);
            $table->decimal('total', 12, 2);
            $table->string('estado', 10)->default('emitida'); // emitida | anulada
            $table->string('observacion', 255)->nullable();
            $table->timestamps();

            $table->index('fecha_facturacion');
        });

        Schema::create('detalle_facturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('factura_id')->constrained('facturas')->cascadeOnDelete();
            $table->foreignId('articulo_id')->constrained('articulos')->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 10, 2);    // precio histórico sin IGV
            $table->decimal('subtotal', 12, 2);
            $table->unsignedInteger('cantidad_devuelta')->default(0);
            $table->timestamps();

            $table->unique(['factura_id', 'articulo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_facturas');
        Schema::dropIfExists('facturas');
    }
};
