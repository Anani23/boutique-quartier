@extends('layouts.app')

@section('title', 'Nouvelle vente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-titre">Nouvelle vente</h2>
    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-scanner">
        <i class="ti ti-qrcode me-1"></i> Scanner
    </button>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header flex-wrap gap-2">
                <ul class="nav nav-pills gap-1" id="onglets-sections" role="tablist">
                    <li class="nav-item"><button type="button" class="nav-link active" data-section="">Tout</button></li>
                    @foreach ($sections as $cle => $s)
                        <li class="nav-item"><button type="button" class="nav-link" data-section="{{ $cle }}"><i class="ti {{ $s['icone'] }} me-1"></i>{{ $s['label'] }}</button></li>
                    @endforeach
                </ul>
                <div class="ms-auto" style="min-width: 220px;">
                    <label for="recherche" class="visually-hidden">Rechercher un produit</label>
                    <input type="search" id="recherche" class="form-control" placeholder="Rechercher un produit...">
                </div>
            </div>
            <div class="card-body">
                <div id="liste-produits" class="row g-2" style="max-height: 62vh; overflow-y: auto;"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card position-sticky" style="top: 12px;">
            <div class="card-header"><h3 class="card-title"><i class="ti ti-shopping-cart me-1"></i> Ticket</h3></div>
            <form method="POST" action="{{ route('ventes.store') }}" id="form-vente">
                @csrf
                <div class="table-responsive">
                    <table class="table table-vcenter mb-0">
                        <tbody id="panier-body">
                            <tr id="panier-vide"><td class="text-center text-secondary py-4">Touchez un produit pour l'ajouter</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top">
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="mode_paiement">Paiement</label>
                            <select name="mode_paiement" id="mode_paiement" class="form-select">
                                @foreach ($modesPaiement as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected(old('mode_paiement', 'especes') === $cle)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="table_client">Table / client <span class="text-secondary">(facultatif)</span></label>
                            <input type="text" name="table_client" id="table_client" value="{{ old('table_client') }}" maxlength="60" class="form-control" placeholder="Table 3, M. Koffi…" list="tables-courantes">
                            <datalist id="tables-courantes">
                                @foreach (['Table 1', 'Table 2', 'Table 3', 'Table 4', 'Terrasse', 'À emporter', 'Livraison'] as $t)<option value="{{ $t }}">@endforeach
                            </datalist>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="fs-3 fw-bold">Total</span>
                        <span class="fs-1 fw-bold" id="total-panier">0 FCFA</span>
                    </div>
                    <div id="bloc-monnaie" class="row g-2 align-items-end mt-1">
                        <div class="col-6">
                            <label class="form-label small mb-1" for="recu-client">Montant reçu</label>
                            <input type="number" id="recu-client" min="0" step="25" class="form-control" inputmode="numeric">
                        </div>
                        <div class="col-6 text-end">
                            <div class="small text-secondary">Monnaie à rendre</div>
                            <div class="fs-3 fw-bold" id="monnaie">—</div>
                        </div>
                    </div>
                    <button class="btn btn-success btn-lg w-100 mt-3" id="btn-valider" disabled><i class="ti ti-check me-1"></i> Encaisser</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="barre-mobile" class="d-lg-none position-fixed bottom-0 start-0 end-0 bg-white border-top p-2 d-flex align-items-center gap-2" style="z-index: 1030; box-shadow: 0 -4px 12px rgba(0,0,0,.06);">
    <div class="flex-grow-1 ps-2"><div class="small text-secondary"><span id="mobile-nb">0</span> article(s)</div><div class="fw-bold fs-3" id="mobile-total">0 FCFA</div></div>
    <a href="#form-vente" class="btn btn-success">Voir le ticket</a>
</div>
<div class="d-lg-none" style="height: 72px;"></div>

<div class="modal modal-blur fade" id="modal-scanner" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Scanner un produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div id="qr-reader" style="width: 100%;"></div>
                <div id="qr-resultat" class="text-center mt-3 fw-bold"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const produits = {!! json_encode($produitsJson) !!};
const SECTIONS = {!! json_encode(\App\Support\Activite::SECTIONS) !!};

let panier = {};
let sectionActive = '';

function formatFcfa(n) {
    return new Intl.NumberFormat('fr-FR').format(Math.round(n)) + ' FCFA';
}
function echapper(t) {
    const d = document.createElement('div'); d.textContent = t; return d.innerHTML;
}

function renderListe() {
    const filtre = document.getElementById('recherche').value.toLowerCase();
    const conteneur = document.getElementById('liste-produits');
    conteneur.innerHTML = '';
    const visibles = produits.filter(p => (!sectionActive || p.section === sectionActive) && p.nom.toLowerCase().includes(filtre));
    if (!visibles.length) {
        conteneur.innerHTML = '<div class="col-12 text-center text-secondary py-4">Aucun produit.</div>';
        return;
    }
    visibles.forEach(p => {
        const s = SECTIONS[p.section] || SECTIONS.autre;
        const col = document.createElement('div');
        col.className = 'col-6 col-md-4';
        const stock = p.stock === null ? 'à la demande' : 'stock ' + p.stock;
        col.innerHTML = `
            <button type="button" class="btn w-100 h-100 text-start p-2 d-flex flex-column align-items-stretch gap-1" style="border:1px solid #E6E8EE; min-height:96px; white-space:normal;">
                <span class="d-flex align-items-center gap-2">
                    <span class="vignette" style="width:32px;height:32px;font-size:1rem;background:${s.couleur}14;color:${s.couleur}"><i class="ti ${s.icone}"></i></span>
                    <span class="fw-semibold lh-sm">${echapper(p.nom)}</span>
                </span>
                <span class="d-flex justify-content-between align-items-end mt-auto">
                    <span class="fw-bold">${formatFcfa(p.prix)}</span>
                    <small class="text-secondary">${stock}</small>
                </span>
            </button>`;
        col.querySelector('button').addEventListener('click', () => ajouterAuPanier(p));
        conteneur.appendChild(col);
    });
}

function ajouterAuPanier(produit) {
    const dejaDansPanier = panier[produit.id]?.quantite ?? 0;
    if (produit.stock !== null && dejaDansPanier + 1 > produit.stock) {
        alert('Stock insuffisant pour ' + produit.nom);
        return;
    }
    if (!panier[produit.id]) {
        panier[produit.id] = { ...produit, quantite: 0 };
    }
    panier[produit.id].quantite += 1;
    renderPanier();
}

function changerQuantite(id, delta) {
    const item = panier[id];
    const nouvelleQte = item.quantite + delta;
    if (nouvelleQte <= 0) {
        delete panier[id];
    } else if (item.stock !== null && nouvelleQte > item.stock) {
        alert('Stock insuffisant pour ' + item.nom);
        return;
    } else {
        item.quantite = nouvelleQte;
    }
    renderPanier();
}

let totalCourant = 0;

function renderPanier() {
    const body = document.getElementById('panier-body');
    const entries = Object.values(panier);
    body.innerHTML = '';

    if (entries.length === 0) {
        body.innerHTML = '<tr id="panier-vide"><td class="text-center text-secondary py-4">Touchez un produit pour l\'ajouter</td></tr>';
    }

    let total = 0;
    entries.forEach(item => {
        const sousTotal = item.quantite * item.prix;
        total += sousTotal;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="ps-3"><div class="fw-semibold">${echapper(item.nom)}</div><small class="text-secondary">${formatFcfa(item.prix)}</small></td>
            <td style="width:120px;">
                <div class="input-group input-group-sm">
                    <button type="button" class="btn btn-outline-secondary" data-action="dec" aria-label="Retirer un">−</button>
                    <input type="text" class="form-control text-center" value="${item.quantite}" readonly aria-label="Quantité">
                    <button type="button" class="btn btn-outline-secondary" data-action="inc" aria-label="Ajouter un">+</button>
                </div>
            </td>
            <td class="text-end fw-bold">${formatFcfa(sousTotal)}</td>
            <td class="pe-3"><button type="button" class="btn btn-sm btn-ghost-danger" data-action="del" aria-label="Supprimer la ligne"><i class="ti ti-x"></i></button></td>
        `;
        tr.querySelector('[data-action="inc"]').addEventListener('click', () => changerQuantite(item.id, 1));
        tr.querySelector('[data-action="dec"]').addEventListener('click', () => changerQuantite(item.id, -1));
        tr.querySelector('[data-action="del"]').addEventListener('click', () => { delete panier[item.id]; renderPanier(); });
        body.appendChild(tr);
    });

    totalCourant = total;
    document.getElementById('total-panier').textContent = formatFcfa(total);
    document.getElementById('mobile-total').textContent = formatFcfa(total);
    document.getElementById('mobile-nb').textContent = entries.reduce((n, it) => n + it.quantite, 0);
    document.getElementById('btn-valider').disabled = entries.length === 0;
    calculerMonnaie();
}

function calculerMonnaie() {
    const recu = parseFloat(document.getElementById('recu-client').value);
    const el = document.getElementById('monnaie');
    if (!recu || !totalCourant) { el.textContent = '—'; el.className = 'fs-3 fw-bold'; return; }
    const reste = recu - totalCourant;
    el.textContent = formatFcfa(Math.abs(reste));
    el.className = 'fs-3 fw-bold ' + (reste < 0 ? 'text-danger' : 'text-success');
    if (reste < 0) el.textContent = 'manque ' + el.textContent;
}

document.getElementById('recu-client').addEventListener('input', calculerMonnaie);
document.getElementById('mode_paiement').addEventListener('change', e => {
    document.getElementById('bloc-monnaie').style.display = e.target.value === 'especes' ? '' : 'none';
});
document.getElementById('recherche').addEventListener('input', renderListe);
document.querySelectorAll('#onglets-sections [data-section]').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('#onglets-sections .nav-link').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    sectionActive = btn.dataset.section;
    renderListe();
}));

document.getElementById('form-vente').addEventListener('submit', function (e) {
    const form = e.target;
    document.getElementById('btn-valider').disabled = true;
    document.querySelectorAll('input[name^="lignes"]').forEach(el => el.remove());
    Object.values(panier).forEach((item, i) => {
        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = `lignes[${i}][produit_id]`;
        inputId.value = item.id;
        form.appendChild(inputId);

        const inputQte = document.createElement('input');
        inputQte.type = 'hidden';
        inputQte.name = `lignes[${i}][quantite]`;
        inputQte.value = item.quantite;
        form.appendChild(inputQte);
    });
});

renderListe();

// --- Scanner QR ---
let html5QrCode = null;
let dernierCodeScanne = null;
let dernierScanTimestamp = 0;

function surCodeDecode(codeTexte) {
    const maintenant = Date.now();
    if (codeTexte === dernierCodeScanne && (maintenant - dernierScanTimestamp) < 2500) {
        return; // évite d'ajouter plusieurs fois le même produit en continu devant la caméra
    }
    dernierCodeScanne = codeTexte;
    dernierScanTimestamp = maintenant;

    const resultat = document.getElementById('qr-resultat');
    const match = /^PROD-(\d+)$/.exec(codeTexte.trim());
    const produit = match ? produits.find(p => p.id === parseInt(match[1], 10)) : null;

    if (!produit) {
        resultat.className = 'text-center mt-3 fw-bold text-danger';
        resultat.textContent = 'Produit inconnu ou indisponible pour ce QR.';
        return;
    }

    ajouterAuPanier(produit);
    resultat.className = 'text-center mt-3 fw-bold text-success';
    resultat.textContent = 'Ajouté : ' + produit.nom;
}

const modalScanner = document.getElementById('modal-scanner');
modalScanner.addEventListener('shown.bs.modal', () => {
    document.getElementById('qr-resultat').textContent = '';
    html5QrCode = new Html5Qrcode('qr-reader');
    html5QrCode.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: 220 },
        surCodeDecode,
        () => {}
    ).catch(() => {
        document.getElementById('qr-resultat').innerHTML =
            '<span class="text-danger">Impossible d\'accéder à la caméra. Vérifiez les autorisations de votre navigateur.</span>';
    });
});

modalScanner.addEventListener('hidden.bs.modal', () => {
    if (html5QrCode) {
        html5QrCode.stop().then(() => html5QrCode.clear()).catch(() => {});
        html5QrCode = null;
    }
});
</script>
@endpush
