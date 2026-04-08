<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\emprunts;
use App\Models\Lecteur;
use App\Models\Livre;
use Illuminate\Support\Facades\Schema;

class AccueilController extends Controller
{
    public function index()
    {
        $livresRecents = Schema::hasTable('livres')
            ? Livre::with(['auteur', 'categorie'])->latest()->take(5)->get()
            : collect();

        $empruntsRecents = Schema::hasTable('emprunts')
            ? emprunts::with(['livre', 'lecteur'])->latest()->take(5)->get()
            : collect();

        return view('accueil', [
            'stats' => [
                'livres' => Schema::hasTable('livres') ? Livre::count() : 0,
                'auteurs' => Schema::hasTable('auteurs') ? Auteur::count() : 0,
                'categories' => Schema::hasTable('categories') ? Categorie::count() : 0,
                'lecteurs' => Schema::hasTable('lecteurs') ? Lecteur::count() : 0,
                'emprunts' => Schema::hasTable('emprunts') ? emprunts::count() : 0,
                'disponibles' => Schema::hasTable('livres') ? Livre::where('quantite', '>', 0)->count() : 0,
            ],
            'livresRecents' => $livresRecents,
            'empruntsRecents' => $empruntsRecents,
        ]);
    }
}
