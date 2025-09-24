<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>mavungu-group | Bienvenue</title>
        <meta name="description" content="">
        <link rel="manifest" href="site.webmanifest">
        <link rel="shortcut icon" type="image/x-icon" href="{{asset('assets/img/favicon_mf.png')}}">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /* ! tailwindcss v3.4.1 | MIT License | https://tailwindcss.com */*,::after,::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}::after,::before{--tw-content:''}:host,html{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}body{margin:0;line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,pre,samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}small{font-size:80%}sub,sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}button,input,optgroup,select,textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;color:inherit;margin:0;padding:0}button,select{text-transform:none}[type=button],[type=reset],[type=submit],button{-webkit-appearance:button;background-color:transparent;background-image:none}:-moz-focusring{outline:auto}:-moz-ui-invalid{box-shadow:none}progress{vertical-align:baseline}::-webkit-inner-spin-button,::-webkit-outer-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}summary{display:list-item}blockquote,dd,dl,figure,h1,h2,h3,h4,h5,h6,hr,p,pre{margin:0}fieldset{margin:0;padding:0}legend{padding:0}menu,ol,ul{list-style:none;margin:0;padding:0}dialog{padding:0}textarea{resize:vertical}input::placeholder,textarea::placeholder{opacity:1;color:#9ca3af}[role=button],button{cursor:pointer}:disabled{cursor:default}audio,canvas,embed,iframe,img,object,svg,video{display:block;vertical-align:middle}img,video{max-width:100%;height:auto}[hidden]{display:none}*, ::before, ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }.absolute{position:absolute}.relative{position:relative}.-left-20{left:-5rem}.top-0{top:0px}.-bottom-16{bottom:-4rem}.-left-16{left:-4rem}.-mx-3{margin-left:-0.75rem;margin-right:-0.75rem}.mt-4{margin-top:1rem}.mt-6{margin-top:1.5rem}.flex{display:flex}.grid{display:grid}.hidden{display:none}.aspect-video{aspect-ratio:16 / 9}.size-12{width:3rem;height:3rem}.size-5{width:1.25rem;height:1.25rem}.size-6{width:1.5rem;height:1.5rem}.h-12{height:3rem}.h-40{height:10rem}.h-full{height:100%}.min-h-screen{min-height:100vh}.w-full{width:100%}.w-\[calc\(100\%\+8rem\)\]{width:calc(100% + 8rem)}.w-auto{width:auto}.max-w-\[877px\]{max-width:877px}.max-w-2xl{max-width:42rem}.flex-1{flex:1 1 0%}.shrink-0{flex-shrink:0}.grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.flex-col{flex-direction:column}.items-start{align-items:flex-start}.items-center{align-items:center}.items-stretch{align-items:stretch}.justify-end{justify-content:flex-end}.justify-center{justify-content:center}.gap-2{gap:0.5rem}.gap-4{gap:1rem}.gap-6{gap:1.5rem}.self-center{align-self:center}.overflow-hidden{overflow:hidden}.rounded-\[10px\]{border-radius:10px}.rounded-full{border-radius:9999px}.rounded-lg{border-radius:0.5rem}.rounded-md{border-radius:0.375rem}.rounded-sm{border-radius:0.125rem}.bg-\[\#FF2D20\]\/10{background-color:rgb(255 45 32 / 0.1)}.bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity))}.bg-gradient-to-b{background-image:linear-gradient(to bottom, var(--tw-gradient-stops))}.from-transparent{--tw-gradient-from:transparent var(--tw-gradient-from-position);--tw-gradient-to:rgb(0 0 0 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.via-white{--tw-gradient-to:rgb(255 255 255 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #fff var(--tw-gradient-via-position), var(--tw-gradient-to)}.to-white{--tw-gradient-to:#fff var(--tw-gradient-to-position)}.stroke-\[\#FF2D20\]{stroke:#FF2D20}.object-cover{object-fit:cover}.object-top{object-position:top}.p-6{padding:1.5rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.py-10{padding-top:2.5rem;padding-bottom:2.5rem}.px-3{padding-left:0.75rem;padding-right:0.75rem}.py-16{padding-top:4rem;padding-bottom:4rem}.py-2{padding-top:0.5rem;padding-bottom:0.5rem}.pt-3{padding-top:0.75rem}.text-center{text-align:center}.font-sans{font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji}.text-sm{font-size:0.875rem;line-height:1.25rem}.text-sm\/relaxed{font-size:0.875rem;line-height:1.625}.text-xl{font-size:1.25rem;line-height:1.75rem}.font-semibold{font-weight:600}.text-black{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.underline{-webkit-text-decoration-line:underline;text-decoration-line:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.shadow-\[0px_14px_34px_0px_rgba\(0\2c 0\2c 0\2c 0\.08\)\]{--tw-shadow:0px 14px 34px 0px rgba(0,0,0,0.08);--tw-shadow-colored:0px 14px 34px 0px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.ring-1{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.ring-transparent{--tw-ring-color:transparent}.ring-white\/\[0\.05\]{--tw-ring-color:rgb(255 255 255 / 0.05)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.06\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.06));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.25\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.25));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.duration-300{transition-duration:300ms}.selection\:bg-\[\#FF2D20\] *::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.selection\:bg-\[\#FF2D20\]::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.hover\:text-black:hover{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.hover\:text-black\/70:hover{color:rgb(0 0 0 / 0.7)}.hover\:ring-black\/20:hover{--tw-ring-color:rgb(0 0 0 / 0.2)}.focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.focus-visible\:ring-1:focus-visible{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}@media (min-width: 640px){.sm\:size-16{width:4rem;height:4rem}.sm\:size-6{width:1.5rem;height:1.5rem}.sm\:pt-5{padding-top:1.25rem}}@media (min-width: 768px){.md\:row-span-3{grid-row:span 3 / span 3}}@media (min-width: 1024px){.lg\:col-start-2{grid-column-start:2}.lg\:h-16{height:4rem}.lg\:max-w-7xl{max-width:80rem}.lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.lg\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.lg\:flex-col{flex-direction:column}.lg\:items-end{align-items:flex-end}.lg\:justify-center{justify-content:center}.lg\:gap-8{gap:2rem}.lg\:p-10{padding:2.5rem}.lg\:pb-10{padding-bottom:2.5rem}.lg\:pt-0{padding-top:0px}.lg\:text-\[\#FF2D20\]{--tw-text-opacity:1;color:rgb(255 45 32 / var(--tw-text-opacity))}}@media (prefers-color-scheme: dark){.dark\:block{display:block}.dark\:hidden{display:none}.dark\:bg-black{--tw-bg-opacity:1;background-color:rgb(0 0 0 / var(--tw-bg-opacity))}.dark\:bg-zinc-900{--tw-bg-opacity:1;background-color:rgb(24 24 27 / var(--tw-bg-opacity))}.dark\:via-zinc-900{--tw-gradient-to:rgb(24 24 27 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #18181b var(--tw-gradient-via-position), var(--tw-gradient-to)}.dark\:to-zinc-900{--tw-gradient-to:#18181b var(--tw-gradient-to-position)}.dark\:text-white\/50{color:rgb(255 255 255 / 0.5)}.dark\:text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:text-white\/70{color:rgb(255 255 255 / 0.7)}.dark\:ring-zinc-800{--tw-ring-opacity:1;--tw-ring-color:rgb(39 39 42 / var(--tw-ring-opacity))}.dark\:hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:hover\:text-white\/70:hover{color:rgb(255 255 255 / 0.7)}.dark\:hover\:text-white\/80:hover{color:rgb(255 255 255 / 0.8)}.dark\:hover\:ring-zinc-700:hover{--tw-ring-opacity:1;--tw-ring-color:rgb(63 63 70 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-white:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 255 255 / var(--tw-ring-opacity))}}
            </style>
        @endif
         <!-- CSS here -->
        <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/owl.carousel.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/slicknav.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/flaticon.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/progressbar_barfiller.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/gijgo.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/animated-headline.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/fontawesome-all.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/themify-icons.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/slick.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/nice-select.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    </head>

    <body>
        <!-- ? Preloader Start -->
        <div id="preloader-active">
            <div class="preloader d-flex align-items-center justify-content-center">
                <div class="preloader-inner position-relative">
                    <div class="preloader-circle"></div>
                    <div class="preloader-img pere-text">
                        <img src="{{asset('assets/img/logo/loder_mf.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div> 
        <!-- Preloader Start-->
        <header>
            <!-- Header Start -->
            @include('layouts.inc.headers.header-welcome')
            <!-- Header End -->

        </header>
        <main>
            <!--? slider Area Start-->
            <div class="slider-area  slider-height position-relative" data-background="{{asset('assets/img/hero/caritative_mf_bg.png')}}">
                <div class="slider-active">
                    <!-- Single Slider -->
                    <div class="single-slider">
                        <div class="slider-cap-wrapper">
                            <div class="hero-caption">
                                <span>Groupe Mavungu</span>
                                <h1 data-animation="fadeInLeft" >Ensemble pour un avenir meilleur</h1>
                                <p data-animation="fadeInLeft" data-delay=".6s">
                                Groupe Mavungu : Un Monde de Qualité, de Style et de Confort
                                </p>
                                <p data-animation="fadeInLeft" data-delay=".6s">
                                Découvrez notre engagement à offrir des produits et services qui enrichissent votre quotidien,
                                 de la mode à l'immobilier, en passant par les voyages et l’impression.
                                </p>
                                <p data-animation="fadeInLeft" data-delay=".6s">
                                    Rejoignez-nous dans notre mission pour transformer des vies et bâtir un monde plus viviable
                                     et solidaire.
                                </p>
                                <!-- Hero Btn -->
                                <a href="{{route('contacts.index')}}" class="btn"  data-animation="fadeInLeft" data-delay=".9s" >Contactez-nous</a>
                            </div>
                            <div class="hero-img">
                                <img src="{{asset('assets/img/hero/caritative_mf.png')}}" alt=""  data-animation="fadeInRight" data-transition-duration="5s">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Video icon -->
                <div class="video-icon" >
                    <a class="popup-video btn-icon" href="https://youtube.com/shorts/CcKGDtdI2SI?si=G8zL1oc_Uq7_6uVc"><i class="fas fa-play"></i></a>
                </div>
            </div>
            <!-- slider Area End-->
             <!--? Team Ara Start -->
            <section class="team-area section-padding40">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="cl-xl-7 col-lg-8 col-md-10">
                            <!-- Section Tittle -->
                            <div class="section-tittle text-center mb-2">
                                <!-- <span>Experts</span> -->
                                <h2>Nos Activités</h2>
                            </div> 
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-5">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/business/business-triciashopping.png')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="https://triciashopping.com" target="_blank"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-facebook-f" target="_blank"></i></a></li>
                                            <li><a href="https://youtube.com/shorts/CcKGDtdI2SI?si=JsIp0_8On9q45lDO" target="_blank"><i class="fab fa-youtube"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram" target="_blank"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">TRICIASHOPPING</a></h3>
                                    <p>Senior business consultant</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-5">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/business/business_karibu_immo.jpg')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="https://triciashopping.com" target="_blank"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-youtube" target="_blank"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">KARIBU IMMO</a></h3>
                                    <p>Senior business consultant</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-5">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/business/business_safari.jpg')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="https://triciashopping.com" target="_blank"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-youtube" target="_blank"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">Safari Agence</a></h3>
                                    <p>votre Agence de voyage</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-5">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/business/business_maximun.png')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="https://triciashopping.com" target="_blank"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="https://youtube.com/shorts/CcKGDtdI2SI?si=JsIp0_8On9q45lDO" target="_blank"><i class="fab fa-youtube"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">MAXIMUM PRINT</a></h3>
                                    <p>Votre Service d'imprimerie</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section>
            <!-- Team Ara End -->

            <!--? Services Area Start -->
            <section class="services-section section-padding30 fix">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-10 col-lg-10 col-md-12">
                            <!-- Section Tittle -->
                            <div class="section-tittle text-center mb-70">
                                <span>En savoir plus sur le Groupe</span>
                                <h3>Créée pour servir des secteurs clés de la vie moderne, Groupe Mavungu est une entreprise multidimensionnelle axée sur l'excellence et l'authenticité. </h3>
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
                                        <a href="{{route('contacts.index')}}" class="btn btn3">Contactez-nous</a>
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
            <!--! About Area Start 01 -->
            <section class="about-area fix">
                <!--Right Contents  -->
                <div class="about-img">
                    
                </div>
                <!-- left Contents -->
                <div class="about-details">
                    <div class="right-caption">
                        <!-- Section Tittle -->
                        <div class="section-tittle mb-10">
                            <h4>Groupe Mavungu, <br>Une Signature de Qualité et de Confiance</h4>
                        </div>
                        <div class="about-more">
                            <p>Groupe Mavungu, c'est bien plus qu'une entreprise : c'est un groupe de confiance dédié à fournir
                                 des solutions haut de gamme et adaptées à vos besoins. Que vous recherchiez des vêtements tendance,
                                  des produits de beauté, des biens immobiliers, du mobilier de qualité, ou même des services de voyage
                                   et d’impression, nous sommes à vos côtés pour vous offrir une expérience unique et de haute qualité.
                                    
                            </p>
                            <p class="pera-bottom">
                                Nos produits et services sont soigneusement sélectionnés pour répondre aux exigences de nos clients,
                                avec un souci constant de l'excellence et de l’innovation.
                            </p>
                            <div class="footer-tittles">
                                <p>Directrice des communications, Groupe mavungu</p>
                                <h2>Patricia Mavungu</h2>
                            </div>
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
                            <h2>Pourquoi nous faire confiance ?</h2>
                        </div> 
                        <!-- collapse-wrapper -->
                        <div class="collapse-wrapper">
                            <div class="accordion" id="accordionExample">
                                <!-- single-one -->
                                <div class="card">
                                    <div class="card-header" id="headingTwo">
                                        <h2 class="mb-0">
                                            <a href="#" class="btn-link collapsed"  data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Qualité Assurée</a>
                                        </h2>
                                    </div>
                                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                                        <div class="card-body">
                                        Tous nos produits et services répondent aux normes de qualité les plus strictes.                              
                                        </div>
                                    </div>
                                </div>
                                <!-- single-two -->
                                <div class="card">
                                    <div class="card-header" id="headingOne">
                                        <h2 class="mb-0">
                                            <a href="#" class="btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Diversité des Offres</a>
                                        </h2>
                                    </div>
                                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                        <div class="card-body">
                                            Un éventail de solutions adaptées aux besoins du quotidien, de la mode, l'immobilier, 
                                            organaser votre voyage, service de l'impremerie.
                                        </div>
                                    </div>
                                </div>
                                <!-- single-three -->
                                <div class="card">
                                    <div class="card-header" id="headingThree">
                                        <h2 class="mb-0">
                                            <a href="#" class="btn-link collapsed"  data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Équipe Dédiée</a>
                                        </h2>
                                    </div>
                                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                                        <div class="card-body">
                                            Nos experts dans chaque domaine sont là pour vous conseiller et vous accompagner.
                                        </div>
                                    </div>
                                </div>
                                <!-- single-four -->
                                <div class="card">
                                    <div class="card-header" id="headingfouree">
                                        <h2 class="mb-0">
                                            <a href="#" class="btn-link collapsed" data-toggle="collapse" data-target="#collapseFoure" aria-expanded="false" aria-controls="collapseFoure">Engagement Durable</a>
                                        </h2>
                                    </div>
                                    <div id="collapseFoure" class="collapse" aria-labelledby="headingfouree" data-parent="#accordionExample">
                                        <div class="card-body">
                                            Nos pratiques commerciales respectent des standards éthiques, pour un impact positif à long terme.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Right Contents  -->
                <div class="about-img2">
                    <div class="info-man2">
                        <div class="head-cap2">
                            <img src="{{asset('assets/img/icon/quality.svg')}}" alt="">
                            <h3>900+</h3>
                        </div>
                        <p>Chaque domaine est soutenu par une équipe passionnée<br>par une équipe passionnée.</p>
                    </div>
                    <div class="info-man2 info-man3">
                        <div class="head-cap2">
                            <img src="{{asset('assets/img/icon/heart.svg')}}" alt="">
                            <h3>95%</h3>
                        </div>
                        <p>avec un souci constant <br>de l'excellence.</p>
                    </div>
                </div>
            </div>
            <!-- About Area End-->
            <!--? Testimonial Area Start -->
            <section class="testimonial-area testimonial-padding fix" data-background="{{asset('assets/img/hero/section_bg03.jpg')}}">
                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class=" col-lg-9">
                            <div class="about-caption">
                                <!-- Testimonial Start -->
                                <div class="h1-testimonial-active dot-style">
                                    <!-- Single Testimonial -->
                                    <div class="single-testimonial position-relative">
                                        <div class="testimonial-caption">
                                            <img src="{{asset('assets/img/icon/quotes-sign.png')}}" alt="" class="quotes-sign">
                                            <p>
                                            Très satisfait de mon achat, le produit est très utile et de grande qualité.
                                             J'apprécie beaucoup vos produits et leur excellente qualité, ainsi que la livraison fiable. Merci
                                            </p>
                                        </div>
                                        <!-- founder -->
                                        <div class="testimonial-founder d-flex align-items-center">
                                            <div class="founder-img">
                                                <img src="{{asset('assets/img/icon/avatar.jpg')}}" alt="">
                                            </div>
                                            <div class="founder-text">
                                                <span>Fiston Boso</span>
                                                <p>Marketeur et consultant</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Single Testimonial -->
                                    <div class="single-testimonial position-relative">
                                        <div class="testimonial-caption">
                                            <img src="assets/img/icon/quotes-sign.png" alt="" class="quotes-sign">
                                            <p>
                                            Très heureux, produit est très serviable et de qualités. J'aime vos produits, 
                                            la très bonne qualité et livraison sûr. Merci.
                                            </p>
                                        </div>
                                        <!-- founder -->
                                        <div class="testimonial-founder d-flex align-items-center">
                                            <div class="founder-img">
                                                <img src="{{asset('assets/img/icon/avatar.jpg')}}" alt="">
                                            </div>
                                            <div class="founder-text">
                                                <span>Emmanuel la Star</span>
                                                <p>journaliste Internaute</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial End -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--? Testimonial Area End -->
            <!-- Home Blog Start -->
            <section class="home-blog section-padding40 fix">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="cl-xl-7 col-lg-8 col-md-10">
                            <!-- Section Tittle -->
                            <div class="section-tittle text-center mb-70">
                                <span>actualités et evenements</span>
                                <h2>Découvrez les dernières histoires, recherches et actualités du groupe.</h2>
                            </div> 
                        </div>
                    </div>
                    <div class="blog-active">
                        <!-- Single -->
                        <div class="single-blogs">
                            <div class="blog-img">
                                <img src="{{asset('assets/img/gallery/blogs1.png')}}" alt="">
                            </div>
                            <div class="blogs-cap">
                                <h5><a href="#">Journée Portes Ouvertes</a></h5>
                                <p>Nous avons organisé une journée portes ouvertes dans notre agence immobilière, permettant aux visiteurs de découvrir nos nouvelles propriétés.</p>
                            </div>
                            <div class="stickers">
                                <span>Kinshasa</span>
                            </div>
                        </div>
                        <!-- Single -->
                        <div class="single-blogs">
                            <div class="blog-img">
                                <img src="{{ asset('assets/img/gallery/tricia_robe_mariage.jpg')}}" alt="">
                            </div>
                            <div class="blogs-cap">
                                <h5><a href="#">Un Grand Succès chez tricia</a></h5>
                                <p>Nous avons récemment célébré le lancement de notre nouvelle collection de vêtements de qualités</p>
                            </div>
                            <div class="stickers">
                                <span>Kinshasa</span>
                            </div>
                        </div>
                        <!-- Single -->
                        <div class="single-blogs">
                            <div class="blog-img">
                                <img src="{{asset('assets/img/gallery/safari_agence.png')}}" alt="">
                            </div>
                            <div class="blogs-cap">
                                <h5><a href="#">Voyage Solidaire avec Safari</a></h5>
                                <p>Nous avons organisé un voyage solidaire qui a permis à nos clients de découvrir des destinations incroyables</p>
                            </div>
                            <div class="stickers">
                                <span>Kinshasa</span>
                            </div>
                        </div>
                        <!-- Single -->
                        <div class="single-blogs">
                            <div class="blog-img">
                                <img src="assets/img/gallery/karibu_immo_decore.png" alt="">
                            </div>
                            <div class="blogs-cap">
                                <h5><a href="#">Atelier Décoration</a></h5>
                                <p>Notre récent atelier sur le mobilier et la décoration a attiré de nombreux passionnés.</p>
                            </div>
                            <div class="stickers">
                                <span>Urban</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Home Blog End -->
            <!--? Office environment  Start-->
            <section class="office-environments section-bg2 section-padding40"  data-background="{{asset('assets/img/gallery/section_bg02.png')}}">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 col-lg-8">
                            <div class="office-pera">
                                <div class="section-tittle">
                                    <h2 class="mb-10">le Meilleur <br>de Votre Vie</h2>
                                    <p>La mission du groupe Mavungu est d'offrir des solutions complètes,
                                         fiables et inspirantes pour répondre à toutes vos attentes.
                                          Nous nous engageons à créer une gamme variée de services et de produits, 
                                          incluant des vêtements, des articles de beauté, ainsi que des solutions en immobilier et en voyage,
                                           tout en veillant à la qualité et à la satisfaction de nos clients.
                                    </p>

                                    <p>
                                        Notre objectif est d'enrichir la vie de nos clients en leur proposant
                                        des solutions adaptées, fiables et toujours en phase avec les dernières tendances.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Office environment  End-->
            <!--? Team Ara Start -->
            <section class="team-area section-padding40">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="cl-xl-7 col-lg-8 col-md-10">
                            <!-- Section Tittle -->
                            <div class="section-tittle text-center mb-70">
                                <span>Nos produits et Services</span>
                                <h2>Une Signature de Qualité et de Confiance</h2>
                            </div> 
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-30">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/gallery/safari_voyage_customer.png')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="#"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">Safari Agence</a></h3>
                                    <p>facilité votre voyage</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-30">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/gallery/tricia_ketch_unisexe.png')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="#"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">Tricia shopping</a></h3>
                                    <p>de chaussures de qualités</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-30">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/gallery/karibu_immo_kin.png')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="https://triciashopping.com"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">Karibu Immo</a></h3>
                                    <p>ventes immobilières</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="single-team mb-30">
                                <div class="team-img">
                                    <img src="{{asset('assets/img/gallery/tricia_sac_femme.png')}}" alt="">
                                    <div class="team-social">
                                        <ul>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fas fa-globe"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="team-caption">
                                    <h3><a href="#">Tricia shopping</a></h3>
                                    <p>Les sacs de marque</p>
                                </div>
                                <!-- Blog Social -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Team Ara End -->
            <!--? Want To work -->
            <section class="wantToWork-area section-bg2"  data-background="{{asset('assets/img/hero/section_bg01.jpg')}}">
                <div class="container">
                    <div class="wants-wrapper w-padding2">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-xl-7 col-lg-7 col-md-12">
                                <div class="wantToWork-caption wantToWork-caption2">
                                    <h2>Consulter notre Service pour savoir plus </h2>
                                    <p>Nous sommes ravis de vous aider ! N'hésitez pas à nous contacter pour toute question</p>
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
        </main>
        <!-- Footer Section Begin -->
            @include('layouts.inc.footers.footer')
        <!-- Footer Section End -->

        <!-- Scroll Up -->
        <div id="back-top" >
            <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
        </div>

        <!-- JS here -->

        <script src="{{asset('assets/js/vendor/modernizr-3.5.0.min.js')}}"></script>
        <!-- Jquery, Popper, Bootstrap -->
        <script src="{{asset('assets/js/vendor/jquery-1.12.4.min.js')}}"></script>
        <script src="{{asset('assets/js/popper.min.js')}}"></script>
        <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
        <!-- Jquery Mobile Menu -->
        <script src="{{asset('assets/js/jquery.slicknav.min.js')}}"></script>

        <!-- Jquery Slick , Owl-Carousel Plugins -->
        <script src="{{asset('assets/js/owl.carousel.min.js')}}"></script>
        <script src="{{asset('assets/js/slick.min.js')}}"></script>
        <!-- One Page, Animated-HeadLin -->
        <script src="{{asset('assets/js/wow.min.js')}}"></script>
        <script src="{{asset('assets/js/animated.headline.js')}}"></script>
        <script src="{{asset('assets/js/jquery.magnific-popup.js')}}"></script>

        <!-- Date Picker -->
        <script src="{{asset('assets/js/gijgo.min.js')}}"></script>
        <!-- Nice-select, sticky -->
        <script src="{{asset('assets/js/jquery.nice-select.min.js')}}"></script>
        <script src="{{asset('assets/js/jquery.sticky.js')}}"></script>
        <!-- Progress -->
        <script src="{{asset('assets/js/jquery.barfiller.js')}}"></script>

        <!-- counter , waypoint,Hover Direction -->
        <script src="{{asset('assets/js/jquery.counterup.min.js')}}"></script>
        <script src="{{asset('assets/js/waypoints.min.js')}}"></script>
        <script src="{{asset('assets/js/jquery.countdown.min.js')}}"></script>
        <script src="{{asset('assets/js/hover-direction-snake.min.js')}}"></script>

        <!-- contact js -->
        <script src="{{asset('assets/js/contact.js')}}"></script>
        <script src="{{asset('assets/js/jquery.form.js')}}"></script>
        <script src="{{asset('assets/js/jquery.validate.min.js')}}"></script>
        <script src="{{asset('assets/js/mail-script.js')}}"></script>
        <script src="{{asset('assets/js/jquery.ajaxchimp.min.js')}}"></script>

        <!-- Jquery Plugins, main Jquery -->	
        <script src="{{asset('assets/js/plugins.js')}}"></script>
        <script src="{{asset('assets/js/main.js')}}"></script>
    </body>
</html>
