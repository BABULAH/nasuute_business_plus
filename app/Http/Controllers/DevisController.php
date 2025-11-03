<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Devis;
use App\Models\Produit;
use Barryvdh\DomPDF\Facade\Pdf;
use NumberFormatter;
use Illuminate\Support\Facades\DB;
use App\Models\DevisProduit;
use Carbon\Carbon;

class DevisController extends Controller
{
    /**
     * Afficher la liste des devis
     */
    public function index(Request $request)
    {
        $query = Devis::query();

        // Filtrer par client
        if ($request->filled('client')) {
            $query->where('client', 'like', "%{$request->client}%");
        }

        // Filtrer par date de création
        if ($request->filled('date_creation')) {
            $query->whereDate('date_creation', $request->date_creation);
        }

        // Pagination
        $devis = $query->orderBy('date_creation', 'desc')->paginate(10);

        // Conserver les paramètres de recherche dans la pagination
        $devis->appends($request->all());

        // Déterminer le message à afficher si aucun devis trouvé
        $message = null;

        if ($devis->isEmpty()) {
            if ($request->filled('client') && !$request->filled('date_creation')) {
                $message = "Ce client n'a pas de devis.";
            } elseif ($request->filled('date_creation') && !$request->filled('client')) {
                $message = "Aucun devis pour cette date.";
            } elseif ($request->filled('client') && $request->filled('date_creation')) {
                $message = "Aucun devis trouvé pour ce client à cette date.";
            }
        }

        return view('devis.index', compact('devis', 'message'));
    }
 



    /**
     * Formulaire de création
     */
    public function create()
    {
        $produits = Produit::all();
        return view('devis.create', compact('produits'));
    }

    /**
     * Enregistrer un devis
     */

// public function store(Request $request)
// {
//     $request->validate([
//         'client' => 'required|string|max:255',
//         'ville'  => 'required|string|max:255',
//         'produits' => 'required|array|min:1',
//         'produits.*.id' => 'required|exists:produits,id',
//         'produits.*.quantite' => 'required|integer|min:1',
//     ]);

//     // Création du devis
//     try {
//     $devis = Devis::create([
//         'numero' => rand(1000, 9999),
//         'client' => $request->client,
//         'ville' => $request->ville,
//         'total' => 0,
//         'date_creation' => now(),
//         'date_echeance' => now()->addDays(30),
//     ]);
//     } catch (\Exception $e) {
//         return back()->withErrors(['error' => 'Erreur lors de la création du devis: ' . $e->getMessage()])->withInput();
//     }

//     $total = 0;

//     foreach ($request->produits as $produit) {
//         $p = Produit::findOrFail($produit['id']);
//         $sousTotal = $p->prix_unitaire * $produit['quantite'];

//         try {
//         DevisProduit::create([
//             'devis_id' => $devis->id,
//             'produit_id' => $p->id,
//             'quantite' => $produit['quantite'],
//             'prix_unitaire' => $p->prix_unitaire,
//             'prix_total' => $sousTotal,
//         ]);
//         } catch (\Exception $e) {
//             return back()->withErrors(['error' => 'Erreur lors de l\'ajout du produit au devis: ' . $e->getMessage()])->withInput();
//         }

//         $total += $sousTotal;
//     }

//     // Mise à jour du total
//     $devis->update(['total' => $total]);

//     return redirect()->route('devis.index')->with('success', 'Devis créé avec succès.');
// }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'client' => 'required|string|max:255',
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // Générer un code aléatoire à 4 chiffres unique
            do {
                $codeDevis = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            } while (Devis::where('numero', $codeDevis)->exists());

            // Création du devis
            $devis = Devis::create([
                'client' => $request->client,
                'numero' => $codeDevis,
                'date_creation' => Carbon::now(),
                'date_echeance' => Carbon::now()->addDays(30),
                'tva_appliquee' => $request->has('tva') ? 1 : 0, // ✅ TVA appliquée seulement si cochée
            ]);

            $totalHT = 0;

            // Ajout des produits au devis
            foreach ($request->produits as $produitData) {
                $produit = Produit::find($produitData['id']);
                if (!$produit) {
                    throw new \Exception("Produit introuvable");
                }

                $quantite = $produitData['quantite'];
                $prix_unitaire = $produit->prix_unitaire;
                $prix_total = $prix_unitaire * $quantite;
                $totalHT += $prix_total;

                $devis->produits()->attach($produit->id, [
                    'quantite' => $quantite,
                    'prix_unitaire' => $prix_unitaire,
                    'prix_total' => $prix_total,
                ]);
            }

            // Calcul TVA et total TTC
            $tva = $devis->tva_appliquee ? round($totalHT * 0.18, 2) : 0;
            $totalTTC = $totalHT + $tva;

            // Mise à jour du devis
            $devis->total = $totalHT;
            $devis->tva = $tva;
            $devis->total_ttc = $totalTTC;
            $devis->save();

            DB::commit();

            return redirect()->route('devis.index')
                ->with('success', "Le devis {$devis->numero} a été créé avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création du devis : ' . $e->getMessage())
                        ->withInput();
        }
    }





    public function show($id)
    {
        // Récupération du devis avec ses produits liés
        $devis = Devis::with('devisProduits.produit')->findOrFail($id);

        // Montant HT
        $montant_ht = $devis->devisProduits->sum('prix_total');

        // Calcul TVA et total TTC seulement si tva_appliquee = 1
        $tva = $devis->tva_appliquee ? round($montant_ht * 0.18, 2) : 0;
        $total_ttc = $devis->tva_appliquee ? round($montant_ht + $tva, 2) : $montant_ht;

        // Conversion du total en lettres
        $formatter = new \NumberFormatter('fr_FR', \NumberFormatter::SPELLOUT);
        $totalLettres = ucfirst($formatter->format($total_ttc)) . ' FCFA';

        return view('devis.show', compact('devis', 'montant_ht', 'tva', 'total_ttc', 'totalLettres'));
    }


    public function downloadPdf($id)
    {
        $devis = Devis::with('devisProduits.produit')->findOrFail($id);

        $montant_ht = $devis->devisProduits->sum('prix_total');

        // ✅ Calculer la TVA uniquement si elle est appliquée
        $tva = $devis->tva_appliquee ? round($montant_ht * 0.18, 2) : 0;

        $total_ttc = $montant_ht + $tva;

        // Conversion en lettres
        $formatter = new \NumberFormatter('fr_FR', \NumberFormatter::SPELLOUT);
        $totalLettres = ucfirst($formatter->format($total_ttc)) . ' FCFA';

        $pdf = Pdf::loadView('devis.pdf', [
            'devis' => $devis,
            'montant_ht' => $montant_ht,
            'tva' => $tva,
            'total_ttc' => $total_ttc,
            'total_lettres' => $totalLettres,
        ]);

        $nomClient = preg_replace('/[^A-Za-z0-9_\-]/', '_', $devis->client);
        $fileName = 'Devis_' . $nomClient . '_' . $devis->numero . '.pdf';

        return $pdf->download($fileName);
    }







    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $devis = Devis::findOrFail($id);
        $produits = Produit::all();
        return view('devis.edit', compact('devis', 'produits'));
    }

    /**
     * Mise à jour
     */
    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'numero' => 'required',
    //         'date_creation' => 'required|date',
    //         'date_echeance' => 'required|date',
    //         'client' => 'required',
    //         'id_produit' => 'required',
    //         'quantite' => 'required|integer',
    //         'prix_unitaire' => 'required|numeric',
    //         'prix_total' => 'required|numeric',
    //         'total' => 'required|numeric',
    //     ]);

    //     $devis = Devis::findOrFail($id);
    //     $devis->update($request->all());

    //     return redirect()->route('devis.index')->with('success', 'Devis mis à jour avec succès');
    // }


   public function update(Request $request, $id)
    {
        $request->validate([
            'client' => 'required|string',
            'produits' => 'required|array',
            'produits.*.id' => 'required|integer|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {
            $devis = Devis::findOrFail($id);
            $devis->client = $request->client;
            $devis->tva_appliquee = $request->has('tva_appliquee') ? 1 : 0;
            $devis->save();

            $produitsData = collect($request->produits);
            $submittedLigneIds = $produitsData
                ->pluck('ligne_id')
                ->filter(fn($v) => !is_null($v) && $v !== '' && $v !== 0)
                ->map(fn($v) => (int)$v)
                ->values()
                ->all();

            $totalHT = 0;

            foreach ($produitsData as $item) {
                $produit = Produit::find($item['id']);
                if (!$produit) continue;

                $quantite = (int)$item['quantite'];
                $prix_unitaire = $produit->prix_unitaire;
                $prix_total = $prix_unitaire * $quantite;
                $totalHT += $prix_total;

                if (!empty($item['ligne_id'])) {
                    $ligne = $devis->devisProduits()->find((int)$item['ligne_id']);
                    if ($ligne) {
                        $ligne->update([
                            'produit_id' => $produit->id,
                            'quantite' => $quantite,
                            'prix_unitaire' => $prix_unitaire,
                            'prix_total' => $prix_total,
                        ]);
                    }
                } else {
                    $devis->devisProduits()->create([
                        'produit_id' => $produit->id,
                        'quantite' => $quantite,
                        'prix_unitaire' => $prix_unitaire,
                        'prix_total' => $prix_total,
                    ]);
                }
            }

            if (count($submittedLigneIds) > 0) {
                $devis->devisProduits()->whereNotIn('id', $submittedLigneIds)->delete();
            } else {
                $devis->devisProduits()->delete();
            }

            // 🔄 Recalcul TVA et total TTC
            $tva = $devis->tva_appliquee ? round($totalHT * 0.18, 2) : 0;
            $totalTTC = $totalHT + $tva;

            $devis->update([
                'total' => $totalHT,
                'tva' => $tva,
                'total_ttc' => $totalTTC,
            ]);
        });

        return redirect()->route('devis.index')->with('success', 'Devis mis à jour avec succès.');
    }


    /**
     * Suppression
     */
    public function destroy($id)
    {
        $devis = Devis::findOrFail($id);
        $devis->delete();

        return redirect()->route('devis.index')->with('success', 'Devis supprimé avec succès');
    }
}
