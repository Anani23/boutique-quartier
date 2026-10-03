@props(['label', 'valeur', 'sous' => null, 'icone' => null, 'couleur' => '#1F3A6E', 'classe' => ''])
<div class="card kpi h-100">
    <div class="card-body d-flex gap-3 align-items-start">
        @if ($icone)
            <span class="vignette" style="background: {{ $couleur }}14; color: {{ $couleur }};"><i class="ti {{ $icone }}"></i></span>
        @endif
        <div class="min-w-0">
            <div class="kpi-label">{{ $label }}</div>
            <div class="kpi-valeur {{ $classe }}">{{ $valeur }}</div>
            @if ($sous)<div class="kpi-sous">{!! $sous !!}</div>@endif
        </div>
    </div>
</div>
