
<script id="routes-request">
    // ==========================================
    // YAPITA - ROUTES REQUEST MANAGER
    // ==========================================

    const YapitaRoutesRequest = {

        config: null,
        request: null,
        requestVersion: 0,

        // ======================================
        // INITIALIZATION
        // ======================================

        // ==========================================================
// YAPITA ROUTES REQUEST - INITIALIZATION
// ==========================================================

        init(options = {}) {

            this.cancel();

            this.config = $.extend(true, {}, {

                // ==========================================
                // ENDPOINT
                // ==========================================

                endpoint: null,

                endpointSelector: null,

                // ==========================================
                // AJAX
                // ==========================================

                method: 'POST',

                dataType: 'json',

                csrfSelector: 'meta[name="csrf-token"]',

                // ==========================================
                // PAGINATION
                // ==========================================

                pagination: {

                    current: 1,

                    rowCount: 10

                },

                // ==========================================
                // DYNAMIC PROVIDERS
                // ==========================================

                getLocation: () => null,

                getRadiusKm: () => getMapSearchRadius(),

                // ==========================================
                // DEFAULT FILTERS
                // ==========================================

                filters: {

                    searchPhrase: '',

                    radiusKm: null,

                    type_shortcut: [],

                    adventure_type: []

                },

                // ==========================================
                // ADDITIONAL BACKEND PARAMETERS
                // ==========================================

                extraParams: {},

                // ==========================================
                // CALLBACKS
                // ==========================================

                onStart: null,

                onSuccess: null,

                onError: null,

                onComplete: null,

                // ==========================================
                // DEBUG
                // ==========================================

                debug: false

            }, options);

            return this;

        },

        // ======================================
        // GET ENDPOINT
        // ======================================

        getEndpoint() {

            const config = this.config || {};

            if (config.endpoint) {
                return String(config.endpoint).trim();
            }

            if (config.endpointSelector) {

                return String(
                    $(config.endpointSelector).val() || ''
                ).trim();
            }

            return '';
        },

        // ======================================
        // SERIALIZE FORM VALUE
        // ======================================

        serializeValue(value) {

            if (Array.isArray(value)) {
                return value.join(',');
            }

            if (typeof value === 'boolean') {
                return value ? 'true' : 'false';
            }

            if (value === null || value === undefined) {
                return '';
            }

            if (typeof value === 'object') {
                return JSON.stringify(value);
            }

            return String(value);
        },

        // ======================================
        // APPEND FORM DATA VALUES
        // ======================================

        appendParams(formData, params = {}) {

            Object.entries(params).forEach(
                ([key, value]) => {

                    if (
                        value === undefined ||
                        value === null
                    ) {
                        return;
                    }

                    formData.set(
                        key,
                        this.serializeValue(value)
                    );
                }
            );

            return formData;
        },

        // ======================================
        // BUILD FORM DATA
        // ======================================

        // ==========================================================
// COMPONENT: YAPITA ROUTES REQUEST
// METHOD: BUILD FORM DATA
// ==========================================================

        buildFormData(filters = {}) {

            const config = this.config;

            const formData = new FormData();

            // ======================================================
            // 1. MERGE FILTERS
            // ======================================================

            const params = {

                ...config.filters,

                ...filters

            };

            // ======================================================
            // 2. NUMBER VALIDATION
            // ======================================================

            const normalizeNumber = value => {

                if (

                    value === null ||

                    value === undefined ||

                    String(value).trim() === ''

                ) {

                    return null;

                }

                const number = Number(value);

                return Number.isFinite(number)

                    ? number

                    : null;

            };

            const normalizeRadius = value => {

                const radius = normalizeNumber(value);

                return radius !== null && radius > 0

                    ? radius

                    : null;

            };

            const normalizePositiveInteger = value => {

                const number = normalizeNumber(value);

                return Number.isInteger(number) && number > 0

                    ? number

                    : null;

            };

            // ======================================================
            // 3. PAGINATION
            // ======================================================

            const current =

                normalizePositiveInteger(params.current)

                ?? normalizePositiveInteger(config.pagination.current)

                ?? 1;

            const rowCount =

                normalizePositiveInteger(params.rowCount)

                ?? normalizePositiveInteger(config.pagination.rowCount)

                ?? 10;

            formData.set('current', String(current));

            formData.set('rowCount', String(rowCount));

            // ======================================================
            // 4. SEARCH PHRASE
            // ======================================================

            const searchPhrase = String(

                params.searchPhrase ?? ''

            ).trim();

            formData.set('searchPhrase', searchPhrase);

            // ======================================================
            // 5. LOCATION PROVIDER
            // ======================================================

            const location = (

                typeof config.getLocation === 'function'

                    ? config.getLocation()

                    : null

            ) || {};

            // ======================================================
            // 6. RESOLVE SEARCH CENTER
            // ======================================================

            const latitude =

                normalizeNumber(params.latitude)

                ?? normalizeNumber(location.latitude);

            const longitude =

                normalizeNumber(params.longitude)

                ?? normalizeNumber(location.longitude);

            // ======================================================
            // 7. RESOLVE SEARCH RADIUS
            // ======================================================

            // PRIORITY 1:
            // Radius received by the current request.
            // Preserves the radius during infinite scrolling.

            const receivedRadius =

                normalizeRadius(filters.radiusKm);

            // PRIORITY 2:
            // Current applied radius in YapitaBusinessFilter.

            const radiusKm =

                receivedRadius

                ?? normalizeRadius(config.getRadiusKm?.())

                ?? normalizeRadius(config.filters.radiusKm)

                ?? normalizeRadius(radiusKmInit);

            // ======================================================
            // 8. VALIDATE GEOGRAPHICAL FILTERS
            // ======================================================

            const hasLocation = (

                latitude !== null &&

                longitude !== null &&

                radiusKm !== null &&

                latitude >= -90 &&

                latitude <= 90 &&

                longitude >= -180 &&

                longitude <= 180

            );

            // ======================================================
            // 9. APPEND GEOGRAPHICAL FILTERS
            // ======================================================

            if (hasLocation) {

                formData.set(

                    'latitude',

                    String(latitude)

                );

                formData.set(

                    'longitude',

                    String(longitude)

                );

                formData.set(

                    'radiusKm',

                    String(radiusKm)

                );

            }

            // ======================================================
            // 10. ROUTE FILTERS
            // ======================================================

            formData.set(

                'type_shortcut',

                this.serializeValue(

                    params.type_shortcut ?? []

                )

            );

            formData.set(

                'adventure_type',

                this.serializeValue(

                    params.adventure_type ?? []

                )

            );

            // ======================================================
            // 11. RESERVED PARAMETERS
            // ======================================================

            const reserved = new Set([

                'current',

                'rowCount',

                'searchPhrase',

                'latitude',

                'longitude',

                'radiusKm',

                'type_shortcut',

                'adventure_type'

            ]);

            // ======================================================
            // 12. ADDITIONAL PARAMETERS
            // ======================================================

            const additional = {

                ...config.extraParams,

                ...params

            };

            Object.entries(additional).forEach(

                ([key, value]) => {

                    if (reserved.has(key)) {

                        return;

                    }

                    this.appendParams(formData, {

                        [key]: value

                    });

                }

            );

            // ======================================================
            // 13. DEBUG
            // ======================================================

            if (config.debug) {

                console.groupCollapsed(

                    '[Yapita Routes Request] Build FormData'

                );

                console.table({

                    current,

                    rowCount,

                    searchPhrase,

                    latitude,

                    longitude,

                    receivedRadius: filters.radiusKm,

                    configuredRadius: config.filters.radiusKm,

                    initialRadius: radiusKmInit,

                    resolvedRadius: radiusKm,

                    hasLocation

                });

                console.log(

                    'Final API Parameters:',

                    Object.fromEntries(formData.entries())

                );

                if (!hasLocation) {

                    console.warn(

                        '[Yapita Routes Request] Invalid search area.'

                    );

                }

                console.groupEnd();

            }

            // ======================================================
            // 14. RETURN REQUEST DATA
            // ======================================================

            return formData;

        },

        // ======================================
        // LOAD ROUTES
        // ======================================

        load(filters = {}, onSuccess = null) {

            if (!this.config) {

                console.error(
                    '[Yapita Routes] Ejecuta init() primero.'
                );

                return null;
            }

            const endpoint = this.getEndpoint();

            if (!endpoint) {

                console.error(
                    '[Yapita Routes] Endpoint no configurado.'
                );

                return null;
            }

            // INVALIDATE PREVIOUS REQUEST
            const version = ++this.requestVersion;

            if (this.request) {
                this.request.abort();
                this.request = null;
            }

            const formData = this.buildFormData(filters);

            if (this.config.debug) {

                console.log(
                    '[Yapita Routes] Endpoint:',
                    endpoint
                );

                console.log(
                    '[Yapita Routes] FormData:',
                    Object.fromEntries(formData.entries())
                );
            }

            const headers = {};

            const csrfToken = $(
                this.config.csrfSelector
            ).attr('content');

            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }
            const requestParams = Object.fromEntries(

                formData.entries()

            );

            this.config.onStart?.(requestParams);
            // ==================================
            // AJAX
            // ==================================

            const request = $.ajax({

                url: endpoint,

                type: this.config.method,

                data: formData,

                processData: false,

                contentType: false,

                dataType: this.config.dataType,

                headers: headers

            });

            this.request = request;

            request.done(response => {

                if (version !== this.requestVersion) {
                    return;
                }

                const result = response?.data ?? response;

                if (
                    !result ||
                    result.success === false ||
                    !Array.isArray(result.rows)
                ) {

                    const error = new Error(
                        'Respuesta de rutas inválida.'
                    );

                    console.error(
                        '[Yapita Routes]',
                        error.message,
                        response
                    );

                    this.config.onError?.(
                        error,
                        response
                    );

                    return;
                }

                if (this.config.debug) {

                    console.log(
                        '[Yapita Routes] Result:',
                        result
                    );
                }

                this.config.onSuccess?.(result);

                if (typeof onSuccess === 'function') {
                    onSuccess(result);
                }

            });

            request.fail((xhr, status) => {

                if (
                    status === 'abort' ||
                    version !== this.requestVersion
                ) {
                    return;
                }

                console.error(
                    '[Yapita Routes] Error:',
                    xhr.status,
                    xhr.responseText
                );

                this.config.onError?.(xhr, status);
            });

            request.always(() => {

                if (version !== this.requestVersion) {
                    return;
                }

                this.request = null;

                this.config.onComplete?.();
            });

            return request;
        },

        // ======================================
        // CANCEL
        // ======================================

        cancel() {

            this.requestVersion++;

            if (this.request) {
                this.request.abort();
                this.request = null;
            }

            return this;
        },

        // ======================================
        // DESTROY
        // ======================================

        destroy() {

            this.cancel();

            this.config = null;

            return this;
        }
    };
</script>
