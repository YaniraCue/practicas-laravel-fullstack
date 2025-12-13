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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');             // título del artículo
            $table->text('body');               // cuerpo o contenido
            $table->date('date');               // fecha del artículo
            $table->unsignedBigInteger('user_id'); // relación con usuario (autor)
            $table->foreign('user_id')          // clave foránea
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');        // si se borra un usuario, borra sus artículos
            $table->timestamps();               // created_at / updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
