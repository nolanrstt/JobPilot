<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offres extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'entreprise_id',
        'lieu',
        'renumeration',
        'contrat',
        'duree',
        'date',
    ];
    
    public function entreprise()
    {
        return $this->belongsTo(\App\Models\Entreprise::class);
    }

    public function candidats()
{
    return $this->belongsToMany(Candidat::class, 'candidat_offre', 'offre_id', 'candidat_id');
}


    

}

