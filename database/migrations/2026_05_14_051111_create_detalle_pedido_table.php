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
        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->increments('id_detalle'); // Clave primaria autoincremental

            // Claves foráneas
            $table->integer('id_pedido')->unsigned();
            $table->integer('id_producto')->unsigned();

            $table->integer('cantidad');
            $table->decimal('precio', 10, 2);
            $table->timestamps(); // Columnas created_at y updated_at

            // Definición de las claves foráneas
            $table->foreign('id_pedido')->references('id_pedido')->on('pedido')->onDelete('cascade');
            $table->foreign('id_producto')->references('id_producto')->on('producto')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_pedido');
    }
};