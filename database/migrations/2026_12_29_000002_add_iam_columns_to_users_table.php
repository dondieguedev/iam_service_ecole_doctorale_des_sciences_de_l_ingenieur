<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ajoute la colonne bloque si elle n'existe pas encore
        if (! Schema::hasColumn('users', 'bloque')) {
            Schema::table('users', function (Blueprint $t) {
                $t->boolean('bloque')->default(false)->after('actif');
                $t->string('motif_blocage')->nullable()->after('bloque');
                $t->timestamp('bloque_le')->nullable()->after('motif_blocage');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['bloque', 'motif_blocage', 'bloque_le']);
        });
    }
};
