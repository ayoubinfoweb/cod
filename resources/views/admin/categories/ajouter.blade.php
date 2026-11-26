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
    <main class="main">
        <div class="page-head">
            <h1>Ajouter une catégorie</h1>
            <a href="{{ route('categorie') }}" class="btn-back">← Retour</a>
        </div>

        <form class="form-card" action="{{ route('categorie.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="nomc">Nom de la catégorie</label>
                <input type="text"  name="nomc" placeholder="Ex : Robes" required>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <input type="file"  name="image" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Enregistrer</button>
                <a href="{{ route('categorie') }}" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </main>

</body>
