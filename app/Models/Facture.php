<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'numero',
        'devis_id', 
        'client', 'ville',
        'date_facture', 
        'montant_ht', 
        'tva', 
        'total_ttc'
    ];

    protected $casts = [
        'date_facture' => 'datetime',
    ];



    public function devis()
    {
        return $this->belongsTo(Devis::class);
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'facture_produit')
                    ->withPivot('designation', 'quantite', 'prix_unitaire', 'prix_total')
                    ->withTimestamps();
    }
}

