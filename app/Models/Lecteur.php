<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecteur extends Model
{
    //

    protected  $fillable = [
        "id",
        "nom",
        "prenom",
        "email",
        "telephone",
        "created_at",
        "updated_at"
    ];

    protected $casts = [
       "telephone"=>"string",
       "created_at" => "datetime",
         "updated_at" => "datetime"
    ];
}
