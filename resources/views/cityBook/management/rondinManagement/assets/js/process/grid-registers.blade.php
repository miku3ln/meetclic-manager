<script>
    class RondinScoreCard {

        // ==========================================
        // COMPONENT CONFIGURATION
        // ==========================================

        static getConfig() {

            return {

                status: {

                    DRAFT: {
                        label: 'Borrador',
                        icon: 'bi-pencil-square',
                        className: 'rondin-score-card__badge--draft'
                    },

                    PUBLISHED: {
                        label: 'Publicado',
                        icon: 'bi-check-circle',
                        className: 'rondin-score-card__badge--published'
                    },

                    INACTIVE: {
                        label: 'Inactivo',
                        icon: 'bi-slash-circle',
                        className: 'rondin-score-card__badge--inactive'
                    }

                },

                visibility: {

                    PUBLIC: {
                        label: 'Pública',
                        icon: 'bi-globe2'
                    },

                    PRIVATE: {
                        label: 'Privada',
                        icon: 'bi-lock'
                    },

                    UNLISTED: {
                        label: 'No listada',
                        icon: 'bi-link-45deg'
                    }

                }

            };

        }

        // ==========================================
        // HTML SECURITY
        // ==========================================

        static escapeHtml(value) {

            return String(value ?? '').replace(
                /[&<>"']/g,
                character => ({

                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'

                })[character]
            );

        }

        // ==========================================
        // DATE FORMATTER
        // ==========================================

        static formatDate(value) {

            if (!value) {
                return 'Sin fecha';
            }

            const date = String(value)
                .substring(0, 10)
                .split('-');

            if (date.length !== 3) {
                return 'Sin fecha';
            }

            return `${date[2]}/${date[1]}/${date[0]}`;

        }

        // ==========================================
        // IMAGE URL
        // ==========================================

        static getImageUrl(source, publicAsset = '') {

            if (!source) {
                return null;
            }

            try {

                const base = new URL(
                    publicAsset || './',
                    document.baseURI
                );

                const url = new URL(source, base);

                if (!['http:', 'https:'].includes(url.protocol)) {
                    return null;
                }

                return url.href;

            } catch (error) {

                return null;

            }

        }

        // ==========================================
        // COMPONENT: STATUS BADGE
        // ==========================================

        static buildStatus(row) {

            const config = this.getConfig();

            const status = config.status[row.status] || {

                label: 'Sin estado',
                icon: 'bi-question-circle',
                className: 'rondin-score-card__badge--inactive'

            };

            return `
            <span class="
                rondin-score-card__badge
                ${status.className}
            ">

                <i class="bi ${status.icon}"></i>

                ${status.label}

            </span>
        `;

        }

        // ==========================================
        // COMPONENT: VISIBILITY
        // ==========================================

        static buildVisibility(row) {

            const config = this.getConfig();

            const visibility = config.visibility[row.visibility] || {

                label: 'Sin definir',
                icon: 'bi-question-circle'

            };

            return `
            <span
                class="rondin-score-card__visibility"
                title="${visibility.label}"
            >

                <i class="bi ${visibility.icon}"></i>

                <span>${visibility.label}</span>

            </span>
        `;

        }

        // ==========================================
        // COMPONENT: INSTRUMENT PREVIEW
        // ==========================================

        static buildInstrument(row, params = {}) {

            const escape = this.escapeHtml;

            const totalCells = Math.max(
                1,
                Math.min(48, Number(row.total_cells) || 24)
            );

            const cellsPerGroup = Math.max(
                1,
                Number(row.cells_per_group) || 3
            );

            const tuning = escape(
                row.tuning_key || '—'
            );

            const imageUrl = this.getImageUrl(
                params.instrumentImageUrl,
                params.publicAsset
            );

            const cells = [];

            for (let index = 0; index < totalCells; index++) {

                const groupClass = index % cellsPerGroup === 0
                    ? 'rondin-score-card__instrument-cell--group'
                    : '';

                cells.push(`
                <div class="
                    rondin-score-card__instrument-cell
                    ${groupClass}
                ">

                    <span></span>
                    <span></span>

                </div>
            `);

            }

            const brandContent = imageUrl

                ? `
                <img
                    class="rondin-score-card__instrument-logo"
                    src="${escape(imageUrl)}"
                    alt="Rondín"
                    loading="lazy"
                >
            `

                : `
                <span class="rondin-score-card__instrument-brand">
                    RONDÍN STUDIO
                </span>
            `;

            return `
            <div class="rondin-score-card__instrument">

                <div class="rondin-score-card__instrument-body">

                    <div class="rondin-score-card__instrument-header">

                        <span class="rondin-score-card__instrument-tuning">
                            ${tuning}
                        </span>

                        ${brandContent}

                    </div>

                    <div
                        class="rondin-score-card__instrument-grid"
                        style="--instrument-cells: ${totalCells}"
                    >

                        ${cells.join('')}

                    </div>

                </div>

            </div>
        `;

        }

        // ==========================================
        // COMPONENT: COVER
        // ==========================================

        static buildCover(row, params = {}) {

            const imageUrl = this.getImageUrl(
                row.cover_image,
                params.publicAsset
            );

            if (!imageUrl) {
                return this.buildInstrument(row, params);
            }

            return `
            <div class="rondin-score-card__cover">

                <img
                    src="${this.escapeHtml(imageUrl)}"
                    alt="${this.escapeHtml(row.title)}"
                    loading="lazy"
                >

            </div>
        `;

        }

        // ==========================================
        // COMPONENT: METRIC ITEM
        // ==========================================

        static buildMetric(params) {

            const {icon, label, value} = params;

            return `
            <div class="rondin-score-card__metric">

                <i class="bi ${icon}"></i>

                <strong class="rondin-score-card__metric-value">
                    ${this.escapeHtml(value)}
                </strong>

                <span class="rondin-score-card__metric-label">
                    ${this.escapeHtml(label)}
                </span>

            </div>
        `;

        }

        // ==========================================
        // COMPONENT: SCORE METRICS
        // ==========================================

        static buildMetrics(row) {

            const metrics = [

                {
                    icon: 'bi-music-note-beamed',
                    label: 'Tonalidad',
                    value: row.tuning_key || '—'
                },

                {
                    icon: 'bi-grid-3x3-gap',
                    label: 'Celdas',
                    value: row.total_cells ?? '—'
                },

                {
                    icon: 'bi-speedometer2',
                    label: 'BPM',
                    value: row.bpm ?? '—'
                },

                {
                    icon: 'bi-collection',
                    label: 'Agrupación',
                    value: row.cells_per_group ?? '—'
                }

            ];

            return `
            <div class="rondin-score-card__metrics">

                ${metrics.map(
                metric => this.buildMetric(metric)
            ).join('')}

            </div>
        `;

        }

        // ==========================================
        // COMPONENT: SCORE ACTIONS
        // ==========================================

        static buildActions(row) {

            const id = Number(row.id) || 0;

            return `
            <div class="rondin-score-card__actions">

                <button
                    type="button"
                    class="
                        btn
                        rondin-score-card__button
                        rondin-score-card__button--view
                        view-data
                    "
                    data-score-action="view"
                    data-score-id="${id}"
                    title="Ver partitura"
                >

                    <i class="bi bi-eye"></i>

                    <span class='' >  Ver partitura</span>

                </button>

                <button
                    type="button"
                    id="a-menu-${id}"
                    class="
                        btn
                        rondin-score-card__button
                        rondin-score-card__button--edit
                        edit-data
                    "
                    data-score-action="edit"
                    data-score-id="${id}"
                    title="Editar partitura"
                >

                    <i class="bi bi-pencil-square"></i>

                    <span>Editar</span>

                </button>

                <div class="dropdown">

                    <button
                        type="button"
                        class="
                            btn
                            rondin-score-card__button
                            rondin-score-card__button--menu
                        "
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Más opciones"
                    >

                        <i class="bi bi-three-dots-vertical"></i>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>

                            <button
                                type="button"
                                class="dropdown-item"
                                data-score-action="details"
                                data-score-id="${id}"
                            >

                                <i class="bi bi-info-circle"></i>

                                Información

                            </button>

                        </li>

                        <li>

                            <button
                                type="button"
                                class="dropdown-item"
                                data-score-action="visibility"
                                data-score-id="${id}"
                            >

                                <i class="bi bi-shield-lock"></i>

                                Visibilidad

                            </button>

                        </li>

                        <li>

                            <button
                                type="button"
                                class="dropdown-item"
                                data-score-action="status"
                                data-score-id="${id}"
                            >

                                <i class="bi bi-toggles"></i>

                                Cambiar estado

                            </button>

                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>

                            <button
                                type="button"
                                class="dropdown-item text-danger"
                                data-score-action="delete"
                                data-score-id="${id}"
                            >

                                <i class="bi bi-trash3"></i>

                                Eliminar

                            </button>

                        </li>

                    </ul>

                </div>

            </div>
        `;

        }

        // ==========================================
        // COMPONENT: SCORE CARD
        // ==========================================

        static render(row, params = {}) {

            const escape = this.escapeHtml;

            const id = Number(row.id) || 0;

            const description = row.description

                ? `
                <p class="rondin-score-card__description">
                    ${escape(row.description)}
                </p>
            `

                : '';

            return `
            <article
                class="rondin-score-card"
                data-score-id="${id}"
            >

                <!-- COMPONENT: HEADER -->

                <header class="rondin-score-card__header">

                    <span class="rondin-score-card__reference">

                        PARTITURA #${id}

                    </span>

                    <div class="rondin-score-card__indicators">

                        ${this.buildStatus(row)}

                        ${this.buildVisibility(row)}

                    </div>

                </header>

                <!-- COMPONENT: COVER -->

                ${this.buildCover(row, params)}

                <!-- COMPONENT: SCORE INFORMATION -->

                <div class="rondin-score-card__body">

                    <h2 class="rondin-score-card__title">

                        ${escape(row.title || 'Sin título')}

                    </h2>

                    <div class="rondin-score-card__author">

                        <i class="bi bi-person"></i>

                        ${escape(row.author || 'Autor no definido')}

                    </div>

                    <div class="rondin-score-card__instrument-name">

                        ${escape(row.instrument_name || '')}

                        ·

                        ${escape(row.tuning_name || '')}

                    </div>

                    ${description}

                    ${this.buildMetrics(row)}

                </div>

                <!-- COMPONENT: METADATA -->

                <div class="rondin-score-card__metadata">

                    <span title="Fecha de actualización">

                        <i class="bi bi-calendar3"></i>

                        ${this.formatDate(
                row.updated_at || row.created_at
            )}

                    </span>

                    <span title="Versión de la partitura">

                        <i class="bi bi-clock-history"></i>

                        Revisión ${escape(row.revision ?? 1)}

                    </span>

                </div>

                <!-- COMPONENT: ACTIONS -->

                <footer class="rondin-score-card__footer">

                    ${this.buildActions(row)}

                </footer>

            </article>
        `;

        }

    }
</script>

<script>
    var configIcons = null;

    function toReadingNatural(text) {
        if (text == null) return text;
        let s = String(text).trim();
        if (!s) return s;

        // Normaliza ligaduras IPA: t͡ʃ / t͜ʃ / tʃ
        s = s.replace(/t[͜͡]?ʃ/g, "ch");
        s = s.replace(/d[͜͡]?ʒ/g, "zh");
        s = s.replace(/t[͜͡]?s/g, "ts");

        // Consonantes IPA -> lectura
        s = s.replace(/ʃ/g, "sh")
            .replace(/ʒ/g, "zh")
            .replace(/ɲ/g, "ñ")
            .replace(/ʎ/g, "ll")
            .replace(/j/g, "y")
            .replace(/w/g, "w");

        // ŋ contextual:
        // - antes de k/g/q => "ng"
        // - antes de d/t => "n" (para que taŋda => tanda)
        // - caso general => "n"
        s = s.replace(/ŋ(?=[kgq])/g, "ng");
        s = s.replace(/ŋ(?=[dt])/g, "n");
        s = s.replace(/ŋ/g, "n");

        // Vocales raras IPA -> vocal simple
        s = s.replace(/ɐ/g, "a")
            .replace(/ə/g, "a");

        // Quitar diacríticos combinantes y marcas IPA
        s = s.replace(/[\u0300-\u036f]/g, "");
        s = s.replace(/[ˈˌːʰˑʲ]/g, "");
        s = s.replace(/[\[\]]/g, "");
        s = s.replace(/\s+/g, " ").trim();

        return s;
    }

    function getValueConvert(params) {
        const r1 = serviceConverLanguage.generate(params);
        r1.reading_natural = toReadingNatural(r1.ipa_contextual);
        return r1;
    }

    var ICON_CONFIG = {
        "bs5": {
            ICON_BASE: "bi ",
            ICON_AUDIO_PLAY: " bi-volume-up",
            ICON_DROPDOWN_OPEN: "bi-chevron-down",
            ICON_DROPDOWN_CLOSE: "bi-chevron-up",
            ICON_CONTENT_BOOK: "bi-book",
            ICON_INFO: "bi-info-circle",
            ICON_COMMENT: "bi-chat-dots",
            ICON_CHEVRON_UP: "bi-chevron-up",
            ICON_CHEVRON_DOWN: "bi-chevron-down",

        },
        "bs": {
            ICON_BASE: "glyphicon ",
            ICON_AUDIO_PLAY: "  glyphicon-volume-up",
            ICON_DROPDOWN_OPEN: "glyphicon-volume-up",
            ICON_DROPDOWN_CLOSE: "glyphicon-volume-down",
            ICON_CONTENT_BOOK: "glyphicon-book",
            ICON_INFO: "glyphicon-info-sign",
            ICON_COMMENT: "glyphicon-comment",
            ICON_CHEVRON_UP: "glyphicon-chevron-up",
            ICON_CHEVRON_DOWN: "glyphicon-chevron-down",

        }


    };

    function formattersGridRondinScore(params = {}) {

        const {

            $scope,

            typeBS = 'bs5',

            publicAsset = '',

            instrumentImageUrl = ''

        } = params;

        return {

            'description': function (column, row) {

                return RondinScoreCard.render(row, {

                    publicAsset: publicAsset,

                    instrumentImageUrl: instrumentImageUrl

                });

            }

        };

    }
</script>
<script id="grid-registers-script">


    function buildDocumentsRequireTable(rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
            return '<p class="text-muted">Sin registros</p>';
        }

        var tbody = rows.map(r => `
<span class="badge badge--size-large badge--bee-points">(${r.code})${r.name}</span>`).join('');

        return `${tbody}
  `;
    }

    Vue.component('grid-registers-component', {
        components: {},
        template: '#grid-registers-template',
        directives: {
            'init-grid-filters': {
                inserted: function (el, binding, vnode, vm, arg) {
                    var paramsInput = binding.value;
                    paramsInput.initMethod({
                        objSelector: el
                    });


                },
            },
        },
        props: {
            params: {
                type: Object,
            }
        },
        created: function () {
            var vmCurrent = this;
            this.configParams = this.params;
            this.$root.$on("grid-registers", function (emitValue) {
                console.log("grid-registers", emitValue)
                vmCurrent._managerTypes(emitValue);
            });
            this.sendDataParent({action: 'created', child: this.nameComponent});


        },
        beforeMount: function () {
            this.configParams = this.params;
            console.log("beforeMount", this.configParams)
            this.sendDataParent({action: 'beforeMount', child: this.nameComponent});

        },
        mounted: function () {
            componentThisEventsTrailsProject = this;
            this.initCurrentComponent();

            this.sendDataParent({action: 'mounted', child: this.nameComponent});
        },
        computed: {},

        data: function () {

            var dataManager = {

                business_id: null,
                /*  ----MANAGER ENTITY---*/
                configModelEntity: {
                    "buttonsManagements": [


                        {
                            "title": "Editar Embarcacion",
                            "data-placement": "top",
                            "i-class": "fa fa-pencil",
                            "managerType": "managementUpdateVessel",
                            "isUrl": false,

                        },
                        {
                            "title": "Agregar Responsables",
                            "data-placement": "top",
                            "i-class": "fa fa-anchor",
                            "managerType": "maritimeVesselResponsibles",
                            "isUrl": false,

                        },
                    ]
                },
                managerMenuConfig: {
                    view: false,
                    menuCurrent: [],
                    rowId: null
                },
                configParams: {},
                labelsConfig: {buttons: {'create': 'Crear', 'update': 'Actualizar'}},
                processName: "Registro Acción.",
//Grid config
                gridConfig: {
                    selectorCurrent: "#grid-registers-grid",
                    url: $("#action-management-admin").val()
                },
                submitStatus: "no",
                showManager: false,
                managerType: null,
                search: {
                    needle: ''
                },
                loadPage: false,
                configModalManagementFormEvent: {
                    viewAllow: false
                }, configModalManagementFormEventDetails: {
                    viewAllow: false,


                },
                configMaritimeVesselResponsibles: {
                    viewAllow: false
                },
                managerCurrentBusiness: null,
                nameComponent: 'grid-registers',

            };


            return dataManager;
        },
        methods: {
            ...$methodsFormValid,
            initCurrentComponent: function () {

                this.initGridManager(this);
            },

//EVENTS OF CHILDREN
            _managerTypes: function (emitValues) {
                if (emitValues.type == "rebootGrid") {
                    $(this.gridConfig.selectorCurrent).bootgrid("reload");

                }
                if (emitValues.type == "resetComponent") {
                    this.configModalManagementFormEvent.viewAllow = false;
                    this.configModalManagementFormEventDetails.viewAllow = false;


                }
            },
            /*---EVENTS CHILDREN to Parent COMPONENTS send values to parent----*/
            makeToast: makeToast,
//MANAGER PROCESS
            /*---------GRID--------*/
            _destroyTooltip: _destroyTooltip,
            _resetManagerGrid: _resetManagerGrid,
            _managerMenuGrid: _managerMenuGrid,
            getMenuConfig: function (params) {
                var result = [];
                $.each(this.configModelEntity["buttonsManagements"], function (key, value) {
                    var setPush = {
                        title: value["title"],
                        isUrl: value["isUrl"],
                        url: value["url"],
                        "data-placement": value["data-placement"],
                        icon: value["i-class"],
                        data: value, rowId: params.rowId,
                        managerType: value["managerType"],
                        params: params
                    }
                    result.push(setPush);
                });
                return result;
            },
            _gridManager: _gridManager,
            _managerRowGrid: function (params) {
                var $scope = this;
                var rowCurrent = params.row;

                if (params.managerType == "managementUpdate") {

                    this.configModalManagementFormEvent.data={
                        ...rowCurrent
                    }
                    this.configModalManagementFormEvent.viewAllow = true;
                    this.sendDataParent({
                        action: 'managementUpdate',
                        child: this.nameComponent,
                        data: rowCurrent
                    });

                }

            },
            initGridManager: function (vmCurrent) {
                console.log(vmCurrent.configParams)
                var gridName = this.gridConfig.selectorCurrent;
                var urlCurrent = this.gridConfig.url;
                var business_id = -1;
                var paramsFilters = {};
                var $scope = this;
                var overWritePost = function (request) {
                    var paramsFilters = $scope.getTypeDictionary();
                    var result = {filters: paramsFilters};
                    return result;
                };
                var formattersCurrent = formattersGridRondinScore({$scope: $scope, typeBS: "bs"});

                let gridInit = $(gridName);
                gridInit.bootgrid({
                    ajaxSettings: {
                        method: "POST"
                    },
                    ajax: true,
                    post: overWritePost,
                    url: urlCurrent,
                    labels: $labelsGridConfigDefault,
                    css: getCSSCurrentBootGrid(),
                    formatters: formattersCurrent
                }).on("loaded.rs.jquery.bootgrid", function () {
                    vmCurrent._resetManagerGrid();
                    $(".edit-data").on("click", function () {
                        var dataRowId = $(this).attr("id").split("-")[2];
                        var instance_data_rows = $(gridName).bootgrid("getCurrentRows");
                        var rowData = searchElementJson(instance_data_rows, 'id', dataRowId);
                        vmCurrent._managerRowGrid({
                            row: rowData[0],
                            id: dataRowId,
                            managerType: "managementUpdate"
                        });


                    });
                    $('.btn--manager-sound').off('click');

                    $('.btn--manager-sound').on('click', function () {
                        console.log('--------------------------------------');
                        var audioPlayerId = $(this).attr('audio-player');
                        var selectorCurrent = 'audioPlayer' + audioPlayerId;
                        var audio = document.getElementById(selectorCurrent);
                        managerAudio({audio: audio});
                    });
                    $(".word-card__item--main").on("click", function () {
                        var id = $(this).attr("id");
                        console.log(this, id);
                        var setIcon = configIcons.ICON_CHEVRON_DOWN;
                        var selectorItemsSetClass = "not-view";
                        var selectorItems = "." + id;
                        if ($(this).find("i").hasClass(configIcons.ICON_CHEVRON_DOWN)) {
                            setIcon = configIcons.ICON_CHEVRON_UP;
                            $(selectorItems).removeClass("not-view");
                            $(this).find("i").removeClass(configIcons.ICON_CHEVRON_DOWN);
                            selectorItemsSetClass = "";
                        } else {
                            $(this).find("i").removeClass(configIcons.ICON_CHEVRON_UP);

                        }
                        console.log("aadad");
                        $(this).find("i").addClass(setIcon);
                        $(selectorItems).addClass(selectorItemsSetClass);

                    });

                });
            },
            /*Manager FORMS-AND VIEWS*/
            _viewManager: _viewManager,
//FORM CONFIG
            getViewErrorForm: getViewErrorForm,
            _submitForm: function (e) {
                console.log(e);
            },

            sendDataParent: function (params) {
                this.$emit('_actions-emit', params);
            },
            getTypeDictionary: function () {
                var entity_manager_id = this.configParams.filters.modelFilters.typeDictionary;
                return {
                    entity_manager_id: entity_manager_id
                };
            },
        }
    })
</script>
