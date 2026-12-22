<script>
    class BusinessMapAreaUtil {

        constructor(options = {}) {

            this.config = {
                paddingMeters: 300,
                ...options
            };

            this.bounds = null;
            this.locations = [];
            this.outside = false;
        }

        // ==========================================
        // CALCULAR ÁREA DE EMPRESAS
        // ==========================================

        setBusinesses(businesses = []) {

            this.locations = [];
            this.bounds = null;
            this.outside = false;

            businesses.forEach(business => {

                if (
                    business.street_lat == null ||
                    business.street_lng == null ||
                    String(business.street_lat).trim() === '' ||
                    String(business.street_lng).trim() === ''
                ) {
                    return;
                }

                const latitude = Number(business.street_lat);
                const longitude = Number(business.street_lng);

                if (
                    !Number.isFinite(latitude) ||
                    !Number.isFinite(longitude) ||
                    Math.abs(latitude) > 90 ||
                    Math.abs(longitude) > 180
                ) {
                    return;
                }

                this.locations.push(
                    L.latLng(latitude, longitude)
                );

            });

            if (!this.locations.length) {
                return this;
            }

            // ======================================
            // GENERAR LÍMITES GEOGRÁFICOS
            // ======================================

            this.bounds = L.latLngBounds(
                this.locations
            );

            // ======================================
            // AGREGAR MARGEN EN METROS
            // ======================================

            const paddingMeters = Math.max(
                0,
                Number(this.config.paddingMeters) || 0
            );

            if (paddingMeters > 0) {

                this.locations.forEach(location => {

                    this.bounds.extend(
                        location.toBounds(paddingMeters * 2)
                    );

                });

            }

            return this;
        }

        // ==========================================
        // VALIDAR DISPONIBILIDAD DEL ÁREA
        // ==========================================

        hasArea() {

            return Boolean(
                this.bounds &&
                this.bounds.isValid()
            );
        }

        // ==========================================
        // DISTANCIA A LA EMPRESA MÁS CERCANA
        // ==========================================

        getNearestDistance(center) {

            if (!this.locations.length) {
                return null;
            }

            const position = L.latLng(center);

            let distance = Infinity;

            this.locations.forEach(location => {

                distance = Math.min(
                    distance,
                    position.distanceTo(location)
                );

            });

            return distance;
        }

        // ==========================================
        // VALIDAR POSICIÓN DEL MAPA
        // ==========================================

        validate(center) {

            if (!center || !this.hasArea()) {

                return {
                    available: false,
                    inside: null,
                    outside: null,
                    changed: false,
                    exited: false,
                    entered: false
                };
            }

            // CENTRO VISUAL DEL MAPA
            // NO ES LA UBICACIÓN GPS DEL USUARIO

            const position = L.latLng(center);

            const previousOutside = this.outside;

            // LÍMITES GEOGRÁFICOS DE LAS EMPRESAS

            const north = this.bounds.getNorth();
            const south = this.bounds.getSouth();
            const east = this.bounds.getEast();
            const west = this.bounds.getWest();

            // VALIDAR CADA LÍMITE

            const outsideNorth = position.lat > north;
            const outsideSouth = position.lat < south;
            const outsideEast = position.lng > east;
            const outsideWest = position.lng < west;

            const outside =
                outsideNorth ||
                outsideSouth ||
                outsideEast ||
                outsideWest;

            const inside = !outside;

            this.outside = outside;

            const nearestDistance =
                this.getNearestDistance(position);

            return {

                available: true,

                inside,
                outside,

                changed:
                    previousOutside !== outside,

                exited:
                    !previousOutside && outside,

                entered:
                    previousOutside && inside,

                outsideNorth,
                outsideSouth,
                outsideEast,
                outsideWest,

                center: {
                    latitude: position.lat,
                    longitude: position.lng
                },

                limits: {
                    north,
                    south,
                    east,
                    west
                },

                nearestDistanceMeters:
                    Math.round(nearestDistance),

                nearestDistanceKm:
                    Number(
                        (nearestDistance / 1000).toFixed(3)
                    ),

                totalLocations:
                this.locations.length,

                bounds: this.bounds

            };
        }

        // ==========================================
        // OBTENER LÍMITES
        // ==========================================

        getBounds() {

            return this.bounds;
        }

        // ==========================================
        // LIMPIAR ÁREA
        // ==========================================

        clear() {

            this.bounds = null;
            this.locations = [];
            this.outside = false;

            return this;
        }
    }

    window.BusinessMapAreaUtil = BusinessMapAreaUtil;

    class YapitaMapEvents {

        static emit(eventName, detail = {}) {

            document.dispatchEvent(
                new CustomEvent(eventName, {
                    detail, bubbles: true
                })
            );

        }

        static on(eventName, callback) {
            window.addEventListener(eventName, callback);
            document.addEventListener(
                eventName,
                callback
            );

            // Retorna una función para eliminar el listener.
            return () => {
                this.off(eventName, callback);
            };

        }

        static off(eventName, callback) {
            window.addEventListener(
                eventName,
                callback,
                {once: true}
            );
            document.removeEventListener(
                eventName,
                callback
            );

        }

        static once(eventName, callback) {

            document.addEventListener(
                eventName,
                callback,
                {once: true}
            );

        }

    }

    window.YapitaMapEvents = YapitaMapEvents;
    const managerOptions = {
        viewBusiness: [
            "#yapita-business-filter",
            "#maskana-bottom-sheet", ".yapita-register"
        ]
    };
    const YapitaMapEventTypes = Object.freeze({

        // MAPA

        MAP_READY: 'yapita:map:ready',
        MAP_CLICK: 'yapita:map:click',
        MAP_MOVED: 'yapita:map:moved',
        MAP_ZOOM: 'yapita:map:zoom',

        // UBICACIÓN GPS

        LOCATION_READY: 'yapita:location:ready',
        LOCATION_UPDATED: 'yapita:location:updated',
        LOCATION_PERMISSION: 'yapita:location:permission',
        LOCATION_REMOVED: 'yapita:location:removed',
        LOCATION_ERROR: 'yapita:location:error',

        // EMPRESAS

        BUSINESS_SELECTED: 'yapita:business:selected',
        BUSINESSES_RENDERED: 'yapita:businesses:rendered',

        BUSINESS_DETAILS_OPEN: 'yapita:business:details:open',
        BUSINESS_DETAILS_CLOSE: 'yapita:business:details:close'

    });

    class BusinessMarkerEditor {

        constructor() {
            this.marker = null;
            this.business = null;
            this.originalPosition = null;
            this.editing = false;
        }

        start(marker, business) {

            if (!marker || !business) {
                console.error(MaskanaTranslations['frontend.maskana.map.marker_unavailable']);
                return false;
            }

            if (!marker.dragging) {
                console.error('El marcador no admite arrastre.');
                return false;
            }

            if (this.editing) {
                this.cancel();
            }

            this.marker = marker;
            this.business = business;
            const position = marker.getLatLng();

            this.originalPosition = {
                latitude: position.lat,
                longitude: position.lng
            };
            if ($isLoggedIn) {
                this.editing = true;
                marker.dragging.enable();
                marker.off('dragend', this.handleDragEnd, this);
                marker.on('dragend', this.handleDragEnd, this);
            }


            console.log('Edición iniciada:', business.title);

            return true;
        }

        handleDragEnd(event) {

            if (!this.editing) return;

            const position = event.target.getLatLng();

            const detail = {
                business_id: this.business.id,
                business: this.business,
                latitude: Number(position.lat.toFixed(8)),
                longitude: Number(position.lng.toFixed(8)),
                previous: {...this.originalPosition}
            };

            document.dispatchEvent(
                new CustomEvent('business:location:changed', {
                    detail
                })
            );
        }

        confirm() {

            if (!this.editing || !this.marker) {
                return null;
            }

            const position = this.marker.getLatLng();

            const data = {
                business_id: this.business.id,
                latitude: Number(position.lat.toFixed(8)),
                longitude: Number(position.lng.toFixed(8))
            };

            this.stop();

            document.dispatchEvent(
                new CustomEvent('business:location:confirmed', {
                    detail: data
                })
            );

            return data;
        }

        cancel() {

            if (!this.editing || !this.marker) return;

            this.marker.setLatLng([
                this.originalPosition.latitude,
                this.originalPosition.longitude
            ]);

            this.stop();
        }

        stop() {

            if (this.marker) {
                this.marker.off('dragend', this.handleDragEnd, this);
                this.marker.dragging?.disable();
            }

            this.editing = false;
            this.marker = null;
            this.business = null;
            this.originalPosition = null;
        }
    }

    window.BusinessMarkerEditor = BusinessMarkerEditor;
</script>
<script>

    /**
     * MASKANA BUSINESS MAP MANAGER
     *
     * Laravel API + jQuery AJAX + Leaflet + Bootstrap 5
     *
     * Backend:
     * POST /business/searchNearbyBusinesses
     *
     * BusinessMapController:
     * init(data)
     * setBusinesses(data)
     * selectBusiness(id)
     * flyTo(id)
     * destroy()
     */

    var managerBusiness = {
        _data: [], data: []
    };
    const businessMapArea = new BusinessMapAreaUtil({
        paddingMeters: 300
    });

    let radiusKmInit = 6;
    let allowLocation = false;
    let latitude = 0.2343;
    let longitude = -78.2625;

    let mapController = null;
    let businessRequest = null;
    let businessMapInitialized = false;
    let businessRequestSequence = 0;

    const businessFilters = {
        latitude: latitude,
        longitude: longitude,
        radiusKm: radiusKmInit,
        subcategoryIds: null,
        onlyWithRedeemableRewards: null,
        onlyWithGamesActive: null,
        onlyAlliedCompanies: null,
        searchQuery: ''
    };

    // ==========================================
    // MAP SEARCH - MANUAL SEARCH STATE
    // ==========================================

    const mapSearchState = {

        map: null,

        // True only when the user drags the map.
        userDragging: false,

        // New visual center not yet searched.
        pendingCenter: null,

        // Minimum movement to suggest another search.
        minDistanceMeters: 150,

        // Registered Leaflet handlers.
        handlers: null,

        // Registered jQuery event namespace.
        namespace: '.yapitaMapSearch',
        getDiscoveryMode: () => 'shop',
        getReferenceCenter: null,
        onApply: null,
        canLoadBusinesses: () => true,
    };

    function configureMapSearchDiscovery(options = {}) {

        if (typeof options.getDiscoveryMode === 'function') {
            mapSearchState.getDiscoveryMode =
                options.getDiscoveryMode;
        }

        if (typeof options.getReferenceCenter === 'function') {
            mapSearchState.getReferenceCenter =
                options.getReferenceCenter;
        }

        if (typeof options.onApply === 'function') {
            mapSearchState.onApply = options.onApply;
        }

        if (typeof options.canLoadBusinesses === 'function') {
            mapSearchState.canLoadBusinesses =
                options.canLoadBusinesses;
        }

        return mapSearchState;
    }

    // ==========================================
    // SHOW / HIDE SEARCH CONTROL
    // ==========================================

    function setMapSearchVisible(visible = false) {

        $('#yapita-map-search').prop(
            'hidden',
            !Boolean(visible)
        );
    }

    // ==========================================
    // CLEAR PENDING SEARCH
    // ==========================================

    function clearPendingMapSearch() {

        mapSearchState.pendingCenter = null;
        mapSearchState.userDragging = false;

        setMapSearchVisible(false);
    }

    // ==========================================
    // VALIDATE MAP SEARCH CENTER
    // ==========================================

    function isValidMapSearchCenter(center) {

        if (!center) {
            return false;
        }

        const lat = Number(center.lat);
        const lng = Number(center.lng);

        return (
            Number.isFinite(lat) &&
            Number.isFinite(lng) &&
            Math.abs(lat) <= 90 &&
            Math.abs(lng) <= 180
        );
    }

    // ==========================================
    // HANDLE USER MAP MOVEMENT
    // ==========================================


    // ==========================================
    // EXECUTE SEARCH ONLY ON BUTTON CLICK
    // ==========================================

    function applyPendingMapSearch2() {

        const center = mapSearchState.pendingCenter;

        if (!isValidMapSearchCenter(center)) {
            return null;
        }

        const latitude = Number(center.lat);
        const longitude = Number(center.lng);

        clearPendingMapSearch();

        // Preserves all current filters:
        // discovery, categories, promotions, radius,
        // rewards, searchQuery and other fields.
        return updateBusinessFilters({
            latitude,
            longitude
        });
    }

    function applyPendingMapSearch() {

        const center = mapSearchState.pendingCenter;

        if (!isValidMapSearchCenter(center)) {
            return null;
        }

        const latitude = Number(center.lat);
        const longitude = Number(center.lng);

        const params = {
            latitude,
            longitude,
            center: {
                lat: latitude,
                lng: longitude
            },
            mode: mapSearchState.getDiscoveryMode()
        };

        let result;

        // =====================================
        // CUSTOM PAGE HANDLER
        // =====================================

        if (typeof mapSearchState.onApply === 'function') {

            result = mapSearchState.onApply(params);

        } else {

            // =====================================
            // LEGACY SHOP BEHAVIOR
            // =====================================

            result = updateBusinessFilters({
                latitude,
                longitude
            });
        }

        // If the page rejected the action,
        // keep the pending center and button.
        if (result === false || result == null) {
            return result;
        }

        clearPendingMapSearch();

        return result;
    }

    // ==========================================
    // REGISTER SEARCH CONTROLS
    // ==========================================

    function initMapSearchControls(map) {

        if (!map) {
            return;
        }

        // Remove old Leaflet listeners, if any.
        if (
            mapSearchState.map &&
            mapSearchState.handlers
        ) {
            mapSearchState.map.off(
                'dragstart',
                mapSearchState.handlers.dragstart
            );
        }

        mapSearchState.map = map;

        mapSearchState.handlers = {

            dragstart: function () {

                // A real map drag has started.
                // Zoom-only events do not set this flag.
                mapSearchState.userDragging = true;
            }
        };

        map.on(
            'dragstart',
            mapSearchState.handlers.dragstart
        );

        const ns = mapSearchState.namespace;
        const $control = $('#yapita-map-search');

        // Prevent map interaction when pressing controls.
        if ($control.length) {
            L.DomEvent.disableClickPropagation(
                $control[0]
            );
        }

        $control
            .off(ns)
            .on(
                `click${ns}`,
                '[data-role="map-search-apply"]',
                function (event) {

                    event.preventDefault();

                    applyPendingMapSearch();
                }
            )
            .on(
                `click${ns}`,
                '[data-role="map-search-dismiss"]',
                function (event) {

                    event.preventDefault();

                    clearPendingMapSearch();
                }
            );

        clearPendingMapSearch();
    }

    /**
     * Inicializar administrador.
     */

    function initManager() {

        if (mapController) {
            console.warn('El mapa ya está inicializado.');
            return;
        }

        if (typeof BusinessMapController === 'undefined') {
            console.error(
                'BusinessMapController no está cargado.'
            );
            return;
        }

        if (typeof BusinessMapHtmlUtil === 'undefined') {
            console.error(
                'BusinessMapHtmlUtil no está cargado.'
            );
            return;
        }

        mapController = new BusinessMapController({
            containerId: 'business-map',
            detailAsideId: 'businessDetailAside',
            groupAsideId: 'businessGroupAside',

            position: [
                businessFilters.latitude,
                businessFilters.longitude
            ],
            // Zoom para una sola ubicación
            singleBusinessZoom: 16,
            focusZoom: 17,
            maxZoom: 19,
            // Zoom máximo al encuadrar varias empresas
            fitMaxZoom: 16,
            // Espacio alrededor de los marcadores
            fitPadding: [70, 70],
            zoom: 13,
            // Ajuste automático
            fitOnRender: false,
            openDetailsOnClick: true,
            fallbackImage: '',
            markerSize: 56,

            markerZoom: {
                enabled: true,
                baseZoom: 17,
                minSize: 18,
                maxSize: 68,
                step: 7
            }
        });
        registerBusinessMapEvents();
        registerBusinessFilterEvents();
        // loadBusinesses();

        initMap();
    }

    var businesses = [];

    function initMap(data = []) {

        if (!mapController) {

            return false;

        }

        if (!businessMapInitialized) {

            mapController.init(data);

            businessMapInitialized = true;

        } else {

            mapController.setBusinesses(data);

        }

        return true;

    }

    /**
     * Registrar eventos del mapa.
     */
    function registerBusinessMapEvents() {
        let mapLocationController = null;

        mapController.on('map:init', async ({map, count}) => {
            initMapSearchControls(map);
            YapitaMapEvents.emit(
                YapitaMapEventTypes.MAP_READY,
                {
                    map,
                    count,
                    controller: mapController,
                    center: map.getCenter(),
                    zoom: map.getZoom()
                }
            );
            console.log('Mapa inicializado:', count);

            mapLocationController?.destroy();

            mapLocationController =
                new MaskanaMapLocationController(map);

            await mapLocationController.init();
            YapitaMapEvents.emit(
                YapitaMapEventTypes.LOCATION_READY,
                {
                    controller: mapLocationController,
                    permission: mapLocationController.permission
                }
            );
            // CLICK SOBRE EL MAPA
            map.on('click', (event) => {
                const {lat, lng} = event.latlng;
                console.log('Click en el mapa:', {
                    latitude: lat,
                    longitude: lng,
                    zoom: map.getZoom()
                });

                YapitaMapEvents.emit(
                    YapitaMapEventTypes.MAP_CLICK,
                    {
                        latitude: lat,
                        longitude: lng,
                        zoom: map.getZoom()
                    }
                );
            });
        });
        mapController.on('marker:click', ({
                                              marker,
                                              businesses,
                                              business
                                          }) => {

            console.log('Marcador seleccionado:', {
                marker,
                businesses,
                business
            });

            // VALIDAR QUE SEA UN MARCADOR LEAFLET
            if (!(marker instanceof L.Marker)) {
                console.error('El objeto no es un L.Marker:', marker);
                return;
            }

            if (!marker.dragging) {
                console.error('El marcador no soporta dragging.');
                return;
            }

            // EVITAR EDITAR MARCADORES AGRUPADOS
            if (!business || (businesses?.length > 1)) {
                console.warn('Selecciona una empresa individual.');
                return;
            }
            if ($isLoggedIn) {


                // ACTIVAR DRAG
                marker.dragging.enable();

                console.log(
                    '¿Dragging habilitado?',
                    marker.dragging.enabled()
                );

                // ELIMINAR ÚNICAMENTE NUESTROS EVENTOS ANTERIORES
                if (marker._maskanaDragHandlers) {

                    const handlers = marker._maskanaDragHandlers;

                    marker.off('dragstart', handlers.start);
                    marker.off('drag', handlers.move);
                    marker.off('dragend', handlers.end);
                }

                // INICIO DEL DRAG
                const onDragStart = function (event) {


                };

                // DURANTE EL DRAG
                const onDrag = function (event) {

                    const position = event.target.getLatLng();


                };

                // FINAL DEL DRAG
                const onDragEnd = function (event) {

                    const position = event.target.getLatLng();

                    const data = {
                        business: business,

                        business_id: business.id,
                        title: business.title,
                        latitude: Number(position.lat.toFixed(8)),
                        longitude: Number(position.lng.toFixed(8))
                    };
                    // EVENTO PERSONALIZADO
                    document.dispatchEvent(
                        new CustomEvent('business:marker:dragend', {
                            detail: data
                        })
                    );

                };

                // GUARDAR REFERENCIAS
                marker._maskanaDragHandlers = {
                    start: onDragStart,
                    move: onDrag,
                    end: onDragEnd
                };

                // REGISTRAR EVENTOS NATIVOS LEAFLET
                marker.on('dragstart', onDragStart);
                marker.on('drag', onDrag);
                marker.on('dragend', onDragEnd);

                console.log('Eventos de arrastre registrados.');
            }
        });


        mapController.on('marker:group', ({businesses}) => {
            console.log('Empresas agrupadas:', businesses);
            $(managerOptions.viewBusiness.join(","))
                .toggleClass("not-view", true);
        });
        mapController.on('marker:group:close', () => {

            $(managerOptions.viewBusiness.join(","))
                .toggleClass("not-view", false);
        });
        mapController.on('business:selected', ({business}) => {
            console.log('Empresa seleccionada:', business);
        });

        mapController.on('business:details:open', ({business}) => {
            console.log('Detalle abierto:', business);
            $(managerOptions.viewBusiness.join(","))
                .toggleClass("not-view", true);

        });

        mapController.on('business:details:close', ({business}) => {
            console.log('Detalle cerrado:', business);
            $(managerOptions.viewBusiness.join(","))
                .toggleClass("not-view", false);


        });

        mapController.on('businesses:rendered', ({
                                                     total,
                                                     locations
                                                 }) => {
            console.log('Empresas:', total);
            console.log('Ubicaciones:', locations);

            $('#business-total').text(total);
            var totalData = total + " " + MaskanaTranslations['frontend.maskana.filter.business_found'];

            // ==========================================
            // EMITIR EVENTO GLOBAL
            // ==========================================

            YapitaMapEvents.emit(
                YapitaMapEventTypes.BUSINESSES_RENDERED,
                {
                    total,
                    locations,
                    totalData
                }
            );
        });

        mapController.on('map:moveend', ({
                                             center,
                                             zoom
                                         }) => {

            const area = businessMapArea.validate(center);

            // Preserve the existing global event.
            YapitaMapEvents.emit(
                YapitaMapEventTypes.MAP_MOVED,
                { center, zoom, area }
            );

            if (!isValidMapSearchCenter(center)) {
                clearPendingMapSearch();
                return;
            }

            // Only manual map dragging opens search.
            if (!mapSearchState.userDragging) {
                return;
            }

            mapSearchState.userDragging = false;

            const mode =
                mapSearchState.getDiscoveryMode?.() ?? 'shop';

            // Routes and Events do not use business bounds.
            if (mode === 'routes' || mode === 'events') {
                handleManualMapMove(center);
                return;
            }

            if (mode !== 'shop') {
                clearPendingMapSearch();
                return;
            }

            // Preserve Shop's original behavior.
            if (!area.available || !area.outside) {
                clearPendingMapSearch();
                return;
            }

            if (
                businessRequest &&
                businessRequest.readyState !== 4
            ) {
                return;
            }

            const latitude = Number(center.lat);
            const longitude = Number(center.lng);

            if (
                Number(businessFilters.latitude) === latitude &&
                Number(businessFilters.longitude) === longitude
            ) {
                clearPendingMapSearch();
                return;
            }

            handleManualMapMove(center);
        });

    }

    function handleManualMapMove(center) {

        // ==========================================
        // VALIDATE VISUAL CENTER
        // ==========================================

        if (!isValidMapSearchCenter(center)) {
            clearPendingMapSearch();
            return;
        }

        // ==========================================
        // ACTIVE DISCOVERY MODE
        // ==========================================

        const mode =
            typeof mapSearchState.getDiscoveryMode === 'function'
                ? mapSearchState.getDiscoveryMode()
                : 'shop';

        // ==========================================
        // REFERENCE CENTER
        // ==========================================

        let reference = null;

        if (
            typeof mapSearchState.getReferenceCenter === 'function'
        ) {
            reference = mapSearchState.getReferenceCenter({
                mode,
                center
            });
        }

        // Legacy fallback for pages using Shop only.
        if (reference == null && mode === 'shop') {
            reference = businessFilters;
        }

        // ==========================================
        // VISUAL CENTER
        // ==========================================

        const visualCenter = L.latLng(
            Number(center.lat),
            Number(center.lng)
        );

        // ==========================================
        // VALIDATE REFERENCE
        // ==========================================

        const referenceLat = Number(
            reference?.latitude ?? reference?.lat
        );

        const referenceLng = Number(
            reference?.longitude ?? reference?.lng
        );

        const validReference =
            reference != null &&
            Number.isFinite(referenceLat) &&
            Number.isFinite(referenceLng) &&
            Math.abs(referenceLat) <= 90 &&
            Math.abs(referenceLng) <= 180;

        // ==========================================
        // COMPARE DISTANCE
        // ==========================================

        if (validReference) {

            const searchedCenter = L.latLng(
                referenceLat,
                referenceLng
            );

            const distanceMeters =
                searchedCenter.distanceTo(visualCenter);

            if (
                distanceMeters <
                mapSearchState.minDistanceMeters
            ) {
                clearPendingMapSearch();
                return;
            }
        }

        // When a mode has no previous reference,
        // allow searching from the current visual area.

        // ==========================================
        // SAVE PENDING CENTER
        // ==========================================

        mapSearchState.pendingCenter = {
            lat: visualCenter.lat,
            lng: visualCenter.lng
        };

        // ==========================================
        // SHOW SEARCH BUTTON
        // ==========================================

        setMapSearchVisible(true);

        console.debug(
            '[Yapita Map] Nueva zona disponible',
            {
                mode,
                pendingCenter: mapSearchState.pendingCenter,
                reference: validReference
                    ? {
                        latitude: referenceLat,
                        longitude: referenceLng
                    }
                    : null
            }
        );
    }

    /**
     * Construir parámetros exactos del backend.
     */
    function buildBusinessRequestParams() {
        const resultFilters = {
            allowLocation: allowLocation,
            latitude: businessFilters.latitude,
            longitude: businessFilters.longitude,
            radiusKm: businessFilters.radiusKm,

            subcategoryIds: businessFilters.subcategoryIds,

            onlyWithRedeemableRewards:
            businessFilters.onlyWithRedeemableRewards,

            onlyWithGamesActive:
            businessFilters.onlyWithGamesActive,

            onlyAlliedCompanies:
            businessFilters.onlyAlliedCompanies,

            searchQuery: businessFilters.searchQuery
        };
        return {
            ...businessFilters,
           ... resultFilters,
        };
    }

    /**
     * Consultar empresas por AJAX POST.
     */
    function getTypeMap() {
        const params = new URLSearchParams(window.location.search);
        return parseInt(params.get('type'), 10) || 1;
    }

    function loadBusinesses() {
        if (
            typeof mapSearchState.canLoadBusinesses === 'function' &&
            !mapSearchState.canLoadBusinesses()
        ) {
            console.debug(
                '[Yapita Shop] Petición omitida por modo.'
            );

            return null;
        }
        const url = $('#route-business-action').val();

        if (!url) {
            console.error(
                'No existe #route-business-action'
            );
            return null;
        }

        var params = buildBusinessRequestParams();
        params['type'] = getTypeMap();
        const requestId = ++businessRequestSequence;

        if (
            businessRequest &&
            businessRequest.readyState !== 4
        ) {
            businessRequest.abort();
        }

        businessRequest = $.ajax({

            url: url,
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json; charset=utf-8',
            data: JSON.stringify(params),
            timeout: 30000,

            headers: {
                Accept: 'application/json'
            },

            beforeSend: function () {

                setBusinessLoading(true);

                console.log(
                    'Consultando empresas:',
                    params
                );
            },

            success: function (response) {

                if (requestId !== businessRequestSequence) {
                    return;
                }

                if (!response || response.success !== true) {

                    showBusinessMessage(
                        response?.message ||
                        'No fue posible obtener empresas.',
                        'warning'
                    );

                    return;
                }

                const businesses =
                    Array.isArray(response.data)
                        ? response.data
                        : [];

                console.log(
                    'Empresas obtenidas:',
                    businesses
                );
                initMap([]);
                clearBusinessMessage();
                if (businesses.length === 0) {

                    showBusinessMessage(
                        'No se encontraron empresas.',
                        'info'
                    );

                } else {
// ==========================================
// CALCULAR ÁREA GEOGRÁFICA
// ==========================================

                    businessMapArea.setBusinesses(businesses);

                    initMap(businesses);
                }

                document.dispatchEvent(
                    new CustomEvent(
                        'business-manager:loaded',
                        {
                            detail: {
                                businesses,
                                total: businesses.length,
                                filters: {...businessFilters}
                            }
                        }
                    )
                );

                managerBusiness.data = businesses;
            },

            error: function (xhr, status, error) {

                if (
                    status === 'abort' ||
                    requestId !== businessRequestSequence
                ) {
                    return;
                }

                console.error('Error API:', {
                    status: xhr.status,
                    error,
                    response: xhr.responseJSON
                });

                showBusinessMessage(
                    xhr.responseJSON?.message ||
                    'Error al consultar empresas.',
                    'danger'
                );
            },

            complete: function () {

                if (requestId !== businessRequestSequence) {
                    return;
                }
                businessRequest = null;
                setBusinessLoading(false);
            }
        });

        return businessRequest;
    }

    /**
     * Actualizar filtros y consultar.
     */
    function updateBusinessFilters(filters = {}) {

        Object.assign(
            businessFilters,
            filters
        );

        return loadBusinesses();
    }

    /**
     * Filtrar por una o varias subcategorías.
     *
     * Ejemplos:
     * setBusinessSubcategories([76]);
     * setBusinessSubcategories([76, 80, 95]);
     * setBusinessSubcategories(null);
     */
    function setBusinessSubcategories(ids = null) {

        let subcategoryIds = null;

        if (Array.isArray(ids) && ids.length > 0) {
            subcategoryIds = ids
                .map(Number)
                .filter(Number.isInteger);
        }

        if (subcategoryIds?.length === 0) {
            subcategoryIds = null;
        }

        return updateBusinessFilters({
            subcategoryIds
        });
    }

    /**
     * Filtrar empresas por texto.
     */
    function searchBusinesses(searchQuery = '') {

        return updateBusinessFilters({
            searchQuery: String(searchQuery).trim()
        });
    }

    /**
     * Filtrar por recompensas canjeables.
     */
    function filterRedeemableRewards(enabled = null) {

        return updateBusinessFilters({
            onlyWithRedeemableRewards: enabled
        });
    }

    /**
     * Filtrar empresas con juegos activos.
     */
    function filterGamesActive(enabled = null) {

        return updateBusinessFilters({
            onlyWithGamesActive: enabled
        });
    }

    /**
     * Filtrar empresas aliadas.
     */
    function filterAlliedCompanies(enabled = null) {

        return updateBusinessFilters({
            onlyAlliedCompanies: enabled
        });
    }

    /**
     * Buscar alrededor de una ubicación.
     */
    function searchBusinessesNearby(
        latitude,
        longitude,
        radiusKm = radiusKmInit
    ) {

        const lat = Number(latitude);
        const lng = Number(longitude);
        const radius = Number(radiusKm);

        if (
            !Number.isFinite(lat) ||
            !Number.isFinite(lng) ||
            Math.abs(lat) > 90 ||
            Math.abs(lng) > 180 ||
            !Number.isFinite(radius) ||
            radius <= 0
        ) {
            console.error('Ubicación o radio inválidos.');
            return null;
        }

        return updateBusinessFilters({
            latitude: lat,
            longitude: lng,
            radiusKm: radius
        });
    }

    /**
     * Registrar eventos de filtros HTML.
     */
    function registerBusinessFilterEvents() {

        $(document)
            .off(
                'change.businessMap',
                '#business-subcategory-filter'
            )
            .on(
                'change.businessMap',
                '#business-subcategory-filter',
                function () {

                    const selected = $(this).val();

                    if (
                        !selected ||
                        selected === 'all'
                    ) {
                        setBusinessSubcategories(null);
                        return;
                    }

                    const ids = Array.isArray(selected)
                        ? selected
                        : [selected];

                    setBusinessSubcategories(ids);
                }
            );

        let searchTimer = null;

        $(document)
            .off(
                'input.businessMap',
                '#business-search'
            )
            .on(
                'input.businessMap',
                '#business-search',
                function () {

                    const value = $(this).val();

                    clearTimeout(searchTimer);

                    searchTimer = setTimeout(() => {
                        searchBusinesses(value);
                    }, 450);
                }
            );

        $(document)
            .off(
                'change.businessMap',
                '#business-rewards-filter'
            )
            .on(
                'change.businessMap',
                '#business-rewards-filter',
                function () {

                    filterRedeemableRewards(
                        this.checked ? true : null
                    );
                }
            );

        $(document)
            .off(
                'change.businessMap',
                '#business-games-filter'
            )
            .on(
                'change.businessMap',
                '#business-games-filter',
                function () {

                    filterGamesActive(
                        this.checked ? true : null
                    );
                }
            );

        $(document)
            .off(
                'change.businessMap',
                '#business-allied-filter'
            )
            .on(
                'change.businessMap',
                '#business-allied-filter',
                function () {

                    filterAlliedCompanies(
                        this.checked ? true : null
                    );
                }
            );

        $(document)
            .off(
                'click.businessMap',
                '#business-reset-filters'
            )
            .on(
                'click.businessMap',
                '#business-reset-filters',
                function (event) {

                    event.preventDefault();

                    resetBusinessFilters();
                }
            );
    }

    /**
     * Restaurar filtros iniciales.
     */
    function resetBusinessFilters() {

        Object.assign(businessFilters, {
            latitude: latitude,
            longitude: longitude,
            radiusKm: radiusKmInit,

            subcategoryIds: null,

            onlyWithRedeemableRewards: null,
            onlyWithGamesActive: null,
            onlyAlliedCompanies: null,

            searchQuery: ''
        });

        $('#business-subcategory-filter').val('all');
        $('#business-search').val('');

        $('#business-rewards-filter').prop('checked', false);
        $('#business-games-filter').prop('checked', false);
        $('#business-allied-filter').prop('checked', false);

        return loadBusinesses();
    }

    /**
     * Seleccionar una empresa.
     */
    function selectBusinessOnMap(id) {

        if (!businessMapInitialized) {
            return false;
        }

        return mapController.selectBusiness(id, {
            openDetails: true,
            fly: true,
            zoom: 17
        });
    }

    /**
     * Centrar una empresa.
     */
    function centerBusinessOnMap(id) {

        if (!businessMapInitialized) {
            return false;
        }

        return mapController.flyTo(id, 17);
    }

    /**
     * Mostrar indicador de carga.
     */
    /**
     * Controls the business map loading state,
     * blocking user interaction while businesses
     * are being requested and rendered.
     *
     * @param {boolean} loading
     */
    function setBusinessLoading(loading = false) {

        const isLoading = Boolean(loading);

        const $loading = $('#business-map-loading');

        const $managerMap = $loading.closest('.manager-map');

        const $map = $('#business-map');

        // ==========================================
        // LOADING OVERLAY
        // ==========================================

        $loading.toggleClass(
            'd-none',
            !isLoading
        );

        // ==========================================
        // BEM STATE
        // ==========================================

        $managerMap.toggleClass(
            'manager-map--loading',
            isLoading
        );

        // ==========================================
        // ACCESSIBILITY
        // ==========================================

        $managerMap.attr(
            'aria-busy',
            String(isLoading)
        );

        // ==========================================
        // BLOCK MAP INTERACTIONS
        // ==========================================

        $map.prop(
            'inert',
            isLoading
        );

    }

    /**
     * Mostrar mensajes.
     */
    function showBusinessMessage(message, type = 'info') {

        const allowedTypes = [
            'success',
            'info',
            'warning',
            'danger'
        ];

        const safeType = allowedTypes.includes(type)
            ? type
            : 'info';

        $('#business-map-message')
            .removeClass(
                'alert-success alert-info alert-warning alert-danger'
            )
            .addClass(`alert alert-${safeType}`)
            .text(message)
            .removeClass('d-none');
    }

    /**
     * Ocultar mensajes.
     */
    function clearBusinessMessage() {

        $('#business-map-message')
            .text('')
            .addClass('d-none');
    }

    /**
     * Recargar empresas.
     */
    function reloadBusinesses() {

        return loadBusinesses();
    }

    /**
     * Destruir administrador.
     */
    function destroyBusinessManager() {

        businessRequestSequence++;

        if (
            businessRequest &&
            businessRequest.readyState !== 4
        ) {
            businessRequest.abort();
        }

        businessRequest = null;

        $(document).off('.businessMap');

        mapController?.destroy();

        mapController = null;
        businessMapInitialized = false;
// ==========================================
// REMOVE MANUAL MAP SEARCH EVENTS
// ==========================================

        if (
            mapSearchState.map &&
            mapSearchState.handlers
        ) {
            mapSearchState.map.off(
                'dragstart',
                mapSearchState.handlers.dragstart
            );
        }

        $('#yapita-map-search').off(
            mapSearchState.namespace
        );

        mapSearchState.map = null;
        mapSearchState.handlers = null;

        clearPendingMapSearch();
        setBusinessLoading(false);
    }

    function initModalYapita() {
        YapitaRegisterModal.init();
    }

    function changeDataBrand($selected) {

        if (!$selected || !$selected.length) return;

        const zoneTitle = $selected.attr('data-zone-title');
        const zoneSource = $selected.attr('data-zone-source');

        const zoneColor = (
            $selected[0].style.getPropertyValue('--route-color') || '#445EF2'
        ).trim();
        $("#maskana-sheet-image").attr({
            src: zoneSource,
            alt: zoneTitle,

        })
            .css({
                'background': `color-mix(in srgb, ${zoneColor} 30%, transparent)`,
            });
        $("#maskana-sheet-title__value").text(zoneTitle)

        console.log('[Maskana] Brand actualizado:', {
            title: zoneTitle,
            source: zoneSource,
            color: zoneColor
        });
    }

    /**
     * Abre el modal de registro de Yapita.
     */
    async function openYapitaRegisterModal() {
        await initGoogleLoginButton();
        const modalElement = document.getElementById(
            'yapitaRegisterModal'
        );

        if (!modalElement) {
            console.warn('[Yapita] Modal de registro no encontrado');
            return;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(
            modalElement
        );

        modal.show();
    }


    function initFiltersRoutes() {
        $(document).on('click', '.routes-container__item', async function () {
            console.log("filters-routes")
            const $selected = $(this);
            const zoneId = parseInt($selected.data('zone-id'), 10);

            if (!Number.isInteger(zoneId)) {
                console.warn('ID de zona inválido');
                return;
            }

            // ==========================================
            // 1. EVITAR SELECCIONAR LA MISMA RUTA
            // ==========================================

            if ($selected.hasClass('routes-container__item--active')) {
                return;
            }

            // ==========================================
            // 2. ACTUALIZAR PARÁMETRO URL
            // ==========================================

            const url = new URL(window.location.href);

            url.searchParams.set('type', zoneId);

            window.history.pushState(
                {type: zoneId},
                '',
                url.toString()
            );

            // ==========================================
            // 3. QUITAR SELECCIÓN ANTERIOR
            // ==========================================

            $('.routes-container__item')
                .removeClass('routes-container__item--active')
                .attr('aria-pressed', 'false')
                .find('.routes-container__check, .routes-container__indicator')
                .remove();

            // ==========================================
            // 4. ACTIVAR NUEVA RUTA
            // ==========================================

            $selected
                .addClass('routes-container__item--active')
                .attr('aria-pressed', 'true')
                .append(`
            <span class="routes-container__check" aria-hidden="true">
                <i class="bi bi-check-circle-fill"></i>
            </span>
        `);
            changeDataBrand($selected);
            // ==========================================
            // 5. ACTUALIZAR EMPRESAS DEL MAPA
            // ==========================================

            try {
                await loadBusinesses();
            } catch (error) {
                console.error('Error al cargar empresas:', error);
            }

        });
    }


    function initManagerFilters({onApply} = {}) {

        const $panel = $('#manager-filters-panel');
        const $toggle = $('#manager-filters-toggle');
        const $close = $('#manager-filters-close');
        const $apply = $('#manager-filters-apply');
        const $reset = $('#business-reset-filters');

        const $search = $('#business-search');
        const $category = $('#business-category-filter');


        let previousFocus = null;

        // ==========================================
        // ABRIR PANEL
        // ==========================================

        function openFilters() {

            previousFocus = document.activeElement;

            $panel.addClass('manager-filters--open');


            $panel
                .attr('aria-hidden', 'false')
                .prop('inert', false);

            $toggle.attr('aria-expanded', 'true');

            $close.trigger('focus');
        }

        // ==========================================
        // CERRAR PANEL
        // ==========================================

        function closeFilters() {

            $panel.removeClass('manager-filters--open');


            $panel
                .attr('aria-hidden', 'true')
                .prop('inert', true);

            $toggle.attr('aria-expanded', 'false');

            if (previousFocus?.isConnected) {
                previousFocus.focus();
            }
        }

        // ==========================================
        // APLICAR FILTROS
        // ==========================================

        function applyFilters() {

            const selectedValue = $category.val() || 'all';

            const selectedId = Number(selectedValue);

            businessFilters.subcategoryIds =
                selectedValue === 'all' ||
                !Number.isInteger(selectedId) ||
                selectedId <= 0
                    ? []
                    : [selectedId];

            businessFilters.searchQuery =
                String($search.val() || '').trim();

            const params = buildBusinessRequestParams();

            console.log('Filtros aplicados:', params);

            closeFilters();

            if (typeof onApply === 'function') {
                onApply(params);
            }
        }

        // ==========================================
        // LIMPIAR FILTROS
        // ==========================================

        function resetFilters() {

            $search.val('');

            $category
                .val('all')
                .trigger('change.select2');

            businessFilters.subcategoryIds = [];
            businessFilters.searchQuery = '';

            // Limpiar los campos, sin consultar todavía.
            // La consulta se ejecuta con Aplicar filtros.
        }

        // ==========================================
        // EVENTOS
        // ==========================================

        $toggle
            .off('click.managerFilters')
            .on('click.managerFilters', openFilters);

        $close
            .off('click.managerFilters')
            .on('click.managerFilters', closeFilters);


        $apply
            .off('click.managerFilters')
            .on('click.managerFilters', applyFilters);

        $reset
            .off('click.managerFilters')
            .on('click.managerFilters', resetFilters);

        $(document)
            .off('keydown.managerFilters')
            .on('keydown.managerFilters', function (event) {

                if (
                    event.key === 'Escape' &&
                    $panel.hasClass('manager-filters--open')
                ) {
                    closeFilters();
                }

                if (
                    event.key === 'Tab' &&
                    $panel.hasClass('manager-filters--open')
                ) {
                    const focusable = $panel
                        .find(
                            'button:not(:disabled), ' +
                            'input:not(:disabled), ' +
                            'select:not(:disabled), ' +
                            '[tabindex]:not([tabindex="-1"])'
                        )
                        .filter(':visible')
                        .toArray();

                    if (!focusable.length) return;

                    const first = focusable[0];
                    const last = focusable[focusable.length - 1];

                    if (
                        event.shiftKey &&
                        document.activeElement === first
                    ) {
                        event.preventDefault();
                        last.focus();
                    } else if (
                        !event.shiftKey &&
                        document.activeElement === last
                    ) {
                        event.preventDefault();
                        first.focus();
                    }
                }
            });

        return {
            open: openFilters,
            close: closeFilters,
            apply: applyFilters,
            reset: resetFilters
        };
    }

    function showAlert(message, type = 'success', duration = 4000) {

        const container = document.getElementById(
            'maskana-alert-container'
        );

        if (!container) return;

        const allowedTypes = [
            'success', 'danger', 'warning', 'info', 'primary'
        ];

        if (!allowedTypes.includes(type)) {
            type = 'info';
        }

        const alert = document.createElement('div');

        alert.className = `
        alert alert-${type}
        alert-dismissible fade show shadow-sm
    `;

        alert.setAttribute('role', 'alert');

        // Evita interpretar HTML recibido como mensaje.
        const text = document.createElement('span');
        text.textContent = message;

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'btn-close';
        close.setAttribute('data-bs-dismiss', 'alert');
        close.setAttribute('aria-label', 'Cerrar');

        alert.append(text, close);
        container.appendChild(alert);

        const instance = bootstrap.Alert.getOrCreateInstance(alert);

        if (duration > 0) {
            setTimeout(() => {
                if (alert.isConnected) {
                    instance.close();
                }
            }, duration);
        }
    }


    async function updateLocationBusinessMaskana(params) {

        const url = $('#update-location-business-maskana-action').val();

        // ==========================================
        // VALIDAR ENDPOINT
        // ==========================================

        if (!url) {

            console.error(
                'No existe #update-location-business-maskana-action'
            );

            showAlert(
                'No se encontró la ruta para actualizar la ubicación.',
                'danger',
                5000
            );

            return null;
        }


        // ==========================================
        // PETICIÓN AJAX
        // ==========================================
        var tokenInformation = $('meta[name="csrf-token"]').attr('content');

        return $.ajax({

            url: url,
            type: 'POST',

            dataType: 'json',
            contentType: 'application/json; charset=utf-8',

            data: JSON.stringify(params),

            timeout: 30000,

            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': tokenInformation

            },

            // ======================================
            // ANTES DE ENVIAR
            // ======================================

            beforeSend: function () {

                console.log(
                    '[Maskana] Actualizando ubicación:',
                    params
                );
            },

            // ======================================
            // RESPUESTA EXITOSA
            // ======================================

            success: function (response) {

                console.log(
                    '[Maskana] Respuesta:',
                    response
                );

                if (response.success === true) {

                    showAlert(
                        response.msj ||
                        'Ubicación actualizada correctamente.',
                        'success',
                        4000
                    );

                    // Notificar a otros módulos de Maskana.
                    document.dispatchEvent(
                        new CustomEvent(
                            'business:location:saved',
                            {
                                detail: response.data || null
                            }
                        )
                    );

                } else {

                    showAlert(
                        response.msj ||
                        'No se pudo actualizar la ubicación.',
                        'danger',
                        5000
                    );
                }
            },

            // ======================================
            // MANEJAR ERRORES
            // ======================================

            error: function (xhr, status, error) {

                console.error(
                    '[Maskana] Error al actualizar ubicación:',
                    {
                        httpStatus: xhr.status,
                        status: status,
                        error: error,
                        response: xhr.responseJSON
                    }
                );

                const response = xhr.responseJSON || {};

                let message = response.msj ||
                    response.message ||
                    'Ocurrió un error al actualizar la ubicación.';

                switch (xhr.status) {

                    // ----------------------------------
                    // ERROR DE VALIDACIÓN
                    // ----------------------------------
                    case 422:

                        const validationErrors = response.errors || {};

                        const messages = Object.values(validationErrors)
                            .flat()
                            .map(item => String(item));

                        if (messages.length > 0) {

                            message += '\n' + messages.join('\n');
                        }

                        break;

                    // ----------------------------------
                    // NO AUTENTICADO
                    // ----------------------------------
                    case 401:

                        message =
                            'Tu sesión ha expirado o necesitas iniciar sesión.';

                        break;

                    // ----------------------------------
                    // SIN PERMISOS
                    // ----------------------------------
                    case 403:

                        message =
                            'No tienes permisos para modificar esta empresa.';

                        break;

                    // ----------------------------------
                    // EMPRESA NO ENCONTRADA
                    // ----------------------------------
                    case 404:

                        message =
                            'No se encontró la empresa que deseas actualizar.';

                        break;

                    // ----------------------------------
                    // ERROR DEL SERVIDOR
                    // ----------------------------------
                    case 500:

                        message =
                            'Ocurrió un error interno al guardar la ubicación.';

                        break;

                    // ----------------------------------
                    // OTROS ERRORES
                    // ----------------------------------
                    default:

                        if (status === 'timeout') {

                            message =
                                'La solicitud tardó demasiado. Intenta nuevamente.';

                        } else if (status === 'abort') {

                            return;

                        } else if (xhr.status === 0) {

                            message =
                                'No se pudo conectar con el servidor. Verifica tu conexión.';
                        }

                        break;
                }

                showAlert(
                    message,
                    'danger',
                    7000
                );
            },

            // ======================================
            // FINALIZAR PETICIÓN
            // ======================================

            complete: function () {

                businessRequest = null;

                console.log(
                    '[Maskana] Solicitud de actualización finalizada.'
                );
            }

        });

        return businessRequest;
    }

</script>
