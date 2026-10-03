<?php

namespace App\Http\Controllers;

use App\Services\Bilan;
use App\Support\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComptabiliteController extends Controller
{
    public function index(Request $request)
    {
        [$debut, $fin] = Periode::depuis($request);
        $bilan = new Bilan($this->boutiqueId(), $debut, $fin);

        return view('comptabilite.index', [
            'debut' => $debut,
            'fin' => $fin,
            'resume' => $bilan->resume(),
            'sections' => $bilan->parSection(),
            'modes' => $bilan->parModePaiement(),
            'journal' => $bilan->journal()->take(100),
        ]);
    }

    /** Export CSV du journal (ouvrable dans Excel, séparateur « ; »). */
    public function export(Request $request)
    {
        [$debut, $fin] = Periode::depuis($request);
        $bilan = new Bilan($this->boutiqueId(), $debut, $fin);
        $journal = $bilan->journal();
        $resume = $bilan->resume();
        $nom = 'comptabilite-'.Str::slug(auth()->user()->boutique->nom).'-'.$debut->format('Ymd').'-'.$fin->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($journal, $resume) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM pour qu'Excel lise les accents
            fputcsv($out, ['Date', 'Type', 'Libellé', 'Entrée (FCFA)', 'Sortie (FCFA)'], ';');
            foreach ($journal as $l) {
                fputcsv($out, [$l['date']->format('d/m/Y'), $l['type'], $l['libelle'], round($l['entree']), round($l['sortie'])], ';');
            }
            fputcsv($out, [], ';');
            foreach ([
                "Chiffre d'affaires" => $resume['chiffre_affaires'],
                'Coût des marchandises vendues' => $resume['cout_marchandises'],
                'Marge brute' => $resume['marge_brute'],
                'Dépenses' => $resume['depenses'],
                'Bénéfice net' => $resume['benefice_net'],
                'Achats de marchandises' => $resume['achats'],
            ] as $libelle => $valeur) {
                fputcsv($out, ['', 'Total', $libelle, round($valeur), ''], ';');
            }
            fclose($out);
        }, $nom, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
