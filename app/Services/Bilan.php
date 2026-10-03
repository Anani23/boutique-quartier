<?php

namespace App\Services;

use App\Models\Approvisionnement;
use App\Models\Depense;
use App\Models\LigneVente;
use App\Models\Vente;
use App\Support\Activite;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Calculs comptables d'une boutique sur une période.
 * Marge brute = ventes - coût d'achat des articles vendus (figé au moment de la vente).
 * Bénéfice net = marge brute - dépenses de fonctionnement.
 */
class Bilan
{
    public function __construct(
        private int $boutiqueId,
        private Carbon $debut,
        private Carbon $fin,
    ) {
    }

    private function ventes()
    {
        return Vente::where('boutique_id', $this->boutiqueId)->whereBetween('created_at', [$this->debut, $this->fin]);
    }

    private function lignes()
    {
        return LigneVente::join('ventes', 'ventes.id', '=', 'ligne_ventes.vente_id')
            ->where('ventes.boutique_id', $this->boutiqueId)
            ->whereBetween('ventes.created_at', [$this->debut, $this->fin]);
    }

    public function resume(): array
    {
        $ca = (float) $this->ventes()->sum('total');
        $cout = (float) $this->ventes()->sum('cout_total');
        $nb = $this->ventes()->count();
        $depenses = (float) Depense::where('boutique_id', $this->boutiqueId)
            ->whereBetween('date_depense', [$this->debut->toDateString(), $this->fin->copy()->endOfDay()->toDateTimeString()])
            ->sum('montant');
        $achats = (float) Approvisionnement::where('boutique_id', $this->boutiqueId)
            ->whereBetween('date_reception', [$this->debut->toDateString(), $this->fin->copy()->endOfDay()->toDateTimeString()])
            ->sum('total');
        $credit = (float) $this->ventes()->where('mode_paiement', 'credit')->sum('total');

        $marge = $ca - $cout;

        return [
            'chiffre_affaires' => $ca,
            'nombre_ventes' => $nb,
            'panier_moyen' => $nb ? $ca / $nb : 0,
            'cout_marchandises' => $cout,
            'marge_brute' => $marge,
            'taux_marge' => $ca > 0 ? round($marge / $ca * 100, 1) : 0,
            'depenses' => $depenses,
            'benefice_net' => $marge - $depenses,
            'achats' => $achats,
            'ventes_credit' => $credit,
            // Trésorerie : ce qui est entré en caisse (hors crédit) moins ce qui est sorti.
            'tresorerie' => ($ca - $credit) - $depenses - $achats,
        ];
    }

    /** CA et marge par section (Boissons, Restaurant, Alimentation...). */
    public function parSection(): Collection
    {
        $lignes = $this->lignes()
            ->selectRaw('ligne_ventes.section as section, SUM(ligne_ventes.sous_total) as ca, SUM(ligne_ventes.quantite * ligne_ventes.prix_achat_unitaire) as cout, SUM(ligne_ventes.quantite) as quantite')
            ->groupBy('ligne_ventes.section')
            ->get()
            ->keyBy('section');

        return collect(Activite::SECTIONS)->map(function ($info, $cle) use ($lignes) {
            $l = $lignes->get($cle);
            $ca = (float) ($l->ca ?? 0);
            $cout = (float) ($l->cout ?? 0);

            return $info + ['cle' => $cle, 'ca' => $ca, 'marge' => $ca - $cout, 'quantite' => (int) ($l->quantite ?? 0)];
        })->filter(fn ($s) => $s['ca'] > 0 || $s['cle'] !== 'autre')->values();
    }

    public function parModePaiement(): Collection
    {
        $rows = $this->ventes()
            ->selectRaw('mode_paiement, SUM(total) as total, COUNT(*) as nombre')
            ->groupBy('mode_paiement')
            ->get()
            ->keyBy('mode_paiement');

        return collect(Activite::MODES_PAIEMENT)->map(fn ($label, $cle) => [
            'cle' => $cle,
            'label' => $label,
            'total' => (float) ($rows[$cle]->total ?? 0),
            'nombre' => (int) ($rows[$cle]->nombre ?? 0),
        ])->values();
    }

    public function meilleursProduits(int $limite = 10): Collection
    {
        return $this->lignes()
            ->selectRaw('ligne_ventes.nom_produit as nom_produit, ligne_ventes.section as section, SUM(ligne_ventes.quantite) as total_quantite, SUM(ligne_ventes.sous_total) as total_montant, SUM(ligne_ventes.sous_total - ligne_ventes.quantite * ligne_ventes.prix_achat_unitaire) as total_marge')
            ->groupBy('ligne_ventes.nom_produit', 'ligne_ventes.section')
            ->orderByDesc('total_montant')
            ->limit($limite)
            ->get();
    }

    /** Série quotidienne (CA, marge) pour les graphiques, jours sans vente inclus. */
    public function serieJournaliere(): array
    {
        $rows = $this->ventes()
            ->selectRaw('DATE(created_at) as jour, SUM(total) as ca, SUM(total - cout_total) as marge')
            ->groupBy('jour')
            ->get()
            ->keyBy('jour');

        $jours = [];
        $curseur = $this->debut->copy()->startOfDay();
        $limite = 0;
        while ($curseur->lte($this->fin) && $limite++ < 400) {
            $cle = $curseur->toDateString();
            $jours[] = [
                'jour' => $cle,
                'label' => $curseur->format('d/m'),
                'ca' => (float) ($rows[$cle]->ca ?? 0),
                'marge' => (float) ($rows[$cle]->marge ?? 0),
            ];
            $curseur->addDay();
        }

        return $jours;
    }

    /** Journal de caisse : ventes (entrées), achats et dépenses (sorties), du plus récent au plus ancien. */
    public function journal(): Collection
    {
        $ventes = $this->ventes()->get()->map(fn ($v) => [
            'date' => $v->created_at,
            'type' => 'Vente',
            'libelle' => $v->numero_recu.' · '.(Activite::MODES_PAIEMENT[$v->mode_paiement] ?? $v->mode_paiement).($v->table_client ? ' · '.$v->table_client : ''),
            'entree' => (float) $v->total,
            'sortie' => 0.0,
        ]);
        $achats = Approvisionnement::where('boutique_id', $this->boutiqueId)
            ->whereBetween('date_reception', [$this->debut->toDateString(), $this->fin->copy()->endOfDay()->toDateTimeString()])
            ->get()->map(fn ($a) => [
                'date' => $a->date_reception,
                'type' => 'Achat marchandises',
                'libelle' => trim(($a->fournisseur ?: 'Fournisseur').' '.($a->reference ? '· '.$a->reference : '')),
                'entree' => 0.0,
                'sortie' => (float) $a->total,
            ]);
        $depenses = Depense::where('boutique_id', $this->boutiqueId)
            ->whereBetween('date_depense', [$this->debut->toDateString(), $this->fin->copy()->endOfDay()->toDateTimeString()])
            ->get()->map(fn ($d) => [
                'date' => $d->date_depense,
                'type' => 'Dépense · '.(Activite::TYPES_DEPENSE[$d->categorie] ?? $d->categorie),
                'libelle' => $d->libelle,
                'entree' => 0.0,
                'sortie' => (float) $d->montant,
            ]);

        return $ventes->concat($achats)->concat($depenses)->sortByDesc('date')->values();
    }
}
