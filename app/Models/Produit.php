<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'boutique_id',
        'categorie_id',
        'nom',
        'description',
        'image_url',
        'prix_achat',
        'prix_vente',
        'quantite_stock',
        'seuil_alerte',
        'suivi_stock',
    ];

    protected $casts = [
        'prix_achat' => 'decimal:2',
        'prix_vente' => 'decimal:2',
        'suivi_stock' => 'boolean',
    ];

    public function boutique(): BelongsTo
    {
        return $this->belongsTo(Boutique::class);
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function getEnRuptureAttribute(): bool
    {
        return $this->suivi_stock && $this->quantite_stock <= $this->seuil_alerte;
    }

    public function getSectionAttribute(): string
    {
        return $this->categorie->section ?? 'autre';
    }

    public function estDisponible(int $quantite = 1): bool
    {
        return ! $this->suivi_stock || $this->quantite_stock >= $quantite;
    }

    public function getCodeQrAttribute(): string
    {
        return 'PROD-'.$this->id;
    }
}
