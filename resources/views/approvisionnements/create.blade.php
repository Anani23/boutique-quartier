@extends('layouts.app')

@section('title', 'Nouvelle entrée de marchandises')

@section('content')
<h2 class="page-titre mb-4">Nouvelle entrée de marchandises</h2>

@if ($produits->isEmpty())
    <div class="alert alert-info">Ajoutez d'abord des produits avec « suivi du stock » activé. <a href="{{ route('produits.create') }}">Ajouter un produit</a></div>
@endif

<form method="POST" action="{{ route('approvisionnements.store') }}" id="form-appro">
    @csrf
    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="form-label" for="a-fourn">Fournisseur</label>
                <input id="a-fourn" type="text" name="fournisseur" value="{{ old('fournisseur') }}" class="form-control" list="liste-fournisseurs" maxlength="120" placeholder="Ex. : Brasserie, grossiste…">
                <datalist id="liste-fournisseurs">@foreach ($fournisseurs as $f)<option value="{{ $f }}">@endforeach</datalist>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="a-ref">N° bon de livraison / facture</label>
                <input id="a-ref" type="text" name="reference" value="{{ old('reference') }}" class="form-control" maxlength="60">
            </div>
            <div class="col-md-2">
                <label class="form-label" for="a-date">Date de réception</label>
                <input id="a-date" type="date" name="date_reception" value="{{ old('date_reception', now()->toDateString()) }}" max="{{ now()->toDateString() }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="a-note">Note</label>
                <input id="a-note" type="text" name="note" value="{{ old('note') }}" class="form-control" maxlength="255">
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Articles reçus</h3>
            <div class="card-actions" style="min-width: 280px;">
                <label class="visually-hidden" for="a-ajout">Ajouter un produit</label>
                <select id="a-ajout" class="form-select">
                    <option value="">+ Ajouter un produit…</option>
                    @foreach ($produits as $p)
                        <option value="{{ $p['id'] }}">{{ $p['nom'] }} (stock {{ $p['stock'] }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-vcenter mb-0">
                <thead><tr><th>Produit</th><th style="width:140px">Quantité</th><th style="width:180px">Prix d'achat unitaire</th><th class="text-end">Sous-total</th><th></th></tr></thead>
                <tbody id="lignes"><tr id="vide"><td colspan="5" class="text-center text-secondary py-4">Choisissez les produits livrés dans la liste ci-dessus.</td></tr></tbody>
                <tfoot><tr><th colspan="3" class="text-end">Total de la livraison</th><th class="text-end fs-3" id="total">0 FCFA</th><th></th></tr></tfoot>
            </table>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('approvisionnements.index') }}" class="btn btn-link">Annuler</a>
            <button class="btn btn-primary" id="btn-enr" disabled><i class="ti ti-check me-1"></i> Enregistrer et mettre à jour le stock</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    const produits = {!! json_encode($produits) !!};
    const tbody = document.getElementById('lignes');
    const fmt = n => new Intl.NumberFormat('fr-FR').format(Math.round(n)) + ' FCFA';
    let i = 0;

    function total() {
        let t = 0;
        tbody.querySelectorAll('tr[data-ligne]').forEach(tr => {
            const q = parseFloat(tr.querySelector('.q').value) || 0;
            const p = parseFloat(tr.querySelector('.p').value) || 0;
            tr.querySelector('.st').textContent = fmt(q * p);
            t += q * p;
        });
        document.getElementById('total').textContent = fmt(t);
        const n = tbody.querySelectorAll('tr[data-ligne]').length;
        document.getElementById('btn-enr').disabled = n === 0;
        document.getElementById('vide')?.classList.toggle('d-none', n > 0);
    }

    document.getElementById('a-ajout').addEventListener('change', e => {
        const p = produits.find(x => x.id == e.target.value);
        e.target.value = '';
        if (!p) return;
        const existant = tbody.querySelector(`tr[data-produit="${p.id}"]`);
        if (existant) { existant.querySelector('.q').focus(); return; }
        const tr = document.createElement('tr');
        tr.dataset.ligne = i; tr.dataset.produit = p.id;
        const nom = document.createElement('td');
        nom.innerHTML = '<div class="fw-semibold"></div><small class="text-secondary"></small>';
        nom.querySelector('div').textContent = p.nom;
        nom.querySelector('small').textContent = 'Stock actuel : ' + p.stock;
        tr.appendChild(nom);
        tr.insertAdjacentHTML('beforeend', `
            <td><input type="hidden" name="lignes[${i}][produit_id]" value="${p.id}">
                <input type="number" min="1" required class="form-control q" name="lignes[${i}][quantite]" value="1" aria-label="Quantité"></td>
            <td><input type="number" min="0" step="1" required class="form-control p" name="lignes[${i}][prix_achat_unitaire]" value="${p.prix_achat}" aria-label="Prix d'achat unitaire"></td>
            <td class="text-end fw-bold st"></td>
            <td><button type="button" class="btn btn-sm btn-ghost-danger" aria-label="Retirer"><i class="ti ti-x"></i></button></td>`);
        tr.querySelector('button').addEventListener('click', () => { tr.remove(); total(); });
        tr.querySelectorAll('input').forEach(inp => inp.addEventListener('input', total));
        tbody.appendChild(tr);
        i++;
        total();
        tr.querySelector('.q').select();
    });
    total();
})();
</script>
@endpush
