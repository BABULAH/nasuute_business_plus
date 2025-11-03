<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facture;
use App\Models\Produit;
use App\Models\Devis;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    /**
     * Afficher la liste des factures
     */
    public function index(Request $request)
    {
        $query = Facture::query();

        // Filtrage par client
        if ($request->filled('client')) {
            $query->where('client', 'like', '%' . $request->client . '%');
        }

        // Filtrage par date
        if ($request->filled('date_facture')) {
            $query->whereDate('date_facture', $request->date_facture);
        }

        // ✅ Tri par ordre décroissant de création (la plus récente d’abord)
        $factures = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('factures.index', compact('factures'));
    }



    /**
     * Formulaire de création
     */
    public function create()
    {
        $produits = Produit::all();
        $devis = Devis::all();
        return view('factures.create', compact('produits', 'devis'));
    }

    /**
     * Enregistre la facture dans la base
     */
    public function store(Request $request)
    {
        $request->validate([
            'client' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        // Générer un numéro de facture aléatoire unique
        do {
            $numero = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (Facture::where('numero', $numero)->exists());

        $produits = $request->produits;
        $montant_ht = 0;

        // Calcul du montant HT total
        foreach ($produits as $ligne) {
            $produit = Produit::findOrFail($ligne['id']);
            $prix_total = $produit->prix_unitaire * $ligne['quantite'];
            $montant_ht += $prix_total;
        }

        $tva = round($montant_ht * 0.18, 2); // TVA à 18%
        $total_ttc = $montant_ht + $tva;

        // Création de la facture
        $facture = Facture::create([
            'numero' => $numero,
            'client' => $request->client,
            'ville' => $request->ville,
            'date_facture' => now(),
            'montant_ht' => $montant_ht,
            'tva' => $tva,
            'total_ttc' => $total_ttc,
            'devis_id' => $request->devis_id ?? null,
        ]);

        // Attacher les produits avec les détails
        foreach ($produits as $ligne) {
            $produit = Produit::findOrFail($ligne['id']);
            $prix_unitaire = $produit->prix_unitaire;
            $prix_total = $prix_unitaire * $ligne['quantite'];

            $facture->produits()->attach($produit->id, [
                'designation' => $produit->nom,
                'quantite' => $ligne['quantite'],
                'prix_unitaire' => $prix_unitaire,
                'prix_total' => $prix_total,
            ]);
        }

        return redirect()->route('factures.index')->with('success', 'Facture créée avec succès !');
    }


    /**
     * Afficher une facture
     */
    public function show($id)
    {
        $facture = Facture::findOrFail($id);
        return view('factures.show', compact('facture'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $facture = Facture::findOrFail($id);
        $produits = Produit::all();
        return view('factures.edit', compact('facture', 'produits'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'numero' => 'required',
            'date' => 'required|date',
            'client' => 'required',
            'id_produit' => 'required',
            'quantite' => 'required|integer',
            'prixUnitaire' => 'required|numeric',
            'montantHT' => 'required|numeric',
            'tvaTotal' => 'required|numeric',
            'montantTTC' => 'required|numeric',
            'signature' => 'nullable|string',
        ]);

        $facture = Facture::findOrFail($id);
        $facture->update($request->all());

        return redirect()->route('factures.index')->with('success', 'Facture mise à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $facture = Facture::findOrFail($id);
        $facture->delete();

        return redirect()->route('factures.index')->with('success', 'Facture supprimée avec succès');
    }


    public function fromDevis($id)
    {
        $devis = Devis::with('devisProduits.produit')->findOrFail($id);

        // ✅ Utiliser le même numéro que le devis
        $numero = $devis->numero;

        // Vérifier si une facture existe déjà avec ce numéro (éviter doublons)
        if (Facture::where('numero', $numero)->exists()) {
            return redirect()
                ->route('factures.index')
                ->with('error', "Une facture avec le numéro $numero existe déjà pour ce devis.");
        }

        // Calcul du total HT, TVA, et TTC
        $montant_ht = $devis->devisProduits->sum('prix_total');
        $tva = $devis->tva_appliquee ? round($montant_ht * 0.18, 2) : 0;
        $total_ttc = $montant_ht + $tva;

        // ✅ Création de la facture à partir du devis
        $facture = Facture::create([
            'numero'       => $numero,
            'devis_id'     => $devis->id,
            'client'       => $devis->client,
            'ville'        => $devis->ville ?? 'Ville non spécifiée',
            'date_facture' => now(),
            'montant_ht'   => $montant_ht,
            'tva'          => $tva,
            'total_ttc'    => $total_ttc,
        ]);

        // 🔄 Associer les produits du devis à la facture
        foreach ($devis->devisProduits as $item) {
            $facture->produits()->attach($item->produit->id, [
                'designation'   => $item->produit->nom ?? 'N/A',
                'quantite'      => $item->quantite,
                'prix_unitaire' => $item->prix_unitaire,
                'prix_total'    => $item->prix_total,
            ]);
        }

        // ✅ Rediriger avec message de succès
        return redirect()
            ->route('factures.index')
            ->with('success', "Facture générée avec succès à partir du devis N° $numero.");
    }



    public function downloadPdf($id)
    {
        $facture = Facture::with(['produits', 'devis'])->findOrFail($id);

        // Calcul des montants si nécessaires
        $montant_ht = $facture->montant_ht ?? $facture->produits->sum('pivot.prix_total');
        $tva = $facture->tva ?? round($montant_ht * 0.18, 2);
        $total_ttc = $facture->total_ttc ?? $montant_ht + $tva;

        // Générer le PDF à partir d’une vue
        $pdf = Pdf::loadView('factures.pdf', [
            'facture' => $facture,
            'montant_ht' => $montant_ht,
            'tva' => $tva,
            'total_ttc' => $total_ttc,
        ]);

        // Télécharger le fichier avec un nom personnalisé
        return $pdf->download('Facture_' . $facture->numero . '.pdf');
    }


}
