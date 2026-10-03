<?php

namespace App\Http\Controllers;

use App\Services\Bilan;
use App\Support\Periode;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        [$debut, $fin] = Periode::depuis($request);
        $bilan = new Bilan($this->boutiqueId(), $debut, $fin);

        return view('rapports.index', [
            'debut' => $debut,
            'fin' => $fin,
            'resume' => $bilan->resume(),
            'sections' => $bilan->parSection(),
            'modes' => $bilan->parModePaiement(),
            'meilleursProduits' => $bilan->meilleursProduits(),
            'serie' => $bilan->serieJournaliere(),
        ]);
    }
}
