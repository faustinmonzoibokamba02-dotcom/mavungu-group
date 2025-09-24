<!-- Header Start -->
<div class="header-area header_area">
    <div class="main-header">
        <div class="header-bottom  header-sticky">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <!-- Logo -->
                    <div class="col-xl-2 col-lg-2 col-md-1">
                        <div class="logo">
                            <a href="{{ url('/')}}"><img src="{{asset('assets/img/logo/logo_mf_01.png')}}" alt=""></a>
                        </div>
                    </div>
                <div class="col-xl-10 col-lg-10 col-md-8">
                    <div class="header-left  d-flex f-right align-items-center">
                        <!-- Main-menu -->
                        <div class="main-menu f-right d-none d-lg-block">
                            <nav> 
                                <ul id="navigation">                                                                                                                                     
                                    <li><a href="{{ url('/')}}">Accueil</a></li>
                                    <li><a href="#">Nos Activités</a>
                                        <ul class="submenu">
                                            <li><a href="{{route('business.triciashopping.index')}}">TriciaShopping</a></li>
                                            <li><a href="{{route('business.karibuImmo.index')}}">Karibu Immo</a></li>
                                            <li><a href="{{route('business.safariAgence.index')}}">Safari Agence</a></li>
                                            <li><a href="#">Maximum Print</a></li>
                                        </ul>
                                
                                    </li>
                                    <li><a href="{{route('investisseur.index')}}">Investisseurs</a></li>
                                    <li><a href="#">Projet</a></li>
                                    <li><a href="#">Fondation Mavungu</a></li>
                                    
                                    <li><a href="{{route('contacts.index')}}">Contact</a></li>
                                </ul>
                            </nav>
                        </div>
                       
                    </div>
                </div>             
                <!-- Mobile Menu -->
                <div class="col-12">
                    <div class="mobile_menu d-block d-lg-none"></div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
<!-- Header End -->