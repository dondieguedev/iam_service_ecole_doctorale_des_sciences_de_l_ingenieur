<?php

namespace App\Http\Controllers;

use App\Models\IamRole;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = IamRole::orderBy('nom')->get()->map(function ($r) {
            $r->nb_utilisateurs = $r->utilisateurs();
            return $r;
        });
        return view('roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'         => ['required', 'string', 'max:80', Rule::unique('iam_roles', 'nom')],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $data['slug'] = Str::slug($data['nom'], '_');

        if (IamRole::where('slug', $data['slug'])->exists()) {
            return back()->withInput()->withErrors(['nom' => 'Un role avec ce nom existe deja (slug identique).']);
        }

        IamRole::create($data);

        return back()->with('ok', "Role \"{$data['nom']}\" cree.");
    }

    public function update(Request $request, IamRole $role)
    {
        $data = $request->validate([
            'nom'         => ['required', 'string', 'max:80', Rule::unique('iam_roles', 'nom')->ignore($role)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        // Le slug se recalcule uniquement si le nom change et que ce n'est pas un role systeme
        if (! $role->systeme) {
            $nouveauSlug = Str::slug($data['nom'], '_');
            if ($nouveauSlug !== $role->slug && IamRole::where('slug', $nouveauSlug)->where('id', '!=', $role->id)->exists()) {
                return back()->withInput()->withErrors(['nom' => 'Un role avec ce slug existe deja.']);
            }
            $data['slug'] = $nouveauSlug;
        }

        $role->update($data);

        return back()->with('ok', "Role \"{$role->nom}\" mis a jour.");
    }

    public function destroy(IamRole $role)
    {
        if ($role->systeme) {
            return back()->withErrors('Les roles systeme ne peuvent pas etre supprimes.');
        }

        if ($role->utilisateurs() > 0) {
            return back()->withErrors("Impossible de supprimer \"{$role->nom}\" : {$role->utilisateurs()} utilisateur(s) ont ce role.");
        }

        $nom = $role->nom;
        $role->delete();

        return back()->with('ok', "Role \"{$nom}\" supprime.");
    }
}
