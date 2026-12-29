{{-- Panneau de marque : à gauche sur ordinateur, bandeau compact en haut sur téléphone. --}}
<div class="col-md-5 d-none d-md-flex flex-column justify-content-between p-5 text-white auth-panneau">
    <a href="{{ route('accueil') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 fw-bold fs-3">
        <span class="avatar" style="background: var(--bq-or); color: #16233F;"><i class="ti ti-building-store"></i></span> Boutique Quartier
    </a>
    <div>
        <h2 class="text-white mb-3" style="font-weight: 800; line-height: 1.2;">{{ $titre }}</h2>
        <ul class="list-unstyled mb-0" style="color: rgba(255,255,255,.75);">
            <li class="mb-2"><i class="ti ti-check me-2" style="color: #F5D79A"></i>Caisse par section : boissons, restaurant, alimentation</li>
            <li class="mb-2"><i class="ti ti-check me-2" style="color: #F5D79A"></i>Stock, livraisons fournisseurs et alertes</li>
            <li class="mb-2"><i class="ti ti-check me-2" style="color: #F5D79A"></i>Dépenses, marge et bénéfice net</li>
            <li class="mb-2"><i class="ti ti-check me-2" style="color: #F5D79A"></i>Connexion avec votre numéro de téléphone</li>
        </ul>
    </div>
    <small style="color: rgba(255,255,255,.5);">Une création BrgCode</small>
</div>
<div class="col-12 d-md-none auth-bandeau text-white">
    <a href="{{ route('accueil') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 fw-bold fs-4">
        <span class="avatar avatar-sm" style="background: var(--bq-or); color: #16233F;"><i class="ti ti-building-store"></i></span> Boutique Quartier
    </a>
    <div class="mt-2" style="color: rgba(255,255,255,.75);">{{ $titre }}</div>
</div>
