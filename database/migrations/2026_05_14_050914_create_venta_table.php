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
        Schema::create('venta', function (Blueprint $table) {
            $table->increments('id_venta'); // Clave primaria autoincremental

            // Claves foráneas
            $table->integer('id_empleado')->unsigned();
            $table->integer('id_pedido')->unsigned();

            $table->dateTime('fecha_hora');
            $table->decimal('total', 10, 2);
            $table->timestamps(); // Columnas created_at y updated_at

            // Definición de las claves foráneas
            $table->foreign('id_empleado')->references('id_empleado')->on('empleado')->onDelete('cascade');
            $table->foreign('id_pedido')->references('id_pedido')->on('pedido')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venta');
    }
};