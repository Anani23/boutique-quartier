<?php

namespace App\Support;

/**
 * Les commerçants se connectent avec leur numéro plutôt qu'avec un e-mail.
 * On range toujours le numéro sous la même forme (chiffres seuls, sans l'indicatif
 * du Togo) pour que « +228 90 12 34 56 », « 90123456 » et « 0022890123456 »
 * désignent le même compte.
 */
class Telephone
{
    public static function normaliser(?string $saisie): ?string
    {
        if ($saisie === null) {
            return null;
        }

        $chiffres = preg_replace('/\D+/', '', $saisie);

        if (str_starts_with($chiffres, '00228')) {
            $chiffres = substr($chiffres, 5);
        } elseif (str_starts_with($chiffres, '228') && strlen($chiffres) === 11) {
            $chiffres = substr($chiffres, 3);
        }

        return $chiffres === '' ? null : $chiffres;
    }

    /** « 90123456 » → « 90 12 34 56 » pour l'affichage. */
    public static function afficher(?string $numero): string
    {
        if (! $numero) {
            return '';
        }

        return strlen($numero) === 8 ? trim(chunk_split($numero, 2, ' ')) : $numero;
    }

    public static function estUnEmail(string $saisie): bool
    {
        return str_contains($saisie, '@');
    }
}
