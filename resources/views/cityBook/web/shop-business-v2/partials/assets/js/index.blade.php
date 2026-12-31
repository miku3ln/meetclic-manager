@include('cityBook.web.shop-business-v2.partials.assets.js.util-manager')<!----MAP--->
@include('cityBook.web.shop-business-v2.partials.assets.js.earn-yapita')
<script
    id="yapita-explore-config-js"
    data-module="home"
    data-component="explore-config"
>

    window.YapitaExploreConfig = (function () {

        // ==================================================
        // SHARED FILTERS CONFIGURATION
        // ==================================================

        const radiusConfig = {

            key: 'radiusKm',

            type: 'range',

            label: @json(__('maskana-filter-radius-label')),

            description:
            @json(__('maskana-filter-radius-description')),

            icon: 'bi bi-geo-alt',

            unit: 'km',

            min: 1,

            max: 20,

            step: 1,

            defaultValue: radiusKmInit,

            showDiameter: true,

            shared: true

        };

        // ==================================================
        // BUILD INDEPENDENT RADIUS CONFIGURATION
        // ==================================================

        function getRadiusFilter() {

            return {

                ...radiusConfig

            };

        }

        // ==================================================
        // MAIN CONFIGURATION
        // ==================================================

        return {

            initialMode: 'shopping',

            searchDelay: 450,

            openAsideOnSelect: true,

            // ==============================================
            // SHARED FILTER KEYS
            // ==============================================

            sharedFilterKeys: [

                'radiusKm'

            ],

            // ==============================================
            // PUBLIC EVENTS
            // ==============================================

            events: {

                ready: 'yapita:explore:ready',

                modeChange: 'yapita:mode:change',

                modeSelect: 'yapita:mode:select',

                searchChange: 'yapita:search:change',

                searchSubmit: 'yapita:search:submit',

                searchClear: 'yapita:search:clear',

                filtersOpen: 'yapita:filters:open',

                filtersApply: 'yapita:filters:apply',

                asideOpen: 'yapita:aside:open',

                asideClose: 'yapita:aside:close',

                asideAction: 'yapita:aside:action'

            },

            // ==============================================
            // DISCOVERY MODES
            // ==============================================

            modes: {

                // ==========================================
                // 1. SHOPPING - COMPRA
                // ==========================================

                shopping: {

                    enabled: true,

                    title: @json(__('frontend.yapita.filters.discovery.shop')),

                    asideTitle: @json(__('frontend.yapita.discovery.shop.aside_title')),

                    filtersTitle: @json(__('frontend.yapita.discovery.shop.filters_title')),

                    icon: 'bi-bag',

                    placeholder:
                    @json(__('frontend.yapita.discovery.shop.placeholder')),

                    // ======================================
                    // COLORS
                    // ======================================

                    colors: {

                        primary: '#C21867',

                        soft: '#FCE0EB'

                    },

                    // ======================================
                    // INTEGRATION DATA
                    // ======================================

                    data: {

                        module: 'business',

                        entity: 'business',

                        searchTypes: [

                            'business',

                            'product',

                            'service'

                        ]

                    },

                    events: {},

                    // ======================================
                    // ASIDE ACTIONS
                    // ======================================

                    actions: [

                        {

                            key: 'business',

                            title: @json(__('frontend.menu.home.how-it-works.business.title')),

                            icon: 'bi-shop',

                            data: {

                                entity: 'business'

                            }

                        },

                        {

                            key: 'products',

                            title: @json(__('frontend.yapita.filters.types.products')),

                            icon: 'bi-box-seam',

                            data: {

                                entity: 'product'

                            }

                        },

                        {

                            key: 'services',

                            title: @json(__('frontend.yapita.filters.types.services')),

                            icon: 'bi-tools',

                            data: {

                                entity: 'service'

                            }

                        },

                        {

                            key: 'promotions',

                            title: @json(__('maskana-business-tab-promotions')),

                            icon: 'bi-percent',

                            data: {

                                onlyPromotions: true

                            }

                        }

                    ],

                    // ======================================
                    // SHOPPING FILTERS
                    // ======================================

                    filters: [

                        // ==================================
                        // BUSINESS TYPE
                        // ==================================

                        // ==================================
                        // SHARED SEARCH RADIUS
                        // ==================================

                        getRadiusFilter(),
                        {

                            key: 'businessType',

                            type: 'cards',

                            layout: 'grid',

                            label: @json(__('maskana-filter-type-label')),

                            icon: 'bi bi-shop',

                            defaultValue: null,

                            options: [

                                {

                                    value: 'PRODUCTS',

                                    label: @json(__('frontend.yapita.filters.types.products')),

                                    icon: 'bi bi-cart3'

                                },

                                {

                                    value: 'SERVICES',

                                    label: @json(__('frontend.yapita.filters.types.services')),

                                    icon: 'bi bi-wrench-adjustable'

                                },

                                {

                                    value: 'BOTH',

                                    label: @json(__('frontend.yapita.filters.types.both')),

                                    icon: 'bi bi-layers'

                                }

                            ]

                        },

                        // ==================================
                        // CATEGORIES
                        // ==================================

                        {

                            key: 'categoryId',

                            type: 'cards',

                            layout: 'carousel',

                            label: @json(__('filters.categories.title')),

                            icon: 'bi bi-grid',

                            defaultValue: null,

                            showCount: true,

                            options: yapitaShopCategoryOptions

                        },

                        // ==================================
                        // SUBCATEGORIES
                        // ==================================

                        {

                            key: 'subcategoryIds',

                            type: 'cards-multiple',

                            layout: 'carousel',

                            label: @json(__('maskana-filter-subcategory-label')),

                            icon: 'bi bi-tags',

                            defaultValue: [],

                            dependsOn: 'categoryId',

                            optionsSource: 'children',

                            hideWhenEmpty: true,

                            showCount: true

                        },

                        // ==================================
                        // PROMOTIONS
                        // ==================================

                        {

                            key: 'onlyPromotions',

                            type: 'switch',

                            label: @json(__('maskana-filter-promotions-label')),

                            description:
                            @json(__('maskana-filter-promotions-description')),

                            icon: 'bi bi-percent',

                            defaultValue: false

                        },


                    ]

                },

                // ==========================================
                // 2. EVENTS - QUÉ HACER
                // ==========================================

                events: {

                    enabled: true,
                    endpointSelector: '#search-nearby-events-manager-action',

                    pagination: {
                        current: 1,
                        rowCount: 10
                    },
                    title:@json(__('gamification.what_to_do')),

                    asideTitle: @json(__('frontend.yapita.discovery.events.aside_title')),

                    filtersTitle: @json(__('frontend.yapita.discovery.events.filters_title')),

                    icon: 'bi-calendar-event',

                    placeholder:
                    @json(__('frontend.yapita.discovery.events.placeholder')),

                    // ======================================
                    // COLORS
                    // ======================================

                    colors: {

                        primary: '#A56800',

                        soft: '#FFF2D1'

                    },

                    // ======================================
                    // INTEGRATION DATA
                    // ======================================

                    data: {

                        module: 'events',

                        entity: 'event',

                        searchTypes: [

                            'event',

                            'activity',

                            'experience'

                        ]

                    },

                    events: {},

                    // ======================================
                    // ASIDE ACTIONS
                    // ======================================

                    actions: [

                        {

                            key: 'events',

                            title: @json(__('frontend.yapita.events.actions.events')),

                            icon: 'bi-calendar-event',

                            data: {

                                entity: 'event'

                            }

                        },

                        {

                            key: 'activities',

                            title: @json(__('frontend.yapita.events.actions.activities')),

                            icon: 'bi-activity',

                            data: {

                                entity: 'activity'

                            }

                        },

                        {

                            key: 'experiences',

                            title: @json(__('frontend.business-details.menu-top.seven.option-three')),

                            icon: 'bi-stars',

                            data: {

                                entity: 'experience'

                            }

                        }

                    ],

                    // ======================================
                    // EVENT FILTERS
                    // ======================================

                    filters: [
                        {
                            key: 'priceType',
                            type: 'cards',
                            layout: 'grid',
                            label: @json(__('frontend.yapita.events.filters.price')),
                            icon: 'bi bi-ticket-perforated',
                            defaultValue: null,
                            allowEmpty: true,
                            options: [
                                {value: 'FREE', label: @json(__('frontend.yapita.common.free')), icon: 'bi bi-gift'},
                                {value: 'PAID', label: @json(__('frontend.yapita.common.paid')), icon: 'bi bi-wallet2'}
                            ]
                        },
                        {
                            key: 'date',
                            type: 'cards',
                            layout: 'grid',
                            label: @json(__('frontend.yapita.events.filters.date')),
                            icon: 'bi bi-calendar-event',
                            defaultValue: 'today',
                            allowEmpty: false,
                            options: [
                                {value: 'today', label: @json(__('frontend.yapita.common.today')), icon: 'bi bi-calendar-check'},
                                {value: 'range', label: @json(__('frontend.yapita.events.filters.choose_dates')), icon: 'bi bi-calendar-range'},
                                {value: 'all', label: @json(__('frontend.yapita.common.all')), icon: 'bi bi-calendar3'}
                            ]
                        },
                        {
                            key: 'dateFrom',
                            type: 'date',
                            label: @json(__('frontend.yapita.common.from')),
                            defaultValue: '',
                            showWhen: {key: 'date', value: 'range'}
                        },
                        {
                            key: 'dateTo',
                            type: 'date',
                            label: @json(__('frontend.yapita.events.filters.end_date')),
                            defaultValue: '',
                            showWhen: {key: 'date', value: 'range'}
                        },
                        {
                            key: 'categoryIds',
                            type: 'cards-multiple',
                            layout: 'carousel',
                            label: @json(__('frontend.yapita.events.filters.interests')),
                            icon: 'bi bi-grid',
                            defaultValue: [],
                            showCount: true,
                            options: yapitaEventCategoryOptions
                        },
                        getRadiusFilter()
                    ]

                },

                // ==========================================
                // 3. ROUTES - DÓNDE IR
                // ==========================================

                routes: {

                    enabled: true,

                    endpointSelector:
                        '#search-nearby-routes-manager-action',

                    // ======================================
                    // PAGINATION
                    // ======================================

                    pagination: {

                        current: 1,

                        rowCount: 10

                    },

                    title: @json(__('frontend.yapita.filters.discovery.routes')),

                    asideTitle: @json(__('frontend.yapita.discovery.routes.aside_title')),

                    filtersTitle: @json(__('frontend.yapita.discovery.routes.filters_title')),

                    icon: 'bi-signpost-split',

                    placeholder:
                    @json(__('frontend.yapita.discovery.routes.placeholder')),

                    // ======================================
                    // COLORS
                    // ======================================

                    colors: {

                        primary: '#234BCC',

                        soft: '#E2EBFC'

                    },

                    // ======================================
                    // INTEGRATION DATA
                    // ======================================

                    data: {

                        module: 'routes',

                        entity: 'route',

                        searchTypes: [

                            'route',

                            'place'

                        ]

                    },

                    events: {},

                    // ======================================
                    // ASIDE ACTIONS
                    // ======================================

                    actions: [

                        {

                            key: 'routes',

                            title: @json(__('frontend.yapita.routes.actions.routes')),

                            icon: 'bi-map',

                            data: {

                                entity: 'route'

                            }

                        },

                        {

                            key: 'culture',

                            title: @json(__('frontend.yapita.routes.actions.culture')),

                            icon: 'bi-bank',

                            data: {

                                category: 'culture'

                            }

                        },

                        {

                            key: 'nature',

                            title: @json(__('frontend.yapita.events.category.nature')),

                            icon: 'bi-tree',

                            data: {

                                category: 'nature'

                            }

                        }

                    ],

                    // ======================================
                    // ROUTE FILTERS
                    // ======================================

                    filters: [

                        getRadiusFilter(),
                        // ==================================
                        // ROUTE TYPE
                        // ==================================

                        {

                            key: 'type_shortcut',

                            type: 'select',

                            label: @json(__('frontend.yapita.routes.filters.type')),

                            icon: 'bi bi-signpost-split',

                            defaultValue: '',

                            options: []

                        },

                        // ==================================
                        // ADVENTURE TYPE
                        // ==================================

                        {

                            key: 'adventure_type',

                            type: 'select',

                            label: @json(__('frontend.yapita.routes.filters.adventure_type')),

                            icon: 'bi bi-compass',

                            defaultValue: '',

                            options: []

                        },

                        // ==================================
                        // SHARED SEARCH RADIUS
                        // ==================================


                    ]

                },
                earn: {

                    enabled: true,

                    comingSoon: false,

                    navLabel: @json(__('frontend.menu.home.how-it-works.customers.three.title')),

                    navOrder: 4,

                    title: @json(__('frontend.business-details.menu-top.six.option-two')),

                    asideTitle: @json(__('play_learn_and_earn_yapitas')),

                    filtersTitle: @json(__('frontend.yapita.discovery.earn.filters_title')),

                    icon: 'bi-coin',

                    endpointSelector:
                        '#action-manager-business-gamification-home',

                    placeholder: @json(__('frontend.yapita.discovery.earn.placeholder')),

                    pagination: {

                        current: 1,

                        rowCount: 10

                    },

                    colors: {

                        primary: '#6241CC',

                        soft: '#EDE8FD'

                    },

                    data: {

                        module: 'earn',

                        entity: 'task',

                        country_id: '',

                        searchTypes: [
                            'task',
                            'game',
                            'challenge'
                        ]

                    },

                    events: {},

                    actions: [],

                    filters: [

                        getRadiusFilter(),

                        {
                            key: 'check',

                            type: 'switch',

                            label: @json(__('filters.toggleNearMe')),

                            description: @json(__('frontend.yapita.discovery.earn.nearby_description')),

                            icon: 'bi bi-geo-alt',

                            defaultValue: false
                        },

                        {
                            key: 'categoryId',

                            type: 'cards',

                            layout: 'carousel',

                            label: @json(__('filters.categories.title')),

                            icon: 'bi bi-grid',

                            defaultValue: null,

                            showCount: true,

                            options: yapitaShopCategoryOptions
                        },

                        {
                            key: 'subcategoryIds',

                            type: 'cards-multiple',

                            layout: 'carousel',

                            label: @json(__('maskana-filter-subcategory-label')),

                            icon: 'bi bi-tags',

                            defaultValue: [],

                            dependsOn: 'categoryId',

                            optionsSource: 'children',

                            hideWhenEmpty: true,

                            showCount: true
                        }

                    ]

                }
            }

        };

    })();
</script>


<script
    id="yapita-filters-js"
    data-module="home"
    data-component="filters"
>

    var YapitaFilters = {

        controller: null,

        selectors: {

            trigger: '#yapita-filters-trigger',

            count: '#yapita-filters-count',

            form: '#yapita-filters-form',

            fields: '#yapita-filters-fields',

            field: '[data-yapita-filter]',

            reset: '#yapita-filters-reset'

        },

        init: function (controller) {

            this.controller = controller;

            this.bindEvents();

            this.sync();

        },

        bindEvents: function () {

            var self = this;

            $(document)

                .off('.yapitaFilters')

                .on(
                    'click.yapitaFilters',

                    self.selectors.trigger,

                    function () {

                        self.controller.emit('filtersOpen');

                        YapitaAside.open('filters');

                    }
                )

                .on(
                    'submit.yapitaFilters',

                    self.selectors.form,

                    function (event) {

                        event.preventDefault();

                        self.apply();

                    }
                )

                .on(
                    'click.yapitaFilters',

                    self.selectors.reset,

                    function () {

                        var defaults = self.controller.getDefaults();
                        // El radio aplicado es compartido entre modalidades.
                        defaults.radiusKm = self.controller.getRadiusKm();
                        self.render(defaults);

                    }
                )

                .on(
                    'input.yapitaFilters',

                    self.selectors.fields
                    + ' input[type="range"]',

                    function () {

                        var unit = $(this).attr('data-unit')
                            || '';

                        $(this)

                            .closest('.yapita-explore-aside__field-group')

                            .find('.yapita-explore-aside__field-value')

                            .text($(this).val() + ' ' + unit);
                        $(this)
                            .closest('.yapita-explore-aside__field-group')
                            .find('[data-role="diameter"]')
                            .text(YapitaExploreI18n.format(@json(__('frontend.yapita.filters.diameter')), {value: Number($(this).val()) * 2, unit: unit}));

                    }
                )
                .on(
                    'input.yapitaFilters change.yapitaFilters',
                    self.selectors.fields + ' input[type="date"]',
                    function () {
                        var $fields = $(self.selectors.fields);
                        var from = $fields.find('[data-yapita-filter="dateFrom"]').val();
                        var end = $fields.find('[data-yapita-filter="dateTo"]')[0];
                        if (end) {
                            end.min = from || '';
                            end.setCustomValidity('');
                        }
                    }
                )
                .on(
                    'click.yapitaFilters',
                    self.selectors.fields + ' [data-yapita-card-option]',
                    function () {
                        self.selectCard($(this));
                    }
                );

        },

        selectCard: function ($button) {

            var self = this;

            var key = $button.attr(
                'data-yapita-card-option'
            );

            var index = Number(
                $button.attr('data-option-index')
            );

            var mode = this.controller.getMode();

            var field = (mode.filters || [])

                .find(function (item) {

                    return item.key === key;

                });

            if (!field) {
                return;
            }

            var values = this.getValues();

            var options = this.getFieldOptions(
                field,
                values
            );

            var option = options[index];

            if (!option) {
                return;
            }

            var value = option.value;

            // ======================================
            // SELECCIÓN MÚLTIPLE
            // ======================================

            if (field.type === 'cards-multiple') {

                var selected = Array.isArray(values[key])

                    ? values[key].slice()

                    : [];

                var selectedIndex = selected.findIndex(
                    function (item) {

                        return String(item) === String(value);

                    }
                );

                if (selectedIndex >= 0) {

                    selected.splice(selectedIndex, 1);

                } else {

                    selected.push(value);

                }

                values[key] = selected;

            } else {

                // ==================================
                // SELECCIÓN ÚNICA
                // ==================================

                values[key] = field.allowEmpty === false
                    ? value
                    : (String(values[key]) === String(value) ? null : value);

                if (key === 'date' && values[key] === 'range' &&
                    this.controller.state.activeMode === 'events') {
                    var parts = new Intl.DateTimeFormat('en-CA', {
                        timeZone: 'America/Guayaquil',
                        year: 'numeric', month: '2-digit', day: '2-digit'
                    }).formatToParts(new Date());
                    var p = Object.fromEntries(parts.map(function (item) {
                        return [item.type, item.value];
                    }));
                    var today = p.year + '-' + p.month + '-' + p.day;
                    values.dateFrom = values.dateFrom || today;
                    values.dateTo = values.dateTo || values.dateFrom;
                }

            }

            // ======================================
            // REINICIAR CAMPOS DEPENDIENTES
            // ======================================

            $.each(mode.filters || [], function (_, item) {

                if (item.dependsOn === key) {

                    values[item.key] =

                        Array.isArray(item.defaultValue)

                            ? item.defaultValue.slice()

                            : item.defaultValue;

                    $(self.selectors.fields)

                        .find('[data-card-field]')

                        .filter(function () {

                            return $(this).attr('data-card-field')
                                === item.key;

                        })

                        .scrollLeft(0);

                }

            });

            // ======================================
            // ACTUALIZAR CONTENIDO
            // ======================================

            this.render(values);

            // ======================================
            // VERIFICAR INFORMACIÓN CAPTURADA
            // ======================================

            console.log(
                '[YapitaFilters] Campo seleccionado:',
                key
            );

            console.log(
                '[YapitaFilters] Filtros:',
                values
            );

        },

        render: function (values) {

            var self = this;

            var mode = this.controller.getMode();

            var $container = $(this.selectors.fields)
                .attr('data-mode', this.controller.state.activeMode);

            var scrollPositions = {};

            values = values || {};

            // ======================================
            // CONSERVAR SCROLL DE CARRUSELES
            // ======================================

            $container.find('[data-card-field]').each(function () {

                scrollPositions[$(this).attr('data-card-field')] =
                    $(this).scrollLeft();

            });

            $container.empty();

            // ======================================
            // GENERAR CAMPOS SEGÚN MODALIDAD
            // ======================================

            $.each(mode.filters || [], function (index, field) {

                var value = values[field.key] !== undefined

                    ? values[field.key]

                    : field.defaultValue;

                $container.append(
                    self.createField(
                        field,
                        value,
                        values
                    )
                );

            });

            // ======================================
            // RESTAURAR SCROLL
            // ======================================

            $container.find('[data-card-field]').each(function () {

                var key = $(this).attr('data-card-field');

                $(this).scrollLeft(
                    scrollPositions[key] || 0
                );

            });

        },
        // ==========================================
// GENERAR FILTROS TIPO CARDS
// ==========================================

        createCardsField: function (field, value, values) {

            var multiple = field.type === 'cards-multiple';

            var options = this.getFieldOptions(
                field,
                values
            );

            var selected = multiple

                ? Array.isArray(value) ? value : []

                : value ?? null;

            var $group = $('<div>', {

                class: 'yapita-explore-aside__field-group'
                    + ' yapita-explore-aside__field-group--cards'

            });

            // ======================================
            // HEADER
            // ======================================

            var $header = $('<div>', {

                class: 'yapita-explore-aside__cards-header'

            });

            var $title = $('<h3>', {

                class: 'yapita-explore-aside__cards-title'

            });

            if (field.icon) {

                $title.append(
                    $('<i>', {

                        class: field.icon,

                        'aria-hidden': 'true'

                    })
                );

            }

            $title.append(
                $('<span>', {

                    text: field.label

                })
            );

            $header.append($title);

            // ======================================
            // CONTADOR
            // ======================================

            if (field.showCount) {

                $header.append(
                    $('<span>', {

                        class: 'yapita-explore-aside__cards-count',

                        text: multiple

                            ? selected.length + ' / ' + options.length

                            : options.length

                    })
                );

            }

            // ======================================
            // CONTENEDOR
            // ======================================

            var $container = $('<div>', {

                class: 'yapita-explore-aside__cards'
                    + ' yapita-explore-aside__cards--'
                    + (field.layout === 'grid' ? 'grid' : 'carousel'),

                'data-card-field': field.key,

                role: 'group',

                'aria-label': field.label

            });

            // ======================================
            // GENERAR TARJETAS
            // ======================================

            $.each(options, function (index, option) {

                var active = multiple

                    ? selected.some(function (id) {

                        return String(id)
                            === String(option.value);

                    })

                    : String(selected)
                    === String(option.value);

                var $button = $('<button>', {

                    type: 'button',

                    class: 'yapita-explore-aside__card',

                    'data-yapita-card-option': field.key,

                    'data-value': option.value,

                    'data-option-index': index,

                    'aria-pressed': String(active)

                });

                $button.toggleClass(
                    'yapita-explore-aside__card--active',

                    active
                );

                $button.append(
                    $('<i>', {

                        class: 'bi bi-check-circle-fill'
                            + ' yapita-explore-aside__card-check',

                        'aria-hidden': 'true'

                    }),

                    $('<i>', {

                        class: (option.icon || 'bi bi-grid')
                            + ' yapita-explore-aside__card-icon',

                        'aria-hidden': 'true'

                    }),

                    $('<span>', {

                        class: 'yapita-explore-aside__card-label',

                        text: option.label

                    })
                );

                $container.append($button);

            });

            // ======================================
            // INPUT UTILIZADO POR EL FORMULARIO
            // ======================================

            var $input = $('<input>', {

                type: 'hidden',

                'data-yapita-filter': field.key,

                'data-filter-type': field.type

            }).val(
                JSON.stringify(selected)
            );

            $group.append(
                $header,

                $container,

                $input
            );

            // Ocultar subcategorías cuando no hay datos.

            $group.prop(
                'hidden',

                Boolean(field.hideWhenEmpty)
                && options.length === 0
            );

            return $group;

        },
// ==========================================
// OBTENER OPCIONES DINÁMICAS
// ==========================================

        getFieldOptions: function (field, values) {

            if (!field.dependsOn) {

                return field.options || [];

            }

            var mode = this.controller.getMode();

            var parentField = (mode.filters || [])

                .find(function (item) {

                    return item.key === field.dependsOn;

                });

            if (!parentField) {

                return [];

            }

            var parentValue = values[field.dependsOn];

            var parentOption = (parentField.options || [])

                .find(function (option) {

                    return String(option.value)
                        === String(parentValue);

                });

            if (!parentOption) {

                return [];

            }

            return parentOption[
            field.optionsSource || 'children'
                ] || [];

        },
        createField: function (field, value, values) {
            // ======================================
            // TARJETAS DINÁMICAS
            // ======================================

            if (
                field.type === 'cards' ||
                field.type === 'cards-multiple'
            ) {

                return this.createCardsField(
                    field,

                    value,

                    values || {}
                );

            }
            var id = 'yapita-filter-'

                + this.controller.state.activeMode

                + '-'

                + field.key;

            var $group = $('<div>', {

                class: 'yapita-explore-aside__field-group'

            });

            var $label = $('<label>', {

                for: id,

                class: 'yapita-explore-aside__field-label',

                text: field.label

            });

            var $input;

            switch (field.type) {

                // ==============================
                // SELECT
                // ==============================

                case 'select':

                    $input = $('<select>', {

                        id: id,

                        class: 'form-select '
                            + 'yapita-explore-aside__field'

                    });

                    $('<option>', {

                        value: '',

                        text: @json(__('shop.filters.field-0'))

                    }).appendTo($input);

                    $.each(
                        field.options || [],

                        function (index, option) {

                            $('<option>', {

                                value: option.value,

                                text: option.label

                            }).appendTo($input);

                        }
                    );

                    $input.val(String(value ?? ''));

                    if (!(field.options || []).length) {

                        $input.prop('disabled', true);

                    }

                    $group.append($label, $input);

                    break;

                // ==============================
                // SWITCH
                // ==============================

                case 'switch':

                    $group.addClass(
                        'form-check form-switch'
                    );

                    $input = $('<input>', {

                        id: id,

                        type: 'checkbox',

                        role: 'switch',

                        class: 'form-check-input '
                            + 'yapita-explore-aside__field'

                    });

                    $input.prop('checked', value === true);

                    $label.addClass('form-check-label');

                    $group.append($input, $label);

                    break;

                // ==============================
                // RANGE
                // ==============================

                case 'date':
                    $input = $('<input>', {
                        id: id,
                        type: 'date',
                        class: 'form-control yapita-explore-aside__field'
                    }).val(value || '');
                    if (field.key === 'dateTo' && (values || {}).dateFrom) {
                        $input.attr('min', values.dateFrom);
                    }
                    $group.append($label, $input);
                    break;

                case 'range':

                    $('<span>', {

                        class: 'yapita-explore-aside__field-value',

                        text: value + ' ' + (field.unit || '')

                    }).appendTo($label);

                    $input = $('<input>', {

                        id: id,

                        type: 'range',

                        min: field.min,

                        max: field.max,

                        step: field.step || 1,

                        class: 'form-range '
                            + 'yapita-explore-aside__field',

                        'data-unit': field.unit || ''

                    }).val(value);

                    $group.append($label, $input);

                    break;

                // ==============================
                // INPUT
                // ==============================

                default:

                    $input = $('<input>', {

                        id: id,

                        type: 'text',

                        class: 'form-control '
                            + 'yapita-explore-aside__field',

                        placeholder: field.placeholder || ''

                    }).val(value ?? '');

                    $group.append($label, $input);

                    break;

            }

            $input.attr({

                'data-yapita-filter': field.key,

                'data-filter-type': field.type

            });
            if (field.description) {

                $group.append(
                    $('<small>', {

                        class: 'yapita-explore-aside__field-description',

                        text: field.description

                    })
                );

            }

            if (field.type === 'range' && field.showDiameter) {

                $group.append(
                    $('<small>', {

                        class: 'yapita-explore-aside__field-description',

                        'data-role': 'diameter',

                        text: YapitaExploreI18n.format(@json(__('frontend.yapita.filters.diameter')), {value: Number(value) * 2, unit: field.unit || ''})

                    })
                );

            }
            $group.attr('data-yapita-filter-group', field.key);

            if (field.showWhen) {
                var visible = (values || {})[field.showWhen.key] === field.showWhen.value;
                $group.prop('hidden', !visible);
                $input.prop('disabled', !visible);
                $input.prop('required', visible);
            }

            return $group;

        },

        getValues: function () {

            var result = {};

            $(this.selectors.fields)

                .find(this.selectors.field)

                .each(function () {

                    var $field = $(this);

                    var key = $field.attr(
                        'data-yapita-filter'
                    );

                    var type = $field.attr(
                        'data-filter-type'
                    );

                    switch (type) {

                        case 'cards':

                        case 'cards-multiple':

                            try {

                                result[key] = JSON.parse(
                                    $field.val()
                                );

                            } catch (error) {

                                result[key] = type === 'cards-multiple'
                                    ? []
                                    : null;

                            }

                            break;

                        case 'switch':

                            result[key] = $field.is(':checked');

                            break;

                        case 'range':

                            result[key] = Number($field.val());

                            break;

                        default:

                            result[key] = $field.val() ?? '';

                            break;
                    }

                });

            return result;

        },

        apply: function () {

            var values = this.getValues();

            var mode = this.controller.state.activeMode;

            if (mode === 'events' && values.date === 'range') {
                var end = $(this.selectors.fields)
                    .find('[data-yapita-filter="dateTo"]')[0];
                if (!values.dateFrom || !values.dateTo || values.dateTo < values.dateFrom) {
                    if (end) {
                        end.setCustomValidity(@json(__('frontend.yapita.filters.date_range_invalid')));
                        end.reportValidity();
                    }
                    return;
                }
                if (end) end.setCustomValidity('');
            }

            this.controller.setFilters(values);

            this.sync();

            this.controller.emit(
                'filtersApply',

                {
                    source: 'apply'
                }
            );

            if (mode === 'shopping') {

                YapitaAside.close();

            } else {

                YapitaAside.open('mode');

            }

        },

        count: function () {

            var mode = this.controller.getMode();

            var values = this.controller.getModeState().filters;

            var count = 0;

            $.each(mode.filters || [], function (index, field) {

                var value = values[field.key] !== undefined

                    ? values[field.key]

                    : field.defaultValue;

                if (field.showWhen) return;

                if (Array.isArray(value)) {

                    count += value.length;

                } else if (value !== field.defaultValue) {

                    count++;

                }

            });

            return count;

        },

        // ==========================================================
// YAPITA FILTERS - SYNCHRONIZE BUTTONS
// ==========================================================

        sync: function () {

            var count = this.count();

            var hasFilters = count > 0;

            var countText = count > 99

                ? '99+'

                : count;

            // ==========================================
            // MAIN FILTERS BUTTON
            // ==========================================

            $(this.selectors.count)

                .text(countText)

                .prop('hidden', !hasFilters);

            $(this.selectors.trigger)

                .toggleClass(
                    'is-active',

                    hasFilters
                )

                .attr(
                    'aria-label',

                    YapitaExploreI18n.format(@json(__('frontend.yapita.filters.open_with_count')), {count: count})
                );

            // ==========================================
            // ASIDE FILTERS BUTTON
            // ==========================================

            $('#yapita-explore-aside-filters-count')

                .text(countText)

                .prop('hidden', !hasFilters);

            $('#yapita-explore-aside-filters-trigger')

                .toggleClass(
                    'yapita-explore-aside__filters-trigger--active',

                    hasFilters
                )

                .attr(
                    'aria-label',

                    YapitaExploreI18n.format(@json(__('frontend.yapita.filters.open_with_count')), {count: count})
                );

        },

        destroy: function () {

            $(document).off('.yapitaFilters');

        }

    };

</script>

<script
    id="yapita-explore-aside-js"
    data-module="home"
    data-component="explore-aside"
>

    var YapitaAside = {

        controller: null,

        instance: null,

        view: null,

        openedMode: null,

        selectors: {
            filtersTrigger:
                '#yapita-explore-aside-filters-trigger',

            filtersCount:
                '#yapita-explore-aside-filters-count',
            container: '#yapita-explore-aside',

            title: '#yapita-explore-aside-title',

            icon: '#yapita-explore-aside-icon',

            body: '#yapita-explore-aside-body',

            form: '#yapita-filters-form',

            action: '[data-yapita-aside-action]'

        },

        init: function (controller) {

            this.controller = controller;

            var element = document.querySelector(
                this.selectors.container
            );

            this.instance = bootstrap.Offcanvas

                .getOrCreateInstance(element, {

                    backdrop: false,

                    scroll: true

                });

            this.bindEvents();

        },

        bindEvents: function () {

            var self = this;

            $(document)

                .off('.yapitaAside')
                // ==========================================
                // YAPITA ASIDE - FILTERS SHORTCUT
                // ==========================================

                .on(
                    'click.yapitaAside',

                    self.selectors.filtersTrigger,

                    function (event) {

                        event.preventDefault();

                        event.stopPropagation();

                        // Invocar el filtro principal.

                        $('#yapita-filters-trigger').trigger('click');

                    }
                )
                .on(
                    'click.yapitaAside',

                    self.selectors.container + ' '
                    + self.selectors.action,

                    function () {

                        var action = $(this).data(
                            'yapitaAction'
                        );

                        self.controller.emit(
                            'asideAction',

                            {

                                action: action.key,

                                actionTitle: action.title,

                                actionData: action.data || {}

                            },

                            self.openedMode
                        );

                        if (action.closeOnSelect !== false) {

                            self.close();

                        }

                    }
                )

                .on(
                    'hidden.bs.offcanvas.yapitaAside',

                    self.selectors.container,

                    function () {

                        if (self.openedMode) {

                            self.controller.emit(
                                'asideClose',

                                {
                                    view: self.view
                                },

                                self.openedMode
                            );

                        }

                    }
                );

        },

        open: function (view) {

            var mode = this.controller.getMode();

            this.view = view || 'mode';
            $(this.selectors.filtersTrigger).prop(
                'hidden',

                this.view !== 'mode'
            );

            YapitaFilters.sync();
            this.openedMode =
                this.controller.state.activeMode;

            $(this.selectors.container)

                .css(
                    '--yapita-mode-color',
                    mode.colors.primary
                )

                .css(
                    '--yapita-mode-soft',
                    mode.colors.soft
                );

            $(this.selectors.icon).attr(
                'class',

                'bi ' + mode.icon

                + ' yapita-explore-aside__icon'
            );

            if (this.view === 'filters') {

                this.renderFilters();

            } else {

                this.renderMode();

            }

            this.instance.show();

            this.controller.emit(
                'asideOpen',

                {

                    view: this.view,

                    container: this.view === 'filters'

                        ? '#yapita-filters-fields'

                        : this.selectors.body

                }
            );

        },

        renderFilters: function () {

            var mode = this.controller.getMode();

            $(this.selectors.title).text(
                mode.filtersTitle
            );

            $(this.selectors.body).prop('hidden', true);

            $(this.selectors.form).prop('hidden', false);

            YapitaFilters.render(
                this.controller.getModeState().filters
            );

        },

        renderMode: function () {

            var mode = this.controller.getMode();

            var $body = $(this.selectors.body);

            $(this.selectors.title).text(mode.asideTitle);

            $(this.selectors.form).prop('hidden', true);

            $body

                .empty()

                .prop('hidden', false);
// ======================================
// RENDERIZAR RESULTADOS PAGINADOS
// ======================================

            var activeMode = this.controller.state.activeMode;

            var provider =
                YapitaExploreIntegration.providers[activeMode];

            if (
                provider &&
                typeof provider.render === 'function'
            ) {

                provider.render();

                return;

            }
            $.each(mode.actions || [], function (index, action) {

                var $button = $('<button>', {

                    type: 'button',

                    class: 'yapita-explore-aside__action',

                    'data-yapita-aside-action': action.key

                });

                $button.data('yapitaAction', action);

                $('<i>', {

                    class: 'bi '

                        + action.icon

                        + ' yapita-explore-aside__action-icon',

                    'aria-hidden': 'true'

                }).appendTo($button);

                $('<span>', {

                    class: 'yapita-explore-aside__action-label',

                    text: action.title

                }).appendTo($button);

                $('<i>', {

                    class: 'bi bi-chevron-right',

                    'aria-hidden': 'true'

                }).appendTo($button);

                $body.append($button);

            });

        },

        close: function () {

            if (this.instance) {

                this.instance.hide();

            }

        },

        destroy: function () {

            $(document).off('.yapitaAside');

            if (this.instance) {

                this.instance.dispose();

                this.instance = null;

            }

        }

    };

</script>

<script
    id="yapita-explore-js"
    data-module="home"
    data-component="explore"
>

    var YapitaExplore = {

        config: null,

        initialized: false,

        state: {

            activeMode: null,

            modes: {}

        },

        // ======================================
        // INICIALIZACIÓN
        // ======================================

        init: function (config) {

            if (

                this.initialized ||

                !$('#yapita-explore').length

            ) {

                return;

            }

            var self = this;

            this.config = config;

            var enabledModes = Object.keys(config.modes)

                .filter(function (key) {

                    return config.modes[key].enabled !== false;

                });

            if (!enabledModes.length) {

                return;

            }

            this.state.activeMode =

                enabledModes.indexOf(config.initialMode) !== -1

                    ? config.initialMode

                    : enabledModes[0];

            this.state.modes = {};

            $.each(config.modes, function (key, mode) {

                self.state.modes[key] = {

                    query: mode.initialQuery || '',

                    filters: $.extend(
                        {},

                        self.getDefaults(key),

                        mode.initialFilters || {}
                    )

                };

            });

            YapitaSearch.init(this);

            YapitaNavigation.init(this);

            YapitaFilters.init(this);

            YapitaAside.init(this);

            this.sync();

            this.initialized = true;

            this.emit('ready');

        },

        // ======================================
        // MODALIDAD ACTUAL
        // ======================================

        getMode: function (key) {

            key = key || this.state.activeMode;

            return this.config.modes[key];

        },
        getRadiusKm: function (key = null) {

            const state = this.getModeState(key);

            const radius = Number(
                state?.filters?.radiusKm
            );

            return Number.isFinite(radius) &&
            radius >= 1 &&
            radius <= 20

                ? radius

                : radiusKmInit;

        },
        getModeState: function (key) {

            key = key || this.state.activeMode;

            return this.state.modes[key];

        },

        // ======================================
        // FILTROS PREDETERMINADOS
        // ======================================

        getDefaults: function (key) {

            var mode = this.getMode(key);

            var result = {};

            $.each(mode.filters || [], function (index, field) {

                result[field.key] = Array.isArray(field.defaultValue) ? field.defaultValue.slice() : field.defaultValue;

            });

            return result;

        },

        // ======================================
        // SELECCIONAR MODALIDAD
        // ======================================

        selectMode: function (key) {

            var mode = this.config.modes[key];

            if (!mode || mode.enabled === false) {

                return;

            }

            var previous = this.state.activeMode;

            var changed = previous !== key;

            YapitaSearch.cancel();

            this.state.activeMode = key;

            this.sync();

            if (changed) {

                this.emit(
                    'modeChange',

                    {

                        previousMode: previous,

                        changed: true

                    }
                );

            }

            this.emit(
                'modeSelect',

                {

                    previousMode: previous,

                    changed: changed

                }
            );

            if (key === 'shopping') {

                YapitaAside.close();

            } else if (this.config.openAsideOnSelect) {

                YapitaAside.open('mode');

            }

        },

        // ======================================
        // ACTUALIZAR ESTADO
        // ======================================

        setQuery: function (value, key) {

            this.getModeState(key).query =
                String(value ?? '');

        },

        // ==========================================================
// YAPITA EXPLORE - SET FILTERS
// ==========================================================

        setFilters: function (filters = {}, key = null) {

            var self = this;

            key = key || this.state.activeMode;

            var state = this.getModeState(key);

            if (!state) {

                return false;

            }

            // ==========================================
            // CONSERVAR FILTROS ANTERIORES
            // ==========================================

            state.filters = $.extend(
                {},

                state.filters,

                filters
            );

            // ==========================================
            // FILTROS COMPARTIDOS
            // ==========================================

            var sharedKeys =

                this.config.sharedFilterKeys || [];

            sharedKeys.forEach(function (filterKey) {

                var value = state.filters[filterKey];

                if (value === undefined || value === null) {

                    return;

                }

                // ======================================
                // VALIDAR RADIO
                // ======================================

                if (filterKey === 'radiusKm') {

                    value = Number(value);

                    if (

                        !Number.isFinite(value) ||

                        value <= 0

                    ) {

                        value = self.getRadiusKm();

                    }

                }

                // ======================================
                // SINCRONIZAR TODOS LOS PROCESOS
                // ======================================

                $.each(
                    self.state.modes,

                    function (modeKey, modeState) {

                        var mode = self.getMode(modeKey);

                        var exists = (mode.filters || [])

                            .some(function (field) {

                                return field.key === filterKey;

                            });

                        if (exists) {

                            modeState.filters[filterKey] =

                                Array.isArray(value)

                                    ? value.slice()

                                    : value;

                        }

                    }
                );

            });

            console.log(
                '[Yapita Explore] Saved Filters:',

                this.state.modes
            );

            return true;

        },
        // ======================================
        // ACTUALIZAR OPCIONES DINÁMICAS
        // ======================================

        setFilterOptions: function (
            modeKey,
            filterKey,
            options
        ) {

            var mode = this.getMode(modeKey);

            if (!mode || !Array.isArray(options)) {

                return false;

            }

            var field = (mode.filters || [])

                .find(function (item) {

                    return item.key === filterKey;

                });

            if (!field) {

                return false;

            }

            field.options = options;

            var state = this.getModeState(modeKey);

            var currentValue = state.filters[filterKey];

            var exists = options.some(function (option) {

                return String(option.value)

                    === String(currentValue);

            });

            if (!exists && currentValue !== '') {

                state.filters[filterKey] =
                    field.defaultValue;

            }

            if (this.state.activeMode === modeKey) {

                YapitaFilters.sync();

                // Si el panel está visible, conservamos
                // los demás cambios pendientes del usuario.

                if (

                    YapitaAside.view === 'filters' &&

                    $('#yapita-explore-aside').hasClass('show')

                ) {

                    var draft = YapitaFilters.getValues();

                    var draftValue = draft[filterKey];

                    var draftExists = options.some(
                        function (option) {

                            return String(option.value)

                                === String(draftValue);

                        }
                    );

                    if (!draftExists) {

                        draft[filterKey] = field.defaultValue;

                    }

                    YapitaFilters.render(draft);

                }

            }

            return true;

        },

        // ======================================
        // SINCRONIZAR COMPONENTES
        // ======================================

        sync: function () {

            var mode = this.getMode();

            $('#yapita-explore')

                .attr('data-mode', this.state.activeMode)

                .css(
                    '--yapita-mode-color',
                    mode.colors.primary
                )

                .css(
                    '--yapita-mode-soft',
                    mode.colors.soft
                );

            YapitaSearch.sync();

            YapitaNavigation.sync();

            YapitaFilters.sync();

        },

        // ======================================
        // GENERAR PAYLOAD
        // ======================================

        getPayload: function (extra, key) {

            key = key || this.state.activeMode;

            var mode = this.getMode(key);

            var state = this.getModeState(key);

            return $.extend(
                true,

                {},

                {

                    mode: key,

                    title: mode.title,

                    asideTitle: mode.asideTitle,

                    filtersTitle: mode.filtersTitle,

                    icon: mode.icon,

                    placeholder: mode.placeholder,

                    colors: mode.colors,

                    query: state.query,

                    filters: state.filters,

                    data: mode.data,

                    config: mode

                },

                extra || {}
            );

        },

        // ======================================
        // EMITIR EVENTOS PÚBLICOS
        // ======================================

        emit: function (eventKey, extra, modeKey) {

            modeKey = modeKey || this.state.activeMode;

            var mode = this.getMode(modeKey);

            var eventName = this.config.events[eventKey];

            var payload = this.getPayload(
                extra,

                modeKey
            );

            payload.event = eventKey;

            // Evento global.

            if (eventName) {

                $(document).trigger(
                    eventName,

                    [payload]
                );

            }

            // Evento personalizado por modalidad.

            var customEvent = mode.events

                ? mode.events[eventKey]

                : null;

            if (customEvent && customEvent !== eventName) {

                $(document).trigger(
                    customEvent,

                    [payload]
                );

            }

        }

    };


    // ==========================================
    // INICIALIZADOR PRINCIPAL
    // ==========================================


</script>

<script
    id="yapita-explore-integration-js"
    data-module="home"
    data-component="explore-integration"
>

    var YapitaExploreIntegration = {

        map: null,

        controller: null,

        initialized: false,

        started: false,

        activeMode: null,

        sequence: 0,

        references: {},

        providers: {},

        // ======================================
        // EQUIVALENCIA DE MODALIDADES
        // ======================================

        legacyModes: {
            shopping: 'shop',
            events: 'events',
            routes: 'routes',
            earn: 'earn'
        },

        // ======================================
        // INICIALIZACIÓN
        // ======================================

        init: function () {

            if (this.initialized) {

                return;

            }

            this.initialized = true;

            this.registerProviders();

            this.bindEvents();

            this.configureMap();

            this.initMap();

        },
        loadNext: function (mode = null) {

            mode = mode || this.activeMode;

            if (
                !this.map ||
                mode !== this.activeMode ||
                mode !== YapitaExplore.state.activeMode
            ) {

                return false;

            }

            const provider = this.providers[mode];

            if (
                !provider ||
                provider.pagination !== true ||
                typeof provider.loadNext !== 'function'
            ) {

                return false;

            }

            return provider.loadNext();

        },
        // ======================================
        // REGISTRAR PROVEEDORES
        // ======================================

        registerProviders: function () {

            var self = this;

            // ==========================================
            // 1. COMPRA - SHOPPING
            // ==========================================

            this.registerProvider('shopping', {

                pagination: false,

                load: function (context) {

                    return self.loadBusinesses(context);

                },

                clear: function () {

                    clearBusinessMapForRoutes();

                    businessMapArea.setBusinesses([]);

                    clearBusinessMessage();

                    setBusinessLoading(false);

                }

            });

            // ==========================================
            // 2. INICIALIZAR DETALLE DE RUTAS
            // ==========================================

            YapitaRouteDetailManager.init();

            // ==========================================
            // 3. CONFIGURACIÓN DE PROVEEDORES PAGINADOS
            // ==========================================

            const discoveries = {

                routes: YapitaRoutesDiscovery,

                events: YapitaEventsDiscovery,
                earn: YapitaEarnDiscovery
            };

            // ==========================================
            // 4. REGISTRO DINÁMICO DE PROVEEDORES
            // ==========================================

            Object.entries(discoveries).forEach(
                function ([mode, discovery]) {

                    // INICIALIZAR COMPONENTE

                    discovery.init();

                    self.registerProvider(mode, {

                        pagination: true,

                        // NUEVA BÚSQUEDA

                        load: function (context) {

                            return discovery.load(context);

                        },

                        // SIGUIENTE PÁGINA

                        loadNext: function () {

                            return discovery.loadNext();

                        },

                        // LIMPIAR RESULTADOS Y MARCADORES

                        clear: function () {

                            discovery.clear();

                        },

                        // RENDERIZAR EN EL MISMO ASIDE

                        render: function () {

                            discovery.render();

                        }

                    });

                }
            );

        },

        registerProvider: function (mode, provider) {

            this.providers[mode] = provider;

        },

        // ======================================
        // INICIAR MAPA UNA SOLA VEZ
        // ======================================

        initMap: function () {

            if (mapController && mapSearchState.map) {

                this.map = mapSearchState.map;

                this.controller = mapController;

                this.tryStart();

                return;

            }

            if (!mapController) {

                initManager();

            }

        },

        // ======================================
        // VERIFICAR INICIALIZACIÓN
        // ======================================

        tryStart: function () {

            var self = this;

            if (

                this.started ||

                !this.map ||

                !YapitaExplore.initialized

            ) {

                return;

            }

            this.started = true;

            // Esperar a que finalice initManager/initMap.

            setTimeout(function () {

                self.map.invalidateSize({

                    pan: false

                });

                self.load(
                    YapitaExplore.getPayload()
                );

            }, 0);

        },

        // ======================================
        // CONFIGURAR MAP SEARCH EXISTENTE
        // ======================================

        configureMap: function () {

            var self = this;

            configureMapSearchDiscovery({
                getRadiusKm: function () {

                    return YapitaExplore.getRadiusKm();

                },
                getDiscoveryMode: function () {

                    var mode = YapitaExplore.state.activeMode;

                    return self.legacyModes[mode] || 'shop';

                },

                canLoadBusinesses: function () {

                    return YapitaExplore.state.activeMode

                        === 'shopping';

                },

                getReferenceCenter: function () {

                    var mode = YapitaExplore.state.activeMode;

                    return self.references[mode] || null;

                },

                onApply: function (params) {

                    const payload = YapitaExplore.getPayload();

                    const result = self.load(
                        payload,
                        params.center
                    );

                    if (
                        result !== false &&
                        result != null &&
                        self.providers[payload.mode]?.pagination === true
                    ) {

                        YapitaAside.open('mode');

                    }

                    return result;

                }

            });

        },

        // ======================================
        // EVENTOS
        // ======================================

        bindEvents: function () {

            var self = this;

            // Evento nativo que entrega Leaflet.

            document.addEventListener(
                'yapita:map:ready',

                function (event) {

                    self.map = event.detail.map;

                    self.controller = event.detail.controller;

                    self.tryStart();

                },

                {
                    once: true
                }
            );

            // Eventos jQuery de los nuevos componentes.

            $(document)

                .off('.yapitaExploreIntegration')

                .on(
                    'yapita:explore:ready.yapitaExploreIntegration',

                    function () {

                        self.tryStart();

                    }
                )

                .on(
                    'yapita:mode:change.yapitaExploreIntegration',

                    function (event, data) {

                        if (!self.started) {

                            return;

                        }

                        self.load(
                            data,

                            self.map.getCenter()
                        );

                    }
                )

                .on(
                    'yapita:search:change.yapitaExploreIntegration '

                    + 'yapita:search:submit.yapitaExploreIntegration '

                    + 'yapita:filters:apply.yapitaExploreIntegration',

                    function (event, data) {

                        if (!self.started) {

                            return;

                        }

                        self.load(data);

                    }
                )

                .on(
                    'yapita:aside:action.yapitaExploreIntegration',

                    function (event, data) {

                        self.executeAction(data);

                    }
                );

        },

        // ======================================
        // OBTENER CENTRO DE BÚSQUEDA
        // ======================================

        getCenter: function (mode, center) {

            var reference = center

                || this.references[mode]

                || this.map.getCenter();

            return {

                lat: Number(reference.lat),

                lng: Number(reference.lng)

            };

        },

        // ======================================
        // CAMBIAR CAPAS Y PROVEEDOR
        // ======================================

        // ==========================================
// ACTIVAR MODALIDAD Y LIMPIAR DATOS
// ==========================================

        activateMode: function (mode) {

            var previousMode = this.activeMode;

            // ======================================
            // INVALIDAR RESPUESTAS ANTERIORES
            // ======================================

            this.sequence++;

            this.activeMode = mode;

            // ======================================
            // PROVEEDORES QUE DEBEN LIMPIARSE
            // ======================================

            var modes = [...new Set([previousMode, mode])];

            var self = this;

            modes.forEach(function (key) {

                if (!key) {
                    return;
                }

                var provider = self.providers[key];

                if (!provider) {
                    return;
                }

                // Cancelar solicitud pendiente.

                if (typeof provider.cancel === 'function') {

                    provider.cancel();

                }

                // Limpiar datos del proveedor.

                if (typeof provider.clear === 'function') {

                    provider.clear();

                }

            });

            // ======================================
            // LIMPIAR BÚSQUEDA PENDIENTE DEL MAPA
            // ======================================

            clearPendingMapSearch();
            clearBusinessMessage();
        },

        // ======================================
        // CARGAR DATOS
        // ======================================

        // ==========================================
// CARGAR DATOS
// ==========================================

        load: function (data, center = null) {

            // ======================================
            // VALIDACIONES INICIALES
            // ======================================

            if (

                !data ||

                !this.map ||

                data.mode !== YapitaExplore.state.activeMode

            ) {

                return false;

            }

            var self = this;

            // ======================================
            // LIMPIAR DATOS ANTERIORES
            // ======================================
            // Se ejecuta siempre, incluso si no existe
            // un proveedor para la modalidad seleccionada.
            // ======================================

            this.activateMode(data.mode);

            // ======================================
            // IDENTIFICADOR DE SOLICITUD
            // ======================================

            var requestId = this.sequence;

            // ======================================
            // OBTENER PROVEEDOR
            // ======================================

            var provider = this.providers[data.mode];

            if (

                !provider ||

                typeof provider.load !== 'function'

            ) {

                console.warn(
                    '[Yapita] Proveedor pendiente:',

                    data.mode
                );

                return false;

            }

            // ======================================
            // OBTENER CENTRO GEOGRÁFICO
            // ======================================

            var position = this.getCenter(
                data.mode,

                center
            );

            if (!isValidMapSearchCenter(position)) {

                console.warn(
                    '[Yapita] Centro geográfico inválido:',

                    position
                );

                return false;

            }

            // ======================================
            // CONSTRUIR CONTEXTO
            // ======================================

            var context = $.extend(
                true,

                {},

                data,

                {

                    center: position,

                    latitude: position.lat,

                    longitude: position.lng,

                    zoom: this.map.getZoom()

                }
            );

            // ======================================
            // REFERENCIAS REALES
            // ======================================

            context.map = this.map;

            context.controller = this.controller;

            context.requestId = requestId;

            // ======================================
            // VALIDAR VIGENCIA DE LA SOLICITUD
            // ======================================

            context.isCurrent = function () {

                return (

                    requestId === self.sequence &&

                    self.activeMode === data.mode &&

                    YapitaExplore.state.activeMode === data.mode

                );

            };

            // ======================================
            // EJECUTAR PROVEEDOR
            // ======================================

            var result = provider.load(context);

            if (result === false || result == null) {

                return false;

            }

            // ======================================
            // GUARDAR CENTRO DE REFERENCIA
            // ======================================

            this.references[data.mode] = position;

            return result;

        },

        // ======================================
        // PROVEEDOR DE EMPRESAS EXISTENTE
        // ======================================

        loadBusinesses: function (context) {

            var filters = context.filters || {};

            var ids = filters.subcategoryIds;

            ids = Array.isArray(ids)

                ? ids

                : ids ? [ids] : [];

            ids = ids

                .map(Number)

                .filter(function (id) {

                    return Number.isInteger(id) && id > 0;

                });

            var radius = Number(filters.radiusKm);

            if (!Number.isFinite(radius) || radius <= 0) {

                radius = radiusKmInit;

            }

            // Invocar UNA SOLA VEZ el método existente.

            return updateBusinessFilters({

                latitude: context.latitude,

                longitude: context.longitude,

                radiusKm: radius,

                subcategoryIds: ids.length ? ids : null,

                searchQuery: String(
                    context.query || ''
                ).trim(),

                onlyWithRedeemableRewards:

                    filters.onlyWithRedeemableRewards

                        ? true

                        : null,

                onlyWithGamesActive:

                    filters.onlyWithGamesActive

                        ? true

                        : null,

                onlyAlliedCompanies:

                    filters.onlyAlliedCompanies

                        ? true

                        : null,
                // ======================================
                // FILTROS ADICIONALES
                // ======================================

                onlyWithRedeemableRewards:
                    filters.onlyWithRedeemableRewards
                        ? true
                        : null,

                onlyWithGamesActive:
                    filters.onlyWithGamesActive
                        ? true
                        : null,

                onlyAlliedCompanies:
                    filters.onlyAlliedCompanies
                        ? true
                        : null

            });

        },

        // ======================================
        // ACCIONES DEL ASIDE
        // ======================================

        executeAction: function (data) {

            var provider = this.providers[data.mode];

            if (

                provider &&

                typeof provider.action === 'function'

            ) {

                return provider.action(data);

            }

            console.log(
                '[Yapita] Acción pendiente de integrar:',

                data
            );

        },

        // ======================================
        // OBTENER INSTANCIA REAL DEL MAPA
        // ======================================

        getMap: function () {

            return this.map;

        }

    };


    // ==========================================
    // INICIALIZACIÓN
    // ==========================================



</script>

<script
    id="yapita-shop-filters-js"
    data-module="home"
    data-component="shop-filters"
>

    var YapitaShopFilters = {

        mode: 'shopping',

        selectors: {

            aside: '#yapita-business-filter-aside',

            trigger: '#yapita-filters-trigger',

            legacyRoot: '#yapita-business-filter',

            genericAside: '#yapita-explore-aside'

        },

        // ==========================================
        // OBTENER INSTANCIA EXISTENTE
        // ==========================================

        getInstance: function () {

            return typeof yapitaBusinessFilter !== 'undefined'
                ? yapitaBusinessFilter
                : null;

        },

        // ==========================================
        // CONVERTIR DATA DEL COMPONENTE ANTERIOR
        // ==========================================

        normalize: function (filters) {

            filters = filters || {};

            var extra = filters.extra || {};

            return {

                businessType:
                    filters.businessType || null,

                categoryId:
                    filters.categoryId || null,

                subcategoryIds:
                    Array.isArray(filters.subcategoryIds)
                        ? filters.subcategoryIds.slice()
                        : [],

                onlyPromotions:
                    Boolean(extra.onlyPromotions),

                radiusKm:
                    Number(extra.radius) || 6

            };

        },

        // ==========================================
        // OBTENER FILTROS
        // ==========================================

        getFilters: function () {

            var instance = this.getInstance();

            if (!instance) {

                return null;

            }

            return this.normalize(
                instance.getFilters()
            );

        },

        // ==========================================
        // ABRIR ASIDE DE COMPRA
        // ==========================================

        open: function () {

            var self = this;

            var instance = this.getInstance();

            if (!instance) {

                console.warn(
                    '[Yapita Shop] Filtros no inicializados.'
                );

                return false;

            }

            var $genericAside = $(
                this.selectors.genericAside
            );

            if ($genericAside.is('.show, .showing, .hiding')) {

                $genericAside.one(
                    'hidden.bs.offcanvas',
                    function () {

                        if (
                            YapitaExplore.state.activeMode
                            === self.mode
                        ) {

                            instance.openAside();

                        }

                    }
                );

                YapitaAside.close();

            } else {

                instance.openAside();

            }

            return true;

        },

        // ==========================================
        // CERRAR ASIDE
        // ==========================================

        close: function () {

            var instance = this.getInstance();

            if (instance) {

                instance.closeAside();

            }

        },

        // ==========================================
        // CONTAR FILTROS ACTIVOS
        // ==========================================

        count: function () {

            var instance = this.getInstance();

            if (!instance) {

                return 0;

            }

            return instance.getActiveFilters().length;

        },

        // ==========================================
        // CAPTURAR CAMBIOS DEL FILTRO ANTERIOR
        // ==========================================

        onChange: function (filters, metadata) {

            if (!YapitaExplore.initialized) {

                return;

            }

            var values = this.normalize(filters);

            var action = metadata?.action || 'change';

            // Guardar estado de Compra.

            YapitaExplore.setFilters(
                values,
                this.mode
            );

            // Evitar ejecutar búsquedas de Compra
            // cuando estamos explorando otro módulo.

            if (
                YapitaExplore.state.activeMode
                !== this.mode
            ) {

                return;

            }

            YapitaFilters.sync();

            // Emitir el evento global existente.

            YapitaExplore.emit(
                'filtersApply',
                {
                    source: 'business-filter',
                    action: action,
                    metadata: metadata
                },
                this.mode
            );

        }

    };

</script>

<script
    id="yapita-shop-filters-config-js"
    data-module="shop"
    data-component="filters-config"
>

    window.YapitaShopFiltersConfig = {

        module: 'shop',

        selectors: {

            aside: '#yapita-shop-filters-aside',

            trigger: '#yapita-filters-trigger',

            badge: '#yapita-filters-count'

        },

        colors: {

            primary: '#C21867',

            soft: '#FCE0EB',

            border: '#F3A7C9'

        },

        texts: {

            title: @json(__('frontend.yapita.filters.shop.title')),

            description:
            @json(__('frontend.yapita.filters.shop.description')),

            businessTypes: @json(__('maskana-filter-type-label')),

            categories: @json(__('filters.categories.title')),

            subcategories: @json(__('maskana-filter-subcategory-label')),

            emptyCategories: @json(__('frontend.yapita.filters.shop.empty_categories')),

            emptySubcategories: @json(__('frontend.yapita.filters.shop.empty_subcategories')),

            clear: @json(__('maskana-filter-clear')),

            apply: @json(__('maskana-filter-apply')),

            close: @json(__('frontend.yapita.map.search.close'))

        },

        // ==========================================
        // EVENTOS PÚBLICOS
        // ==========================================

        events: {

            ready: 'yapita:shop:filters:ready',

            open: 'yapita:shop:filters:open',

            close: 'yapita:shop:filters:close',

            change: 'yapita:shop:filters:change',

            reset: 'yapita:shop:filters:reset',

            apply: 'yapita:shop:filters:apply'

        },

        // ==========================================
        // ESTADO INICIAL
        // ==========================================

        defaults: {

            businessType: null,

            categoryId: null,

            subcategoryIds: [],

            onlyPromotions: false,

            radiusKm: 6

        },

        // ==========================================
        // TIPOS DE NEGOCIOS
        // ==========================================

        businessTypes: [

            {
                value: 'PRODUCTS',
                title: @json(__('frontend.yapita.filters.types.products')),
                icon: 'bi bi-cart3'
            },

            {
                value: 'SERVICES',
                title: @json(__('frontend.yapita.filters.types.services')),
                icon: 'bi bi-wrench-adjustable'
            },

            {
                value: 'BOTH',
                title: @json(__('frontend.yapita.filters.types.both')),
                icon: 'bi bi-layers'
            }

        ],

        // ==========================================
        // CATEGORÍAS DESDE LARAVEL
        // ==========================================

        categories: $categories,

        // ==========================================
        // FILTROS ADICIONALES
        // ==========================================

        extraFilters: [

            {
                key: 'onlyPromotions',
                type: 'switch',
                enabled: true,
                title: @json(__('maskana-filter-promotions-label')),
                description: @json(__('maskana-filter-promotions-description')),
                icon: 'bi bi-percent'
            },

            {
                key: 'radiusKm',
                type: 'range',
                enabled: true,
                title: @json(__('maskana-filter-radius-label')),
                description:
                @json(__('maskana-filter-radius-description')),
                icon: 'bi bi-geo-alt',
                min: 1,
                max: 20,
                step: 1,
                unit: 'km',
                prefix: @json(__('maskana-filter-distance-prefix')),
                marks: [1, 5, 10, 15, 20],
                showDiameter: true
            }

        ]

    };

</script>

<script
    id="yapita-paginated-discovery-js"
    data-module="home"
    data-component="paginated-discovery"
>
    var YapitaPaginatedDiscovery = {
// ==========================================
// ROUTE TOURISM METADATA
// ==========================================


        create: function (config) {

            return {

                config: config,

                context: null,

                request: null,

                layer: null,

                $root: null,

                $list: null,

                selectedId: null,

                rows: new Map(),

                markers: new Map(),

                cards: new Map(),

                selectors: {

                    aside: '#yapita-explore-aside',

                    body: '#yapita-explore-aside-body',

                    card: '[data-yapita-discovery-id]',

                    retry: '[data-yapita-discovery-retry]'

                },

                state: {

                    current: 0,

                    rowCount: 10,

                    total: 0,

                    nextPage: 1,

                    hasMore: true,

                    loading: false,

                    error: null

                },

                // ==============================
                // INICIALIZACIÓN
                // ==============================

                init: function () {

                    var self = this;

                    var namespace =
                        '.yapitaDiscovery_' + config.mode;

                    $(this.selectors.body)

                        .off(namespace)

                        .on(
                            'scroll' + namespace,

                            function () {

                                self.checkMore();

                            }
                        );

                    $(document)

                        .off(namespace)

                        .on(
                            'click' + namespace,

                            this.selectors.card,

                            function () {

                                var $card = $(this);

                                if (

                                    $card.attr(
                                        'data-yapita-discovery-mode'
                                    ) !== config.mode

                                ) {

                                    return;

                                }

                                self.select(
                                    $card.attr(
                                        'data-yapita-discovery-id'
                                    )
                                );

                            }
                        )

                        .on(
                            'click' + namespace,

                            this.selectors.retry,

                            function () {

                                if (

                                    $(this).attr(
                                        'data-yapita-discovery-mode'
                                    ) !== config.mode

                                ) {

                                    return;

                                }

                                self.state.error = null;

                                self.loadNext();

                            }
                        )

                        .on(
                            'shown.bs.offcanvas' + namespace,

                            this.selectors.aside,

                            function () {

                                self.checkMore();

                            }
                        );

                    return this;

                },

                // ==============================
                // VALIDAR CONTEXTO
                // ==============================

                isCurrent: function () {

                    return Boolean(
                        this.context &&

                        this.context.isCurrent() &&

                        YapitaExplore.state.activeMode
                        === config.mode
                    );

                },

                // ==============================
                // INICIAR NUEVA BÚSQUEDA
                // ==============================

                load: function (context) {

                    // Solo reiniciar al iniciar una búsqueda.
                    // Nunca se ejecuta para paginar.

                    this.clear();

                    this.context = context;

                    this.state.rowCount = Number(
                        context.config.pagination?.rowCount || 10
                    );

                    this.layer = L.layerGroup()

                        .addTo(context.map);

                    return this.loadNext();

                },

                // ==============================
                // CONSTRUIR PARÁMETROS
                // ==============================

                getParams: function () {

                    var context = this.context;

                    var filters = context.filters || {};

                    var params = {

                        current: this.state.nextPage,

                        rowCount: this.state.rowCount,

                        searchPhrase: context.query || '',

                        latitude: context.latitude,

                        longitude: context.longitude,

                        radiusKm: Number(
                            filters.radiusKm ??

                            filters.radius ??

                            YapitaExplore.getRadiusKm(config.mode)
                        )

                    };

                    return $.extend(
                        {},

                        params,

                        config.getFilters
                            ? config.getFilters(filters)
                            : {}
                    );

                },
                createRouteMetadata: function (row) {

                    const tourism = row.tourism_data;

                    const $container = $('<span>', {
                        class: 'yapita-route-card'
                    });

                    // ==========================================
                    // VALIDATE TOURISM DATA
                    // ==========================================

                    if (
                        row.has_tourism_data === false ||
                        !tourism ||
                        typeof tourism !== 'object' ||
                        Array.isArray(tourism)
                    ) {

                        $('<span>', {
                            class: 'yapita-route-card__empty',
                            text: @json(__('frontend.yapita.routes.tourism.empty'))
                        }).appendTo($container);

                        return $container;
                    }

                    // ==========================================
                    // LABELS
                    // ==========================================

                    const labels = {

                        transport_type: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            WALKING: @json(__('frontend.yapita.routes.transport.walking')),
                            VEHICLE: @json(__('frontend.yapita.routes.transport.vehicle')),
                            BICYCLE: @json(__('frontend.yapita.routes.transport.bicycle')),
                            HORSE: @json(__('frontend.yapita.routes.transport.horse')),
                            MOTORCYCLE: @json(__('frontend.yapita.routes.transport.motorcycle')),
                            MIXED: @json(__('frontend.yapita.routes.transport.mixed')),
                            OTHER: @json(__('frontend.yapita.routes.transport.other'))
                        },

                        route_shape: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            LINEAR: @json(__('frontend.yapita.routes.shape.linear')),
                            CIRCULAR: @json(__('frontend.yapita.routes.shape.circular')),
                            OUT_AND_BACK: @json(__('frontend.yapita.routes.shape.out_and_back'))
                        },

                        difficulty: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            EASY: @json(__('frontend.yapita.routes.difficulty.easy')),
                            MODERATE: @json(__('frontend.yapita.routes.difficulty.moderate')),
                            HARD: @json(__('frontend.yapita.routes.difficulty.hard')),
                            EXPERT: @json(__('frontend.yapita.routes.difficulty.expert'))
                        },

                        physical_demand: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            LOW: @json(__('frontend.yapita.routes.demand.low')),
                            MODERATE: @json(__('frontend.yapita.routes.demand.moderate')),
                            HIGH: @json(__('frontend.yapita.routes.demand.high')),
                            VERY_HIGH: @json(__('frontend.yapita.routes.demand.very_high'))
                        },

                        guide_requirement: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            NOT_REQUIRED: @json(__('frontend.yapita.routes.guide.not_required')),
                            OPTIONAL: @json(__('frontend.yapita.routes.guide.optional')),
                            RECOMMENDED: @json(__('frontend.yapita.routes.guide.recommended')),
                            REQUIRED: @json(__('frontend.yapita.routes.guide.required'))
                        },

                        access_status: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            OPEN: @json(__('frontend.yapita.routes.access.open')),
                            RESTRICTED: @json(__('frontend.yapita.routes.access.restricted')),
                            CLOSED: @json(__('frontend.yapita.routes.access.closed'))
                        },

                        reservation_required: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            YES: @json(__('frontend.yapita.routes.reservation.yes')),
                            NO: @json(__('frontend.yapita.routes.reservation.no'))
                        },

                        review_status: {
                            UNKNOWN: @json(__('frontend.yapita.common.unknown')),
                            PENDING: @json(__('frontend.yapita.routes.review.pending')),
                            REVIEWED: @json(__('frontend.yapita.routes.review.reviewed')),
                            REJECTED: @json(__('frontend.yapita.routes.review.rejected'))
                        }
                    };

                    // ==========================================
                    // HELPERS
                    // ==========================================

                    const normalize = function (value) {

                        return String(value ?? 'UNKNOWN')
                            .trim()
                            .toUpperCase();
                    };

                    const getLabel = function (field) {

                        const value = normalize(tourism[field]);

                        return labels[field]?.[value]
                            ?? @json(__('frontend.yapita.common.unknown'));
                    };

                    const formatNumber = function (value, unit) {

                        if (
                            value === null ||
                            value === undefined ||
                            value === '' ||
                            !Number.isFinite(Number(value))
                        ) {
                            return '—';
                        }

                        return new Intl.NumberFormat(YapitaExploreI18n.locale, {
                            maximumFractionDigits: 2
                        }).format(Number(value)) + ' ' + unit;

                    };

                    // ==========================================
                    // TECHNICAL STATISTICS
                    // ==========================================

                    const statistics = [

                        {
                            icon: 'bi-signpost-split',
                            label: @json(__('filters.distance.title')),
                            value: formatNumber(
                                tourism.distance_km,
                                'km'
                            )
                        },

                        {
                            icon: 'bi-triangle',
                            label: @json(__('frontend.yapita.routes.tourism.max_elevation')),
                            value: formatNumber(
                                tourism.max_elevation_m,
                                'm'
                            )
                        },

                        {
                            icon: 'bi-graph-up-arrow',
                            label: @json(__('frontend.yapita.routes.tourism.ascent')),
                            value: formatNumber(
                                tourism.elevation_gain_m,
                                'm'
                            )
                        }

                    ];

                    const $statistics = $('<span>', {
                        class: 'yapita-route-card__statistics'
                    }).appendTo($container);

                    statistics.forEach(function (item) {

                        const $stat = $('<span>', {
                            class: 'yapita-route-card__statistic'
                        }).appendTo($statistics);

                        $('<i>', {
                            class: 'bi ' + item.icon,
                            'aria-hidden': 'true'
                        }).appendTo($stat);

                        $('<strong>', {
                            class: 'yapita-route-card__statistic-value',
                            text: item.value
                        }).appendTo($stat);

                        $('<span>', {
                            class: 'yapita-route-card__statistic-label',
                            text: item.label
                        }).appendTo($stat);

                    });

                    // ==========================================
                    // TOURISM INFORMATION
                    // ==========================================

                    $('<span>', {
                        class: 'yapita-route-card__heading',
                        text: @json(__('frontend.yapita.routes.tourism.before_adventure'))
                    }).appendTo($container);

                    const information = [

                        {
                            icon: 'bi-compass',
                            label: @json(__('frontend.yapita.routes.tourism.activity')),
                            value: getLabel('transport_type')
                        },

                        {
                            icon: 'bi-signpost-split',
                            label: @json(__('frontend.yapita.routes.tourism.route_shape')),
                            value: getLabel('route_shape')
                        },

                        {
                            icon: 'bi-speedometer2',
                            label: @json(__('frontend.yapita.routes.tourism.difficulty')),
                            value: getLabel('difficulty')
                        },

                        {
                            icon: 'bi-people',
                            label: @json(__('frontend.yapita.routes.tourism.guide_requirement')),
                            value: getLabel('guide_requirement'),
                            status: normalize(tourism.guide_requirement)
                        },

                        {
                            icon: 'bi-shield-check',
                            label: @json(__('state')),
                            value: getLabel('review_status')
                        }

                    ];

                    // Mostrar restricciones de acceso cuando existan.

                    if (
                        ['RESTRICTED', 'CLOSED'].includes(
                            normalize(tourism.access_status)
                        )
                    ) {

                        information.push({
                            icon: 'bi-exclamation-triangle',
                            label: @json(__('frontend.yapita.routes.tourism.access')),
                            value: getLabel('access_status'),
                            status: normalize(tourism.access_status)
                        });

                    }

                    if (
                        normalize(tourism.reservation_required) === 'YES'
                    ) {

                        information.push({
                            icon: 'bi-calendar-check',
                            label: @json(__('frontend.yapita.routes.tourism.reservation')),
                            value: @json(__('frontend.yapita.routes.reservation.yes')),
                            status: 'REQUIRED'
                        });

                    }

                    const $information = $('<span>', {
                        class: 'yapita-route-card__information'
                    }).appendTo($container);

                    information.forEach(function (item) {

                        const $item = $('<span>', {
                            class: 'yapita-route-card__information-item'
                        }).appendTo($information);

                        $('<i>', {
                            class: 'bi ' + item.icon,
                            'aria-hidden': 'true'
                        }).appendTo($item);

                        $('<span>', {
                            class: 'yapita-route-card__label',
                            text: item.label
                        }).appendTo($item);

                        const $value = $('<span>', {
                            class: 'yapita-route-card__value',
                            text: item.value
                        }).appendTo($item);

                        if (item.status) {

                            $value.addClass(
                                'yapita-route-card__badge ' +
                                'yapita-route-card__badge--' +
                                item.status.toLowerCase()
                            );

                        }

                    });

                    return $container;

                },
                // ==============================
                // CARGAR SIGUIENTE PÁGINA
                // ==============================

                loadNext: function () {

                    if (

                        !this.isCurrent() ||

                        this.state.loading ||

                        !this.state.hasMore ||

                        this.state.error

                    ) {

                        return false;

                    }

                    var self = this;

                    var context = this.context;

                    var url = $(
                        context.config.endpointSelector
                    ).val();

                    if (!url) {

                        this.state.error =
                        @json(__('frontend.yapita.results.endpoint_missing'));

                        this.render();

                        return false;

                    }

                    var params = this.getParams();

                    var formData = new FormData();

                    $.each(params, function (key, value) {

                        if (Array.isArray(value)) {

                            value = value.join(',');

                        }

                        formData.set(key, value ?? '');

                    });

                    this.state.loading = true;

                    this.state.error = null;

                    this.render();

                    // ==========================
                    // AJAX
                    // ==========================

                    var request = $.ajax({

                        url: url,

                        type: 'POST',

                        dataType: 'json',

                        data: formData,

                        processData: false,

                        contentType: false,

                        timeout: 30000,

                        headers: {

                            Accept: 'application/json',

                            'X-CSRF-TOKEN':

                                $('meta[name="csrf-token"]')
                                    .attr('content') || ''

                        }

                    });

                    this.request = request;

                    // ==========================
                    // SUCCESS
                    // ==========================

                    request.done(function (response) {

                        if (

                            self.context !== context ||

                            !self.isCurrent()

                        ) {

                            return;

                        }

                        var result = response?.data ?? response;

                        if (

                            !result ||

                            !Array.isArray(result.rows)

                        ) {

                            self.state.error =
                            @json(__('frontend.yapita.results.invalid_response'));

                            return;

                        }

                        self.processResponse(result);

                    });

                    // ==========================
                    // ERROR
                    // ==========================

                    request.fail(function (xhr, status) {

                        if (

                            status === 'abort' ||

                            self.context !== context ||

                            !self.isCurrent()

                        ) {

                            return;

                        }

                        self.state.error =
                        @json(__('frontend.yapita.results.load_failed'));

                    });

                    // ==========================
                    // COMPLETE
                    // ==========================

                    // ==========================================
// REQUEST COMPLETE
// ==========================================

                    request.always(function () {

                        if (

                            self.context !== context ||

                            !self.isCurrent()

                        ) {

                            return;

                        }

                        self.request = null;

                        self.state.loading = false;

                        self.render();

                        // ==========================================
                        // ERROR EVENT
                        // ==========================================

                        if (self.state.error) {

                            $(document).trigger(
                                'yapita:' + config.mode + ':error',

                                [{

                                    mode: config.mode,

                                    current: params.current,

                                    message: self.state.error

                                }]
                            );

                        }

                    });

                    return request;

                },

                // ==============================
                // PROCESAR PAGINACIÓN
                // ==============================

                processResponse: function (response) {

                    var self = this;

                    var requestedPage =
                        this.state.nextPage;

                    var current = Number(
                        response.current ?? requestedPage
                    );

                    var nextPage = Number(
                        response.nextPage
                    );

                    // Validar avance de la paginación.

                    if (current !== requestedPage) {

                        this.state.error =
                        @json(__('frontend.yapita.results.page_mismatch'));

                        return;

                    }

                    this.state.current = current;

                    // TOTAL REAL DEL BACKEND

                    this.state.total = Number(
                        response.total || 0
                    );

                    this.state.rowCount = Number(
                        response.rowCount ||
                        this.state.rowCount
                    );

                    this.state.hasMore =

                        response.hasMore === true &&

                        response.rows.length > 0 &&

                        Number.isInteger(nextPage) &&

                        nextPage > current;

                    this.state.nextPage =

                        this.state.hasMore

                            ? nextPage

                            : null;

                    // ==========================
                    // ACUMULAR NUEVOS REGISTROS
                    // ==========================

                    $.each(response.rows, function (_, row) {

                        var rawId = config.getId(row);

                        if (rawId === null ||
                            rawId === undefined) {

                            return;

                        }

                        var id = String(rawId);

                        if (!id) {

                            return;

                        }

                        // EVITAR DUPLICADOS

                        self.rows.set(id, row);

                        // AGREGAR MARKER A LA CAPA EXISTENTE

                        self.addMarker(id, row);

                    });

                    // ==========================
                    // EVENTO PÚBLICO
                    // ==========================

                    $(document).trigger(
                        'yapita:' + config.mode + ':loaded',

                        [{

                            mode: config.mode,

                            current: this.state.current,

                            total: this.state.total,

                            returned: response.returned,

                            loaded: this.rows.size,

                            markers: this.markers.size,

                            hasMore: this.state.hasMore,

                            nextPage: this.state.nextPage,

                            rows: response.rows

                        }]
                    );

                },

                // ==============================
                // VALIDAR COORDENADAS
                // ==============================

                getPosition: function (row) {

                    if (

                        row.latitude == null ||

                        row.longitude == null ||

                        String(row.latitude).trim() === '' ||

                        String(row.longitude).trim() === ''

                    ) {

                        return null;

                    }

                    var lat = Number(row.latitude);

                    var lng = Number(row.longitude);

                    if (

                        !Number.isFinite(lat) ||

                        !Number.isFinite(lng) ||

                        Math.abs(lat) > 90 ||

                        Math.abs(lng) > 180

                    ) {

                        return null;

                    }

                    return [lat, lng];

                },

                // ==============================
                // GENERAR ICONO
                // ==============================

                getIcon: function (selected = false) {

                    return L.divIcon({

                        className:
                            'yapita-discovery-marker-wrapper',

                        iconSize: [40, 46],

                        iconAnchor: [20, 43],

                        html: `
                            <div class="
                                yapita-discovery-marker
                                yapita-discovery-marker--${config.mode}
                                ${selected
                            ? 'yapita-discovery-marker--selected'
                            : ''}
                            ">
                                <i class="bi ${config.icon}"></i>
                            </div>
                        `

                    });

                },

                // ==============================
                // AGREGAR MARKER
                // ==============================

                addMarker: function (id, row) {

                    // NO VOLVER A CREAR MARKER EXISTENTE

                    if (this.markers.has(id)) {

                        return;

                    }

                    var position = this.getPosition(row);

                    if (!position || !this.layer) {

                        return;

                    }

                    var self = this;

                    var marker = L.marker(position, {

                        icon: this.getIcon(),

                        title: row.name || ''

                    });

                    // ======================================
// EVENTO CLICK DEL MARKER
// ======================================

                    marker.on('click', function () {

                        if (!self.isCurrent()) {

                            return;

                        }

                        // ==================================
                        // RUTA YA SELECCIONADA
                        // ==================================

                        if (

                            config.mode === 'routes' &&

                            self.selectedId === id

                        ) {

                            YapitaRouteDetailManager.open({

                                id: id,

                                row: self.rows.get(id),

                                context: self.context

                            });

                            return;

                        }

                        // ==================================
                        // PRIMER CLICK: CENTRAR MAPA
                        // ==================================

                        self.select(id);

                    });
                    // ==========================
                    // AGREGAR SIN BORRAR LOS ANTERIORES
                    // ==========================

                    marker.addTo(this.layer);

                    this.markers.set(id, marker);

                },
                getEventPrice: function (row) {

                    const priceType = String(
                        row.price_type || ''
                    ).toUpperCase();

                    const isFree =
                        priceType === 'FREE' ||
                        (
                            priceType !== 'PAID' &&
                            (
                                row.is_free === true ||
                                row.is_free === 1 ||
                                row.is_free === '1'
                            )
                        );

                    if (isFree) {

                        return {
                            label: @json(__('frontend.yapita.common.free')),
                            type: 'free',
                            icon: 'bi-ticket-perforated'
                        };

                    }

                    if (priceType === 'PAID') {

                        const min = Number(row.price_min);
                        const max = Number(row.price_max);

                        const currency = row.currency || 'USD';

                        const format = function (value) {

                            try {

                                return new Intl.NumberFormat(
                                    YapitaExploreI18n.locale,
                                    {
                                        style: 'currency',
                                        currency: currency,
                                        maximumFractionDigits: 2
                                    }
                                ).format(value);

                            } catch (error) {

                                return value.toFixed(2) + ' ' + currency;

                            }

                        };

                        let label = @json(__('frontend.yapita.common.paid'));

                        if (Number.isFinite(min) && min > 0) {

                            label = format(min);

                            if (Number.isFinite(max) && max > min) {

                                label += ' - ' + format(max);

                            }

                        }

                        return {
                            label: label,
                            type: 'paid',
                            icon: 'bi-ticket-perforated'
                        };

                    }

                    return {
                        label: @json(__('frontend.yapita.events.price.unknown')),
                        type: 'unknown',
                        icon: 'bi-info-circle'
                    };

                },
                createEventMetadata: function (row) {

                    const price = this.getEventPrice(row);

                    const start = this.formatEventDate(row.start_at);
                    const end = this.formatEventDate(row.end_at);

                    const $metadata = $('<div>', {
                        class: 'yapita-discovery-card__metadata'
                    });

                    // ==========================================
                    // FECHA Y HORA
                    // ==========================================

                    const $schedule = $('<div>', {
                        class: 'yapita-discovery-card__schedule'
                    }).appendTo($metadata);

                    const addInfo = function (icon, label) {

                        const $item = $('<div>', {
                            class: 'yapita-discovery-card__meta-item'
                        }).appendTo($schedule);

                        $('<i>', {
                            class: 'bi ' + icon,
                            'aria-hidden': 'true'
                        }).appendTo($item);

                        $('<span>', {
                            text: label
                        }).appendTo($item);

                    };

                    if (start && end) {

                        if (start.date === end.date) {

                            // Evento de un solo día.

                            addInfo(
                                'bi-calendar-event',
                                start.date
                            );

                            addInfo(
                                'bi-clock',
                                start.time + ' - ' + end.time
                            );

                        } else {

                            // Evento que abarca varios días.

                            addInfo(
                                'bi-calendar-event',
                                YapitaExploreI18n.format(@json(__('frontend.yapita.events.date.start')), {date: start.date, time: start.time})
                            );

                            addInfo(
                                'bi-calendar-check',
                                YapitaExploreI18n.format(@json(__('frontend.yapita.events.date.end')), {date: end.date, time: end.time})
                            );

                        }

                    } else if (start) {

                        addInfo(
                            'bi-calendar-event',
                            start.date
                        );

                        addInfo(
                            'bi-clock',
                            YapitaExploreI18n.format(@json(__('frontend.yapita.events.date.start_time')), {time: start.time})
                        );

                    } else {

                        addInfo(
                            'bi-calendar-event',
                            @json(__('frontend.yapita.events.date.unknown'))
                        );

                    }

                    return {
                        metadata: $metadata,
                        price: price
                    };

                },
                formatEventDate: function (value) {

                    if (!value) {
                        return null;
                    }

                    const raw = String(value).trim();

                    // DATETIME local de Ecuador, recibido desde MySQL.
                    const localDateTime = /^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}(:\d{2}(\.\d+)?)?$/;

                    const isLocal = localDateTime.test(raw);

                    const date = new Date(
                        isLocal
                            ? raw.replace(' ', 'T') + 'Z'
                            : raw
                    );

                    if (!Number.isFinite(date.getTime())) {
                        return null;
                    }

                    // Para DATETIME sin zona horaria conservamos
                    // exactamente la hora local enviada por Laravel.

                    const timeZone = isLocal
                        ? 'UTC'
                        : 'America/Guayaquil';

                    const dateLabel = new Intl.DateTimeFormat(
                        YapitaExploreI18n.locale,
                        {
                            day: 'numeric',
                            month: 'short',
                            year: 'numeric',
                            timeZone: timeZone
                        }
                    ).format(date);

                    const timeLabel = new Intl.DateTimeFormat(
                        YapitaExploreI18n.locale,
                        {
                            hour: '2-digit',
                            minute: '2-digit',
                            hourCycle: 'h23',
                            timeZone: timeZone
                        }
                    ).format(date);

                    return {
                        date: dateLabel,
                        time: timeLabel
                    };

                },
                // ==============================
                // CREAR TARJETA
                // ==============================
                createCard: function (id, row) {

                    const isEvent = config.mode === 'events';

                    const $card = $('<button>', {

                        type: 'button',

                        class: 'yapita-discovery-card',

                        'data-yapita-discovery-id': id,

                        'data-yapita-discovery-mode': config.mode

                    });

                    $card.toggleClass(
                        'yapita-discovery-card--event',
                        isEvent
                    );

                    // ==========================================
                    // INFORMACIÓN PARTICULAR DEL EVENTO
                    // ==========================================

                    const eventData = isEvent
                        ? this.createEventMetadata(row)
                        : null;

                    // ==========================================
                    // IMAGEN
                    // ==========================================

                    if (row.src || isEvent) {

                        const $media = $('<div>', {

                            class: 'yapita-discovery-card__media'

                        }).appendTo($card);

                        const $placeholder = $('<div>', {

                            class: 'yapita-discovery-card__placeholder'

                        }).appendTo($media);

                        $('<i>', {

                            class: isEvent
                                ? 'bi bi-calendar-event'
                                : 'bi bi-image',

                            'aria-hidden': 'true'

                        }).appendTo($placeholder);

                        if (row.src) {

                            $('<img>', {

                                class: 'yapita-discovery-card__image',

                                src: row.src,

                                alt: row.name || '',

                                loading: 'lazy'

                            })

                                .on('error', function () {

                                    $(this).remove();

                                })

                                .appendTo($media);

                        }

                        // ======================================
                        // PRECIO SOBRE LA IMAGEN
                        // ======================================

                        if (eventData) {

                            const price = eventData.price;

                            const $badge = $('<span>', {

                                class: 'yapita-discovery-card__price'
                                    + ' yapita-discovery-card__price--'
                                    + price.type

                            }).appendTo($media);

                            $('<i>', {

                                class: 'bi ' + price.icon,

                                'aria-hidden': 'true'

                            }).appendTo($badge);

                            $('<span>', {

                                text: price.label

                            }).appendTo($badge);

                        }

                    }

                    // ==========================================
                    // CONTENIDO PRINCIPAL
                    // ==========================================

                    const $content = $('<div>', {

                        class: 'yapita-discovery-card__content'

                    }).appendTo($card);

                    // TÍTULO

                    $('<h3>', {

                        class: 'yapita-discovery-card__title',

                        text: row.name || @json(__('shop-business-catalog-no-name'))

                    }).appendTo($content);

                    // ==========================================
                    // FECHA Y HORA DEL EVENTO
                    // ==========================================

                    if (eventData) {

                        $content.append(
                            eventData.metadata
                        );

                    }

                    // DESCRIPCIÓN

                    if (row.description) {
                        if (config.mode === 'routes') {

                            $content.append(
                                this.createRouteMetadata(row)
                            );

                        }
                        $('<p>', {

                            class: 'yapita-discovery-card__description',

                            text: row.description

                        }).appendTo($content);
// ==========================================
// ROUTE TOURISM INFORMATION
// ==========================================


                    }

                    // ==========================================
                    // FOOTER
                    // ==========================================

                    const $footer = $('<div>', {

                        class: 'yapita-discovery-card__footer'

                    }).appendTo($content);

                    $('<i>', {

                        class: 'bi bi-geo-alt',

                        'aria-hidden': 'true'

                    }).appendTo($footer);

                    $('<span>', {

                        text: this.markers.has(id)
                            ? @json(__('maskana-business-address-map'))
                            : @json(__('shop-business-aside-no-location'))

                    }).appendTo($footer);

                    return $card;

                },


                // ==============================
                // VALIDAR VISTA DEL ASIDE
                // ==============================

                isAsideActive: function () {

                    return (

                        YapitaExplore.state.activeMode
                        === config.mode &&

                        YapitaAside.openedMode
                        === config.mode &&

                        YapitaAside.view === 'mode'

                    );

                },

                // ==============================
                // CREAR ESTRUCTURA DEL LISTADO
                // ==============================

                ensureResults: function () {

                    var $body = $(this.selectors.body);

                    if (

                        this.$root &&

                        this.$root.parent()[0] === $body[0]

                    ) {

                        return;

                    }

                    $body.empty();

                    this.cards.clear();

                    this.$root = $('<section>', {

                        class: 'yapita-discovery-results'

                    }).appendTo($body);

                    $('<div>', {

                        class:
                            'yapita-discovery-results__count',

                        'data-role': 'total',

                        'aria-live': 'polite'

                    }).appendTo(this.$root);

                    this.$list = $('<div>', {

                        class:
                            'yapita-discovery-results__list'

                    }).appendTo(this.$root);

                    $('<div>', {

                        class:
                            'yapita-discovery-results__status',

                        'data-role': 'status',

                        'aria-live': 'polite'

                    }).appendTo(this.$root);

                },

                // ==============================
                // RENDERIZAR RESULTADOS
                // ==============================

                // ==========================================
// RENDERIZAR RESULTADOS
// ==========================================

                render: function () {

                    if (!this.isAsideActive()) {

                        return;

                    }

                    const self = this;

                    this.ensureResults();

                    // ======================================
                    // ACTUALIZAR RESUMEN DE RESULTADOS
                    // ======================================

                    YapitaResultsSummary.render(

                        this.$root.find('[data-role="total"]'),

                        {

                            mode: config.mode,

                            total: this.state.current > 0

                                ? this.state.total

                                : null,

                            loaded: this.rows.size,

                            loading: this.state.loading,

                            hasMore: this.state.hasMore,

                            error: this.state.error,

                            ready: Boolean(this.context)

                        }

                    );

                    // ======================================
                    // AGREGAR NUEVAS CARDS
                    // ======================================

                    this.rows.forEach(function (row, id) {

                        let $card = self.cards.get(id);

                        // ==================================
                        // CREAR ÚNICAMENTE NUEVAS TARJETAS
                        // ==================================

                        if (!$card) {

                            $card = self.createCard(id, row);

                            self.$list.append($card);

                            self.cards.set(id, $card);

                        }

                        // ==================================
                        // SINCRONIZAR ESTADO DE TARJETA
                        // ==================================

                        $card

                            .prop(

                                'disabled',

                                !self.markers.has(id)

                            )

                            .attr(

                                'aria-pressed',

                                self.selectedId === id

                            )

                            .toggleClass(

                                'yapita-discovery-card--selected',

                                self.selectedId === id

                            );

                    });

                    // ======================================
                    // ESTADO DEL LISTADO
                    // ======================================

                    // El contador superior administra:
                    //
                    // - Preparando resultados.
                    // - Buscando resultados.
                    // - Cargando siguiente página.
                    // - Cantidad acumulada.
                    // - Barra de progreso.
                    // - Resultados vacíos.
                    // - Finalización del listado.
                    //
                    // El footer únicamente administra errores
                    // y permite reintentar una solicitud.

                    const $status = this.$root

                        .find('[data-role="status"]')

                        .empty()

                        .prop(

                            'hidden',

                            !this.state.error

                        );

                    // ======================================
                    // ERROR DE CARGA
                    // ======================================

                    if (this.state.error) {

                        // ==================================
                        // ERROR MESSAGE
                        // ==================================

                        $('<span>', {

                            text: this.state.error

                        }).appendTo($status);

                        // ==================================
                        // RETRY BUTTON
                        // ==================================

                        $('<button>', {

                            type: 'button',

                            class: 'btn btn-outline-primary btn-sm',

                            'data-yapita-discovery-retry': '',

                            'data-yapita-discovery-mode': config.mode,

                            text: @json(__('frontend.yapita.results.retry'))

                        }).appendTo($status);

                    }

                    // ======================================
                    // VERIFICAR SIGUIENTE PÁGINA
                    // ======================================

                    // Si todavía existe espacio disponible
                    // en el aside, comprobar si es necesario
                    // cargar automáticamente otra página.

                    requestAnimationFrame(function () {

                        self.checkMore();

                    });

                },

                // ==============================
                // SCROLL INFINITO
                // ==============================

                checkMore: function () {

                    if (

                        !this.isCurrent() ||

                        !this.isAsideActive() ||

                        this.state.loading ||

                        !this.state.hasMore ||

                        this.state.error ||

                        !$(this.selectors.aside).hasClass('show')

                    ) {

                        return;

                    }

                    var element = $(this.selectors.body)[0];

                    if (!element ||
                        element.clientHeight === 0) {

                        return;

                    }

                    var remaining =

                        element.scrollHeight -

                        element.scrollTop -

                        element.clientHeight;

                    if (remaining <= 160) {

                        // NO INVOCAR load().
                        // NO EJECUTAR clear().

                        YapitaExploreIntegration.loadNext(
                            config.mode
                        );

                    }

                },

                // ==============================
                // SELECCIONAR REGISTRO
                // ==============================

                select: function (id) {

                    if (!this.isCurrent()) {

                        return;

                    }

                    id = String(id);

                    var row = this.rows.get(id);

                    var marker = this.markers.get(id);

                    if (!row || !marker) {

                        return;

                    }
                    if (config.mode === 'routes') {

                        YapitaRouteDetailManager.close();

                    }
                    // RETIRAR SELECCIÓN ANTERIOR

                    var previous = this.markers.get(
                        this.selectedId
                    );

                    if (previous) {

                        previous.setIcon(
                            this.getIcon(false)
                        );

                        previous.setZIndexOffset(0);

                    }

                    // SELECCIONAR NUEVO MARKER

                    this.selectedId = id;

                    marker.setIcon(
                        this.getIcon(true)
                    );

                    marker.setZIndexOffset(1000);

                    if (this.isAsideActive()) {

                        YapitaAside.close();

                    }

                    // CENTRAR MAPA

                    var map = this.context.map;

                    map.stop();

                    map.flyTo(
                        marker.getLatLng(),

                        Math.max(map.getZoom(), 15),

                        {
                            duration: 0.6
                        }
                    );

                    // EVENTO PARA CONSULTAR DETALLE

                    $(document).trigger(
                        'yapita:' + config.mode + ':select',

                        [{

                            mode: config.mode,

                            id: id,

                            row: row,

                            marker: marker,

                            map: map,

                            position: marker.getLatLng()

                        }]
                    );

                },

                // ==============================
                // LIMPIAR PROCESO COMPLETO
                // ==============================
                // SOLO PARA NUEVA BÚSQUEDA
                // O CAMBIO DE MODALIDAD.
                // ==============================

                clear: function () {
                    // ======================================
                    // CERRAR DETALLE DE RUTA
                    // ======================================

                    if (config.mode === 'routes') {

                        YapitaRouteDetailManager.close();

                    }
                    this.context = null;

                    if (this.request) {

                        this.request.abort();

                    }

                    this.request = null;

                    if (this.layer) {

                        this.layer.clearLayers();

                        this.layer.remove();

                    }

                    this.layer = null;

                    this.rows.clear();

                    this.markers.clear();

                    this.cards.clear();

                    this.selectedId = null;

                    if (this.$root) {

                        this.$root.remove();

                    }

                    this.$root = null;

                    this.$list = null;

                    this.state = {

                        current: 0,

                        rowCount: 10,

                        total: 0,

                        nextPage: 1,

                        hasMore: true,

                        loading: false,

                        error: null

                    };

                }

            };

        }

    };

</script>

<script
    id="yapita-routes-discovery-js"
    data-module="home"
    data-component="routes-discovery"
>

    var YapitaRoutesDiscovery =

        YapitaPaginatedDiscovery.create({

            mode: 'routes',

            icon: 'bi-signpost-split',

            singular: @json(__('frontend.yapita.routes.results.one')),

            plural: @json(__('frontend.yapita.routes.results.many')),

            // ==================================
            // IDENTIFICADOR DEL REGISTRO
            // ==================================

            getId: function (row) {

                return row.routes_map_id ?? row.id;

            },

            // ==================================
            // FILTROS ESPECÍFICOS DE RUTAS
            // ==================================

            getFilters: function (filters) {

                return {

                    type_shortcut:

                        filters.type_shortcut ?? '',

                    adventure_type:

                        filters.adventure_type ?? ''

                };

            }

        });
</script>

<script id="yapita-events-discovery-js" data-module="home" data-component="events-discovery">
    var YapitaEventsDiscovery =
        YapitaPaginatedDiscovery.create({

            mode: 'events',

            icon: 'bi-calendar-event-fill',

            singular: @json(__('frontend.yapita.events.results.one')),

            plural: @json(__('frontend.yapita.events.results.many')),

            getId: function (row) {

                return row.event_id ?? row.id;

            },

            getFilters: function (filters) {

                return {

                    date: filters.date || 'today',

                    dateFrom: filters.date === 'range' ? (filters.dateFrom || '') : '',

                    dateTo: filters.date === 'range' ? (filters.dateTo || '') : '',

                    onlyFree: false,

                    eventType: filters.eventType ?? '',

                    priceType: ['FREE', 'PAID'].includes(filters.priceType)
                        ? filters.priceType
                        : '',

                    categoryIds: Array.isArray(filters.categoryIds)
                        ? filters.categoryIds
                        : []

                };

            }

        });
</script>

<script>
    $(function () {

        YapitaExploreIntegration.init();
        YapitaExplore.init(
            window.YapitaExploreConfig
        );
    });
</script>
@php

    // ==========================================
    // YAPITA RESULTS SUMMARY - TRANSLATIONS
    // ==========================================

    $resultsSummaryPrefix = 'frontend.yapita.results_summary';

    $yapitaResultsSummaryTexts = [

        // ======================================
        // GENERAL STATUS
        // ======================================

        'preparing' => __(
            $resultsSummaryPrefix . '.preparing'
        ),

        'searching' => __(
            $resultsSummaryPrefix . '.searching'
        ),

        'loading_more' => __(
            $resultsSummaryPrefix . '.loading_more'
        ),

        'loaded' => __(
            $resultsSummaryPrefix . '.loaded'
        ),

        'progress' => __(
            $resultsSummaryPrefix . '.progress'
        ),

        'completed' => __(
            $resultsSummaryPrefix . '.completed'
        ),

        'empty' => __(
            $resultsSummaryPrefix . '.empty'
        ),

        'error' => __(
            $resultsSummaryPrefix . '.error'
        ),

        'error_more' => __(
            $resultsSummaryPrefix . '.error_more'
        ),

        'end' => __(
            $resultsSummaryPrefix . '.end'
        ),

        // ======================================
        // DISCOVERY MODES
        // ======================================

        'modes' => [

            // ==================================
            // SHOPPING
            // ==================================

            'shopping' => [

                'title_one' => __(
                    $resultsSummaryPrefix . '.shopping.title_one'
                ),

                'title_many' => __(
                    $resultsSummaryPrefix . '.shopping.title_many'
                ),

                'one' => __(
                    $resultsSummaryPrefix . '.shopping.one'
                ),

                'many' => __(
                    $resultsSummaryPrefix . '.shopping.many'
                ),

            ],

            // ==================================
            // EVENTS
            // ==================================

            'events' => [

                'title_one' => __(
                    $resultsSummaryPrefix . '.events.title_one'
                ),

                'title_many' => __(
                    $resultsSummaryPrefix . '.events.title_many'
                ),

                'one' => __(
                    $resultsSummaryPrefix . '.events.one'
                ),

                'many' => __(
                    $resultsSummaryPrefix . '.events.many'
                ),

            ],

            // ==================================
            // ROUTES
            // ==================================

            'routes' => [

                'title_one' => __(
                    $resultsSummaryPrefix . '.routes.title_one'
                ),

                'title_many' => __(
                    $resultsSummaryPrefix . '.routes.title_many'
                ),

                'one' => __(
                    $resultsSummaryPrefix . '.routes.one'
                ),

                'many' => __(
                    $resultsSummaryPrefix . '.routes.many'
                ),

            ],

            // ==================================
            // EARN
            // ==================================

            'earn' => [

                'title_one' => __(
                    $resultsSummaryPrefix . '.earn.title_one'
                ),

                'title_many' => __(
                    $resultsSummaryPrefix . '.earn.title_many'
                ),

                'one' => __(
                    $resultsSummaryPrefix . '.earn.one'
                ),

                'many' => __(
                    $resultsSummaryPrefix . '.earn.many'
                ),

            ],

        ],

    ];

@endphp

<script
    id="yapita-results-summary-js"
    data-module="home"
    data-component="results-summary"
>

    var YapitaResultsSummary = {

        // ==========================================
        // LOCALIZATION
        // ==========================================

        texts: @json($yapitaResultsSummaryTexts),

        // ==========================================
        // FORMAT NUMBER
        // ==========================================

        formatNumber: function (value) {

            return new Intl.NumberFormat(

                YapitaExploreI18n.locale

            ).format(value);

        },

        // ==========================================
        // GET MODE CONFIGURATION
        // ==========================================

        getMode: function (mode) {

            return window.YapitaExploreConfig.modes[mode];

        },

        // ==========================================
        // CREATE SUMMARY STRUCTURE
        // ==========================================

        ensure: function ($container) {

            if ($container.hasClass('yapita-results-summary')) {

                return;

            }

            $container

                .empty()

                .addClass('yapita-results-summary');

            // ======================================
            // HEADER
            // ======================================

            const $header = $('<div>', {

                class: 'yapita-results-summary__header'

            }).appendTo($container);

            $('<strong>', {

                class: 'yapita-results-summary__total',

                'data-role': 'summary-total'

            }).appendTo($header);

            $('<span>', {

                class: 'yapita-results-summary__title',

                'data-role': 'summary-title'

            }).appendTo($header);

            $('<i>', {

                class: 'yapita-results-summary__icon',

                'data-role': 'summary-icon',

                'aria-hidden': 'true'

            }).appendTo($header);

            // ======================================
            // PROGRESS
            // ======================================

            const $progress = $('<div>', {

                class: 'yapita-results-summary__progress',

                'data-role': 'summary-progress',

                role: 'progressbar',

                'aria-valuemin': 0,

                'aria-valuemax': 100

            }).appendTo($container);

            $('<div>', {

                class: 'yapita-results-summary__progress-bar',

                'data-role': 'summary-progress-bar'

            }).appendTo($progress);

            // ======================================
            // INFORMATION
            // ======================================

            $('<div>', {

                class: 'yapita-results-summary__information',

                'data-role': 'summary-information'

            }).appendTo($container);

        },

        // ==========================================
        // GET SUMMARY MESSAGE
        // ==========================================

        getMessage: function (params) {

            const texts = this.texts;

            const modeTexts = texts.modes[params.mode];

            const count = params.total ?? params.loaded;

            const items = count === 1

                ? modeTexts.one

                : modeTexts.many;

            const values = {

                loaded: this.formatNumber(params.loaded),

                total: params.total === null
                    ? '—'
                    : this.formatNumber(params.total),

                items: items

            };

            const format = function (template) {

                return YapitaExploreI18n.format(
                    template,
                    values
                );

            };

            // ======================================
            // ERROR
            // ======================================

            if (params.error) {

                return params.loaded > 0

                    ? format(texts.progress)
                    + ' · '
                    + format(texts.error_more)

                    : format(texts.error);

            }

            // ======================================
            // INITIAL LOADING
            // ======================================

            if (params.loading && params.loaded === 0) {

                return format(texts.searching);

            }

            // ======================================
            // LOADING NEXT PAGE
            // ======================================

            if (params.loading) {

                return (

                    params.total !== null

                        ? format(texts.progress)

                        : format(texts.loaded)

                ) + ' · ' + format(texts.loading_more);

            }

            // ======================================
            // PREPARING
            // ======================================

            if (!params.ready || params.total === null) {

                return params.loaded > 0

                    ? format(texts.loaded)

                    : format(texts.preparing);

            }

            // ======================================
            // EMPTY
            // ======================================

            if (

                params.loaded === 0 &&

                !params.hasMore

            ) {

                return format(texts.empty);

            }

            // ======================================
            // ALL RESULTS LOADED
            // ======================================

            if (

                !params.hasMore &&

                params.loaded === params.total

            ) {

                return format(texts.completed);

            }

            // ======================================
            // END OF LIST WITH PARTIAL RESULTS
            // ======================================

            if (!params.hasMore) {

                return format(texts.progress)

                    + ' · '

                    + format(texts.end);

            }

            // ======================================
            // NORMAL PROGRESS
            // ======================================

            return format(texts.progress);

        },

        // ==========================================
        // RENDER SUMMARY
        // ==========================================

        // ==========================================
// RENDER RESULTS SUMMARY
// ==========================================

        render: function ($container, params) {

            if (!$container.length) {

                return;

            }

            this.ensure($container);

            // ======================================
            // GET MODE CONFIGURATION
            // ======================================

            const mode = this.getMode(params.mode);

            const modeTexts = this.texts.modes[params.mode];

            // ======================================
            // NORMALIZE DATA
            // ======================================

            const loaded = Math.max(

                0,

                Number(params.loaded) || 0

            );

            const rawTotal = params.total == null

                ? null

                : Number(params.total);

            const total =

                rawTotal !== null &&

                Number.isFinite(rawTotal) &&

                rawTotal >= 0

                    ? rawTotal

                    : null;

            params = {

                ...params,

                loaded: loaded,

                total: total

            };

            // ======================================
            // INITIAL LOADING STATE
            // ======================================

            const initialLoading =

                total === null &&

                loaded === 0 &&

                !params.error &&

                (

                    !params.ready ||

                    params.loading ||

                    params.hasMore

                );

            // ======================================
            // CALCULATE PROGRESS
            // ======================================

            const hasTotal =

                total !== null &&

                total > 0;

            const showProgress =

                initialLoading ||

                hasTotal;

            const progress = hasTotal

                ? Math.min(

                    100,

                    (loaded / total) * 100

                )

                : 0;

            // ======================================
            // MODE COLORS
            // ======================================

            $container

                .css(

                    '--yapita-summary-color',

                    mode.colors.primary

                )

                .css(

                    '--yapita-summary-soft',

                    mode.colors.soft

                )

                .attr(

                    'data-mode',

                    params.mode

                )

                .attr(

                    'aria-busy',

                    String(initialLoading || params.loading)

                )

                .toggleClass(

                    'yapita-results-summary--initial-loading',

                    initialLoading

                )

                .toggleClass(

                    'yapita-results-summary--loading',

                    params.loading === true

                );

            // ======================================
            // TOTAL OR INITIAL SPINNER
            // ======================================

            const $total = $container.find(

                '[data-role="summary-total"]'

            );

            if (initialLoading) {

                if (!$total.find('[data-role="summary-spinner"]').length) {

                    $total.empty();

                    $('<span>', {

                        class: 'spinner-border spinner-border-sm'
                            + ' yapita-results-summary__spinner',

                        'data-role': 'summary-spinner',

                        'aria-hidden': 'true'

                    }).appendTo($total);

                }

            } else {

                $total.text(

                    total === null

                        ? '—'

                        : this.formatNumber(total)

                );

            }

            // ======================================
            // UPDATE TITLE
            // ======================================

            $container

                .find('[data-role="summary-title"]')

                .text(

                    total === 1

                        ? modeTexts.title_one

                        : modeTexts.title_many

                );

            // ======================================
            // EXISTING MODE ICON
            // ======================================

            $container

                .find('[data-role="summary-icon"]')

                .attr(

                    'class',

                    'bi '

                    + mode.icon

                    + ' yapita-results-summary__icon'

                );

            // ======================================
            // UPDATE PROGRESS
            // ======================================

            const $progress = $container.find(

                '[data-role="summary-progress"]'

            );

            const $progressBar = $container.find(

                '[data-role="summary-progress-bar"]'

            );

            $progress

                .prop(

                    'hidden',

                    !showProgress

                )

                .toggleClass(

                    'yapita-results-summary__progress--indeterminate',

                    initialLoading

                );

            // ======================================
            // INITIAL ANIMATED PROGRESS
            // ======================================

            if (initialLoading) {

                $progress.removeAttr('aria-valuenow');

                $progressBar.css(

                    'width',

                    '35%'

                );

            } else {

                // ==================================
                // REAL PROGRESS
                // ==================================

                $progress.attr(

                    'aria-valuenow',

                    Math.round(progress)

                );

                $progressBar.css(

                    'width',

                    progress + '%'

                );

            }

            // ======================================
            // UPDATE INFORMATION
            // ======================================

            const message = this.getMessage(params);

            const $information = $container.find(

                '[data-role="summary-information"]'

            );

            if ($information.text() !== message) {

                $information.text(message);

            }

        }

    };

</script>
