<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'client',
        'ville',
        'date_creation',
        'date_echeance',
        'total',        // Total HT
        'tva_appliquee',
        'tva',
        'total_ttc',
    ];


    protected $casts = [
        'date_creation' => 'datetime',
        'date_echeance' => 'datetime',
    ];

    /**
     * Relation Many-to-Many avec les produits
     * Inclut quantite, prix_unitaire et prix_total dans le pivot
     */
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'devis_produits')
                    ->withPivot('quantite', 'prix_unitaire', 'prix_total')
                    ->withTimestamps();
    }

    /**
     * Relation One-to-Many avec le modèle DevisProduit
     * Pour accéder directement aux lignes du devis
     */
    public function devisProduits()
    {
        return $this->hasMany(DevisProduit::class, 'devis_id');
    }
}
