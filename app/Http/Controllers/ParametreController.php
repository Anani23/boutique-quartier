<?php

namespace App\Http\Controllers;

use App\Support\Activite;
use App\Support\Telephone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * « Paramètres » : la fiche de la boutique (gérant) et le compte de la personne connectée.
 * L'adresse et le téléphone du commerce ne sont plus demandés à l'inscription : on les complète ici.
 */
class ParametreController extends Controller
{
    public function index()
    {
        return view('parametres.index', [
            'boutique' => auth()->user()->boutique,
            'types' => Activite::TYPES,
        ]);
    }

    public function boutique(Request $request)
    {
        $this->refuserEnDemo();
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'type_activite' => ['required', Rule::in(array_keys(Activite::TYPES))],
            'adresse' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ]);

        auth()->user()->boutique->update($data);

        return back()->with('success', 'Les informations de la boutique sont enregistrées. Elles apparaissent sur vos reçus.');
    }

    public function compte(Request $request)
    {
        $this->refuserEnDemo();
        $user = $request->user();

        $request->merge([
            'telephone' => Telephone::normaliser($request->input('telephone')),
            'email' => $request->filled('email') ? trim($request->input('email')) : null,
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telephone' => ['required_without:email', 'nullable', 'digits_between:8,15', Rule::unique('users', 'telephone')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id), $user->estSuperAdmin() ? 'nullable' : $this->emailNonReserve()],
            'mot_de_passe_actuel' => ['nullable', 'required_with:nouveau_mot_de_passe', 'current_password'],
            'nouveau_mot_de_passe' => ['nullable', 'string', Password::min(6)],
        ], [
            'telephone.required_without' => 'Gardez au moins un numéro ou un e-mail pour pouvoir vous connecter.',
            'telephone.digits_between' => 'Ce numéro ne semble pas complet. Exemple : 90 12 34 56.',
            'telephone.unique' => 'Ce numéro est déjà utilisé par un autre compte.',
            'email.unique' => 'Cet e-mail est déjà utilisé par un autre compte.',
            'mot_de_passe_actuel.required_with' => 'Entrez votre mot de passe actuel pour en choisir un nouveau.',
            'mot_de_passe_actuel.current_password' => 'Le mot de passe actuel n\'est pas le bon.',
        ]);

        $user->fill(['name' => $data['name'], 'telephone' => $data['telephone'], 'email' => $data['email']]);
        if (! empty($data['nouveau_mot_de_passe'])) {
            $user->password = Hash::make($data['nouveau_mot_de_passe']);
        }
        $user->save();

        return back()->with('success', 'Votre compte est à jour.');
    }

    /** Masque le guide « Bien démarrer » du tableau de bord. */
    public function masquerDemarrage()
    {
        auth()->user()->boutique->update(['demarrage_masque' => true]);

        return back();
    }
}
