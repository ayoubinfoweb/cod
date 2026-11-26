<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\Produit;
use App\Models\Linge;
use Illuminate\Support\Facades\DB;

class DemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    // 1. Valider les données
    $donnees = $request->validate([
        'nomc'     => 'required|string|max:20',
        'adresse'  => 'required|string|max:150',
        'tele'     => 'required|string|max:20',
        'idp'      => 'required|exists:produits,idp',
        'taille'   => 'required|string|max:6',
        'quantite' => 'required|integer|min:1',
    ]);

    // 2. Enregistrer la commande et modifier le stock
    DB::transaction(function () use ($donnees) {

        // Récupérer le produit et verrouiller sa ligne
        $produit = Produit::where('idp', $donnees['idp'])
            ->lockForUpdate()
            ->firstOrFail();

        // 3. Vérifier le stock disponible
        if ($produit->stock < $donnees['quantite']) {
            throw ValidationException::withMessages([
                'quantite' => 'Stock insuffisant. Stock disponible : '
                    . $produit->stock,
            ]);
        }

        // 4. Calculer le montant
        $prix = $produit->prix;
        $montant = $prix * $donnees['quantite'];

        // 5. Créer la commande
        $commande = Demande::create([
            'nomc'    => $donnees['nomc'],
            'adresse' => $donnees['adresse'],
            'tele'    => $donnees['tele'],
            'dated'   => now(),
            'statut'  => 'en_attente',
            'mtotal'  => $montant,
        ]);

        // 6. Créer la ligne de commande
        Linge::create([
            'idd'      => $commande->idd,
            'idp'      => $produit->idp,
            'taille'   => $donnees['taille'],
            'quantite' => $donnees['quantite'],
            'prixu'    => $prix,
        ]);

        // 7. Diminuer le stock du produit existant
        $produit->decrement('stock', $donnees['quantite']);
    });

    // 8. Retourner un message de succès
    return redirect()->back()->with(
        'success',
        'Votre commande a été enregistrée avec succès.'
    );
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
