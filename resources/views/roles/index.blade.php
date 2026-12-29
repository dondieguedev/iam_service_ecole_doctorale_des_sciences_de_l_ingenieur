<x-app-layout titre="Roles">

    @if(session('activation_code'))
        <div class="alert-ok" style="border-color:#a7cfa0;">
            Code d'activation pour <strong>{{ session('activation_email') }}</strong> :
            <code style="font-size:1.1rem;font-weight:700;letter-spacing:.1em;margin-left:.5rem;">{{ session('activation_code') }}</code>
        </div>
    @endif

    {{-- Formulaire creation --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-header">
            <h2 style="font-size:1rem;font-weight:700;">Nouveau role</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('roles.store') }}">
                @csrf
                <div class="form-grid form-grid-3" style="align-items:end;">
                    <div class="form-group">
                        <label class="form-label">Nom <span class="req">*</span></label>
                        <input type="text" name="nom" value="{{ old('nom') }}" required
                               placeholder="Ex : Charge de cours"
                               class="form-input {{ $errors->has('nom') ? 'err' : '' }}">
                        @error('nom')<span class="form-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" value="{{ old('description') }}"
                               placeholder="Breve description du role"
                               class="form-input">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">+ Creer le role</button>
                    </div>
                </div>
                <p style="margin-top:.6rem;font-size:.8125rem;color:#9ca3af;">
                    Le slug est genere automatiquement depuis le nom (ex : "Charge de cours" -> <code>charge_de_cours</code>).
                </p>
            </form>
        </div>
    </div>

    {{-- Liste des roles --}}
    <div class="card">
        <div class="card-header">
            <h2 style="font-size:1rem;font-weight:700;">Roles ({{ $roles->count() }})</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>UUID</th>
                        <th>Description</th>
                        <th style="text-align:center;">Utilisateurs</th>
                        <th style="text-align:center;">Type</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td style="font-weight:700;">{{ $role->nom }}</td>
                            <td><code style="font-size:.8125rem;background:#f3f4f6;padding:.15rem .4rem;border-radius:.25rem;">{{ $role->slug }}</code></td>
                            <td style="font-size:.75rem;color:#9ca3af;font-family:monospace;">{{ $role->uuid }}</td>
                            <td style="color:#6b7280;font-size:.875rem;">{{ $role->description ?: '-' }}</td>
                            <td style="text-align:center;">
                                <span class="badge {{ $role->nb_utilisateurs > 0 ? 'badge-blue' : 'badge-gray' }}">
                                    {{ $role->nb_utilisateurs }}
                                </span>
                            </td>
                            <td style="text-align:center;">
                                @if($role->systeme)
                                    <span class="badge badge-amber">Systeme</span>
                                @else
                                    <span class="badge badge-gray">Personnalise</span>
                                @endif
                            </td>
                            <td class="td-actions">
                                <button class="btn-link btn-link-amber" onclick="openModal('edit-role-{{ $role->id }}')">Modifier</button>
                                @if(!$role->systeme)
                                    &nbsp;
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" class="inline"
                                          onsubmit="return confirm('Supprimer le role {{ $role->nom }} ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-link btn-link-red"
                                                {{ $role->nb_utilisateurs > 0 ? 'disabled title=Ce role est utilise' : '' }}>
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:2.5rem;">Aucun role.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modals edition --}}
    @foreach($roles as $role)
        <div class="modal-backdrop" id="edit-role-{{ $role->id }}">
            <div class="modal">
                <div class="modal-header">
                    <h2>Modifier le role</h2>
                    <button class="modal-close" onclick="closeModal('edit-role-{{ $role->id }}')">x</button>
                </div>
                <form method="POST" action="{{ route('roles.update', $role) }}">
                    @csrf @method('PUT')
                    <div class="modal-body" style="display:flex;flex-direction:column;gap:1rem;">
                        <div class="form-group">
                            <label class="form-label">Nom <span class="req">*</span></label>
                            <input type="text" name="nom" value="{{ $role->nom }}" required
                                   class="form-input" {{ $role->systeme ? 'readonly' : '' }}>
                            @if($role->systeme)
                                <span style="font-size:.8125rem;color:#9ca3af;">Nom non modifiable pour les roles systeme.</span>
                            @endif
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" value="{{ $role->description }}" class="form-input">
                        </div>
                        <div style="font-size:.8125rem;color:#9ca3af;">
                            Slug : <code>{{ $role->slug }}</code> &bull; UUID : <code>{{ $role->uuid }}</code>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal('edit-role-{{ $role->id }}')">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

</x-app-layout>
