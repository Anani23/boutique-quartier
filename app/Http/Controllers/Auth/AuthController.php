<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Boutique;
use App\Models\Categorie;
use App\Models\User;
use App\Support\Activite;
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
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials + ['actif' => true], $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Identifiants incorrects.',
            ])->onlyInput('email');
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
        $data = $request->validate([
            'boutique_nom' => ['required', 'string', 'max:255'],
            'boutique_adresse' => ['nullable', 'string', 'max:255'],
            'boutique_telephone' => ['nullable', 'string', 'max:30'],
            'type_activite' => ['required', Rule::in(array_keys(Activite::TYPES))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Un e-mail propriétaire (SUPERADMIN_EMAILS) ne peut pas être créé depuis le formulaire public :
        // sinon n'importe qui pourrait s'inscrire avec et prendre la console /admin.
        if (in_array(strtolower($data['email']), array_map('strtolower', config('abonnement.superadmins')), true)) {
            return back()->withErrors(['email' => 'Cette adresse ne peut pas être utilisée ici.'])->withInput();
        }

        $user = DB::transaction(function () use ($data) {
            $boutique = Boutique::create([
                'nom' => $data['boutique_nom'],
                'adresse' => $data['boutique_adresse'] ?? null,
                'telephone' => $data['boutique_telephone'] ?? null,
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
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_GERANT,
            ]);
        });

        Auth::login($user);

        return redirect()->route('dashboard');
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
