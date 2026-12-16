@extends('layouts.cityBook')
<?php
$managementNameProcess = $configPartial['moduleCamel'];

?>
@section('content')
    <div id="app-management" class="container">


        <!--section -->
        <section id="sec1">
            <!-- container -->
            <div class="profile-edit-wrap">

                @include('cityBook.web.partials.buttons-manager')

                <div class="row">
                    <div class="col-md-3">
                        <div class="fixed-bar fl-wrap">
                            <div class="user-profile-menu-wrap fl-wrap">
                                @include('cityBook.menu.account')
                            </div>
                        </div>

                    </div>
                    <div id="tab-business" class="col-md-9">

                        @include('cityBook.management.'.$managementNameProcess.'.partials.wizards.index',['managementNameProcess'=>$managementNameProcess])

                    </div>

                </div>

            </div>


        </section>
        <div class="limit-box fl-wrap"></div>
    </div>
    @include(  'cityBook.management.'.$managementNameProcess.'.partials.actions',['managementNameProcess'=>$managementNameProcess])
@endsection
@section('script')
    <script>
        var $frontend = true;
        var $cropObject = null;
        var $configPartialCurrentProcess = <?php echo json_encode($configPartial) ?>;
        var configurationRondin = $configPartialCurrentProcess.configProcessCurrent;

    </script>
    <script src="{{ asset($resourcePathServer.'libs/vue-bootstrap/vue-bootstrap.min.js')}}"></script>
    <script src="{{ asset($resourcePathServer.'libs/uiv/uiv.min.js')}}"></script>
    @include('partials.custom.rondin-manager.assets.js-manager')

    <script>
        let configInstrumentAppearance = {
            logoUrl: '<?php echo asset('public/uploads/aya-rondin-2da-edicion/assets/logo.png') ?>',
            logoAlt: 'Rondín',
            showLogo: true
        };
        var dataGetSave = null;

        function initConfigRondin(params) {
            var configurationRondinManagement = params.configurationRondin;
            const editor = new RondinEditor('#rondin-editor', {
                ...configurationRondinManagement,
                persistenceMode: 'external',
                instrumentAppearance: params.configInstrumentAppearance,

            });
            window.rondinEditor = editor;
            // ==========================================
            // GENERAL ACTIONS
            // ==========================================

            editor.on('action', function (event, payload) {

                console.log('Rondin action:', payload);

            });

            // ==========================================
            // VALIDATION ERRORS
            // ==========================================

            editor.on('save:error', function (event, result) {

                console.warn(result.errors);

            });

            // ==========================================
            // SAVE REQUEST
            // ==========================================

            editor.on('save:request', function (event, result) {

                console.log('Persistence payload:', result.data);

                // Aquí implementarás tu propio guardado.

                const attributesPost = result.data;

                editor.setSaving(true);
                var urlSaveRondin = $("#save-score-save-data").val();
                $.ajax({

                    url: urlSaveRondin,

                    type: 'POST',

                    contentType: 'application/json',

                    dataType: 'json',

                    headers: {

                        'X-CSRF-TOKEN':
                            $('meta[name="csrf-token"]').attr('content'),

                        'Accept': 'application/json'
                    },

                    data: JSON.stringify({

                        attributesPost: attributesPost

                    }),

                    success: function (response) {

                        console.log(
                            '[Rondin] Save response:',
                            response
                        );

                        if (response.success) {

                            editor.setPersistenceContext({

                                id: response.data.id,

                                uuid: response.data.uuid,

                                revision: response.data.revision

                            });

                            console.log(response.msj);

                        } else {

                            console.warn(response.errors);
                        }
                    },

                    error: function (xhr) {

                        const response =
                            xhr.responseJSON || {};

                        console.group('[Rondin] Save Error');

                        console.log(
                            'Step:',
                            response.step
                        );

                        console.log(
                            'Step Name:',
                            response.stepName
                        );

                        console.log(
                            'Table:',
                            response.currentTable
                        );

                        console.log(
                            'Index:',
                            response.currentIndex
                        );

                        console.log(
                            'Errors:',
                            response.errors
                        );

                        console.log(
                            'Trace ID:',
                            response.traceId
                        );

                        console.groupEnd();
                    },

                    complete: function () {

                        editor.setSaving(false);
                    }

                });

            });
            if (params.dataGetSave !== null && !params.dataGetSave==undefined) {

                const result = editor.loadData(params.dataGetSave.data);

                if (!result.success) {

                    // Evitar guardar una partitura
                    // que no pudo cargarse correctamente.

                    editor.setMode('view');

                    console.error(
                        '[Rondin] Configuration load failed:',

                        result.errors
                    );
                }
            }
            return editor;

        }
    </script>
    @include( 'cityBook.management.'.$managementNameProcess.'.assets.js.index',['managementNameProcess'=>$managementNameProcess])
@endsection
@section('additional-styles')
    @include('cityBook.web.partials.businessPullkay.assets.css.grid-style',array())
    <style>
        .tab-content > .active {
            display: block !important;
        }

        .tab-content {
            display: block !important;

        }
    </style>
    <link href="{{ URL::asset($resourcePathServer.'assets/css/not-root/bootstrap.min.css') }}" rel="stylesheet"
          type="text/css"/>
    @include('cityBook.management.'.$managementNameProcess.'.assets.css.index',['managementNameProcess'=>$managementNameProcess])

@endsection
