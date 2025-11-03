<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class StockController extends Controller
{
    /**
     * Page index du stock
     */
    public function index()
    {
        // Total des produits
        $totalProducts = Produit::count();

        // Produits bientôt en rupture (quantité <= 5 mais > 0)
        $lowStockProducts = Produit::where('unite', '<=', 10)
                                   ->where('unite', '>', 0)
                                   ->get(); // récupère la collection complète

        // Nombre de produits bientôt en rupture
        $lowStockCount = $lowStockProducts->count();

        // Produits en rupture (quantité = 0)
        $outOfStockProducts = Produit::where('unite', 0)->get();
        $outOfStockCount = $outOfStockProducts->count();

        return view('stock.index', compact(
            'totalProducts',
            'lowStockProducts',
            'lowStockCount',
            'outOfStockProducts',
            'outOfStockCount'
        ));
    }
}
