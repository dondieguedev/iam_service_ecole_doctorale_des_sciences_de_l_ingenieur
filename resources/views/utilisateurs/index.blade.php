<x-app-layout titre="Utilisateurs">

    @if(session('activation_code'))
        <div class="alert-ok" style="border-color:#a7cfa0;margin-bottom:1.25rem;">
            Code d'activation pour <strong>{{ session('activation_email') }}</strong> :
            <code style="font-size:1.1rem;font-weight:700;letter-spacing:.1em;margin-left:.5rem;">{{ session('activation_code') }}</code>
        </div>
    @endif

    {{-- Formulaire creation --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <details>
            <summary>+ Nouveau compte utilisateur</summary>
            <div class="details-body">
                <form method="POST" action="{{ route('utilisateurs.store') }}">
                    @csrf
                    <div class="form-grid form-grid-2" style="margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Nom complet <span class="req">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="form-input {{ $errors->has('name') ? 'err' : '' }}">
                            @error('name')<span class="form-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">N° WhatsApp <span class="req">*</span></label>
                            <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="+22997000000" class="form-input {{ $errors->has('whatsapp') ? 'err' : '' }}">
                            @error('whatsapp')<span class="form-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Adresse e-mail <span class="req">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="form-input {{ $errors->has('email') ? 'err' : '' }}">
                            @error('email')<span class="form-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Role <span class="req">*</span></label>
                            <select name="role" required class="form-input {{ $errors->has('role') ? 'err' : '' }}">
                                <option value="">- Choisir un role -</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->slug }}" @selected(old('role') === $role->slug)>
                                        {{ $role->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')<span class="form-err">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <p style="font-size:.875rem;color:#6b7280;margin-bottom:1rem;">
                        Le compte sera cree sans mot de passe. Un code d'activation sera envoye par e-mail au titulaire.
                    </p>
                    <div style="display:flex;justify-content:flex-end;">
                        <button type="submit" class="btn btn-primary">Creer le compte</button>
                    </div>
                </form>
            </div>
        </details>
    </div>

    {{-- Onglets --}}
    <div class="tabs">
        @foreach([
            'tous'      => 'Tous',
            'actifs'    => 'Actifs',
            'bloques'   => 'Bloques',
            'inactifs'  => 'Non actives',
            'supprimes' => 'Supprimes',
        ] as $val => $lab)
            <a href="{{ route('utilisateurs.index', ['statut' => $val]) }}"
               class="tab {{ $statut === $val ? 'active' : '' }}">
                {{ $lab }}
                <span class="tab-count">{{ $compteurs[$val] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Tableau --}}
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>E-mail</th>
                        <th>WhatsApp</th>
                        <th>Role</th>
                        <th style="text-align:center;">Statut</th>
                        <th style="text-align:center;">Activation</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($utilisateurs as $u)
                        <tr>
                            <td style="font-weight:700;">
                                {{ $u->name }}
                                @if($u->trashed())
                                    <span class="badge badge-red" style="margin-left:.4rem;font-size:.6875rem;">Supprime</span>
                                @endif
                            </td>
                            <td style="font-size:.875rem;color:#374151;">{{ $u->email }}</td>
                            <td style="font-size:.875rem;color:#6b7280;">{{ $u->whatsapp ?? '-' }}</td>
                            <td>
                                @php $rl = \App\Models\IamRole::where('slug', $u->role)->first(); @endphp
                                <span class="badge badge-blue">{{ $rl?->nom ?? $u->role }}</span>
                            </td>
                            <td style="text-align:center;">
                                @if($u->trashed())
                                    <span class="badge badge-red">Supprime</span>
                                @elseif($u->bloque)
                                    <span class="badge badge-red" title="{{ $u->motif_blocage }}">Bloque</span>
                                @elseif(!$u->actif)
                                    <span class="badge badge-gray">Inactif</span>
                                @else
                                    <span class="badge badge-green">Actif</span>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                @if($u->activated_at)
                                    <span class="badge badge-green">Active</span>
                                @else
                                    <span class="badge badge-amber">En attente</span>
                                @endif
                            </td>
                            <td class="td-actions">
                                @if(!$u->trashed())
                                    {{-- Modifier --}}
                                    <button class="btn-link btn-link-amber" onclick="openModal('edit-user-{{ $u->id }}')">Modifier</button>

                                    {{-- Blocage / Deblocage --}}
                                    @if($u->bloque)
                                        <form method="POST" action="{{ route('utilisateurs.debloquer', $u) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="btn-link" style="margin-left:.75rem;"
                                                    onclick="return confirm('Debloquer {{ $u->name }} ?')">Debloquer</button>
                                        </form>
                                    @elseif(!$u->is(auth()->user()))
                                        <button class="btn-link btn-link-amber" style="margin-left:.75rem;"
                                                onclick="openModal('bloc-user-{{ $u->id }}')">Bloquer</button>
                                    @endif

                                    {{-- Renvoyer activation --}}
                                    @if(!$u->activated_at)
                                        <form method="POST" action="{{ route('utilisateurs.activation.resend', $u) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="btn-link" style="margin-left:.75rem;">Renvoyer code</button>
                                        </form>
                                    @endif

                                    {{-- Supprimer (soft) --}}
                                    @if(!$u->is(auth()->user()))
                                        <form method="POST" action="{{ route('utilisateurs.destroy', $u) }}" class="inline"
                                              onsubmit="return confirm('Supprimer {{ $u->name }} ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-link btn-link-red" style="margin-left:.75rem;">Supprimer</button>
                                        </form>
                                    @endif
                                @else
                                    {{-- Suppression definitive --}}
                                    <form method="POST" action="{{ route('utilisateurs.force-destroy', $u->id) }}" class="inline"
                                          onsubmit="return confirm('Supprimer DEFINITIVEMENT {{ $u->name }} ? Cette action est irreversible.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-link btn-link-red">Suppr. definitif</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:2.5rem;">Aucun utilisateur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($utilisateurs->hasPages())
            <div style="padding:1rem 1.25rem;border-top:1px solid #edf1eb;">
                {{ $utilisateurs->links() }}
            </div>
        @endif
    </div>

    {{-- Modals edition --}}
    @foreach($utilisateurs as $u)
        @if(!$u->trashed())
            <div class="modal-backdrop" id="edit-user-{{ $u->id }}">
                <div class="modal">
                    <div class="modal-header">
                        <h2>Modifier le compte</h2>
                        <button class="modal-close" onclick="closeModal('edit-user-{{ $u->id }}')">x</button>
                    </div>
                    <form method="POST" action="{{ route('utilisateurs.update', $u) }}">
                        @csrf @method('PUT')
                        <div class="modal-body" style="display:flex;flex-direction:column;gap:.875rem;">
                            <div class="form-group">
                                <label class="form-label">Nom complet <span class="req">*</span></label>
                                <input type="text" name="name" value="{{ $u->name }}" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">N° WhatsApp <span class="req">*</span></label>
                                <input type="tel" name="whatsapp" value="{{ $u->whatsapp }}" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">E-mail <span class="req">*</span></label>
                                <input type="email" name="email" value="{{ $u->email }}" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Role <span class="req">*</span></label>
                                <select name="role" required class="form-input">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->slug }}" @selected($u->role === $role->slug)>
                                            {{ $role->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="closeModal('edit-user-{{ $u->id }}')">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modal blocage --}}
            @if(!$u->bloque && !$u->is(auth()->user()))
                <div class="modal-backdrop" id="bloc-user-{{ $u->id }}">
                    <div class="modal">
                        <div class="modal-header">
                            <h2>Bloquer le compte</h2>
                            <button class="modal-close" onclick="closeModal('bloc-user-{{ $u->id }}')">x</button>
                        </div>
                        <form method="POST" action="{{ route('utilisateurs.bloquer', $u) }}">
                            @csrf
                            <div class="modal-body">
                                <p style="font-size:.9375rem;color:#374151;margin-bottom:1rem;">
                                    Bloquer <strong>{{ $u->name }}</strong> l'empechera de se connecter a tous les services.
                                </p>
                                <div class="form-group">
                                    <label class="form-label">Motif du blocage <span class="req">*</span></label>
                                    <input type="text" name="motif_blocage" required placeholder="Ex : Violation des regles d'utilisation"
                                           class="form-input">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" onclick="closeModal('bloc-user-{{ $u->id }}')">Annuler</button>
                                <button type="submit" class="btn btn-danger">Confirmer le blocage</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endif
    @endforeach

</x-app-layout>
