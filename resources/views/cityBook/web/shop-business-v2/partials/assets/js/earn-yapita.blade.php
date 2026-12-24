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

                selector: this.selectors.root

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

            return this;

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

            var taskId = row.id;

            var businessId = row.business_id;

            if (

                taskId == null ||

                businessId == null

            ) {

                return null;

            }

            return String(businessId)

                + ':'

                + String(taskId);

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

            // ======================================
            // APPEND NEW TASKS
            // ======================================

            rows.forEach(function (row) {

                var id = self.getId(row);

                if (!id || self.rows.has(id)) {

                    return;

                }

                self.rows.set(id, row);

                added++;

                // Agregar o actualizar el marker
                // de la empresa correspondiente.

                self.addMarker(id, row);

            });

            this.state.current = requestedPage;

            // Si posteriormente la API devuelve total,
            // también será compatible.

            if (

                result.total != null &&

                Number.isFinite(Number(result.total))

            ) {

                this.state.total = Number(result.total);

            }

            var explicitHasMore =

                typeof result.hasMore === 'boolean'

                    ? result.hasMore

                    : null;

            this.state.hasMore = (

                rows.length > 0 &&

                added > 0 &&

                explicitHasMore !== false

            );

            if (

                this.state.total !== null &&

                this.rows.size >= this.state.total

            ) {

                this.state.hasMore = false;

            }

            this.state.nextPage =

                this.state.hasMore

                    ? requestedPage + 1

                    : null;

            // ======================================
            // PUBLIC EVENT
            // ======================================

            $(document).trigger(

                'yapita:earn:loaded',

                [{

                    mode: 'earn',

                    current: requestedPage,

                    returned: rows.length,

                    added: added,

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

        // ==========================================
        // ADD BUSINESS MARKER
        // ==========================================

        addMarker: function (taskId, row) {

            var self = this;

            var businessId = String(row.business_id);

            var group = this.businesses.get(businessId);

            if (!group) {

                group = {

                    id: businessId,

                    name: row.business_name,

                    tasks: new Set()

                };

                this.businesses.set(

                    businessId,

                    group

                );

            }

            group.tasks.add(taskId);

            // Si la empresa ya tiene un marker,
            // solamente actualizar su cantidad.

            if (this.markers.has(businessId)) {

                var existingMarker =

                    this.markers.get(businessId);

                existingMarker.setIcon(

                    this.getIcon(group.tasks.size)

                );

                return;

            }

            var position = this.getPosition(row);

            if (!position || !this.layer) {

                return;

            }

            var marker = L.marker(position, {

                icon: this.getIcon(group.tasks.size),

                title: row.business_name || ''

            });

            marker.on('click', function () {

                if (!self.isCurrent()) {

                    return;

                }

                self.selectBusiness(businessId);

            });

            marker.addTo(this.layer);

            this.markers.set(businessId, marker);

        },

        // ==========================================
        // SELECT BUSINESS ON MAP
        // ==========================================

        selectBusiness: function (businessId) {

            var group = this.businesses.get(

                String(businessId)

            );

            if (!group) {

                return;

            }

            YapitaAside.open('mode');

            this.render();

            var firstTaskId =

                group.tasks.values().next().value;

            var $card = this.cards.get(firstTaskId);

            var $body = $(this.selectors.body);

            this.$list

                ?.find('.yapita-task')

                .removeClass('yapita-task--selected');

            group.tasks.forEach(id => {

                this.cards.get(id)

                    ?.addClass('yapita-task--selected');

            });

            if ($card?.length) {

                var body = $body[0];

                var card = $card[0];

                $body.scrollTop(

                    body.scrollTop +

                    card.getBoundingClientRect().top -

                    body.getBoundingClientRect().top -

                    10

                );

            }

            $(document).trigger(

                'yapita:earn:business:selected',

                [{

                    businessId: businessId,

                    tasks: Array.from(group.tasks)

                }]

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
        // RENDER TASKS
        // ==========================================

        render: function () {

            if (!this.isAsideActive()) {

                return;

            }

            var self = this;

            this.ensureResults();

            var count = this.rows.size;

            var countLabel = count === 1

                ? ' misión descubierta'

                : ' misiones descubiertas';

            var totalText = this.state.total !== null

                ? count + ' de ' + this.state.total + ' misiones'

                : count + countLabel;

            this.$root

                .find('[data-role="total"]')

                .text(totalText);

            // ======================================
            // APPEND CARDS
            // ======================================

            this.rows.forEach(function (row, id) {

                if (self.cards.has(id)) {

                    return;

                }

                // UTILIZAR TU COMPONENTE EXISTENTE

                var $card = $(

                    YapitaTaskCard.render(row)

                );

                self.$list.append($card);

                self.cards.set(id, $card);

            });

            this.renderStatus();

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

                    text: 'Cargando más misiones...'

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

                    text: 'Reintentar'

                }).appendTo($status);

                return;

            }

            if (!this.context) {

                $status.text('Preparando misiones...');

                return;

            }

            if (!this.rows.size && !this.state.hasMore) {

                $status.text(

                    'No encontramos misiones. ' +

                    'Intenta cambiando los filtros.'

                );

                return;

            }

            if (!this.state.hasMore) {

                $status.text(

                    'Has descubierto ' +

                    this.rows.size +

                    ' misiones.'

                );

            }

        },

        // ==========================================
        // CHECK INFINITE SCROLL
        // ==========================================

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

            // Invalidar contexto antes de abortar AJAX.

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
