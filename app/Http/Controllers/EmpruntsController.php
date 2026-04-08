<?php

namespace App\Http\Controllers;

use App\Models\emprunts;
use Illuminate\Http\Request;

class EmpruntsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $emprunts = emprunts::all();
        $lecteur = new \App\Models\Lecteur();
        $livre = new \App\Models\Livre();
        foreach($emprunts as $emprunt){
         $lecteur = $lecteur->find($emprunt->lecteur_id)
        ->value('nom');
        $titre = $livre->find($emprunt->livre_id)
        ->value('titre');
        $emprunt["lecteur"] = $lecteur;
        $emprunt["titre"] = $titre;
        }
        return view("emprunts.index",compact("emprunts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("emprunts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validation = $request->validate([
            "lecteur_id"=> "required|integer",
            "livre_id"=> "required|integer",
            "date_emprunt"=> "required|date",
            "date_retour"=> "nullable|date",
        ]);

        $emprunt = emprunts::create($validation);
        return redirect()
        ->route("emprunts.show", $emprunt)
        ->with("success","emprunt créé avec success");  
    }

    /**
     * Display the specified resource.
     */
    public function show(emprunts $emprunts)
    {
        //
        return view("emprunts.show", [
            "emprunt" => $emprunts
        ]); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(emprunts $emprunts)
    {
        //
        return view("emprunts.edit", [
            "emprunt" => $emprunts
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, emprunts $emprunts)
    {
        //
        $validation = $request->validate([
            "lecteur_id"=> "required|integer",
            "livre_id"=> "required|integer",
            "date_emprunt"=> "required|date",
            "date_retour"=> "nullable|date",
        ]); 

        $emprunts->update($validation);
        return view("emprunts.show", [
            "emprunt" => $emprunts  
        ]);  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(emprunts $emprunts)
    {
        //
        $emprunts->delete();
        return redirect()
        ->route("emprunts.index")
        ->with("success", "emprunt supprimé avec success");
    }
}
