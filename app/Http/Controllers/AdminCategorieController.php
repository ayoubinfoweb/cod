<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;


class AdminCategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $categories = Categorie::withCount('produits')->get();

        return view('admin.categories.categorie', compact('categories'));
    }

    public function indexupd(int $idc)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $catup = Categorie::findOrFail($idc);

        return view('admin.categories.modifier', compact('catup'));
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
    public function storecat(Request $request)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }

        $validcat = $request->validate([
            'nomc' => 'required|string|max:20',
            'image' => 'required|image|max:255',
        ]);
        $chemin = $request->file('image')->store('img', 'public');
        Categorie::create([
            'nomc' => $validcat['nomc'],
            'image' => 'storage/' . $chemin,
        ]);

        return redirect()->route('categorie')->with(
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

    public function updatecat(Request $request)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }

        $validcat = $request->validate([
            'idc' => 'integer|exists:categories,idc',
            'nomc' => 'required|string|max:20',
            'image' => 'image||max:255',
        ]);

        $categorie = Categorie::findOrFail($validcat['idc']);

        // Modifier le nom
        $categorie->nomc = $validcat['nomc'];

        // Modifier l'image si une nouvelle image est envoyée
        if ($request->hasFile('image')) {
            $chemin = $request->file('image')->store('img', 'public');
            $categorie->image = 'storage/' . $chemin;
        }

        $categorie->save();

        return redirect()->route('categorie')->with(
            'success',
            'La catégorie a été modifiée avec succès.'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $idc)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }

        $deletcat = Categorie::findOrFail($idc);

        $deletcat->delete();

        return redirect()->back()->with('success', 'Catégorie supprimée avec succès');
    }
}
