{{-- Histogramme SVG rendu côté serveur : CA par jour, la part « marge » en couleur foncée. --}}
@props(['serie', 'hauteur' => 180, 'avecMarge' => true])
@php
    $max = max(1, collect($serie)->max('ca'));
    $n = max(1, count($serie));
    $largeur = 100 / $n;
    $pas = max(1, (int) ceil($n / 10));
@endphp
<div class="position-relative">
    <svg viewBox="0 0 100 {{ $hauteur / 3 }}" preserveAspectRatio="none" width="100%" height="{{ $hauteur }}" role="img" aria-label="Chiffre d'affaires par jour">
        @foreach ($serie as $i => $j)
            @php
                $h = ($j['ca'] / $max) * ($hauteur / 3 - 2);
                $hm = max(0, ($j['marge'] / $max) * ($hauteur / 3 - 2));
                $x = $i * $largeur + $largeur * 0.15;
            @endphp
            <rect x="{{ $x }}" y="{{ $hauteur / 3 - $h }}" width="{{ $largeur * 0.7 }}" height="{{ $h }}" rx="0.6" fill="#C9D3E6"><title>{{ $j['label'] }} : {{ \App\Support\Activite::fcfa($j['ca']) }}@if ($avecMarge) (marge {{ \App\Support\Activite::fcfa($j['marge']) }})@endif</title></rect>
            @if ($avecMarge)
            <rect x="{{ $x }}" y="{{ $hauteur / 3 - $hm }}" width="{{ $largeur * 0.7 }}" height="{{ $hm }}" rx="0.6" fill="#1F3A6E"><title>{{ $j['label'] }} : marge {{ \App\Support\Activite::fcfa($j['marge']) }}</title></rect>
            @endif
        @endforeach
    </svg>
    <div class="d-flex small text-secondary mt-1">
        @foreach ($serie as $i => $j)
            <div style="width: {{ $largeur }}%; text-align: center; overflow: hidden; white-space: nowrap;">{{ $i % $pas === 0 ? $j['label'] : '' }}</div>
        @endforeach
    </div>
    <div class="d-flex gap-3 small text-secondary mt-2">
        <span><span class="d-inline-block rounded me-1" style="width:10px;height:10px;background:#C9D3E6"></span>Chiffre d'affaires</span>
        @if ($avecMarge)<span><span class="d-inline-block rounded me-1" style="width:10px;height:10px;background:#1F3A6E"></span>dont marge</span>@endif
    </div>
</div>
