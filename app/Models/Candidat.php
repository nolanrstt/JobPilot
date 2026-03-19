<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'cv',
    ];


    public function offres()
{
    return $this->belongsToMany(Offres::class, 'candidat_offre', 'candidat_id', 'offre_id');
}


}

