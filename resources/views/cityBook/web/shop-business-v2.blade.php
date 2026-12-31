@extends('layouts.yapita')
@include('cityBook.web.shop-business-v2.partials.data.configuration-page')
@section('data-css')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet"/>

    @include('cityBook.web.shop-business-v2.partials.assets.css.index')

    @include('partials.custom.map-business.assets.css.map-loading-business')<!----MAP--->
    @include('partials.custom.map-business.assets.css.marker-manager')<!----MAP--->
    @include('cityBook.web.partials.shop-business.routes.details.assets.css-index')<!----DETAILS ROUTE--->

    @include('partials.custom.yapitas.modals.assets.css-intro-manager-yapita')<!----MODAL SPONSER-REGISTER--->
    @include('cityBook.partials.register-modal.assets.index-css')<!----MODAL SPONSER-REGISTER--->
    @include('partials.auth.modals.modal-manager-reward')<!----MODAL SPONSER-REGISTER--->
    <style>
        .business-detail__route-badge {
            display: none;
        }

        .leaflet-top.leaflet-left {
            display: none;
        }
    </style>
    @include('cityBook.web.shop-business-v2.asides.yapita-explore-aside.assets.js-yapita-explore-aside')<!----DETAILS-TASKS-BUSINESS--->
    @include('cityBook.web.shop-business-v2.partials.render-ra.assets.css-manager')<!----AR--->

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

            <span>    {{(__('maskana-filter-select-searching'))}}</span>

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
    @include('partials.custom.map-business.business-map-controller')<!----MAP--->
    @include('cityBook.web.partials.shop-business.assets.utils-manager-main')

    @include('cityBook.web.shop-business-v2.partials.assets.js.index')
    @include('partials.custom.map-business.map-manager')
    @include('cityBook.web.partials.shop-business.assets.yapita-register-modal')<!----MODAL SPONSER-REGISTER--->
    @include('cityBook.partials.register-modal.assets.index-manager-google-auth')<!----DETAILS ROUTE--->

    @include('partials.custom.yapitas.modals.assets.js-intro-manager-yapita')<!----MODAL SPONSER-REGISTER--->
    @include('cityBook.web.partials.shop-business.assets.util-social-network-authentication')<!----MODAL login--->

    @include('cityBook.web.shop-business.partials.business-response-data')
    @include('cityBook.web.partials.shop-business.routes.details.assets.js-index')<!----DETAILS ROUTE--->
    @include('partials.custom.map-business.maskana-map-location-controller')<!----MAP--->

    @include('cityBook.web.shop-business-v2.asides.yapita-explore-aside.assets.js-yapita-explore-aside')<!----DETAILS-TASKS-BUSINESS--->
    @include('cityBook.web.shop-business-v2.partials.render-ra.assets.js-manager')<!----AR--->

    <script>
        $(document).ready(async function () {

            try {

                // ==========================================
                // AUTHENTICATION SERVICE
                // ==========================================

                SocialNetworkLoginUtil.init(
                    window.SocialNetworkConfig
                );

                // ==========================================
                // INITIALIZE YAPITA AUTHENTICATION FORM
                // ==========================================

                YapitaRegisterModal.init({

                    mode: 'login',

                    fields: window.YapitaRegisterFieldsConfig || []

                });

                // ==========================================
                // AUTHENTICATION RESPONSE EVENTS
                // ==========================================

                initSocialLoginEvents();

                // ==========================================
                // GOOGLE AUTHENTICATION
                // ==========================================

                await initGoogleLoginButton();

            } catch (error) {

                console.error(
                    '[Yapita Auth] Error de inicialización:',

                    error
                );

            }

        });

        function initSocialLoginEvents() {
            YapitaRewardModalUtil.init();
            // ==========================================
            // AUTH SUCCESS
            // ==========================================
// ==========================================
// YAPITA - SOCIAL AUTH SUCCESS
// ==========================================

            $(document)
                .off('social:auth:success.maskana')
                .on('social:auth:success.maskana', function (event, detail) {

                    const {provider, response} = detail || {};

                    // ==========================================
                    // 1. VALIDAR AUTENTICACIÓN
                    // ==========================================

                    if (response?.success !== true) {
                        return;
                    }

                    console.log(
                        '[Social Login] Autenticación correcta:',
                        provider,
                        response
                    );

                    // ==========================================
                    // 2. OBTENER INFORMACIÓN
                    // ==========================================

                    const user = response?.data?.user;

                    const gamification = response?.data?.gamification;

                    const isCreate = user?.isCreate === true;

                    const rewardSuccess =
                        gamification?.success === true &&
                        gamification?.data?.reward?.success === true;

                    // ==========================================
                    // 3. USUARIO EXISTENTE
                    // ==========================================

                    if (!isCreate || !rewardSuccess) {

                        window.location.reload();
                        return;
                    }

                    // ==========================================
                    // 4. CERRAR MODAL DE REGISTRO
                    // ==========================================

                    const registerModalElement = document.getElementById(
                        'yapitaRegisterModal'
                    );

                    if (!registerModalElement) {

                        YapitaRewardModalUtil.show(response);

                        return;
                    }

                    const registerModal = bootstrap.Modal.getInstance(
                        registerModalElement
                    );

                    // ==========================================
                    // 5. ESPERAR CIERRE DEL MODAL ANTERIOR
                    // ==========================================

                    if (
                        registerModal &&
                        registerModalElement.classList.contains('show')
                    ) {

                        $(registerModalElement)
                            .one('hidden.bs.modal', function () {

                                YapitaRewardModalUtil.show(response);

                            });

                        registerModal.hide();

                    } else {

                        YapitaRewardModalUtil.show(response);

                    }

                });


            // ==========================================
            // AUTH ERROR
            // ==========================================
            $(document)
                .off('social:auth:error.maskana')
                .on('social:auth:error.maskana', function (event, detail) {

                    console.error('[Social Login] Error:', detail);

                    alert(
                        detail.message ||
                        'No se pudo iniciar sesión. Inténtalo nuevamente.'
                    );
                });
        }
    </script>
    <script>

        $(function () {

            ViewDataRender.configure({

                title: 'Explora Yapita',

                showTechnicalErrors: false,
                // MOSTRAR AUNQUE NO SEA COMPATIBLE
                showARButtonWhenUnsupported: false,

                // EXIGIR CONTEXTO SEGURO
                normalizeLocalhost: true,

                timeouts: {

                    library: 10000,

                    model: 60000,

                    ar: 20000,

                    diagnostic: 8000

                },

                model: {

                    ar: true,

                    showARButton: true,

                    showARButtonWhenUnsupported: false,

                    requireSecureContext: false,

                    arModes: [
                        'webxr',
                        'scene-viewer',
                        'quick-look'
                    ],

                    arPlacement: 'floor',
                    arScale: 'auto',

                    autoRotate: true,
                    autoplay: true,
                    cameraControls: true,

                    shadowIntensity: 1,
                    exposure: 1,

                    arButtonText: 'Ver en mi espacio'

                },

                callbacks: {

                    onClick: function (result) {

                        console.log('CLICK', result);

                        return true;

                    },

                    onOpen: function (result) {

                        console.log('OPEN', result);

                    },

                    onProgress: function (result) {

                        console.log(
                            'PROGRESS',
                            result.progress
                        );

                    },

                    onReady: function (result) {

                        console.log('READY', result);

                    },

                    onARStatus: function (result) {

                        console.log('AR', result);

                    },

                    onError: function (result) {

                        console.log('ERROR', result);

                    },

                    onClose: function (result) {

                        console.log('CLOSE', result);

                    }

                }

            });

        });

    </script>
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

                <span> {{(__('frontend.yapita.map.search.apply'))}}</span>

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

    <div
        class="vdr-viewer__content"
        data-role="content"
    ></div>
    @include('cityBook.web.shop-business.partials.filters.business-filter-aside')
    @include('cityBook.web.shop-business-v2.asides.yapita-explore-aside.yapita-explore-aside')<!----DETAILS-TASKS-BUSINESS--->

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
        class="offcanvas offcanvas-bottom yapita-explore-aside"
        tabindex="-1"
        aria-labelledby="yapita-explore-aside-title"
        data-bs-backdrop="false"
        data-bs-scroll="true"
    >

        {{-- ==========================================
             HEADER
        =========================================== --}}

        <div class="yapita-explore-aside__header">

            {{-- TÍTULO DINÁMICO --}}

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

            {{-- ======================================
                 HEADER ACTIONS
            ======================================= --}}

            <div class="yapita-explore-aside__header-actions">

                {{-- FILTERS SHORTCUT --}}

                <button
                    type="button"
                    id="yapita-explore-aside-filters-trigger"
                    class="yapita-explore-aside__filters-trigger"
                    aria-label="Abrir filtros"
                    aria-controls="yapita-filters-form"
                    title="Filtros"

                >

                    <i
                        class="bi bi-sliders"
                        aria-hidden="true"
                    ></i>

                    <span
                        id="yapita-explore-aside-filters-count"
                        class="yapita-explore-aside__filters-count"
                        hidden
                    >0</span>

                </button>

                {{-- CLOSE ASIDE --}}

                <button
                    type="button"
                    class="yapita-explore-aside__close"
                    data-bs-dismiss="offcanvas"
                    aria-label="Cerrar"
                >

                    <i
                        class="bi bi-x-lg"
                        aria-hidden="true"
                    ></i>

                </button>

            </div>

        </div>

        {{-- ==========================================
             BODY DINÁMICO
        =========================================== --}}

        <div
            id="yapita-explore-aside-body"
            class="offcanvas-body yapita-explore-aside__body"
        ></div>

        {{-- ==========================================
             FORMULARIO DE FILTROS
        =========================================== --}}

        <form
            id="yapita-filters-form"
            class="yapita-explore-aside__form"
            hidden
        >

            {{-- CAMPOS DINÁMICOS --}}

            <div
                id="yapita-filters-fields"
                class="yapita-explore-aside__fields"
            ></div>

            {{-- FOOTER --}}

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
@section('data-modal')
    @include('cityBook.web.shop-business.partials.yapita.register.modal')<!----MODAL SPONSER-REGISTER--->
    @include('partials.custom.yapitas.modals.intro-manager-yapita')<!----MODAL SPONSER-REGISTER--->
    @include('frontend.web.homePage.modals.modal-task-details')

@endsection
