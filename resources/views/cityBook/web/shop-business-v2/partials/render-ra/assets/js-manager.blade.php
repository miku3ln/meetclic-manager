<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.4.0/model-viewer.min.js"></script>
<script id="view-data-render-js">
    const ViewDataRender = (() => {
        const defaults = {
            trigger: '.view-data-render',
            sourceAttribute: 'data-source-rd_src_glb',
            titleAttribute: 'data-source-title',
            iosSourceAttribute: 'data-source-rd_src_usdz',
            title: 'Explorar en 3D',
            showTechnicalErrors: false,

            technical: {

                // Abrir siempre la información técnica.
                autoOpen: false,

                // Abrir cuando AR no esté disponible.
                openWhenARUnavailable: true,

                // Abrir cuando existan advertencias.
                openOnWarnings: true,

                // Abrir cuando exista un error.
                openOnError: true,

                // Mostrar información en consola.
                consoleLog: true,

                // Cantidad máxima de eventos almacenados.
                maxEvents: 15

            },
            normalizeLocalhost: true,
            timeouts: {library: 10000, model: 60000, ar: 20000, diagnostic: 8000},
            model: {
                ar: true,
                showARButton: true,
                showARButtonWhenUnsupported: false,
                requireSecureContext: true,
                arModes: ['webxr', 'scene-viewer', 'quick-look'],
                arPlacement: 'floor', arScale: 'auto', autoRotate: true,
                autoplay: true, cameraControls: true, shadowIntensity: 1,
                exposure: 1, arButtonText: 'Ver en mi espacio'
            },
            callbacks: {
                onClick: null, onOpen: null, onReady: null, onProgress: null,
                onError: null, onARStatus: null, onClose: null
            }
        };

        function getARAvailability2(s = session) {

            const reasons = [];

            if (!s) {

                return {

                    visible: false,

                    canActivate: false,

                    code: 'SESSION_NOT_AVAILABLE',

                    reasons: ['SESSION_NOT_AVAILABLE'],

                    message: 'No existe una sesión activa.'

                };

            }

            const settings = s.options.model;

            const model = s.model;

            const userAgent = navigator.userAgent;

            const isAndroid = /Android/i.test(userAgent);

            const isIOS =

                /iPhone|iPad|iPod/i.test(userAgent) ||

                (
                    navigator.platform === 'MacIntel' &&
                    navigator.maxTouchPoints > 1
                );

            const isMobile = isAndroid || isIOS;

            const secureContext = window.isSecureContext === true;

            const libraryAvailable = Boolean(
                customElements.get('model-viewer')
            );

            const modelReady =

                s.modelPhase === 'ready' &&

                model?.loaded === true;

            const canActivateAR =

                model?.canActivateAR === true;

            const hasActivationMethod =

                typeof model?.activateAR === 'function';

            const validModes = [

                'webxr',

                'scene-viewer',

                'quick-look'

            ];

            const arModes = (

                Array.isArray(settings.arModes)

                    ? settings.arModes

                    : String(settings.arModes || '')
                        .split(/\s+/)

            ).filter(mode => validModes.includes(mode));

            // ==========================================
            // VALIDATE CONFIGURATION
            // ==========================================

            if (settings.ar === false) {

                reasons.push('AR_DISABLED');

            }

            if (settings.showARButton === false) {

                reasons.push('AR_BUTTON_DISABLED');

            }

            if (!arModes.length) {

                reasons.push('AR_MODES_NOT_CONFIGURED');

            }

            // ==========================================
            // VALIDATE RESOURCE
            // ==========================================

            if (!s.data.src) {

                reasons.push('INVALID_RESOURCE');

            }

            if (

                location.protocol === 'https:' &&

                /^http:/.test(s.data.src || '')

            ) {

                reasons.push('MIXED_CONTENT');

            }

            // ==========================================
            // VALIDATE SECURITY
            // ==========================================

            if (

                settings.requireSecureContext === true &&

                !secureContext

            ) {

                reasons.push('INSECURE_CONTEXT');

            }

            // ==========================================
            // VALIDATE LIBRARY
            // ==========================================

            if (!libraryAvailable) {

                reasons.push('LIBRARY_NOT_AVAILABLE');

            }

            // ==========================================
            // VALIDATE MODEL
            // ==========================================

            if (!modelReady) {

                reasons.push('MODEL_NOT_READY');

            }

            if (!hasActivationMethod) {

                reasons.push('AR_API_NOT_AVAILABLE');

            }

            // ==========================================
            // VALIDATE DEVICE CAPABILITY
            // ==========================================

            if (!canActivateAR) {

                reasons.push('AR_NOT_SUPPORTED');

            }

            // ==========================================
            // HUMAN READABLE MESSAGES
            // ==========================================

            const messages = {

                AR_DISABLED:
                    'La realidad aumentada está desactivada.',

                AR_BUTTON_DISABLED:
                    'El botón de realidad aumentada está desactivado.',

                AR_MODES_NOT_CONFIGURED:
                    'No existen modos de realidad aumentada configurados.',

                INVALID_RESOURCE:
                    'No existe un archivo 3D válido.',

                MIXED_CONTENT:
                    'El modelo utiliza una conexión HTTP no segura.',

                INSECURE_CONTEXT:
                    'Se requiere una conexión segura para utilizar esta función.',

                LIBRARY_NOT_AVAILABLE:
                    'No se pudo iniciar el visor 3D.',

                MODEL_NOT_READY:
                    'El modelo 3D todavía no está disponible.',

                AR_API_NOT_AVAILABLE:
                    'La función de realidad aumentada no está disponible.',

                AR_NOT_SUPPORTED:
                    'No se detectó compatibilidad con realidad aumentada.'

            };

            // ==========================================
            // FINAL DECISION
            // ==========================================

            const canActivate = reasons.length === 0;

            const visible =

                settings.ar !== false &&

                settings.showARButton !== false &&

                modelReady &&

                (

                    canActivate ||

                    settings.showARButtonWhenUnsupported === true

                );

            const code = canActivate

                ? 'AR_AVAILABLE'

                : reasons[0];

            return {

                visible,

                canActivate,

                code,

                reasons,

                message: canActivate

                    ? 'Realidad aumentada disponible.'

                    : messages[code] ||
                    'Realidad aumentada no disponible.',

                device: {

                    platform: isAndroid

                        ? 'ANDROID'

                        : isIOS

                            ? 'IOS'

                            : 'OTHER',

                    isAndroid,

                    isIOS,

                    isMobile,

                    secureContext,

                    online: navigator.onLine,

                    webXRAvailable: Boolean(navigator.xr)

                },

                capabilities: {

                    libraryAvailable,

                    modelReady,

                    canActivateAR,

                    hasActivationMethod,

                    arModes

                },

                source: s.data.src,

                iosSource: s.data.iosSrc

            };

        }
        function getARAvailability(s = session) {

            const settings = s?.options?.model || {};
            const model = s?.model;

            const reasons = [];
            const warnings = [];

            const ua = navigator.userAgent;

            const isIOS =
                /iPhone|iPad|iPod/i.test(ua) ||
                (
                    navigator.platform === 'MacIntel' &&
                    navigator.maxTouchPoints > 1
                );

            const isAndroid = /Android/i.test(ua);

            const isMobile = isIOS || isAndroid;

            const secureContext =
                window.isSecureContext === true;

            const libraryAvailable = Boolean(
                customElements.get('model-viewer')
            );

            const modelReady =
                s?.modelPhase === 'ready' &&
                model?.loaded === true;

            const nativeSupported =
                model?.canActivateAR === true;

            const hasActivationMethod =
                typeof model?.activateAR === 'function';

            // ==========================================
            // VALIDACIONES OBLIGATORIAS
            // ==========================================

            if (!s) {
                reasons.push('SESSION_NOT_AVAILABLE');
            }

            if (settings.ar === false) {
                reasons.push('AR_DISABLED');
            }

            if (settings.showARButton === false) {
                reasons.push('AR_BUTTON_DISABLED');
            }

            if (!libraryAvailable) {
                reasons.push('LIBRARY_NOT_AVAILABLE');
            }

            if (!modelReady) {
                reasons.push('MODEL_NOT_READY');
            }

            if (!hasActivationMethod) {
                reasons.push('AR_API_NOT_AVAILABLE');
            }

            if (!nativeSupported) {
                reasons.push('AR_NOT_SUPPORTED');
            }

            // ==========================================
            // DIAGNÓSTICOS NO BLOQUEANTES
            // ==========================================

            if (!secureContext) {
                warnings.push('INSECURE_CONTEXT');
            }

            // ==========================================
            // DISPONIBILIDAD FINAL
            // ==========================================

            const canActivate = reasons.length === 0;

            const visible = canActivate;

            const code = canActivate
                ? 'AR_AVAILABLE'
                : reasons[0];

            const messages = {

                SESSION_NOT_AVAILABLE:
                    'No existe una sesión activa.',

                AR_DISABLED:
                    'Realidad aumentada desactivada.',

                AR_BUTTON_DISABLED:
                    'Botón AR desactivado.',

                LIBRARY_NOT_AVAILABLE:
                    'Librería no disponible.',

                MODEL_NOT_READY:
                    'Modelo 3D cargando.',

                AR_API_NOT_AVAILABLE:
                    'API de realidad aumentada no disponible.',

                AR_NOT_SUPPORTED:
                    'Realidad aumentada no disponible.',

                AR_AVAILABLE:
                    'Realidad aumentada disponible.'

            };

            return {

                visible,
                canActivate,
                nativeSupported,

                code,
                reasons,
                warnings,

                message: messages[code],

                device: {

                    platform: isIOS
                        ? 'IOS'
                        : isAndroid
                            ? 'ANDROID'
                            : 'OTHER',

                    isIOS,
                    isAndroid,
                    isMobile,
                    secureContext,

                    online: navigator.onLine,

                    webXRAvailable: Boolean(navigator.xr)

                },

                capabilities: {

                    libraryAvailable,
                    modelReady,
                    hasActivationMethod,

                    canActivateAR: nativeSupported

                },

                source: s?.data?.src,

                iosSource: s?.data?.iosSrc

            };

        }
        function mergeConfig(base, options = {}) {

            return {

                ...base,
                ...options,

                model: {
                    ...base.model,
                    ...options.model
                },

                technical: {
                    ...base.technical,
                    ...options.technical
                },

                timeouts: {
                    ...base.timeouts,
                    ...options.timeouts
                },

                callbacks: {
                    ...base.callbacks,
                    ...options.callbacks
                }

            };

        }

        let config = mergeConfig(defaults);
        let container = null, session = null;
        const buttonConfigurations = new WeakMap();
        const find = role => container?.querySelector('[data-role="' + role + '"]');
        const current = s => session === s;

        function response(success, message, code, data = null, extra = {}) {
            return {success, message, code, data, ...extra};
        }

        function emit(name, result, options = config) {
            try {
                return options.callbacks[name]?.(result);
            } catch (error) {
                console.error('[ViewDataRender] Callback:', name, error);
            }
        }

        function configure(options = {}) {
            config = mergeConfig(config, options);
            return config;
        }

        function register(button, options = {}) {
            if (typeof button === 'string') button = document.querySelector(button);
            if (button?.jquery) button = button[0];
            if (!(button instanceof HTMLElement)) return false;
            buttonConfigurations.set(button, options);
            return true;
        }

        function getData(button, options = config) {
            return {
                id: button.id || null,
                title: button.getAttribute(options.titleAttribute) || options.title,
                src: button.getAttribute(options.sourceAttribute) || '',
                iosSrc: button.getAttribute(options.iosSourceAttribute) || null,
                element: button
            };
        }

        function getResourceUrl(value, extensions = ['glb', 'gltf'], options = config) {
            if (typeof value !== 'string' || !value.trim()) return '';
            try {
                const url = new URL(value.trim(), document.baseURI);
                if (!['http:', 'https:'].includes(url.protocol)) return '';
                if (options.normalizeLocalhost &&
                    ['localhost', '127.0.0.1', '[::1]'].includes(url.hostname)) {
                    url.protocol = location.protocol;
                    url.hostname = location.hostname;
                    url.port = location.port;
                }
                return extensions.some(ext => url.pathname.toLowerCase().endsWith('.' + ext))
                    ? url.href : '';
            } catch {
                return '';
            }
        }

        function createViewer() {
            container = document.createElement('dialog');
            container.id = 'vdr-viewer';
            container.className = 'vdr-viewer';
            container.setAttribute('aria-labelledby', 'vdr-viewer-title');
            container.innerHTML = `
            <header class="vdr-viewer__header">
                <h3 id="vdr-viewer-title" class="vdr-viewer__title" data-role="title"></h3>
                <button type="button" class="vdr-viewer__close" data-role="close" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            </header>
            <div class="vdr-viewer__content">
                <div data-role="content" style="width:100%;height:100%"></div>
                <button type="button" class="vdr-viewer__ar-button" data-role="ar" hidden><i class="bi bi-camera"></i><span data-role="ar-label"></span></button>
            </div>
            <div class="vdr-viewer__status" data-role="status" role="status" aria-live="polite" hidden>
                <span data-role="status-text"></span>
            </div>
            <details class="vdr-viewer__technical" data-role="technical" hidden>
                <summary>Información técnica</summary>
                <pre data-role="technical-text"></pre>
                <button type="button" class="vdr-viewer__action" data-role="probe">Comprobar archivo</button>
            </details>
            <footer class="vdr-viewer__footer">
                <span><i class="bi bi-hand-index-thumb"></i> Desliza para girar y pellizca para acercar.</span>
            </footer>`;
            document.body.append(container);
        }

        function setStatus(message = '', phase = 'info') {
            find('status-text').textContent = message;
            find('status').hidden = !message;
            find('status').dataset.phase = phase;
            find('status').setAttribute('aria-busy', String(phase === 'loading'));
        }

        function diagnostics(s, error = null) {
            const ua = navigator.userAgent;
            const m = s.model;
            return {
                platform: /Android/i.test(ua) ? 'ANDROID' :
                    (/iPhone|iPad|iPod/i.test(ua) ||
                        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)) ? 'IOS' : 'OTHER',
                userAgent: ua, secureContext: window.isSecureContext,
                online: navigator.onLine, webXRAvailable: Boolean(navigator.xr),
                modelViewerAvailable: Boolean(customElements.get('model-viewer')),
                modelLoaded: m?.loaded === true, canActivateAR: m?.canActivateAR === true,
                arModes: m?.getAttribute('ar-modes'), arStatus: m?.getAttribute('ar-status'),
                source: s.data.src, originalSource: s.originalSource, iosSource: s.data.iosSrc,
                mixedContent: location.protocol === 'https:' && /^http:/.test(s.data.src || ''),
                modelPhase: s.modelPhase, arPhase: s.arPhase,
                errorType: error?.type || error?.name || null,
                errorMessage: error?.sourceError?.message || error?.message || null,
                resourceCheck: s.resourceCheck || null,
                arAvailability: getARAvailability(s)
            };
        }
        function renderTechnicalInformation(s, result, callback) {

            if (!current(s)) {
                return;
            }

            const panel = find('technical');
            const content = find('technical-text');

            if (!panel || !content) {
                return;
            }

            const enabled =
                s.options.showTechnicalErrors === true;

            panel.hidden = !enabled;

            if (!enabled) {
                return;
            }

            if (callback === 'onProgress') {
                return;
            }

            const settings = s.options.technical || {};

            const diagnostic = result.diagnostics || {};

            const availability =
                diagnostic.arAvailability ||
                getARAvailability(s);

            const modelReady =
                s.modelPhase === 'ready';

            const arUnavailable =
                modelReady &&
                availability.canActivate !== true;

            const hasWarnings =
                (availability.warnings || []).length > 0;

            const hasError =
                callback === 'onError' ||
                result.success === false ||
                result.code === 'AR_TIMEOUT';

            // ==========================================
            // HISTORIAL DE EVENTOS
            // ==========================================

            s.log = s.log || [];

            s.log.push({

                time: new Date().toISOString(),

                callback,

                code: result.code,

                success: result.success,

                message: result.message,

                status: result.status || null,

                error: diagnostic.errorMessage || null

            });

            s.log = s.log.slice(
                -(settings.maxEvents || 15)
            );

            // ==========================================
            // INFORMACIÓN TÉCNICA
            // ==========================================

            const information = {

                summary: {

                    modelReady,

                    arAvailable: availability.canActivate,

                    arButtonVisible: availability.visible,

                    nativeSupported: availability.nativeSupported,

                    platform: availability.device?.platform,

                    secureContext: window.isSecureContext,

                    protocol: window.location.protocol,

                    hostname: window.location.hostname,

                    port: window.location.port || 'default',

                    code: availability.code,

                    message: availability.message

                },

                reasons: availability.reasons || [],

                warnings: availability.warnings || [],

                latest: result.code,

                diagnostics: diagnostic,

                events: s.log

            };

            content.textContent = JSON.stringify(
                information,
                null,
                2
            );

            // ==========================================
            // APERTURA AUTOMÁTICA
            // ==========================================

            const shouldOpen =

                settings.autoOpen === true ||

                (
                    settings.openWhenARUnavailable === true &&
                    arUnavailable
                ) ||

                (
                    settings.openOnWarnings === true &&
                    hasWarnings
                ) ||

                (
                    settings.openOnError === true &&
                    hasError
                );

            if (shouldOpen) {
                panel.open = true;
            }

            // ==========================================
            // CONSOLA
            // ==========================================

            if (settings.consoleLog === true) {

                console.groupCollapsed(
                    '[ViewDataRender] ' + result.code
                );

                console.table(information.summary);

                console.log('Reasons:', information.reasons);

                console.log('Warnings:', information.warnings);

                console.log('Diagnostics:', diagnostic);

                console.groupEnd();

            }

        }
        function report(s, callback, success, code, message, extra = {}) {

            const result = response(success, message, code, s.data, {

                model: s.model,
                src: s.data.src,
                iosSrc: s.data.iosSrc,

                diagnostics: diagnostics(s, extra.error),

                ...extra

            });

            // ==========================================
            // INFORMACIÓN TÉCNICA
            // ==========================================

            if (
                current(s) &&
                s.options.showTechnicalErrors &&
                callback !== 'onProgress'
            ) {

                const technical = find('technical');
                const technicalText = find('technical-text');

                const availability = getARAvailability(s);

                // ==========================================
                // HISTORIAL DE EVENTOS
                // ==========================================

                s.log = s.log || [];

                s.log.push({

                    time: new Date().toISOString(),

                    callback,

                    code,

                    success,

                    message,

                    status: extra.status || null,

                    error: result.diagnostics?.errorMessage || null

                });

                s.log = s.log.slice(-15);

                // ==========================================
                // MOSTRAR INFORMACIÓN TÉCNICA
                // ==========================================

                if (technical && technicalText) {

                    technical.hidden = false;

                    technicalText.textContent = JSON.stringify({

                        latest: code,

                        success,

                        message,

                        arAvailability: availability,

                        connection: {

                            secureContext: window.isSecureContext,

                            protocol: window.location.protocol,

                            hostname: window.location.hostname,

                            port: window.location.port || 'default',

                            online: navigator.onLine

                        },

                        diagnostics: result.diagnostics,

                        events: s.log

                    }, null, 2);

                    // Abrir siempre en modo técnico.
                    technical.open = true;

                }

            }

            // ==========================================
            // CALLBACK ORIGINAL
            // ==========================================

            emit(callback, result, s.options);

            return result;

        }

        function sync(s) {

            if (!current(s)) {

                return;

            }

            const availability = getARAvailability(s);

            const busy = s.arPhase !== 'idle';

            const button = find('ar');

            if (!button) {

                return;

            }

            // ==========================================
            // BUTTON VISIBILITY
            // ==========================================

            button.hidden = !availability.visible;

            button.disabled = busy || s.modelPhase !== 'ready';

            button.classList.toggle(
                'is-loading',

                busy
            );

            // ==========================================
            // BUTTON LABEL
            // ==========================================

            find('ar-label').textContent = busy

                ? 'Preparando...'

                : s.options.model.arButtonText;

            // ==========================================
            // SAVE AVAILABILITY
            // ==========================================

            s.arAvailability = availability;
            return availability;

        }

        // ==========================================
        // OBSERVE AR AVAILABILITY
        // ==========================================
        function stopARAvailabilityObserver(s) {
            clearInterval(s.arAvailabilityTimer);
            s.arAvailabilityTimer = null;
        }

        function availabilityKey(value) {
            return JSON.stringify([
                value.visible, value.canActivate, value.code, value.reasons
            ]);
        }

        function observeARAvailability(s) {
            stopARAvailabilityObserver(s);
            let previous = availabilityKey(getARAvailability(s));

            s.arAvailabilityTimer = setInterval(function () {
                if (!current(s) || s.modelPhase !== 'ready') {
                    stopARAvailabilityObserver(s);
                    return;
                }

                const availability = getARAvailability(s);
                const next = availabilityKey(availability);

                if (next === previous) return;
                previous = next;
                sync(s);

                report(s, 'onARStatus', availability.canActivate ? true : null,
                    'AR_AVAILABILITY_CHANGED', availability.message, {
                        status: 'availability',
                        availability
                    });
            }, 500);
        }

        function stopTimer(s, key) {
            clearTimeout(s[key]);
            s[key] = null;
        }

        function modelError(s, code, message, error = null) {
            if (!current(s)) return;
            stopTimer(s, 'libraryTimer');
            stopTimer(s, 'modelTimer');
            stopTimer(s, 'arTimer');
            stopARAvailabilityObserver(s);
            s.modelPhase = 'error';
            s.arPhase = 'idle';
            sync(s);
            setStatus(message, 'error');
            report(s, 'onError', false, code, message, {error});
        }

        function finishAR(s, code, message, success, phase = 'info', status = code) {
            if (!current(s)) return;
            stopTimer(s, 'arTimer');
            s.arPhase = 'idle';
            sync(s);
            setStatus(message, phase);
            report(s, 'onARStatus', success, code, message, {status});
            if (success === false) report(s, 'onError', false, code, message, {status});
        }

        function startAR() {
            const s = session;
            if (!s || s.modelPhase !== 'ready' || s.arPhase !== 'idle') return;
            const availability = getARAvailability(s);

            if (!availability.canActivate) {

                finishAR(

                    s,

                    availability.code,

                    availability.message,

                    false,

                    'error'

                );

                return;

            }
            s.arPhase = 'preparing';
            const attempt = s.arAttempt = (s.arAttempt || 0) + 1;
            sync(s);
            setStatus('Preparando realidad aumentada...', 'loading');
            s.arTimer = setTimeout(() => {
                if (current(s) && s.arPhase === 'preparing')
                    finishAR(s, 'AR_TIMEOUT', 'No se pudo confirmar la apertura. Puedes volver a intentarlo.', null);
            }, s.options.timeouts.ar);
            report(s, 'onARStatus', true, 'AR_PREPARING', 'Preparando realidad aumentada.', {status: 'preparing'});
            if (!current(s)) return;
            try {
                // Mantener la activación dentro del clic real; sin await previo.
                Promise.resolve(s.model.activateAR()).catch(error => {
                    if (current(s) && s.arAttempt === attempt && s.arPhase === 'preparing') arException(s, error);
                });
            } catch (error) {
                arException(s, error);
            }
        }

        function arException(s, error) {
            if (!current(s)) return;
            stopTimer(s, 'arTimer');
            s.arPhase = 'idle';
            sync(s);
            const message = 'No se pudo abrir la realidad aumentada. Continúa en 3D.';
            setStatus(message, 'error');
            report(s, 'onARStatus', false, 'AR_FAILED', message, {status: 'failed', error});
            report(s, 'onError', false, 'AR_FAILED', message, {error});
        }

        function bindModel(s) {
            const m = s.model;
            const opts = {signal: s.abort.signal};
            m.addEventListener('progress', event => {
                if (!current(s) || s.modelPhase !== 'loading') return;
                const p = Number(event.detail?.totalProgress);
                if (!Number.isFinite(p)) return;
                const percent = Math.min(100, Math.max(0, Math.round(p * 100)));
                setStatus(percent === 100 ? 'Preparando modelo 3D...' : 'Cargando modelo 3D... ' + percent + '%', 'loading');
                report(s, 'onProgress', true, 'MODEL_LOADING', 'Cargando modelo.', {progress: percent});
            }, opts);
            m.addEventListener('load', () => {
                if (!current(s)) return;
                stopTimer(s, 'libraryTimer');
                stopTimer(s, 'modelTimer');
                s.modelPhase = 'ready';
                sync(s);
                observeARAvailability(s);
                setStatus('');
                report(s, 'onReady', true, 'MODEL_READY', 'Modelo listo.', {
                    canActivateAR: m.canActivateAR === true,
                    availability: getARAvailability(s),
                    animations: m.availableAnimations || []
                });
            }, opts);
            m.addEventListener('error', event => modelError(s, 'MODEL_LOAD_ERROR', 'No se pudo cargar el modelo 3D.', event.detail), opts);
            m.addEventListener('ar-status', event => {
                if (!current(s)) return;
                const status = event.detail?.status;
                if (status === 'failed') {
                    finishAR(s, 'AR_FAILED', 'No se pudo iniciar realidad aumentada. Continúa en 3D.', false, 'error', status);
                } else if (status === 'session-started' || status === 'object-placed') {
                    stopTimer(s, 'arTimer');
                    s.arPhase = 'active';
                    sync(s);
                    setStatus('');
                    report(s, 'onARStatus', true, status === 'session-started' ? 'AR_SESSION_STARTED' : 'AR_OBJECT_PLACED',
                        status === 'session-started' ? 'Sesión iniciada.' : 'Objeto colocado.', {status});
                } else if (status === 'not-presenting' && s.arPhase === 'active') {
                    finishAR(s, 'AR_FINISHED', '', true, 'info', status);
                }
            }, opts);
            m.addEventListener('ar-tracking', event => {
                if (current(s)) report(s, 'onARStatus', true, 'AR_TRACKING', 'Seguimiento AR.', {status: event.detail?.status});
            }, opts);
            document.addEventListener('visibilitychange', () => {
                if (!current(s)) return;
                if (document.hidden && s.arPhase === 'preparing') {
                    stopTimer(s, 'arTimer');
                    s.arPhase = 'external';
                    sync(s);
                    report(s, 'onARStatus', null, 'AR_EXTERNAL', 'Página en segundo plano; apertura no confirmada.', {status: 'external'});
                } else if (!document.hidden && s.arPhase === 'external') {
                    finishAR(s, 'AR_RETURNED', '', null, 'info', 'returned');
                }
            }, opts);
        }

        function createModel(s) {
            const m = document.createElement('model-viewer');
            m.className = 'vdr-viewer__model';
            const o = s.options.model;
            const attrs = {
                alt: s.data.title, 'ar-modes': Array.isArray(o.arModes) ? o.arModes.join(' ') : o.arModes,
                'ar-placement': o.arPlacement, 'ar-scale': o.arScale, 'shadow-intensity': o.shadowIntensity,
                exposure: o.exposure, 'touch-action': 'pan-y', loading: 'eager'
            };
            Object.entries(attrs).forEach(([key, value]) => {
                if (value != null) m.setAttribute(key, value);
            });
            Object.entries({
                ar: o.ar,
                'camera-controls': o.cameraControls,
                'auto-rotate': o.autoRotate,
                autoplay: o.autoplay
            })
                .forEach(([key, value]) => {
                    if (value) m.setAttribute(key, '');
                });
            if (s.data.iosSrc) m.setAttribute('ios-src', s.data.iosSrc);
            // Desactivar el botón nativo HTML; nuestra acción llama activateAR().
            const placeholder = document.createElement('span');
            placeholder.slot = 'ar-button';
            placeholder.hidden = true;
            m.append(placeholder);
            return m;
        }

        async function checkResource() {
            const s = session;
            if (!s || !s.options.showTechnicalErrors || !s.data.src || s.probing) return;
            const abort = new AbortController();
            s.probeAbort = abort;
            s.probing = true;
            find('probe').disabled = true;
            const timer = setTimeout(() => abort.abort(), s.options.timeouts.diagnostic);
            try {
                const r = await fetch(s.data.src, {method: 'HEAD', signal: abort.signal, cache: 'no-store'});
                s.resourceCheck = {
                    httpStatus: r.status, ok: r.ok, contentType: r.headers.get('content-type'),
                    bytes: r.headers.get('content-length'), finalUrl: r.url,
                    note: 'HEAD solo comprueba respuesta HTTP, no valida geometría ni carga nativa.'
                };
            } catch (error) {
                s.resourceCheck = {error: error.name, message: error.message};
            } finally {
                clearTimeout(timer);
                if (current(s)) {
                    s.probing = false;
                    s.probeAbort = null;
                    find('probe').disabled = false;
                    report(s, 'onARStatus', null, 'RESOURCE_CHECK', 'Comprobación técnica.', {status: 'diagnostic'});
                }
            }
        }

        function close() {
            const s = session;
            if (!s) return;
            session = null;
            stopARAvailabilityObserver(s);
            ['libraryTimer', 'modelTimer', 'arTimer'].forEach(key => stopTimer(s, key));
            s.abort.abort();
            s.probeAbort?.abort();
            find('content').replaceChildren();
            if (container.open) container.close();
            emit('onClose', response(true, 'Visor cerrado.', 'VIEWER_CLOSED', s.data), s.options);
        }

        function open(data = {}, options = {}) {
            init();
            close();
            const settings = mergeConfig(config, options);
            const s = session = {
                options: settings, data: {
                    ...data, title: data.title || settings.title,
                    src: getResourceUrl(data.src, ['glb', 'gltf'], settings),
                    iosSrc: getResourceUrl(data.iosSrc, ['usdz', 'reality'], settings) || null
                },
                abort: new AbortController(), model: null, modelPhase: 'loading', arPhase: 'idle',
                originalSource: data.src || null, log: [], arAvailabilityTimer: null
            };
            find('title').textContent = s.data.title;
            find('technical').hidden = !settings.showTechnicalErrors;
            find('technical').open = settings.showTechnicalErrors === true;
            find('technical-text').textContent = '';
            find('probe').disabled = false;
            sync(s);
            setStatus('Cargando modelo 3D...', 'loading');
            try {
                container.showModal();
            } catch (error) {
                const result = report(s, 'onError', false, 'VIEWER_NOT_SUPPORTED', 'No se pudo abrir el visor.', {error});
                close();
                return result;
            }
            if (!s.data.src) {
                modelError(s, 'INVALID_RESOURCE', 'No existe un archivo GLB válido.');
                return response(false, 'Archivo inválido.', 'INVALID_RESOURCE', s.data);
            }
            s.model = createModel(s);
            bindModel(s);
            s.libraryTimer = setTimeout(() => {
                if (current(s) && !customElements.get('model-viewer'))
                    modelError(s, 'LIBRARY_NOT_AVAILABLE', 'No se pudo inicializar el visor 3D.');
            }, settings.timeouts.library);
            s.modelTimer = setTimeout(() => {
                if (current(s) && s.modelPhase === 'loading')
                    modelError(s, 'MODEL_TIMEOUT', 'El modelo está tardando demasiado en cargar.');
            }, settings.timeouts.model);
            s.model.setAttribute('src', s.data.src);
            find('content').append(s.model);
            return report(s, 'onOpen', true, 'VIEWER_OPEN', 'Visor abierto.');
        }

        function init(options = {}) {
            configure(options);
            if (container) return;
            createViewer();
            document.addEventListener('click', event => {
                const button = event.target.closest?.(config.trigger);
                if (!button) return;
                event.preventDefault();
                const options = mergeConfig(config, buttonConfigurations.get(button) || {});
                const data = getData(button, options);
                if (emit('onClick', response(true, 'Datos del botón obtenidos.', 'BUTTON_CLICK', data), options) !== false)
                    open(data, options);
            });
            find('close').addEventListener('click', close);
            container.addEventListener('cancel', event => {
                event.preventDefault();
                close();
            });
            container.addEventListener('close', () => {
                if (!container.open) close();
            });
            find('ar').addEventListener('click', startAR);
            find('probe').addEventListener('click', checkResource);
        }

        return {init, configure, register, open, close, getData, getResourceUrl, checkResource, getARAvailability};
    })();
    window.ViewDataRender = ViewDataRender;
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => ViewDataRender.init(), {once: true});
    } else {
        ViewDataRender.init();
    }
</script>

