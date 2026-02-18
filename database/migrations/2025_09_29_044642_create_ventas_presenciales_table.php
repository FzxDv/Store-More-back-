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
        Schema::create('ventas_presenciales', function (Blueprint $table) {
            $table->id('id_venta');
            
            // Relación con pedido
            $table->unsignedBigInteger('id_pedido');
            $table->foreign('id_pedido')
                  ->references('id_pedido')
                  ->on('pedidos')
                  ->onDelete('cascade');

            // Relación con admin (opcional si tienes tabla admins/usuarios)
            $table->unsignedBigInteger('id_admin')->nullable();

            $table->timestamp('fecha')->useCurrent();
            $table->string('cliente', 100)->nullable();
            $table->string('metodo_pago', 50)->default('efectivo');
            $table->decimal('total', 10, 2);

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas_presenciales');
    }
};
