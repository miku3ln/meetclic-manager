<script id="yapita-events-categories-js" data-module="home" data-component="events-categories">
    var yapitaEventCategoryOptions = [
        {value: 1, label: @json(__('frontend.yapita.events.category.music')), icon: 'bi bi-music-note-beamed'},
        {value: 2, label: @json(__('frontend.menu.project')), icon: 'bi bi-bank'},
        {value: 3, label: @json(__('frontend.yapita.events.category.food')), icon: 'bi bi-cup-hot'},
        {value: 4, label: @json(__('frontend.yapita.events.category.sports')), icon: 'bi bi-trophy'},
        {value: 5, label: @json(__('frontend.yapita.events.category.fairs')), icon: 'bi bi-shop'},
        {value: 6, label: @json(__('frontend.yapita.events.category.art')), icon: 'bi bi-palette'},
        {value: 7, label: @json(__('frontend.yapita.events.category.nature')), icon: 'bi bi-tree'},
        {value: 8, label: @json(__('frontend.yapita.events.category.workshops')), icon: 'bi bi-book'}
    ];
</script>
<script id="yapita-explore-i18n-js" data-module="home" data-component="i18n">
    window.YapitaExploreI18n = (function () {
        const language = String(@json(app()->getLocale()) || 'es')
    .toLowerCase().replace(/_/g, '-').split('-')[0];
        const locales = {
            es: 'es-EC',
            en: 'en-US',
            ki: 'qu-EC',
            qu: 'qu-EC',
            kichwa: 'qu-EC'
        };

        const preferred = locales[language] || 'es-EC';
        const supported = Intl.DateTimeFormat.supportedLocalesOf([preferred]).length
            && Intl.NumberFormat.supportedLocalesOf([preferred]).length;
        return {
            language: language,
            locale: supported ? preferred : 'es-EC',
            format: function (template, values = {}) {
                return String(template ?? '').replace(
                    /:([a-zA-Z_][a-zA-Z0-9_]*)/g,
                    function (match, key) {
                        return Object.prototype.hasOwnProperty.call(values, key)
                            ? String(values[key] ?? '')
                            : match;
                    }
                );
            }
        };
    })();
</script>
<script id="data-manager-util">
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
