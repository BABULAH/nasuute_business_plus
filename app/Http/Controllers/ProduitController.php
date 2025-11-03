<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Categorie;

class ProduitController extends Controller
{
    /**
     * Afficher la liste des produits
     */
    

    // public function index()
    // {
    //     $produits = Produit::with('categorie')->paginate(10); // 10 produits par page
    //     return view('produits.index', compact('produits'));
    // }

    public function index(Request $request)
    {
        $query = Produit::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nom', 'like', "%{$search}%"); // recherche insensible aux majuscules
        }

        $produits = $query->with('categorie')->paginate(10);

        return view('produits.index', compact('produits'));
    }


    /**
     * Formulaire de création
     */
    public function create()
    {
        $categories = Categorie::all();
        return view('produits.create', compact('categories'));
    }

    /**
     * Enregistrer un produit
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prix_unitaire' => 'required|numeric',
            'description' => 'nullable|string',
            'unite' => 'required|string|max:50',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        Produit::create($request->all());

        return redirect()->route('produits.index')->with('success', 'Produit créé avec succès');
    }

    /**
     * Afficher un produit
     */
    public function show($id)
    {
        $produit = Produit::findOrFail($id);
        return view('produits.show', compact('produit'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $produit = Produit::findOrFail($id);
        $categories = Categorie::all();
        return view('produits.update', compact('produit', 'categories'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prix_unitaire' => 'required|numeric',
            'description' => 'nullable|string',
            'unite' => 'required|string|max:50',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        $produit = Produit::findOrFail($id);
        $produit->update($request->all());

        return redirect()->route('produits.index')->with('success', 'Produit mis à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès');
    }
}
