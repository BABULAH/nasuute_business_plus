<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BordereauLivraison extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'date',
        'client',
        'ville',
        'devis_id' // pour savoir de quel devis vient ce bordereau
    ];


    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'bordereau_produits', 'bordereau_livraison_id', 'produit_id')
                    ->withPivot('designation', 'quantite', 'prix_unitaire', 'prix_total')
                    ->withTimestamps();
    }

//     public function produits()
// {
//     return $this->belongsToMany(Produit::class, 'bordereau_produit')
//                 ->withPivot('quantite', 'designation', 'prix_unitaire', 'prix_total')
//                 ->withTimestamps();
// }




     public function devis()
    {
        return $this->belongsTo(Devis::class);
    }

}