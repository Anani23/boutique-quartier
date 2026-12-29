<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Boutique;
use App\Models\Categorie;
use App\Models\User;
use App\Support\Activite;
use App\Support\Telephone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // « identifiant » = numéro de téléphone ou e-mail. L'ancien champ « email » reste accepté.
        $request->merge(['identifiant' => trim((string) $request->input('identifiant', $request->input('email')))]);
        $request->validate([
            'identifiant' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'identifiant.required' => 'Entrez votre numéro de téléphone ou votre e-mail.',
            'password.required' => 'Entrez votre mot de passe.',
        ]);

        $saisie = $request->input('identifiant');
        $champ = Telephone::estUnEmail($saisie) ? ['email' => $saisie] : ['telephone' => Telephone::normaliser($saisie)];

        $compte = User::where($champ)->first();
        if ($compte && ! $compte->actif) {
            return back()->withErrors(['identifiant' => 'Ce compte a été désactivé par le gérant de la boutique.'])->onlyInput('identifiant');
        }

        if (! Auth::attempt($champ + ['password' => $request->input('password'), 'actif' => true], $request->boolean('remember', true))) {
            return back()->withErrors([
                'identifiant' => 'Numéro, e-mail ou mot de passe incorrect. Vérifiez et réessayez.',
            ])->onlyInput('identifiant');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /** Connexion en un clic au compte de démonstration (désactivable avec DEMO_ACTIF=false). */
    public function demo(Request $request)
    {
        abort_unless(config('app.demo_actif'), 404);
        $user = User::where('email', config('app.demo_email'))->first();
        abort_unless($user, 404, "Le compte de démonstration n'existe pas : lancez « php artisan demo:reinitialiser ».");

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Bienvenue dans la démonstration ! Les données sont fictives et réinitialisées régulièrement.');
    }

    public function showRegister()
    {
        return view('auth.register', ['types' => Activite::TYPES]);
    }

    public function register(Request $request)
    {
        $request->merge([
            'telephone' => Telephone::normaliser($request->input('telephone', $request->input('boutique_telephone'))),
            'email' => $request->filled('email') ? trim($request->input('email')) : null,
            'type_activite' => $request->input('type_activite', 'mixte'),
        ]);

        $data = $request->validate([
            'boutique_nom' => ['required', 'string', 'max:255'],
            'type_activite' => ['required', Rule::in(array_keys(Activite::TYPES))],
            'name' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'digits_between:8,15', 'unique:users,telephone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email', $this->emailNonReserve()],
            'password' => ['required', 'string', Password::min(6)],
        ], [
            'telephone.required' => 'Entrez votre numéro de téléphone : il vous servira à vous connecter.',
            'telephone.digits_between' => 'Ce numéro ne semble pas complet. Exemple : 90 12 34 56.',
            'telephone.unique' => 'Ce numéro a déjà un compte. Connectez-vous, ou utilisez un autre numéro.',
            'email.unique' => 'Cet e-mail a déjà un compte. Connectez-vous, ou laissez ce champ vide.',
        ]);

        $user = DB::transaction(function () use ($data, $request) {
            $boutique = Boutique::create([
                'nom' => $data['boutique_nom'],
                'adresse' => $request->input('boutique_adresse') ?: null,
                'telephone' => Telephone::afficher($data['telephone']),
                'type_activite' => $data['type_activite'],
                'abonnement_statut' => Boutique::STATUT_ESSAI,
                'essai_expire_le' => now()->addDays(config('abonnement.essai_jours')),
            ]);

            foreach (Activite::CATEGORIES_PAR_DEFAUT[$data['type_activite']] as $section => $noms) {
                foreach ($noms as $nom) {
                    Categorie::create(['boutique_id' => $boutique->id, 'nom' => $nom, 'section' => $section]);
                }
            }

            return User::create([
                'boutique_id' => $boutique->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'telephone' => $data['telephone'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_GERANT,
            ]);
        });

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Bienvenue ! Votre boutique « '.$user->boutique->nom.' » est prête. Suivez les étapes ci-dessous pour bien démarrer.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->input('vers') === 'register'
            ? redirect()->route('register')
            : redirect()->route('accueil');
    }
}
