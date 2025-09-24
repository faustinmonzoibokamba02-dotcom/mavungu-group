@extends('layouts.frontends.investor.frontend')
    @section('content')

        <!--? slider Area Start-->
        <div class="slider-area slider-area2 slider-height2 position-relative" data-background="{{asset('assets/img/hero/background_mf_02.jpg')}}">
            <div class="slider-active">
                <!-- Single Slider -->
                <div class="single-slider">
                    <div class="slider-cap-wrapper">
                        <div class="hero-caption">
                            <h1 data-animation="fadeInLeft" data-delay=".4s">Investisseur</h1>
                            <!-- breadcrumb Start-->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                                     
                                    <li class="breadcrumb-item"><a href="#">Investisseur</a></li> 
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
         <!--? Start investor-network Area -->
		<section class="sample-text-area">
			<div class="container box_1170">
				<h3 class="text-heading">Rejoignez Notre Réseau d'Investisseurs</h3>
				<p class="sample-text">
                <b>Rejoindre le Groupe Mavungu en tant qu’investisseur, </b>
                 <i>c’est soutenir un projet ambitieux et durable,</i>
                  
                  prêt à répondre aux défis actuels. En devenant partenaire, vous aurez accès à des rapports réguliers,
                   des opportunités de collaboration, et des événements exclusifs pour suivre de près notre évolution et nos succès.
                    Nous sommes impatients de partager notre succès avec ceux qui croient en notre mission et en notre vision.     
				</p>
                <p class="sample-text">
                    Notre mission est de garantir à nos clients un voyage agréable et sans stress,
                      en prenant en charge tous les aspects de leur déplacement, de l’itinéraire à l'hébergement.
                </p>
			</div>
		</section>
		<!-- End investor-network Area -->
        <!--! About Area Start 01 -->
        <section class="about-area fix">
            <!--Right Contents  -->
            <div class="about-img-investor" >
                
            </div>
            <!-- left Contents -->
            <div class="about-details">
                <div class="right-caption">
                    <!-- Section Tittle -->
                    <div class="section-tittle mb-10">
                        <h4>Pourquoi Investir <br> dans le Groupe Mavungu ?</h4>
                    </div>
                    <div class="about-more">
                        <p>
                            Groupe Mavungu est un ensemble d'entreprises diversifiées, chacune offrant des produits et services
                             de qualité dans des secteurs porteurs : la mode, l'immobilier, le voyage, et l'impression. 
                             Notre groupe se distingue par sa capacité à s’adapter aux besoins du marché, à innover, et à fournir
                              une expérience client unique et fiable. 
                        </p>
                        <p class="pera-bottom">
                            En investissant dans le Groupe Mavungu, 
                            vous soutenez des initiatives solides avec un potentiel de rentabilité important et une vision durable. 
                        </p>
                       
                    </div>
                </div>
            </div>
        </section>
        <!-- About Area End-->
        <!--! About Area Start 02-->
        <div class="about-area2">
            <!-- left Contents -->
            <div class="about-details2">
                <div class="right-caption2">
                    <!-- Section Tittle -->
                    <div class="section-tittle mb-50">
                        <h2>Nous opérons dans quatre domaines stratégiques en plein essor : </h2>
                    </div> 
                    <!-- collapse-wrapper -->
                    <div class="collapse-wrapper">
                        <div class="accordion" id="accordionExample">
                            <!-- single-one -->
                            <div class="card">
                                <div class="card-header" id="headingTwo">
                                    <h2 class="mb-0">
                                        <a href="#" class="btn-link collapsed"  data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Triciashopping : </a>
                                    </h2>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                                    <div class="card-body">
                                        e-commerce de mode et beauté, captant la demande croissante pour les achats en ligne.                             
                                    </div>
                                </div>
                            </div>
                            <!-- single-two -->
                            <div class="card">
                                <div class="card-header" id="headingOne">
                                    <h2 class="mb-0">
                                        <a href="#" class="btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Karibu Immo :</a>
                                    </h2>
                                </div>
                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                    <div class="card-body">
                                        un secteur immobilier attractif et profitable, offrant des solutions de gestion,
                                         de vente, et de location de biens.
                                    </div>
                                </div>
                            </div>
                            <!-- single-three -->
                            <div class="card">
                                <div class="card-header" id="headingThree">
                                    <h2 class="mb-0">
                                        <a href="#" class="btn-link collapsed"  data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Safari Agence : </a>
                                    </h2>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                                    <div class="card-body">
                                        services de voyages en forte demande, avec des offres adaptées
                                         pour les particuliers et les entreprises.
                                    </div>
                                </div>
                            </div>
                            <!-- single-four -->
                            <div class="card">
                                <div class="card-header" id="headingfouree">
                                    <h2 class="mb-0">
                                        <a href="#" class="btn-link collapsed" data-toggle="collapse" data-target="#collapseFoure" aria-expanded="false" aria-controls="collapseFoure">Maximum Print : </a>
                                    </h2>
                                </div>
                                <div id="collapseFoure" class="collapse" aria-labelledby="headingfouree" data-parent="#accordionExample">
                                    <div class="card-body">
                                        un service d’impression flexible et performant pour des besoins variés,
                                         de l’impression de masse à la personnalisation.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Right Contents  -->
            <div class="about-img2-investor">
                <!-- <div class="info-man2">
                    <div class="head-cap2">
                        <img src="{{asset('assets/img/icon/quality.svg')}}" alt="">
                        <h3>900+</h3>
                    </div>
                    <p>Chaque domaine est soutenu par une équipe passionnée<br>par une équipe passionnée.</p>
                </div> -->
                <!-- <div class="info-man2 info-man3">
                    <div class="head-cap2">
                        <img src="{{asset('assets/img/icon/heart.svg')}}" alt="">
                        <h3>95%</h3>
                    </div>
                    <p>avec un souci constant <br>de l'excellence.</p>
                </div> -->
            </div>
        </div>
        <!-- About Area End-->
        <!--? Want To work -->
        <section class="wantToWork-area section-bg2"  data-background="{{asset('assets/img/hero/section_bg01.jpg')}}">
            <div class="container">
                <div class="wants-wrapper w-padding2">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-7 col-lg-7 col-md-12">
                            <div class="wantToWork-caption wantToWork-caption2">
                                <h2>Partanariat avec groupe mavungu </h2>
                                <p>Nos secteurs offrent chacun un potentiel de croissance significatif et
                                     permettent au Groupe Mavungu de maintenir une stabilité financière diversifiée.
                                </p>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="{{route('contacts.index')}}" class="btn w-btn wantToWork-btn mr-20">Contactez-nous</a>
                            <a href="#" class="btn2 w-btn wantToWork-btn"><i class="fas fa-phone"></i> +243998032689</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Want To work End -->
         <!--? Start investor Area -->
		<section class="sample-text-area">
			<div class="container box_1170">
				<h3 class="text-heading"> Nos Objectifs à Long Terme</h3>
				<p class="sample-text">
                    <b>Groupe Mavungu se concentre sur une expansion continue, avec des stratégies qui allient innovation,
                         efficacité et expansion géographique. Nos objectifs incluent : 
                    </b>
				</p>
                <p class="sample-text">
                    <b>1.</b> Renforcer notre position sur le marché national et explorer de nouveaux marchés régionaux.</br>
                    <b>2.</b> Développer des technologies et plateformes numériques pour offrir une expérience client enrichie.</br>
                    <b>3.</b> Élargir notre portefeuille de produits et services, en ligne avec les besoins émergents des consommateurs.</br>
                     En nous appuyant sur une équipe compétente et une vision stratégique, nous créons une valeur ajoutée pour nos partenaires 
                     et nos investisseurs.
				</p>

                <h3 class="text-heading"> Performances Financières</h3>
				<p class="sample-text">
                    <b>Les performances financières </b>de Groupe Mavungu témoignent de la solidité et de la gestion rigoureuse de nos opérations.
                    <i>Nous mettons en avant notre croissance constante,
                     avec des chiffres clés et des rapports financiers annuels disponibles pour les investisseurs.</i>
                     Nos projections financières montrent une rentabilité accrue dans chacun de nos secteurs,
                      soutenue par une gestion proactive des coûts et des investissements stratégiques 
                      dans des secteurs en croissance.
    
				</p>
                <h3 class="text-heading"> Engagement envers la Durabilité</h3>
				<p class="sample-text">
                    <b>Notre groupe s'engage à mener ses activités de manière responsable et durable.</b>
                    
                    <i>
                        Nous développons des pratiques éthiques, en minimisant notre impact environnemental et 
                        en soutenant les communautés locales.
                    </i>
                     
                       De l’approvisionnement responsable pour Triciashopping aux projets 
                      de rénovation et de durabilité dans le secteur immobilier, nous créons un modèle d'entreprise qui allie 
                      rentabilité et responsabilité.
    
				</p>
			</div>
		</section>
		<!-- End investor Area -->
    @endsection