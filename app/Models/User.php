<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'whatsapp', 'email', 'password', 'role',
        'actif', 'bloque', 'motif_blocage', 'bloque_le',
        'signature_image', 'activated_at',
        'activation_token_hash', 'activation_expires_at',
        'active_session_id',
    ];

    protected $hidden = ['password', 'remember_token', 'signature_image'];

    protected function casts(): array
    {
        return [
            'email_verified_at'   => 'datetime',
            'password'            => 'hashed',
            'actif'               => 'boolean',
            'bloque'              => 'boolean',
            'activated_at'        => 'datetime',
            'activation_expires_at' => 'datetime',
            'bloque_le'           => 'datetime',
        ];
    }

    public function estActif(): bool
    {
        return $this->actif && ! $this->bloque;
    }

    public function roleLabel(): string
    {
        $role = IamRole::where('slug', $this->role)->first();
        return $role?->nom ?? ucfirst(str_replace('_', ' ', $this->role ?? ''));
    }
}
