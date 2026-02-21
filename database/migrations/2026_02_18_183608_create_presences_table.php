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
        Schema::create('presences', function (Blueprint $table) {
            $table->id();
            // Clés étrangères
            $table->foreignId('etudiant_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('classe_id')
                ->constrained('classes')
                ->onDelete('cascade');

            $table->foreignId('matiere_id')
                ->constrained('matieres')
                ->onDelete('cascade');

            // Informations de présence
            $table->date('date');
            $table->enum('statut', ['present', 'absent', 'justifie']);
            $table->unique(['etudiant_id', 'matiere_id', 'date']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presences');
    }
};
