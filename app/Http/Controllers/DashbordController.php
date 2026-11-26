<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DashbordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!session()->has('id')) {
            return redirect()->route('admin.login');
        }

        // Counts
        $totalProduits   = DB::table('produits')->count();
        $totalCategories = DB::table('categories')->count();   // change to 'catégories' if that is the real table name

        $demandes = DB::table('demandes');
        $totalDemande = $demandes->count();
        $DemandeEn_attent = $demandes
            ->where('statut', 'en_attente')
            ->count();

        // Orders delivered (column 'statut' = 'livree', adapt to your value)
        $commandesLivrees = DB::table('demandes')
            ->where('statut', 'livree')
            ->count();

        // Total amount of delivered orders (column 'prix' in demandes)
        $totalPrixLivrees = DB::table('demandes')
            ->where('statut', 'livree')
            ->sum('mtotal');

        // Products with stock = 0
        $produitsStockZero = DB::table('produits')
            ->where('stock', 0)
            ->count();

        $topProduits = DB::table('linges')
            ->join('produits', 'produits.idp', '=', 'linges.idp')
            ->join('demandes', 'demandes.idd', '=', 'linges.idd')
            ->where('demandes.statut', 'livree')
            ->select(
                'produits.idp',
                'produits.nomp',
                'produits.genre',
                DB::raw('SUM(linges.quantite) as total_vendu')
            )
            ->groupBy('produits.idp', 'produits.nomp')
            ->orderByDesc('total_vendu')
            ->limit(5)
            ->get();
        // All products with stock < 5
        $produitsStockBas = DB::table('produits')
            ->join('categories', 'categories.idc', '=', 'produits.idc')
            ->select(
                'categories.nomc',
                'produits.nomp',
                'produits.stock'

            )
            ->where('produits.stock', '<', 5)
            ->orderBy('stock')
            ->get();

        return view(
            'admin.dashbord',
            compact(
                'DemandeEn_attent',
                'totalDemande',
                'totalProduits',
                'totalCategories',
                'commandesLivrees',
                'totalPrixLivrees',
                'produitsStockZero',
                'topProduits',
                'produitsStockBas'

            )
        );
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
