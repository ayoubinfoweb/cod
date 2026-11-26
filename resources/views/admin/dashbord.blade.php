<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/admin.js') }}"></script>
    <title>Statistiques — Admin</title>
</head>

<body>
    @extends('admin.layouts.app')

    @section('content')

        <!-- ============ CONTENU ============ -->
        <main class="container">

            <div class="page-head">
                <div>
                    <h1>Tableau de bord</h1>
                    <p>Vue d'ensemble de votre boutique</p>
                </div>
                <div class="date" id="today"></div>
            </div>

            <div class="cards">
                <div class="card">
                    <div class="card-head">
                        <h3>Produits</h3>
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M20 7l-8-4-8 4 8 4 8-4z" />
                                <path d="M4 7v10l8 4 8-4V7" />
                            </svg></div>
                    </div>
                    <div class="value">{{ $totalProduits }}</div>
                    <div class="hint">dans {{ $totalCategories }} catégories</div>
                </div>

                <div class="card purple">
                    <div class="card-head">
                        <h3>Catégories</h3>
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                <rect x="3" y="14" width="7" height="7" rx="1" />
                                <rect x="14" y="14" width="7" height="7" rx="1" />
                            </svg></div>
                    </div>
                    <div class="value">{{ $totalCategories }}</div>
                    <div class="hint">catégories actives</div>
                </div>

                <div class="card orange">
                    <div class="card-head">
                        <h3>En attente</h3>
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg></div>
                    </div>
                    <div class="value">{{ $DemandeEn_attent }}</div>
                    <div class="hint">à traiter</div>
                </div>

                <div class="card green">
                    <div class="card-head">
                        <h3>Livrées</h3>
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M9 11l3 3L22 4" />
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                            </svg></div>
                    </div>
                    <div class="value">{{ $commandesLivrees }}</div>
                    <div class="hint">sur {{ $totalDemande }} demandes</div>
                </div>

                <div class="card green">
                    <div class="card-head">
                        <h3>Chiffre d'affaires</h3>
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M12 1v22" />
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg></div>
                    </div>
                    <div class="value"> {{ $totalPrixLivrees }} </div>
                    <div class="hint">DH — commandes livrées</div>
                </div>

                <div class="card red">
                    <div class="card-head">
                        <h3>Rupture</h3>
                        <div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M12 9v4" />
                                <path d="M12 17h.01" />
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                            </svg></div>
                    </div>
                    <div class="value">{{ $produitsStockZero }}</div>
                    <div class="hint">produits à réapprovisionner</div>
                </div>
            </div>

            <section class="section">
                <div class="section-head">
                    <h2>Top 5 des produits vendus</h2>
                    <span class="tag">Quantités cumulées</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Produit</th>
                                <th>Genre</th>
                                <th>Ventes</th>
                                <th>Part</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topProduits as $topProduit)
                                <tr>
                                    <td><span class="rank"></span></td>
                                    <td>{{ $topProduit->nomp }}</td>
                                    <td>{{ $topProduit->genre }}</td>
                                    <td>{{ $topProduit->total_vendu }}</td>
                                    <td>
                                        <div class="progress"><span style="width:100%"></span></div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="section">
                <div class="section-head">
                    <h2>Produits en stock faible (&lt; 5)</h2>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Catégorie</th>
                                <th>Stock</th>
                                <th>État</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($produitsStockBas as $bas)
                                <tr>
                                    <td>{{ $bas->nomp }}</td>
                                    <td>{{ $bas->nomc }}</td>
                                    <td>{{ $bas->stock }}</td>
                                    <td><span class="badge bad"></span></td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </body>

    </html>
