<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    /**
     * Afficher la liste des catégories
     */
    public function index()
    {
        $categories = Categorie::with('produits')->paginate(10); // 10 catégories par page
        return view('categories.index', compact('categories'));
    }

    

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Enregistrer une catégorie
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'description' => 'nullable|string',
        ]);

        Categorie::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Catégorie créée avec succès');
    }

    /**
     * Afficher une catégorie
     */
    public function show($id)
    {
        $categorie = Categorie::findOrFail($id);
        return view('categories.show', compact('categorie'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $categorie = Categorie::findOrFail($id);
        return view('categories.edit', compact('categorie'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'description' => 'nullable|string',
        ]);

        $categorie = Categorie::findOrFail($id);
        $categorie->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Mise à jour réussie');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->delete();

        return redirect()->route('categories.index')->with('success', 'Suppression réussie');
    }


    /**
     * Détails pour les formulaires (ex: listes déroulantes)
     */
    public function getformdetails()
    {
        $categories = Categorie::all();
        return response()->json(['categories' => $categories]);
    }
    
}
