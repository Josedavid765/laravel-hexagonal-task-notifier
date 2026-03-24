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
    Schema::create('tasks', function (Blueprint $table) {
        // 1. Cambiamos el ID a UUID para que coincida con tu Dominio
        $table->uuid('id')->primary(); 
        
        $table->string('title');
        $table->text('description');
        
        // 2. Añadimos la columna 'status' que el código está intentando insertar
        $table->string('status')->default('pending'); 
        
        // Mantén esto por si tu código lo usa, si no, puedes quitarlo
        $table->boolean('is_completed')->default(false); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
