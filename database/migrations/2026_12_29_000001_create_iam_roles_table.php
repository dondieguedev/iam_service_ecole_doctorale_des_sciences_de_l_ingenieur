<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iam_roles', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('nom')->unique();         // "Administrateur"
            $t->string('slug', 50)->unique();    // "administrateur"
            $t->text('description')->nullable();
            $t->boolean('systeme')->default(false); // roles systeme non supprimables
            $t->timestamps();
        });

        // Seeder des roles existants
        $roles = [
            ['nom' => 'Administrateur',   'slug' => 'administrateur',   'description' => 'Acces complet a tous les modules.', 'systeme' => true],
            ['nom' => 'Directeur',        'slug' => 'directeur',        'description' => 'Directeur de l\'ecole doctorale.', 'systeme' => true],
            ['nom' => 'Directeur Adjoint','slug' => 'directeur_adjoint','description' => 'Directeur adjoint de l\'ecole doctorale.', 'systeme' => true],
            ['nom' => 'Secretaire',       'slug' => 'secretaire',       'description' => 'Secretaire administratif.', 'systeme' => true],
            ['nom' => 'Signataire',       'slug' => 'signataire',       'description' => 'Signataire des attestations.', 'systeme' => true],
        ];

        foreach ($roles as $role) {
            DB::table('iam_roles')->insert(array_merge($role, [
                'uuid'       => Str::uuid()->toString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('iam_roles');
    }
};
