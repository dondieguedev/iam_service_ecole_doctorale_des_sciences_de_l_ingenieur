<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class IamRole extends Model
{
    protected $table = 'iam_roles';

    protected $guarded = ['id'];

    protected static function booting(): void
    {
        static::creating(function (self $role) {
            $role->uuid = $role->uuid ?? (string) Str::uuid();
        });
    }

    public function utilisateurs(): int
    {
        return \Illuminate\Support\Facades\DB::table('users')
            ->whereNull('deleted_at')
            ->where('role', $this->slug)
            ->count();
    }
}
