<?php

namespace App\Support;

/**
 * Référentiel métier : sections, types d'activité, modes de paiement, types de dépenses.
 * Tout est centralisé ici pour que les écrans, la validation et les rapports
 * parlent le même langage.
 */
class Activite
{
    const SECTIONS = [
        'boissons' => ['label' => 'Boissons', 'icone' => 'ti-bottle', 'couleur' => '#2563EB'],
        'restaurant' => ['label' => 'Restaurant', 'icone' => 'ti-tools-kitchen-2', 'couleur' => '#D9480F'],
        'alimentation' => ['label' => 'Alimentation', 'icone' => 'ti-basket', 'couleur' => '#2F9E44'],
        'autre' => ['label' => 'Autres', 'icone' => 'ti-box', 'couleur' => '#64748B'],
    ];

    const TYPES = [
        'epicerie' => 'Épicerie / alimentation générale',
        'bar' => 'Bar / buvette / maquis',
        'restaurant' => 'Restaurant / fast-food',
        'mixte' => 'Bar-restaurant + alimentation',
    ];

    /** Catégories créées automatiquement à l'inscription, selon le type d'activité. */
    const CATEGORIES_PAR_DEFAUT = [
        'epicerie' => [
            'alimentation' => ['Épicerie', 'Produits frais', 'Hygiène & entretien'],
            'boissons' => ['Eaux & jus', 'Sodas'],
        ],
        'bar' => [
            'boissons' => ['Bières', 'Sodas', 'Eaux & jus', 'Vins & spiritueux'],
            'restaurant' => ['Grillades & amuse-bouche'],
        ],
        'restaurant' => [
            'restaurant' => ['Plats', 'Grillades', 'Accompagnements', 'Desserts'],
            'boissons' => ['Sodas', 'Eaux & jus', 'Bières'],
        ],
        'mixte' => [
            'boissons' => ['Bières', 'Sodas', 'Eaux & jus', 'Vins & spiritueux'],
            'restaurant' => ['Plats', 'Grillades', 'Accompagnements'],
            'alimentation' => ['Épicerie', 'Produits frais', 'Hygiène & entretien'],
        ],
    ];

    const MODES_PAIEMENT = [
        'especes' => 'Espèces',
        'mobile_money' => 'Mobile Money (T-Money / Flooz)',
        'carte' => 'Carte bancaire',
        'credit' => 'À crédit (client)',
    ];

    const TYPES_DEPENSE = [
        'loyer' => 'Loyer',
        'salaires' => 'Salaires',
        'electricite_eau' => 'Électricité & eau',
        'transport' => 'Transport & livraison',
        'gaz_cuisine' => 'Gaz & cuisine',
        'entretien' => 'Entretien & réparations',
        'taxes' => 'Taxes & impôts',
        'autre' => 'Autre',
    ];

    public static function section(string $cle): array
    {
        return self::SECTIONS[$cle] ?? self::SECTIONS['autre'];
    }

    public static function labelSection(?string $cle): string
    {
        return self::section($cle ?? 'autre')['label'];
    }

    public static function fcfa($montant): string
    {
        return number_format((float) $montant, 0, ',', ' ').' FCFA';
    }
}
