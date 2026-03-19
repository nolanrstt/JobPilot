<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    use HasFactory; // <- c'est indispensable pour la factory

    protected $fillable = [
        'nom',
        'secteur',
        'ville',
        'site_web',
    ];
    public function offres()
{
    return $this->hasMany(Offres::class);
}

}

