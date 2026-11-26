<?php

use App\Http\Controllers\AdminCategorieController;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\AdminDemandeController;
use App\Http\Controllers\AdminProduitController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\DemandeController;

Route::get('/about', function () {
    return view('client.about');
})->name('about');

Route::get('/login', function () {
    return view('admin.login');
})->name('admin.login');



Route::get('/singup', function () {
    return view('singup');
});


//pour client:

Route::get('/', [CategorieController::class, 'index'])
    ->name('Homme');
Route::get('shop/{idc?}', [ProduitController::class, 'index'])
    ->name('shop.index');
Route::get('shop-single/{idp}', [ProduitController::class, 'show'])
    ->name('shop.show');
Route::post('demande', [DemandeController::class, 'store'])
    ->name('demande.store');

//pour admin:

//1 produit.

Route::get('/dashbord', [DashbordController::class, 'index'])
    ->name('dashbord.index');
//ajouter un produit       
Route::get('produit/ajouter', [AdminProduitController::class, 'option'])
    ->name('ajouter');
Route::post('produit/ajouter', [AdminProduitController::class, 'store'])
    ->name('produit.store');
//affichier tout les produit avec filtrer.
Route::get('produit/{idc?}', [AdminProduitController::class, 'index'])
    ->name('produit.index');
//modifier un produit.
Route::get('produit/modifier/{idp}', [AdminProduitController::class, 'optionUpdate'])
    ->name('modifier.index');
Route::patch('produit/modifier', [AdminProduitController::class, 'update'])
    ->name('modifier.update');
// suprimer un produit.
Route::delete('produit/suprimer/{idp}', [AdminProduitController::class, 'destroy'])
    ->name('produit.destroy');

//2 categorie.

// page categorie.
Route::get('/categorie', [AdminCategorieController::class, 'index'])
    ->name('categorie');
// ajouter un categorie. 
Route::get('categorie/ajouter', function () {
    return view('admin.categories.ajouter');
})->name('ajouter.index');
Route::post('categorie/ajouter', [AdminCategorieController::class, 'storecat'])
    ->name('categorie.store');
// modifier un categorie.    
Route::patch('categorie/update', [AdminCategorieController::class, 'updatecat'])
    ->name('categorie.update');
Route::get('categorie/update/{idc}', [AdminCategorieController::class, 'indexupd'])
    ->name('categorie.affichier');
// supprimer un categorie.     
Route::delete('categorie/suprimer/{idc}', [AdminCategorieController::class, 'destroy'])
    ->name('categorie.destroy');

//3 demandes.

//affichier tout les demandes
Route::get('demande', [AdminDemandeController::class, 'index'])
    ->name('demande.index');
// count les statut en attent     
Route::get('demande/nav', [AdminDemandeController::class, 'navindex'])
    ->name('nav.index');
//modifier la statut    
Route::patch('statut/update/{idd}', [AdminDemandeController::class, 'update'])
    ->name('demande.update');

//login et logout pour admin
Route::post('/singup', [admincontroller::class, 'singup'])
    ->name('admin.singup');

Route::post('/login', [admincontroller::class, 'login'])
    ->name('admin.login');

Route::get('/update/{id}', [admincontroller::class, 'show'])
    ->name('admin.show');
Route::patch('/update', [admincontroller::class, 'update'])
    ->name('admin.update');
Route::get('/logout', [admincontroller::class, 'logout'])
    ->name('admin.logout');
