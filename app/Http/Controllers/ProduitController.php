<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Categorie;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(?int $idc = null)
    {
        $categorie = Categorie::all();

        // Requête de base : tous les produits
        $query = Produit::query();

        // Filtrer par catégorie si elle est sélectionnée
        if ($idc !== null) {
            $query->where('idc', $idc);
        }

        // Filtrer par genre si sélectionné
        if (request()->filled('genre')) {
            $query->where('genre', request('genre'));
        }

        if (request()->filled('search')) {
            $query->where('nomp', 'like', '%' . request('search') . '%');
        }

        // Afficher les produits avec pagination
        $produits = $query->paginate(9)->withQueryString();

        return view('client.shop', compact('produits', 'categorie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $idp)
    {
        $produits = Produit::join('categories', 'produits.idc', '=', 'categories.idc')
            ->where('produits.idp', $idp)
            ->select('produits.*', 'categories.nomc')
            ->firstOrFail();
        return view('client.shop-single', compact('produits'));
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
