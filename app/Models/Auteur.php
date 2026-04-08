<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auteur extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'nationnalitÃ©',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function livres(): HasMany
    {
        return $this->hasMany(Livre::class);
    }
}
