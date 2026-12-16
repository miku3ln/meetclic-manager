@extends('layouts.cityBook')

@section('data-header')

@endsection

@section('data-modal')

@endsection

@section('additional-styles')

    {{-- RECURSOS BASE --}}

    <link
        href="{{ URL::asset($resourcePathServer.'libs/toast/jquery.toast.min.css') }}"
        rel="stylesheet"
        type="text/css"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >
    @include('partials.custom.rondin-manager.assets.css-manager')
    <style>
        a#manager-contact-whatsapp-main {
            display: none;
        }
    </style>
@endsection


@section('additional-scripts')
    <script>
        const configurationRondin = <?php echo json_encode($dataManagerPage["configProcessCurrent"]) ?>;
        const dataGetSave = <?php echo json_encode($dataManagerPage["dataGetSave"]) ?>;
        let configInstrumentAppearance = {};
        $(function () {
            configInstrumentAppearance = {
                logoUrl: '<?php echo asset('public/uploads/aya-rondin-2da-edicion/assets/logo.png') ?>',
                logoAlt: 'Rondín',
                showLogo: true
            };
            initConfigRondin({
                configurationRondin:configurationRondin,
                configInstrumentAppearance:configInstrumentAppearance,
                dataGetSave: dataGetSave,

            });
        });

        function initConfigRondin(params) {

            var configurationRondinManagement=params.configurationRondin;
            const editor = new RondinEditor('#rondin-editor', {
                ...configurationRondinManagement,
                persistenceMode: 'external',
                instrumentAppearance: params.configInstrumentAppearance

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
            if (params.dataGetSave !== null) {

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
    @include('partials.custom.rondin-manager.assets.js-manager')

@endsection


@section('content')
    <input
        type="hidden"
        id="save-score-save-data"
        value="{{ route('rondin.score.saveData',app()->getLocale()) }}"
    >
    <div class="manager-crud-plugin">


        @include('partials.custom.rondin-manager.html-manager')
    </div>
    <div class="manager-registers-plugin">

    </div>
@endsection


@section('aside-manager')

@endsection
