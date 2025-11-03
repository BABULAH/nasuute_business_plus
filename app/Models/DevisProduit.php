<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevisProduit extends Model
{
    protected $fillable = [
        'devis_id', 
        'produit_id', 
        'quantite', 
        'prix_unitaire', 
        'prix_total'
    ];

    
    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id'); // assure-toi que c'est le bon nom de colonne
    }

    public function devis()
    {
        return $this->belongsTo(Devis::class, 'devis_id');
    }

    
}
