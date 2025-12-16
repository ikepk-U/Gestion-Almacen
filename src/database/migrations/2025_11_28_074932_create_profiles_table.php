<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            // Clave foránea relacionada 1:1 con users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Campos del perfil
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->integer('age')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
