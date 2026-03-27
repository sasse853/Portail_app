<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
     // Afficher le formulaire de connexion
    public function showLogin()
    {
        return view('admin.login');
    }

    // Traiter la connexion
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    }

    // Afficher le tableau de bord
    public function dashboard()
{
    $total           = Application::count();
    $categories      = Application::distinct()->pluck('categorie')->filter()->count();
    $applications    = Application::orderBy('ordre')->get();
    $totalVisites    = Application::sum('visites');
    $appPlusVisitee  = Application::orderBy('visites', 'desc')->first();

    return view('admin.dashboard', compact(
        'total',
        'categories',
        'applications',
        'totalVisites',
        'appPlusVisitee'
    ));
}

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('admin.create');
    }

    // Enregistrer une nouvelle application
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'url' => 'required|url',
            'description' => 'nullable|string|max:255',
            'icone' => 'nullable|string|max:10',
            'categorie' => 'nullable|string|max:100',
            'ordre' => 'nullable|integer',
        ]);

        Application::create($request->all());

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Application ajoutée avec succès !');
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $application = Application::findOrFail($id);
        return view('admin.edit', compact('application'));
    }

    // Mettre à jour une application
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'url' => 'required|url',
            'description' => 'nullable|string|max:255',
            'icone' => 'nullable|string|max:10',
            'categorie' => 'nullable|string|max:100',
            'ordre' => 'nullable|integer',
        ]);

        $application = Application::findOrFail($id);
        $application->update($request->all());

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Application modifiée avec succès !');
    }

    // Supprimer une application
    public function destroy($id)
    {
        $application = Application::findOrFail($id);
        $application->delete();

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Application supprimée avec succès !');
    }



    public function toggleStatut($id)
{
    $application = Application::findOrFail($id);

    $application->statut = $application->statut === 'actif' ? 'maintenance' : 'actif';
    $application->save();

    $message = $application->statut === 'actif'
        ? "{$application->nom} est maintenant active."
        : "{$application->nom} est en maintenance.";

    return redirect()->route('admin.dashboard')->with('success', $message);
}

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
