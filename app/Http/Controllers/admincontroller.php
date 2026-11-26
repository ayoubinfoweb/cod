<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;


class admincontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Afficher la page signup
    public function index() {}

    // Traitement de connexion
    public function login(Request $request)
    {
        // Validation
        $request->validate([
            'user' => 'required',
            'mdp' => 'required'
        ]);

        // Recherche de l'administrateur
        $admin = Admin::where('user', $request->user)->first();

        // Vérifier si admin existe et si le mot de passe est correct
        if ($admin && Hash::check($request->mdp, $admin->mdp)) {

            // Création de session
            session([
                'id' => $admin->id,
            ]);

            return redirect()->route('dashbord.index');
        }

        return back()->withErrors([
            'login' => 'Nom utilisateur ou mot de passe incorrect.'
        ])->withInput($request->only('user'));
    }

    // Déconnexion
    public function logout()
    {
        session()->forget(['id']);

        return redirect()->route('admin.login');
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
    public function singup(Request $request)
    {
        Admin::create([
            'user' => $request->user,
            'mdp' => Hash::make($request->mdp)
        ]);

        return redirect()->route('admin.login');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $admin = Admin::findOrFail($id);

        return view('admin.update', compact('admin'));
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
        $admin = Admin::findOrFail($request->id);

        $admin->user = $request->user;

        if ($request->filled('mdp')) {
            $admin->mdp = Hash::make($request->mdp);
        }

        $admin->save();

        return redirect()->route('admin.login');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
