<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const ROLE_GERANT = 'gerant';
    const ROLE_VENDEUR = 'vendeur';

    protected $fillable = [
        'boutique_id',
        'name',
        'email',
        'telephone',
        'password',
        'role',
        'actif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'actif' => 'boolean',
    ];

    public function boutique(): BelongsTo
    {
        return $this->belongsTo(Boutique::class);
    }

    public function isGerant(): bool
    {
        return $this->role === self::ROLE_GERANT;
    }

    public function isVendeur(): bool
    {
        return $this->role === self::ROLE_VENDEUR;
    }

    /** Ce que la personne tape pour se connecter : son numéro, sinon son e-mail. */
    public function identifiant(): string
    {
        return $this->telephone ? \App\Support\Telephone::afficher($this->telephone) : (string) $this->email;
    }

    public function estSuperAdmin(): bool
    {
        return $this->email !== null
            && in_array(strtolower($this->email), array_map('strtolower', config('abonnement.superadmins')), true);
    }
}
