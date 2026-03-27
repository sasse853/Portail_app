<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;

class PortailController extends Controller
{
   public function index()
{
    $applications = Application::orderBy('categorie')->get();                    

    $categories = $applications->groupBy('categorie');

    $toutesCategories = $applications
        ->pluck('categorie')
        ->unique()
        ->filter()
        ->values();

    
    $appsJson = $applications->map(fn($app) => [
        'id'          => $app->id,
        'nom'         => $app->nom,
        'icone'       => $app->icone ?? '🔗',
        'description' => $app->description,
        'url'         => url('/visiter/' . $app->id),
        'statut'      => $app->statut,
    ])->values()->toJson();

    return view('portails.index', compact('categories', 'toutesCategories', 'appsJson'));
}


     public function visiter($id)
    {
        $application = Application::findOrFail($id);
        $application->increment('visites');
        return redirect($application->url);
    }
}
