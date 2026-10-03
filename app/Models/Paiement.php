<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory;

    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_REUSSI = 'reussi';
    const STATUT_ECHOUE = 'echoue';
    const STATUT_ANNULE = 'annule';

    const PLAN_MENSUEL = 'mensuel';
    const PLAN_ANNUEL = 'annuel';

    /** Tarifs courants (config/abonnement.php, surchargeables par PRIX_MENSUEL / PRIX_ANNUEL). */
    public static function prix(): array
    {
        return config('abonnement.prix');
    }

    protected $fillable = [
        'boutique_id',
        'plan',
        'montant',
        'devise',
        'transaction_id',
        'statut',
        'mode_paiement',
        'payment_url',
    ];

    public function boutique(): BelongsTo
    {
        return $this->belongsTo(Boutique::class);
    }
}
