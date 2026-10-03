<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class Periode
{
    /**
     * Lit ?debut=&fin= (ou ?periode=jour|semaine|mois|annee) et renvoie [debut, fin].
     * Par défaut : le mois en cours.
     */
    public static function depuis(Request $request): array
    {
        $raccourcis = [
            'jour' => [now()->startOfDay(), now()->endOfDay()],
            'semaine' => [now()->startOfWeek(), now()->endOfDay()],
            'mois' => [now()->startOfMonth(), now()->endOfDay()],
            'mois_dernier' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            'annee' => [now()->startOfYear(), now()->endOfDay()],
        ];

        if ($request->filled('periode') && isset($raccourcis[$request->periode])) {
            return $raccourcis[$request->periode];
        }

        try {
            $debut = $request->filled('debut') ? Carbon::parse($request->debut)->startOfDay() : now()->startOfMonth();
            $fin = $request->filled('fin') ? Carbon::parse($request->fin)->endOfDay() : now()->endOfDay();
        } catch (\Throwable $e) {
            return $raccourcis['mois'];
        }

        if ($fin->lt($debut)) {
            [$debut, $fin] = [$fin->copy()->startOfDay(), $debut->copy()->endOfDay()];
        }

        return [$debut, $fin];
    }
}
