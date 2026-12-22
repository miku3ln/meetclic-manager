<script
    id="yapita-explore-config-js"
    data-module="home"
    data-component="explore-config"
>

    window.YapitaExploreConfig = {

        initialMode: 'shopping',

        searchDelay: 450,

        openAsideOnSelect: true,

        // ======================================
        // EVENTOS PÚBLICOS
        // ======================================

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

        // ======================================
        // CONFIGURACIÓN DE MODALIDADES
        // ======================================

        modes: {

            // ==================================
            // COMPRA
            // ==================================

            shopping: {

                enabled: true,

                title: 'Compra',

                asideTitle: 'Explora y compra',

                filtersTitle: 'Filtros de negocios',

                icon: 'bi-bag',

                placeholder:
                    'Buscar negocios, productos o servicios',

                colors: {

                    primary: '#C21867',

                    soft: '#FCE0EB'

                },

                // Parámetros de integración.

                data: {

                    module: 'business',

                    entity: 'business',

                    searchTypes: [
                        'business',
                        'product',
                        'service'
                    ]

                },

                // Eventos adicionales propios del módulo.

                events: {},

                // Acciones del aside.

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

                // Esquema de filtros.

                filters: [

                    {
                        key: 'category',
                        type: 'select',
                        label: 'Categoría',
                        defaultValue: '',
                        options: []
                    },

                    {
                        key: 'onlyPromotions',
                        type: 'switch',
                        label: 'Con promociones',
                        defaultValue: false
                    },

                    {
                        key: 'radius',
                        type: 'range',
                        label: 'Radio de búsqueda',
                        unit: 'km',
                        min: 1,
                        max: 20,
                        step: 1,
                        defaultValue: 6
                    }

                ]

            },

            // ==================================
            // QUÉ HACER
            // ==================================

            events: {

                enabled: true,

                title: 'Qué hacer',

                asideTitle: 'Descubre qué hacer',

                filtersTitle: 'Filtros de actividades',

                icon: 'bi-calendar-event',

                placeholder:
                    'Buscar eventos y actividades',

                colors: {

                    primary: '#A56800',

                    soft: '#FFF2D1'

                },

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

                filters: [

                    {
                        key: 'date',
                        type: 'select',
                        label: 'Fecha',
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

                    {
                        key: 'onlyFree',
                        type: 'switch',
                        label: 'Actividades gratuitas',
                        defaultValue: false
                    },

                    {
                        key: 'radius',
                        type: 'range',
                        label: 'Distancia',
                        unit: 'km',
                        min: 1,
                        max: 20,
                        step: 1,
                        defaultValue: 6
                    }

                ]

            },

            // ==================================
            // DÓNDE IR
            // ==================================

            routes: {

                enabled: true,

                title: 'Dónde ir',

                asideTitle: 'Descubre dónde ir',

                filtersTitle: 'Filtros de lugares y rutas',

                icon: 'bi-signpost-split',

                placeholder:
                    'Buscar lugares y rutas turísticas',

                colors: {

                    primary: '#234BCC',

                    soft: '#E2EBFC'

                },

                data: {

                    module: 'routes',

                    entity: 'route',

                    searchTypes: [
                        'route',
                        'place'
                    ]

                },

                events: {},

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

                filters: [

                    {
                        key: 'category',
                        type: 'select',
                        label: 'Tipo de lugar o ruta',
                        defaultValue: '',
                        options: []
                    },

                    {
                        key: 'radius',
                        type: 'range',
                        label: 'Distancia',
                        unit: 'km',
                        min: 1,
                        max: 20,
                        step: 1,
                        defaultValue: 6
                    }

                ]

            }

        }

    };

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

                .off('.yapitaSearch')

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

                );

        },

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

                    }

                );

        },

        render: function (values) {

            var self = this;

            var mode = this.controller.getMode();

            var $container = $(this.selectors.fields);

            $container.empty();

            $.each(mode.filters || [], function (index, field) {

                var value = values[field.key] !== undefined

                    ? values[field.key]

                    : field.defaultValue;

                $container.append(

                    self.createField(field, value)

                );

            });

        },

        createField: function (field, value) {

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

            this.controller.setFilters(values);

            this.sync();

            this.controller.emit(

                'filtersApply',

                {
                    source: 'apply'
                }

            );

            YapitaAside.close();

        },

        count: function () {

            var mode = this.controller.getMode();

            var values = this.controller.getModeState().filters;

            var count = 0;

            $.each(mode.filters || [], function (index, field) {

                if (

                    String(values[field.key])

                    !== String(field.defaultValue)

                ) {

                    count++;

                }

            });

            return count;

        },

        sync: function () {

            var count = this.count();

            $(this.selectors.count)

                .text(count > 99 ? '99+' : count)

                .prop('hidden', count === 0);

            $(this.selectors.trigger)

                .toggleClass('is-active', count > 0)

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

            if (this.config.openAsideOnSelect) {

                YapitaAside.open('mode');

            } else if (changed) {

                YapitaAside.close();

            }

        },

        // ======================================
        // ACTUALIZAR ESTADO
        // ======================================

        setQuery: function (value, key) {

            this.getModeState(key).query =
                String(value ?? '');

        },

        setFilters: function (filters, key) {

            var state = this.getModeState(key);

            state.filters = $.extend(

                {},

                state.filters,

                filters

            );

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

            this.registerProvider('shopping', {

                load: function (context) {

                    return self.loadBusinesses(context);

                },

                cancel: function () {

                //    cancelBusinessRequest();

                },

                clear: function () {

                 //   clearBusinessLayer();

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

        activateMode: function (mode) {

            if (this.activeMode === mode) {

                return;

            }

            var previousProvider =

                this.providers[this.activeMode];

            this.sequence++;

            if (previousProvider) {

                if (typeof previousProvider.clear === 'function') {

                    previousProvider.clear();

                } else if (

                    typeof previousProvider.cancel === 'function'

                ) {

                    previousProvider.cancel();

                }

            }

            clearPendingMapSearch();

            this.activeMode = mode;

        },

        // ======================================
        // CARGAR DATOS
        // ======================================

        load: function (data, center = null) {

            if (

                !this.map ||

                data.mode !== YapitaExplore.state.activeMode

            ) {

                return false;

            }

            var self = this;

            this.activateMode(data.mode);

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

            var position = this.getCenter(

                data.mode,

                center

            );

            if (!isValidMapSearchCenter(position)) {

                return false;

            }

            var requestId = ++this.sequence;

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

            // Referencias reales, no copias de Leaflet.

            context.map = this.map;

            context.controller = this.controller;

            context.isCurrent = function () {

                return (

                    requestId === self.sequence &&

                    self.activeMode === data.mode

                );

            };

            var result = provider.load(context);

            if (result === false || result == null) {

                return false;

            }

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
