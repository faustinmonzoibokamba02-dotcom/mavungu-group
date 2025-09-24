@extends('layouts.frontends.business.frontend')
    @section('content')

        <!--? slider Area Start-->
        <div class="slider-area slider-area2 slider-height2 position-relative" data-background="{{asset('assets/img/hero/background_mf_02.jpg')}}">
            <div class="slider-active">
                <!-- Single Slider -->
                <div class="single-slider">
                    <div class="slider-cap-wrapper">
                        <div class="hero-caption">
                            <h1 data-animation="fadeInLeft" data-delay=".4s">Triciashopping</h1>
                            <!-- breadcrumb Start-->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                                    <li class="breadcrumb-item"><a href="#">Activités</a></li> 
                                    <li class="breadcrumb-item"><a href="#">Triciashopping</a></li> 
                                </ol>
                            </nav>
                        </div>

                        <!-- breadcrumb End -->
                        <div class="hero-img">
                            <img src="{{asset('assets/img/hero/h1_hero2.png')}}" alt=""  data-animation="fadeInRight" data-transition-duration="5s">
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- slider Area End-->
        <!--? Start Triciashopping Area -->
		<section class="sample-text-area">
			<div class="container box_1170">
				<h3 class="text-heading">TriciaShopping</h3>
				<p class="sample-text">
                <b>chez Triciashopping</b>, votre destination incontournable pour des produits de qualité et
                 des tendances en matière de mode et d'accessoires ! Triciashopping propose une vaste sélection de <i>vêtements,
                  de sacs, de produits de beauté, et bien plus encore, répondant aux besoins des consommateurs modernes</i>.
                   Nous allions qualité, élégance et commodité pour offrir à chaque client une expérience d'achat agréable et inspirante.
                    
				</p>
                <p class="sample-text">
                    Explorez notre “catalogue en ligne” pour découvrir les dernières tendances et profitez de nos offres exclusives,
                    pensés pour valoriser votre style et satisfaire vos envies.
                </p>
			</div>
		</section>
		<!-- End Triciashopping Area -->
        <!--? Services Area Start -->
        <section class="services-section section-padding30 fix">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-lg-10 col-md-12">
                        <!-- Section Tittle -->
                        <div class="section-tittle text-center mb-70">
                            <span>Nos produits de qualités chez Tricia Shopping</span>
                            <h3>
                                Triciashopping est la vitrine e-commerce de Groupe Mavungu, spécialisée dans la mode,
                                 les accessoires et les produits de beauté. Cette plateforme est conçue pour offrir aux clients
                                  une expérience de shopping en ligne fluide et sécurisée, avec un large choix de produits tendance,
                                   allant des vêtements aux cosmétiques.    
                            </h3>
                        </div> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="single-services single-services2 mb-30 section-over1 text-center">
                            <div class="services-img">
                                <img src="{{asset('assets/img/gallery/robe-mariage.jpg')}}" alt="">
                                <div class="services-caption">
                                    <h3><a href="#">Mode et Beauté</a></h3>
                                    <p>Des vêtements modernes et des produits <br>de beauté qui subliment votre style et votre bien-être.</p>
                                    <a href="https://triciashopping.com" class="btn btn3">Voir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-services single-services2 mb-30 section-over1 text-center">
                            <div class="services-img">
                                <img src="{{asset('assets/img/business/business_karibu_immo.jpg')}}" alt="">
                                <div class="services-caption">
                                    <h3><a href="#">Immobilier et Mobilier</a></h3>
                                        
                                    <p>Des solutions d'achat, de vente, et d'aménagement intérieur
                                            <br>pour faire de chaque espace un lieu exceptionnel.</p>
                                    <a href="#" class="btn btn3">Contactez-nous</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-services single-services2 mb-30 section-over1 text-center">
                            <div class="services-img">
                                <img src="{{asset('assets/img/business/business_safari.jpg')}}" alt="">
                                <div class="services-caption">
                                    <h3><a href="#">Agence de Voyages </a></h3>
                                    <p>Une agence de voyage pour des déplacements sans souci<br>sans souci.</p>
                                    <a href="#" class="btn btn3">Savoir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-services single-services2 mb-30 section-over1 text-center">
                            <div class="services-img">
                                <img src="{{asset('assets/img/gallery/tricia_sac_femme.png')}}" alt="">
                                <div class="services-caption">
                                    <h3><a href="#">Mode femme</a></h3>
                                    <p>The automated process starts as soon <br>as your clothes go into the machine.</p>
                                    <a href="https://triciashopping.com" class="btn btn3">triciashopping</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-services single-services2 mb-30 section-over1 text-center">
                            <div class="services-img">
                                <img src="{{asset('assets/img/gallery/karibu_immo_kin.png')}}" alt="">
                                <div class="services-caption">
                                    <h3><a href="#">Mobiliers & Immeubles</a></h3>
                                    <p>Des solutions pour l'achat, la vente et l'aménagement <br>intérieur, afin de transformer chaque espace.</p>
                                    <a href="#" class="btn btn3">Voir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-services single-services2 mb-30 section-over1 text-center">
                            <div class="services-img">
                                <img src="{{asset('assets/img/business/business_maximun.png')}}" alt="">
                                <div class="services-caption">
                                    <h3><a href="#">Impremerie </a></h3>
                                    <p>des services d’impression pour tous vos <br>besoins professionnels et personnels.</p>
                                    <a href="#" class="btn btn3">Make Appointment</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--Services Area End -->
        <!--? Want To work -->
        <section class="wantToWork-area section-bg2"  data-background="{{asset('assets/img/hero/section_bg01.jpg')}}">
            <div class="container">
                <div class="wants-wrapper w-padding2">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-7 col-lg-7 col-md-12">
                            <div class="wantToWork-caption wantToWork-caption2">
                                <h2>Savoir plus Triciashopping </h2>
                                <p>Nous sommes ravis de vous aider ! N'hésitez pas à nous contacter pour toute question</p>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="https://triciashopping.com" class="btn w-btn wantToWork-btn mr-20" target="_blank">Consulter Triciashopping</a>
                            <a href="#" class="btn2 w-btn wantToWork-btn"><i class="fas fa-phone"></i> +243998032689</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Want To work End -->
    @endsection