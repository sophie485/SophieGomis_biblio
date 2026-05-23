<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();

            // Livre emprunté
            $table->foreignId('livre_id')
                  ->constrained('livres')
                  ->onDelete('cascade');

            // Utilisateur qui emprunte
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->date('date_emprunt');
            $table->date('date_retour_prevue');

            $table->boolean('retourne')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};