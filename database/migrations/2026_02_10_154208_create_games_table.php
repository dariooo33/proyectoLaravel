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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('titulo');
            $table -> decimal('avg_rating',3,2)->default(0);
            $table->string('desarrollador');
            $table->date('lanzamiento');
            $table->string('plataforma');
            $table->string('genero');
            $table->text('descripcion')->nullable();
            $table->string('portada')->nullable();
            $table->string('autor')->nullable();
            
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');
            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
