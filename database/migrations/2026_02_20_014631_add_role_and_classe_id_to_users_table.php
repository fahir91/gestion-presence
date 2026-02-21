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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'enseignant', 'etudiant'])->default('etudiant');
            }
            if (!Schema::hasColumn('users', 'classe_id')) {
                $table->foreignId('classe_id')->nullable()->constrained()->nullOnDelete();
            }
        });
    }


    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'classe_id']);
        });
    }
};
