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
            <h1>Modifier une catégorie</h1>
            <a href="{{ route('categorie') }}" class="btn-back">← Retour</a>
        </div>

        <form class="form-card" action="{{ route('categorie.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('patch')

            <div class="form-group">
                <label for="nomc">Nom de la catégorie</label>
                <input type="hidden" name="idc" value="{{ $catup->idc }}">
                {{-- Afficher toutes les erreurs --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Message de succès --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <input type="text" name="nomc" value="{{ $catup->nomc }}" required>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" accept="image/*">
                @error('image')
                    <div class="text-danger">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Enregistrer</button>
            </div>
        </form>
        <a href="{{ route('categorie') }}" class="btn-cancel">Annuler</a>

    </main>

</body>
