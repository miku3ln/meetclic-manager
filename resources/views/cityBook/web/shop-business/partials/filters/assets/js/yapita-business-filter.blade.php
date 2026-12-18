@include('cityBook.web.shop-business.partials.filters.assets.js.yapita-routes-filters')
@include('cityBook.web.shop-business.partials.aside.assets.yapita-routes-panel.js-main')
@include('cityBook.web.shop-business.partials.aside.assets.yapita-route-detail-aside.js-main')

<script id="util">


    function getActiveDiscoveryMode() {

        if (
            typeof yapitaBusinessFilter === 'undefined' ||
            !yapitaBusinessFilter ||
            yapitaBusinessFilter.isDestroyed
        ) {
            // Do not assume Shop before initialization.
            return '';
        }

        return String(
            yapitaBusinessFilter
                .getFilters()
                .discoveryMode ?? ''
        );
    }




    function searchDiscoveryInCurrentArea({
                                              center = null,
                                              searchShop = null,
                                              searchEvents = null
                                          } = {}) {

        const mode = getActiveDiscoveryMode();

        if (!yapitaBusinessFilter ||
            yapitaBusinessFilter.isDestroyed) {
            return false;
        }

        const filters = yapitaBusinessFilter.getFilters();

        const position =
            center || mapController?.map?.getCenter?.();

        if (!position ||
            !isValidMapSearchCenter(position)) {
            return false;
        }

        const latitude = Number(position.lat);
        const longitude = Number(position.lng);

        switch (mode) {

            case 'routes':

                return YapitaRoutesListManager.search({
                    searchPhrase: filters.searchQuery || '',
                    radiusKm: filters.extra?.radius ?? 6,
                    latitude,
                    longitude,
                    type_shortcut: [],
                    adventure_type: []
                }) != null;

            case 'shop':

                if (typeof searchShop !== 'function') {
                    return false;
                }

                return searchShop(
                    filters,
                    { latitude, longitude }
                ) !== false;

            case 'events':

                return typeof searchEvents === 'function'
                    ? searchEvents(
                    filters,
                    { latitude, longitude }
                ) !== false
                    : false;

            default:
                return false;
        }
    }


    function clearRoutesDiscovery() {

        // Invalidate previous responses and stop pagination.
        YapitaRoutesListManager.stop();

        // Reset maps, cards, counters and scroll.
        YapitaRoutesListManager.resetResults({
            keepFooter: false,
            keepPanelOpen: false,
            showLoading: false
        });

        // Do not preserve old search parameters.
        YapitaRoutesListManager.filters = {};

        // Reset shared counter.
        if (
            typeof yapitaBusinessFilter !== 'undefined' &&
            yapitaBusinessFilter &&
            !yapitaBusinessFilter.isDestroyed
        ) {
            yapitaBusinessFilter.setResults(0);
        }

        setRoutesMapLoading(false);
    }



    function clearBusinessMapForRoutes() {

        // Cancel pending business responses.
        businessRequestSequence++;

        if (
            businessRequest &&
            businessRequest.readyState !== 4
        ) {
            businessRequest.abort();
        }

        businessRequest = null;

        if (!mapController || !businessMapInitialized) {
            return;
        }

        // Close business details and grouped markers.
        mapController.closeAsides();

        // Clear business markers without destroying Leaflet.
        mapController.setBusinesses([], {
            fitOnRender: false,
            closeAsides: false
        });

        // Clear stale business data.
        businesses = [];

        if (typeof managerBusiness !== 'undefined') {
            managerBusiness.data = [];
        }
    }

    function setRoutesMapLoading(loading) {

        // Reuse your existing manager-map loading.
        setBusinessLoading(loading);

        $('#business-map-loading')
            .find('.manager-map__loading-title')
            .text(
                loading
                    ? 'Descubriendo rutas...'
                    : 'Cargando empresas...'
            );
    }

</script>
<script>
    var allowInitLoad = false;
    const YapitaBusinessFilterConfigVersion = {


// ==========================================
// DISCOVERY OPTIONS
// ==========================================


        discovery: {
            enabled: true,

            // SHOP SELECTED BY DEFAULT
            defaultValue: 'shop',

            options: [
                {
                    id: 'shop',
                    name: @json(__('frontend.yapita.filters.discovery.shop')),
                    description: @json(__('frontend.yapita.filters.discovery.shopDescription')),
                    icon: 'bi-bag',
                    contentType: 'business',
                    filterMode: 'business',
                    color: {
                        background: '#fdeaf1',
                        text: '#92214e',
                        border: 'transparent'
                    },
                    hover: {
                        background: '#fbdce9',
                        text: '#92214e',
                        border: '#eba3c1'
                    },
                    active: {
                        background: '#fbd5e5',
                        text: '#92214e',
                        border: '#d5578f'
                    }
                },
                {
                    id: 'events',
                    name: @json(__('frontend.yapita.filters.discovery.events')),
                    description: @json(__('frontend.yapita.filters.discovery.eventsDescription')),
                    icon: 'bi-calendar-event',

                    contentType: 'event',
                    filterMode: 'events',

                    color: {
                        background: '#fff5df',
                        text: '#894000',
                        border: 'transparent'
                    },
                    hover: {
                        background: '#ffedc4',
                        text: '#894000',
                        border: '#f5c56c'
                    },
                    active: {
                        background: '#ffebbd',
                        text: '#894000',
                        border: '#e6a22b'
                    }
                },
                {
                    id: 'routes',
                    name: @json(__('frontend.yapita.filters.discovery.routes')),
                    description: @json(__('frontend.yapita.filters.discovery.routesDescription')),
                    icon: 'bi-signpost-split',

                    contentType: 'route',
                    filterMode: 'routes',

                    color: {
                        background: '#eaf3ff',
                        text: '#123a96',
                        border: 'transparent'
                    },
                    hover: {
                        background: '#dceaff',
                        text: '#123a96',
                        border: '#95b8ff'
                    },
                    active: {
                        background: '#dbeaff',
                        text: '#123a96',
                        border: '#4263eb'
                    }
                }
            ]
        },


        carousel: {

            enabled: true,

            category: {

                enabled: true,

                items: 4,

                margin: 8,

                slideBy: 1,

                autoWidth: false,

                loop: false,

                rewind: false,

                nav: true,

                dots: false,

                mouseDrag: true,

                touchDrag: true,

                autoplay: false,

                smartSpeed: 250,

                responsive: {

                    0: {
                        items: 4
                    },

                    576: {
                        items: 4
                    },

                    768: {
                        items: 4
                    }
                }
            },

            subcategory: {

                enabled: true,

                items: 3,

                margin: 8,

                slideBy: 1,

                autoWidth: true,

                loop: false,

                rewind: false,

                nav: true,

                dots: false,

                mouseDrag: true,

                touchDrag: true,

                autoplay: false,

                smartSpeed: 250
            }
        },
        selector: '#yapita-business-filter',
        debounce: 400,
        initialResults: 0,
        emitOnInit: true,
        // =========================================
        // FIXED / STICKY
        // =========================================
        sticky: {
            enabled: true,
            headerSelector: '.main-header',
            autoTop: true,
            forceHeaderHeight: true,
            offset: 0,
            top: 0,
            zIndex: 1020,
            scrollContainerSelector: '.content-render-process'
        },
        // =========================================
        // CHILD / ASIDE
        // =========================================
        aside: {
            selector: '#yapita-business-filter-aside',
            backdrop: true,
            keyboard: true,
            scroll: false
        },
        // =========================================
        // FEATURES
        // =========================================
        features: {
            search: true,
            businessTypes: true,
            categories: true,
            moreFilters: true,
            activeFilters: true,
            clearButton: true
        },
        // =========================================
        // TEXTS
        // =========================================
        texts: {

            // SUBCATEGORIES
            subcategoryLabel: @json(__('maskana-filter-subcategory-label')),
            subcategoryPlaceholder: @json(__('maskana-filter-subcategory-placeholder')),
            subcategoryHelp: @json(__('maskana-filter-subcategory-help')),
            subcategoryEmptyHelp: @json(__('maskana-filter-subcategory-empty-help')),
            subcategoryNoResults: @json(__('maskana-filter-subcategory-no-results')),
            subcategorySelected: @json(__('maskana-filter-subcategory-selected')),

            // SELECT2
            selectNoResults: @json(__('maskana-filter-select-no-results')),
            selectSearching: @json(__('maskana-filter-select-searching')),

            // DISTANCE
            distancePrefix: @json(__('maskana-filter-distance-prefix')),
            diameterLabel: @json(__('maskana-filter-diameter-label')),
            distanceDescription: @json(__('maskana-filter-distance-description')),

            // PARENT
            searchPlaceholder: @json(__('maskana-filter-search-placeholder')),
            searchLabel: @json(__('maskana-filter-search-label')),
            clearSearch: @json(__('maskana-filter-clear-search')),
            moreFilters: @json(__('maskana-filter-more-filters')),
            activeFilters: @json(__('maskana-filter-active-filters')),
            resultsLabel: @json(__('maskana-filter-results-label')),
            clearAll: @json(__('maskana-filter-clear-all')),
            removeFilter: @json(__('maskana-filter-remove-filter')),

            // CHILD
            moreTitle: @json(__('maskana-filter-more-title')),
            moreDescription: @json(__('maskana-filter-more-description')),
            typeLabel: @json(__('maskana-filter-type-label')),
            categoryLabel: @json(__('maskana-filter-category-label')),
            categoryPlaceholder: @json(__('maskana-filter-category-placeholder')),
            clear: @json(__('maskana-filter-clear')),
            apply: @json(__('maskana-filter-apply')),
            closeMore: @json(__('maskana-filter-close-more'))

        },
        // =========================================
        // DEFAULT VALUES
        // =========================================
        defaults: {
            discoveryMode: 'shop',
            searchQuery: '',
            businessType: null,
            categoryId: null,
            subcategoryIds: [],
            extra: {
                onlyPromotions: false,
                radius: 6
            }
        },
        emptyValues: {
            discoveryMode: 'shop',
            searchQuery: '',
            businessType: null,
            categoryId: null,
            subcategoryIds: [],
            extra: {
                onlyPromotions: false,
                radius: 6
            }
        },
        // =========================================
        // BUSINESS TYPES
        // =========================================
        businessTypes: [
            {
                id: 1,
                value: 'PRODUCTS',
                label: @json(__('maskana-filter-products')),
                icon: 'bi-cart3'
            },
            {
                id: 2,
                value: 'SERVICES',
                label: @json(__('maskana-filter-services')),
                icon: 'bi-wrench-adjustable'
            },
            {
                id: 3,
                value: 'BOTH',
                label: @json(__('maskana-filter-both')),
                icon: 'bi-layers'
            }

        ],
        // =========================================
        // CATEGORIES / SUBCATEGORIES
        // =========================================
        categories: $categories,
        // =========================================
        // EXTRA FILTERS
        // =========================================
        extraFilters: [
            {
                key: 'onlyPromotions',
                type: 'switch',
                label: @json(__('maskana-filter-promotions-label')),
                activeLabel: @json(__('maskana-filter-promotions-active-label')),
                description: @json(__('maskana-filter-promotions-description')),
                icon: 'bi-percent',
                defaultValue: false,
                emptyValue: false,
                enabled: true
            },
// DISTANCE
            {
                key: 'radius',
                type: 'range',
                label: @json(__('maskana-filter-radius-label')),
                description: @json(__('maskana-filter-radius-description')),
                icon: 'bi-geo-alt',
                unit: 'km',
                min: 1,
                max: 20,
                step: 1,
                marks: [1, 5, 10, 15, 20],
                defaultValue: 6,
                emptyValue: 6,
                enabled: true,
                alwaysVisible: true
            }
        ],

        // ==========================================
        // EVENTS - DISCOVERY REQUEST ROUTER
        // ==========================================

        onChange: function (filters, metadata) {

            const self = this;

            // ==========================================
            // VALIDATE CURRENT REVISION
            // ==========================================

            if (
                self.isDestroyed ||
                metadata.revision !== self.revision
            ) {
                return;
            }

            // Do not convert an unselected mode into Shop.
            const discoveryMode = String(
                filters.discoveryMode ?? ''
            );

            const action = metadata.action || 'change';

            console.log(
                '[Yapita Discovery] Mode:',
                discoveryMode
            );

            console.log(
                '[Yapita Discovery] Action:',
                action
            );

            // ==========================================
            // PRESERVE EXISTING INITIAL LOAD
            // ==========================================

            if (!allowInitLoad) {

                allowInitLoad = true;

                // Your existing startup process loads Shop.
                if (action === 'init') {
                    return;
                }
            }

            // ==========================================
            // MODE TRANSITION
            // ==========================================

            const previousMode =
                window.yapitaDiscoveryPreviousMode ?? 'shop';

            const modeChanged =
                previousMode !== discoveryMode;

            // ==========================================
            // EXIT PREVIOUS MODE
            // ==========================================

            if (modeChanged) {

                // ------------------------------
                // LEAVING ROUTES
                // ------------------------------

                if (previousMode === 'routes') {

                    clearRoutesDiscovery();
                }

                // ------------------------------
                // LEAVING SHOP
                // ------------------------------

                if (previousMode === 'shop') {

                    // Cancel Shop requests and clear
                    // business markers.
                    clearBusinessMapForRoutes();
                }

                // ------------------------------
                // LEAVING EVENTS
                // ------------------------------

                if (previousMode === 'events') {

                    // Future Events cleanup.
                    // YapitaEventsManager?.clear();
                }
            }

            window.yapitaDiscoveryPreviousMode =
                discoveryMode;

            // ==========================================
            // ROUTES
            // ==========================================

            if (discoveryMode === 'routes') {

                // Show footer immediately when entering.
                if (modeChanged) {
                    YapitaRoutesBottomSheet.enterRoutesMode();
                }

                // Search always starts from page 1.
                // ListManager handles cancellation,
                // pagination and rendering.
                YapitaRoutesListManager.search({

                    searchPhrase:
                        filters.searchQuery || '',

                    radiusKm:
                        filters.extra?.radius ?? 6,

                    type_shortcut: [],

                    adventure_type: []
                });

                return;
            }

            // ==========================================
            // EVENTS
            // ==========================================

            if (discoveryMode === 'events') {

                if (modeChanged) {

                    self.setResults(0);

                    console.log(
                        '[Yapita Events] Entering events mode.'
                    );
                }

                // Future event-specific request:
                //
                // YapitaEventsManager.search({
                //     searchPhrase: filters.searchQuery || '',
                //     radiusKm: filters.extra?.radius ?? 6
                // });
                //
                // It must not call updateBusinessFilters().

                return;
            }

            // ==========================================
            // SHOP
            // ==========================================

            if (discoveryMode === 'shop') {

                // Reset stale counts when returning
                // from Routes or Events.
                if (modeChanged) {
                    self.setResults(0);
                }

                const params = {

                    searchQuery:
                    filters.searchQuery,

                    type:
                    filters.businessType,

                    categoryId:
                    filters.categoryId,

                    onlyPromotions:
                    filters.extra.onlyPromotions,

                    radiusKm:
                    filters.extra.radius,

                    subcategoryIds:
                    filters.subcategoryIds,

                    discoveryMode:
                    filters.discoveryMode,

                    discoverySubcategoryIds:
                        self.getDiscoverySubcategoryIds(
                            filters.discoveryMode
                        )
                };

                console.log(
                    '[Yapita Shop] Params:',
                    params
                );

                // Preserve the existing Shop process.
                updateBusinessFilters(params);

                return;
            }

            // ==========================================
            // NO DISCOVERY SELECTED / UNKNOWN MODE
            // ==========================================

            if (modeChanged) {
                self.setResults(0);
            }

            console.log(
                '[Yapita Discovery] No active loader.'
            );
        },

    };
    // =========================================================
    // YAPITA BUSINESS FILTER - CONFIGURATION
    // =========================================================
    // =========================================================
    // YAPITA BUSINESS FILTER - CORE
    // =========================================================
    class YapitaBusinessFilter {
        // =====================================================
// GET AVAILABLE CATEGORIES BY DISCOVERY
// =====================================================


        // =====================================================
        // GET AVAILABLE CATEGORIES BY DISCOVERY
        // =====================================================
        getAvailableCategories(
            mode = this.state?.discoveryMode ?? ''
        ) {

            const categories = Array.isArray(this.config.categories)
                ? this.config.categories
                : [];

            const discovery = this.config.discovery?.enabled !== false
                ? this.getDiscoveryOption(mode)
                : null;

            // ================================================
            // WITHOUT DISCOVERY OR IN SHOP MODE
            // ================================================
            // SHOP:
            // Show ALL categories and ALL subcategories,
            // preserving the original business behavior.
            //
            // null = no restrictions
            // ================================================

            if (
                !discovery ||
                mode === 'shop' ||
                discovery.subcategoryIds === null ||
                discovery.subcategoryIds === undefined
            ) {
                return categories;
            }

            // ================================================
            // OTHER DISCOVERY MODES
            // ================================================

            const ids = Array.isArray(discovery.subcategoryIds)
                ? discovery.subcategoryIds
                : [];

            // [] = no business subcategories allowed.
            // Events and routes will use their own filters.

            if (ids.length === 0) {
                return [];
            }

            const allowedIds = new Set(
                ids.map(String)
            );

            return categories
                .map(category => {

                    const subcategories = Array.isArray(category.subcategories)
                        ? category.subcategories
                        : [];

                    return {
                        ...category,

                        subcategories: subcategories.filter(
                            subcategory =>
                                allowedIds.has(String(subcategory.id))
                        )
                    };
                })
                .filter(category =>
                    category.subcategories.length > 0
                );
        }


// =====================================================
// GET AVAILABLE CATEGORY
// =====================================================

        getAvailableCategory(
            categoryId,
            mode = this.state?.discoveryMode ?? ''
        ) {

            return this.getAvailableCategories(mode)

                .find(category =>
                    String(category.id) === String(categoryId)
                ) || null;
        }

// =====================================================
// GET AVAILABLE SUBCATEGORIES
// =====================================================

        getAvailableSubcategories(
            categoryId,
            mode = this.state?.discoveryMode ?? ''
        ) {

            const category = this.getAvailableCategory(
                categoryId,
                mode
            );

            return category?.subcategories || [];
        }

        // =====================================================
// LIVE FILTERS - APPLY WITHOUT CLOSING ASIDE
// =====================================================

// ==========================================
// GET DISCOVERY OPTION
// ==========================================

        getDiscoveryOption(id) {

            return (this.config.discovery?.options || [])
                .find(option => option.id === id) || null;
        }

// ==========================================
// GET DISCOVERY SUBCATEGORY IDS
// ==========================================


        // =====================================================
        // GET DISCOVERY SUBCATEGORY IDS
        // =====================================================
        getDiscoverySubcategoryIds(
            mode = this.state.discoveryMode
        ) {

            const option = this.getDiscoveryOption(mode);

            if (!option) {
                return null;
            }

            // null = ALL business subcategories
            if (
                option.subcategoryIds === null ||
                option.subcategoryIds === undefined
            ) {
                return null;
            }

            // [] = no categories for this discovery mode
            return Array.isArray(option.subcategoryIds)
                ? [...option.subcategoryIds]
                : [];
        }


// ==========================================
// INITIALIZE DISCOVERY OPTIONS
// ==========================================

        initDiscoveryOptions() {

            const $container = this.parent.discovery;

            if (!$container.length) {
                return this;
            }

            const config = this.config.discovery || {};

            $container.prop(
                'hidden',
                config.enabled === false
            );

            $container.empty();

            if (config.enabled === false) {
                return this;
            }

            (config.options || []).forEach(option => {

                const $button = $('<button>', {
                    type: 'button',
                    class: 'yapita-business-filter__discovery-item',
                    'data-role': 'discovery-option',
                    'data-value': option.id,
                    'aria-pressed': 'false',
                    'aria-label': option.name +
                        (option.description
                            ? ': ' + option.description
                            : ''),
                    title: option.description || option.name
                });

                const colors = {
                    '--discovery-bg':
                    option.color?.background,

                    '--discovery-text':
                    option.color?.text,

                    '--discovery-border':
                    option.color?.border,

                    '--discovery-hover-bg':
                    option.hover?.background,

                    '--discovery-hover-text':
                    option.hover?.text,

                    '--discovery-hover-border':
                    option.hover?.border,

                    '--discovery-active-bg':
                    option.active?.background,

                    '--discovery-active-text':
                    option.active?.text,

                    '--discovery-active-border':
                    option.active?.border
                };

                Object.entries(colors).forEach(
                    ([property, value]) => {

                        if (typeof value === 'string' && value) {

                            $button[0].style.setProperty(
                                property,
                                value
                            );
                        }
                    }
                );

                const $icon = $('<i>', {
                    class: [
                        'bi',
                        option.icon || 'bi-grid',
                        'yapita-business-filter__discovery-icon'
                    ].join(' '),
                    'aria-hidden': 'true'
                });

                const $name = $('<span>', {
                    class: 'yapita-business-filter__discovery-name',
                    text: option.name
                });

                $button.append(
                    $icon,
                    $name
                );

                $container.append($button);
            });

            this.renderDiscoveryOptions();

            return this;
        }

// ==========================================
// RENDER DISCOVERY SELECTED STATE
// ==========================================

        renderDiscoveryOptions() {

            if (!this.parent.discovery?.length) {
                return this;
            }

            const activeMode = this.state.discoveryMode;

            this.parent.discovery
                .find('[data-role="discovery-option"]')
                .each(function () {

                    const $button = $(this);

                    const active =
                        $button.attr('data-value') === activeMode;

                    $button.toggleClass(
                        'yapita-business-filter__discovery-item--active',
                        active
                    );

                    $button.attr(
                        'aria-pressed',
                        active ? 'true' : 'false'
                    );
                });

            return this;
        }

// ==========================================
// SET DISCOVERY MODE
// ==========================================


        setDiscoveryMode(
            mode,
            action = 'discovery-change'
        ) {

            if (
                this.isDestroyed ||
                this.config.discovery?.enabled === false
            ) {
                return this;
            }

            const option = this.getDiscoveryOption(mode);

            if (mode && !option) {
                return this;
            }

            const currentMode = this.state.discoveryMode;

            // Clicking the same mode again unselects it.
            const nextMode = currentMode === mode
                ? ''
                : option?.id ?? '';

            if (currentMode === nextMode) {
                return this;
            }

            // Clear only mode-dependent filters.
            // Preserve the user's configured radius.
            return this.setFilters(
                {
                    discoveryMode: nextMode,

                    searchQuery: '',

                    businessType: null,

                    categoryId: null,

                    subcategoryIds: [],

                    extra: {
                        onlyPromotions: false
                    }
                },
                action
            );
        }


        applyLiveFilters(action = 'live-filter') {

            if (!this.draft || this.isDestroyed) {
                return this;
            }

            this.cancelSearchTimer();

            const nextState = this.clone(this.draft);

            // Preserve parent search
            nextState.searchQuery = this.state.searchQuery;

            // Normalize new state
            const normalizedState = this.normalizeState(nextState);

            // Prevent duplicate events
            const hasChanges =
                JSON.stringify(this.state) !==
                JSON.stringify(normalizedState);

            if (!hasChanges) {
                return this;
            }

            // Update main state
            this.state = normalizedState;

            // Synchronize child state
            this.draft = this.clone(this.state);

            // Update parent: chips, badge, clear button
            this.render();

            // Update child actions
            this.renderDraftActions();

            // Notify external components
            this.emitChange(action);

            return this;
        }

        constructor(config) {
            this.config = config;
            this.namespace = '.yapitaBusinessFilter';
            // PARENT
            this.$root = $(config.selector);
            this.$anchor = this.$root.closest(
                '.yapita-business-filter-anchor'
            );
            // CHILD
            this.$aside = $(config.aside.selector);
            // HEADER
            this.$header = $(config.sticky.headerSelector);
            // VALIDATIONS
            if (!this.$root.length) {
                throw new Error(
                    'YapitaBusinessFilter: parent not found.'
                );
            }
            if (!this.$aside.length) {
                throw new Error(
                    'YapitaBusinessFilter: aside not found.'
                );
            }
            if (typeof bootstrap === 'undefined') {
                throw new Error(
                    'YapitaBusinessFilter: Bootstrap JS is required.'
                );
            }
            // INTERNAL PROPERTIES
            this.searchTimer = null;
            this.stickyFrame = null;
            this.resizeObserver = null;
            this.handleDocumentScroll = null;
            this.offcanvas = null;
            this.isStuck = false;
            this.isAsideOpen = false;
            this.isDestroyed = false;
            this.revision = 0;
            this.totalResults = Math.max(
                0,
                Number(config.initialResults) || 0
            );
            // EMPTY VALUES
            this.emptyValues = this.buildEmptyValues();
            // MAIN STATE
            this.state = this.normalizeState(
                $.extend(
                    true,
                    {},
                    this.emptyValues,
                    config.defaults
                )
            );
            // CHILD TEMPORARY STATE
            this.draft = null;
            // INITIALIZATION
            this.init();
        }

        // =====================================================
        // INITIALIZATION
        // =====================================================
        // =====================================================
// INITIALIZATION
// =====================================================

        init() {

            // =================================================
            // CACHE DOM ELEMENTS
            // =================================================

            this.cacheElements();

            // =================================================
            // DISCOVERY OPTIONS
            // =================================================

            this.initDiscoveryOptions();

            // =================================================
            // TEXTS
            // =================================================

            this.initTexts();

            // =================================================
            // FEATURES
            // =================================================

            this.initFeatures();

            // =================================================
            // ASIDE
            // =================================================

            this.initAside();

            // =================================================
            // INITIALIZE DEPENDENT SELECT2 CONTROLS
            // =================================================

            // Without discovery:
            // All categories are available.
            //
            // With discovery:
            // Only matching categories are available.
            //
            // Without category:
            // Subcategories remain disabled.

            this.refreshDependentSelects(this.state);

            // =================================================
            // PARENT EVENTS
            // =================================================

            this.bindParentEvents();

            // =================================================
            // CHILD EVENTS
            // =================================================

            this.bindChildEvents();

            // =================================================
            // STICKY MANAGEMENT
            // =================================================

            this.initSticky();

            // =================================================
            // INITIAL RENDER
            // =================================================

            this.render();

            // =================================================
            // INITIAL NOTIFICATION
            // =================================================

            if (this.config.emitOnInit !== false) {

                this.emitChange('init');
            }

            return this;
        }

        // =====================================================
        // HELPERS
        // =====================================================
        clone(value) {
            return JSON.parse(JSON.stringify(value));
        }

        hasProperty(object, key) {
            return Object.prototype.hasOwnProperty.call(
                object,
                key
            );
        }

        getExtraFilters() {
            return (this.config.extraFilters || [])
                .filter(filter => filter.enabled !== false);
        }

        getCategory(categoryId) {
            return (this.config.categories || [])
                .find(category =>
                    String(category.id) === String(categoryId)
                ) || null;
        }

        getBusinessType(value) {
            return (this.config.businessTypes || [])
                .find(type => type.value === value) || null;
        }

        getExtraFilter(key) {
            return this.getExtraFilters()
                .find(filter => filter.key === key) || null;
        }

        getSubcategory(categoryId, subcategoryId) {
            const category = this.getCategory(categoryId);
            return (category?.subcategories || [])
                .find(subcategory =>
                    String(subcategory.id) ===
                    String(subcategoryId)
                ) || null;
        }

        buildEmptyValues() {
            const values = $.extend(true, {
                searchQuery: '',
                businessType: null,
                categoryId: null,
                subcategoryIds: [],
                extra: {}
            }, this.config.emptyValues);
            this.getExtraFilters().forEach(filter => {
                if (this.hasProperty(filter, 'emptyValue')) {
                    values.extra[filter.key] =
                        filter.emptyValue;
                } else if (
                    !this.hasProperty(values.extra, filter.key)
                ) {
                    values.extra[filter.key] =
                        filter.defaultValue ?? null;
                }
            });
            return values;
        }

        // =====================================================
        // CACHE DOM ELEMENTS
        // =====================================================
        cacheElements() {
            const parent = role =>
                this.$root.find(`[data-role="${role}"]`);
            const child = role =>
                this.$aside.find(`[data-role="${role}"]`);
            // PARENT ELEMENTS
            this.parent = {
                discovery: parent('discovery'),
                searchContainer: parent('search-container'),
                search: parent('search'),
                clearSearch: parent('clear-search'),
                openMore: parent('open-more'),
                filterLabel: parent('filter-label'),
                filterCount: parent('filter-count'),
                results: parent('results'),
                resultsLabel: parent('results-label'),
                resultsCount: parent('results-count'),
                activeFilters: parent('active-filters'),
                clearAll: parent('clear-all')
            };
            // CHILD ELEMENTS
            this.child = {
                categoryCount: child('category-count'),
                subcategoryCount: child('subcategory-count'),
                subcategoryHelp: child('subcategory-help'),
                title: child('aside-title'),
                description: child('aside-description'),
                close: child('close-more'),
                typesSection: child('business-types-section'),
                types: child('business-types'),
                typeLabel: child('type-label'),
                categorySection: child('category-section'),
                category: child('category'),
                categoryLabel: child('category-label'),
                subcategorySection: child('subcategory-section'),
                subcategory: child('subcategory'),
                subcategoryLabel: child('subcategory-label'),
                extraFilters: child('extra-filters'),
                clear: child('clear-draft'),
                clearLabel: child('clear-label'),
                apply: child('apply'),
                applyLabel: child('apply-label')
            };
        }

        // =====================================================
        // TEXTS
        // =====================================================
        initTexts() {
            const texts = this.config.texts;
            // PARENT
            this.parent.search.attr({
                placeholder: texts.searchPlaceholder,
                'aria-label': texts.searchLabel
            });
            this.parent.clearSearch.attr({
                title: texts.clearSearch,
                'aria-label': texts.clearSearch
            });
            this.parent.filterLabel.text(
                texts.moreFilters
            );
            this.parent.resultsLabel.text(
                texts.resultsLabel
            );
            this.parent.activeFilters.attr(
                'aria-label',
                texts.activeFilters
            );
            this.parent.clearAll.attr({
                title: texts.clearAll,
                'aria-label': texts.clearAll
            });
            // CHILD
            this.child.title.text(
                texts.moreTitle
            );
            this.child.description.text(
                texts.moreDescription
            );
            this.child.typeLabel.text(
                texts.typeLabel
            );
            this.child.categoryLabel.text(
                texts.categoryLabel
            );
            this.child.subcategoryLabel.text(
                texts.subcategoryLabel
            );
            this.child.clearLabel.text(
                texts.clear
            );
            this.child.applyLabel.text(
                texts.apply
            );
            this.child.close.attr({
                title: texts.closeMore,
                'aria-label': texts.closeMore
            });
        }

        // =====================================================
        // FEATURES
        // =====================================================
        initFeatures() {
            const features = this.config.features;
            this.parent.searchContainer.prop(
                'hidden',
                !features.search
            );
            this.parent.openMore.prop(
                'hidden',
                !features.moreFilters
            );
            this.child.typesSection.prop(
                'hidden',
                !features.businessTypes
            );
            this.child.categorySection.prop(
                'hidden',
                !features.categories
            );
            this.child.extraFilters.prop(
                'hidden',
                this.getExtraFilters().length === 0
            );
        }

        // =====================================================
        // STATE NORMALIZATION
        // =====================================================
        normalizeState(input) {
            const features = this.config.features;
            const result = {
                ...this.clone(this.emptyValues), ...this.clone(input),
                extra: {...this.emptyValues.extra, ...(input.extra || {})}
            };
            // =================================================
// DISCOVERY MODE - OPTIONAL DEPENDENCY
// =================================================

            const discoveryModeData = String(
                result.discoveryMode ??
                this.config.discovery?.defaultValue ??
                ''
            );

            const discoveryOption =
                this.config.discovery?.enabled !== false
                    ? this.getDiscoveryOption(discoveryModeData)
                    : null;

            result.discoveryMode = discoveryOption?.id ?? '';
            // SEARCH
            result.searchQuery = features.search
                ? String(result.searchQuery ?? '').trim()
                : '';
            // BUSINESS TYPE
            const type = this.getBusinessType(
                result.businessType
            );
            result.businessType = features.businessTypes && type
                ? type.value
                : null;
            // CATEGORY
            const category = this.getAvailableCategory(
                result.categoryId, result.discoveryMode
            );
            if (!features.categories || !category) {
                result.categoryId = null;
                result.subcategoryIds = [];
            } else {
                result.categoryId = category.id;
                const ids = Array.isArray(result.subcategoryIds) ? result.subcategoryIds : [];
                result.subcategoryIds = (category.subcategories || [])
                    .filter(item => ids.some(id => String(id) === String(item.id)))
                    .map(item => item.id);
            }
            // EXTRA FILTERS
            const extra = {};
            this.getExtraFilters().forEach(filter => {
                let value = result.extra?.[filter.key];
                if (value === undefined || value === null) {
                    value = this.emptyValues.extra[filter.key];
                }
                switch (filter.type) {
                    case 'switch':
                        value = (
                            value === true ||
                            value === 1 ||
                            value === '1' ||
                            value === 'true'
                        );
                        break;
                    case 'range':
                        value = Number(value);
                        if (!Number.isFinite(value)) {
                            value = Number(
                                filter.defaultValue ?? filter.min
                            );
                        }
                        value = Math.min(
                            filter.max,
                            Math.max(filter.min, value)
                        );
                        const step = Number(filter.step) || 1;
                        value = filter.min + Math.round(
                            (value - filter.min) / step
                        ) * step;
                        value = Math.min(
                            filter.max,
                            Math.max(filter.min, value)
                        );
                        value = Number(value.toFixed(8));
                        break;
                }
                extra[filter.key] = value;
            });
            delete result.subcategoryId;
            result.extra = extra;

            return result;
        }

        // =====================================================
        // GETTERS
        // =====================================================
        getFilters() {
            return this.clone(this.state);
        }

        getDraft() {
            return this.draft
                ? this.clone(this.draft)
                : null;
        }

// =====================================================
// DESTROY SELECT2
// =====================================================

        destroyCarousel(key = null) {
            (key ? [key] : ['category', 'subcategory']).forEach(name => {
                const $el = this.child[name];
                if ($el?.data('owl.carousel')) {
                    $el.trigger('destroy.owl.carousel');
                }
            });
            return this;
        }


// =====================================================
// REFRESH DEPENDENT SELECTS
        refreshDependentSelects(
            state = this.draft || this.state
        ) {

            this.renderCategories(state);

            this.renderSubcategories(state);

            return this;
        }

        // =====================================================
        // SET FILTERS
        // =====================================================
// =====================================================
// SET FILTERS
// =====================================================

        setFilters(filters, action = 'external') {

            if (this.isDestroyed) {
                return this;
            }

            this.cancelSearchTimer();

            // =================================================
            // PREVIOUS STATE
            // =================================================

            const previousState = this.getFilters();

            const next = {
                ...previousState,
                ...this.clone(filters),

                extra: {
                    ...previousState.extra,
                    ...(filters.extra || {})
                }
            };

            // =================================================
            // VALIDATE DISCOVERY - OPTIONAL
            // =================================================

            const discoveryOption =
                this.config.discovery?.enabled !== false
                    ? this.getDiscoveryOption(
                        String(next.discoveryMode ?? '')
                    )
                    : null;

            next.discoveryMode = discoveryOption?.id ?? '';

            // =================================================
            // DETECT DEPENDENCY CHANGES
            // =================================================

            const discoveryChanged =
                previousState.discoveryMode !==
                next.discoveryMode;

            const categoryChanged =
                String(previousState.categoryId) !==
                String(next.categoryId);

            // =================================================
            // RESET DEPENDENT FILTERS
            // =================================================

            if (discoveryChanged) {

                // Discovery selected, changed or removed
                next.categoryId = null;

                next.subcategoryIds = [];

            } else if (
                this.hasProperty(filters, 'categoryId') &&
                categoryChanged &&
                !this.hasProperty(filters, 'subcategoryIds')
            ) {

                // Preserve original category dependency
                next.subcategoryIds = [];
            }

            // =================================================
            // NORMALIZE MAIN STATE
            // =================================================

            this.state = this.normalizeState(next);

            // =================================================
            // DETECT FINAL DEPENDENT FILTER CHANGES
            // =================================================

            const dependentFiltersChanged = (

                previousState.discoveryMode !==
                this.state.discoveryMode ||

                String(previousState.categoryId) !==
                String(this.state.categoryId) ||

                JSON.stringify(previousState.subcategoryIds) !==
                JSON.stringify(this.state.subcategoryIds)
            );

            // =================================================
            // SYNCHRONIZE CHILD STATE
            // =================================================

            if (this.draft !== null || this.isAsideOpen) {

                this.draft = this.getFilters();

                this.renderAside();

            } else if (dependentFiltersChanged) {

                // Synchronize Select2 even when aside is closed
                this.refreshDependentSelects(this.state);
            }

            // =================================================
            // UPDATE PARENT
            // =================================================

            this.render();

            // =================================================
            // NOTIFY EXTERNAL COMPONENTS
            // =================================================

            return this.emitChange(action);
        }

        // =====================================================
        // CLEAR ALL FILTERS
        // =====================================================
        // =====================================================
// CLEAR ALL FILTERS - PARENT AND CHILD
// =====================================================
        clearFilters(action = 'clear-all') {
            // Cancelar búsquedas pendientes
            this.cancelSearchTimer();
            // Restaurar estado principal
            this.state = this.normalizeState(
                this.clone(this.emptyValues)
            );
            // Sincronizar estado temporal del aside
            if (this.isAsideOpen || this.draft !== null) {
                this.draft = this.clone(this.state);
                this.renderAside();
            } else {
                this.refreshDependentSelects(this.state);
            }
            // Actualizar completamente el parent
            this.render();
            // Notificar una sola vez
            this.emitChange(action);
            return this;
        }

        // =====================================================
        // REMOVE INDIVIDUAL FILTER
        // =====================================================
        removeFilter(key) {
            const nextState = this.getFilters();
            if (key.startsWith('subcategoryIds.')) {
                const id = key.slice('subcategoryIds.'.length);
                nextState.subcategoryIds = nextState.subcategoryIds.filter(v => String(v) !== id);
                return this.setFilters(nextState, 'remove-filter');
            }
            switch (key) {
                case 'searchQuery':
                    nextState.searchQuery = '';
                    break;
                case 'businessType':
                    nextState.businessType = null;
                    break;
                case 'categoryId':
                    nextState.categoryId = null;
                    nextState.subcategoryIds = [];
                    break;
                case 'subcategoryIds':
                    nextState.subcategoryIds = [];
                    break;
                default:
                    if (!key.startsWith('extra.')) {
                        return this;
                    }
                    const extraKey = key.substring(6);
                    const filter = this.getExtraFilter(extraKey);
                    if (!filter) {
                        return this;
                    }
                    nextState.extra[extraKey] =
                        this.emptyValues.extra[extraKey];
                    break;
            }
            return this.setFilters(
                nextState,
                'remove-filter'
            );
        }

        // =====================================================
        // ACTIVE FILTERS
        // =====================================================
        // =====================================================
// ACTIVE FILTERS
// =====================================================

        getActiveFilters(
            state = this.state,
            includeDefaults = false
        ) {

            const active = [];

            // =================================================
            // BUSINESS TYPE
            // =================================================

            const type = this.getBusinessType(
                state.businessType
            );

            if (type) {

                active.push({

                    key: 'businessType',

                    value: type.value,

                    label: type.label,

                    icon: type.icon
                });
            }

            // =================================================
            // CATEGORY
            // =================================================

            const category = this.getCategory(
                state.categoryId
            );

            if (category) {

                active.push({

                    key: 'categoryId',

                    value: category.id,

                    label: category.name,

                    icon: category.icon
                });

                // =============================================
                // SUBCATEGORIES
                // =============================================

                (state.subcategoryIds || []).forEach(id => {

                    const item = this.getSubcategory(
                        category.id,
                        id
                    );

                    if (item) {

                        active.push({

                            key: `subcategoryIds.${item.id}`,

                            value: item.id,

                            label: item.name,

                            icon: 'bi-tags'
                        });
                    }
                });
            }

            // =================================================
            // EXTRA FILTERS
            // =================================================

            this.getExtraFilters().forEach(filter => {

                const value = state.extra[filter.key];

                const emptyValue =
                    this.emptyValues.extra[filter.key];

                // =============================================
                // DEFAULT STATE
                // =============================================

                const isDefault = value === emptyValue;

                // =============================================
                // ALWAYS VISIBLE FILTERS
                // =============================================

                const alwaysVisible =

                    includeDefaults &&

                    filter.alwaysVisible === true;

                // =============================================
                // IGNORE UNMODIFIED FILTERS
                // =============================================

                if (isDefault && !alwaysVisible) {

                    return;
                }

                // =============================================
                // FILTER LABEL
                // =============================================

                let label =
                    filter.activeLabel || filter.label;

                if (filter.type === 'range') {

                    label = `${value} ${filter.unit || ''}`.trim();
                }

                // =============================================
                // REGISTER FILTER
                // =============================================

                active.push({

                    key: `extra.${filter.key}`,

                    value: value,

                    label: label,

                    icon: filter.icon,

                    // NEW
                    isDefault: isDefault,

                    alwaysVisible:
                        filter.alwaysVisible === true,

                    removable: !isDefault
                });
            });

            return active;
        }

        // =====================================================
        // METADATA
        // =====================================================
// =====================================================
// METADATA
// =====================================================

        getMetadata(action = 'change') {

            // =================================================
            // MODIFIED FILTERS
            // =================================================

            const activeFilters = this.getActiveFilters();

            // =================================================
            // VISIBLE SUMMARY FILTERS
            // =================================================

            const summaryFilters = this.getActiveFilters(
                this.state,
                true
            );

            // =================================================
            // SEARCH
            // =================================================

            const hasSearch =
                this.state.searchQuery.length > 0;

            // =================================================
            // DISCOVERY
            // =================================================

            const hasDiscovery =
                Boolean(this.state.discoveryMode);

            return {

                discoveryMode: this.state.discoveryMode,

                discoverySubcategoryIds:
                    this.getDiscoverySubcategoryIds(),

                action: action,

                revision: this.revision,

                // =============================================
                // ACTIVE FILTERS
                // =============================================

                activeCount: activeFilters.length,

                hasActiveFilters: activeFilters.length > 0,

                activeFilters: activeFilters,

                // =============================================
                // SUMMARY FILTERS - NEW
                // =============================================

                summaryFilters: summaryFilters,

                summaryCount: summaryFilters.length,

                hasSummaryFilters: summaryFilters.length > 0,

                // =============================================
                // SEARCH
                // =============================================

                hasSearch: hasSearch,

                // =============================================
                // CHANGES
                // =============================================

                hasChanges: (

                    hasSearch ||

                    hasDiscovery ||

                    activeFilters.length > 0
                ),

                // =============================================
                // DISTANCE
                // =============================================

                radiusKm: this.state.extra.radius,

                radiusMeters:
                    this.state.extra.radius * 1000,

                diameterKm:
                    this.state.extra.radius * 2,

                diameterMeters:
                    this.state.extra.radius * 2000,

                // =============================================
                // RESULTS
                // =============================================

                totalResults: this.totalResults
            };
        }

        // =====================================================
        // RENDER PARENT
        // =====================================================
        // =====================================================
// RENDER PARENT
// =====================================================

        render(options = {}) {

            const metadata = this.getMetadata();

            this.renderDiscoveryOptions();

            const features = this.config.features;

            // =================================================
            // SEARCH
            // =================================================

            if (options.syncSearch !== false) {

                if (
                    this.parent.search.val() !==
                    this.state.searchQuery
                ) {

                    this.parent.search.val(
                        this.state.searchQuery
                    );
                }
            }

            this.parent.clearSearch.prop(
                'hidden',

                !metadata.hasSearch
            );

            // =================================================
            // FILTER BUTTON
            // =================================================

            this.parent.openMore.toggleClass(
                'yapita-business-filter__filter-button--active',

                metadata.hasActiveFilters
            );

            // =================================================
            // ACTIVE FILTER BADGE
            // =================================================

            this.parent.filterCount

                .text(metadata.activeCount)

                .prop(
                    'hidden',

                    !metadata.hasActiveFilters
                );

            // =================================================
            // SUMMARY FILTERS - NEW
            // =================================================

            this.renderActiveFilters(
                metadata.summaryFilters
            );

            this.parent.activeFilters.prop(
                'hidden',

                !features.activeFilters ||

                !metadata.hasSummaryFilters
            );

            // =================================================
            // CLEAR ALL
            // =================================================

            this.parent.clearAll.prop(
                'hidden',

                !features.clearButton ||

                !metadata.hasChanges
            );

            // =================================================
            // TOTAL RESULTS
            // =================================================

            this.parent.resultsCount.text(
                this.totalResults
            );

            // =================================================
            // FIXED / STICKY
            // =================================================

            this.scheduleSticky();

            return this;
        }

        // =====================================================
        // RENDER ACTIVE FILTER CHIPS
        // =====================================================
        // =====================================================
// RENDER ACTIVE FILTER CHIPS
// =====================================================

        renderActiveFilters(filters = []) {

            const $container = this.parent.activeFilters;

            const previousScroll = $container.scrollLeft();

            $container.empty();

            if (!this.config.features.activeFilters) {

                return this;
            }

            filters.forEach(filter => {

                // =============================================
                // FILTER CHIP
                // =============================================

                const $chip = $('<div>', {

                    class: 'yapita-business-filter__chip',

                    'data-filter-key': filter.key
                });

                // =============================================
                // DEFAULT FILTER STYLE - NEW
                // =============================================

                $chip.toggleClass(
                    'yapita-business-filter__chip--default',

                    filter.isDefault === true
                );

                // =============================================
                // FILTER ICON
                // =============================================

                const iconClass =

                    typeof filter.icon === 'string' &&

                    /^bi-[a-z0-9-]+$/.test(filter.icon)

                        ? filter.icon

                        : 'bi-funnel';

                const $icon = $('<i>', {

                    class: [

                        'bi',

                        iconClass,

                        'yapita-business-filter__chip-icon'

                    ].join(' '),

                    'aria-hidden': 'true'
                });

                // =============================================
                // FILTER LABEL
                // =============================================

                const $label = $('<span>', {

                    class: 'yapita-business-filter__chip-label',

                    text: filter.label
                });

                // =============================================
                // BUILD CHIP
                // =============================================

                $chip.append(
                    $icon,

                    $label
                );

                // =============================================
                // REMOVE BUTTON - OPTIONAL
                // =============================================

                if (filter.removable !== false) {

                    const removeLabel =
                        `${this.config.texts.removeFilter}: ${filter.label}`;

                    const $remove = $('<button>', {

                        type: 'button',

                        class: 'yapita-business-filter__chip-remove',

                        'data-role': 'remove-filter',

                        'data-filter-key': filter.key,

                        'aria-label': removeLabel,

                        title: removeLabel
                    });

                    $remove.append(
                        $('<i>', {

                            class: 'bi bi-x-lg',

                            'aria-hidden': 'true'
                        })
                    );

                    $chip.append($remove);
                }

                // =============================================
                // APPEND FILTER
                // =============================================

                $container.append($chip);
            });

            // =================================================
            // RESTORE HORIZONTAL SCROLL
            // =================================================

            $container.scrollLeft(previousScroll);

            return this;
        }

        /**
         * RENDER ACTIVE FILTER CHIPS
         *
         * - Displays a contextual Bootstrap Icon.
         * - Preserves labels and individual removal.
         * - Supports business types, categories,
         *   subcategories and extra filters.
         * - Preserves horizontal scroll position.
         *
         * @param {Array} filters
         * @returns {YapitaBusinessFilter}
         */

        // =====================================================
        // RESULTS MANAGEMENT
        // =====================================================
        setResults(total, revision = null) {
            if (this.isDestroyed) {
                return this;
            }
            // IGNORE OLD API RESPONSES
            if (
                revision !== null &&
                revision !== this.revision
            ) {
                return this;
            }
            const value = Number(total);
            this.totalResults = Number.isFinite(value)
                ? Math.max(0, Math.trunc(value))
                : 0;
            this.parent.resultsCount.text(
                this.totalResults
            );
            this.scheduleSticky();
            return this;
        }

        // =====================================================
        // PARENT EVENTS
        // =====================================================
        bindParentEvents() {
            const self = this;
            const ns = this.namespace;
            this.$root.off(ns);
            // SEARCH INPUT
            this.$root.on(
                `input${ns}`,
                '[data-role="search"]',
                function (event) {
                    if (event.originalEvent?.isComposing) {
                        return;
                    }
                    self.handleSearchInput($(this).val());
                }
            );
            // IME COMPOSITION END
            this.$root.on(
                `compositionend${ns}`,
                '[data-role="search"]',
                function () {
                    self.handleSearchInput($(this).val());
                }
            );
            // ENTER
            this.$root.on(
                `keydown${ns}`,
                '[data-role="search"]',
                function (event) {
                    if (
                        event.key !== 'Enter' ||
                        event.originalEvent?.isComposing
                    ) {
                        return;
                    }
                    event.preventDefault();
                    self.cancelSearchTimer();
                    self.state.searchQuery =
                        String($(this).val() || '').trim();
                    self.render();
                    self.emitChange('search');
                }
            );
            // CLEAR SEARCH
            this.$root.on(
                `click${ns}`,
                '[data-role="clear-search"]',
                function () {
                    self.removeFilter('searchQuery');
                    self.parent.search.trigger('focus');
                }
            );
            // OPEN CHILD
            this.$root.on(
                `click${ns}`,
                '[data-role="open-more"]',
                function () {
                    self.openAside();
                }
            );
            // REMOVE CHIP
            this.$root.on(
                `click${ns}`,
                '[data-role="remove-filter"]',
                function () {
                    const key = $(this).attr(
                        'data-filter-key'
                    );
                    if (key) {
                        self.removeFilter(key);
                    }
                }
            );
            // CLEAR ALL
            this.$root.on(
                `click${ns}`,
                '[data-role="clear-all"]',
                function () {
                    self.clearFilters();
                }
            );

            // ==========================================
// DISCOVERY CLICK
// ==========================================

            this.$root.on(
                `click${ns}`,
                '[data-role="discovery-option"]',
                function () {

                    const mode = $(this).attr('data-value');

                    self.setDiscoveryMode(
                        mode,
                        'discovery-change'
                    );
                }
            );
        }

        // =====================================================
        // SEARCH MANAGEMENT
        // =====================================================
        handleSearchInput(value) {
            const query = String(value || '').trim();
            if (query === this.state.searchQuery) {
                return;
            }
            this.state.searchQuery = query;
            // INVALIDATE PREVIOUS REQUESTS IMMEDIATELY
            this.revision++;
            if (this.draft) {
                this.draft.searchQuery = query;
            }
            this.render({
                syncSearch: false
            });
            this.cancelSearchTimer();
            this.searchTimer = setTimeout(() => {
                this.searchTimer = null;
                this.emitChange('search');
            }, this.config.debounce ?? 400);
        }

        cancelSearchTimer() {
            if (this.searchTimer !== null) {
                clearTimeout(this.searchTimer);
                this.searchTimer = null;
            }
        }

        flushSearch() {
            if (this.searchTimer !== null) {
                this.cancelSearchTimer();
                this.emitChange('search');
            }
        }

        // =====================================================
        // CHILD / ASIDE INITIALIZATION
        // =====================================================
        initAside() {
            this.offcanvas =
                bootstrap.Offcanvas.getOrCreateInstance(
                    this.$aside[0],
                    {
                        backdrop: this.config.aside.backdrop,
                        keyboard: this.config.aside.keyboard,
                        scroll: this.config.aside.scroll
                    }
                );
        }

        // =====================================================
        // OPEN ASIDE
        // =====================================================
        openAside() {
            if (
                !this.config.features.moreFilters ||
                this.isAsideOpen ||
                this.isDestroyed
            ) {
                return this;
            }
            this.flushSearch();
            this.draft = this.clone(this.state);
            this.renderAside();
            this.offcanvas.show(
                this.parent.openMore[0]
            );
            return this;
        }

        // =====================================================
        // CLOSE ASIDE
        // =====================================================
        closeAside() {
            this.offcanvas?.hide();
            return this;
        }

        // =====================================================
        // APPLY DRAFT
        // =====================================================
        applyDraft() {
            if (!this.draft) {
                return this;
            }
            this.cancelSearchTimer();
            const nextState = this.clone(this.draft);
            // SEARCH BELONGS TO PARENT
            nextState.searchQuery = this.state.searchQuery;
            this.state = this.normalizeState(nextState);
            this.render();
            this.closeAside();
            this.emitChange('apply');
            return this;
        }

        // =====================================================
        // CLEAR DRAFT
        // =====================================================
        // =====================================================
// CLEAR DRAFT - SYNCHRONIZE PARENT AND CHILD
// =====================================================
        clearDraft() {
            return this.clearFilters('clear-draft');
        }

        // =====================================================
        // RENDER CHILD
        // =====================================================
        // =====================================================
// RENDER CHILD / ASIDE
// =====================================================

        renderAside() {

            if (!this.draft || this.isDestroyed) {
                return this;
            }

            // =================================================
            // BUSINESS TYPES
            // =================================================

            this.renderBusinessTypes();

            // =================================================
            // DEPENDENT CATEGORIES AND SUBCATEGORIES
            // =================================================

            this.refreshDependentSelects(this.draft);

            // =================================================
            // EXTRA FILTERS
            // =================================================

            this.renderExtraFilters();

            // =================================================
            // DRAFT ACTIONS
            // =================================================

            this.renderDraftActions();

            return this;
        }

        // =====================================================
// RENDER DRAFT ACTIONS
// =====================================================
        renderDraftActions() {
            if (!this.draft) {
                return;
            }
            // Filtros temporales del aside
            const draftActiveCount = this.getActiveFilters(
                this.draft
            ).length;
            // Filtros aplicados del parent
            const stateActiveCount = this.getActiveFilters(
                this.state
            ).length;
            // Búsqueda del parent
            const hasSearch = this.state.searchQuery.length > 0;
            // Determinar si existe algo que limpiar
            const hasChanges = (
                draftActiveCount > 0 ||
                stateActiveCount > 0 ||
                Boolean(this.state.discoveryMode || this.draft.discoveryMode) ||
                hasSearch
            );
            // Estado del botón limpiar
            this.child.clear.prop(
                'disabled',
                !hasChanges
            );
            // Texto del botón aplicar
            this.child.applyLabel.text(
                this.config.texts.apply
            );
        }

        // =====================================================
        // RENDER BUSINESS TYPES
        // =====================================================
        renderBusinessTypes() {
            const $container = this.child.types;
            $container.empty();
            if (!this.config.features.businessTypes) {
                return;
            }
            this.config.businessTypes.forEach(type => {
                const active =
                    this.draft.businessType === type.value;
                const $button = $('<button>', {
                    type: 'button',
                    class: 'yapita-business-filter-aside__type',
                    'data-role': 'business-type',
                    'data-value': type.value,
                    'aria-pressed': active ? 'true' : 'false'
                });
                $button.toggleClass(
                    'yapita-business-filter-aside__type--active',
                    active
                );
                const $icon = $('<i>', {
                    class: [
                        'bi',
                        type.icon,
                        'yapita-business-filter-aside__type-icon'
                    ].join(' '),
                    'aria-hidden': 'true'
                });
                const $label = $('<span>', {
                    class: 'yapita-business-filter-aside__type-label',
                    text: type.label
                });
                const $check = $('<i>', {
                    class: [
                        'bi',
                        'bi-check-circle-fill',
                        'yapita-business-filter-aside__type-check'
                    ].join(' '),
                    'aria-hidden': 'true'
                });
                $button.append(
                    $icon,
                    $label,
                    $check
                );
                $container.append($button);
            });
        }

        // =====================================================
        // RENDER CATEGORIES
        // =====================================================
        // =====================================================
// RENDER CATEGORIES BY DISCOVERY
// =====================================================

        renderCategories(state = this.draft || this.state) {
            const items = this.config.features.categories ? this.getAvailableCategories(state.discoveryMode) : [];
            this.child.categoryCount.text(items.length).prop('hidden', !items.length);
            this.syncCarouselItems('category', items, state);
            return this;
        }

// =====================================================
// INITIALIZE SELECT2 - INDEPENDENT CONTROLS
// =====================================================

        initCarousel(key = null) {
            (key ? [key] : ['category', 'subcategory']).forEach(name => {
                const $el = this.child[name];
                const options = this.config.carousel?.[name] || {};
                if (!$el?.length || !$el.children().length) return;
                if ($el.data('owl.carousel')) return;
                if (!$el.is(':visible') || !$el.width()) return;
                if (this.config.carousel?.enabled === false || options.enabled === false || typeof $.fn.owlCarousel !== 'function') return;
                const {enabled, ...settings} = options;
                $el.owlCarousel({
                    items: 3, margin: 8, nav: true, dots: false,
                    mouseDrag: true, touchDrag: true, autoplay: false,
                    smartSpeed: 250, ...settings, loop: false,
                    navText: ['<i class="bi bi-chevron-left" aria-hidden="true"></i>', '<i class="bi bi-chevron-right" aria-hidden="true"></i>']
                });
                $el.find('.owl-prev').attr('aria-label', this.config.texts.carouselPrevious || 'Previous');
                $el.find('.owl-next').attr('aria-label', this.config.texts.carouselNext || 'Next');
            });
            return this;
        }

        refreshCarousels() {
            this.initCarousel();
            ['category', 'subcategory'].forEach(name => {
                const $el = this.child[name];
                if ($el.is(':visible') && $el.data('owl.carousel')) $el.trigger('refresh.owl.carousel');
            });
            return this;
        }

        getCategoryIcon(id) {
            return ({
                1: 'bi-cup-hot',
                2: 'bi-ticket-perforated',
                3: 'bi-shop',
                4: 'bi-tools',
                5: 'bi-heart-pulse',
                6: 'bi-bricks',
                7: 'bi-bag'
            })[id] || 'bi-grid';
        }

        syncCarouselItems(key, items, state) {
            const $el = this.child[key];
            const base = 'yapita-business-filter-aside__';
            const signature = JSON.stringify(items.map(item => [item.id, item.name]));
            if ($el.data('ybfSignature') !== signature) {
                this.destroyCarousel(key);
                $el.empty();
                items.forEach(item => {
                    const $button = $('<button>', {
                        type: 'button',
                        class: base + key + '-item',
                        'data-role': key + '-item',
                        'data-value': item.id,
                        'aria-pressed': 'false'
                    });
                    if (key === 'category') {
                        $button.append($('<i>', {
                            class: 'bi bi-check-circle-fill ' + base + 'category-check',
                            'aria-hidden': 'true'
                        }));
                        $button.append($('<i>', {
                            class: 'bi ' + this.getCategoryIcon(item.id) + ' ' + base + 'category-icon',
                            'aria-hidden': 'true'
                        }));
                    } else {
                        $button.append($('<i>', {
                            class: 'bi bi-plus ' + base + 'subcategory-icon',
                            'aria-hidden': 'true'
                        }));
                    }
                    $button.append($('<span>', {class: base + key + '-name', text: item.name}));
                    $el.append($button);
                });
                $el.data('ybfSignature', signature);
            }
            const selected = new Set((key === 'category' ? [state.categoryId] : state.subcategoryIds || []).filter(id => id != null).map(String));
            $el.find(`[data-role="${key}-item"]`).each(function () {
                const $button = $(this);
                const active = selected.has(String($button.attr('data-value')));
                $button.toggleClass(base + key + '-item--active', active).attr('aria-pressed', String(active));
                if (key === 'subcategory') $button.find('.' + base + 'subcategory-icon').toggleClass('bi-plus', !active).toggleClass('bi-check', active);
            });
            this.initCarousel(key);
            return this;
        }

// =====================================================
// RENDER SUBCATEGORY INFORMATION
// =====================================================

        renderSubcategoryInfo(
            state = this.draft || this.state
        ) {

            const category = this.getAvailableCategory(
                state.categoryId,
                state.discoveryMode
            );

            const items = category?.subcategories || [];

            const selectedIds = new Set(
                (state.subcategoryIds || []).map(String)
            );

            const count = items.filter(item =>
                selectedIds.has(String(item.id))
            ).length;

            const t = this.config.texts;

            this.child.subcategoryCount

                .text(`${count} ${t.subcategorySelected}`)

                .prop('hidden', count === 0);

            let message = t.subcategoryHelp;

            if (!category) {

                message = t.subcategoryEmptyHelp;

            } else if (!items.length) {

                message = t.subcategoryNoResults;
            }

            this.child.subcategoryHelp.text(message);

            return this;
        }

        // =====================================================
        // RENDER SUBCATEGORIES
        // =====================================================
        // =====================================================
// RENDER SUBCATEGORIES BY DISCOVERY AND CATEGORY
// =====================================================

        renderSubcategories(state = this.draft || this.state) {
            const category = this.getAvailableCategory(state.categoryId, state.discoveryMode);
            const enabled = this.config.features.categories && Boolean(category);
            const items = enabled ? this.getAvailableSubcategories(state.categoryId, state.discoveryMode) : [];
            this.child.subcategorySection.prop('hidden', !enabled);
            this.syncCarouselItems('subcategory', items, state);
            this.renderSubcategoryInfo(state);
            return this;
        }

        // =====================================================
        // RENDER EXTRA FILTERS
        // =====================================================
        renderExtraFilters() {
            const $container = this.child.extraFilters;
            const filters = this.getExtraFilters();
            $container.empty();
            $container.prop(
                'hidden',
                filters.length === 0
            );
            filters.forEach(filter => {
                let $element = null;
                switch (filter.type) {
                    case 'switch':
                        $element = this.buildSwitch(filter);
                        break;
                    case 'range':
                        $element = this.buildRange(filter);
                        break;
                }
                if ($element) {
                    $container.append($element);
                }
            });
        }

        // =====================================================
        // BUILD SWITCH
        // =====================================================
        buildSwitch(filter) {
            const active = Boolean(
                this.draft.extra[filter.key]
            );
            const $section = $('<section>', {
                class: 'yapita-business-filter-aside__section'
            });
            const $label = $('<label>', {
                class: 'yapita-business-filter-aside__switch'
            });
            $label.toggleClass(
                'yapita-business-filter-aside__switch--active',
                active
            );
            const $icon = $('<i>', {
                class: [
                    'bi',
                    filter.icon || 'bi-toggle-on',
                    'yapita-business-filter-aside__switch-icon'
                ].join(' '),
                'aria-hidden': 'true'
            });
            const $content = $('<span>', {
                class: 'yapita-business-filter-aside__switch-content'
            });
            $content.append(
                $('<span>', {
                    class: 'yapita-business-filter-aside__switch-label',
                    text: filter.label
                })
            );
            if (filter.description) {
                $content.append(
                    $('<span>', {
                        class: 'yapita-business-filter-aside__switch-description',
                        text: filter.description
                    })
                );
            }
            const $switch = $('<span>', {
                class: 'form-check form-switch p-0 m-0'
            });
            const $input = $('<input>', {
                type: 'checkbox',
                class: 'form-check-input',
                role: 'switch',
                'data-role': 'extra-switch',
                'data-key': filter.key,
                'aria-label': filter.label
            });
            $input.prop(
                'checked',
                active
            );
            $switch.append($input);
            $label.append(
                $icon,
                $content,
                $switch
            );
            $section.append($label);
            return $section;
        }

        // =====================================================
        // BUILD RANGE
        // =====================================================
        buildRange(filter) {
            const value = this.draft.extra[filter.key];
            const $section = $('<section>', {
                class: 'yapita-business-filter-aside__section',
                'data-range-key': filter.key
            });
            const $header = $('<div>', {
                class: 'yapita-business-filter-aside__range-header'
            });
            const $title = $('<label>', {
                class: 'yapita-business-filter-aside__section-title',
                for: `ybf-extra-${filter.key}`
            });
            $title.append(
                $('<i>', {
                    class: `bi ${filter.icon || 'bi-sliders'}`,
                    'aria-hidden': 'true'
                }),
                $('<span>', {
                    text: filter.label
                })
            );
            const $value = $('<span>', {
                class: 'yapita-business-filter-aside__range-value',
                'data-role': 'range-value',
                text: this.formatRangeValue(filter, value)
            });
            $header.append(
                $title,
                $value
            );
            const $range = $('<input>', {
                id: `ybf-extra-${filter.key}`,
                type: 'range',
                class: [
                    'form-range',
                    'yapita-business-filter-aside__range'
                ].join(' '),
                min: filter.min,
                max: filter.max,
                step: filter.step || 1,
                value: value,
                'data-role': 'extra-range',
                'data-key': filter.key,
                'aria-valuetext': this.formatRangeValue(
                    filter,
                    value
                )
            });
            const $marks = $('<div>', {
                class: 'yapita-business-filter-aside__range-marks'
            });
            (filter.marks || []).forEach(mark => {
                const percentage = filter.max > filter.min
                    ? (
                    (mark - filter.min) /
                    (filter.max - filter.min)
                ) * 100
                    : 0;
                const $mark = $('<span>', {
                    class: 'yapita-business-filter-aside__range-mark',
                    text: `${mark} ${filter.unit || ''}`.trim()
                });
                $mark.css(
                    'left',
                    `${percentage}%`
                );
                $marks.append($mark);
            });
            $section.append(
                $header,
                $('<p>', {class: 'yapita-business-filter-aside__range-description', text: filter.description || ''}),
                $range,
                $marks
            );
            if (filter.key === 'radius') $section.append($('<p>', {
                class: 'yapita-business-filter-aside__diameter',
                'data-role': 'diameter-value',
                text: `${this.config.texts.diameterLabel}: ${value * 2} km`
            }));
            this.updateRangeProgress($range, filter, value);
            return $section;
        }

        updateRangeProgress($input, filter, value) {
            const percent = filter.max > filter.min ? 100 * (value - filter.min) / (filter.max - filter.min) : 0;
            $input[0].style.setProperty('--ybfa-range-progress', `${Math.max(0, Math.min(100, percent))}%`);
            if (filter.key === 'radius') $input.closest('[data-range-key]').find('[data-role="diameter-value"]').text(`${this.config.texts.diameterLabel}: ${value * 2} km`);
        }

        formatRangeValue(filter, value) {
            const prefix = filter.key === 'radius'
                ? this.config.texts.distancePrefix
                : '';
            return [
                prefix,
                value,
                filter.unit || ''
            ].filter(item => item !== '').join(' ');
        }

// =====================================================
// CHILD EVENTS - LIVE FILTERS
// =====================================================
// =====================================================
// CHILD EVENTS
// =====================================================

        bindChildEvents() {

            const self = this;
            const ns = this.namespace;

            this.$aside.off(ns);
            this.$aside.on(`shown.bs.offcanvas${ns}`, function () {
                if (!self.isDestroyed) self.refreshCarousels();
            });

            // =================================================
            // ASIDE SHOW
            // =================================================

            this.$aside.on(
                `show.bs.offcanvas${ns}`,
                function () {

                    self.isAsideOpen = true;

                    if (!self.draft) {

                        self.draft = self.clone(self.state);

                        self.renderAside();
                    }

                    self.parent.openMore.attr(
                        'aria-expanded',
                        'true'
                    );
                }
            );

            // =================================================
            // ASIDE HIDDEN
            // =================================================

            this.$aside.on(
                `hidden.bs.offcanvas${ns}`,
                function () {

                    self.isAsideOpen = false;

                    self.draft = null;

                    self.parent.openMore.attr(
                        'aria-expanded',
                        'false'
                    );

                    if (!self.isDestroyed) {

                        self.parent.openMore.trigger('focus');
                    }
                }
            );

            // =================================================
            // CLOSE ASIDE
            // =================================================

            this.$aside.on(
                `click${ns}`,
                '[data-role="close-more"]',
                function () {

                    self.closeAside();
                }
            );

            // =================================================
            // BUSINESS TYPE
            // =================================================

            this.$aside.on(
                `click${ns}`,
                '[data-role="business-type"]',
                function () {

                    if (!self.draft) {
                        return;
                    }

                    const value = $(this).attr('data-value');

                    self.draft.businessType =
                        self.draft.businessType === value
                            ? null
                            : value;

                    // Update selected buttons
                    self.child.types
                        .find('[data-role="business-type"]')
                        .each(function () {

                            const $button = $(this);

                            const active =
                                $button.attr('data-value') ===
                                self.draft.businessType;

                            $button.toggleClass(
                                'yapita-business-filter-aside__type--active',
                                active
                            );

                            $button.attr(
                                'aria-pressed',
                                active ? 'true' : 'false'
                            );
                        });

                    // LIVE APPLY
                    self.applyLiveFilters('business-type');
                }
            );

            // =================================================
            // CATEGORY
            // OPTIONAL DISCOVERY DEPENDENCY
            // =================================================

            this.$aside.on(`click${ns}`, '[data-role="category-item"]', function () {
                if (!self.draft || self.isDestroyed) return;
                const category = self.getAvailableCategory($(this).attr('data-value'), self.draft.discoveryMode);
                if (!category) return;
                self.draft.categoryId = String(self.draft.categoryId) === String(category.id) ? null : category.id;
                self.draft.subcategoryIds = [];
                self.renderCategories(self.draft);
                self.renderSubcategories(self.draft);
                self.applyLiveFilters('category');
            });

            this.$aside.on(`click${ns}`, '[data-role="subcategory-item"]', function () {
                if (!self.draft || self.isDestroyed) return;
                const id = String($(this).attr('data-value'));
                const items = self.getAvailableSubcategories(self.draft.categoryId, self.draft.discoveryMode);
                if (!items.some(item => String(item.id) === id)) return;
                const selected = new Set((self.draft.subcategoryIds || []).map(String));
                if (selected.has(id)) selected.delete(id); else selected.add(id);
                self.draft.subcategoryIds = items.filter(item => selected.has(String(item.id))).map(item => item.id);
                self.renderSubcategories(self.draft);
                self.applyLiveFilters('subcategories');
            });

            // =================================================
            // EXTRA FILTERS - SWITCH
            // =================================================

            this.$aside.on(
                `change${ns}`,
                '[data-role="extra-switch"]',
                function () {

                    if (!self.draft) {
                        return;
                    }

                    const $input = $(this);

                    const key = $input.attr('data-key');

                    const filter = self.getExtraFilter(key);

                    if (!filter || filter.type !== 'switch') {
                        return;
                    }

                    const value = $input.is(':checked');

                    self.draft.extra[key] = value;

                    // Update visual state
                    $input.closest(
                        '.yapita-business-filter-aside__switch'
                    ).toggleClass(
                        'yapita-business-filter-aside__switch--active',
                        value
                    );

                    // LIVE APPLY
                    self.applyLiveFilters(`extra.${key}`);
                }
            );

            // =================================================
            // EXTRA FILTERS - RANGE
            // =================================================

            this.$aside.on(
                `input${ns} change${ns}`,
                '[data-role="extra-range"]',
                function () {

                    if (!self.draft) {
                        return;
                    }

                    const $input = $(this);

                    const key = $input.attr('data-key');

                    const filter = self.getExtraFilter(key);

                    if (!filter || filter.type !== 'range') {
                        return;
                    }

                    const value = Number($input.val());

                    self.draft.extra[key] = value;

                    // Format current value
                    const formattedValue =
                        self.formatRangeValue(filter, value);

                    const $section = $input.closest(
                        '[data-range-key]'
                    );

                    // Update current radius label
                    $section.find(
                        '[data-role="range-value"]'
                    ).text(formattedValue);

                    // Update accessibility
                    $input.attr(
                        'aria-valuetext',
                        formattedValue
                    );

                    // Update range progress
                    self.updateRangeProgress(
                        $input,
                        filter,
                        value
                    );

                    // Update diameter if radius changes
                    if (key === 'radius') {

                        const diameter = value * 2;

                        $section.find(
                            '[data-role="diameter-value"]'
                        ).text(`${diameter} km`);
                    }

                    // LIVE APPLY
                    self.applyLiveFilters(`extra.${key}`);
                }
            );

            // =================================================
            // CLEAR FILTERS
            // Reserved for future footer activation
            // =================================================

            this.$aside.on(
                `click${ns}`,
                '[data-role="clear-draft"]',
                function () {

                    self.clearFilters('clear-draft');
                }
            );

            // =================================================
            // MANUAL APPLY
            // Reserved for future footer activation
            // =================================================

            this.$aside.on(
                `click${ns}`,
                '[data-role="apply"]',
                function () {

                    self.applyDraft();
                }
            );
        }


        // =====================================================
        // STICKY / FIXED INITIALIZATION
        // =====================================================
        initSticky() {

            const sticky = this.config.sticky;

            // ==========================================
            // VALIDATIONS
            // ==========================================

            if (!sticky.enabled || this.isDestroyed) {
                return this;
            }

            if (!this.$anchor.length) {
                console.warn(
                    'YapitaBusinessFilter: sticky anchor not found.'
                );

                return this;
            }

            // ==========================================
            // BASE STICKY CONFIGURATION
            // ==========================================

            this.$root.addClass(
                'yapita-business-filter--sticky'
            );

            this.$root[0].style.setProperty(
                '--ybf-z-index',
                sticky.zIndex ?? 1020
            );

            const self = this;
            const ns = this.namespace;

            // ==========================================
            // WINDOW SCROLL / RESIZE
            // ==========================================

            $(window)
                .off(`scroll${ns} resize${ns} orientationchange${ns}`)
                .on(
                    `scroll${ns} resize${ns} orientationchange${ns}`,
                    function () {
                        self.scheduleSticky();
                    }
                );

            // ==========================================
            // INTERNAL SCROLL CONTAINER (OPTIONAL)
            // ==========================================

            if (this.$scrollContainer?.length) {
                this.$scrollContainer.off(ns);
            }

            const scrollSelector =
                sticky.scrollContainerSelector || null;

            this.$scrollContainer = scrollSelector
                ? $(scrollSelector).filter(function () {
                    return (
                        this !== document.body &&
                        this !== document.documentElement &&
                        this !== window
                    );
                })
                : $();

            if (this.$scrollContainer.length) {

                this.$scrollContainer.on(
                    `scroll${ns}`,
                    function () {
                        self.scheduleSticky();
                    }
                );
            }

            // ==========================================
            // RESIZE OBSERVER
            // ==========================================

            if (this.resizeObserver) {
                this.resizeObserver.disconnect();
                this.resizeObserver = null;
            }

            if (typeof ResizeObserver !== 'undefined') {

                this.resizeObserver = new ResizeObserver(
                    function () {
                        self.scheduleSticky();
                    }
                );

                this.resizeObserver.observe(
                    this.$root[0]
                );

                this.resizeObserver.observe(
                    this.$anchor[0]
                );

                if (this.$header.length) {
                    this.resizeObserver.observe(
                        this.$header[0]
                    );
                }
            }

            // ==========================================
            // INITIAL UPDATE
            // ==========================================

            this.scheduleSticky();

            return this;
        }

        // =====================================================
        // SCHEDULE STICKY
        // =====================================================
        scheduleSticky() {
            if (
                !this.config.sticky.enabled ||
                this.isDestroyed
            ) {
                return;
            }
            if (this.stickyFrame !== null) {
                return;
            }
            this.stickyFrame = requestAnimationFrame(() => {
                this.stickyFrame = null;
                this.updateSticky();
            });
        }

        // =====================================================
        // GET HEADER POSITION
        // =====================================================
        getStickyTop() {
            const sticky = this.config.sticky;
            const offset = Number(sticky.offset || 0);
            const configuredTop = Number(sticky.top || 0);
            if (
                !sticky.autoTop ||
                !this.$header.length
            ) {
                return configuredTop + offset;
            }
            const header = this.$header[0];
            const rect = header.getBoundingClientRect();
            if (sticky.forceHeaderHeight) {
                return Math.max(
                    configuredTop,
                    rect.height,
                    rect.bottom
                ) + offset;
            }
            return Math.max(
                configuredTop,
                rect.bottom,
                0
            ) + offset;
        }

        // =====================================================
        // UPDATE FIXED POSITION
        // =====================================================
        updateSticky() {
            if (
                !this.config.sticky.enabled ||
                !this.$anchor.length ||
                this.isDestroyed
            ) {
                return;
            }
            const anchor = this.$anchor[0];
            const element = this.$root[0];
            const anchorRect =
                anchor.getBoundingClientRect();
            const top = this.getStickyTop();
            if (anchorRect.width <= 0) {
                this.releaseSticky();
                return;
            }
            const shouldStick = anchorRect.top <= top;
            if (!shouldStick) {
                this.releaseSticky();
                return;
            }
            // PRESERVE ORIGINAL HEIGHT
            const height =
                element.getBoundingClientRect().height;
            this.$anchor.css(
                'height',
                `${height}px`
            );
            // CSS VARIABLES
            element.style.setProperty(
                '--ybf-top',
                `${top}px`
            );
            element.style.setProperty(
                '--ybf-left',
                `${anchorRect.left}px`
            );
            element.style.setProperty(
                '--ybf-width',
                `${anchorRect.width}px`
            );
            // FIXED MODIFIER
            this.$root.addClass(
                'yapita-business-filter--stuck'
            );
            this.isStuck = true;
            // ADJUST RESERVED HEIGHT AFTER WIDTH CHANGE
            const fixedHeight =
                element.getBoundingClientRect().height;
            if (Math.abs(fixedHeight - height) > 0.5) {
                this.$anchor.css(
                    'height',
                    `${fixedHeight}px`
                );
            }
        }

        // =====================================================
        // RELEASE FIXED POSITION
        // =====================================================
        releaseSticky() {
            if (!this.isStuck) {
                return;
            }
            this.$root.removeClass(
                'yapita-business-filter--stuck'
            );
            this.$anchor.css(
                'height',
                ''
            );
            this.isStuck = false;
        }

        // =====================================================
        // EMIT CHANGE
        // =====================================================
        emitChange(action = 'change') {
            if (this.isDestroyed) {
                return this;
            }
            this.revision++;
            const filters = this.getFilters();
            const metadata = this.getMetadata(action);
            // CONFIG CALLBACK
            if (typeof this.config.onChange === 'function') {
                this.config.onChange.call(
                    this,
                    filters,
                    metadata
                );
            }
            // CUSTOM EVENT
            this.$root.trigger(
                'yapita:filters:change',
                [
                    filters,
                    metadata
                ]
            );
            return this;
        }

        // =====================================================
        // REFRESH
        // =====================================================
        refresh() {
            this.state = this.normalizeState(
                this.state
            );
            this.initTexts();
            this.initFeatures();
            this.render();
            if (this.isAsideOpen || this.draft !== null) {
                this.draft = this.normalizeState(
                    this.draft || this.state
                );
                this.renderAside();
            } else {
                this.refreshDependentSelects(this.state);
            }
            return this;
        }

        // =====================================================
        // DESTROY
        // =====================================================
        destroy() {
            if (this.isDestroyed) {
                return;
            }
            this.isDestroyed = true;
            this.destroyCarousel();
            this.cancelSearchTimer();
            if (this.stickyFrame !== null) {
                cancelAnimationFrame(
                    this.stickyFrame
                );
                this.stickyFrame = null;
            }
            if (this.resizeObserver) {
                this.resizeObserver.disconnect();
                this.resizeObserver = null;
            }
            if (this.handleDocumentScroll) {
                document.removeEventListener(
                    'scroll',
                    this.handleDocumentScroll,
                    true
                );
            }
            this.$root.off(this.namespace);
            $(window).off(this.namespace);
            this.releaseSticky();
            this.$root.removeClass(
                'yapita-business-filter--sticky'
            );
            const disposeAside = () => {
                this.$aside.off(this.namespace);
                this.offcanvas?.dispose();
                this.offcanvas = null;
                this.isAsideOpen = false;
                this.draft = null;
                this.parent.openMore.attr(
                    'aria-expanded',
                    'false'
                );
            };
            if (!this.offcanvas) {
                disposeAside();
                return;
            }
            if (this.$aside.hasClass('showing')) {
                this.$aside.one(
                    'shown.bs.offcanvas',
                    () => {
                        this.$aside.one(
                            'hidden.bs.offcanvas',
                            disposeAside
                        );
                        this.offcanvas?.hide();
                    }
                );
            } else if (this.$aside.hasClass('hiding')) {
                this.$aside.one(
                    'hidden.bs.offcanvas',
                    disposeAside
                );
            } else if (this.$aside.hasClass('show')) {
                this.$aside.one(
                    'hidden.bs.offcanvas',
                    disposeAside
                );
                this.offcanvas.hide();
            } else {
                disposeAside();
            }
        }
    }


    function initRouteParams() {

        configureMapSearchDiscovery({

            getDiscoveryMode: () => getActiveDiscoveryMode(),

            getReferenceCenter: ({ mode }) => {

                if (mode === 'routes') {
                    const f = YapitaRoutesListManager.filters;

                    if (f?.latitude != null &&
                        f?.longitude != null) {
                        return {
                            latitude: f.latitude,
                            longitude: f.longitude
                        };
                    }

                    return null;
                }

                if (mode === 'shop') {
                    return businessFilters;
                }

                return null;
            },

            canLoadBusinesses: () =>
                getActiveDiscoveryMode() === 'shop',

            onApply: ({ mode, latitude, longitude }) => {

                if (mode === 'routes') {
                    return searchDiscoveryInCurrentArea({
                        center: { lat: latitude, lng: longitude }
                    });
                }

                if (mode === 'shop') {
                    return updateBusinessFilters({
                        latitude,
                        longitude
                    });
                }

                return false;
            }
        });

        // ==========================================
        // 1. ROUTES REQUEST
        // ==========================================

        YapitaRoutesRequest.init({

            endpointSelector:
                '#search-nearby-routes-manager-action',

            method: 'POST',

            pagination: {
                current: 1,
                rowCount: 10
            },

            // Connect later with the real Shop location.

            getLocation: () => {

                const map = mapController?.map;

                if (
                    !map ||
                    typeof map.getCenter !== 'function'
                ) {
                    return null;
                }

                const center = map.getCenter();

                return {
                    latitude: center.lat,
                    longitude: center.lng
                };
            },


            filters: {
                searchPhrase: '',
                radiusKm: 6,
                type_shortcut: [],
                adventure_type: []
            },

            extraParams: {},

            onStart: () => {
                setRoutesMapLoading(true);
            },

            onComplete: () => {
                if (getActiveDiscoveryMode() === 'routes') {
                    setRoutesMapLoading(false);
                }

                // If the bottom sheet is open and there
                // is room, request another page.
                if (YapitaRoutesBottomSheet.isOpen) {
                    YapitaRoutesListManager.checkMore();
                }
            },

            onError: (error, status) => {
                console.error(
                    '[Chasqui Ñan] Error:',
                    error,
                    status
                );

                YapitaRoutesBottomSheet.setLoading(false);
            },

            debug: true
        });

        // ==========================================
        // 2. PANEL WITH IMAGES
        // ==========================================

        YapitaRoutesPanel.init({

            selector: '#yapita-routes-panel',

            imageBaseUrl: window.location.origin,

            onSelect: routeId => {

                YapitaRoutesBottomSheet.close(false);

                YapitaRoutesMap.focusRoute(routeId);
            }
        });

        // ==========================================
        // 3. BOTTOM SHEET
        // ==========================================

        YapitaRoutesBottomSheet.init({

            footer: '#yapita-routes-footer',

            panel: '#yapita-routes-panel',

            backdrop: '#yapita-routes-backdrop',

            onOpen: () => {

                YapitaRoutesListManager.checkMore();
            }
        });
// ==========================================
// 4.1 ROUTE DETAIL ASIDE
// ==========================================

        YapitaRouteDetailAside.init({

            selector: '#yapita-route-detail-aside',

            mapId: 'yrda-map',

            initialTab: 'overview',

            maxFitZoom: 19,

            pointZoom: 19,

            maxZoom: 19,

            getShareUrl: route => {

                return route.share_url || '';
            },

            onClose: ({route}) => {

                console.log(
                    'Ruta cerrada:',
                    route
                );
            },

            onRetry: () => {

                console.log(
                    'Volver a consultar la ruta'
                );

                // Execute your existing AJAX request.
            },

            onPointSelected: data => {

                console.log(
                    'Parada seleccionada:',
                    data
                );
            },

            onTabChanged: data => {

                console.log(
                    'Pestaña seleccionada:',
                    data.tab
                );
            },

            onShare: data => {

                console.log(
                    'Ruta compartida:',
                    data
                );
            },

            onRendered: data => {

                console.log(
                    'Ruta cargada:',
                    data
                );
            }
        });
        // ==========================================
        // 4. ROUTES MAP
        // ==========================================


        YapitaRoutesMap.init({

            // EXISTING LEAFLET MAP
            getMap: () => {

                // Use the real L.Map of your mapController.
                return mapController?.map || null;
            },

            markerIcon: 'bi-signpost-split',

            markerColor: '#123a96',
            selectedColor: '#4263eb',

            pathColor: '#4263eb',

            markerZoom: 15,

            fitMarkers: false,
            fitSelectedRoute: true,

            // To be connected with the route-detail API.
            getRouteDetails: (routeId) => {
                return $.ajax({
                    url: $('#route-detail-manager-action').val(),
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        routes_map_id: routeId
                    },
                    headers: {
                        'X-CSRF-TOKEN':
                            $('meta[name="csrf-token"]').attr('content')
                    }
                });
            },

            onRouteSelect: route => {

                YapitaRoutesBottomSheet.close(false);

                console.log(
                    '[Chasqui Ñan] Ruta seleccionada:',
                    route
                );
            },

            onMarkersRendered: info => {

                console.log(
                    '[Chasqui Ñan] Marcadores:',
                    info.totalMarkers
                );
            },

            debug: true
        });


        // ==========================================
        // 5. INFINITE SCROLL
        // ==========================================

        YapitaRoutesListManager.init({

            scrollSelector:
                '#yapita-routes-panel [data-role="routes-scroll"]',

            sentinelSelector:
                '#yapita-routes-panel [data-role="routes-sentinel"]',

            rowCount: 10,

            onLoaded: (result, append) => {

                // Append new route markers without
                // losing the previous pages.
                YapitaRoutesMap.setRoutes(
                    result.rows,
                    append
                );

                // Update the shared counter.
                if (
                    yapitaBusinessFilter &&
                    yapitaBusinessFilter.getFilters()
                        .discoveryMode === 'routes'
                ) {
                    yapitaBusinessFilter.setResults(
                        result.total
                    );
                }

                // Only notify other components.
                $('#yapita-business-filter').trigger(
                    'yapita:routes:loaded',
                    [result, append]
                );
            },

            onError: (xhr, status) => {
                console.error(
                    '[Chasqui Ñan] List error:',
                    status
                );
            }
        });

        // ==========================================
        // 6. BUSINESS FILTER
        // ==========================================

        yapitaBusinessFilter = new YapitaBusinessFilter(
            YapitaBusinessFilterConfigVersion
        );

        return true;
    }

    // =========================================================
    // GLOBAL INSTANCE
    // =========================================================
    let yapitaBusinessFilter = null;
    // =========================================================
    // DOCUMENT READY
    // =========================================================
    $(document).ready(function () {


        initRouteParams();


        YapitaMapEvents.on(
            YapitaMapEventTypes.BUSINESSES_RENDERED,
            ({ detail }) => {

                if (
                    !yapitaBusinessFilter ||
                    yapitaBusinessFilter.isDestroyed
                ) {
                    return;
                }

                const mode = yapitaBusinessFilter
                    .getFilters()
                    .discoveryMode;

                // Only Shop can update business counters.
                if (mode !== 'shop') {
                    return;
                }

                const total = Number(detail?.total) || 0;

                yapitaBusinessFilter.setResults(total);
            }
        );

    });

</script>
