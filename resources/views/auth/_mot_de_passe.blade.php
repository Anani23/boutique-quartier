{{-- Champ mot de passe avec bouton « afficher » : évite la case « confirmer » et les fautes de frappe. --}}
@php $champ = $name ?? 'password'; @endphp
<div class="input-group input-group-flat has-validation">
    <input id="{{ $id }}" type="password" name="{{ $champ }}" class="form-control {{ $errors->has($champ) ? 'is-invalid' : '' }}"
           @if ($requis ?? true) required @endif autocomplete="{{ $autocomplete }}" @isset($minlength) minlength="{{ $minlength }}" @endisset placeholder="{{ $placeholder ?? '' }}">
    <span class="input-group-text">
        <a href="#" class="link-secondary" data-voir-mdp="{{ $id }}" title="Afficher le mot de passe" aria-label="Afficher le mot de passe"><i class="ti ti-eye"></i></a>
    </span>
</div>
