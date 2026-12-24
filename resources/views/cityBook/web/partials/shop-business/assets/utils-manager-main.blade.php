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
<script
    id="yapita-discovery-feedback-js"
    data-module="home"
    data-component="discovery-feedback"
>

    var YapitaDiscoveryFeedback = {

        // ==========================================
        // CONFIGURATION
        // ==========================================

        config: {

            shopping: {

                singular: 'negocio encontrado',

                plural: 'negocios encontrados',

                empty: 'No se encontraron negocios en esta zona.'

            },

            events: {

                singular: 'evento encontrado',

                plural: 'eventos encontrados',

                empty: 'No se encontraron eventos en esta zona.'

            },

            routes: {

                singular: 'ruta encontrada',

                plural: 'rutas encontradas',

                empty: 'No se encontraron rutas en esta zona.'

            }

        },

        namespace: '.yapitaDiscoveryFeedback',

        // ==========================================
        // INITIALIZATION
        // ==========================================

        init: function () {

            this.bindEvents();

            return this;

        },

        // ==========================================
        // GLOBAL EVENTS
        // ==========================================

        bindEvents: function () {

            var self = this;

            $(document)

                .off(this.namespace)

                .on(

                    'yapita:routes:loaded' + this.namespace

                    + ' yapita:events:loaded' + this.namespace,

                    function (event, data) {

                        self.onLoaded(data);

                    }

                )

                .on(

                    'yapita:routes:error' + this.namespace

                    + ' yapita:events:error' + this.namespace,

                    function (event, data) {

                        self.onError(data);

                    }

                );

        },

        // ==========================================
        // VALIDATE ACTIVE MODE
        // ==========================================

        isActive: function (mode) {

            return (

                YapitaExplore.state.activeMode === mode

                && !mapSearchState.userDragging

                && !mapSearchState.pendingCenter

            );

        },

        // ==========================================
        // RESULTS LOADED
        // ==========================================

        onLoaded: function (data = {}) {

            if (!this.isActive(data.mode)) {

                return;

            }

            // Mostrar únicamente para la primera página.

            if (Number(data.current) !== 1) {

                return;

            }

            this.show(

                data.mode,

                data.total

            );

        },

        // ==========================================
        // SHOW RESULTS MESSAGE
        // ==========================================

        show: function (mode, total) {

            var config = this.config[mode];

            if (!config) {

                return;

            }

            if (

                total === null ||

                total === undefined ||

                total === ''

            ) {

                return;

            }

            total = Number(total);

            if (!Number.isInteger(total) || total < 0) {

                return;

            }

            // ======================================
            // EMPTY RESULTS
            // ======================================

            if (total === 0) {

                showBusinessMessage(

                    config.empty,

                    'info'

                );

                return;

            }

            // ======================================
            // FOUND RESULTS
            // ======================================

            var message = total + ' ' +

                (

                    total === 1

                        ? config.singular

                        : config.plural

                ) +

                ' en esta zona.';

            showBusinessMessage(

                message,

                'success'

            );

        },

        // ==========================================
        // ERROR MESSAGE
        // ==========================================

        onError: function (data = {}) {

            if (!this.isActive(data.mode)) {

                return;

            }

            if (Number(data.current) !== 1) {

                return;

            }

            showBusinessMessage(

                data.message ||

                'No fue posible consultar esta zona.',

                'warning'

            );

        },

        // ==========================================
        // CLEAR MESSAGE
        // ==========================================

        clear: function () {

            clearBusinessMessage();

        },

        // ==========================================
        // DESTROY
        // ==========================================

        destroy: function () {

            $(document).off(this.namespace);

            this.clear();

        }

    };

    // ==========================================
    // GLOBAL INITIALIZATION
    // ==========================================

    $(function () {

        YapitaDiscoveryFeedback.init();

    });

</script>
<script>
    var radiusKmInit = 2;
    var $categories = <?php echo json_encode($categories) ?>;
    var $userGamification = <?php echo json_encode($userGamification) ?>;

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
@include('cityBook.web.shop-business.partials.filters.assets.js.yapita-business-filter')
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
