@extends('client.layouts.app')

@section('content')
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

    <!-- Start Banner Hero -->
    <div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="2"></li>
        </ol>

        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="{{ asset('img/banner_img_01.jpg') }}"
                                alt="Collection de vêtements" />
                        </div>

                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-success">
                                    <b>Découvrez</b> nos boutique
                                </h1>
                                <h3 class="h2">Un style qui vous ressemble</h3>
                                <p>
                                    Explorez notre collection de vêtements tendance.
                                    Découvrez nos articles et trouvez le style qui
                                    correspond à vos envies.
                                </p>
                                <a href=" {{ route('shop.index') }}" class="btn btn-success">
                                    Découvrir nos produits
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="{{ asset('img/banner_img_02.jpg') }}" alt="Choix des vêtements" />
                        </div>

                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left">
                                <h1 class="h1">
                                    Choisissez votre <span class="text-success">style</span>
                                </h1>
                                <h3 class="h2">Taille et quantité</h3>
                                <p>
                                    Sélectionnez le produit qui vous plaît,
                                    choisissez votre taille et indiquez la quantité
                                    souhaitée avant de commander.
                                </p>
                                <a href="{{ route('shop.index')}}" class="btn btn-success">
                                    Voir la boutique
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="{{ asset('img/banner_img_03.jpg') }}" alt="Commande et livraison" />
                        </div>

                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left">
                                <h1 class="h1">
                                    Commandez en <span class="text-success">toute simplicité</span>
                                </h1>
                                <h3 class="h2">Paiement à la livraison</h3>
                                <p>
                                    Remplissez vos informations de livraison.
                                    Nous vous contacterons pour confirmer votre
                                    commande. Payez à la réception de votre colis.
                                </p>
                                <a href="{{ route('shop.index') }}" class="btn btn-success"> 
                                    Commander maintenant
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-zay-hero-carousel"
            role="button" data-bs-slide="prev">
            <i class="fas fa-chevron-left"></i>
        </a>
        <a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-zay-hero-carousel"
            role="button" data-bs-slide="next">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>
    <!-- End Banner Hero -->

    <!-- Start Categories of The Month -->
    <section class="container py-5">
        <div class="row text-center pt-3">

            <div class="col-lg-6 m-auto">
                <h1 class="h1">Nos catégories</h1>
                <p>
                    Choisissez vos produits par catégorie.
                </p>
            </div>
        </div>

        <div class="row">
            @foreach ($categories as $cat)
                <div class="col-12 col-md-4 p-5 mt-3">
                    <a href="#"><img src="{{ asset($cat->image) }}" class="rounded-circle img-fluid border" /></a>
                    <h5 class="text-center mt-3 mb-3">{{ $cat->nomc }}</h5>
                    <p class="text-center"><a href="{{ route('shop.index', $cat->idc) }}" class="btn btn-success">Go
                            Shop</a></p>
                </div>
            @endforeach
        </div>
    </section>
    <!-- End Categories of The Month -->
@endsection
