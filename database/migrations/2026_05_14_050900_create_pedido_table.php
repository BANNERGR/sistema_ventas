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
        Schema::create('pedido', function (Blueprint $table) {
            $table->increments('id_pedido'); // Clave primaria autoincremental

            // Claves foráneas - deben coincidir con el tipo de la PK en las tablas referenciadas
            $table->integer('id_cliente')->unsigned();
            $table->integer('id_empleado')->unsigned();

            $table->string('metodo_de_pago');
            $table->dateTime('fecha_hora');
            $table->decimal('total', 10, 2);
            $table->timestamps(); // Columnas created_at y updated_at

            // Definición de las claves foráneas
            $table->foreign('id_cliente')->references('id_cliente')->on('cliente')->onDelete('cascade');
            $table->foreign('id_empleado')->references('id_empleado')->on('empleado')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido');
    }
};