{{-- ======================================
     JQUERY - CDN
======================================= --}}

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="{{URL::asset($resourcePathServer.'js/Utils.js')}}"></script>
@if(isset($dataManagerPage['allowVue']) && ($dataManagerPage['allowVue']))
    <script src="{{ URL::asset($resourcePathServer.'assets/js/vendorCityBookUnless.js') }}"></script>
    <script src="{{ URL::asset($resourcePathServer.'js/compiled/AppInit.js') }}"></script>
@endif
<script>
    var YapitaAccount = {
        selectors: {
            account: '#yapita-account',

            trigger: '#yapita-account-trigger',

            language: '#yapita-language',

            action: '[data-yapita-account-action]'

        },

        events: {

            action: 'yapita:account:action'

        },

        // ======================================
        // INICIALIZACIÓN
        // ======================================

        init: function () {

            this.bindEvents();

        },

        // ======================================
        // EVENTOS
        // ======================================

        bindEvents: function () {

            var self = this;

            $(document)

                .off('.yapitaAccount')

                .on(
                    'click.yapitaAccount',
                    self.selectors.action,
                    function () {

                        var action = $(this).attr(
                            'data-yapita-account-action'
                        );

                        self.executeAction(action);

                    }
                )

                .on(
                    'show.bs.dropdown.yapitaAccount',
                    self.selectors.account,
                    function () {

                        $(self.selectors.language)
                            .removeAttr('open');

                    }
                )

                .on(
                    'click.yapitaAccount',
                    '#yapita-language summary',
                    function () {

                        self.close();

                    }
                );

        },

        // ======================================
        // EJECUTAR ACCIÓN
        // ======================================

        executeAction: function (action) {

            if (!action) {
                return;
            }

            this.close();

            $(document).trigger(
                this.events.action,

                [
                    {
                        action: action
                    }
                ]
            );

        },

        // ======================================
        // CERRAR DROPDOWN
        // ======================================

        close: function () {

            var element = document.querySelector(
                this.selectors.trigger
            );

            if (!element || !window.bootstrap) {

                return;

            }

            var instance = bootstrap.Dropdown.getInstance(
                element
            );

            if (instance) {

                instance.hide();

            }

        },

        // ======================================
        // DESTRUIR EVENTOS
        // ======================================

        destroy: function () {

            $(document).off('.yapitaAccount');

        }

    };


    function initViewModalManagerAccount(params = {}) {

        return openYapitaRegisterModal(params);

    }

    $(function () {

        YapitaAccount.init();

        // ==========================================
        // REGISTRATION FIELD CONFIGURATION
        // ==========================================

        const registrationFields = [

            {
                key: 'phone',
                title: 'Celular',
                description: 'Ingresa tu número de contacto.',
                type: 'tel',
                required: true,
                icon: 'bi-phone',
                placeholder: '0999999999',
                maxLength: 10,
                pattern: '^[0-9]{10}$'
            },

            {
                key: 'birth_date',
                title: 'Fecha de nacimiento',
                type: 'date',
                required: false,
                icon: 'bi-calendar'
            }

        ];

        // ==========================================
        // ACCOUNT AUTHENTICATION
        // ==========================================

        $('#yapita-account')

            .off('click.yapitaAccountAuth')

            .on(

                'click.yapitaAccountAuth',

                '[data-yapita-auth-open]',

                function (event) {

                    event.preventDefault();

                    const mode = $(this).attr(

                        'data-yapita-auth-open'

                    );

                    YapitaAccount.close();

                    const params = {

                        mode: mode,

                        fields: registrationFields

                    };

                    initViewModalManagerAccount(params);

                }

            );

    });

</script>
