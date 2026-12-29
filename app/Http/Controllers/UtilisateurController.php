<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Telephone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class UtilisateurController extends Controller
{
    public function index()
    {
        $utilisateurs = User::where('boutique_id', $this->boutiqueId())->where('actif', true)->orderByDesc('role')->orderBy('name')->get();

        return view('utilisateurs.index', compact('utilisateurs'));
    }

    public function store(Request $request)
    {
        $this->refuserEnDemo();

        // Un vendeur se connecte avec son numéro ; l'e-mail est facultatif.
        $request->merge([
            'telephone' => Telephone::normaliser($request->input('telephone')),
            'email' => $request->filled('email') ? trim($request->input('email')) : null,
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telephone' => ['required_without:email', 'nullable', 'digits_between:8,15', 'unique:users,telephone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email', $this->emailNonReserve()],
            'password' => ['required', 'string', Password::min(6)],
        ], [
            'telephone.required_without' => 'Entrez le numéro du vendeur : il s\'en servira pour se connecter.',
            'telephone.digits_between' => 'Ce numéro ne semble pas complet. Exemple : 90 12 34 56.',
            'telephone.unique' => 'Ce numéro a déjà un compte Boutique Quartier.',
            'email.unique' => 'Cet e-mail a déjà un compte Boutique Quartier.',
        ]);

        $vendeur = User::create([
            'boutique_id' => $this->boutiqueId(),
            'name' => $data['name'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_VENDEUR,
        ]);

        return back()
            ->with('success', "{$vendeur->name} peut maintenant se connecter et encaisser.")
            ->with('identifiants', ['nom' => $vendeur->name, 'identifiant' => $vendeur->identifiant(), 'mot_de_passe' => $data['password']]);
    }

    /** Le gérant donne un nouveau mot de passe à un vendeur qui a oublié le sien. */
    public function reinitialiser(User $utilisateur)
    {
        $this->refuserEnDemo();
        abort_unless($utilisateur->boutique_id === $this->boutiqueId() && $utilisateur->isVendeur(), 403);

        $nouveau = self::motDePasseSimple();
        $utilisateur->update(['password' => Hash::make($nouveau)]);

        return back()
            ->with('success', "Nouveau mot de passe créé pour {$utilisateur->name}.")
            ->with('identifiants', ['nom' => $utilisateur->name, 'identifiant' => $utilisateur->identifiant(), 'mot_de_passe' => $nouveau]);
    }

    public function destroy(User $utilisateur)
    {
        $this->refuserEnDemo();
        abort_unless($utilisateur->boutique_id === $this->boutiqueId(), 403);
        abort_if($utilisateur->id === auth()->id(), 403, 'Vous ne pouvez pas vous supprimer vous-même.');
        abort_if($utilisateur->isGerant(), 403, 'Le gérant ne peut pas être supprimé.');

        $aUnHistorique = \App\Models\Vente::where('user_id', $utilisateur->id)->exists()
            || \App\Models\Approvisionnement::where('user_id', $utilisateur->id)->exists()
            || \App\Models\Depense::where('user_id', $utilisateur->id)->exists();

        if ($aUnHistorique) {
            // On garde le compte (et donc ses ventes) mais il ne peut plus se connecter.
            $utilisateur->update(['actif' => false]);

            return back()->with('success', "{$utilisateur->name} a été retiré. Ses ventes restent dans la comptabilité.");
        }

        $utilisateur->delete();

        return back()->with('success', 'Vendeur retiré.');
    }

    /** Mot de passe facile à dicter au téléphone : lettres minuscules sans ambiguïté + chiffres. */
    public static function motDePasseSimple(): string
    {
        $lettres = 'abcdefghjkmnpqrstuvwxyz';
        $mot = '';
        for ($i = 0; $i < 4; $i++) {
            $mot .= $lettres[random_int(0, strlen($lettres) - 1)];
        }

        return $mot.random_int(10, 99);
    }
}
