<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BordereauLivraison;
use App\Models\Produit;
use App\Models\Devis;

use Barryvdh\DomPDF\Facade\Pdf;


class BordereauLivraisonController extends Controller
{

    public function index(Request $request)
    {
        $query = BordereauLivraison::query();

        // Filtrer par client
        if ($request->filled('client')) {
            $query->where('client', 'like', '%' . $request->client . '%');
        }

        // Filtrer par date de création
        if ($request->filled('date_creation')) {
            $query->whereDate('date', $request->date_creation);
        }

        // Pagination
        $bordereaux = $query->orderBy('date', 'desc')->paginate(10);

        // Conserver les paramètres de recherche dans la pagination
        $bordereaux->appends($request->all());

        return view('bordereau_livraisons.index', compact('bordereaux'));
    }





    /**
     * Formulaire de création
     */
    public function create()
    {
        $produits = Produit::all();
        return view('bordereau_livraisons.create', compact('produits'));
    }

    /**
     * Enregistrer un bordereau
     */
    public function store(Request $request)
    {
        // ✅ Validation des champs
        $request->validate([
            'client' => 'required|string|max:255',
            'ville'  => 'required|string|max:255',
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        $client = $request->client;
        $ville  = $request->ville;
        $produits = $request->produits;

        // ✅ Génération automatique du numéro (4 chiffres)
        $last = BordereauLivraison::latest('id')->first();
        // ✅ Génération aléatoire du numéro (4 chiffres)
        do {
            $numero = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (BordereauLivraison::where('numero', $numero)->exists());


        // ✅ Vérification des stocks avant création
        foreach ($produits as $ligne) {
            $produit = Produit::findOrFail($ligne['id']);
            if ($ligne['quantite'] > $produit->unite) {
                return redirect()->back()
                    ->with('error', "La quantité demandée pour '{$produit->nom}' ({$ligne['quantite']}) dépasse le stock disponible ({$produit->unite}).")
                    ->withInput();
            }
        }

        // ✅ Création du bordereau
        $bordereau = BordereauLivraison::create([
            'numero' => $numero,
            'date'   => now(),
            'client' => $client,
            'ville'  => $ville,
        ]);

        // ✅ Ajout des produits au bordereau + mise à jour du stock
        foreach ($produits as $ligne) {
            $produit = Produit::findOrFail($ligne['id']);

            // Attacher le produit avec la quantité et le prix unitaire
            $bordereau->produits()->attach($produit->id, [
                'quantite' => $ligne['quantite'],
                'prix_unitaire' => $produit->prix_unitaire ?? 0,
                'designation' => $produit->nom,
            ]);

            // Décrémenter le stock
            $produit->unite -= $ligne['quantite'];
            $produit->save();
        }


        return redirect()->route('bordereaux.index')
                        ->with('success', 'Bordereau créé avec succès et stock mis à jour !');
    }


    public function fromDevis($id)
    {
        $devis = Devis::with('produits')->findOrFail($id);

        // ✅ Utiliser le même numéro que le devis
        $numero = $devis->numero;

        // Vérifier si un bordereau existe déjà avec ce numéro (éviter doublons)
        if (BordereauLivraison::where('numero', $numero)->exists()) {
            return redirect()->route('bordereaux.index')
                ->with('error', "Un bordereau avec le numéro $numero existe déjà pour ce devis.");
        }

        // Créer le bordereau avec le même numéro
        $bordereauLivraison = new BordereauLivraison();
        $bordereauLivraison->numero   = $numero;
        $bordereauLivraison->client   = $devis->client;
        $bordereauLivraison->ville    = $devis->ville ?? "Ville non spécifiée";
        $bordereauLivraison->devis_id = $devis->id;
        $bordereauLivraison->date     = now();
        $bordereauLivraison->save();

        // 🔄 Lier les produits du devis au bordereau
        foreach ($devis->produits as $produit) {
            $bordereauLivraison->produits()->attach($produit->id, [
                'designation'   => $produit->nom,
                'quantite'      => $produit->pivot->quantite,
                'prix_unitaire' => $produit->pivot->prix_unitaire,
                'prix_total'    => $produit->pivot->prix_total,
            ]);
        }

        // ✅ Infos statiques pour la vue
        $adresse   = "Dakar Plateau, Sénégal";
        $telephone = "+221 77 123 45 67";
        $email     = "contact@tonentreprise.com";

        return redirect()
            ->route('bordereaux.index', $bordereauLivraison->id)
            ->with('success', "Bordereau généré avec succès à partir du devis N° $numero.")
            ->with('adresse', $adresse)
            ->with('telephone', $telephone)
            ->with('email', $email);
    }







    /**
     * Afficher un bordereau
     */
    public function show($id)
    {
        $bordereau = BordereauLivraison::with('produits')->findOrFail($id);
        return view('bordereau_livraisons.show', compact('bordereau'));
    }


    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $bordereaux = BordereauLivraison::findOrFail($id);
        $produits = Produit::all();
        return view('bordereau_livraisons.edit', compact('bordereaux', 'produits'));
    }

    /**
     * Mise à jour
     */
    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'numero' => 'required',
    //         'date' => 'required|date',
    //         'client' => 'required',
    //         'ville' => 'required',
    //         'id_produit' => 'required',
    //         'quantite' => 'required|integer',
    //     ]);

    //     $bordereau = BordereauLivraison::findOrFail($id);
    //     $bordereau->update($request->all());

    //     return redirect()->route('bordereau_livraisons.index')->with('success', 'Mise à jour réussie');
    // }

    public function update(Request $request, $id)
    {
        $request->validate([
            'client' => 'required|string|max:255',
            'ville'  => 'required|string|max:255',
            'date'   => 'required|date',
        ]);

        $bordereau = BordereauLivraison::findOrFail($id);
        $bordereau->update([
            'client' => $request->client,
            'ville'  => $request->ville,
            'date'   => $request->date,
        ]);

        return redirect()->route('bordereau_livraisons.index')->with('success', 'Bordereau mis à jour avec succès.');
    }


    /**
     * Suppression
     */
    // public function destroy($id)
    // {
    //     $bordereau = BordereauLivraison::findOrFail($id);
    //     $bordereau->delete();

    //     return redirect()->route('bordereau_livraisons.index')->with('success', 'Suppression réussie');
    // }

    public function destroy($id)
    {
        $bordereau = BordereauLivraison::findOrFail($id);
        $bordereau->delete();

        return redirect()->route('bordereau_livraisons.index')->with('success', 'Bordereau supprimé avec succès');
    }

    public function downloadPdf($id)
    {
        $bordereau = BordereauLivraison::with('produits')->findOrFail($id);

        $pdf = Pdf::loadView('bordereau_livraisons.pdf', compact('bordereau'));

        return $pdf->download('bordereau_'.$bordereau->numero.'.pdf');
    }

}
