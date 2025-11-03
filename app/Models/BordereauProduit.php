<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BordereauProduit extends Model
{
    use HasFactory;

    protected $fillable = ['bordereau_livraison_id', 'produit_id', 'quantite'];

    public function bordereau()
    {
        return $this->belongsTo(BordereauLivraison::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
