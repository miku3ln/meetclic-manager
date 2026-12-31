<script
    id="yapita-earn-discovery-js"
    data-module="home"
    data-component="earn-discovery"
>

    var YapitaEarnDiscovery = {

        context: null,

        request: null,

        layer: null,

        $root: null,

        $list: null,

        rows: new Map(),

        cards: new Map(),

        markers: new Map(),

        businesses: new Map(),
        selectedBusinessKey: null,
        selectionSequence: 0,
        selectors: {

            aside: '#yapita-explore-aside',

            body: '#yapita-explore-aside-body',

            root: '#yapita-earn-results',

            list: '#yapita-earn-list',

            endpoint:
                '#action-manager-business-gamification-home'

        },

        state: {

            current: 0,

            nextPage: 1,

            total: null,

            hasMore: true,

            loading: false,

            error: null

        },

        // ==========================================
        // INITIALIZATION
        // ==========================================

        init: function () {

            var self = this;

            YapitaTaskCard.init({

                publicAsset: @json(asset('public')),

              //  selector: this.selectors.root
                selector: '.yapita-earn-results'
            });

            $(this.selectors.body)

                .off('.yapitaEarn')

                .on('scroll.yapitaEarn', function () {

                    self.checkMore();

                });

            $(document)

                .off('.yapitaEarn')

                .on(

                    'shown.bs.offcanvas.yapitaEarn',

                    this.selectors.aside,

                    function () {

                        self.checkMore();

                    }

                )

                .on(

                    'click.yapitaEarn',

                    '[data-yapita-earn-retry]',

                    function () {

                        self.state.error = null;

                        self.loadNext();

                    }

                );



// ==========================================
// CONTROL DEL ASIDE DE TAREAS AGRUPADAS
// ==========================================

            $('#yapita-earn-business-aside')

                .off('.yapitaEarnBusiness')

                .on(
                    'hide.bs.offcanvas.yapitaEarnBusiness',
                    function () {

                        self.selectedBusinessKey = null;

                    }
                )

                .on(
                    'hidden.bs.offcanvas.yapitaEarnBusiness',
                    function () {

                        if (self.selectedBusinessKey === null) {

                            $('#yapita-earn-business-info').empty();

                            $('#yapita-earn-business-list').empty();

                        }

                    }
                );

// ==========================================
// CERRAR DETALLE AL VOLVER AL ASIDE GENERAL
// ==========================================

            $('#yapita-explore-aside')

                .off('.yapitaEarnBusiness')

                .on(
                    'show.bs.offcanvas.yapitaEarnBusiness',
                    function () {

                        self.closeBusinessDetails();

                    }
                );


            return this;

        },

        closeBusinessDetails: function () {

            this.selectionSequence++;

            this.selectedBusinessKey = null;

            $('#yapita-explore-aside')
                .off('.yapitaEarnBusinessOpen');

            $('#yapita-earn-business-aside')
                .off('.yapitaEarnBusinessOpen');
            this.selectedBusinessKey = null;

            $('#yapita-explore-aside')
                .off('.yapitaEarnBusinessOpen');

            var element = document.getElementById(
                'yapita-earn-business-aside'
            );

            if (!element) {

                return;

            }

            var instance = bootstrap.Offcanvas.getInstance(
                element
            );

            if (!instance) {

                return;

            }

            var $aside = $(element);

            $aside.off('shown.bs.offcanvas.yapitaEarnClose');

            if ($aside.hasClass('showing')) {

                $aside.one(
                    'shown.bs.offcanvas.yapitaEarnClose',
                    function () {

                        instance.hide();

                    }
                );

            } else {

                instance.hide();

            }

        },
        // ==========================================
        // VALIDATE ACTIVE MODE
        // ==========================================

        isCurrent: function () {

            return Boolean(

                this.context &&

                this.context.isCurrent() &&

                YapitaExplore.state.activeMode === 'earn'

            );

        },

        isAsideActive: function () {

            return (

                YapitaExplore.state.activeMode === 'earn' &&

                YapitaAside.openedMode === 'earn' &&

                YapitaAside.view === 'mode'

            );

        },

        // ==========================================
        // NEW SEARCH
        // ==========================================

        load: function (context) {

            // Limpiar únicamente al iniciar
            // una nueva búsqueda.

            this.clear();

            this.context = context;

            this.state.nextPage = Number(

                context.config.pagination?.current || 1

            );

            this.layer = L.layerGroup()

                .addTo(context.map);

            return this.loadNext();

        },

        // ==========================================
        // UNIQUE TASK IDENTIFIER
        // ==========================================

        getId: function (row) {

            if (!row || row.id == null) {

                return null;

            }

            var taskId = String(row.id).trim();

            return taskId !== ''

                ? taskId

                : null;

        },

        // ==========================================
        // BUILD FORM DATA
        // ==========================================

        buildFormData: function () {

            var context = this.context;

            var filters = context.filters || {};

            var formData = new FormData();

            var subcategoryIds =

                filters.subcategoryIds ?? [];

            if (!Array.isArray(subcategoryIds)) {

                subcategoryIds = String(subcategoryIds)

                    .split(',');

            }

            subcategoryIds = [...new Set(

                subcategoryIds

                    .map(Number)

                    .filter(function (id) {

                        return Number.isInteger(id) && id > 0;

                    })

            )];

            // Si seleccionó una categoría completa,
            // enviar todas sus subcategorías.

            if (

                !subcategoryIds.length &&

                filters.categoryId != null &&

                filters.categoryId !== ''

            ) {

                var categoryField = (

                    context.config.filters || []

                ).find(function (field) {

                    return field.key === 'categoryId';

                });

                var selectedCategory = (

                    categoryField?.options || []

                ).find(function (option) {

                    return String(option.value) ===

                        String(filters.categoryId);

                });

                subcategoryIds = (

                    selectedCategory?.children || []

                )

                    .map(function (option) {

                        return Number(option.value);

                    })

                    .filter(function (id) {

                        return Number.isInteger(id) && id > 0;

                    });

            }

            var radiusKm = Number(

                filters.radiusKm ??

                YapitaExplore.getRadiusKm('earn')

            );

            if (

                !Number.isFinite(radiusKm) ||

                radiusKm <= 0

            ) {

                radiusKm = YapitaExplore.getRadiusKm('earn');

            }

            var check = (

                filters.check === true ||

                filters.check === 1 ||

                filters.check === 'true' ||

                filters.check === '1'

            );

            formData.set(

                'searchPhrase',

                String(context.query || '').trim()

            );

            formData.set(

                'current',

                String(this.state.nextPage)

            );

            formData.set(

                'filters[lat]',

                String(context.latitude)

            );

            formData.set(

                'filters[lng]',

                String(context.longitude)

            );

            formData.set(

                'filters[check]',

                String(check)

            );

            formData.set(

                'filters[distance]',

                String(radiusKm)

            );

            formData.set(

                'filters[country_id]',

                String(

                    filters.country_id ??

                    context.data?.country_id ??

                    ''

                )

            );

            formData.set(

                'filters[subCategoryIdsString]',

                subcategoryIds.join(',')

            );

            return formData;

        },

        // ==========================================
        // INFINITE SCROLL REQUEST
        // ==========================================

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

            var requestedPage = this.state.nextPage;

            var url = $(

                context.config.endpointSelector ||

                this.selectors.endpoint

            ).val();

            if (!url) {

                this.state.error =

                    'Endpoint de misiones no configurado.';

                this.render();

                return false;

            }

            var formData = this.buildFormData();

            this.state.loading = true;

            this.state.error = null;

            this.render();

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

            // ======================================
            // SUCCESS
            // ======================================

            request.done(function (response) {

                if (

                    self.context !== context ||

                    !self.isCurrent()

                ) {

                    return;

                }

                var result = response?.data ?? response;

                var rows = Array.isArray(result)

                    ? result

                    : result?.rows;

                if (!Array.isArray(rows)) {

                    self.state.error =

                        'Respuesta inválida del servidor.';

                    return;

                }

                self.processResponse(

                    rows,

                    requestedPage,

                    result

                );

            });

            // ======================================
            // ERROR
            // ======================================

            request.fail(function (xhr, status) {

                if (

                    status === 'abort' ||

                    self.context !== context ||

                    !self.isCurrent()

                ) {

                    return;

                }

                self.state.error =

                    'No fue posible cargar las misiones.';

            });

            // ======================================
            // COMPLETE
            // ======================================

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

                if (self.state.error) {

                    $(document).trigger(

                        'yapita:earn:error',

                        [{

                            mode: 'earn',

                            current: requestedPage,

                            message: self.state.error

                        }]

                    );

                }

            });

            return request;

        },

        // ==========================================
        // PROCESS RESPONSE
        // ==========================================

        processResponse: function (
            rows,
            requestedPage,
            result
        ) {

            var self = this;

            var added = 0;

            var duplicated = 0;

            // ==========================================
            // PROCESS UNIQUE TASKS
            // ==========================================

            rows.forEach(function (row) {

                var taskId = self.getId(row);

                if (!taskId) {

                    return;

                }

                // VALIDATE GLOBAL TASK

                if (self.rows.has(taskId)) {

                    duplicated++;

                    return;

                }

                // STORE COMPLETE TASK

                self.rows.set(taskId, row);

                added++;

                // ADD OR UPDATE BUSINESS MARKER

                self.addMarker(taskId, row);

            });

            // ==========================================
            // CURRENT PAGE
            // ==========================================

            this.state.current = Number(requestedPage);

            // ==========================================
            // TOTAL BACKEND RECORDS
            // ==========================================

            if (

                result.total != null &&

                Number.isFinite(Number(result.total))

            ) {

                this.state.total = Number(result.total);

            }

            // ==========================================
            // ROW COUNT
            // ==========================================

            var rowCount = Number(

                result.rowCount ??

                this.context?.config?.pagination?.rowCount ??

                10

            );

            if (!Number.isInteger(rowCount) || rowCount <= 0) {

                rowCount = 10;

            }

            // ==========================================
            // PAGINATION VALIDATION
            // ==========================================

            var explicitHasMore =

                typeof result.hasMore === 'boolean'

                    ? result.hasMore

                    : null;

            if (rows.length === 0) {

                this.state.hasMore = false;

            } else if (explicitHasMore !== null) {

                this.state.hasMore = explicitHasMore;

            } else if (this.state.total !== null) {

                this.state.hasMore =

                    this.state.current * rowCount

                    < this.state.total;

            } else {

                this.state.hasMore = rows.length >= rowCount;

            }

            // ==========================================
            // NEXT PAGE
            // ==========================================

            this.state.nextPage =

                this.state.hasMore

                    ? this.state.current + 1

                    : null;

            // ==========================================
            // DEBUG
            // ==========================================

            console.debug('[Yapita Earn] Pagination', {

                current: this.state.current,

                received: rows.length,

                added: added,

                duplicated: duplicated,

                totalTasks: this.rows.size,

                totalBusinesses: this.businesses.size,

                totalMarkers: this.markers.size,

                hasMore: this.state.hasMore,

                nextPage: this.state.nextPage

            });

            // ==========================================
            // PUBLIC EVENT
            // ==========================================

            $(document).trigger(

                'yapita:earn:loaded',

                [{

                    mode: 'earn',

                    current: this.state.current,

                    returned: rows.length,

                    added: added,

                    duplicated: duplicated,

                    loaded: this.rows.size,

                    total: this.state.total,

                    markers: this.markers.size,

                    hasMore: this.state.hasMore,

                    nextPage: this.state.nextPage,

                    rows: rows

                }]

            );

        },

        // ==========================================
        // BUSINESS POSITION
        // ==========================================

        getPosition: function (row) {

            if (

                row.business_lat == null ||

                row.business_lng == null ||

                String(row.business_lat).trim() === '' ||

                String(row.business_lng).trim() === ''

            ) {

                return null;

            }

            var lat = Number(row.business_lat);

            var lng = Number(row.business_lng);

            if (

                !Number.isFinite(lat) ||

                !Number.isFinite(lng) ||

                Math.abs(lat) > 90 ||

                Math.abs(lng) > 180 ||

                (lat === 0 && lng === 0)

            ) {

                return null;

            }

            return [lat, lng];

        },

        // ==========================================
        // MARKER ICON
        // ==========================================

        getIcon: function (total) {

            return L.divIcon({

                className: 'yapita-earn-marker-wrapper',

                iconSize: [40, 46],

                iconAnchor: [20, 43],

                html: `

                    <div class="yapita-earn-marker">

                        <i class="bi bi-coin"
                           aria-hidden="true"></i>

                        <span class="yapita-earn-marker__count">

                            ${Number(total)}

                        </span>

                    </div>

                `

            });

        },
        renderBusinessDetails: function () {

            var self = this;

            var group = this.businesses.get(
                this.selectedBusinessKey
            );

            if (!group) {

                return;

            }

            // ==========================================
            // INFORMACIÓN
            // ==========================================

            var business = group.business;

            var $info = $('#yapita-earn-business-info');

            var $list = $('#yapita-earn-business-list');

            var $body = $('#yapita-earn-business-body');

            var scrollTop = $body.scrollTop();

            $info.empty();

            $list.empty();

            // ==========================================
            // HEADER DE LA EMPRESA
            // ==========================================

            var $heading = $('<div>', {

                class: 'yapita-earn-business__heading'

            }).appendTo($info);

            $('<div>', {

                class: 'yapita-earn-business__icon'

            }).append(

                $('<i>', {

                    class: 'bi bi-shop',

                    'aria-hidden': 'true'

                })

            ).appendTo($heading);

            var $information = $('<div>').appendTo($heading);

            $('<h3>', {

                class: 'yapita-earn-business__name',

                text: business.name || 'Negocio aliado'

            }).appendTo($information);

            $('<div>', {

                class: 'yapita-earn-business__category',

                text: [

                    business.category,

                    business.city

                ].filter(Boolean).join(' · ')

            }).appendTo($information);

            // ==========================================
            // DIRECCIÓN
            // ==========================================

            var address = [

                business.streetOne,

                business.streetTwo

            ].filter(Boolean).join(' y ');

            if (address) {

                $('<div>', {

                    class: 'yapita-earn-business__address'

                }).append(

                    $('<i>', {

                        class: 'bi bi-geo-alt',

                        'aria-hidden': 'true'

                    }),

                    $('<span>', {

                        text: address

                    })

                ).appendTo($info);

            }

            // ==========================================
            // TOTAL DE TAREAS DEL GRUPO
            // ==========================================

            $('<div>', {

                class: 'yapita-earn-business__count'

            }).append(

                $('<i>', {

                    class: 'bi bi-coin',

                    'aria-hidden': 'true'

                }),

                $('<span>', {

                    text: YapitaEarnI18n.format(
                        group.tasks.size === 1
                            ? @json(__('frontend.yapita.earn.results.available_one'))
                            : @json(__('frontend.yapita.earn.results.available_many')),
                        {
                            count: group.tasks.size
                        }
                    )

                })

            ).appendTo($info);

            // ==========================================
            // MOSTRAR SOLO LAS TAREAS AGRUPADAS
            // ==========================================

            group.tasks.forEach(function (taskId) {

                var row = self.rows.get(taskId);

                if (!row) {

                    return;

                }

                var $card = $(YapitaTaskCard.render(row));

                // ======================================
                // EVITAR IDS HTML DUPLICADOS
                // ======================================

                $card.find('[id]')
                    .addBack('[id]')
                    .each(function () {

                        this.id = 'earn-detail-' + this.id;

                    });

                $card.find('[aria-controls], [data-yapita-details]')
                    .each(function () {

                        var $element = $(this);

                        ['aria-controls', 'data-yapita-details']
                            .forEach(function (attribute) {

                                var value = $element.attr(attribute);

                                if (value) {

                                    $element.attr(
                                        attribute,
                                        'earn-detail-' + value
                                    );

                                }

                            });

                    });

                $list.append($card);

            });

            $body.scrollTop(scrollTop);

        },
        // ==========================================
        // ADD BUSINESS MARKER
        // ==========================================

            addMarker: function (taskId, row) {

                var self = this;

                // ==========================================
                // VALIDATE IDENTIFIERS
                // ==========================================

                if (!row || row.business_id == null || taskId == null) {

                    return;

                }

                var businessId = String(row.business_id).trim();

                taskId = String(taskId).trim();

                if (!businessId || !taskId) {

                    return;

                }

                // ==========================================
                // GET BUSINESS GROUP
                // ==========================================

                var group = this.businesses.get(businessId);

                // ==========================================
                // CREATE BUSINESS GROUP
                // ==========================================

                if (!group) {

                    group = {

                        key: businessId,

                        id: businessId,

                        businessId: businessId,

                        name: row.business_name,

                        business: {

                            id: businessId,

                            name: row.business_name,

                            category: row.business_subcategories_name,

                            streetOne: row.business_street_one,

                            streetTwo: row.business_street_two,

                            city: row.cities_name,

                            province: row.provinces_name

                        },

                        tasks: new Set()

                    };

                    this.businesses.set(businessId, group);

                }

                // ==========================================
                // VALIDATE DUPLICATED TASK
                // ==========================================

                if (group.tasks.has(taskId)) {

                    return;

                }

                // ==========================================
                // ADD UNIQUE TASK
                // ==========================================

                group.tasks.add(taskId);

                // ==========================================
                // UPDATE EXISTING BUSINESS MARKER
                // ==========================================

                if (this.markers.has(businessId)) {

                    var existingMarker = this.markers.get(
                        businessId
                    );

                    existingMarker.setIcon(

                        this.getIcon(group.tasks.size)

                    );

                    return;

                }

                // ==========================================
                // VALIDATE GEOGRAPHICAL POSITION
                // ==========================================

                var position = this.getPosition(row);

                if (!position || !this.layer) {

                    return;

                }

                // ==========================================
                // CREATE BUSINESS MARKER
                // ==========================================

                var marker = L.marker(position, {

                    icon: this.getIcon(group.tasks.size),

                    title: row.business_name || ''

                });

                // ==========================================
                // SELECT BUSINESS
                // ==========================================

                marker.on('click', function () {

                    if (!self.isCurrent()) {

                        return;

                    }

                    self.selectBusiness(businessId);

                });

                // ==========================================
                // STORE MARKER
                // ==========================================

                marker.addTo(this.layer);

                this.markers.set(businessId, marker);

            },

        // ==========================================
        // SELECT BUSINESS ON MAP
        // ==========================================
        selectBusiness: function (businessId) {

            if (!this.isCurrent()) {

                return;

            }

            var self = this;

            businessId = String(businessId);

            // ==========================================
            // GET BUSINESS AND MARKER
            // ==========================================

            var group = this.businesses.get(businessId);

            var marker = this.markers.get(businessId);

            if (!group || !marker) {

                return;

            }

            // ==========================================
            // VALIDATE SELECTION
            // ==========================================

            var context = this.context;

            var selectionId = ++this.selectionSequence;

            var map = context.map;

            var position = marker.getLatLng();

            var zoom = Math.min(

                Math.max(map.getZoom(), 17),

                map.getMaxZoom()

            );

            // ==========================================
            // VALIDATE CURRENT SELECTION
            // ==========================================

            var isSelectionCurrent = function () {

                return (

                    self.isCurrent() &&

                    self.context === context &&

                    self.selectionSequence === selectionId

                );

            };

            // ==========================================
            // GET DETAIL ASIDE
            // ==========================================

            var element = document.getElementById(
                'yapita-earn-business-aside'
            );

            if (!element) {

                console.warn(
                    '[Yapita Earn] Aside de detalle no encontrado.'
                );

                return;

            }

            var instance = bootstrap.Offcanvas.getOrCreateInstance(
                element,
                {
                    backdrop: false,
                    scroll: true
                }
            );

            // ==========================================
            // OPEN BUSINESS DETAILS
            // ==========================================

            var openDetails = function () {

                if (!isSelectionCurrent()) {

                    return;

                }

                // Verificar que el mapa terminó de
                // desplazarse hacia el marker seleccionado.

                if (

                    map.getCenter().distanceTo(position) > 2 ||

                    Math.abs(map.getZoom() - zoom) > 0.01

                ) {

                    return;

                }

                self.selectedBusinessKey = businessId;

                // Renderizar solamente las tareas de
                // la empresa seleccionada.

                self.renderBusinessDetails();

                $('#yapita-earn-business-body').scrollTop(0);

                instance.show();

                // ======================================
                // PUBLIC EVENT
                // ======================================

                $(document).trigger(

                    'yapita:earn:business:selected',

                    [{

                        businessId: businessId,

                        business: group.business,

                        total: group.tasks.size,

                        latitude: position.lat,

                        longitude: position.lng,

                        tasks: Array.from(group.tasks),

                        rows: Array.from(group.tasks)

                            .map(function (taskId) {

                                return self.rows.get(taskId);

                            })

                            .filter(Boolean)

                    }]

                );

            };

            // ==========================================
            // CENTER MAP
            // ==========================================

            var focusMarker = function () {

                if (!isSelectionCurrent()) {

                    return;

                }

                // Detener animaciones anteriores.

                map.stop();

                // Limpiar una búsqueda geográfica pendiente.
                // No ejecutar una nueva búsqueda.

                clearPendingMapSearch();

                // ======================================
                // MAP ALREADY CENTERED
                // ======================================

                if (

                    map.getCenter().distanceTo(position) <= 2 &&

                    Math.abs(map.getZoom() - zoom) <= 0.01

                ) {

                    openDetails();

                    return;

                }

                // ======================================
                // WAIT FOR MAP ANIMATION
                // ======================================

                map.once('moveend', function () {

                    openDetails();

                });

                // ======================================
                // FLY TO BUSINESS
                // ======================================

                map.flyTo(

                    position,

                    zoom,

                    {

                        animate: true,

                        duration: 0.6

                    }

                );

            };

            // ==========================================
            // WAIT FOR ASIDE TO CLOSE
            // ==========================================

            var closeAside = function ($aside, close, callback) {

                $aside.off('.yapitaEarnBusinessOpen');

                if ($aside.hasClass('hiding')) {

                    $aside.one(
                        'hidden.bs.offcanvas.yapitaEarnBusinessOpen',
                        callback
                    );

                } else if ($aside.hasClass('showing')) {

                    $aside.one(
                        'shown.bs.offcanvas.yapitaEarnBusinessOpen',
                        function () {

                            $aside.one(
                                'hidden.bs.offcanvas.yapitaEarnBusinessOpen',
                                callback
                            );

                            close();

                        }
                    );

                } else if ($aside.hasClass('show')) {

                    $aside.one(
                        'hidden.bs.offcanvas.yapitaEarnBusinessOpen',
                        callback
                    );

                    close();

                } else {

                    callback();

                }

            };

            // ==========================================
            // CLOSE PREVIOUS DETAIL
            // ==========================================

            closeAside(

                $(element),

                function () {

                    instance.hide();

                },

                function () {

                    if (!isSelectionCurrent()) {

                        return;

                    }

                    // ==================================
                    // CLOSE GENERAL ASIDE
                    // ==================================

                    closeAside(

                        $('#yapita-explore-aside'),

                        function () {

                            YapitaAside.close();

                        },

                        focusMarker

                    );

                }

            );

        },


        // ==========================================
        // CREATE ASIDE CONTENT
        // ==========================================

        ensureResults: function () {

            var $body = $(this.selectors.body);

            if (

                this.$root &&

                this.$root.parent()[0] === $body[0]

            ) {

                return;

            }

            this.cards.clear();

            $body.empty();

            this.$root = $(

                '<section>', {

                    id: 'yapita-earn-results',

                    class: 'yapita-earn-results'

                }

            ).appendTo($body);

            $('<div>', {

                class: 'yapita-earn-results__count',

                'data-role': 'total',

                'aria-live': 'polite'

            }).appendTo(this.$root);

            this.$list = $('<div>', {

                id: 'yapita-earn-list',

                class: 'yapita-earn-results__list'

            }).appendTo(this.$root);

            $('<div>', {

                class: 'yapita-earn-results__status',

                'data-role': 'status',

                'aria-live': 'polite'

            }).appendTo(this.$root);

        },

// ==========================================
// RENDER EARN RESULTS
// ==========================================

        render: function () {

            // ======================================
            // RENDER SELECTED BUSINESS
            // ======================================

            if (this.selectedBusinessKey !== null) {

                this.renderBusinessDetails();

                return;

            }

            // ======================================
            // VALIDATE ACTIVE ASIDE
            // ======================================

            if (!this.isAsideActive()) {

                return;

            }

            const self = this;

            this.ensureResults();

            // ======================================
            // UPDATE RESULTS SUMMARY
            // ======================================

            YapitaResultsSummary.render(

                this.$root.find('[data-role="total"]'),

                {

                    mode: 'earn',

                    total: this.state.total,

                    loaded: this.rows.size,

                    loading: this.state.loading,

                    hasMore: this.state.hasMore,

                    error: this.state.error,

                    ready: Boolean(this.context)

                }

            );

            // ======================================
            // APPEND NEW TASK CARDS
            // ======================================

            this.rows.forEach(function (row, id) {

                // Evitar duplicar tarjetas existentes.

                if (self.cards.has(id)) {

                    return;

                }

                // ==================================
                // CREATE TASK CARD
                // ==================================

                const $card = $(

                    YapitaTaskCard.render(row)

                );

                // ==================================
                // APPEND CARD
                // ==================================

                self.$list.append($card);

                // ==================================
                // STORE CARD REFERENCE
                // ==================================

                self.cards.set(id, $card);

            });

            // ======================================
            // RENDER ERROR STATUS
            // ======================================

            this.renderStatus();

            // ======================================
            // CHECK NEXT PAGE
            // ======================================

            requestAnimationFrame(function () {

                self.checkMore();

            });

        },
        // ==========================================
        // RESULTS STATUS
        // ==========================================

        renderStatus: function () {

            var $status = this.$root

                .find('[data-role="status"]')

                .empty();

            if (this.state.loading) {

                $('<span>', {

                    class: 'spinner-border spinner-border-sm',

                    'aria-hidden': 'true'

                }).appendTo($status);

                $('<span>', {

                    text:  @json(__('frontend.yapita.earn.results.loading'))

                }).appendTo($status);

                return;

            }

            if (this.state.error) {

                $('<span>', {

                    text: this.state.error

                }).appendTo($status);

                $('<button>', {

                    type: 'button',

                    class: 'yapita-earn-results__retry',

                    'data-yapita-earn-retry': '',

                    text:@json(__('frontend.yapita.results.retry'))

                }).appendTo($status);

                return;

            }

            if (!this.context) {

                $status.text(@json(__('frontend.yapita.earn.results.preparing')));

                return;

            }

            if (!this.rows.size && !this.state.hasMore) {

                $status.text(

                    @json(__('frontend.yapita.earn.results.empty'))

                );

                return;

            }

            if (!this.state.hasMore) {
                $status.text(
                    YapitaEarnI18n.format(
                        @json(__('frontend.yapita.earn.results.finished')),
                        {
                            count: this.rows.size
                        }
                    )
                );

            }

        },

        // ==========================================
        // CHECK INFINITE SCROLL
        // ==========================================

        checkMore: function () {

            if (this.selectedBusinessKey !== null) {

                return;

            }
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

            if (

                !element ||

                element.clientHeight === 0

            ) {

                return;

            }

            var remaining =

                element.scrollHeight -

                element.scrollTop -

                element.clientHeight;

            if (remaining <= 160) {

                YapitaExploreIntegration.loadNext('earn');

            }

        },

        // ==========================================
        // CLEAR DISCOVERY
        // ==========================================

        clear: function () {

            this.closeBusinessDetails();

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

            this.cards.clear();

            this.markers.clear();

            this.businesses.clear();

            if (this.$root) {

                this.$root.remove();

            }

            this.$root = null;

            this.$list = null;

            this.state = {

                current: 0,

                nextPage: 1,

                total: null,

                hasMore: true,

                loading: false,

                error: null

            };

        }

    };

</script>
