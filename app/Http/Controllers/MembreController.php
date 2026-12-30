<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MembreController extends Controller
{
    public function index()
    {
        $membres     = Membre::with('user')->orderBy('ordre')->orderBy('id')->get();
        $disponibles = User::whereNull('deleted_at')
            ->where('actif', true)
            ->whereNotIn('id', Membre::pluck('user_id'))
            ->orderBy('name')
            ->get();

        return view('membres.index', compact('membres', 'disponibles'));
    }

    /**
     * L'admin invite un utilisateur existant en choisissant son poste
     * Il peut aussi directement l'activer (sans invitation)
     */
    public function inviter(Request $request)
    {
        $data = $request->validate([
            'user_id'        => 'required|exists:users,id',
            'poste'          => 'required|string|max:150',
            'ordre'          => 'nullable|integer|min:0',
            'actif_direct'   => 'boolean', // activer directement sans invitation
        ]);

        $user = User::findOrFail($data['user_id']);

        if (Membre::where('user_id', $user->id)->exists()) {
            return back()->withErrors("{$user->name} est deja membre.");
        }

        $activerDirect = $request->boolean('actif_direct');

        if ($activerDirect) {
            Membre::create([
                'user_id' => $user->id,
                'poste'   => $data['poste'],
                'ordre'   => $data['ordre'] ?? 0,
                'actif'   => true,
                'accepte_le' => now(),
            ]);
            return back()->with('ok', "{$user->name} ajoute directement comme membre actif.");
        }

        // Envoi invitation via contact_service
        $token = Str::random(64);
        Membre::create([
            'user_id'          => $user->id,
            'poste'            => $data['poste'],
            'ordre'            => $data['ordre'] ?? 0,
            'actif'            => false,
            'token_invitation' => hash('sha256', $token),
            'token_expires_at' => now()->addDays(7),
        ]);

        $lien    = url("/membres/accepter/{$token}");
        $sujet   = 'Invitation - Membre ED-SDI';
        $contenu = "Bonjour {$user->name},\n\nVous etes invite a rejoindre la page Membres du site de l'ED-SDI en tant que : {$data['poste']}.\n\nAcceptez et completez votre profil :\n{$lien}\n\nCe lien expire dans 7 jours.";

        try {
            app(\App\Services\ContactNotificationService::class)->envoyer(
                serviceSlug: 'iam_service',
                email: $user->email,
                whatsapp: $user->whatsapp,
                sujet: $sujet,
                contenu: $contenu,
                userId: auth()->id()
            );
        } catch (\Exception $e) {
            // Invitation creee meme si l'envoi echoue
        }

        return back()->with('ok', "Invitation envoyee a {$user->name}.");
    }

    /**
     * Page publique d'acceptation — le membre peut modifier son poste et ajouter sa photo
     */
    public function accepterForm(string $token)
    {
        $membre = Membre::with('user')
            ->where('token_invitation', hash('sha256', $token))
            ->where('actif', false)
            ->where('token_expires_at', '>', now())
            ->firstOrFail();

        return view('membres.accepter', compact('membre', 'token'));
    }

    public function accepter(Request $request, string $token)
    {
        $membre = Membre::with('user')
            ->where('token_invitation', hash('sha256', $token))
            ->where('actif', false)
            ->where('token_expires_at', '>', now())
            ->firstOrFail();

        $data = $request->validate([
            'poste' => 'required|string|max:150',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $photo = $membre->photo;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('membres', 'public');
        }

        $membre->update([
            'poste'            => $data['poste'],
            'photo'            => $photo,
            'actif'            => true,
            'accepte_le'       => now(),
            'token_invitation' => null,
            'token_expires_at' => null,
        ]);

        return view('membres.confirmation', compact('membre'));
    }

    public function update(Request $request, Membre $membre)
    {
        $data = $request->validate([
            'poste'  => 'required|string|max:150',
            'ordre'  => 'nullable|integer|min:0',
            'actif'  => 'boolean',
            'photo'  => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        if ($request->hasFile('photo')) {
            if ($membre->photo) {
                Storage::disk('public')->delete($membre->photo);
            }
            $data['photo'] = $request->file('photo')->store('membres', 'public');
        }

        $membre->update($data);
        return back()->with('ok', "Membre {$membre->user->name} mis a jour.");
    }

    public function destroy(Membre $membre)
    {
        if ($membre->photo) {
            Storage::disk('public')->delete($membre->photo);
        }
        $nom = $membre->user->name;
        $membre->delete();
        return back()->with('ok', "{$nom} retire des membres.");
    }
}
