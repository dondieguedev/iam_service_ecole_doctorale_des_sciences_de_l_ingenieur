<?php

namespace App\Http\Controllers;

use App\Models\IamRole;
use App\Models\User;
use App\Notifications\AccountActivationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        $statut = $request->query('statut', 'tous');
        $query  = User::withTrashed()->orderBy('name');

        $query->when($statut === 'actifs',    fn ($q) => $q->whereNull('deleted_at')->where('actif', true)->where('bloque', false));
        $query->when($statut === 'bloques',   fn ($q) => $q->whereNull('deleted_at')->where('bloque', true));
        $query->when($statut === 'inactifs',  fn ($q) => $q->whereNull('deleted_at')->where('actif', false));
        $query->when($statut === 'supprimes', fn ($q) => $q->onlyTrashed());
        $query->when($statut === 'tous',      fn ($q) => $q->whereNull('deleted_at'));

        $utilisateurs = $query->paginate(25)->withQueryString();
        $roles        = IamRole::orderBy('nom')->get();

        $compteurs = [
            'tous'      => User::whereNull('deleted_at')->count(),
            'actifs'    => User::whereNull('deleted_at')->where('actif', true)->where('bloque', false)->count(),
            'bloques'   => User::whereNull('deleted_at')->where('bloque', true)->count(),
            'inactifs'  => User::whereNull('deleted_at')->where('actif', false)->count(),
            'supprimes' => User::onlyTrashed()->count(),
        ];

        return view('utilisateurs.index', compact('utilisateurs', 'roles', 'statut', 'compteurs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')],
            'role'     => ['required', Rule::exists('iam_roles', 'slug')],
        ]);

        $data['password']  = Hash::make(Str::random(64));
        $data['actif']     = true;
        $data['bloque']    = false;

        $user = User::create($data);
        $code = $this->genererCodeActivation($user);

        return back()
            ->with('ok', "Compte de {$user->name} cree. Code d'activation envoye par e-mail.")
            ->with('activation_code', $code)
            ->with('activation_email', $user->email);
    }

    public function update(Request $request, User $utilisateur)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')->ignore($utilisateur)],
            'role'     => ['required', Rule::exists('iam_roles', 'slug')],
        ]);

        // Empecher de retirer le role admin a soi-meme
        if ($utilisateur->is(auth()->user()) && $data['role'] !== 'administrateur') {
            return back()->withErrors('Vous ne pouvez pas retirer votre propre role administrateur.');
        }

        $utilisateur->update($data);

        return back()->with('ok', "Compte de {$utilisateur->name} mis a jour.");
    }

    public function bloquer(Request $request, User $utilisateur)
    {
        if ($utilisateur->is(auth()->user())) {
            return back()->withErrors('Vous ne pouvez pas bloquer votre propre compte.');
        }

        $data = $request->validate([
            'motif_blocage' => ['required', 'string', 'max:255'],
        ]);

        $utilisateur->update([
            'bloque'        => true,
            'motif_blocage' => $data['motif_blocage'],
            'bloque_le'     => now(),
            // Invalider toutes les sessions actives
            'active_session_id' => null,
        ]);

        return back()->with('ok', "Compte de {$utilisateur->name} bloque.");
    }

    public function debloquer(User $utilisateur)
    {
        $utilisateur->update([
            'bloque'        => false,
            'motif_blocage' => null,
            'bloque_le'     => null,
        ]);

        return back()->with('ok', "Compte de {$utilisateur->name} debloque.");
    }

    public function destroy(User $utilisateur)
    {
        if ($utilisateur->is(auth()->user())) {
            return back()->withErrors('Vous ne pouvez pas supprimer votre propre compte.');
        }

        $utilisateur->delete(); // Soft delete
        return back()->with('ok', "Compte de {$utilisateur->name} supprime.");
    }

    public function forceDestroy(int $id)
    {
        $utilisateur = User::withTrashed()->findOrFail($id);

        if ($utilisateur->is(auth()->user())) {
            return back()->withErrors('Vous ne pouvez pas supprimer definitivement votre propre compte.');
        }

        $nom = $utilisateur->name;
        $utilisateur->forceDelete();

        return back()->with('ok', "Compte de {$nom} supprime definitivement.");
    }

    public function renvoyerActivation(User $utilisateur)
    {
        if ($utilisateur->activated_at) {
            return back()->withErrors('Ce compte est deja active.');
        }

        $code = $this->genererCodeActivation($utilisateur);

        return back()
            ->with('ok', "Code d'activation renvoye a {$utilisateur->email}.")
            ->with('activation_code', $code)
            ->with('activation_email', $utilisateur->email);
    }

    private function genererCodeActivation(User $user): string
    {
        $code = 'ED-SDI-' . strtoupper(Str::random(8));

        $user->forceFill([
            'activated_at'          => null,
            'activation_token_hash' => hash('sha256', $code),
            'activation_expires_at' => now()->addHours(48),
        ])->save();

        $roleLabel = IamRole::where('slug', $user->role)->value('nom') ?? ucfirst($user->role ?? '');
        $activationUrl = config('app.url') . '/activer-compte';

        $sujet   = 'Activation de votre compte - ED-SDI Attestation Service';
        $contenu = "Bonjour {$user->name},\n\nUn administrateur vous a attribue le role {$roleLabel}.\n\nVotre code d'activation : {$code}\n\nActivez votre compte ici : {$activationUrl}\n\nCe code expire dans 48 heures.";

        // Envoyer via contact_service (respecte la config canaux)
        try {
            app(\App\Services\ContactNotificationService::class)->envoyer(
                serviceSlug: 'iam_service',
                email: $user->email,
                whatsapp: $user->whatsapp,
                sujet: $sujet,
                contenu: $contenu,
                userId: $user->id
            );
        } catch (\Exception $e) {
            // Fallback direct
            $user->notify(new \App\Notifications\AccountActivationNotification($code, $roleLabel));
        }

        return $code;
    }
}
