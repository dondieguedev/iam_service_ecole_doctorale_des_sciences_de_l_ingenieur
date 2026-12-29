<?php

namespace App\Http\Controllers;

use App\Models\IamRole;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'total_utilisateurs' => User::whereNull('deleted_at')->count(),
            'actifs'             => User::whereNull('deleted_at')->where('actif', true)->where('bloque', false)->count(),
            'bloques'            => User::whereNull('deleted_at')->where('bloque', true)->count(),
            'non_actives'        => User::whereNull('deleted_at')->whereNull('activated_at')->count(),
            'total_roles'        => IamRole::count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
