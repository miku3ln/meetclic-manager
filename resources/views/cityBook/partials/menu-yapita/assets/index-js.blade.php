<script id="yapita-menu-aside-js">

    const YapitaMenuAside = {

        selectors: {

            root: '#yapita-menu-aside',

            trigger: '#yapita-menu-trigger',

            body: '.yapita-menu-aside__body',

            panel: '[data-yma-panel]',

            header: '[data-yma-header]',

            panelTarget: '[data-yma-panel-target]',

            action: '[data-yapita-menu-action]',

            navigation: '#yapita-navigation',

            language: '#yapita-language',

            account: '#yapita-account-trigger'

        },

        events: {

            opened: 'yapita:menu:opened',

            closed: 'yapita:menu:closed',

            panel: 'yapita:menu:panel',

            action: 'yapita:menu:action'

        },

        namespace: '.yapitaMenuAside',

        root: null,

        $root: null,

        instance: null,

        currentPanel: 'home',

        savedScroll: 0,

        pendingAction: null,

        handlers: {},


        // ======================================
        // INICIALIZACIÓN
        // ======================================

        init: function () {

            if (this.root) {

                return this;

            }

            this.root = document.querySelector(
                this.selectors.root
            );

            if (!this.root || !window.bootstrap) {

                this.root = null;

                return this;

            }

            this.$root = $(this.root);

            this.instance = bootstrap.Offcanvas.getOrCreateInstance(
                this.root
            );

            this.bindEvents();

            return this;

        },


        // ======================================
        // EVENTOS
        // ======================================

        bindEvents: function () {

            const self = this;

            this.$root

                .off(this.namespace)

                // CAMBIO DE PANEL

                .on(
                    'click' + this.namespace,

                    this.selectors.panelTarget,

                    function () {

                        self.showPanel(
                            $(this).attr(
                                'data-yma-panel-target'
                            ),

                            true
                        );

                    }
                )

                // ACCIONES DINÁMICAS

                .on(
                    'click' + this.namespace,

                    this.selectors.action,

                    function () {

                        self.executeAction({

                            key: $(this).attr(
                                'data-yapita-menu-key'
                            ) || null,

                            action: $(this).attr(
                                'data-yapita-menu-action'
                            ) || null,

                            url: $(this).attr(
                                'data-yapita-menu-url'
                            ) || null,

                            modal: $(this).attr(
                                'data-yapita-menu-modal'
                            ) || null

                        });

                    }
                );


            // ==================================
            // EVENTOS BOOTSTRAP
            // ==================================

            this.handlers.show = function () {

                self.closeOtherControls();

                self.savedScroll = 0;

                self.showPanel('home');

                self.updatePosition();

                $(self.selectors.trigger).attr(
                    'aria-expanded',
                    'true'
                );

            };


            this.handlers.shown = function () {

                $(document).trigger(
                    self.events.opened
                );

            };


            this.handlers.hidden = function () {

                $(self.selectors.trigger).attr(
                    'aria-expanded',
                    'false'
                );

                $(document).trigger(
                    self.events.closed
                );

                const action = self.pendingAction;

                self.pendingAction = null;

                if (action) {

                    requestAnimationFrame(function () {

                        self.dispatchAction(action);

                    });

                }

            };


            this.root.addEventListener(
                'show.bs.offcanvas',

                this.handlers.show
            );

            this.root.addEventListener(
                'shown.bs.offcanvas',

                this.handlers.shown
            );

            this.root.addEventListener(
                'hidden.bs.offcanvas',

                this.handlers.hidden
            );


            // RESPONSIVE

            $(window)

                .off('resize' + this.namespace)

                .on(
                    'resize' + this.namespace,

                    function () {

                        self.updatePosition();

                    }
                );

        },


        // ======================================
        // ABRIR ASIDE
        // ======================================

        open: function () {

            if (!this.instance) return;

            this.instance.show(
                document.querySelector(
                    this.selectors.trigger
                )
            );

        },


        // ======================================
        // CERRAR ASIDE
        // ======================================

        close: function () {

            if (!this.instance) return;

            this.instance.hide();

        },


        // ======================================
        // CAMBIAR PANEL
        // ======================================

        showPanel: function (panel, focus = false) {

            if (!this.$root) return;

            if (!['home', 'management'].includes(panel)) {

                return;

            }

            const $panel = this.$root.find(
                '[data-yma-panel="' + panel + '"]'
            );

            const $header = this.$root.find(
                '[data-yma-header="' + panel + '"]'
            );

            if (!$panel.length) {

                return;

            }

            const $body = this.$root.find(
                this.selectors.body
            );

            // GUARDAR SCROLL DEL MENÚ PRINCIPAL

            if (

                this.currentPanel === 'home'

                && panel === 'management'

            ) {

                this.savedScroll = $body.scrollTop();

            }

            // OCULTAR PANELES

            this.$root

                .find(this.selectors.panel)

                .prop('hidden', true);

            this.$root

                .find(this.selectors.header)

                .prop('hidden', true);


            // MOSTRAR PANEL SELECCIONADO

            $panel.prop('hidden', false);

            $header.prop('hidden', false);

            this.currentPanel = panel;


            $body.scrollTop(
                panel === 'home' && focus

                    ? this.savedScroll

                    : 0
            );


            if (focus) {

                const target = panel === 'management'

                    ? '[data-yma-panel-target="home"]'

                    : '[data-yma-panel-target="management"]';

                this.root.querySelector(target)?.focus({

                    preventScroll: true

                });

            }


            $(document).trigger(
                this.events.panel,

                [

                    {

                        panel: panel

                    }

                ]
            );

        },


        // ======================================
        // EJECUTAR ACCIÓN
        // ======================================

        executeAction: function (params) {

            if (!params.action || this.pendingAction) {

                return;

            }

            if (

                this.root.classList.contains('show')

                || this.root.classList.contains('showing')

            ) {

                this.pendingAction = params;

                this.close();

            } else {

                this.dispatchAction(params);

            }

        },


        // ======================================
        // ENVIAR EVENTO A OTROS COMPONENTES
        // ======================================

        dispatchAction: function (params) {

            const event = $.Event(
                this.events.action
            );


            $(document).trigger(
                event,

                [params]
            );


            // SI OTRO COMPONENTE GESTIONÓ EL EVENTO

            if (event.isDefaultPrevented()) {

                return;

            }


            // ==================================
            // SELECTOR DE IDIOMA EXISTENTE
            // ==================================

            if (params.action === 'language') {

                $(this.selectors.language)

                    .prop('open', true)

                    .find('summary')

                    .trigger('focus');

                return;

            }


            // ==================================
            // ABRIR MODAL
            // ==================================

            if (params.modal) {

                const modalId = String(params.modal)
                    .replace(/^#/, '');

                const element = document.getElementById(
                    modalId
                );

                if (element && bootstrap.Modal) {

                    bootstrap.Modal

                        .getOrCreateInstance(element)

                        .show();

                    return;

                }

            }


            // ==================================
            // REDIRECCIONAR
            // ==================================

            if (params.url) {

                window.location.assign(params.url);

            }

        },


        // ======================================
        // CERRAR OTROS CONTROLES DEL HEADER
        // ======================================

        closeOtherControls: function () {

            $(this.selectors.language)

                .prop('open', false);


            const account = document.querySelector(
                this.selectors.account
            );


            if (account && bootstrap.Dropdown) {

                const dropdown = bootstrap.Dropdown.getInstance(
                    account
                );

                if (dropdown) {

                    dropdown.hide();

                }

            }

        },


        // ======================================
        // POSICIÓN SOBRE EL MENÚ INFERIOR
        // ======================================

        updatePosition: function () {

            if (!this.root) return;

            const navigation = document.querySelector(
                this.selectors.navigation
            );

            const keepNavigation =

                this.root.dataset.ymaKeepNavigation === '1';

            const isMapLayout =

                document.body.classList.contains(
                    'yapita-layout--map'
                );

            const viewportHeight =

                document.documentElement.clientHeight;

            let bottom = 0;


            if (navigation && keepNavigation && isMapLayout) {

                const rect = navigation.getBoundingClientRect();

                if (

                    rect.height > 0

                    && rect.top > viewportHeight / 2

                    && rect.top < viewportHeight

                ) {

                    bottom = Math.ceil(
                        viewportHeight - rect.top + 6
                    );

                }

            }


            this.root.style.setProperty(
                '--yma-bottom-offset',

                bottom + 'px'
            );


            this.root.classList.toggle(
                'yapita-menu-aside--above-navigation',

                bottom > 0
            );

        },


        // ======================================
        // DESTRUIR EVENTOS
        // ======================================

        destroy: function () {

            if (!this.root) return false;

            // Cerrar el componente antes de destruirlo.

            if (

                this.root.classList.contains('show')

                || this.root.classList.contains('showing')

                || this.root.classList.contains('hiding')

            ) {

                return false;

            }

            this.$root.off(this.namespace);

            $(window).off(this.namespace);


            this.root.removeEventListener(
                'show.bs.offcanvas',

                this.handlers.show
            );

            this.root.removeEventListener(
                'shown.bs.offcanvas',

                this.handlers.shown
            );

            this.root.removeEventListener(
                'hidden.bs.offcanvas',

                this.handlers.hidden
            );

            this.instance.dispose();

            this.pendingAction = null;

            this.instance = null;

            this.root = null;

            this.$root = null;

            return true;

        }

    };


    // ==========================================
    // EXPOSICIÓN GLOBAL
    // ==========================================

    window.YapitaMenuAside = YapitaMenuAside;


    // ==========================================
    // INICIALIZACIÓN
    // ==========================================

    $(function () {

        YapitaMenuAside.init();

    });

</script>
