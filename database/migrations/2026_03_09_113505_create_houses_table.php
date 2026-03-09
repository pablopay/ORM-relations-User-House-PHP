<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */


    /* $table->foreignId('user_id');
    Crea una columna:
    user_id BIGINT UNSIGNED
    Esta columna servirá para guardar el id del usuario dueño de la casa.
    ************************************
    constrained('users')
    Esto crea una foreign key que conecta:
    houses.user_id → users.id
    ************************************
    ->onUpdate('cascade')
    Si el id del usuario cambia, Laravel actualizará automáticamente el user_id en houses.
    ************************************
    >onDelete('cascade')
    Si se elimina un usuario, todas sus casas se eliminan automáticamente.

    */
    public function up(): void
    {
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
