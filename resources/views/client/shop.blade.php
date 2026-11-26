@include('client.partials.header')

<body>
    @include('client.partials.nav')

    <!-- Modal -->
    <div class="modal fade bg-white" id="templatemo_search" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="w-100 pt-1 mb-5 text-right">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="get" class="modal-content modal-body border-0 p-0">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" id="inputModalSearch" name="q"
                        placeholder="Search ..." />
                    <button type="submit" class="input-group-text bg-success text-light">
                        <i class="fa fa-fw fa-search text-white"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Start Content -->
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-3">
                <h1 class="h2 pb-4">Categories</h1>
                <ul class="list-unstyled templatemo-accordion">
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                            Genre
                            <i class="fa fa-fw fa-chevron-circle-down mt-1"></i>
                        </a>
                        <ul class="collapse show list-unstyled pl-3">
                            <li>
                                <a class="text-decoration-none"
                                    href="{{ request()->route('idc')
                                        ? route('shop.index', ['idc' => request()->route('idc'), 'genre' => 'Homme'])
                                        : route('shop.index', ['genre' => 'Homme']) }}">
                                    Homme
                                </a>
                            </li>

                            <li>
                                <a class="text-decoration-none"
                                    href="{{ request()->route('idc')
                                        ? route('shop.index', ['idc' => request()->route('idc'), 'genre' => 'Femme'])
                                        : route('shop.index', ['genre' => 'Femme']) }}">
                                    Femme
                                </a>
                            </li>

                            <li>
                                <a class="text-decoration-none"
                                    href="{{ request()->route('idc')
                                        ? route('shop.index', ['idc' => request()->route('idc'), 'genre' => 'Enfant'])
                                        : route('shop.index', ['genre' => 'Enfant']) }}">
                                    Enfant
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                            Catégorie
                            <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                        </a>

                        <ul id="collapseTwo" class="collapse list-unstyled pl-3">
                            @foreach ($categorie as $flt)
                                <li>
                                    <a class="text-decoration-none"
                                        href="{{ route('shop.index', array_filter(['idc' => $flt->idc, 'genre' => request('genre')])) }}">
                                        {{ $flt->nomc }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                    </li>
                </ul>
            </div>
            <div class="col-lg-9">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-inline shop-top-menu pb-3 pt-1">
                            <li class="list-inline-item">
                                <a class="h3 text-dark text-decoration-none mr-3"
                                    href="{{ route('shop.index') }}">All</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    @foreach ($produits as $produit)
                        <div class="col-md-4">
                            <div class="card mb-4 product-wap rounded-0">
                                <div class="card rounded-0">
                                    <img style=" width: 100%;
    height: 300px;
    object-fit: contain;
    border: 1px solid #ddd;
    padding: 5px;
    box-sizing: border-box;"
                                         src="{{ asset($produit->image) }}" />
                                    <div
                                        class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                        <ul class="list-unstyled">
                                            <li>
                                                <a class="btn btn-success text-white mt-2"
                                                    href="{{ route('shop.show', $produit->idp) }}"><i
                                                        class="far fa-eye"></i></a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <a href="{{ route('shop.show', $produit->idp) }}" class="h3 text-decoration-none">{{ $produit->nomp }}</a>
                                    <ul class="w-100 list-unstyled d-flex justify-content-between mb-0">
                                        <li>{{ $produit->taillep }}</li>
                                        <li class="pt-2">
                                            <span
                                                class="product-color-dot color-dot-red float-left rounded-circle ml-1"></span>
                                            <span
                                                class="product-color-dot color-dot-blue float-left rounded-circle ml-1"></span>
                                            <span
                                                class="product-color-dot color-dot-black float-left rounded-circle ml-1"></span>
                                            <span
                                                class="product-color-dot color-dot-light float-left rounded-circle ml-1"></span>
                                            <span
                                                class="product-color-dot color-dot-green float-left rounded-circle ml-1"></span>
                                        </li>
                                    </ul>
                                    <p class="text-center mb-0">{{ $produit->prix }} DH </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div div="row">
                    <div class="d-flex justify-content-center mt-4">
                        {{ $produits->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('client.partials.footer')

</body>

</html>
