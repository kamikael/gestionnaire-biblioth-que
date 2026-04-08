<?php

namespace App\Http\Controllers;

use App\Models\Lecteur;
use Illuminate\Http\Request;

class LecteurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("lecteur.index", [
            "lecteurs" => Lecteur::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("lecteur.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $validatio = $request->validatte([
            "nom"=> "required|string",
            "prenom"=> "required|string",
            "date_naissance"=> "required|date",
            "email"=> "required|email",
        ]);

        $lecteur = Lecteur::create($validation);
         return redirect()
         ->view("Lecteur.show", compact("lecteur"))
         ->with('success', "lecteur créé avec success");    
    }

    /**
     * Display the specified resource.
     */
    public function show(Lecteur $lecteur)
    {
        $lecteur->load("emprunts");
         return view("Lecteur.show", compact("lecteur"));
        // return view("Lecteur.show", [
        //     "lecteur" => $lecteur
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lecteur $lecteur)
    {
        //
        return view("Lecteur.edit", compact("lecteur"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lecteur $lecteur)
    {
        //7
        $validation = $request->validate([
            "nom"=> "required|string",
            "prenom"=> "required|string",
            "date_naissance"=> "required|date",
            "email"=> "required|email",
        ]);

        $lecteur->update($validation);
        return view("Lecteur.show", compact("lecteur"))
        ->with("success", "lecteur mis à jour avec success");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lecteur $lecteur)
    {
     
        $lecteur->delete();
        return redirect()
        ->route("lecteur.index")
        ->with("success", "lecteur supprimé avec success");
    }
}
