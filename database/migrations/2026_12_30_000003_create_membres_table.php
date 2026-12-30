<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('membres')) {
            Schema::create('membres', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $t->string('poste');
                $t->string('photo')->nullable();
                $t->integer('ordre')->default(0);
                $t->boolean('actif')->default(false);
                $t->string('token_invitation', 64)->nullable()->unique();
                $t->timestamp('token_expires_at')->nullable();
                $t->timestamp('accepte_le')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
