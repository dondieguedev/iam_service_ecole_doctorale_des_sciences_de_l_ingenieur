<x-app-layout titre="Membres du site vitrine">

    {{-- Formulaire invitation --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <details>
            <summary>+ Inviter un membre</summary>
            <div class="details-body">
                <form method="POST" action="{{ route('membres.inviter') }}">
                    @csrf
                    <div class="form-grid form-grid-2" style="margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Utilisateur <span class="req">*</span></label>
                            <select name="user_id" required class="form-input">
                                <option value="">- Choisir un utilisateur -</option>
                                @foreach($disponibles as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Poste <span class="req">*</span></label>
                            <input type="text" name="poste" required placeholder="Ex : Directeur de l'ED-SDI" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ordre d'affichage</label>
                            <input type="number" name="ordre" value="0" min="0" class="form-input">
                        </div>
                        <div class="form-group" style="justify-content:flex-end;padding-top:1.5rem;">
                            <label style="display:flex;align-items:center;gap:.5rem;font-size:.9375rem;cursor:pointer;">
                                <input type="checkbox" name="actif_direct" value="1"
                                       style="width:1rem;height:1rem;accent-color:#388E24;">
                                Activer directement (sans invitation)
                            </label>
                        </div>
                    </div>
                    <p style="font-size:.8125rem;color:#9ca3af;margin-bottom:1rem;">
                        Sans "Activer directement" : une invitation est envoyee par mail/WA selon la config contact_service.
                        Le membre pourra modifier son poste et ajouter sa photo.
                    </p>
                    <div style="display:flex;justify-content:flex-end;">
                        <button type="submit" class="btn btn-primary">Envoyer l'invitation</button>
                    </div>
                </form>
            </div>
        </details>
    </div>

    {{-- Liste des membres --}}
    <div class="card">
        <div class="card-header">
            <h2 style="font-size:1rem;font-weight:700;">Membres ({{ $membres->count() }})</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Poste</th>
                        <th>Role IAM</th>
                        <th style="text-align:center;">Ordre</th>
                        <th style="text-align:center;">Statut</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($membres as $m)
                        <tr>
                            <td>
                                @if($m->photo)
                                    <img src="{{ asset('storage/' . $m->photo) }}"
                                         style="width:2.5rem;height:2.5rem;border-radius:50%;object-fit:cover;border:2px solid #dfe8dc;">
                                @else
                                    <div style="width:2.5rem;height:2.5rem;border-radius:50%;background:#e8f5e3;display:flex;align-items:center;justify-content:center;font-weight:700;color:#388E24;font-size:.875rem;">
                                        {{ mb_substr($m->user->name, 0, 1) }}
                                    </div>
                                @endif
                            </td>
                            <td style="font-weight:600;">{{ $m->user->name }}</td>
                            <td style="color:#6b7280;">{{ $m->poste }}</td>
                            <td><span class="badge badge-blue">{{ $m->user->roleLabel() }}</span></td>
                            <td style="text-align:center;">{{ $m->ordre }}</td>
                            <td style="text-align:center;">
                                @if($m->actif)
                                    <span class="badge badge-green">Actif</span>
                                @elseif($m->token_invitation)
                                    <span class="badge badge-amber">Invitation envoyee</span>
                                @else
                                    <span class="badge badge-gray">Inactif</span>
                                @endif
                            </td>
                            <td class="td-actions">
                                <button class="btn-link btn-link-amber" onclick="openModal('edit-membre-{{ $m->id }}')">
                                    Modifier
                                </button>
                                <form method="POST" action="{{ route('membres.destroy', $m) }}" class="inline"
                                      onsubmit="return confirm('Retirer {{ $m->user->name }} des membres ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-link btn-link-red" style="margin-left:.75rem;">Retirer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:2.5rem;">Aucun membre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modals edition --}}
    @foreach($membres as $m)
        <div class="modal-backdrop" id="edit-membre-{{ $m->id }}">
            <div class="modal">
                <div class="modal-header">
                    <h2>Modifier {{ $m->user->name }}</h2>
                    <button class="modal-close" onclick="closeModal('edit-membre-{{ $m->id }}')">x</button>
                </div>
                <form method="POST" action="{{ route('membres.update', $m) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="modal-body" style="display:flex;flex-direction:column;gap:.875rem;">
                        <div class="form-group">
                            <label class="form-label">Poste <span class="req">*</span></label>
                            <input type="text" name="poste" value="{{ $m->poste }}" required class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ordre</label>
                            <input type="number" name="ordre" value="{{ $m->ordre }}" min="0" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Photo</label>
                            @if($m->photo)
                                <img src="{{ asset('storage/' . $m->photo) }}"
                                     style="width:4rem;height:4rem;border-radius:50%;object-fit:cover;margin-bottom:.5rem;">
                            @endif
                            <input type="file" name="photo" accept="image/jpg,image/jpeg,image/png"
                                   class="form-input" style="padding:.4rem;">
                        </div>
                        <label style="display:flex;align-items:center;gap:.5rem;font-size:.9375rem;cursor:pointer;">
                            <input type="checkbox" name="actif" value="1" @checked($m->actif)
                                   style="width:1rem;height:1rem;accent-color:#388E24;">
                            Membre actif (visible sur le site)
                        </label>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal('edit-membre-{{ $m->id }}')">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

</x-app-layout>
