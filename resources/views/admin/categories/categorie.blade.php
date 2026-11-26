<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/admin.js') }}"></script>
    <title>Catégories — Admin</title>

</head>

<body>

    @include('admin.partials.nav')

    <main class="container">
        <div class="page-head">
            <div>
                <h1>Gestion des catégories</h1>
                <p>Ajouter, modifier ou supprimer une catégorie</p>
            </div>
            <a href="{{ route('ajouter.index') }}" class="btn-add">
                <span>+</span> Ajouter une catégorie
            </a>
        </div>

        <section class="section">
            <div class="table-wrap">
                @foreach ($categories as $cat)
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Nombre de produits</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="catBody">
                            <tr>
                                <td>
                                    <div class="cat-thumb">
                                        <img src="{{ asset($cat->image) }}" alt="{{ $cat->nomc }}">
                                    </div>
                                </td>
                                <td>{{ $cat->nomc }}</td>
                                <td><span class="badge ok">{{ $cat->produits_count }} produits</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('categorie.affichier', $cat->idc) }}"
                                            class="btn-warning btn-sm">
                                            Modifier
                                        </a>
                                        <form action="{{ route('categorie.destroy', $cat->idc) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-danger btn-sm">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
            </div>
            @endforeach
        </section>
    </main>


</body>

</html>
