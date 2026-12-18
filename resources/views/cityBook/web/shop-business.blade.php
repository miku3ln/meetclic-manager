@extends('layouts.cityBook')
@section('data-header')
    <div class="yapita-header-discovery">
    <span class="yapita-header-discovery__text">
        {{ __('frontend.menu.business.discovery') }}
    </span>
    </div>
@endsection

@section('data-modal')
    @include('cityBook.web.shop-business.partials.yapita.register.modal')
    @include('partials.custom.yapitas.modals.intro-manager-yapita')

@endsection
@section('additional-styles')
    <link href="{{ URL::asset($resourcePathServer.'libs/toast/jquery.toast.min.css') }}" rel="stylesheet"
          type="text/css">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet"/>
    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >
    <style>
        .business-detail__route-badge {
            display: none !important;
        }

        /* ==========================================
           BUSINESS DETAIL - SHOP
           ========================================== */

        .business-detail__shop {
            display: flex;
            flex-direction: column;
            gap: 18px;

            margin: 22px 0;
            padding: 20px;

            background: linear-gradient(
                135deg,
                #f0f7ff 0%,
                #e2efff 100%
            );

            border: 1px solid #d9e8ff;
            border-radius: 20px;
        }

        .business-detail__shop-header {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .business-detail__shop-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            flex: 0 0 68px;
            width: 68px;
            height: 68px;

            color: #345cf4;
            font-size: 36px;

            background: #ffffff;
            border-radius: 18px;
        }

        .business-detail__shop-content {
            flex: 1;
            min-width: 0;
        }

        .business-detail__shop-title {
            margin: 0 0 6px;

            color: #15254b;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.3;
        }

        .business-detail__shop-description {
            margin: 0;

            color: #65738b;
            font-size: 13px;
            line-height: 1.5;
        }

        .business-detail__shop-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;

            width: 100%;
            min-height: 52px;
            padding: 12px 18px;

            background: #ffcf16;
            border: 1px solid #f6bd00;
            border-radius: 30px;

            color: #15254b;
            font-size: 16px;
            font-weight: 800;
            text-decoration: none;

            box-shadow: 0 5px 12px rgba(246, 189, 0, 0.18);

            transition: background 0.2s ease,
            transform 0.2s ease;
        }

        .business-detail__shop-button:hover {
            background: #ffdc42;
            color: #15254b;
            transform: translateY(-2px);
        }

        .business-detail__shop-button:focus-visible {
            outline: 3px solid #345cf4;
            outline-offset: 3px;
        }

        .business-detail__shop-button .bi-arrow-right {
            font-size: 19px;
        }

        /* MOBILE */

        @media (max-width: 575.98px) {

            .business-detail__shop {
                padding: 16px;
                gap: 14px;
                border-radius: 17px;
            }

            .business-detail__shop-header {
                gap: 12px;
            }

            .business-detail__shop-icon {
                flex-basis: 54px;
                width: 54px;
                height: 54px;
                font-size: 28px;
                border-radius: 14px;
            }

            .business-detail__shop-title {
                font-size: 16px;
            }

            .business-detail__shop-description {
                font-size: 12px;
            }

            .business-detail__shop-button {
                min-height: 48px;
                font-size: 15px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .business-detail__shop-button {
                transition: none;
            }
        }

        .business-detail__community-card {
            display: none !important;
        }

        .business-map-aside--detail {
            padding-bottom: 20px;
        }
    </style>
    <style id="filters-head">

        /* ==========================================
           YAPITA BUSINESS FILTER - DISCOVERY
        ========================================== */

        .yapita-business-filter__discovery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
            margin-bottom: 14px;
        }

        /* ==========================================
           CARD
        ========================================== */

        .yapita-business-filter__discovery-item {
            --discovery-bg: #f2f5ff;
            --discovery-text: #183cab;
            --discovery-border: transparent;

            --discovery-hover-bg: #e6edff;
            --discovery-hover-text: #12318f;
            --discovery-hover-border: #8da8ff;

            --discovery-active-bg: #e0eaff;
            --discovery-active-text: #1040c5;
            --discovery-active-border: #4263eb;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            width: 100%;
            min-width: 0;
            min-height: 78px;

            padding: 10px 6px;
            gap: 5px;

            background: var(--discovery-bg);
            color: var(--discovery-text);

            border: 1.5px solid var(--discovery-border);
            border-radius: 16px;

            cursor: pointer;
            text-align: center;

            transition: background-color 160ms ease,
            border-color 160ms ease,
            color 160ms ease,
            box-shadow 160ms ease;

            -webkit-tap-highlight-color: transparent;
        }

        /* ==========================================
           ICON
        ========================================== */

        .yapita-business-filter__discovery-icon {
            display: block;
            flex-shrink: 0;
            font-size: 25px;
            line-height: 1;
        }

        /* ==========================================
           TITLE
        ========================================== */

        .yapita-business-filter__discovery-name {
            display: block;
            width: 100%;

            font-size: 13px;
            font-weight: 700;
            line-height: 1.25;

            overflow-wrap: anywhere;
            hyphens: auto;
            text-align: center;
        }

        /* ==========================================
           HOVER
        ========================================== */

        @media (hover: hover) {
            .yapita-business-filter__discovery-item:hover {
                background: var(--discovery-hover-bg);
                color: var(--discovery-hover-text);
                border-color: var(--discovery-hover-border);
            }
        }

        /* ==========================================
           ACTIVE
        ========================================== */

        .yapita-business-filter__discovery-item--active,
        .yapita-business-filter__discovery-item--active:hover {
            background: var(--discovery-active-bg);
            color: var(--discovery-active-text);
            border-color: var(--discovery-active-border);

            box-shadow: inset 0 0 0 1px var(--discovery-active-border);
        }

        /* ==========================================
           KEYBOARD FOCUS
        ========================================== */

        .yapita-business-filter__discovery-item:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 3px;
        }

        /* ==========================================
           RESPONSIVE - SMALL MOBILE
        ========================================== */

        @media (max-width: 380px) {

            .yapita-business-filter__discovery {
                gap: 6px;
                margin-bottom: 12px;
            }

            .yapita-business-filter__discovery-item {
                min-height: 72px;
                padding: 9px 4px;
                border-radius: 13px;
            }

            .yapita-business-filter__discovery-icon {
                font-size: 22px;
            }

            .yapita-business-filter__discovery-name {
                font-size: 12px;
            }
        }

        /* ==========================================
           DESKTOP
        ========================================== */

        @media (min-width: 768px) {

            .yapita-business-filter__discovery {
                gap: 12px;
                margin-bottom: 16px;
            }

            .yapita-business-filter__discovery-item {
                min-height: 84px;
            }

            .yapita-business-filter__discovery-icon {
                font-size: 27px;
            }

            .yapita-business-filter__discovery-name {
                font-size: 14px;
            }
        }

        /* ==========================================
           ACCESSIBILITY
        ========================================== */

        @media (prefers-reduced-motion: reduce) {
            .yapita-business-filter__discovery-item {
                transition: none;
            }
        }

    </style>
    <style>

        /* ==========================================
           YAPITA - LEAFLET MOBILE TOUCH
        ========================================== */


        /* ==========================================
           YAPITA - MOBILE TOUCH BEHAVIOR
           Map gestures without blocking page refresh
        ========================================== */

        @media (pointer: coarse) {

            /* ======================================
               DOCUMENT - KEEP NATIVE BEHAVIOR
            ====================================== */

            html,
            body {
                overscroll-behavior-y: auto;
            }

            /* ======================================
               MAP CONTAINER
            ====================================== */

            .manager-map {
                overflow: hidden;
                overscroll-behavior: contain;
            }

            .manager-map .business-map-layout {
                overflow: hidden;
                overscroll-behavior: contain;
            }

            /* ======================================
               LEAFLET MAP - HANDLE TOUCH GESTURES
            ====================================== */

            .manager-map .business-map-layout__map,
            .manager-map .business-map-layout__map.leaflet-container {
                touch-action: none;
                overscroll-behavior: none;
            }

            /* ======================================
               INTERNAL PANELS
            ====================================== */

            .yapita-business-filter-aside__body,
            .business-map-aside__content {
                overflow-y: auto;
                overscroll-behavior-y: contain;

                -webkit-overflow-scrolling: touch;
                touch-action: pan-y;
            }
        }


    </style>
    <style id="categories-filters">
        /* =====================================================
   YAPITA - CATEGORY / SUBCATEGORY CAROUSELS
===================================================== */

        .yapita-business-filter-aside__category-section {
            --ybf-category-primary: #304cf0;
            --ybf-category-active-bg: #eef0ff;
            --ybf-category-border: #e2e5eb;
            --ybf-category-text: #334155;

            min-width: 0;
            width: 100%;
        }

        /* =====================================================
           SECTION HEADER
        ===================================================== */

        .yapita-business-filter-aside__category-section
        .yapita-business-filter-aside__field-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .yapita-business-filter-aside__category-section
        .yapita-business-filter-aside__section-title {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            font-size: 13px;
            font-weight: 600;
        }

        /* =====================================================
           CAROUSEL CONTAINER
        ===================================================== */

        .yapita-business-filter-aside__carousel-container {
            position: relative;
            width: 100%;
            min-width: 0;
        }

        .yapita-business-filter-aside__category-carousel,
        .yapita-business-filter-aside__subcategory-carousel {
            width: 100%;
            min-width: 0;
        }

        /* =====================================================
           CATEGORY ITEM
        ===================================================== */

        .yapita-business-filter-aside__category-item {
            position: relative;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            gap: 9px;

            width: 100%;
            min-height: 84px;

            padding: 12px 5px;

            border: 1px solid var(--ybf-category-border);
            border-radius: 12px;

            background: #ffffff;
            color: var(--ybf-category-text);

            cursor: pointer;

            transition:
                background-color .2s ease,
                border-color .2s ease,
                color .2s ease;
        }

        /* CATEGORY ICON */

        .yapita-business-filter-aside__category-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 23px;
            line-height: 1;
        }

        /* CATEGORY NAME */

        .yapita-business-filter-aside__category-name {
            display: block;

            width: 100%;

            font-size: 11px;
            font-weight: 500;
            line-height: 1.3;

            text-align: center;

            overflow-wrap: anywhere;
        }

        /* CATEGORY HOVER */

        @media (hover: hover) {

            .yapita-business-filter-aside__category-item:hover {
                background: #f8f9ff;
                border-color: #a5b1ff;
                color: var(--ybf-category-primary);
            }
        }

        /* CATEGORY ACTIVE */

        .yapita-business-filter-aside__category-item--active {
            background: var(--ybf-category-active-bg);
            border-color: var(--ybf-category-primary);
            color: var(--ybf-category-primary);
        }

        /* CATEGORY CHECK */

        .yapita-business-filter-aside__category-check {
            position: absolute;

            top: 5px;
            right: 5px;

            display: none;

            font-size: 12px;
            line-height: 1;

            color: var(--ybf-category-primary);
        }

        .yapita-business-filter-aside__category-item--active
        .yapita-business-filter-aside__category-check {
            display: block;
        }

        /* =====================================================
           SUBCATEGORY SECTION
        ===================================================== */

        .yapita-business-filter-aside__subcategory {
            margin-top: 14px;
            padding: 12px;

            border: 1px solid #e9ecff;
            border-radius: 12px;

            background: #f7f8ff;

            min-width: 0;
        }

        .yapita-business-filter-aside__subcategory[hidden] {
            display: none !important;
        }

        /* =====================================================
           SUBCATEGORY ITEM
        ===================================================== */

        .yapita-business-filter-aside__subcategory-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 6px;

            min-height: 40px;

            padding: 9px 13px;

            border: 1px solid var(--ybf-category-border);
            border-radius: 30px;

            background: #ffffff;
            color: var(--ybf-category-text);

            font-size: 12px;
            font-weight: 500;
            line-height: 1.4;

            white-space: nowrap;

            cursor: pointer;

            transition:
                background-color .2s ease,
                border-color .2s ease,
                color .2s ease;
        }

        .yapita-business-filter-aside__subcategory-icon {
            font-size: 12px;
            line-height: 1;
        }

        /* SUBCATEGORY ACTIVE */

        .yapita-business-filter-aside__subcategory-item--active {
            background: var(--ybf-category-primary);
            border-color: var(--ybf-category-primary);
            color: #ffffff;
        }

        /* =====================================================
           KEYBOARD ACCESSIBILITY
        ===================================================== */

        .yapita-business-filter-aside__category-item:focus-visible,
        .yapita-business-filter-aside__subcategory-item:focus-visible {
            outline: 2px solid var(--ybf-category-primary);
            outline-offset: -3px;
        }

        /* =====================================================
           SELECTION COUNT
        ===================================================== */

        .yapita-business-filter-aside__category-section
        .yapita-business-filter-aside__selection-count {
            padding: 4px 8px;

            border-radius: 20px;

            background: #e9edff;
            color: var(--ybf-category-primary);

            font-size: 10px;
            font-weight: 600;

            white-space: nowrap;
        }

        .yapita-business-filter-aside__selection-count[hidden] {
            display: none !important;
        }

        /* =====================================================
           HELP
        ===================================================== */

        .yapita-business-filter-aside__subcategory
        .yapita-business-filter-aside__field-help {
            display: block;

            margin-top: 10px;

            font-size: 11px;
            line-height: 1.4;

            color: #8490a1;
            text-align: center;
        }

        /* =====================================================
           OWL CAROUSEL - ITEMS
        ===================================================== */

        .yapita-business-filter-aside__category-carousel
        .owl-stage {
            display: flex;
        }

        .yapita-business-filter-aside__category-carousel
        .owl-item {
            display: flex;
            align-items: stretch;
        }

        .yapita-business-filter-aside__category-carousel
        .owl-item > * {
            width: 100%;
        }

        /* =====================================================
           OWL CAROUSEL - NAVIGATION
        ===================================================== */

        .yapita-business-filter-aside__category-carousel .owl-nav,
        .yapita-business-filter-aside__subcategory-carousel .owl-nav {
            display: flex;
            justify-content: flex-end;
            align-items: center;

            gap: 6px;
            margin-top: 8px;
        }

        .yapita-business-filter-aside__category-carousel .owl-nav button,
        .yapita-business-filter-aside__subcategory-carousel .owl-nav button {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 28px;
            height: 28px;

            border: 1px solid #e2e5eb !important;
            border-radius: 8px;

            background: #ffffff !important;
            color: var(--ybf-category-primary) !important;

            font-size: 12px !important;
        }

        .yapita-business-filter-aside__category-carousel
        .owl-nav button.disabled,

        .yapita-business-filter-aside__subcategory-carousel
        .owl-nav button.disabled {
            opacity: .3;
            cursor: default;
        }

        .yapita-business-filter-aside__category-carousel
        .owl-nav.disabled,

        .yapita-business-filter-aside__subcategory-carousel
        .owl-nav.disabled {
            display: none;
        }

        /* =====================================================
           OWL CAROUSEL - DOTS
        ===================================================== */

        .yapita-business-filter-aside__category-carousel .owl-dots,
        .yapita-business-filter-aside__subcategory-carousel .owl-dots {
            display: none;
        }
        /* =====================================================
   CATEGORY CAROUSEL - HORIZONTAL FALLBACK
===================================================== */

        .yapita-business-filter-aside__category-carousel:not(.owl-loaded) {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;

            width: 100%;
            min-width: 0;

            gap: 8px;

            overflow-x: auto;
            overflow-y: hidden;

            scroll-snap-type: x proximity;
            scrollbar-width: none;

            -webkit-overflow-scrolling: touch;
        }

        /* SHOW FOUR CATEGORIES */

        .yapita-business-filter-aside__category-carousel:not(.owl-loaded)
        > .yapita-business-filter-aside__category-item {

            flex: 0 0 calc((100% - 24px) / 4);

            width: calc((100% - 24px) / 4);

            min-width: 0;

            scroll-snap-align: start;
        }

        /* =====================================================
           CATEGORY ITEM
        ===================================================== */

        .yapita-business-filter-aside__category-item {
            min-height: 82px;
            padding: 10px 4px;
            box-sizing: border-box;
        }

        .yapita-business-filter-aside__category-name {
            font-size: 10px;
            line-height: 1.3;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        /* =====================================================
           SUBCATEGORY CAROUSEL - HORIZONTAL FALLBACK
        ===================================================== */

        .yapita-business-filter-aside__subcategory-carousel:not(.owl-loaded) {

            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;

            width: 100%;
            min-width: 0;

            gap: 8px;

            overflow-x: auto;
            overflow-y: hidden;

            scrollbar-width: none;
            scroll-snap-type: x proximity;

            -webkit-overflow-scrolling: touch;
        }

        .yapita-business-filter-aside__subcategory-carousel:not(.owl-loaded)
        > .yapita-business-filter-aside__subcategory-item {

            flex: 0 0 auto;
            width: auto;

            scroll-snap-align: start;
        }

        /* HIDE SCROLLBARS */

        .yapita-business-filter-aside__category-carousel::-webkit-scrollbar,
        .yapita-business-filter-aside__subcategory-carousel::-webkit-scrollbar {
            display: none;
        }

        .maskana-location-button{
            display: none!important;
        }
        /* =====================================================
   DEFAULT SUMMARY FILTER
===================================================== */

        .yapita-business-filter__chip--default {

            background-color: #eef0ff;

            border-color: #dce2ff;

            color: #304cf0;
        }

        .yapita-business-filter__chip--default
        .yapita-business-filter__chip-icon {

            color: #304cf0;
        }

        .yapita-business-filter__chip--default
        .yapita-business-filter__chip-label {

            color: #304cf0;

            font-weight: 500;
        }
    </style>

    <style>
        .mc-toast-stack {
            display: none !important;
        }
    </style>
    @include('cityBook.web.shop-business.partials.style-manager-maps')
    @include('partials.custom.map-business.assets.css.map-loading-business')
    @include('partials.custom.map-business.assets.css.marker-manager')
    @include('cityBook.web.shop-business.partials.filters.assets.css.style')
    @include('cityBook.web.shop-business.partials.filters.assets.css.yapita-business-filter-aside')
    @include('partials.custom.yapitas.modals.assets.css-intro-manager-yapita')
@endsection
@section('additional-scripts')
    @include('cityBook.web.shop-business.partials.yapita.register.assets.util-social-network-authentication')
    @include('partials.custom.yapitas.modals.assets.js-intro-manager-yapita')

    @php
        $maskanaTranslations = [
            'frontend.maskana.filter.title' => __('frontend.maskana.filter.title'),
            'frontend.maskana.filter.subtitle' => __('frontend.maskana.filter.subtitle'),
            'frontend.maskana.filter.businesses_found' => __('frontend.maskana.filter.businesses_found'),
            'frontend.maskana.filter.view_map_question' => __('frontend.maskana.filter.view_map_question'),
            'frontend.maskana.filter.view_map_description' => __('frontend.maskana.filter.view_map_description'),
            'frontend.maskana.filter.category_subcategory' => __('frontend.maskana.filter.category_subcategory'),
            'frontend.maskana.filter.search_business' => __('frontend.maskana.filter.search_business'),
            'frontend.maskana.filter.clear' => __('frontend.maskana.filter.clear'),
            'frontend.maskana.filter.businesses' => __('frontend.maskana.filter.businesses'),
            'frontend.maskana.filter.toggle' => __('frontend.maskana.filter.toggle'),
            'frontend.maskana.filter.apply' => __('frontend.maskana.filter.apply'),
            'frontend.maskana.business.loading' => __('frontend.maskana.business.loading'),
            'frontend.maskana.business.detail' => __('frontend.maskana.business.detail'),
            'frontend.maskana.business.close_detail' => __('frontend.maskana.business.close_detail'),
            'frontend.maskana.businesses.at_location' => __('frontend.maskana.businesses.at_location'),
            'frontend.maskana.businesses.close_list' => __('frontend.maskana.businesses.close_list'),



            'frontend.maskana.business.no_information' => __('frontend.maskana.business.no_information'),
            'frontend.maskana.business.try_changing_filters' => __('frontend.maskana.business.try_changing_filters'),
            'frontend.maskana.map.marker_unavailable' => __('frontend.maskana.map.marker_unavailable'),
            'frontend.maskana.filter.business_found' => __('frontend.maskana.filter.business_found'),


        ];
    @endphp
    <script>
        var $categories = <?php echo json_encode($categories) ?>;

        var $isLoggedIn = @json(auth()->check());
        const $messageWhatsapp = [
            '¡Hola! 👋',
            '',
            'Encontré a *{businessName}* a través de su tienda virtual en *Yapita*. 🛍️',
            '',
            'Me gustaría conocer más información sobre sus productos, servicios, precios y disponibilidad.',
            '',
            '¡Muchas gracias!'
        ];
    </script>
    <script>
        const YapitaMapConfig = {

            // ==========================================
            // CONFIGURACIÓN DEL MAPA
            // ==========================================

            map: {

                zoom: 13,
                maxZoom: 19,
                focusZoom: 17,
                singleBusinessZoom: 16,
                fitMaxZoom: 16,
                fitPadding: [70, 70],
                fitOnRender: true

            },

            // ==========================================
            // MARCADORES DE EMPRESAS
            // ==========================================

            businessMarker: {

                size: 56,

                fallbackIcon: '🏪',

                fallbackImage: '',

                // ======================================
                // APARIENCIA
                // ======================================

                appearance: {

                    background: '#ffffff',

                    color: '#4354eb',

                    borderColor: '#ffffff',

                    borderWidth: 3,

                    borderRadius: '50%',

                    shadow: '0 3px 10px rgba(0,0,0,.25)',

                    fallbackFontSize: 26,

                    objectFit: 'cover'

                },

                // ======================================
                // ZOOM DINÁMICO
                // ======================================

                zoom: {

                    enabled: true,

                    baseZoom: 17,

                    minSize: 18,

                    maxSize: 68,

                    step: 7

                },

                // ======================================
                // REBOTE
                // ======================================

                bounce: {

                    enabled: true,

                    condition: [
                        'promotions',
                        'games'
                    ],

                    duration: 1500,

                    height: 8,

                    timingFunction: 'ease-in-out',

                    allowGrouped: false

                },

                // ======================================
                // ONDAS DE PULSO
                // ======================================

                pulse: {

                    enabled: true,

                    condition: [
                        'promotions',
                        'games'
                    ],

                    color: '#8b24dc',

                    duration: 2000,

                    scale: 1.7,

                    delay: 1000,

                    waves: 2,

                    borderWidth: 2,

                    opacity: 0.65,

                    timingFunction: 'ease-out',

                    allowGrouped: false,

                    // NUEVO:
                    // Color según la actividad de la empresa.

                    colors: {

                        promotion: '#8b24dc',

                        game: '#e6a000',

                        event: '#168b56',

                        advertisement: '#4354eb',

                        route: '#f97316'

                    },

                    priority: [
                        'game',
                        'promotion',
                        'event',
                        'advertisement',
                        'route'
                    ]

                },

                // ======================================
                // DISTINTIVOS
                // ======================================

                badge: {

                    enabled: true,

                    allowGrouped: false,

                    priority: [

                        'game',

                        'promotion',

                        'event',

                        'advertisement',

                        'route'

                    ],

                    color: '#4354eb',

                    textColor: '#ffffff',

                    size: 28,

                    fontSize: 14,

                    borderColor: '#ffffff',

                    borderWidth: 3,

                    top: -9,

                    right: -9,

                    // ----------------------------------
                    // JUEGOS DE GAMIFICACIÓN
                    // ----------------------------------

                    game: {

                        enabled: true,

                        isIcon: true,

                        icon: 'bi-controller',

                        title: 'Juega y gana Yapitas',

                        color: '#e6a000'

                    },

                    // ----------------------------------
                    // PROMOCIONES
                    // ----------------------------------

                    promotion: {

                        enabled: true,

                        isIcon: true,

                        icon: 'bi-percent',

                        title: 'Promociones disponibles',

                        color: '#8b24dc'

                    },

                    // ----------------------------------
                    // EVENTOS
                    // ----------------------------------

                    event: {

                        enabled: true,

                        isIcon: true,

                        icon: 'bi-calendar-event-fill',

                        title: 'Eventos disponibles',

                        color: '#168b56'

                    },

                    // ----------------------------------
                    // PUBLICIDAD
                    // ----------------------------------

                    advertisement: {

                        enabled: true,

                        isIcon: true,

                        icon: 'bi-megaphone-fill',

                        title: 'Descubre sus novedades',

                        color: '#4354eb'

                    },

                    // ----------------------------------
                    // MASKANA - COMPATIBILIDAD
                    // ----------------------------------

                    route: {

                        enabled: false,

                        isIcon: false,

                        icon: '🎃',

                        title: 'Dulce o Truco',

                        color: '#f97316'

                    }

                },

                // ======================================
                // CONTADOR DE EMPRESAS AGRUPADAS
                // ======================================

                counter: {

                    enabled: true,

                    background: '#4354eb',

                    color: '#ffffff',

                    borderColor: '#ffffff',

                    borderWidth: 2,

                    size: 24,

                    fontSize: 12,

                    bottom: -5,

                    right: -5

                }

            },

            // ==========================================
            // CHASKI - UBICACIÓN DEL USUARIO
            // ==========================================

            userLocation: {

                zoom: 17,

                // Mantener por compatibilidad.
                buttonId: 'maskana-location-button',

                marker: {

                    size: 64,

                    // ----------------------------------
                    // TIPO DE ICONO
                    // ----------------------------------
                    // image     = Imagen personalizada
                    // bootstrap = Bootstrap Icons
                    // emoji     = Emoji

                    iconType: 'image',

                    // Compatibilidad anterior.
                    isIcon: false,

                    icon: '🏃',

                    // Ruta propuesta para Chaski.
                    image: '/images/characters/chaski.png',

                    fallbackIcon: '🏃',

                    iconSize: 48,

                    color: '#4354eb',

                    zIndexOffset: 1000,

                    // ----------------------------------
                    // APARIENCIA DE CHASKI
                    // ----------------------------------

                    appearance: {

                        background: '#4354eb',

                        borderColor: '#ffcc00',

                        borderWidth: 3,

                        borderRadius: '50%',

                        shadow: '0 3px 10px rgba(0,0,0,.25)',

                        objectFit: 'contain'

                    },

                    // ----------------------------------
                    // ETIQUETA
                    // ----------------------------------

                    label: {

                        enabled: true,

                        text: 'Estás aquí',

                        background: '#4354eb',

                        color: '#ffffff',

                        fontSize: 11,

                        fontWeight: 600,

                        padding: '4px 12px',

                        borderRadius: '20px',

                        shadow: '0 2px 8px rgba(0,0,0,.15)'

                    },

                    // ----------------------------------
                    // REBOTE DE CHASKI
                    // ----------------------------------

                    bounce: {

                        enabled: true,

                        duration: 1800,

                        height: 5,

                        timingFunction: 'ease-in-out'

                    },

                    // ----------------------------------
                    // ONDAS DE CHASKI
                    // ----------------------------------

                    pulse: {

                        enabled: true,

                        color: '#ffcc00',

                        duration: 2200,

                        scale: 1.8,

                        waves: 2,

                        delay: 1100,

                        borderWidth: 2,

                        opacity: 0.65,

                        timingFunction: 'ease-out'

                    },

                    // ----------------------------------
                    // POPUP
                    // ----------------------------------

                    popup: {

                        enabled: true,

                        title: '¡Hola! Soy Chaski',

                        description:
                            'Explora tu comunidad, descubre promociones, participa en juegos y gana Yapitas.'

                    }

                },

                // ======================================
                // PRECISIÓN GPS
                // ======================================

                accuracy: {

                    enabled: true,

                    color: '#4354eb',

                    weight: 1,

                    opacity: 0.65,

                    fillColor: '#4354eb',

                    fillOpacity: 0.08

                },

                // ======================================
                // TEXTOS
                // ======================================

                texts: {

                    denied: 'Ubicación bloqueada',

                    granted: 'Ver mi ubicación',

                    pending: 'Permitir ubicación',

                    unavailable: 'Ubicación no disponible'

                }

            }

        };
    </script>
    <script>
        window.MaskanaTranslations = {{ Illuminate\Support\Js::from($maskanaTranslations) }};
    </script>
    @include('cityBook.web.shop-business.partials.filters.assets.js.yapita-business-filter')

    <script>
        window.SocialNetworkConfig = {
            google: {
                enabled: true,
                clientId: @json(config('services.google_modal_register.client_id')),
                endpoint: @json(url('/auth/google/modal'))
            },

            facebook: {
                enabled: false, // Activar cuando configuremos Meta
                appId: null,
                apiVersion: null,
                endpoint: null
            },
            server: {
                enabled: true, // Activar cuando configuremos Meta
                endpoint: @json(url('/auth/server/modal'))
            }
        };
    </script>

    <script src="https://accounts.google.com/gsi/client"
            async defer></script>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ URL::asset($resourcePathServer.'libs/blockui/blockui.min.js') }}"></script>

    <script src="{{ URL::asset($resourcePathServer.'libs/toast/jquery.toast.min.js') }}"
            type='text/javascript'></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    @include('cityBook.web.shop-business.partials.util-whatsapp')

    @include('partials.custom.map-business.map-manager')
    @include('cityBook.web.shop-business.partials.yapita.register.assets.yapita-register-modal')

    @include('cityBook.web.shop-business.partials.business-response-data')
    @include('partials.custom.map-business.maskana-map-location-controller')
    @include('partials.custom.map-business.business-map-controller')
    @include('cityBook.web.shop-business.partials.assets.bottom-sheet-tabs-util')
    @include('cityBook.web.shop-business.partials.assets.prizes-util')

    @include('cityBook.web.shop-business.partials.filters-manager')

    @include('cityBook.web.shop-business.partials.init-process-manager')

@endsection

@section('content')

    <div id="app-management" class="manager-map">


        <input
            type="hidden"
            id="route-business-action"
            value="{{ route('searchNearbyBusinessesShopManager') }}"
        >
        <input
            type="hidden"
            id="search-nearby-routes-manager-action"
            value="{{ route('searchNearbyRoutesManager') }}"
        >
        <input
            type="hidden"
            id="update-location-business-maskana-action"
            value="{{ route('updateLocationBusinessMaskana') }}"
        >
        <input
            type="hidden"
            id="route-detail-manager-action"
            value="{{ route('getRouteManagerById') }}"
        >
        <!-- ==========================================
             MAPA PRINCIPAL
        ========================================== -->

        <div class="business-map-layout">

            <!-- ==========================================
                 MAP SEARCH / SEARCH IN THIS AREA
            ========================================== -->


            <div
                id="yapita-map-search"
                class="yapita-map-search"
                data-role="map-search"
                hidden
            >
                <button
                    type="button"
                    class="yapita-map-search__button"
                    data-role="map-search-apply"
                    aria-label="{{ __('frontend.yapita.map.search.applyAriaLabel') }}"
                >
                    <i
                        class="bi bi-search yapita-map-search__icon"
                        aria-hidden="true"
                    ></i>

                    <span class="yapita-map-search__label">
            {{ __('frontend.yapita.map.search.apply') }}
        </span>
                </button>

                <button
                    type="button"
                    class="yapita-map-search__close"
                    data-role="map-search-dismiss"
                    aria-label="{{ __('frontend.yapita.map.search.dismissAriaLabel') }}"
                    title="{{ __('frontend.yapita.map.search.close') }}"
                >
                    <i
                        class="bi bi-x-lg"
                        aria-hidden="true"
                    ></i>
                </button>
            </div>




            <!-- ======================================
                 DETALLE DE EMPRESA
            ====================================== -->

            <aside
                id="businessDetailAside"
                class="business-map-aside business-map-aside--detail"
                aria-label=" {{ __('frontend.maskana.business.detail') }}"
                aria-hidden="true"
                inert
            >

                <button
                    type="button"
                    class="business-map-aside__close"
                    data-business-aside-close
                    aria-label="{{ __('frontend.maskana.business.close_detail') }}"
                >
                    &times;
                </button>

                <div
                    class="business-map-aside__content"
                    data-business-detail-content
                ></div>

            </aside>

            <!-- ======================================
                 EMPRESAS AGRUPADAS
            ====================================== -->

            <aside
                id="businessGroupAside"
                class="business-map-aside business-map-aside--group"
                aria-label="{{ __('frontend.maskana.businesses.at_location') }}"
                aria-hidden="true"
                inert
            >

                <button
                    type="button"
                    class="business-map-aside__close"
                    data-business-aside-close
                    aria-label="{{ __('frontend.maskana.businesses.close_list') }}"
                >
                    &times;
                </button>

                <div
                    class="business-map-aside__content"
                    data-business-group-content
                ></div>

            </aside>

            <button
                type="button"
                id="maskana-location-button"
                class="maskana-location-button"
                title="Ver mi ubicación"
                aria-label="Ver mi ubicación"
                disabled
            >
                <i class="bi bi-geo-alt"></i>
            </button>
            <div
                id="business-map"
                class="business-map-layout__map"
                aria-label="Mapa de ubicación de empresas"
            ></div>


            <!-- ======================================
                 MENSAJES DEL SISTEMA
            ====================================== -->

            <div
                id="business-map-message"
                class="manager-map__message alert alert-info d-none"
                role="status"
                aria-live="polite"
            ></div>

            <!-- ======================================
                 LOADING
            ====================================== -->

            <div
                id="business-map-loading"
                class="manager-map__loading d-none"
                role="status"
                aria-live="polite"
            >
                <div class="manager-map__loading-content">

                    <div class="manager-map__loading-brand">

                        <div class="manager-map__loading-ring"></div>

                        <img
                            src="{{ asset('public/uploads/frontend/templateBySource/1750454099_logo-one.png') }}"
                            class="manager-map__loading-logo"
                            alt="Yapita"
                            draggable="false"
                        >

                    </div>

                    <div class="manager-map__loading-title">
                        {{ __('frontend.maskana.business.loading') }}...
                    </div>

                    <div class="manager-map__loading-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                </div>
            </div>

        </div>

    </div>

@endsection
@section('aside-manager')
    @include('cityBook.web.shop-business.partials.filters.business-filter-aside')
    @include('cityBook.web.shop-business.partials.aside.yapita-route-detail-aside')

    @include('cityBook.web.shop-business.partials.filters.business-filter')
    @include('cityBook.web.shop-business.partials.aside.yapita-routes-panel')

@endsection
