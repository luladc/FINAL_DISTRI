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
        Schema::create('despachos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehiculo_placa')->constrained('vehiculos')->cascadeOnDelete();
            $table->string('cod')->unique();
            $table->string('estacion');
            $table->enum('tipo_combustible', ['especial','diesel']);
            $table->decimal('litros', 10,2);
            $table->decimal('monto', 10,2);
            $table->time('hora');            
            $table->date('fecha');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('despachos');
    }
};
