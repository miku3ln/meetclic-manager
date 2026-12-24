<script>
    var yapitaShopCategoryOptions = $categories

        .filter(function (category) {

            return !category.status
                || category.status === 'ACTIVE';

        })

        .map(function (category) {

            return {

                value: category.id,

                label: category.name || category.text,

                icon: category.icon || 'bi bi-shop',

                children: (category.subcategories || [])

                    .filter(function (subcategory) {

                        return !subcategory.status
                            || subcategory.status === 'ACTIVE';

                    })

                    .map(function (subcategory) {

                        return {

                            value: subcategory.id,

                            label: subcategory.name
                                || subcategory.text,

                            icon: subcategory.icon
                                || 'bi bi-tag'

                        };

                    })

            };

        });
</script>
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

            label: 'Radio de búsqueda',

            description:
                'Distancia desde el centro de búsqueda.',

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

                    title: 'Compra',

                    asideTitle: 'Explora y compra',

                    filtersTitle: 'Filtros de negocios',

                    icon: 'bi-bag',

                    placeholder:
                        'Buscar negocios, productos o servicios',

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

                            title: 'Negocios',

                            icon: 'bi-shop',

                            data: {

                                entity: 'business'

                            }

                        },

                        {

                            key: 'products',

                            title: 'Productos',

                            icon: 'bi-box-seam',

                            data: {

                                entity: 'product'

                            }

                        },

                        {

                            key: 'services',

                            title: 'Servicios',

                            icon: 'bi-tools',

                            data: {

                                entity: 'service'

                            }

                        },

                        {

                            key: 'promotions',

                            title: 'Promociones',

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

                            label: '¿Qué buscas?',

                            icon: 'bi bi-shop',

                            defaultValue: null,

                            options: [

                                {

                                    value: 'PRODUCTS',

                                    label: 'Productos',

                                    icon: 'bi bi-cart3'

                                },

                                {

                                    value: 'SERVICES',

                                    label: 'Servicios',

                                    icon: 'bi bi-wrench-adjustable'

                                },

                                {

                                    value: 'BOTH',

                                    label: 'Productos y servicios',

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

                            label: 'Categorías',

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

                            label: 'Subcategorías',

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

                            label: 'Con promociones',

                            description:
                                'Promociones vigentes',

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

                    title: 'Qué hacer',

                    asideTitle: 'Descubre qué hacer',

                    filtersTitle: 'Filtros de actividades',

                    icon: 'bi-calendar-event',

                    placeholder:
                        'Buscar eventos y actividades',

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

                            title: 'Eventos',

                            icon: 'bi-calendar-event',

                            data: {

                                entity: 'event'

                            }

                        },

                        {

                            key: 'activities',

                            title: 'Actividades',

                            icon: 'bi-activity',

                            data: {

                                entity: 'activity'

                            }

                        },

                        {

                            key: 'experiences',

                            title: 'Experiencias',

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
                        getRadiusFilter(),
                        // ==================================
                        // DATE
                        // ==================================

                        {

                            key: 'date',

                            type: 'select',

                            label: 'Fecha',

                            icon: 'bi bi-calendar-event',

                            defaultValue: '',

                            options: [

                                {

                                    value: 'today',

                                    label: 'Hoy'

                                },

                                {

                                    value: 'tomorrow',

                                    label: 'Mañana'

                                },

                                {

                                    value: 'weekend',

                                    label: 'Este fin de semana'

                                }

                            ]

                        },

                        // ==================================
                        // FREE ACTIVITIES
                        // ==================================

                        {

                            key: 'onlyFree',

                            type: 'switch',

                            label: 'Actividades gratuitas',

                            icon: 'bi bi-ticket-perforated',

                            defaultValue: false

                        },

                        // ==================================
                        // SHARED SEARCH RADIUS
                        // ==================================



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

                    title: 'Dónde ir',

                    asideTitle: 'Descubre dónde ir',

                    filtersTitle: 'Filtros de lugares y rutas',

                    icon: 'bi-signpost-split',

                    placeholder:
                        'Buscar lugares y rutas turísticas',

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

                            title: 'Rutas turísticas',

                            icon: 'bi-map',

                            data: {

                                entity: 'route'

                            }

                        },

                        {

                            key: 'culture',

                            title: 'Lugares culturales',

                            icon: 'bi-bank',

                            data: {

                                category: 'culture'

                            }

                        },

                        {

                            key: 'nature',

                            title: 'Naturaleza',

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

                            label: 'Tipo de ruta',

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

                            label: 'Tipo de aventura',

                            icon: 'bi bi-compass',

                            defaultValue: '',

                            options: []

                        },

                        // ==================================
                        // SHARED SEARCH RADIUS
                        // ==================================


                    ]

                }

            }

        };

    })();

</script>
<script
    id="yapita-search-js"
    data-module="home"
    data-component="search"
>

    var YapitaSearch = {

        controller: null,

        timer: null,

        selectors: {

            form: '#yapita-search',

            input: '#yapita-search-input',

            clear: '#yapita-search-clear'

        },

        init: function (controller) {

            this.controller = controller;

            this.bindEvents();

        },

        bindEvents: function () {

            var self = this;

            $(document)

                .off('.yapitaSearch').on(
                'click.yapitaFilters',

                self.selectors.fields
                + ' [data-yapita-card-option]',

                function () {

                    self.selectCard($(this));

                }
            )

                .on(
                    'input.yapitaSearch',

                    self.selectors.input,

                    function () {

                        var value = $(this).val();

                        self.controller.setQuery(value);

                        self.updateClear();

                        self.cancel();

                        var mode =
                            self.controller.state.activeMode;

                        self.timer = setTimeout(function () {

                            self.controller.emit(
                                'searchChange',

                                {
                                    source: 'input'
                                },

                                mode
                            );

                        }, self.controller.config.searchDelay);

                    }
                )

                .on(
                    'submit.yapitaSearch',

                    self.selectors.form,

                    function (event) {

                        event.preventDefault();

                        self.cancel();

                        self.controller.setQuery(
                            $(self.selectors.input).val()
                        );

                        self.controller.emit(
                            'searchSubmit',

                            {
                                source: 'submit'
                            }
                        );

                    }
                )

                .on(
                    'click.yapitaSearch',

                    self.selectors.clear,

                    function () {

                        self.clear();

                    }
                )

        },
// ==========================================
// SELECCIONAR TARJETA
// ==========================================


        sync: function () {

            var mode = this.controller.getMode();

            var state = this.controller.getModeState();

            $(this.selectors.input)

                .attr('placeholder', mode.placeholder)

                .attr('aria-label', mode.placeholder)

                .val(state.query);

            this.updateClear();

        },

        updateClear: function () {

            var value = $(this.selectors.input).val();

            $(this.selectors.clear)

                .prop('hidden', !value);

        },

        cancel: function () {

            clearTimeout(this.timer);

            this.timer = null;

        },

        clear: function () {

            this.cancel();

            this.controller.setQuery('');

            $(this.selectors.input).val('');

            this.updateClear();

            this.controller.emit(
                'searchClear',

                {
                    source: 'clear'
                }
            );

            this.controller.emit(
                'searchChange',

                {
                    source: 'clear'
                }
            );

        },

        destroy: function () {

            this.cancel();

            $(document).off('.yapitaSearch');

        }

    };

</script>
<script
    id="yapita-navigation-js"
    data-module="home"
    data-component="navigation"
>

    var YapitaNavigation = {

        controller: null,

        selectors: {

            container: '#yapita-navigation',

            item: '[data-yapita-mode]'

        },

        init: function (controller) {

            this.controller = controller;

            this.render();

            this.bindEvents();

        },

        render: function () {

            var self = this;

            var $container = $(this.selectors.container);

            $container.empty();

            $.each(
                this.controller.config.modes,

                function (key, item) {

                    if (item.enabled === false) {

                        return;

                    }

                    var $button = $('<button>', {

                        type: 'button',

                        class: 'yapita-navigation__item',

                        'data-yapita-mode': key,

                        'aria-pressed': 'false',

                        'aria-controls': 'yapita-explore-aside'

                    });

                    $button

                        .css(
                            '--yapita-item-color',
                            item.colors.primary
                        )

                        .css(
                            '--yapita-item-soft',
                            item.colors.soft
                        );

                    $('<i>', {

                        class: 'bi '
                            + item.icon
                            + ' yapita-navigation__icon',

                        'aria-hidden': 'true'

                    }).appendTo($button);

                    $('<span>', {

                        class: 'yapita-navigation__label',

                        text: item.title

                    }).appendTo($button);

                    $container.append($button);

                }
            );

            self.sync();

        },

        bindEvents: function () {

            var self = this;

            $(document)

                .off('.yapitaNavigation')

                .on(
                    'click.yapitaNavigation',

                    self.selectors.container + ' '
                    + self.selectors.item,

                    function () {

                        var key = $(this).attr(
                            'data-yapita-mode'
                        );

                        self.controller.selectMode(key);

                    }
                );

        },

        sync: function () {

            var current = this.controller.state.activeMode;

            $(this.selectors.container)

                .find(this.selectors.item)

                .each(function () {

                    var active =
                        $(this).attr('data-yapita-mode')
                        === current;

                    $(this)

                        .toggleClass('is-active', active)

                        .attr(
                            'aria-pressed',
                            active ? 'true' : 'false'
                        );

                });

        },

        destroy: function () {

            $(document).off('.yapitaNavigation');

        }

    };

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

                        self.render(
                            self.controller.getDefaults()
                        );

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
                            .text('Diámetro: ' + (Number($(this).val()) * 2) + ' ' + unit);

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

                values[key] =

                    String(values[key]) === String(value)

                        ? null

                        : value;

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

            var $container = $(this.selectors.fields);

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

                        text: 'Todos'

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

                        text: 'Diámetro: '
                            + (Number(value) * 2)
                            + ' '
                            + (field.unit || '')

                    })
                );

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

                        'Abrir filtros. ' + count + ' activos'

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

                        'Abrir filtros. ' + count + ' activos'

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
                ).on(
                'click.yapitaFilters',

                self.selectors.fields
                + ' [data-yapita-card-option]',

                function () {

                    var $button = $(this);

                    var key = $button.attr(
                        'data-yapita-card-option'
                    );

                    var index = Number(
                        $button.attr('data-option-index')
                    );

                    var mode = self.controller.getMode();

                    var field = (mode.filters || [])

                        .find(function (item) {

                            return item.key === key;

                        });

                    if (!field) {

                        return;

                    }

                    var values = self.getValues();

                    var options = self.getFieldOptions(
                        field,
                        values
                    );

                    var option = options[index];

                    if (!option) {

                        return;

                    }

                    var value = option.value;

                    // ==================================
                    // SELECCIÓN MÚLTIPLE
                    // ==================================

                    if (field.type === 'cards-multiple') {

                        var selected = Array.isArray(values[key])

                            ? values[key].slice()

                            : [];

                        var selectedIndex = selected.findIndex(
                            function (item) {

                                return String(item)
                                    === String(value);

                            }
                        );

                        if (selectedIndex >= 0) {

                            selected.splice(selectedIndex, 1);

                        } else {

                            selected.push(value);

                        }

                        values[key] = selected;

                    } else {

                        // ==============================
                        // SELECCIÓN ÚNICA
                        // ==============================

                        values[key] =

                            String(values[key]) === String(value)

                                ? null

                                : value;

                    }

                    // ==================================
                    // REINICIAR CAMPOS DEPENDIENTES
                    // ==================================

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

                    // ==================================
                    // RENDERIZAR CONTENIDO ACTUALIZADO
                    // ==================================

                    self.render(values);

                    // Recuperar el foco de la tarjeta.

                    $(self.selectors.fields)

                        .find('[data-yapita-card-option]')

                        .filter(function () {

                            return $(this).attr('data-yapita-card-option') === key
                                && $(this).attr('data-value') === String(value);

                        })

                        .first()

                        .trigger('focus');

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

            if (activeMode === 'routes') {

                YapitaRoutesDiscovery.render();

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

                result[field.key] = field.defaultValue;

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

    $(function () {

        YapitaExplore.init(
            window.YapitaExploreConfig
        );

    });

</script>
<script
    id="yapita-explore-integration-js"
    data-module="home"
    data-component="explore-integration"
>

    var YapitaExploreIntegration = {
// ==========================================
// CARGAR SIGUIENTE PÁGINA SIN LIMPIAR
// ==========================================

        loadNext: function (mode = null) {

            mode = mode || this.activeMode;

            if (

                !this.map ||

                mode !== this.activeMode ||

                mode !== YapitaExplore.state.activeMode

            ) {

                return false;

            }

            var provider = this.providers[mode];

            if (

                !provider ||

                provider.pagination !== true ||

                typeof provider.loadNext !== 'function'

            ) {

                return false;

            }

            // IMPORTANTE:
            // No llamar activateMode().
            // No incrementar sequence.
            // No ejecutar clear().
            // No cambiar el centro de búsqueda.

            return provider.loadNext();

        },
        init: function () {

            var self = this;

            $(document)

                .off('.yapitaExploreIntegration')

                .on(
                    'yapita:explore:ready.yapitaExploreIntegration',

                    function (event, data) {

                        self.load(data);

                    }
                )

                .on(
                    'yapita:mode:change.yapitaExploreIntegration',

                    function (event, data) {

                        self.load(data);

                    }
                )

                .on(
                    'yapita:search:change.yapitaExploreIntegration '
                    + 'yapita:search:submit.yapitaExploreIntegration',

                    function (event, data) {

                        self.load(data);

                    }
                )

                .on(
                    'yapita:filters:apply.yapitaExploreIntegration',

                    function (event, data) {

                        self.load(data);

                    }
                )

                .on(
                    'yapita:aside:action.yapitaExploreIntegration',

                    function (event, data) {

                        self.action(data);

                    }
                );

        },

        load: function (data) {

            switch (data.mode) {

                case 'shopping':

                    console.log(
                        'Cargar negocios:',
                        data
                    );

                    break;

                case 'events':

                    console.log(
                        'Cargar eventos:',
                        data
                    );

                    break;

                case 'routes':

                    console.log(
                        'Cargar rutas:',
                        data
                    );

                    break;

            }

        },

        action: function (data) {

            console.log(
                'Acción seleccionada:',

                data.action,

                data.actionData,

                data
            );

        }

    };

    YapitaExploreIntegration.init();

</script>
<script>
    YapitaExplore.setFilterOptions(
        'shopping',

        'category',

        [

            {
                value: 1,
                label: 'Restaurantes'
            },

            {
                value: 2,
                label: 'Cafeterías'
            },

            {
                value: 3,
                label: 'Artesanías'
            }

        ]
    );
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

            routes: 'routes'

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

        // ======================================
        // REGISTRAR PROVEEDORES
        // ======================================

        registerProviders: function () {

            var self = this;

            // ======================================
            // COMPRA
            // ======================================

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

            // ======================================
            // DÓNDE IR
            // ======================================

            YapitaRoutesDiscovery.init();
            YapitaRouteDetailManager.init();
            this.registerProvider('routes', {

                pagination: true,

                load: function (context) {

                    return YapitaRoutesDiscovery.load(context);

                },

                loadNext: function () {

                    return YapitaRoutesDiscovery.loadNext();

                },

                clear: function () {

                    YapitaRoutesDiscovery.clear();

                }

            });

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

                    return self.load(
                        YapitaExplore.getPayload(),

                        params.center
                    );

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

    $(function () {

        YapitaExploreIntegration.init();

    });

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

            title: 'Filtros de compra',

            description:
                'Encuentra lo que necesitas cerca de ti.',

            businessTypes: '¿Qué buscas?',

            categories: 'Categorías',

            subcategories: 'Subcategorías',

            emptyCategories: 'No hay categorías disponibles.',

            emptySubcategories: 'No hay subcategorías disponibles.',

            clear: 'Limpiar',

            apply: 'Ver resultados',

            close: 'Cerrar'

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
                title: 'Productos',
                icon: 'bi bi-cart3'
            },

            {
                value: 'SERVICES',
                title: 'Servicios',
                icon: 'bi bi-wrench-adjustable'
            },

            {
                value: 'BOTH',
                title: 'Productos y servicios',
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
                title: 'Con promociones',
                description: 'Promociones vigentes',
                icon: 'bi bi-percent'
            },

            {
                key: 'radiusKm',
                type: 'range',
                enabled: true,
                title: 'Radio de búsqueda',
                description:
                    'Distancia desde el centro de búsqueda.',
                icon: 'bi bi-geo-alt',
                min: 1,
                max: 20,
                step: 1,
                unit: 'km',
                prefix: 'Hasta',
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
                            6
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
                            'Endpoint no configurado.';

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
                                'Respuesta inválida del servidor.';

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
                            'No fue posible cargar los resultados.';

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
                            'La página recibida no corresponde.';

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

                // ==============================
                // CREAR TARJETA
                // ==============================

                createCard: function (id, row) {

                    var $card = $('<button>', {

                        type: 'button',

                        class: 'yapita-discovery-card',

                        'data-yapita-discovery-id': id,

                        'data-yapita-discovery-mode':
                        config.mode

                    });

                    if (row.src) {

                        $('<img>', {

                            class:
                                'yapita-discovery-card__image',

                            src: row.src,

                            alt: row.name || '',

                            loading: 'lazy'

                        })

                            .on('error', function () {

                                $(this).hide();

                            })

                            .appendTo($card);

                    }

                    var $content = $('<div>', {

                        class:
                            'yapita-discovery-card__content'

                    }).appendTo($card);

                    $('<h3>', {

                        class:
                            'yapita-discovery-card__title',

                        text: row.name || 'Sin nombre'

                    }).appendTo($content);

                    $('<p>', {

                        class:
                            'yapita-discovery-card__description',

                        text: row.description || ''

                    }).appendTo($content);

                    var $footer = $('<div>', {

                        class:
                            'yapita-discovery-card__footer'

                    }).appendTo($content);

                    $('<i>', {

                        class: 'bi bi-geo-alt',

                        'aria-hidden': 'true'

                    }).appendTo($footer);

                    $('<span>', {

                        text: this.markers.has(id)

                            ? 'Ver en el mapa'

                            : 'Ubicación no disponible'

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

                render: function () {

                    if (!this.isAsideActive()) {

                        return;

                    }

                    var self = this;

                    this.ensureResults();

                    // ==========================
                    // ACTUALIZAR CONTADOR
                    // ==========================

                    this.$root

                        .find('[data-role="total"]')

                        .text(
                            this.state.total + ' ' +

                            (
                                this.state.total === 1

                                    ? config.singular

                                    : config.plural
                            ) +

                            ' en esta zona'
                        );

                    // ==========================
                    // AGREGAR NUEVAS CARDS
                    // ==========================

                    this.rows.forEach(function (row, id) {

                        var $card = self.cards.get(id);

                        if (!$card) {

                            $card = self.createCard(id, row);

                            self.$list.append($card);

                            self.cards.set(id, $card);

                        }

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

                    // ==========================
                    // ESTADOS DEL LISTADO
                    // ==========================

                    var $status = this.$root

                        .find('[data-role="status"]')

                        .empty();

                    if (this.state.loading) {

                        $('<span>', {

                            class:
                                'spinner-border spinner-border-sm',

                            'aria-hidden': 'true'

                        }).appendTo($status);

                        $('<span>', {

                            text: 'Cargando resultados...'

                        }).appendTo($status);

                    } else if (this.state.error) {

                        $('<span>', {

                            text: this.state.error

                        }).appendTo($status);

                        $('<button>', {

                            type: 'button',

                            class: 'btn btn-outline-primary btn-sm',

                            'data-yapita-discovery-retry': '',

                            'data-yapita-discovery-mode':
                            config.mode,

                            text: 'Reintentar'

                        }).appendTo($status);

                    } else if (!this.context) {

                        $status.text('Preparando búsqueda...');

                    } else if (!this.rows.size) {

                        $status.text(
                            'No encontramos resultados en esta zona.'
                        );

                    } else if (!this.state.hasMore) {

                        $status.text(
                            'Has visto ' +

                            this.rows.size +

                            ' de ' +

                            this.state.total
                        );

                    } else {

                        $status.text(
                            this.rows.size +

                            ' de ' +

                            this.state.total +

                            ' resultados'
                        );

                    }

                    // Si aún existe espacio en el aside,
                    // comprobar si necesitamos otra página.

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

            singular: 'ruta encontrada',

            plural: 'rutas encontradas',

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
