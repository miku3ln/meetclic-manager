<script id="routes-bottom-sheet">


    const YapitaRoutesBottomSheet = {

        config: null,
        isOpen: false,

        init(options = {}) {

            this.destroyEvents();

            this.config = {
                footer: '#yapita-routes-footer',
                panel: '#yapita-routes-panel',
                backdrop: '#yapita-routes-backdrop',
                onOpen: null,
                onClose: null,
                ...options
            };

            this.$footer = $(this.config.footer);
            this.$panel = $(this.config.panel);
            this.$backdrop = $(this.config.backdrop);

            const ns = '.yapitaRoutesSheet';

            $(document).on(
                `click${ns}`,
                `${this.config.footer} [data-role="open-routes"]`,
                () => this.open()
            );

            $(document).on(
                `click${ns}`,
                `${this.config.panel} [data-role="close-routes"]`,
                () => this.close()
            );

            $(document).on(
                `click${ns}`,
                this.config.backdrop,
                () => this.close()
            );

            $(document).on(`keydown${ns}`, event => {

                if (event.key === 'Escape' && this.isOpen) {
                    this.close();
                }
            });

            this.close(false);

            return this;
        },

        enterRoutesMode() {

            // Visible immediately on selecting "Dónde ir".
            this.showFooter();

            // The full list starts collapsed.
            this.close(false);

            this.setLoading(true);

            return this;
        },

        setLoading(loading) {

            const $count = this.$footer.find(
                '[data-role="footer-routes-count"]'
            );

            if (loading) {
                $count.text('...');
            }

            return this;
        },

        setTotal(total) {

            const count = Math.max(
                0,
                Number(total) || 0
            );

            this.$footer
                .find('[data-role="footer-routes-count"]')
                .text(count);

            return this;
        },

        showFooter() {

            this.$footer.prop('hidden', false);

            return this;
        },

        hideFooter() {

            this.close(false);

            this.$footer.prop('hidden', true);

            return this;
        },

        open() {

            if (
                !this.$footer?.length ||
                this.$footer.prop('hidden')
            ) {
                return this;
            }

            if (this.isOpen) {
                return this;
            }

            this.isOpen = true;

            this.$panel
                .prop('hidden', false)
                .attr('aria-hidden', 'false');

            this.$backdrop.prop('hidden', false);

            this.$footer
                .find('[data-role="open-routes"]')
                .attr('aria-expanded', 'true');

            this.config.onOpen?.();

            return this;
        },

        close(restoreFocus = true) {

            const wasOpen = this.isOpen;

            this.isOpen = false;

            this.$panel
                ?.prop('hidden', true)
                .attr('aria-hidden', 'true');

            this.$backdrop?.prop('hidden', true);

            const $trigger = this.$footer?.find(
                '[data-role="open-routes"]'
            );

            $trigger?.attr('aria-expanded', 'false');

            if (wasOpen) {

                this.config?.onClose?.();

                if (
                    restoreFocus &&
                    this.$footer?.length &&
                    !this.$footer.prop('hidden')
                ) {
                    $trigger.trigger('focus');
                }
            }

            return this;
        },

        destroyEvents() {

            $(document).off('.yapitaRoutesSheet');

            return this;
        },

        destroy() {

            this.destroyEvents();
            this.hideFooter();

            this.config = null;

            return this;
        }
    };

</script>

<script id="routes-panel">

    const YapitaRoutesPanel = {

        config: null,
        $root: null,

        init(options = {}) {

            this.config = {
                selector: '#yapita-routes-panel',
                imageBaseUrl: window.location.origin,
                onSelect: null,
                ...options
            };

            this.$root = $(this.config.selector);

            this.$root
                .off('.yapitaRoutesPanel')
                .on(
                    'click.yapitaRoutesPanel',
                    '[data-role="select-route"]',
                    event => {

                        const id = Number(
                            $(event.currentTarget)
                                .attr('data-route-id')
                        );

                        if (
                            Number.isSafeInteger(id) &&
                            id > 0
                        ) {
                            this.config.onSelect?.(id);
                        }
                    }
                );

            return this;
        },

        show() {
            this.$root.prop('hidden', false);
            return this;
        },

        hide() {
            this.$root.prop('hidden', true);
            return this;
        },



        clear() {

            if (!this.$root?.length) {
                return this;
            }

            // ==========================================
            // CLEAR ROUTE CARDS
            // ==========================================

            this.$root
                .find('[data-role="routes-list"]')
                .empty();

            // ==========================================
            // RESET RESULTS MESSAGE
            // ==========================================

            this.$root
                .find('[data-role="routes-total"]')
                .text('Buscando rutas...');

            // ==========================================
            // RESET EMPTY STATE
            // ==========================================

            this.$root
                .find('[data-role="routes-empty"]')
                .prop('hidden', true)
                .find('p')
                .text('No encontramos rutas con estos filtros.');

            // ==========================================
            // HIDE PAGINATION LOADING
            // ==========================================

            this.setLoadingMore(false);

            // ==========================================
            // RESET SCROLL
            // ==========================================

            this.$root
                .find('[data-role="routes-scroll"]')
                .scrollTop(0);

            return this;
        },



        setLoadingMore(loading = false) {

            this.$root
                .find('[data-role="routes-loading-more"]')
                .prop('hidden', !loading);

            return this;
        },

        getImageUrl(src) {

            const value = String(src || '').trim();

            if (!value || value === 'nothing') {
                return '';
            }

            try {
                const url = new URL(
                    value,
                    this.config.imageBaseUrl
                );

                if (!['http:', 'https:'].includes(url.protocol)) {
                    return '';
                }

                return url.href;

            } catch (error) {
                return '';
            }
        },

        createCard(route) {

            const id = Number(
                route.routes_map_id ?? route.id
            );

            if (!Number.isSafeInteger(id) || id <= 0) {
                return null;
            }

            const name = String(
                route.name || 'Ruta sin nombre'
            );

            const description = String(
                route.description || ''
            );

            const imageUrl = this.getImageUrl(
                route.src
            );

            const $card = $('<article>', {
                class: 'yapita-route-card'
            });

            // IMAGE
            const $media = $('<div>', {
                class: 'yapita-route-card__media'
            });

            if (imageUrl) {

                $('<img>', {
                    class: 'yapita-route-card__image',
                    src: imageUrl,
                    alt: name,
                    loading: 'lazy',
                    decoding: 'async'
                }).appendTo($media);

            } else {

                $('<i>', {
                    class: 'bi bi-signpost-split',
                    'aria-hidden': 'true'
                }).appendTo($media);
            }

            // CONTENT
            const $content = $('<div>', {
                class: 'yapita-route-card__content'
            });

            $('<h4>', {
                class: 'yapita-route-card__title',
                text: name
            }).appendTo($content);

            $('<p>', {
                class: 'yapita-route-card__description',
                text: description
            }).appendTo($content);

            $('<button>', {
                type: 'button',
                class: 'yapita-route-card__action',
                text: 'Explorar ruta',
                'data-role': 'select-route',
                'data-route-id': id
            }).appendTo($content);

            $card.append($media, $content);

            return $card;
        },


        render(result, append = false) {

            const $list = this.$root.find(
                '[data-role="routes-list"]'
            );

            const rows = Array.isArray(result.rows)
                ? result.rows
                : [];

            if (!append) {
                $list.empty();
            }

            // Avoid duplicate cards between pages.
            const existingIds = new Set(
                $list.children('[data-route-id]')
                    .map(function () {
                        return String(
                            $(this).attr('data-route-id')
                        );
                    })
                    .get()
            );

            rows.forEach(route => {

                const id = Number(
                    route.routes_map_id ?? route.id
                );

                if (
                    !Number.isSafeInteger(id) ||
                    id <= 0 ||
                    existingIds.has(String(id))
                ) {
                    return;
                }

                const $card = this.createCard(route);

                if ($card) {

                    $card.attr('data-route-id', id);

                    $list.append($card);

                    existingIds.add(String(id));
                }
            });

            const total = Number(result.total) || 0;

            const shown = $list.children(
                '.yapita-route-card'
            ).length;

            this.$root
                .find('[data-role="routes-total"]')
                .text(
                    `${total} rutas encontradas · Mostrando ${shown}`
                );

            this.$root
                .find('[data-role="routes-empty"]')
                .prop('hidden', total !== 0);

            this.setLoadingMore(false);

            // IMPORTANT:
            // Do not call this.show() here.
            // Only BottomSheet.open() opens the panel.

            return this;
        },

        destroy() {

            this.$root?.off('.yapitaRoutesPanel');

            this.config = null;
            this.$root = null;

            return this;
        }
    };

</script>

<script id="routes-list-manager">

    const YapitaRoutesListManager = {

        config: null,
        observer: null,
        loading: false,
        hasMore: false,
        current: 0,
        total: 0,
        version: 0,
        filters: {},

        resetResults(options = {}) {

            const settings = {
                keepFooter: true,
                keepPanelOpen: true,
                showLoading: true,
                ...options
            };

            // ======================================
            // MAP - CLEAR PREVIOUS ROUTES
            // ======================================

            YapitaRoutesMap.clear();

            // ======================================
            // ASIDE - CLEAR PREVIOUS CARDS
            // ======================================

            YapitaRoutesPanel.clear();

            // ======================================
            // PAGINATION
            // ======================================

            this.current = 0;
            this.total = 0;
            this.hasMore = false;

            // ======================================
            // COUNTERS
            // ======================================

            YapitaRoutesBottomSheet.setTotal(0);

            if (
                typeof yapitaBusinessFilter !== 'undefined' &&
                yapitaBusinessFilter &&
                yapitaBusinessFilter.getFilters()
                    .discoveryMode === 'routes'
            ) {
                yapitaBusinessFilter.setResults(0);
            }

            // ======================================
            // RESET SCROLL
            // ======================================

            const $scroll = $(
                this.config.scrollSelector
            );

            if ($scroll.length) {
                $scroll.scrollTop(0);
            }

            // ======================================
            // FOOTER
            // ======================================

            if (!settings.keepFooter) {

                YapitaRoutesBottomSheet.hideFooter();

            } else {

                YapitaRoutesBottomSheet.showFooter();

                if (!settings.keepPanelOpen) {
                    YapitaRoutesBottomSheet.close(false);
                }
            }

            // ======================================
            // LOADING
            // ======================================

            if (settings.showLoading) {
                YapitaRoutesBottomSheet.setLoading(true);
            }

            return this;
        },

        init(options = {}) {

            this.destroy();

            this.config = {
                scrollSelector:
                    '#yapita-routes-panel [data-role="routes-scroll"]',

                sentinelSelector:
                    '#yapita-routes-panel [data-role="routes-sentinel"]',

                rowCount: 10,

                onLoaded: null,
                onError: null,

                ...options
            };

            const root = document.querySelector(
                this.config.scrollSelector
            );

            const sentinel = document.querySelector(
                this.config.sentinelSelector
            );

            if (root && sentinel) {

                this.observer = new IntersectionObserver(
                    entries => {

                        if (
                            entries.some(entry => entry.isIntersecting) &&
                            YapitaRoutesBottomSheet.isOpen &&
                            this.hasMore &&
                            !this.loading
                        ) {
                            this.loadNext();
                        }
                    },
                    {
                        root,
                        rootMargin: '0px 0px 180px 0px',
                        threshold: 0
                    }
                );

                this.observer.observe(sentinel);
            }

            return this;
        },


        search(filters = {}) {

            // ======================================
            // INVALIDATE PREVIOUS RESPONSES
            // ======================================

            this.version++;

            // Cancel pending request.
            YapitaRoutesRequest.cancel();

            this.loading = false;


            const location =
                YapitaRoutesRequest.config?.getLocation?.() || {};

            const latitude = Number(location.latitude);
            const longitude = Number(location.longitude);

            const validLocation =
                location.latitude != null &&
                location.longitude != null &&
                Number.isFinite(latitude) &&
                Number.isFinite(longitude) &&
                latitude >= -90 &&
                latitude <= 90 &&
                longitude >= -180 &&
                longitude <= 180;

            this.filters = {
                ...filters
            };

// Snapshot of the search area.
// All pagination requests use the same center.
            if (validLocation) {

                this.filters.latitude = latitude;
                this.filters.longitude = longitude;

            } else {

                delete this.filters.latitude;
                delete this.filters.longitude;
            }

            // ======================================
            // RESET PREVIOUS DATA
            // ======================================

            this.resetResults({

                keepFooter: true,

                // If user is already viewing routes,
                // keep the panel open.
                keepPanelOpen: true,

                showLoading: true
            });

            // ======================================
            // START PAGINATION
            // ======================================

            this.current = 0;
            this.total = 0;
            this.hasMore = true;

            // ======================================
            // REQUEST FIRST PAGE
            // ======================================

            return this.loadNext();
        },


        loadNext() {

            if (
                this.loading ||
                !this.hasMore
            ) {
                return null;
            }

            const version = this.version;
            const nextPage = this.current + 1;

            this.loading = true;

            if (nextPage > 1) {
                YapitaRoutesPanel.setLoadingMore(true);
            }

            const request = YapitaRoutesRequest.load(
                {
                    ...this.filters,

                    current: nextPage,

                    rowCount: this.config.rowCount
                },

                result => {

                    if (version !== this.version) {
                        return;
                    }

                    this.current = Number(
                        result.current ?? nextPage
                    );

                    this.total = Number(
                        result.total ?? 0
                    );

                    const rows = Array.isArray(result.rows)
                        ? result.rows
                        : [];

                    const loadedCount = (
                        (this.current - 1) *
                        this.config.rowCount
                    ) + rows.length;

                    this.hasMore =
                        rows.length > 0 &&
                        (
                            typeof result.hasMore === 'boolean'
                                ? result.hasMore
                                : loadedCount < this.total
                        );

                    YapitaRoutesPanel.render(
                        result,
                        nextPage > 1
                    );

                    YapitaRoutesBottomSheet.setTotal(
                        this.total
                    );

                    this.config.onLoaded?.(
                        result,
                        nextPage > 1
                    );
                }
            );

            if (!request) {
                this.loading = false;
                YapitaRoutesPanel.setLoadingMore(false);
                return null;
            }

            request.fail((xhr, status) => {

                if (
                    version !== this.version ||
                    status === 'abort'
                ) {
                    return;
                }

                // Stop automatic pagination after an error.
                this.hasMore = false;

                YapitaRoutesPanel.setLoadingMore(false);

                // Show a useful error message only if
                // this search has no loaded results.
                if (this.current === 0) {
                    YapitaRoutesBottomSheet.setTotal(0);
                    $('#yapita-routes-panel')
                        .find('[data-role="routes-total"]')
                        .text('No se pudieron cargar las rutas.');

                    $('#yapita-routes-panel')
                        .find('[data-role="routes-empty"]')
                        .prop('hidden', false)
                        .find('p')
                        .text(
                            'Ocurrió un error al buscar rutas. ' +
                            'Intenta realizar otra búsqueda.'
                        );
                }

                this.config.onError?.(xhr, status);
            });


            request.always(() => {

                if (version !== this.version) {
                    return;
                }

                this.loading = false;

                YapitaRoutesPanel.setLoadingMore(false);

                // Continue pagination only if the panel
                // is open and the user is near the bottom.
                if (
                    this.hasMore &&
                    YapitaRoutesBottomSheet.isOpen
                ) {

                    requestAnimationFrame(() => {

                        if (
                            version === this.version &&
                            !this.loading
                        ) {
                            this.checkMore();
                        }
                    });
                }
            });


            return request;
        },

        checkMore() {

            const root = document.querySelector(
                this.config?.scrollSelector
            );

            if (
                !root ||
                !YapitaRoutesBottomSheet.isOpen ||
                !this.hasMore ||
                this.loading
            ) {
                return this;
            }

            const remaining =
                root.scrollHeight -
                root.scrollTop -
                root.clientHeight;

            if (remaining <= 180) {
                this.loadNext();
            }

            return this;
        },

        stop() {

            this.version++;

            YapitaRoutesRequest.cancel();

            this.loading = false;
            this.hasMore = false;

            YapitaRoutesPanel.setLoadingMore(false);

            return this;
        },

        destroy() {

            this.observer?.disconnect();

            this.observer = null;

            this.stop();

            this.config = null;

            return this;
        }
    };

</script>


<script id="yapita-routes-map">

    // ==========================================
    // YAPITA - CHASQUI ÑAN
    // ROUTES LEAFLET MAP MANAGER
    // ==========================================

    const YapitaRoutesMap = {


        detailRequest: null,
        config: null,

        map: null,

        markersLayer: null,
        detailsLayer: null,

        markers: new Map(),
        routes: new Map(),

        selectedRouteId: null,
        detailRequestVersion: 0,

        // ======================================
        // INITIALIZATION
        // ======================================
        cancelDetailRequest() {

            this.detailRequestVersion++;

            const request = this.detailRequest;

            this.detailRequest = null;

            request?.abort?.();

            this.selectedRouteId = null;

            return this;
        },
        init(options = {}) {

            this.destroy();

            this.config = {

                // EXISTING LEAFLET INSTANCE
                getMap: () => null,

                // OPTIONAL ROUTE DETAIL PROVIDER

                getRouteDetails:null,


                // MAIN ROUTE MARKER
                markerIcon: 'bi-signpost-split',
                markerColor: '#123a96',
                selectedColor: '#4263eb',

                // DRAWING STYLE
                pathColor: '#4263eb',
                pathWeight: 4,
                pathOpacity: 0.85,
                polygonFillOpacity: 0.15,

                // MAP BEHAVIOR
                markerZoom: 15,
                fitMarkers: true,
                fitSelectedRoute: true,
                fitPadding: [35, 35],

                // EVENTS
                onRouteSelect: null,
                onMarkersRendered: null,
                onDetailsRendered: null,
                onError: null,

                debug: false,

                ...options
            };

            return this;
        },

        // ======================================
        // GET EXISTING LEAFLET MAP
        // ======================================

        getMap() {

            if (!this.config) {
                return null;
            }

            const map = this.config.getMap?.();

            if (
                !map ||
                typeof map.addLayer !== 'function' ||
                typeof map.setView !== 'function'
            ) {
                return null;
            }

            return map;
        },

        // ======================================
        // ENSURE LEAFLET LAYERS
        // ======================================

        ensureLayers() {

            if (typeof L === 'undefined') {
                return false;
            }

            const map = this.getMap();

            if (!map) {

                if (this.config?.debug) {
                    console.warn(
                        '[Yapita Routes Map] Map not ready.'
                    );
                }

                return false;
            }

            // Existing valid layers.
            if (
                this.map === map &&
                this.markersLayer &&
                this.detailsLayer
            ) {
                return true;
            }

            // Remove layers of an old instance.
            this.markersLayer?.remove();
            this.detailsLayer?.remove();

            this.map = map;

            // MAIN ROUTE MARKERS
            this.markersLayer = L.featureGroup()
                .addTo(map);

            // SELECTED ROUTE DRAWINGS
            this.detailsLayer = L.featureGroup()
                .addTo(map);

            this.markers.clear();

            return true;
        },

        // ======================================
        // HELPERS
        // ======================================

        parseJson(value, fallback = {}) {

            if (
                value === null ||
                value === undefined ||
                value === ''
            ) {
                return fallback;
            }

            if (typeof value === 'object') {
                return value;
            }

            try {
                return JSON.parse(value);
            } catch (error) {
                return fallback;
            }
        },

        getRouteId(route) {

            const id = Number(
                route?.routes_map_id ??
                route?.id
            );

            return (
                Number.isSafeInteger(id) &&
                id > 0
            ) ? id : null;
        },

        getCoordinates(value) {

            if (!value) {
                return null;
            }

            // Support [latitude, longitude].
            if (Array.isArray(value)) {

                if (value.length < 2) {
                    return null;
                }

                value = {
                    latitude: value[0],
                    longitude: value[1]
                };
            }

            if (typeof value !== 'object') {
                return null;
            }

            const rawLatitude =
                value.lat ?? value.latitude;

            const rawLongitude =
                value.lng ??
                value.lon ??
                value.longitude;

            if (
                rawLatitude === null ||
                rawLatitude === undefined ||
                rawLatitude === '' ||
                rawLongitude === null ||
                rawLongitude === undefined ||
                rawLongitude === ''
            ) {
                return null;
            }

            const latitude = Number(rawLatitude);
            const longitude = Number(rawLongitude);

            if (
                !Number.isFinite(latitude) ||
                !Number.isFinite(longitude) ||
                latitude < -90 ||
                latitude > 90 ||
                longitude < -180 ||
                longitude > 180
            ) {
                return null;
            }

            return [latitude, longitude];
        },

        // ======================================
        // MAIN ROUTE POSITION
        // ======================================

        getRouteCoordinates(route) {

            // Prefer route's own geographic location.
            const direct = this.getCoordinates({
                latitude: route.latitude,
                longitude: route.longitude
            });

            if (direct) {
                return direct;
            }

            // Compatibility fallback:
            // options_map.center may be only
            // the saved map viewport center.
            const options = this.parseJson(
                route.options_map
            );

            return this.getCoordinates(
                options.center
            );
        },

        // ======================================
        // ROUTE MARKER ICON
        // ======================================

        getMarkerIcon(selected = false) {

            const color = selected
                ? this.config.selectedColor
                : this.config.markerColor;

            const iconClass =
                /^bi-[a-z0-9-]+$/.test(
                    this.config.markerIcon
                )
                    ? this.config.markerIcon
                    : 'bi-signpost-split';

            return L.divIcon({

                className:
                    'yapita-route-marker-wrapper',

                iconSize: [40, 46],

                iconAnchor: [20, 42],

                popupAnchor: [0, -40],

                html: `
                    <div
                        class="yapita-route-marker
                        ${selected ? 'is-selected' : ''}"
                        style="--route-marker-color:${color}"
                    >
                        <i class="bi ${iconClass}"></i>
                    </div>
                `
            });
        },

        // ======================================
        // CREATE SAFE MARKER POPUP
        // ======================================

        createMarkerPopup(route) {

            const container =
                document.createElement('div');

            container.className =
                'yapita-route-marker-popup';

            const title =
                document.createElement('strong');

            title.textContent = String(
                route.name || 'Ruta'
            );

            container.appendChild(title);

            return container;
        },

        // ======================================
        // RENDER MAIN ROUTE MARKERS
        // ======================================

        setRoutes(rows = [], append = false) {

            // Keep route information even if
            // Leaflet is not ready at this moment.
            if (!append) {

                this.routes.clear();
                this.selectedRouteId = null;
                this.detailRequestVersion++;
            }

            (Array.isArray(rows) ? rows : [])
                .forEach(route => {

                    const id = this.getRouteId(route);

                    if (id !== null) {
                        this.routes.set(id, route);
                    }
                });

            return this.renderMarkers(append);
        },

        clearVisibleRoutes() {

            // Eliminar marcadores de descubrimiento.
            this.markersLayer?.clearLayers();

            // Eliminar dibujos de la ruta anterior.
            this.detailsLayer?.clearLayers();

            // Vaciar referencias de marcadores.
            this.markers.clear();

            // Conservar this.routes para seleccionar
            // rutas desde las tarjetas del aside.

            return this;
        },

        renderMarkers(append = false) {

            if (!this.ensureLayers()) {
                return this;
            }

            if (!append) {

                this.markersLayer.clearLayers();
                this.detailsLayer.clearLayers();
                this.markers.clear();
            }

            this.routes.forEach((route, id) => {

                const coordinates =
                    this.getRouteCoordinates(route);

                if (!coordinates) {

                    if (this.config.debug) {
                        console.warn(
                            '[Yapita Routes Map] Missing position:',
                            route
                        );
                    }

                    return;
                }

                // Avoid duplicated markers.
                if (this.markers.has(id)) {
                    return;
                }

                const marker = L.marker(
                    coordinates,
                    {
                        icon: this.getMarkerIcon(
                            this.selectedRouteId === id
                        )
                    }
                );

                marker.bindPopup(
                    this.createMarkerPopup(route)
                );

                marker.on('click', () => {

                    this.focusRoute(id);
                });

                marker.addTo(
                    this.markersLayer
                );

                this.markers.set(id, marker);
            });

            // Fit only after a new full search.
            if (
                !append &&
                this.config.fitMarkers &&
                this.markersLayer.getBounds().isValid()
            ) {

                this.map.fitBounds(
                    this.markersLayer.getBounds(),
                    {
                        padding:
                        this.config.fitPadding,

                        maxZoom:
                        this.config.markerZoom
                    }
                );
            }

            this.config.onMarkersRendered?.({
                totalRoutes: this.routes.size,
                totalMarkers: this.markers.size,
                append
            });

            return this;
        },

        // ======================================
        // SELECT AND FOCUS ROUTE
        // ======================================


        async focusRoute(routeId) {

            // ==========================================
            // VALIDATE ROUTE
            // ==========================================

            const id = Number(routeId);

            if (
                !Number.isSafeInteger(id) ||
                id <= 0
            ) {
                return this;
            }

            const route = this.routes.get(id);

            if (!route || !this.ensureLayers()) {
                return this;
            }

            // ==========================================
            // INVALIDATE PREVIOUS REQUEST
            // ==========================================

            const version = ++this.detailRequestVersion;

            this.detailRequest?.abort?.();

            this.detailRequest = null;

            this.selectedRouteId = id;

            // ==========================================
            // CLEAR ONLY OLD DETAILS
            // ==========================================

            this.detailsLayer?.clearLayers();

            // DO NOT CLEAR MAIN ROUTE MARKERS.

            // ==========================================
            // CENTER MAIN MAP
            // ==========================================

            const position = this.getRouteCoordinates(
                route
            );

            if (position) {

                this.map.stop();

                this.map.setView(

                    position,

                    Math.max(
                        this.map.getZoom(),
                        this.config.markerZoom
                    )
                );
            }

            // ==========================================
            // CLOSE ROUTES LIST
            // ==========================================

            this.config.onRouteSelect?.(
                route,
                id
            );

            // ==========================================
            // OPEN ASIDE WITH LOADING
            // ==========================================

            YapitaRouteDetailAside.open(route);

            // ==========================================
            // REQUEST ROUTE DETAILS
            // ==========================================

            try {

                if (
                    typeof this.config.getRouteDetails
                    !== 'function'
                ) {

                    throw new Error(
                        'Endpoint de detalle no configurado.'
                    );
                }

                const request = this.config.getRouteDetails(
                    id,
                    route
                );

                this.detailRequest = request;

                const response = await request;

                // ======================================
                // IGNORE OLD RESPONSES
                // ======================================

                if (
                    version !== this.detailRequestVersion ||
                    this.selectedRouteId !== id ||
                    !YapitaRouteDetailAside.isOpen
                ) {
                    return this;
                }

                if (response?.success === false) {

                    throw new Error(
                        response.message ||
                        'No se pudo cargar la ruta.'
                    );
                }

                const detail =
                    response?.data ?? response;

                if (
                    !detail ||
                    !Array.isArray(
                        detail.routes_drawing_data
                    )
                ) {

                    throw new Error(
                        'La información de la ruta no es válida.'
                    );
                }

                // ======================================
                // RENDER SECONDARY MAP AND ASIDE
                // ======================================

                YapitaRouteDetailAside.render({

                    ...route,

                    ...detail
                });

                this.config.onDetailsRendered?.({

                    selectedRouteId: id,

                    layerCount:
                        YapitaRouteDetailAside.layer
                            ?.getLayers().length ?? 0,

                    totalPoints:
                    YapitaRouteDetailAside.points.length
                });

            } catch (error) {

                if (
                    version !== this.detailRequestVersion ||
                    this.selectedRouteId !== id ||
                    !YapitaRouteDetailAside.isOpen
                ) {
                    return this;
                }

                console.error(
                    '[Chasqui Ñan] Detail error:',
                    error
                );

                YapitaRouteDetailAside.showError(
                    'No pudimos cargar la ruta. Inténtalo nuevamente.'
                );

                this.config.onError?.(error);

            } finally {

                if (version === this.detailRequestVersion) {

                    this.detailRequest = null;

                    YapitaRouteDetailAside.setLoading(false);
                }
            }

            return this;
        },
        async focusRoute2(routeId) {

            // ==========================================
            // VALIDAR RUTA
            // ==========================================

            const id = Number(routeId);

            if (!Number.isSafeInteger(id) || id <= 0) {
                console.warn('[Chasqui Ñan] ID inválido:', routeId);
                return this;
            }

            const route = this.routes.get(id);

            if (!route) {
                console.warn('[Chasqui Ñan] Ruta no encontrada:', id);
                return this;
            }

            if (!this.ensureLayers()) {
                console.error('[Chasqui Ñan] Mapa no disponible');
                return this;
            }

            // ==========================================
            // INVALIDAR RESPUESTAS ANTERIORES
            // ==========================================

            const version = ++this.detailRequestVersion;

            this.selectedRouteId = id;

            // ==========================================
            // LIMPIAR MAPA INMEDIATAMENTE
            // ==========================================

          //  this.clearVisibleRoutes();

            console.log('🧹 [Chasqui Ñan] Mapa limpio:', {
                markers: this.markersLayer.getLayers().length,
                drawings: this.detailsLayer.getLayers().length
            });

            // ==========================================
            // CERRAR ASIDE Y NOTIFICAR SELECCIÓN
            // ==========================================

            this.config.onRouteSelect?.(route, id);

            // ==========================================
            // VERIFICAR API
            // ==========================================

            if (typeof this.config.getRouteDetails !== 'function') {
                console.error(
                    '[Chasqui Ñan] getRouteDetails no configurado'
                );
                return this;
            }

            try {

                // ======================================
                // CONSULTAR API SOLO CON ID
                // ======================================

                console.log('🚀 [Chasqui Ñan] Consultando ruta:', id);

                const response = await this.config.getRouteDetails(
                    id,
                    route
                );

                // Ignorar respuestas de selecciones anteriores.
                if (
                    version !== this.detailRequestVersion ||
                    this.selectedRouteId !== id
                ) {
                    return this;
                }

                console.log(
                    '✅ [Chasqui Ñan] Respuesta API:',
                    response
                );

                if (response?.success === false) {
                    throw new Error(
                        response.message || 'Error al consultar ruta'
                    );
                }

                const detail = response?.data ?? response;

                // ======================================
                // EXTRAER DRAWINGS
                // ======================================

                const drawings = this.getDrawingData(detail);

                console.log(
                    '📍 [Chasqui Ñan] Dibujos recibidos:',
                    drawings
                );

                // ======================================
                // DIBUJAR RUTA
                // ======================================

               // this.renderDrawingData(drawings);

                console.log('🎨 [Chasqui Ñan] Renderizado:', {
                    routeId: id,
                    received: drawings.length,
                    layers: this.detailsLayer.getLayers().length
                });

            } catch (error) {

                if (
                    version !== this.detailRequestVersion ||
                    this.selectedRouteId !== id
                ) {
                    return this;
                }

                console.error(
                    '❌ [Chasqui Ñan] Error de detalle:',
                    error
                );

                this.config.onError?.(error);
            }

            return this;
        },
        getDrawingResourceUrl(value) {

            const src = String(
                value ?? ''
            ).trim();

            if (!src) {
                return '';
            }

            try {

                const url = new URL(
                    src,
                    document.baseURI
                );

                if (
                    !['http:', 'https:'].includes(
                        url.protocol
                    )
                ) {
                    return '';
                }

                return url.href;

            } catch (error) {

                return '';
            }
        },
        onDrawingModelClick: (data) => {

            console.log('Modelo 3D seleccionado:', data);

            console.log(data.srcGlb);

            // Aquí inicializaremos el visor 3D.
            // O abriremos un modal con model-viewer.

        },
        createDrawingPopup(drawing, position) {

            const title = String(
                drawing.rd_name ??
                drawing.name ??
                'Punto de la ruta'
            ).trim();

            const subtitle = String(
                drawing.rd_subtitle ?? ''
            ).trim();

            const description = String(
                drawing.rd_description ?? ''
            ).trim();

            const category = String(
                drawing.totem_category_name ?? ''
            ).trim();

            const subcategory = String(
                drawing.totem_subcategory_name ?? ''
            ).trim();

            const src = this.getDrawingResourceUrl(
                drawing.rd_src
            );

            const srcGlb = this.getDrawingResourceUrl(
                drawing.rd_src_glb
            );

            // ==========================
            // CONTAINER
            // ==========================

            const card = document.createElement('article');

            card.className = 'yapita-route-card';

            const createElement = (
                tag,
                className,
                text = ''
            ) => {

                const element = document.createElement(tag);

                element.className = className;

                element.textContent = text;

                return element;
            };

            // ==========================
            // COVER IMAGE
            // ==========================

            const cover = createElement(
                'div',
                'yapita-route-card__cover'
            );

            if (src) {

                const image = createElement(
                    'img',
                    'yapita-route-card__image'
                );

                image.src = src;
                image.alt = title;

                image.addEventListener('error', () => {
                    image.remove();
                }, { once: true });

                cover.appendChild(image);
            }

            if (category) {

                const badge = createElement(
                    'span',
                    'yapita-route-card__category',
                    category
                );

                cover.appendChild(badge);
            }

            if (src || category) {
                card.appendChild(cover);
            }

            // ==========================
            // BODY
            // ==========================

            const body = createElement(
                'div',
                'yapita-route-card__body'
            );

            const heading = createElement(
                'h3',
                'yapita-route-card__title',
                title
            );

            body.appendChild(heading);

            if (subtitle && subtitle !== 'marker') {

                body.appendChild(
                    createElement(
                        'div',
                        'yapita-route-card__subtitle',
                        subtitle
                    )
                );
            }

            if (subcategory) {

                body.appendChild(
                    createElement(
                        'div',
                        'yapita-route-card__subcategory',
                        subcategory
                    )
                );
            }

            if (description) {

                body.appendChild(
                    createElement(
                        'div',
                        'yapita-route-card__description',
                        description
                    )
                );
            }

            // ==========================
            // ACTIONS
            // ==========================

            const actions = createElement(
                'div',
                'yapita-route-card__actions'
            );

            // VIEW 3D MODEL

            if (
                srcGlb &&
                typeof this.config.onDrawingModelClick === 'function'
            ) {

                const button3D = createElement(
                    'button',
                    'yapita-route-card__button ' +
                    'yapita-route-card__button--primary'
                );

                button3D.type = 'button';

                button3D.innerHTML = `
            <i class="bi bi-box"></i>
            <span>Explorar en 3D</span>
        `;

                button3D.addEventListener('click', event => {

                    event.stopPropagation();

                    this.config.onDrawingModelClick?.({

                        id: drawing.rd_id ?? drawing.id,

                        title,

                        src,

                        srcGlb,

                        drawing,

                        position

                    });

                });

                actions.appendChild(button3D);
            }

            // HOW TO GET THERE

            const buttonDirections = createElement(
                'button',
                'yapita-route-card__button ' +
                'yapita-route-card__button--secondary'
            );

            buttonDirections.type = 'button';

            buttonDirections.innerHTML = `
        <i class="bi bi-sign-turn-right"></i>
        <span>Cómo llegar</span>
    `;

            buttonDirections.addEventListener(
                'click',
                event => {

                    event.stopPropagation();

                    const latLng = L.latLng(position);

                    const destination = encodeURIComponent(
                        `${latLng.lat},${latLng.lng}`
                    );

                    const url =
                        'https://www.google.com/maps/dir/' +
                        `?api=1&destination=${destination}`;

                    window.open(
                        url,
                        '_blank',
                        'noopener,noreferrer'
                    );
                }
            );

            actions.appendChild(buttonDirections);

            body.appendChild(actions);

            card.appendChild(body);

            // Prevent map interaction

            L.DomEvent.disableClickPropagation(card);
            L.DomEvent.disableScrollPropagation(card);

            return card;
        },
        createDrawingMarkerIcon(drawing) {

            const src = this.getDrawingResourceUrl(
                drawing.rd_src
            );

            if (!src) {
                return null;
            }

            const content = document.createElement('div');

            content.className =
                'yapita-route-marker__content';

            const image = document.createElement('img');

            image.className =
                'yapita-route-marker__image';

            image.src = src;

            image.alt = String(
                drawing.rd_name ?? ''
            ).trim();

            image.draggable = false;

            image.addEventListener('error', () => {

                image.remove();

                content.classList.add(
                    'yapita-route-marker__content--fallback'
                );

                content.textContent = '📍';

            }, { once: true });

            content.appendChild(image);

            return L.divIcon({

                className: 'yapita-route-marker',

                html: content,

                iconSize: [48, 56],

                iconAnchor: [24, 56],

                popupAnchor: [0, -56]

            });
        },

        // ======================================
        // EXTRACT ROUTE DRAWINGS
        // ======================================
        renderDrawingMarker(drawing, position) {

            const icon = this.createDrawingMarkerIcon(
                drawing
            );

            const marker = L.marker(position, {

                ...(icon ? { icon } : {}),

                title: String(
                    drawing.rd_name ??
                    drawing.name ??
                    'Punto de la ruta'
                ).trim(),

                riseOnHover: true,
                riseOffset: 500

            });

            const popup = this.createDrawingPopup(
                drawing,
                position
            );

            marker.bindPopup(popup, {

                className: 'yapita-route-popup',

                maxWidth: 340,
                minWidth: 240,

                closeButton: true,
                autoPan: true,
                keepInView: true,

                autoPanPadding: L.point(15, 20),

                offset: L.point(0, -4)

            });

            marker.on('popupopen', () => {

                marker.getElement()?.classList.add(
                    'yapita-route-marker--selected'
                );

            });

            marker.on('popupclose', () => {

                marker.getElement()?.classList.remove(
                    'yapita-route-marker--selected'
                );

            });

            marker.addTo(this.detailsLayer);

            return marker;
        },
        getDrawingData(data) {

            if (!data) {
                return [];
            }

            const drawings =
                data.routes_drawing_data ??
                data.drawings ??
                [];

            const parsed = this.parseJson(
                drawings,
                []
            );

            return Array.isArray(parsed)
                ? parsed
                : [];
        },

        // ======================================
        // NORMALIZE DRAWING PATH
        // ======================================

        normalizePath(value) {

            const input = this.parseJson(
                value,
                []
            );

            if (!Array.isArray(input)) {
                return [];
            }

            // Nested paths or polygon rings.
            if (
                input.length > 0 &&
                Array.isArray(input[0]) &&
                !this.getCoordinates(input[0])
            ) {

                return input
                    .map(item => this.normalizePath(item))
                    .filter(item => item.length > 0);
            }

            return input
                .map(point =>
                    this.getCoordinates(point)
                )
                .filter(Boolean);
        },

        // ======================================
        // RENDER ROUTE DRAWINGS
        // ======================================

        renderDrawingData(drawings = []) {

            if (!this.ensureLayers()) {
                return this;
            }

            this.detailsLayer.clearLayers();

            (Array.isArray(drawings) ? drawings : [])
                .forEach(drawing => {

                    const type = String(
                        drawing.rd_type ??
                        drawing.type ??
                        ''
                    ).toLowerCase();

                    const options = this.parseJson(
                        drawing.rd_options_type ??
                        drawing.options ??
                        {}
                    );

                    // ==========================
                    // DRAWING: MARKER
                    // ==========================

                    if (type === 'marker') {

                        const position =
                            this.getCoordinates(
                                options.position ??
                                options
                            );

                        if (!position) {
                            return;
                        }

                        this.renderDrawingMarker(
                            drawing,
                            position
                        );


                        return;
                    }

                    // ==========================
                    // DRAWING: POLYLINE
                    // ==========================

                    if (type === 'polyline') {

                        const path = this.normalizePath(
                            options.path ??
                            options.paths ??
                            []
                        );

                        if (path.length < 2) {
                            return;
                        }

                        L.polyline(path, {

                            color:
                                options.strokeColor ??
                                this.config.pathColor,

                            weight:
                                Number(options.strokeWeight) ||
                                this.config.pathWeight,

                            opacity:
                                Number.isFinite(
                                    Number(options.strokeOpacity)
                                )
                                    ? Number(options.strokeOpacity)
                                    : this.config.pathOpacity

                        }).addTo(
                            this.detailsLayer
                        );

                        return;
                    }

                    // ==========================
                    // DRAWING: POLYGON
                    // ==========================

                    if (type === 'polygon') {

                        const paths = this.normalizePath(
                            options.paths ??
                            options.path ??
                            []
                        );

                        if (paths.length < 3) {
                            return;
                        }

                        L.polygon(paths, {

                            color:
                                options.strokeColor ??
                                this.config.pathColor,

                            weight:
                                Number(options.strokeWeight) ||
                                this.config.pathWeight,

                            fillOpacity:
                            this.config.polygonFillOpacity

                        }).addTo(
                            this.detailsLayer
                        );
                    }
                });

            // Focus on actual route geometry.
            if (
                this.config.fitSelectedRoute &&
                this.detailsLayer.getBounds().isValid()
            ) {

                this.map.fitBounds(
                    this.detailsLayer.getBounds(),
                    {
                        padding:
                        this.config.fitPadding,

                        maxZoom:
                        this.config.markerZoom
                    }
                );
            }

            this.config.onDetailsRendered?.({
                selectedRouteId:
                this.selectedRouteId,

                layerCount:
                this.detailsLayer.getLayers().length
            });

            return this;
        },

        // ======================================
        // CLEAR ONLY ROUTES LAYERS
        // ======================================


        clear() {

            // Cancel previous detail requests.
            this.cancelDetailRequest();

            // Close and destroy secondary map.
            YapitaRouteDetailAside.close(false);

            // Remove route markers.
            this.markersLayer?.clearLayers();

            // Remove old drawings.
            this.detailsLayer?.clearLayers();

            // Reset internal references.
            this.markers.clear();

            this.routes.clear();

            this.selectedRouteId = null;

            return this;
        },


        // ======================================
        // DESTROY
        // ======================================

        destroy() {

            this.clear();

            this.markersLayer?.remove();
            this.detailsLayer?.remove();

            this.map = null;

            this.markersLayer = null;
            this.detailsLayer = null;

            this.config = null;

            return this;
        }
    };

</script>
