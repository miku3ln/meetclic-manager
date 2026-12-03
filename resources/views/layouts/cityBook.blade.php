<!DOCTYPE HTML>
<html
    <?php echo $pageSectionsConfig['contactTop']['language']['view'] ? ' lang="' . $dataManagerPage['languageHeader']['language'] . '"   xml:lang="' . $dataManagerPage['languageHeader']['language'] . '"' : '' ?>>
<head id="template__web-head">
    <?php
    $nameRoute = Route::currentRouteName();
    $type = request()->query('type');
    $resourcePathServer = env('APP_IS_SERVER') ? "public/" : '';
    $themePath = $resourcePathServer . 'templates/cityBookHtml/';
    ?>
        <!--=============== basic  ===============-->
    @include('layouts.partials.headMeta')
    @include('layouts.cityBook.typeHtml.styles')

    <style id="custom-project">
        .header-user-name {
            font-size: 8px;
            background: #445ef2 !important;

        }
        @media (max-width: 767px) {
            .header-user-menu {
                left: 98px !important;
                top: 47px!important;
            }
        }
        .manager-language:hover .dropdown-menu-translator {
            z-index: 58;
        }
        .dropdown-menu-translator {
            left: 34px;
        }
    </style>
    <style id="main-colors">
        /* =========================================================
      PULLKAY (MeetClic) - Bootstrap 3.3.5 UI/UX
      Palette:
      azulClic: #4C4CFF
      amarilloVital: #FFCC00
      blanco: #FFFFFF
      grisOscuro: #2C2C2C
      moradoSuave: #5C5CFF
      ========================================================= */

        :root {
            --mc-azulClic: #4C4CFF;
            --mc-amarilloVital: #FFCC00;
            --mc-blanco: #FFFFFF;
            --mc-grisOscuro: #2C2C2C;
            --mc-moradoSuave: #5C5CFF;

            --mc-border: rgba(44, 44, 44, 0.12);
            --mc-muted: rgba(44, 44, 44, 0.68);
            --mc-soft-bg: rgba(76, 76, 255, 0.06);
            --mc-shadow: 0 8px 20px rgba(44, 44, 44, 0.08);
            --mc-radius: 14px;


            --mc-success: #2ECC71; /* principal */
            --mc-success-soft: #E9F9F0; /* fondo */
            --mc-success-border: #27AE60;

            --mc-info: #5C7CFA;
            --mc-info-soft: #EEF2FF;
            --mc-info-border: #4C63D2;

            --mc-warning: #F4B400;
            --mc-warning-soft: #FFF6D8;
            --mc-warning-border: #D39E00;


            --mc-danger: #E5533D;
            --mc-danger-soft: #FDECEA;
            --mc-danger-border: #C0392B;
        }

        .badge__view-points--success {
            background-color: var(--mc-success-soft);
            color: var(--mc-success);
            border: 1px solid var(--mc-success-border);
        }

        .badge__view-points--info {
            background-color: var(--mc-info-soft);
            color: var(--mc-info);
            border: 1px solid var(--mc-info-border);
        }

        .badge__view-points--warning {
            background-color: var(--mc-warning-soft);
            color: var(--mc-warning);
            border: 1px solid var(--mc-warning-border);
        }

        .badge__view-points--danger {
            background-color: var(--mc-danger-soft);
            color: var(--mc-danger);
            border: 1px solid var(--mc-danger-border);
        }

        .badge__view-points {
            font-size: 15px !important;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            line-height: 1;
        }

        span.statistic-item-title {
            font-size: 17px;
            color: #ffffff;
        }

        legend.legend--section {
            color: var(--mc-azulClic) !important;
            font-size: 18px;
            text-align: left;

            padding-bottom: 16px;
        }

        .inline-data {
            display: inline;
        }

        h1.title-main {
            color: var(--mc-azulClic) !important;
            text-align: left;
            margin-left: 8%;
            margin-bottom: 2%;
        }
    </style>
    <style>
        li.menu-top__li-points span {
            margin-left: 4%;
        }

        li.menu-top__li-points {
            text-align: left;
        }

        /* 🌐 Extra Grande (Pantallas grandes de escritorio, TVs) */
        @media only screen and (min-width: 1441px) {
            /* Estilos para 2K, monitores grandes */
        }

        /* 🖥️ Desktop grande */
        @media only screen and (min-width: 1201px) and (max-width: 1440px) {
            /* Escritorios grandes */
        }

        /* 💻 Desktop / Laptop estándar */
        @media only screen and (min-width: 992px) and (max-width: 1200px) {
            /* Laptops y tablets en horizontal */
        }

        /* 📲 Tablet (modo horizontal o landscape) */
        @media only screen and (min-width: 768px) and (max-width: 991px) {
            /* Tablets grandes */
        }

        /* 📱 Tablet (modo vertical) / Móviles grandes */
        @media only screen and (min-width: 541px) and (max-width: 767px) {
            /* Teléfonos grandes (iPhone Plus, Pixel XL) */
        }

        /* 📱 Mobile (estándar) */
        @media only screen and (max-width: 540px) {
            /* Móviles normales (iPhone, Samsung S) */
            /* header MENU*/
            .show-reg-form--login {
                top: 63px;
                margin-left: 121px;
            }

            .nav-button-wrap--menu-mobiles {
                top: 45px !important;
                margin-right: -109px !important;
            }
        }

        /* 📱 Mobile pequeño (muy reducidos) */
        @media only screen and (max-width: 375px) {
            /* Teléfonos muy pequeños */
        }


        .img-fluid {
            max-width: 100%;
            height: auto;
        }

        .not-view {
            display: none;
        }

        footer.main-footer.dark-footer {
            padding: 0px;
            background: #24324f;
        }

        span.title-logo {
            font-size: 31px;
            color: #4db7fe;
            font-weight: 800;
        }

        span.title-logo i {
            color: #ffff;
            animation: pulse 5s infinite;
        }

        @keyframes pulse {

            0% {
                color: #ffffff6b;
            }

            100% {
                color: #ffff;
            }
        }

        .about-widget {
            text-align: left;
        }

        span.title-logo-footer {
            font-size: 18px;
            color: #4db7fe;
            font-weight: 800;
        }

        span.title-logo-footer i {
            color: #ffff;
            animation: pulse 5s infinite;
        }

        .header-search-input-item input {

            font-size: 9.3px;
        }

        .content-name-business {
            font-size: 30px;
            font-weight: 500;
            color: #fff;
        }

        .menusb a.act-link {
            color: #FACC39 !important;
        }

        .menusb li a i {
            color: #445EF2 !important;
        }

        .menusb a.back:before {
            color: #445EF2 !important;
        }

        .logo-holder {
            float: left;
            position: relative;
            top: 20px !important;
            height: 81px !important;
        }

        .card-listing .geodir-category-location a.map-item:before {
            content: '  {{__('gamification.on_the_map')}}' !important;

        }

        img#img-loading {
            position: absolute;
            width: 45px;
            top: 46%;
            left: 49%;
        }
    </style>
    <style>
        @media (max-width: 767.98px) {
            .main-menu .menusb ul {

                width: 275px !important;
            }
        }

        a {

            text-decoration: none ;
        }
    </style>

    <style id="shop-grid-state-style">

        /* ==========================================
           ROW AND CELL
        ========================================== */

        .shop-grid-state-row {

            display: block !important;

            position: relative;

            grid-column: 1 / -1;

            flex: 0 0 100%;

            width: 100% !important;
            max-width: 100% !important;

            height: auto !important;

            margin: 0 !important;
            padding: 0 !important;

            border: 0 !important;

            background: transparent !important;

            box-shadow: none !important;

            float: none !important;

        }

        .shop-grid-state-cell {

            display: block !important;

            width: 100% !important;
            max-width: 100% !important;

            height: auto !important;

            margin: 0 !important;
            padding: 0 !important;

            border: 0 !important;

            background: transparent !important;

            text-align: center !important;

            white-space: normal !important;

            float: none !important;

        }


        /* ==========================================
           BASE COMPONENT
        ========================================== */

        .shop-grid-state {

            --sgs-primary: var(--mc-azulClic, #4455e9);
            --sgs-yellow: var(--mc-amarilloVital, #ffcc00);

            --sgs-text: #151644;
            --sgs-muted: #64748b;
            --sgs-surface: #ffffff;
            --sgs-background: #eef2ff;

            --sgs-visual-size: 105px;
            --sgs-logo-size: 70px;
            --sgs-min-height: 300px;

            position: relative;

            display: flex !important;

            flex-direction: column;

            align-items: center;
            justify-content: center;

            gap: 16px;

            width: 100% !important;

            min-height: var(--sgs-min-height);

            padding: 28px 16px;

            margin: 0 auto;

            box-sizing: border-box;

            text-align: center !important;

            font-family: inherit;

            float: none !important;

        }


        /* ==========================================
           VISUAL CONTAINER
        ========================================== */

        .shop-grid-state__visual {

            position: relative;

            display: flex;

            align-items: center;
            justify-content: center;

            width: var(--sgs-visual-size);
            height: var(--sgs-visual-size);

            flex-shrink: 0;

        }


        /* ==========================================
           EMPTY STATE ILLUSTRATION
        ========================================== */

        .shop-grid-state__illustration {

            position: relative;

            display: flex;

            align-items: center;
            justify-content: center;

            width: 100%;
            height: 100%;

            border-radius: 50%;

            background: var(--sgs-background);

            color: var(--sgs-primary);

        }

        .shop-grid-state__illustration > .bi-bag {

            font-size: 52px;

            line-height: 1;

            color: var(--sgs-primary);

        }


        /* ==========================================
           VISUAL BADGE
        ========================================== */

        .shop-grid-state__visual-badge {

            position: absolute;

            right: -3px;
            bottom: -3px;

            display: flex;

            align-items: center;
            justify-content: center;

            width: 42px;
            height: 42px;

            box-sizing: border-box;

            border: 4px solid #ffffff;

            border-radius: 50%;

            background: var(--sgs-yellow);

            color: var(--sgs-primary);

        }

        .shop-grid-state__visual-badge > .bi-search {

            font-size: 19px;

            line-height: 1;

        }


        /* ==========================================
           DECORATIVE ELEMENTS
        ========================================== */

        .shop-grid-state__spark {

            position: absolute;

            display: block;

            border-radius: 50%;

            background: var(--sgs-yellow);

        }

        .shop-grid-state__spark--one {

            top: 5px;
            right: 8px;

            width: 10px;
            height: 10px;

        }

        .shop-grid-state__spark--two {

            left: -3px;
            bottom: 20px;

            width: 7px;
            height: 7px;

            opacity: .75;

        }


        /* ==========================================
           CONTENT
        ========================================== */

        .shop-grid-state__content {

            display: flex !important;

            flex-direction: column;

            align-items: center;
            justify-content: center;

            gap: 8px;

            width: 100%;
            max-width: 340px;

            margin: 0 auto !important;

            padding: 0 !important;

            text-align: center !important;

            float: none !important;

        }


        /* ==========================================
           TITLE
        ========================================== */

        .shop-grid-state__title {

            display: block !important;

            width: 100% !important;

            margin: 0 !important;
            padding: 0 !important;

            color: var(--sgs-text) !important;

            font-family: inherit;

            font-size: 19px !important;
            font-weight: 800 !important;

            line-height: 1.35 !important;

            text-align: center !important;

            text-transform: none !important;

            float: none !important;

        }


        /* ==========================================
           DESCRIPTION
        ========================================== */

        .shop-grid-state__description {

            display: block !important;

            width: 100% !important;

            max-width: 290px;

            margin: 0 auto !important;
            padding: 0 !important;

            color: var(--sgs-muted) !important;

            font-family: inherit;

            font-size: 13px !important;
            font-weight: 400;

            line-height: 1.6 !important;

            text-align: center !important;

            white-space: normal !important;

            float: none !important;

        }


        /* ==========================================
           ACTIONS
        ========================================== */

        .shop-grid-state__actions {

            display: flex;

            align-items: center;
            justify-content: center;

            width: 100%;

            margin: 0;
            padding: 0;

        }

        .shop-grid-state__button {

            display: inline-flex !important;

            align-items: center;
            justify-content: center;

            gap: 8px;

            min-height: 44px;

            max-width: 100%;

            padding: 12px 20px !important;

            margin: 0 !important;

            border: 0 !important;

            border-radius: 11px;

            background: var(--sgs-primary) !important;

            color: #ffffff !important;

            font-family: inherit;

            font-size: 13px !important;
            font-weight: 700;

            line-height: 1.3;

            text-align: center;

            cursor: pointer;

            float: none !important;

            touch-action: manipulation;

            box-shadow: 0 4px 12px rgba(68, 85, 233, .15);

            transition:
                transform .2s ease,
                filter .2s ease;

        }

        .shop-grid-state__button > .bi-arrow-clockwise {

            font-size: 17px;

            color: inherit;

            pointer-events: none;

        }

        .shop-grid-state__button:active {

            transform: scale(.97);

        }

        .shop-grid-state__button:focus-visible {

            outline: 2px solid var(--sgs-primary);

            outline-offset: 3px;

        }


        /* ==========================================
           LOADING SPINNER
        ========================================== */

        .shop-grid-state__spinner {

            position: absolute;

            inset: 0;

            box-sizing: border-box;

            border: 4px solid #e8eaff;

            border-top-color: var(--sgs-primary);
            border-bottom-color: var(--sgs-yellow);

            border-radius: 50%;

            animation:
                shop-grid-state-spin
                1.3s
                linear
                infinite;

        }


        /* ==========================================
           LOADING LOGO
        ========================================== */

        .shop-grid-state__logo {

            position: relative;

            display: block;

            width: var(--sgs-logo-size);
            height: var(--sgs-logo-size);

            object-fit: contain;

            animation:
                shop-grid-state-pulse
                2s
                ease-in-out
                infinite;

        }


        /* ==========================================
           LOADING DOTS
        ========================================== */

        .shop-grid-state__dots {

            display: flex;

            align-items: center;
            justify-content: center;

            gap: 7px;

            min-height: 12px;

        }

        .shop-grid-state__dot {

            display: block;

            width: 8px;
            height: 8px;

            border-radius: 50%;

            background: var(--sgs-primary);

            animation:
                shop-grid-state-bounce
                1.2s
                ease-in-out
                infinite;

        }

        .shop-grid-state__dot:nth-child(2) {

            background: var(--sgs-yellow);

            animation-delay: .15s;

        }

        .shop-grid-state__dot:nth-child(3) {

            animation-delay: .30s;

        }


        /* ==========================================
           STATE MODIFIERS
        ========================================== */

        .shop-grid-state--loading {

            gap: 14px;

        }

        .shop-grid-state--empty {

            gap: 18px;

        }

        .shop-grid-state-row--loading {

            cursor: progress;

        }

        .shop-grid-state-row--empty {

            cursor: default;

        }


        /* ==========================================
           ANIMATIONS
        ========================================== */

        @keyframes shop-grid-state-spin {

            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }

        }

        @keyframes shop-grid-state-pulse {

            0%, 100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.08);
            }

        }

        @keyframes shop-grid-state-bounce {

            0%, 60%, 100% {

                transform: translateY(0);

                opacity: .5;

            }

            30% {

                transform: translateY(-5px);

                opacity: 1;

            }

        }


        /* ==========================================
           HOVER
        ========================================== */

        @media (hover: hover) {

            .shop-grid-state__button:hover {

                filter: brightness(.92);

            }

        }


        /* ==========================================
           SMALL MOBILE
        ========================================== */

        @media (max-width: 359.98px) {

            .shop-grid-state {

                --sgs-visual-size: 85px;
                --sgs-logo-size: 58px;
                --sgs-min-height: 260px;

                padding: 20px 12px;

            }

            .shop-grid-state__title {

                font-size: 17px !important;

            }

            .shop-grid-state__description {

                font-size: 12px !important;

            }

        }


        /* ==========================================
           MOBILE
        ========================================== */

        @media (min-width: 360px) and (max-width: 767.98px) {

            .shop-grid-state {

                --sgs-visual-size: 105px;
                --sgs-logo-size: 70px;
                --sgs-min-height: 300px;

            }

        }


        /* ==========================================
           TABLET
        ========================================== */

        @media (min-width: 768px) and (max-width: 1199.98px) {

            .shop-grid-state {

                --sgs-visual-size: 120px;
                --sgs-logo-size: 80px;
                --sgs-min-height: 340px;

            }

            .shop-grid-state__title {

                font-size: 21px !important;

            }

        }


        /* ==========================================
           DESKTOP
        ========================================== */

        @media (min-width: 1200px) {

            .shop-grid-state {

                --sgs-visual-size: 135px;
                --sgs-logo-size: 90px;
                --sgs-min-height: 380px;

            }

            .shop-grid-state__title {

                font-size: 23px !important;

            }

            .shop-grid-state__description {

                font-size: 14px !important;

            }

            .shop-grid-state__illustration > .bi-bag {

                font-size: 65px;

            }

        }


        /* ==========================================
           REDUCED MOTION
        ========================================== */

        @media (prefers-reduced-motion: reduce) {

            .shop-grid-state__spinner,
            .shop-grid-state__logo,
            .shop-grid-state__dot {

                animation: none !important;

            }

            .shop-grid-state__button {

                transition: none;

            }

        }

    </style>
    @include('cityBook.web.partials.bootgrid.assets.css.source')
    @include('partials.toast-meetclic',["allowCss"=>true])
    @if(env('allowCustomerCss'))
        <link href="{{ asset($resourcePathServer.'templates/webion/StyleWebion.css') }}" rel="stylesheet"
              type="text/css">
        <link href="http://fonts.cdnfonts.com/css/montserrat" rel="stylesheet">

    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sofia+Sans+Extra+Condensed:ital,wght@0,1;0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;0,1000;1,1;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900;1,1000&display=swap"
        rel="stylesheet">


    <style id="devices-styles">
        <?php
     $cssLabelSing='-12%';

     $cssLabelTranslator='-9%';
     if($nameRoute=='contactUsBee'||$nameRoute== 'howItWorks'|| $nameRoute== 'ourAllies'){
     $cssLabelTranslator='-2%';
         $cssLabelSing='-7%';
     }
     ?>
        @media screen and (min-width: 300px) and (max-width: 600px) {
            .show-reg-form--login {
                top: 63px;
                margin-left: 121px;
                margin-right: <?php echo $cssLabelSing ?> !important;
            }

            .nav-button-wrap--menu-mobiles {
                position: absolute;
                top: 53px !important;
                right: 8px !important;
                margin-right: 19px !important;
            }
            .manager-language {

                right: <?php echo $cssLabelTranslator ?>!important;
            }
            .main-menu {

                top: 97px !important;
            }
        }
    </style>
    <style>
        #manager-logo-content {
            top: 4px ;
            height: 71px !important;
        }
        #manager-logo-content img {
            height: 100%!important;
            width: auto!important;
        }

        @media (max-width: 359.98px) {
            #manager-logo-content {
                top: 11px !important;
            }

        }

        /* =========================================================
           MOBILE: 360px - 767px
           ========================================================= */

        @media (min-width: 360px) and (max-width: 767.98px) {
            #manager-logo-content {
                top: 11px !important;
            }
        }

        /* =========================================================
           TABLET: 768px - 1199px
           ========================================================= */

        @media (min-width: 768px) and (max-width: 1199.98px) {

        }


        /* =========================================
   YAPITA HEADER DISCOVERY
========================================= */

        .yapita-header-discovery {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
        }

        .yapita-header-discovery__text {
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.3;
            text-align: center;
        }

        /* MOBILE */
        @media (max-width: 767.98px) {

            .yapita-header-discovery {
                position: absolute;
                max-width: 373px;
                padding: 29px 72px;
            }

            .yapita-header-discovery__text {
                font-size: 13px;
                line-height: 1.4;
            }
        }




        /* =========================================================
   MOBILE: 0px - 767.98px
   ========================================================= */

        @media (max-width: 767.98px) {


        }


        /* =========================================================
           TABLET: 768px - 1199.98px
           ========================================================= */

        @media (min-width: 768px) and (max-width: 1199.98px) {

        }


        /* =========================================================
           DESKTOP: 1200px - EN ADELANTE
           ========================================================= */

        @media (min-width: 1200px) {
            .yapita-header-discovery {
                left: 4%;
                position: absolute;
                width: 550px;
                padding: 29px 72px;
            }
        }
    </style>


</head>
<body>
<!--loader-->

<?php
$htmlLoad = '<div class="loader-wrap">';

if (isset($dataManagerPage['logoMainData'])) {
    $urlLogo = URL($resourcePathServer . $dataManagerPage['logoMainData']->source);
    $htmlLoad .= '<div>';
    $htmlLoad .= '  <img id="img-loading" src="' . $urlLogo . '" class="" alt="">';
    $htmlLoad .= '</div>';
    $htmlLoad .= '<div class="pulse"></div>';
} else {
    $htmlLoad .= '<div class="pin"></div>';
    $htmlLoad .= '<div class="pulse"></div>';
}
$htmlLoad .= '</div>';

?>
{!! $htmlLoad!!}

<!--loader end-->
<!-- Main  -->

<?php

$urlManagerPage = $urlManagerPage = route('urlBase');
if (env('allowAllInOne')) {
    //  $urlManagerPage = route('urlBase');
} else {
    $urlManagerPage = route('homeIndexFrontendWeb', app()->getLocale());

}

?>
<div id="main" nameRoute="{{$nameRoute}}">
    <div signPdf="{{ route('signPdf', app()->getLocale())}}"
         signPdfLocal="{{ route('signPdfLocal', app()->getLocale())}}">

    </div>
    <!-- header-->
    <header class="main-header dark-header fs-header sticky">
        @yield('data-header')
        <div class="header-inner">
            <div class="logo-holder " id="manager-logo-content">
                <a href="
                 {{$urlManagerPage}} ">
                    @if(false)
                        <img src="{{ URL::asset($themePath.'images/logo.png')}}" alt="">
                    @else
                        @if(env('allowAllInOne'))
                            @if(env('allowCustomerLogo') && isset($dataManagerPage["logoMain"]) &&  $dataManagerPage["logoMain"]!=null)
                                {{$dataManagerPage["logoMain"]}}
                            @else
                                @if(false)
                                    <img src="{{ URL::asset($themePath.'images/logo-light.png')}}" alt="">
                                @else
                                    <div class="content-name-business ">{{env('userNameFirst')}}<span
                                            class="content-name-business__second">{{env('userNameSecond')}}</span>
                                    </div>
                                @endif

                            @endif
                        @else

                        @endif
                    @endif
                </a>
            </div>
            @if(env("allowCustomerSearchTop"))
                <div class="header-search vis-header-search not-view">
                    <form role="search" method="get" action="{{route('search',app()->getLocale())}}"
                          class="list-search-header-form">

                        <div class="header-search-input-item">
                            <input name="keywords" id="hero_search_loc" type="text"
                                   placeholder="{{__('frontend.menu.home.filters.keywords')}}" value=""/>
                        </div>
                        @if(isset($dataManagerPage['categoriesBusiness']))
                            <div class="header-search-select-item not-view header-search__categories">
                                <select name="category" id="category_list"
                                        data-placeholder="All Categories" class="chosen-select">
                                    <option val="0">{{__('frontend.menu.home.filters.category')}}</option>
                                    @foreach ($dataManagerPage['categoriesBusiness'] as $row)
                                        <option val="{{$row->id}}">{{$row->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <button class="header-search-button"
                                type="submit">{{__('frontend.menu.home.filters.button')}} <i class="fa fa-search"></i>
                        </button>
                    </form>

                </div>
            @endif

            @include('layouts.cityBook.typeHtml.buttonsManager',['type'=>'managerUserTop'])
            <!--  navigation -->

            <div class="nav-holder main-menu main-manager-current">
                <nav>
                    <?php

                    //CMS-TEMPLATE-MENU
                    //MENU ITEMS SEND MISINIT
                    $classWrapper = '';
                    $activeHome = 'not-active';
                    $activeAboutUs = 'not-active';
                    $activeServices = 'not-active';
                    $activeContactUs = 'not-active';
                    $activeShop = 'not-active';
                    $activePages = 'not-active';
                    $activeDictionary = 'not-active';
                    $dictionaryKichwaToCastilian = '';
                    $chaskishimi = '';
                    $eventsManager= '';
                    $eventsManagerParent= '';
                    $halloweenOne = '';
                    $halloweenTwo = '';
                    $halloweenThree = '';
                    $halloweenFour= '';

                    $activeHalloween= 'not-active';

                    $dictionaryCastilianToKichwa = '';

                    $activeRewards = 'not-active';
                    $activeActivities = 'not-active';
                    $activeSearch = 'not-active';
                    $activeHive = 'not-active';
                    $activeCart = 'not-active';
                    $activeCheckout = 'not-active';
                    $activeProductDetails = 'not-active';
                    $activeShop = 'not-active';

                    $activeAuthorSingle = 'not-active';
                    $activeSearch = 'not-active';
                    $activeBusinessDetails = 'not-active';
                    $activeHowItWorks = '';
                    $activeBackLine = 'not-active';


                    $activePrices = 'not-active';
                    $activeProfile = 'not-active';

                    $activeFAQ = 'not-active';

                    $activeProducts = 'not-active';
                    $activeProductFlowers = 'not-active';
                    $activeProductFrozen = 'not-active';
                    $activeProductFruits = 'not-active';
                    $activeProductBox = 'not-active';
                    $activeProductProducts = 'not-active';
                    $activeOurAllies = 'not-active';


                    if ($nameRoute == 'homePage' || $nameRoute == "homeIndexFrontend") {
                        $activeHome = 'act-link';
                        $classWrapper = '';
                        if ($dataManagerPage['type'] == 1) {
                            //  $classWrapper = 'no-padding';
                        }
                    } if ($nameRoute == 'shopBusiness') {
                        $activeOurAllies = 'act-link';

                    }elseif ($nameRoute == 'shop-business') {

                        $activeOurAllies = 'act-link';

                    } elseif ($nameRoute == 'events-manager') {

                        $eventsManager = 'act-link';
                        $eventsManagerParent = 'act-link';

                    }elseif ($nameRoute == 'maskana' && $type==1) {
                        $activeHalloween = 'act-link';

                        $halloweenOne = 'act-link';

                    }  elseif ($nameRoute == 'maskana' && $type==2) {
                        $activeHalloween = 'act-link';

                        $halloweenTwo = 'act-link';

                    } elseif ($nameRoute == 'maskana' && $type==3) {
                        $activeHalloween = 'act-link';

                        $halloweenThree = 'act-link';

                    } elseif ($nameRoute == 'maskana' && $type==4) {
                        $activeHalloween = 'act-link';

                        $halloweenFour= 'act-link';

                    }else if ($nameRoute == 'dictionaryType') {//CMS-TEMPLATE-MENU---KICHWA-CASTILIAN
                        $activeDictionary = 'act-link';
                        if ($paramsRequest['type'] == 1) {
                            $dictionaryKichwaToCastilian = 'act-link';
                        } else {
                            $dictionaryCastilianToKichwa = 'act-link';
                        }

                    } else if ($nameRoute == 'shopBee') {
                        $activeShop = 'act-link';

                    } else if ($nameRoute == 'aboutUs' || $nameRoute == "aboutUsBee") {
                        $activeAboutUs = 'act-link';
                        $activePages = 'act-link';

                    } elseif ($nameRoute == 'howItWorks') {


                        $activeHowItWorks = 'act-link';

                    } elseif ($nameRoute == 'homeBackLine') {

                        $activePages = 'act-link';
                        $activeBackLine = 'act-link';

                    } elseif ($nameRoute == 'contactUs' || $nameRoute == "contactUsBee") {
                        $activeContactUs = 'act-link';


                    } elseif ($nameRoute == 'ourServicesBee') {
                        $activeServices = 'act-link';
                        $activePages = 'act-link';

                    } elseif ($nameRoute == 'pricesBee') {
                        $activePrices = 'act-link';
                        $activeHive = 'act-link';

                    } elseif ($nameRoute == 'listingsQueen' || $nameRoute == 'reviewsTo' || $nameRoute == 'business' || $nameRoute == 'bee' || $nameRoute == 'password' || $nameRoute == 'suggestionsMailBox' || $nameRoute == 'myProfile' || $nameRoute == 'account' || $nameRoute == 'businessDetails' || $nameRoute == 'search' || $nameRoute == 'authorSingle' || $nameRoute == 'productDetails' || $nameRoute == 'checkout' || $nameRoute == 'cart' || $nameRoute == 'checkoutDetails') {

                        $activeHive = 'act-link';
                        if ($nameRoute == 'businessDetails') {
                            $activeBusinessDetails = 'act-link';

                        } else if ($nameRoute == 'profileBee') {
                            $activeProfile = 'act-link';

                        } else if ($nameRoute == 'search') {
                            $activeSearch = 'act-link';

                        } else if ($nameRoute == 'authorSingle') {
                            $activeAuthorSingle = 'act-link';

                        } else if ($nameRoute == 'productDetails') {
                            $activeProductDetails = 'act-link';

                        } else if ($nameRoute == 'checkout') {
                            $activeCheckout = 'act-link';

                        } else if ($nameRoute == 'cart') {
                            $activeCart = 'act-link';

                        } else if ($nameRoute == 'checkoutDetails') {
                            $activeCart = 'act-link';

                        }

                    } elseif ($nameRoute == 'rewards') {
                        $activeRewards = 'act-link';


                    } elseif ($nameRoute == 'activities') {
                        $activeActivities = 'act-link';
                        $activeActivities = 'act-link';

                    } elseif ($nameRoute == 'productProducts' || $nameRoute == 'productFlowers' || $nameRoute == 'productFrozen' || $nameRoute == 'productFruits' || $nameRoute == 'productBox') {

                        $activeProducts = 'act-link';
                        if ($nameRoute == 'productFlowers') {
                            $activeProductFlowers = 'act-link';

                        } else if ($nameRoute == 'productFrozen') {
                            $activeProductFrozen = 'act-link';

                        } else if ($nameRoute == 'productFruits') {
                            $activeProductFruits = 'act-link';

                        } else if ($nameRoute == 'productBox') {
                            $activeProductBox = 'act-link';

                        } else if ($nameRoute == 'productProducts') {
                            $activeProductProducts = 'act-link';

                        }


                    } elseif ($nameRoute == 'FAQ') {

                        $activeFAQ = 'act-link';


                    }
                    $paramsMenu = [
                        'typeMenu' => 1,
                        'activeHome' => $activeHome,
                        'activeAboutUs' => $activeAboutUs,
                        'activeServices' => $activeServices,
                        'activeContactUs' => $activeContactUs,
                        'activeActivities' => $activeActivities,
                        'activeRewards' => $activeRewards,
                        'activeShop' => $activeShop,
                        'activePages' => $activePages,
                        'activeBackLine' => $activeBackLine,
                        'activeOurAllies' => $activeOurAllies,
                    ];
                    ?>

                    @include('layouts.cityBook.typeHtml.menu',$paramsMenu)

                </nav>
            </div>
            <!-- navigation  end -->
        </div>
    </header>
    <!--  header end -->
    @yield('content-manager')
    <!--  wrapper  -->
    <div id="wrapper" class="{{$classWrapper}}">
        <!-- Content-->
        <div class="content content-render-process">
            @yield('content')

        </div>
        <!-- Content end -->
    </div>
    <!-- wrapper end -->
    <!--footer -->
    <footer class="main-footer dark-footer  ">

        @if(env("allowCustomerFooter"))
            <div class="row" id="row-manager-logo-footer">
                <div class="col-md-12">

                    @if(isset($dataManagerPage["logoMainFooter"]) &&  $dataManagerPage["logoMainFooter"]!=null)
                        {{$dataManagerPage["logoMainFooter"]}}
                    @else
                        @if(false)
                            <img src="{{ URL::asset($themePath.'images/logo.png')}}" alt="">
                        @else
                            @if(env('allowAllInOne'))
                                @if(false)
                                    <img src="{{ URL::asset($themePath.'images/logo-light.png')}}" alt="">

                                @else
                                    <div class="content-name-business ">{{env('userNameFirst')}}<span
                                            class="content-name-business__second">{{env('userNameSecond')}}</span>
                                    </div>
                                @endif
                            @else

                                <img
                                    src="{{ URL::asset($resourcePathServer.'uploads/web/backend-profile/sections/logo-header-backend.png')}}"
                                    alt="">

                            @endif
                        @endif
                    @endif


                </div>
            </div>
            <div class="sub-footer fl-wrap">
                <div class="container">
                    <div class="row">


                        <div class="col-md-12">

                            <div class="footer-social">
                                <ul>
                                    <li><a href="{{env('footerCopyRightFacebook')}}" target="_blank"><i
                                                class="fa fa-facebook-official"></i></a></li>
                                    <li><a id="manager-whatsapp-copy-right" href="#" target="_blank"><i
                                                class="fa fa-whatsapp"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="copyright"> &#169;<a class="a--link" href="{{env('footerCopyRightPage')}}"
                                                             target="_blank"> {{env('footerCopyRightName')}} </a>{{ date('Y') }}  {{__('gamification.all_rights_reserved')}}
                                .
                            </div>
                        </div>
                        <div class="col-md-12">
                            @if($dataManagerPage['shopConfig']['allow'])
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="footer-widget__title">ACEPTAMOS ESTAS FORMAS DE
                                            PAGO------------------------></h4>
                                        <img src="{{ $dataManagerPage['shopConfig']['source']}}"
                                             class="img-fluid"
                                             alt="">


                                    </div>

                                </div>
                            @endif

                        </div>

                    </div>
                </div>
            </div>
        @else
            <div class="sub-footer fl-wrap">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="about-widget">
                                @if(false)
                                    <img src="{{ URL::asset($themePath.'images/logo.png')}}" alt="">
                                @else
                                    @if(env('allowAllInOne'))
                                        @if(false)
                                            <img src="{{ URL::asset($themePath.'images/logo-light.png')}}" alt="">

                                        @else
                                            <div class="content-name-business ">{{env("userNameFirst")}}<span
                                                    class="content-name-business__second">{{env("userNameSecond")}}</span>
                                            </div>
                                        @endif
                                    @else

                                        <img
                                            src="{{ URL::asset($resourcePathServer.'uploads/web/backend-profile/sections/logo-header-backend.png')}}"
                                            alt="">

                                    @endif
                                @endif

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="copyright"> &#169;<a class="a--link" href="{{env('footerCopyRightPage')}}"
                                                             target="_blank"> {{env('footerCopyRightName')}} </a>{{ date('Y') }}  {{__('gamification.all_rights_reserved')}}
                                .
                            </div>
                            <div class="footer-social">
                                <ul>
                                    <li><a href="{{env('footerCopyRightFacebook')}}" target="_blank"><i
                                                class="fa fa-facebook-official"></i></a></li>

                                    @if($businessMainInformation['allow'])
                                        <!--CMS-TEMPLATE-WHATSAPP-SEND-TEMPLATE -->
                                        <li><a id="manager-whatsapp-copy-right" target="_blank"><i
                                                    class="fa fa-whatsapp"></i></a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-5">
                            @if($dataManagerPage['shopConfig']['allow'])
                                <!---CMS-TEMPLATE-SHOPPING-CONFIG-TEMPLATE--->
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="footer-widget__title">ACEPTAMOS ESTAS FORMAS DE PAGO</h4>
                                        <img src="{{ $dataManagerPage['shopConfig']['source']}}"
                                             class="img-fluid"
                                             alt="">


                                    </div>

                                </div>
                            @endif

                        </div>

                    </div>
                </div>
            </div>

        @endif
    </footer>
    <!--footer end  -->
    <!--register form -->
    <div class="main-register-wrap modal">
        <div class="main-overlay"></div>
        <div class="main-register-holder">
            <div class="main-register fl-wrap">
                <div class="close-reg"><i class="fa fa-times"></i></div>
                <h3>Sign In <span>City<strong>Book</strong></span></h3>
                <div class="soc-log fl-wrap">
                    <p>For faster login or register use your social account.</p>
                    <a href="#" class="facebook-log"><i class="fa fa-facebook-official"></i>Log in with Facebook</a>
                    <a href="#" class="twitter-log"><i class="fa fa-twitter"></i> Log in with Twitter</a>
                </div>
                <div class="log-separator fl-wrap"><span>or</span></div>
                <div id="tabs-container">
                    <ul class="tabs-menu">
                        <li class="current"><a href="#tab-1">Login</a></li>
                        <li><a href="#tab-2">Register</a></li>
                    </ul>
                    <div class="tab">
                        <div id="tab-1" class="tab-content">
                            <div class="custom-form">
                                <form method="post" name="registerform">
                                    <label>Username or Email Address * </label>
                                    <input name="email" type="text" onClick="this.select()" value="">
                                    <label>Password * </label>
                                    <input name="password" type="password" onClick="this.select()" value="">
                                    <button type="submit" class="log-submit-btn"><span>Log In</span></button>
                                    <div class="clearfix"></div>
                                    <div class="filter-tags">
                                        <input id="check-a" type="checkbox" name="check">
                                        <label for="check-a">Remember me</label>
                                    </div>
                                </form>
                                <div class="lost_password">
                                    <a href="#">Lost Your Password?</a>
                                </div>
                            </div>
                        </div>
                        <div class="tab">
                            <div id="tab-2" class="tab-content">
                                <div class="custom-form">
                                    <form method="post" name="registerform" class="main-register-form"
                                          id="main-register-form2">
                                        <label>First Name * </label>
                                        <input name="name" type="text" onClick="this.select()" value="">
                                        <label>Second Name *</label>
                                        <input name="name2" type="text" onClick="this.select()" value="">
                                        <label>Email Address *</label>
                                        <input name="email" type="text" onClick="this.select()" value="">
                                        <label>Password *</label>
                                        <input name="password" type="password" onClick="this.select()" value="">
                                        <button type="submit" class="log-submit-btn"><span>Register</span></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--register form end -->
    <a class="to-top to-top--bee"><i class="fa fa-angle-up"></i></a>

    @if($businessMainInformation['allow'])
        <!--CMS-TEMPLATE-WHATSAPP-SEND-TEMPLATE-->
        <a class=" to-top--contact-whatsapp chat-widget-button-content" target="_blank"
           id="manager-contact-whatsapp-main">
            <div class="chat-widget-button chat-widget-button--bee">
                <i class="fa fa-whatsapp"></i>

            </div>
        </a>
    @endif
    @yield('buttonsManagerFooter')
    <input id="action-business-categoriesSearchBee" type="hidden"
           value="{{ route("categoriesSearchBee",app()->getLocale()) }}"/>
</div>
@include('layouts.partials.shop.cart',array('typeManagerButton'=>1))
@include('cityBook.web.partials.bootgrid.assets.js.source')
@include('layouts.cityBook.typeHtml.scripts')
@include('partials.toast-meetclic',["allowJs"=>true])

<script>

    /**
     * MASKANA LOCATION UTIL
     *
     * Utilitario global de geolocalización.
     * Sin dependencias externas.
     *
     * Eventos:
     * maskana:location:initialized
     * maskana:location:permission
     * maskana:location:requesting
     * maskana:location:success
     * maskana:location:changed
     * maskana:location:error
     * maskana:location:watching
     * maskana:location:stopped
     * maskana:location:cleared
     * maskana:location:destroyed
     */

    class MaskanaLocationUtil {

        constructor(config = {}) {

            this.config = {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 60000,
                ...config
            };

            this.location = null;
            this.permission = 'unknown';
            this.status = 'IDLE';

            this.watchId = null;
            this.permissionStatus = null;

            this.initialized = false;
            this.destroyed = false;

            this._generation = 0;
            this._requestSequence = 0;
            this._permissionChangeHandler = null;
        }

        // ==========================================
        // EMITIR EVENTOS
        // ==========================================

        emit(eventName, detail = {}) {

            document.dispatchEvent(
                new CustomEvent(eventName, {
                    detail
                })
            );
        }

        // ==========================================
        // VERIFICAR SOPORTE
        // ==========================================

        isSupported() {

            return (
                window.isSecureContext &&
                'geolocation' in navigator
            );
        }

        // ==========================================
        // INICIALIZAR
        // ==========================================

        async init() {

            if (this.initialized && !this.destroyed) {
                return this.getState();
            }

            this.destroyed = false;
            this.initialized = true;

            this.status = 'INITIALIZING';

            await this.checkPermission();

            this.status = this.isSupported()
                ? 'READY'
                : 'UNSUPPORTED';

            const state = this.getState();

            this.emit(
                'maskana:location:initialized',
                state
            );

            return state;
        }

        // ==========================================
        // CONSULTAR PERMISO
        // ==========================================

        async checkPermission() {

            if (!this.isSupported()) {

                this.permission = 'unsupported';

                this.emit(
                    'maskana:location:permission',
                    { permission: this.permission }
                );

                return this.permission;
            }

            if (!navigator.permissions?.query) {

                this.permission = 'unknown';
                return this.permission;
            }

            try {

                const result =
                    await navigator.permissions.query({
                        name: 'geolocation'
                    });

                // Eliminar listener anterior.
                if (this.permissionStatus &&
                    this._permissionChangeHandler) {

                    this.permissionStatus.removeEventListener(
                        'change',
                        this._permissionChangeHandler
                    );
                }

                this.permissionStatus = result;
                this.permission = result.state;

                this._permissionChangeHandler = () => {

                    this.permission = result.state;

                    this.emit(
                        'maskana:location:permission',
                        {
                            permission: this.permission
                        }
                    );

                    if (this.permission === 'denied') {
                        this.stopWatching();
                        this.clearLocation();
                    }
                };

                result.addEventListener(
                    'change',
                    this._permissionChangeHandler
                );

                this.emit(
                    'maskana:location:permission',
                    {
                        permission: this.permission
                    }
                );

                return this.permission;

            } catch (error) {

                this.permission = 'unknown';
                return this.permission;
            }
        }

        // ==========================================
        // NORMALIZAR POSICIÓN
        // ==========================================

        parsePosition(position) {

            return {
                latitude: position.coords.latitude,
                longitude: position.coords.longitude,

                accuracy: position.coords.accuracy,
                altitude: position.coords.altitude,
                altitudeAccuracy:
                position.coords.altitudeAccuracy,

                heading: position.coords.heading,
                speed: position.coords.speed,

                timestamp: position.timestamp
            };
        }

        // ==========================================
        // PROCESAR NUEVA UBICACIÓN
        // ==========================================

        handleSuccess(position) {

            if (this.destroyed) return null;

            const previousLocation = this.location
                ? { ...this.location }
                : null;

            const newLocation = this.parsePosition(position);

            const changed =
                !previousLocation ||
                previousLocation.latitude !==
                newLocation.latitude ||
                previousLocation.longitude !==
                newLocation.longitude;

            this.location = newLocation;

            this.permission = 'granted';

            this.status = this.isWatching()
                ? 'WATCHING'
                : 'READY';

            // Evento cada vez que se obtiene una posición.
            this.emit(
                'maskana:location:success',
                {
                    ...newLocation
                }
            );

            // Evento únicamente cuando cambian
            // latitud o longitud.
            if (changed) {

                this.emit(
                    'maskana:location:changed',
                    {
                        current: { ...newLocation },
                        previous: previousLocation
                    }
                );
            }

            return { ...newLocation };
        }

        // ==========================================
        // PROCESAR ERROR
        // ==========================================

        handleError(error) {

            if (this.destroyed) return null;

            const statuses = {
                1: 'DENIED',
                2: 'UNAVAILABLE',
                3: 'TIMEOUT'
            };

            this.status =
                statuses[error.code] || 'ERROR';

            if (error.code === 1) {

                this.permission = 'denied';

                this.stopWatching();
                this.clearLocation();
            }

            const detail = {
                status: this.status,
                code: error.code,
                message: error.message
            };

            this.emit(
                'maskana:location:error',
                detail
            );

            return detail;
        }

        // ==========================================
        // SOLICITAR UBICACIÓN UNA VEZ
        // ==========================================

        request() {

            return new Promise((resolve, reject) => {

                if (!this.isSupported()) {

                    const error = {
                        code: 0,
                        message:
                            'Geolocalización no disponible.'
                    };

                    this.handleError(error);
                    reject(error);
                    return;
                }

                this.destroyed = false;
                this.status = 'REQUESTING';

                const generation = this._generation;
                const requestId = ++this._requestSequence;

                this.emit(
                    'maskana:location:requesting'
                );

                navigator.geolocation.getCurrentPosition(

                    position => {

                        // Ignorar resultados obsoletos
                        // después de limpiar o destruir.
                        if (generation !== this._generation) {
                            reject(new Error(
                                'Solicitud de ubicación cancelada.'
                            ));
                            return;
                        }

                        resolve(
                            this.handleSuccess(position)
                        );
                    },

                    error => {

                        if (generation !== this._generation) {
                            reject(new Error(
                                'Solicitud de ubicación cancelada.'
                            ));
                            return;
                        }

                        this.handleError(error);
                        reject(error);
                    },

                    this.config
                );
            });
        }

        // ==========================================
        // INICIAR SEGUIMIENTO CONTINUO
        // ==========================================

        startWatching() {

            if (!this.isSupported()) {

                this.handleError({
                    code: 0,
                    message:
                        'Geolocalización no disponible.'
                });

                return false;
            }

            if (this.isWatching()) {
                return true;
            }

            this.destroyed = false;
            this.status = 'WATCHING';

            const generation = this._generation;

            this.watchId =
                navigator.geolocation.watchPosition(

                    position => {

                        if (generation !== this._generation) {
                            return;
                        }

                        this.handleSuccess(position);
                    },

                    error => {

                        if (generation !== this._generation) {
                            return;
                        }

                        this.handleError(error);
                    },

                    this.config
                );

            this.emit(
                'maskana:location:watching',
                {
                    watching: true
                }
            );

            return true;
        }

        // ==========================================
        // DETENER SEGUIMIENTO
        // ==========================================

        stopWatching() {

            if (this.watchId === null) {
                return false;
            }

            navigator.geolocation.clearWatch(
                this.watchId
            );

            this.watchId = null;

            this.status = 'STOPPED';

            this.emit(
                'maskana:location:stopped',
                {
                    watching: false,
                    location: this.getLocation()
                }
            );

            return true;
        }

        // ==========================================
        // VERIFICAR SEGUIMIENTO ACTIVO
        // ==========================================

        isWatching() {

            return this.watchId !== null;
        }

        // ==========================================
        // VERIFICAR SI EXISTE UBICACIÓN
        // ==========================================

        hasLocation() {

            return (
                this.location !== null &&
                Number.isFinite(this.location.latitude) &&
                Number.isFinite(this.location.longitude)
            );
        }

        // ==========================================
        // OBTENER UBICACIÓN COMPLETA
        // ==========================================

        getLocation() {

            return this.hasLocation()
                ? { ...this.location }
                : null;
        }

        // ==========================================
        // OBTENER SOLO COORDENADAS
        // ==========================================

        getCoordinates() {

            if (!this.hasLocation()) {
                return null;
            }

            return {
                latitude: this.location.latitude,
                longitude: this.location.longitude
            };
        }

        // ==========================================
        // OBTENER ESTADO COMPLETO
        // ==========================================

        getState() {

            return {
                initialized: this.initialized,
                supported: this.isSupported(),
                permission: this.permission,
                status: this.status,
                watching: this.isWatching(),
                hasLocation: this.hasLocation(),
                location: this.getLocation()
            };
        }

        // ==========================================
        // ELIMINAR UBICACIÓN DE MEMORIA
        // ==========================================

        clearLocation() {

            const previous = this.getLocation();

            this.location = null;

            this.emit(
                'maskana:location:cleared',
                {
                    previous
                }
            );

            return true;
        }

        // ==========================================
        // DESTRUIR UTILITARIO
        // ==========================================

        destroy() {

            this._generation++;

            this.stopWatching();

            if (
                this.permissionStatus &&
                this._permissionChangeHandler
            ) {

                this.permissionStatus.removeEventListener(
                    'change',
                    this._permissionChangeHandler
                );
            }

            this.permissionStatus = null;
            this._permissionChangeHandler = null;

            this.clearLocation();

            this.initialized = false;
            this.destroyed = true;
            this.status = 'DESTROYED';

            this.emit(
                'maskana:location:destroyed'
            );
        }
    }

    // ==============================================
    // INSTANCIA GLOBAL PARA TODO MASKANA
    // ==============================================

    window.maskanaLocation =
        new MaskanaLocationUtil();

</script>
<script id="main-data-script-head">
    /**
     * Abre Google Maps en una nueva pestaña/ventana centrado en lat/lng con zoom cercano.
     * @param {number} lat - Latitud (ej: 0.2320724)
     * @param {number} lng - Longitud (ej: -78.2658406)
     * @param {object} [options]
     * @param {number} [options.zoom=21] - Zoom (cercano: 18-21)
     * @param {boolean} [options.satellite=false] - true para vista satélite
     * @param {string} [options.windowTarget='_blank'] - destino de window.open
     */
    function openGoogleMaps({lat, lng}, options = {}) {
        const {
            zoom = 21,
            satellite = false,
            windowTarget = '_blank',
        } = options;

        validateLatLng(lat, lng);

        const mapLayer = satellite ? 'k' : ''; // 'k' = satélite (Maps params)
        const url = buildGoogleMapsUrl(lat, lng, zoom, mapLayer);

        window.open(url, windowTarget, 'noopener,noreferrer');
    }

    function buildGoogleMapsUrl(lat, lng, zoom, layer = '') {
        const safeZoom = clampInt(zoom, 0, 21); // 21 suele ser lo más cercano en web
        // Formato similar al que pegaste: /@lat,lng,21z
        return `https://www.google.com/maps/@${lat},${lng},${safeZoom}z${layer ? `?t=${layer}` : ''}`;
    }

    function validateLatLng(lat, lng) {
        if (!isFiniteNumber(lat) || !isFiniteNumber(lng)) {
            throw new Error('Lat/Lng inválidos: deben ser números.');
        }
        if (lat < -90 || lat > 90) {
            throw new Error('Latitud inválida: debe estar entre -90 y 90.');
        }
        if (lng < -180 || lng > 180) {
            throw new Error('Longitud inválida: debe estar entre -180 y 180.');
        }
    }

    function isFiniteNumber(value) {
        return typeof value === 'number' && Number.isFinite(value);
    }

    function clampInt(value, min, max) {
        const n = Math.round(Number(value));
        if (!Number.isFinite(n)) return min;
        return Math.min(max, Math.max(min, n));
    }

    function onChangeLanguage() {
        $(document).on('click', function (e) {

            if (!$(e.target).closest('.manager-language').length) {

                const $button = $('#languageDropdown');
                const $ul = $('.manager-language__ul');

                $ul.removeClass('show active open').hide();

                $button.attr('aria-expanded', 'false');
            }
        });
        $(document).on('click', '#languageDropdown', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const $button = $(this);
            const $ul = $button.siblings('.dropdown-menu-translator');

            // Verificar estado actual
            const isOpen = $button.attr('aria-expanded') === 'true';

            // Cambiar estado
       $button.attr('aria-expanded', String(!isOpen));

            // Abrir o cerrar UL
           $ul.toggleClass('show', !isOpen);

            console.log('Dropdown abierto:', !isOpen);
        });
        var supportedLangs = ["ki", "es", "en"];
        $(".manager-language__item").on("click", function (e) {
            e.preventDefault();
            var newLang = String($(this).attr("language") || "").trim().toLowerCase();
            if (!newLang || supportedLangs.indexOf(newLang) === -1) return;
            var url = new URL(window.location.href);
            var path = url.pathname; // solo path, sin query/hash
            // 1) buscar idioma existente en el path
            var currentLang = null;
            for (var i = 0; i < supportedLangs.length; i++) {
                var lang = supportedLangs[i];
                // match: "/es/" o "/es" al final
                if (path.indexOf("/" + lang + "/") !== -1 || path.endsWith("/" + lang)) {
                    currentLang = lang;
                    break;
                }
            }

            // 2) si existe => reemplaza
            if (currentLang) {
                if (currentLang === newLang) return;

                // reemplaza "/es/" si existe, si no reemplaza el final "/es"
                if (path.indexOf("/" + currentLang + "/") !== -1) {
                    path = path.replace("/" + currentLang + "/", "/" + newLang + "/");
                } else {
                    path = path.replace(new RegExp("\\/" + currentLang + "$"), "/" + newLang);
                }

                url.pathname = path;
                window.location.href = url.toString();
                return;
            }

            // 3) si NO existe => agregar al final (antes de ? y # automáticamente por URL)
            // asegura no duplicar slash
            if (!path.endsWith("/")) path += "/";
            url.pathname = path + newLang;

            window.location.href = url.toString();

        });

    }



    var $businessMainInformation = <?php echo json_encode($businessMainInformation) ?>;

    function initWhatsAppSend() {//CMS-TEMPLATE-WHATSAPP-SEND-JS
        if ($businessMainInformation.allow) {
            var informationBusiness = $businessMainInformation.data.information;
            var phoneCurrent = informationBusiness.phone_code + informationBusiness.phone_value;
            let params = {
                dataParams: {
                    phone: '+' + phoneCurrent,
                    text: 'Deseamos saber sobre el proceso de Yapitas.',
                }


            };
            let urlCurrent = getUrlWhatsApp() + 'send?' + getStringParamsGet(params);
            console.log('urlCurrent', urlCurrent);
            let result = urlCurrent;
            $('.chat-widget-button-content').attr('href', urlCurrent);
            $('#manager-whatsapp-copy-right').attr('href', urlCurrent);

        }
        console.log('initWhatsAppSend');

    }

    $(function () {
        onChangeLanguage();
        $nameRoute = '{{$nameRoute}}';
        initWhatsAppSend();
        if ($nameRoute == 'cart') {
            if ($('#manager-shop-products').hasClass('not-view')) {
                var heightWrap = $('body').height() - $('header').height();
                $('#wrapper').css('height', heightWrap + 'px');
            }

        }
        initToastLoad();


    });

    function esMovil() {
        return /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
    }


</script>


@yield('data-modal')
<div
    id="maskana-alert-container"
    class="position-fixed top-0 end-0 p-3"
    style="z-index: 2000;"
></div>
</body>
</html>
