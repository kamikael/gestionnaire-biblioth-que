<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class emprunts extends Model
{
    //
    protected $fillable = [
       "id",
        "livre_id",
        "lecteur_id",
        "date_emprunt",
        "date_retour_prevue",
        "date_retour",
        "statut",
        "created_at",
        "updated_at"
    ];

    protected $casts =[
        "date_emprunt" => "datetime",
        "date_retour_prevue" => "datetime",
        "date_retour" => "datetime",
        "statut" => "string",
        "created_at" => "datetime",
        "updated_at" => "datetime"
    ];


    function livre()
    {
        return $this->belongsTo(Livre::class, 'livre_id');
    }

    function lecteur()
    {
        return $this->belongsTo(Lecteur::class, 'lecteur_id');
    }

}
