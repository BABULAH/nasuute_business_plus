<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prix_unitaire',
        'description',
        'unite',
        'categorie_id',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function devisProduits()
    {
        return $this->hasMany(DevisProduit::class);
    }

    public function ligneFactures()
    {
        return $this->hasMany(LigneFacture::class);
    }

    public function ligneBLs()
    {
        return $this->hasMany(LigneBL::class);
    }


    public function bordereauLivraisons()
    {
        return $this->hasMany(BordereauLivraison::class, 'id_produit');
    }


    public function devis()
    {
        return $this->belongsToMany(Devis::class, 'devis_produit')
                    ->withPivot(['quantite', 'prix_unitaire', 'prix_total'])
                    ->withTimestamps();
    }


    public function factures()
    {
        return $this->hasMany(Facture::class, 'id_produit');
    }

    public function bordereaux()
    {
        return $this->belongsToMany(BordereauLivraison::class, 'bordereau_produit')
                    ->withPivot('quantite')
                    ->withTimestamps();
    }


}