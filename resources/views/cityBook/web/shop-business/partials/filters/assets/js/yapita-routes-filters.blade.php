
<script>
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

        init(options = {}) {

            this.cancel();

            this.config = $.extend(true, {}, {

                // ENDPOINT
                endpoint: null,
                endpointSelector: null,

                // AJAX
                method: 'POST',
                dataType: 'json',
                csrfSelector: 'meta[name="csrf-token"]',

                // PAGINATION
                pagination: {
                    current: 1,
                    rowCount: 10
                },

                // LOCATION PROVIDER
                getLocation: () => null,

                // DEFAULT FILTERS
                filters: {
                    searchPhrase: '',
                    radiusKm: null,
                    type_shortcut: [],
                    adventure_type: []
                },

                // ADDITIONAL BACKEND PARAMETERS
                extraParams: {},

                // CALLBACKS
                onSuccess: null,
                onError: null,
                onComplete: null,

                debug: false,
                onStart: null,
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

        buildFormData(filters = {}) {

            const config = this.config;

            const formData = new FormData();

            const params = {
                ...config.filters,
                ...filters
            };

            // PAGINATION
            formData.set(
                'current',
                String(
                    params.current ??
                    config.pagination.current
                )
            );

            formData.set(
                'rowCount',
                String(
                    params.rowCount ??
                    config.pagination.rowCount
                )
            );

            // SEARCH
            formData.set(
                'searchPhrase',
                String(params.searchPhrase ?? '').trim()
            );

            // GEOGRAPHICAL FILTERS
            const location = (
                typeof config.getLocation === 'function'
                    ? config.getLocation()
                    : null
            ) || {};

            const latitude =
                params.latitude ?? location.latitude;

            const longitude =
                params.longitude ?? location.longitude;

            const radiusKm = params.radiusKm;

            const hasLocation = (
                latitude !== null &&
                latitude !== undefined &&
                latitude !== '' &&
                longitude !== null &&
                longitude !== undefined &&
                longitude !== '' &&
                radiusKm !== null &&
                radiusKm !== undefined &&
                radiusKm !== '' &&
                Number.isFinite(Number(latitude)) &&
                Number.isFinite(Number(longitude)) &&
                Number.isFinite(Number(radiusKm)) &&
                Number(latitude) >= -90 &&
                Number(latitude) <= 90 &&
                Number(longitude) >= -180 &&
                Number(longitude) <= 180 &&
                Number(radiusKm) > 0
            );

            if (hasLocation) {

                formData.set('latitude', String(latitude));
                formData.set('longitude', String(longitude));
                formData.set('radiusKm', String(radiusKm));
            }

            // ROUTE FILTERS
            formData.set(
                'type_shortcut',
                this.serializeValue(params.type_shortcut)
            );

            formData.set(
                'adventure_type',
                this.serializeValue(params.adventure_type)
            );

            // ADDITIONAL FILTERS
            // Reserved keys are controlled above.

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
            this.config.onStart?.(filters);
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
