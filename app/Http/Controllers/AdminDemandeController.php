<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use App\Models\Demande;


class AdminDemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $linges = DB::table('linges')
            ->join('produits', 'linges.idp', '=', 'produits.idp')
            ->join('demandes', 'linges.idd', '=', 'demandes.idd')
            ->select(
                'demandes.idd',
                'produits.nomp',
                'produits.genre',
                'demandes.idd',
                'demandes.nomc',
                'demandes.adresse',
                'demandes.tele',
                'demandes.dated',
                'demandes.statut',
                'demandes.mtotal',
                'linges.prixu',
                'linges.taille',
                'linges.quantite'
            );

        $query = $linges;

        // Filtrer par téléphone
        if ($request->filled('tele')) {
            $query->where(
                'demandes.tele',
                'like',
                '%' . $request->tele . '%'
            );
        }

        // Filtrer par date
        if ($request->filled('date')) {
            $query->whereDate('demandes.dated', $request->date);
        }

        // Filtrer par statut
        if ($request->filled('statut')) {
            $query->where('demandes.statut', $request->statut);
        }

        // Afficher toutes les lignes correspondantes
        $linges = $query
            ->orderBy('demandes.dated', 'desc')
            ->get();

        return view('admin.demandes.demande', compact('linges'));
    }



    public function boot(): void
    {
        View::composer('admin.partials.nav', function ($view) {
            $countd = Demande::where('statut', 'en_attente')->count();

            $view->with('countd', $countd);
        });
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

    public function update(Request $request, int $idd)
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }
        $request->validate([
            'statut' => 'required|in:en_attente,confirmee,livree,refuser',
        ]);

        $demande = Demande::findOrFail($idd);

        $demande->update([
            'statut' => $request->statut,
        ]);

        return redirect()->route('demande.index')->with('success', 'Statut modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
