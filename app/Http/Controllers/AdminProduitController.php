<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Models\Produit;
use Ramsey\Uuid\Type\Integer;

class AdminProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request, $idc = null)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $allPrd = produit::all();

        $categories = Categorie::all();

        $query = Produit::query();

        // Filtre par catégorie
        $categorie = $request->input('idc', $idc);

        if ($categorie) {
            $query->where('idc', $categorie);
        }

        // Recherche par nom
        if ($request->filled('recherche')) {
            $query->where('nomp', 'like', '%' . $request->recherche . '%');
        }

        // Filtre par genre
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        $produits = $query->paginate(9)->withQueryString();


        return view('admin.produits.produit', compact('produits', 'categories', 'allPrd'));
    }
    public function option()
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $categories = Categorie::all();

        return view('admin.produits.ajouter', compact('categories'));
    }
    public function optionUpdate(int $idp)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $produits = Produit::findOrFail($idp);
        $categories = Categorie::all();

        return view('admin.produits.modifier', compact('categories', 'produits'));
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
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $valid = $request->validate([
            'nomp' => 'required|string|max:100',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'genre' => 'required|string',
            'stock' => 'required|integer|min:0',
            'idc' => 'required|exists:categories,idc',

            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image1' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $chemin = $request->file('image')->store('img', 'public');
        $chemin1 = $request->file('image1')->store('img', 'public');
        $chemin2 = $request->file('image2')->store('img', 'public');

        Produit::create([
            'nomp' => $valid['nomp'],
            'description' => $valid['description'],
            'prix' => $valid['prix'],
            'genre' => $valid['genre'],
            'stock' => $valid['stock'],
            'idc' => $valid['idc'],
            'image' => 'storage/' . $chemin,
            'image1' => 'storage/' . $chemin1,
            'image2' => 'storage/' . $chemin2,
        ]);

        return redirect()->route('produit.index')->with(
            'success',
            'Le produit a été ajouté avec succès.'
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
    public function update(Request $request)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }

        $valid = $request->validate([
            'idp' => 'required|exists:produits,idp',
            'idc' => 'required|exists:categories,idc',
            'nomp' => 'required|string|max:100',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'genre' => 'required|string',
            'stock' => 'required|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $produit = Produit::findOrFail($valid['idp']);

        $produit->idc = $valid['idc'];
        $produit->nomp = $valid['nomp'];
        $produit->description = $valid['description'];
        $produit->prix = $valid['prix'];
        $produit->genre = $valid['genre'];
        $produit->stock = $valid['stock'];

        if ($request->hasFile('image')) {
            $chemin = $request->file('image')->store('img', 'public');
            $produit->image = 'storage/' . $chemin;
        }

        if ($request->hasFile('image1')) {
            $chemin1 = $request->file('image1')->store('img', 'public');
            $produit->image1 = 'storage/' . $chemin1;
        }

        if ($request->hasFile('image2')) {
            $chemin2 = $request->file('image2')->store('img', 'public');
            $produit->image2 = 'storage/' . $chemin2;
        }

        $produit->save();

        return redirect()->route('produit.index')->with(
            'success',
            'Le produit a été modifié avec succès.'
        );
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $idp)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }

        $deletprod = Produit::findOrFail($idp);

        $deletprod->delete();

        return redirect()->back()->with('success', 'Catégorie supprimée avec succès');
    }
}
