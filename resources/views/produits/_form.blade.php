@php $p = $produit; $suivi = old('suivi_stock', $p ? (int) $p->suivi_stock : 1); @endphp
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label" for="f-nom">Nom</label>
        <input id="f-nom" type="text" name="nom" value="{{ old('nom', $p->nom ?? '') }}" class="form-control" required autofocus>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="f-cat">Catégorie</label>
        <select id="f-cat" name="categorie_id" class="form-select">
            <option value="">— Aucune —</option>
            @foreach ($categories->groupBy('section') as $section => $liste)
                <optgroup label="{{ \App\Support\Activite::labelSection($section) }}">
                    @foreach ($liste as $cat)
                        <option value="{{ $cat->id }}" @selected(old('categorie_id', $p->categorie_id ?? null) == $cat->id)>{{ $cat->nom }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="f-desc">Description <span class="text-secondary">(facultatif)</span></label>
    <input id="f-desc" type="text" name="description" value="{{ old('description', $p->description ?? '') }}" class="form-control">
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="f-achat">Prix d'achat / coût de revient (FCFA)</label>
        <input id="f-achat" type="number" step="1" min="0" name="prix_achat" value="{{ old('prix_achat', isset($p) ? (int) $p->prix_achat : 0) }}" class="form-control" required>
        <small class="form-hint">Pour un plat : coût des ingrédients d'une portion. Sert à calculer la marge.</small>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="f-vente">Prix de vente (FCFA)</label>
        <input id="f-vente" type="number" step="1" min="0" name="prix_vente" value="{{ old('prix_vente', isset($p) ? (int) $p->prix_vente : '') }}" class="form-control" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-check form-switch">
        <input type="hidden" name="suivi_stock" value="0">
        <input class="form-check-input" type="checkbox" name="suivi_stock" value="1" id="f-suivi" @checked($suivi)>
        <span class="form-check-label">Suivre le stock de ce produit</span>
        <span class="form-check-description">Désactivez pour les plats cuisinés ou services vendus « à la demande ».</span>
    </label>
</div>
<div class="row" id="bloc-stock">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="f-stock">Quantité en stock</label>
        <input id="f-stock" type="number" min="0" name="quantite_stock" value="{{ old('quantite_stock', $p->quantite_stock ?? 0) }}" class="form-control">
        @if ($p)<small class="form-hint">Pour une livraison fournisseur, utilisez plutôt « Entrées de marchandises ».</small>@endif
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="f-seuil">Seuil d'alerte stock bas</label>
        <input id="f-seuil" type="number" min="0" name="seuil_alerte" value="{{ old('seuil_alerte', $p->seuil_alerte ?? 5) }}" class="form-control">
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="f-image">Photo (lien d'image, facultatif)</label>
    <input id="f-image" type="url" name="image_url" value="{{ old('image_url', $p->image_url ?? '') }}" class="form-control" placeholder="https://…">
</div>

@push('scripts')
<script>
    (function () {
        const c = document.getElementById('f-suivi'), b = document.getElementById('bloc-stock');
        const maj = () => { b.style.display = c.checked ? '' : 'none'; };
        c.addEventListener('change', maj); maj();
    })();
</script>
@endpush
