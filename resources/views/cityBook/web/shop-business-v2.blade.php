@extends('layouts.yapita')

{{-- ==========================================
     IDENTIDAD DE LA PÁGINA - HATUNA
========================================== --}}

@section('site-name', 'Yapita')

@section('theme-color', '#143BCC')

@section('status-bar-color', '#143BCC')

@section('background-color', '#FFFFFF')

@section('body-class', 'yapita-layout--map')

{{-- ==========================================
     SEO PRINCIPAL
========================================== --}}

@section('title',
    'HATUNA | Comercio local en Otavalo — Yapita'
)

@section('meta-description',
    'Descubre negocios, productos y servicios locales en Otavalo. Con HATUNA de Yapita, cada compra fortalece la comunidad, la reciprocidad y nuestra identidad andina.'
)

@section('meta-author', 'Yapita')

@section('meta-robots',
    app()->environment('production')
        ? 'index, follow, max-image-preview:large'
        : 'noindex, nofollow'
)

@section('meta-canonical',
    url('es/shop-business')
)

{{-- ==========================================
     IMAGEN PRINCIPAL
========================================== --}}

@section('meta-image',
    asset('public/yapitas/assets/meta/hatuna-og.png')
)

@section('meta-image-alt',
    'HATUNA de Yapita: comercio local, reciprocidad y comunidad entre artesanos y productores locales.'
)

{{-- ==========================================
     OPEN GRAPH
     Facebook, WhatsApp y otras plataformas
========================================== --}}

@section('og-title',
    'HATUNA | Más que comprar y vender, compartimos vida'
)

@section('og-description',
    'Conecta con nuestros productores, artesanos y negocios locales. Descubre una nueva forma de comerciar que fortalece nuestra comunidad y valora nuestra identidad andina.'
)

@section('og-type', 'website')

@section('og-locale', 'es_EC')

{{-- ==========================================
     TWITTER / X
========================================== --}}

@section('twitter-card', 'summary_large_image')

@section('twitter-title',
    'HATUNA | Compartimos vida con Yapita'
)

@section('twitter-description',
    'Descubre el comercio local de Otavalo y fortalece nuestra comunidad. Más que comprar y vender, compartimos vida.'
)

{{-- ==========================================
     METADATOS ADICIONALES
========================================== --}}

@section('data-meta')

    <meta property="og:image:width" content="1600">
    <meta property="og:image:height" content="837">
    <meta property="og:image:type" content="image/png">
@endsection
@section('data-css')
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
    @include('cityBook.web.shop-business-v2.partials.assets.css.index')

    @include('partials.custom.map-business.assets.css.map-loading-business')<!----MAP--->
    @include('partials.custom.map-business.assets.css.marker-manager')<!----MAP--->
    @include('cityBook.web.partials.shop-business.routes.details.assets.css-index')<!----DETAILS ROUTE--->

@endsection

@section('data-content')

    @include('cityBook.web.partials.shop-business.actions')

    <div
        id="yapita-map-manager"
        class="yapita-map manager-map"
    >

        {{-- MAPA PRINCIPAL --}}

        <div

            id="business-map"

            class="yapita-map__canvas business-map-layout__map"

            aria-label="Mapa de exploración Yapita"

        ></div>

        {{-- ESTADO DE CARGA --}}

        <div

            id="business-map-loading"

            class="yapita-map__loading d-none"

            role="status"

        >

            <span class="spinner-border spinner-border-sm"
                  aria-hidden="true">
            </span>

            <span>Buscando...</span>

        </div>

        {{-- MENSAJES --}}

        <div

            id="business-map-message"

            class="yapita-map__message alert d-none"

            role="status"

        ></div>

    </div>

@endsection


@section('data-js')
    @include('cityBook.web.partials.shop-business.assets.utils-manager-main')

    @include('cityBook.web.shop-business-v2.partials.assets.js.index')
    @include('partials.custom.map-business.map-manager')
    @include('cityBook.web.partials.shop-business.assets.yapita-register-modal')
    @include('cityBook.web.shop-business.partials.business-response-data')
    @include('cityBook.web.partials.shop-business.routes.details.assets.js-index')<!----DETAILS ROUTE--->
    @include('partials.custom.map-business.maskana-map-location-controller')<!----MAP--->
    @include('partials.custom.map-business.business-map-controller')<!----MAP--->



@endsection

@section('data-floating')

    <div
        id="yapita-explore"
        class="yapita-explore"
    >
        <div

            id="yapita-map-search"

            class="yapita-map-search"

            hidden

        >

            <button

                type="button"

                class="yapita-map-search__apply"

                data-role="map-search-apply"

            >

                <i class="bi bi-search"></i>

                <span>Buscar en esta zona</span>

            </button>

            <button

                type="button"

                class="yapita-map-search__dismiss"

                data-role="map-search-dismiss"

                aria-label="Cerrar"

            >

                <i class="bi bi-x-lg"></i>

            </button>

        </div>
        {{-- ==================================
             COMPONENTE BUSCADOR
        =================================== --}}

        <form
            id="yapita-search"
            class="yapita-search"
            role="search"
            autocomplete="off"
        >

            {{-- EJECUTAR BÚSQUEDA --}}

            <button
                type="submit"
                id="yapita-search-submit"
                class="yapita-search__submit"
                aria-label="Buscar"
            >

                <i class="bi bi-search"
                   aria-hidden="true"></i>

            </button>

            {{-- INPUT DINÁMICO --}}

            <input

                type="search"

                id="yapita-search-input"

                class="yapita-search__input"

                placeholder="Buscar negocios, productos o servicios"

                aria-label="Buscar negocios, productos o servicios"

                enterkeyhint="search"

                autocomplete="off"

            >

            {{-- LIMPIAR BÚSQUEDA --}}

            <button

                type="button"

                id="yapita-search-clear"

                class="yapita-search__clear"

                aria-label="Limpiar búsqueda"

                hidden
            >

                <i class="bi bi-x-lg"
                   aria-hidden="true"></i>

            </button>

            {{-- ==============================
                 COMPONENTE FILTROS
            =============================== --}}

            <div
                id="yapita-filters"
                class="yapita-filters"
            >

                <button

                    type="button"

                    id="yapita-filters-trigger"

                    class="yapita-filters__trigger"

                    aria-label="Abrir filtros"

                    aria-controls="yapita-explore-aside"

                >

                    <i class="bi bi-sliders"
                       aria-hidden="true"></i>

                    <span

                        id="yapita-filters-count"

                        class="yapita-filters__count"

                        hidden

                    >0</span>

                </button>

            </div>

        </form>

        {{-- ==================================
             COMPONENTE NAVEGACIÓN PRINCIPAL
        =================================== --}}

        <nav

            id="yapita-navigation"

            class="yapita-navigation"

            aria-label="Navegación principal"

        >

            {{-- GENERADO DINÁMICAMENTE --}}

        </nav>

    </div>

@endsection

@push('asides')
    @include('cityBook.web.shop-business.partials.filters.business-filter-aside')

    @include('cityBook.web.shop-business.partials.filters.business-filter')
    @include('cityBook.web.shop-business.partials.aside.yapita-routes-panel')

    @include('cityBook.web.partials.shop-business.routes.details.aside-route-detail-aside')<!----DETAILS ROUTE--->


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

    <aside

        id="yapita-explore-aside"

        class="offcanvas offcanvas-bottom
               yapita-explore-aside"

        tabindex="-1"

        aria-labelledby="yapita-explore-aside-title"

        data-bs-backdrop="false"

        data-bs-scroll="true"

    >

        {{-- HEADER --}}

        <div class="yapita-explore-aside__header">

            <div class="yapita-explore-aside__heading">

                <i
                    id="yapita-explore-aside-icon"
                    class="yapita-explore-aside__icon"
                    aria-hidden="true"
                ></i>

                <h2
                    id="yapita-explore-aside-title"
                    class="yapita-explore-aside__title"
                ></h2>

            </div>

            <button

                type="button"

                class="yapita-explore-aside__close"

                data-bs-dismiss="offcanvas"

                aria-label="Cerrar"

            >

                <i class="bi bi-x-lg"
                   aria-hidden="true"></i>

            </button>

        </div>

        {{-- BODY DINÁMICO --}}

        <div

            id="yapita-explore-aside-body"

            class="offcanvas-body
                   yapita-explore-aside__body"

        ></div>

        {{-- FORMULARIO DE FILTROS --}}

        <form
            id="yapita-filters-form"
            class="yapita-explore-aside__form"
            hidden
        >

            <div
                id="yapita-filters-fields"
                class="yapita-explore-aside__fields"
            ></div>

            <div class="yapita-explore-aside__footer">

                <button
                    type="button"
                    id="yapita-filters-reset"
                    class="yapita-explore-aside__button
                           yapita-explore-aside__button--secondary"
                >

                    Limpiar

                </button>

                <button
                    type="submit"
                    class="yapita-explore-aside__button
                           yapita-explore-aside__button--primary"
                >

                    Aplicar filtros

                </button>

            </div>

        </form>

    </aside>

@endpush
