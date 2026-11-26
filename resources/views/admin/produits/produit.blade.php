<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/admin.js') }}"></script>
    <title>Produits — Admin</title>

</head>

<body>
    @include('admin.partials.nav')

    <!-- CONTENU -->
    <main class="container">
        <div class="page-head">
            <div>
                <h1>Gestion des produits</h1>
                <p>Ajouter, modifier ou supprimer un produit</p>
            </div>
            <a href="{{ route('ajouter') }}" class="btn btn-primary">
                + Ajouter un produit
            </a>
        </div>

        <form action="{{ route('produit.index') }}" method="GET">

            <div class="toolbar">

                {{-- Recherche par nom du produit --}}
                <input type="text" name="recherche" placeholder="Rechercher un produit..."
                    value="{{ request('recherche') }}" style="min-width:220px">

                {{-- Filtrer par catégorie --}}
                <select name="idc" style="min-width:180px">
                    <option value="">Toutes les catégories</option>

                    @foreach ($categories as $filtre)
                        <option value="{{ $filtre->idc }}" {{ request('idc') == $filtre->idc ? 'selected' : '' }}>
                            {{ $filtre->nomc }}
                        </option>
                    @endforeach
                </select>

                {{-- Filtrer par genre --}}
                <select name="genre" style="min-width:180px">
                    <option value="">Tous les genres</option>
                    <option value="Homme" {{ request('genre') == 'Homme' ? 'selected' : '' }}>Homme</option>
                    <option value="Femme" {{ request('genre') == 'Femme' ? 'selected' : '' }}>Femme</option>
                    <option value="Enfant" {{ request('genre') == 'Enfant' ? 'selected' : '' }}>Enfant</option>
                </select>

                <button type="submit">Filtrer</button>

                {{-- Réinitialiser les filtres --}}
                <a href="{{ route('produit.index') }}" class="btn btn-secondary">
                    Réinitialiser
                </a>
            </div>
        </form>
        <section class="section">

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom de produit</th>
                            <th>Genre</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($produits as $prod)
                            <tr>
                                <td>
                                    <div class="cat-thumb">
                                        <img src="{{ asset($prod->image) }}" alt="{{ $prod->nomp }}">
                                    </div>
                                </td>
                                <td>{{ $prod->nomp }}</td>
                                <td>{{ $prod->genre }}</td>
                                <td>{{ $prod->prix }} DH</td>
                                <td>{{ $prod->stock }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('modifier.index', ['idp' => $prod->idp]) }}"
                                            class="btn-warning btn-sm">Modifier</a>

                                        <form action="{{ route('produit.destroy', $prod->idp) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>

</html>
