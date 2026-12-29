<x-app-layout titre="Tableau de bord">

    <section style="background:#2E8B22; border-radius:.875rem; padding:2rem; color:#fff; margin-bottom:1.75rem; position:relative; overflow:hidden;">
        <div style="position:absolute;right:-3rem;top:-3rem;width:9rem;height:9rem;border-radius:50%;border:2.5rem solid rgba(255,255,255,.08);"></div>
        <p style="font-size:.875rem;font-weight:600;opacity:.75;margin-bottom:.4rem;">Bonjour, {{ auth()->user()->name }}</p>
        <h2 style="font-size:1.75rem;font-weight:700;line-height:1.2;">IAM Service</h2>
        <p style="margin-top:.6rem;font-size:.9375rem;opacity:.85;">Gestion des identites et des acces - ED-SDI</p>
    </section>

    <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(13rem,1fr));margin-bottom:2rem;">
        @foreach([
            ['Utilisateurs', $stats['total_utilisateurs'], 'badge-blue',   route('utilisateurs.index')],
            ['Actifs',        $stats['actifs'],             'badge-green',  route('utilisateurs.index', ['statut'=>'actifs'])],
            ['Bloques',       $stats['bloques'],            'badge-red',    route('utilisateurs.index', ['statut'=>'bloques'])],
            ['Non actives',   $stats['non_actives'],        'badge-amber',  route('utilisateurs.index', ['statut'=>'inactifs'])],
            ['Roles',         $stats['total_roles'],        'badge-gray',   route('roles.index')],
        ] as [$label, $val, $cls, $lien])
            <a href="{{ $lien }}" style="background:#fff;border:1px solid #dfe8dc;border-radius:.75rem;padding:1.25rem;display:block;transition:box-shadow .15s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,.08)'" onmouseout="this.style.boxShadow=''">
                <p style="font-size:.875rem;font-weight:600;color:#6b7280;margin-bottom:.4rem;">{{ $label }}</p>
                <p style="font-size:2rem;font-weight:700;color:#111827;">{{ $val }}</p>
            </a>
        @endforeach
    </div>

    <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(16rem,1fr));">
        <a href="{{ route('utilisateurs.index') }}" class="card" style="display:block;padding:1.25rem;transition:box-shadow .15s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,.08)'" onmouseout="this.style.boxShadow=''">
            <p style="font-size:.8125rem;font-weight:700;color:#388E24;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;">Utilisateurs</p>
            <p style="font-size:1.0625rem;font-weight:700;color:#111827;">Gerer les comptes</p>
            <p style="font-size:.875rem;color:#6b7280;margin-top:.35rem;">Creer, modifier, bloquer, supprimer.</p>
        </a>
        <a href="{{ route('roles.index') }}" class="card" style="display:block;padding:1.25rem;transition:box-shadow .15s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,.08)'" onmouseout="this.style.boxShadow=''">
            <p style="font-size:.8125rem;font-weight:700;color:#388E24;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;">Roles</p>
            <p style="font-size:1.0625rem;font-weight:700;color:#111827;">Gerer les roles</p>
            <p style="font-size:.875rem;color:#6b7280;margin-top:.35rem;">Creer, modifier, supprimer les roles.</p>
        </a>
    </div>

</x-app-layout>
