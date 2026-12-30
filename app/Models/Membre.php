<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    protected $table = 'membres';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'actif'           => 'boolean',
            'accepte_le'      => 'datetime',
            'token_expires_at'=> 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photoUrl(): ?string
    {
        return $this->photo
            ? config('app.url') . '/storage/' . $this->photo
            : null;
    }
}
