<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/admin.js') }}"></script>
    <title>Demandes — Admin</title>
</head>

<body>

    @include('admin.partials.nav')



    <main class="container">
        <div class="page-head">
            <div>
                <h1>Gestion des demandes</h1>
                <p>Filtrer, changer le statut ou supprimer une demande</p>
            </div>
        </div>

        <form action="{{ route('demande.index') }}" method="GET">

            <div class="toolbar">
                <input type="text" name="tele" placeholder="Téléphone du client..." value="{{ request('tele') }}"
                    style="min-width:200px">

                <input type="date" name="date" value="{{ request('date') }}">

                <select name="statut">
                    <option value="">Tous les statuts</option>

                    <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>
                        en_attente
                    </option>

                    <option value="confirmee" {{ request('statut') == 'confirmee' ? 'selected' : '' }}>
                        Confirmée
                    </option>

                    <option value="livree" {{ request('statut') == 'livree' ? 'selected' : '' }}>
                        Livrée
                    </option>

                    <option value="refuser" {{ request('statut') == 'refuser' ? 'selected' : '' }}>
                        refuser
                    </option>

                </select>

                <button type="submit">Filtrer</button>

                <a href="{{ route('demande.index') }}" class="btn-gray">
                    Réinitialiser
                </a>

            </div>
        </form>

        <section class="section">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>adresse</th>
                            <th>Téléphone</th>
                            <th>Date</th>
                            <th>Produits et taille</th>
                            <th>Total</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    @foreach ($linges as $linge)
                        <tbody>
                            <tr>
                                <td><strong>{{ $linge->nomc }}</strong></td>
                                <td>{{ $linge->adresse }}</td>
                                <td>{{ $linge->tele }}</td>
                                <td>{{ $linge->dated }}</td>
                                <td class="produits-list">
                                    {{ $linge->nomp }} ({{ $linge->quantite }} × {{ $linge->prixu }} DH)<br>
                                    taille : {{ $linge->taille }}
                                </td>
                                <td class="total">{{ $linge->mtotal }} DH</td>
                                <td>
                                    <form action="{{ route('demande.update', $linge->idd) }}" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="idd" value="{{ $linge->idd }}">
                                        <div class="statut attent">{{ $linge->statut }}</div>
                                        <select name="statut">
                                            <option value="en_attente"> en_attente</option>
                                            <option value="confirmee">Confirmée</option>
                                            <option value="livree">Livrée</option>
                                            <option value="refuser">refuser</option>
                                        </select>
                                        <button type="submit">modifier</button>
                                    </form>
                                </td>
                            </tr>

                        </tbody>
                    @endforeach
                </table>
            </div>
        </section>
    </main>
</body>

</html>
