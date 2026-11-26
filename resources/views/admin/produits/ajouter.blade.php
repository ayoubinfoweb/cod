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
    <main class="main">
        <div class="page-head">
            <h1>Ajouter un produit</h1>
            <a href="{{ route('produit.index') }}" class="btn-back">← Retour</a>
        </div>

        <form class="form-card" action="{{ route('produit.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="nomp">Nom du produit</label>
                    <input type="text" name="nomp" placeholder="Ex : Robe d'été" required>
                </div>
                <div class="form-group">
                    <label for="idc">Catégorie</label>
                    <select id="idc" name="idc" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($categories as $option)
                            <option value="{{ $option->idc }}">{{ $option->nomc }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" rows="4">
    Chemise rouge élégante pour homme, couleur rouge
    Tailles: S, M, L, XL, XXL.
    Matière: coton et polyester.
    Coupe moderne.
    Manches longues.
    Style casual et élégant.
    Entretien : lavage à 30 °C.</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="prix">Prix (DH)</label>
                    <input type="number" step="0.01" min="0" id="prix" name="prix" required>
                </div>
                <div class="form-group">
                    <label for="idc">Genre</label>
                    <select name="genre" required>
                        <option value="">-- Choisir --</option>
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                        <option value="Enfant">Enfant</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" min="0"name="stock" value="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="image">Image principale</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label for="image1">Image 2</label>
                    <input type="file" id="image1" name="image1" accept="image/*">
                </div>
                <div class="form-group">
                    <label for="image2">Image 3</label>
                    <input type="file" id="image2" name="image2" accept="image/*">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Enregistrer</button>
                <a href="{{ route('produit.index') }}" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </main>
</body>
