<script id="yapita-route-detail-aside-js" data-module="home" data-component="route-detail-aside">

    // ==========================================
    // PRIMITIVAS GEOGRÁFICAS DEL DETALLE
    // ==========================================
    var YapitaRouteDetailGeometry = {

        parseJson(value, fallback = null) {
            if (value == null || value === '') return fallback;
            if (typeof value === 'object') return value;
            try {
                return JSON.parse(value);
            } catch (_) {
                return fallback;
            }
        },

        getCoordinates(value) {
            if (!value || typeof value !== 'object') return null;
            const lat = Array.isArray(value) ? value[0] : (value.lat ?? value.latitude);
            const lng = Array.isArray(value) ? value[1] : (value.lng ?? value.lon ?? value.longitude);
            if (lat == null || lng == null ||
                String(lat).trim() === '' || String(lng).trim() === '') return null;
            const a = Number(lat), b = Number(lng);
            return Number.isFinite(a) && Number.isFinite(b) &&
            Math.abs(a) <= 90 && Math.abs(b) <= 180 ? [a, b] : null;
        },

        getRouteCoordinates(route) {
            return this.getCoordinates(route) ||
                this.getCoordinates(this.parseJson(route?.options_map, {})?.center);
        },

        normalizePath(value) {
            const path = this.parseJson(value, []);
            if (!Array.isArray(path)) return [];
            if (Array.isArray(path[0]) && !this.getCoordinates(path[0])) {
                return path.map(item => this.normalizePath(item)).filter(item => item.length);
            }
            return path.map(point => this.getCoordinates(point)).filter(Boolean);
        },

        getDrawingResourceUrl(value) {
            const raw = String(value ?? '').trim();
            if (!raw) return '';
            try {
                const url = new URL(raw, document.baseURI);
                if (!['http:', 'https:'].includes(url.protocol)) return '';
                // El dato de prueba apunta a una carpeta, no a un archivo de imagen.
                if (/\/chasquinian\/?$/i.test(url.pathname)) return '';
                return url.href;
            } catch (_) {
                return '';
            }
        }
    };

    const YapitaRouteDetailAsideV2 = {

        config: null,
        $root: null,

        map: null,
        layer: null,

        route: null,
        points: [],
        markers: [],

        activeIndex: -1,
        activeTab: 'overview',
        activeCategory: 'all',

        categoryGroups: [],
        activityCount: 0,

        mapNeedsFit: true,
        tabScroll: {},

        isOpen: false,

        resizeObserver: null,
        previousFocus: null,

        previousBodyOverflow: null,

        // ==========================================
        // INITIALIZATION
        // ==========================================
// ==========================================
// RENDER TOURIST GUIDES
// ==========================================

        renderGuides(guides = []) {

            const $container = this.find('guides');

            $container.empty();

            this.show('guides-section', false);

            const rows = Array.isArray(guides)
                ? guides
                : [];

            const registered = new Set();

            // ======================================
            // SAFE URL
            // ======================================

            const getSafeUrl = (value, sameOrigin = false) => {

                if (!value) {
                    return '';
                }

                try {

                    const url = new URL(
                        String(value),
                        window.location.href
                    );

                    if (!['http:', 'https:'].includes(url.protocol)) {
                        return '';
                    }

                    if (
                        sameOrigin &&
                        url.origin !== window.location.origin
                    ) {
                        return '';
                    }

                    return url.href;

                } catch (error) {

                    return '';
                }
            };

            // ======================================
            // RENDER CARDS
            // ======================================

            rows.forEach(guide => {

                const userId = Number(guide.user_id);

                if (
                    !Number.isSafeInteger(userId) ||
                    userId <= 0 ||
                    registered.has(userId)
                ) {
                    return;
                }

                const profileUrl = getSafeUrl(
                    guide.profile_url,
                    true
                );

                if (!profileUrl) {
                    return;
                }

                registered.add(userId);

                const name = String(
                    guide.full_name || 'Guía de la ruta'
                ).trim();

                const avatar = getSafeUrl(
                    guide.avatar_url
                );

                const experience = Number(
                    guide.years_experience
                ) || 0;

                // ==================================
                // GUIDE CARD
                // ==================================

                const $card = $('<a>', {

                    class: 'yrda__guide-card',

                    href: profileUrl,

                    target: '_blank',

                    rel: 'noopener noreferrer',

                    'aria-label':
                        `Ver perfil de ${name} en una pestaña nueva`

                });

                // ==================================
                // AVATAR
                // ==================================

                const initials = name
                    .split(/\s+/)
                    .filter(Boolean)
                    .slice(0, 2)
                    .map(value => value.charAt(0).toUpperCase())
                    .join('');

                const $avatar = $('<div>', {

                    class: 'yrda__guide-avatar',

                    text: initials || 'G'

                }).appendTo($card);

                if (avatar) {

                    $('<img>', {

                        alt: '',

                        loading: 'lazy',

                        decoding: 'async',

                        referrerpolicy: 'no-referrer'

                    })

                        .one('error.yrdaGuideAvatar', function () {

                            $(this).remove();

                        })

                        .attr('src', avatar)

                        .appendTo($avatar);
                }

                // ==================================
                // INFORMATION
                // ==================================

                const $content = $('<div>', {

                    class: 'yrda__guide-content'

                }).appendTo($card);

                $('<strong>', {

                    class: 'yrda__guide-name',

                    text: name

                }).appendTo($content);

                if (experience > 0) {

                    $('<small>', {

                        class: 'yrda__guide-experience',

                        text: experience === 1
                            ? '1 año de experiencia'
                            : `${experience} años de experiencia`

                    }).appendTo($content);
                }

                $('<span>', {

                    class: 'yrda__guide-link',

                    text: 'Ver perfil'

                }).appendTo($content);

                $('<i>', {

                    class: 'yrda__guide-arrow bi bi-box-arrow-up-right',

                    'aria-hidden': 'true'

                }).appendTo($card);

                $card.appendTo($container);
            });

            // ======================================
            // SECTION VISIBILITY
            // ======================================

            this.show(
                'guides-section',
                registered.size > 0
            );

            return this;
        },
        init(options = {}) {

            this.destroy();

            this.config = {

                selector: '#yapita-route-detail-aside',

                mapId: 'yrda-map',

                initialTab: 'overview',

                maxFitZoom: 19,

                pointZoom: 19,

                maxZoom: 19,

                lockBodyScroll: true,

                createBaseLayer: () => L.tileLayer(
                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        maxZoom: 19,

                        attribution:
                            '&copy; OpenStreetMap contributors'
                    }
                ),

                getShareUrl: null,

                onShare: null,

                onClose: null,

                onRetry: null,

                onPointSelected: null,

                onTabChanged: null,

                onRendered: null,

                ...options
            };

            this.$root = $(this.config.selector);

            if (!this.$root.length) {

                console.warn(
                    'YapitaRouteDetailAsideV2: root not found.'
                );

                return this;
            }

            // Avoid parent wrapper positioning issues.

            this.$root.appendTo(document.body);

            this.bindEvents();

            return this;
        },

        // ==========================================
        // HELPERS
        // ==========================================

        find(role) {

            return this.$root.find(
                `[data-role="${role}"]`
            );
        },

        text(role, value) {

            this.find(role).text(
                String(value ?? '').trim()
            );

            return this;
        },

        show(role, visible = true) {

            this.find(role).prop(
                'hidden',
                !visible
            );

            return this;
        },

        parseJson(value, fallback = null) {

            if (value === null || value === undefined) {

                return fallback;
            }

            try {

                const result =
                    YapitaRouteDetailGeometry.parseJson(value);

                return result ?? fallback;

            } catch (error) {

                return fallback;
            }
        },

        getArray(value) {

            const result = this.parseJson(value, []);

            return Array.isArray(result)
                ? result
                : [];
        },

        normalizeText(value = '') {

            return String(value ?? '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim();
        },

        getResourceUrl(value) {

            const resource = String(
                value ?? ''
            ).trim();

            if (
                !resource ||
                ['nothing', 'null', 'undefined']
                    .includes(resource.toLowerCase())
            ) {

                return '';
            }

            try {

                return YapitaRouteDetailGeometry
                    .getDrawingResourceUrl(resource) || '';

            } catch (error) {

                return '';
            }
        },

        getPointName(point) {

            return String(
                point.rd_name ||
                `Parada ${point.index + 1}`
            ).trim();
        },

        getPointCategory(point) {

            return String(
                point.totem_category_name ||
                'Sin clasificación'
            ).trim() || 'Sin clasificación';
        },

        getPointSubcategory(point) {

            return String(
                point.totem_subcategory_name || ''
            ).trim();
        },

        getCategoryKey(point) {

            return this.normalizeText(
                this.getPointCategory(point)
            );
        },

        getCoordinates(value) {

            try {

                const coordinates =
                    YapitaRouteDetailGeometry.getCoordinates(value);

                if (!coordinates) {

                    return null;
                }

                const position = L.latLng(coordinates);

                if (
                    !Number.isFinite(position.lat) ||
                    !Number.isFinite(position.lng) ||
                    Math.abs(position.lat) > 90 ||
                    Math.abs(position.lng) > 180
                ) {

                    return null;
                }

                return position;

            } catch (error) {

                return null;
            }
        },

        // ==========================================
        // CATEGORY CONFIGURATION
        // ==========================================

        getCategoryMeta(category = '') {

            const key = this.normalizeText(category);

            const categories = {

                turistico: {

                    key: 'turistico',

                    icon: 'bi-compass'
                },

                cultural: {

                    key: 'cultural',

                    icon: 'bi-bank'
                },

                educativo: {

                    key: 'educativo',

                    icon: 'bi-book'
                },

                cosmovision: {

                    key: 'cosmovision',

                    icon: 'bi-sun'
                },

                'cosmovision andina': {

                    key: 'cosmovision',

                    icon: 'bi-sun'
                },

                natural: {

                    key: 'natural',

                    icon: 'bi-tree'
                },

                gastronomico: {

                    key: 'gastronomico',

                    icon: 'bi-cup-hot'
                },

                comercial: {

                    key: 'comercial',

                    icon: 'bi-shop'
                },

                historico: {

                    key: 'cultural',

                    icon: 'bi-clock-history'
                },

                arqueologico: {

                    key: 'cultural',

                    icon: 'bi-bank'
                },

                religioso: {

                    key: 'cultural',

                    icon: 'bi-building'
                },

                ambiental: {

                    key: 'natural',

                    icon: 'bi-tree'
                }
            };

            return categories[key] || {

                key: 'general',

                icon: 'bi-geo-alt'
            };
        },

        getActivityIcon(name = '') {

            const icons = {

                camping: 'bi-tree',

                senderismo: 'bi-person-walking',

                montanismo: 'bi-triangle',

                fotografia: 'bi-camera',

                ciclismo: 'bi-bicycle',

                gastronomia: 'bi-cup-hot',

                navegacion: 'bi-water',

                artesania: 'bi-palette',

                pesca: 'bi-water',

                caminata: 'bi-person-walking',

                trekking: 'bi-person-walking',

                aventura: 'bi-compass',

                cultura: 'bi-bank',

                naturaleza: 'bi-tree',

                observacion: 'bi-binoculars'
            };

            return icons[
                this.normalizeText(name)
                ] || 'bi-compass';
        },

        // ==========================================
        // EVENTS
        // ==========================================

        bindEvents() {

            const ns = '.YapitaRouteDetailAsideV2';

            this.$root

                .off(ns)

                // CLOSE

                .on(
                    `click${ns}`,
                    '[data-role="close"]',
                    () => this.close()
                )

                // TABS

                .on(
                    `click${ns}`,
                    '[data-role="tab"]',
                    event => {

                        const tab = $(event.currentTarget)
                            .attr('data-tab');

                        this.setTab(tab);
                    }
                )

                // EXPLORE ROUTE

                .on(
                    `click${ns}`,
                    '[data-role="go-map"]',
                    () => {

                        this.setTab('map', {

                            resetScroll: true
                        });
                    }
                )

                // SHOW ALL TOTEMS

                .on(
                    `click${ns}`,
                    '[data-role="go-totems"]',
                    () => {

                        this.activeCategory = 'all';

                        this.setTab('totems', {

                            resetScroll: true
                        });
                    }
                )

                // CATEGORY FROM OVERVIEW

                .on(
                    `click${ns}`,
                    '[data-role="category-link"]',
                    event => {

                        this.activeCategory =
                            $(event.currentTarget)
                                .attr('data-filter') || 'all';

                        this.setTab('totems', {

                            resetScroll: true
                        });
                    }
                )

                // FILTER TOTEMS

                .on(
                    `click${ns}`,
                    '[data-role="filter-totem"]',
                    event => {

                        this.activeCategory =
                            $(event.currentTarget)
                                .attr('data-filter') || 'all';

                        this.renderTotemFilters();

                        this.renderTotems();
                    }
                )

                // SELECT TOTEM FROM DIRECTORY

                .on(
                    `click${ns}`,
                    '[data-role="open-totem"]',
                    event => {

                        const index = Number(
                            $(event.currentTarget)
                                .attr('data-index')
                        );

                        this.openTotem(index);
                    }
                )

                // PREVIOUS POINT

                .on(
                    `click${ns}`,
                    '[data-role="previous"]',
                    () => {

                        this.selectPoint(
                            this.activeIndex - 1
                        );
                    }
                )

                // NEXT POINT

                .on(
                    `click${ns}`,
                    '[data-role="next"]',
                    () => {

                        this.selectPoint(
                            this.activeIndex + 1
                        );
                    }
                )

                // SELECT POINT

                .on(
                    `click${ns}`,
                    '[data-role="select-point"]',
                    event => {

                        const index = Number(
                            $(event.currentTarget)
                                .attr('data-index')
                        );

                        this.selectPoint(index);
                    }
                )

                // COMPLETE ROUTE

                .on(
                    `click${ns}`,
                    '[data-role="fit-map"]',
                    () => this.fitMap()
                )

                // SHARE ROUTE

                .on(
                    `click${ns}`,
                    '[data-role="share"]',
                    () => this.shareRoute()
                )

                // RETRY REQUEST

                .on(
                    `click${ns}`,
                    '[data-role="retry"]',
                    () => this.config?.onRetry?.()
                );

            // KEYBOARD EVENTS

            $(document)

                .off(`keydown${ns}`)

                .on(`keydown${ns}`, event => {

                    if (
                        event.key === 'Escape' &&
                        this.isOpen
                    ) {

                        this.close();
                    }
                });

            return this;
        },

        // ==========================================
        // BODY SCROLL
        // ==========================================

        lockBody() {

            if (
                !this.config?.lockBodyScroll ||
                this.previousBodyOverflow !== null
            ) {

                return this;
            }

            this.previousBodyOverflow =
                document.body.style.overflow;

            document.body.style.overflow = 'hidden';

            return this;
        },

        unlockBody() {

            if (this.previousBodyOverflow !== null) {

                document.body.style.overflow =
                    this.previousBodyOverflow;

                this.previousBodyOverflow = null;
            }

            return this;
        },

        // ==========================================
        // OPEN ASIDE
        // ==========================================

        open(route = {}) {

            if (!this.$root?.length) {

                return this;
            }

            if (!this.isOpen) {

                this.previousFocus =
                    document.activeElement;
            }

            this.clearContent();

            this.route = route || {};

            this.isOpen = true;

            this.$root

                .prop('hidden', false)

                .attr({

                    'aria-hidden': 'false',

                    'aria-modal': 'true'
                });

            this.lockBody();

            this.text(
                'route-name',

                this.route.name || 'Explorar ruta'
            );

            this.setLoading(true);

            this.find('close').trigger('focus');

            return this;
        },

        // ==========================================
        // LOADING
        // ==========================================

        setLoading(loading = true) {

            this.$root.attr(
                'aria-busy',

                String(loading)
            );

            this.show('loading', loading);

            if (loading) {

                this.show('body', false);

                this.show('error', false);

                this.show('tabs', false);

                this.show('footer', false);
            }

            return this;
        },

        // ==========================================
        // ERROR
        // ==========================================

        showError(message) {

            if (!this.isOpen) {

                return this;
            }

            this.setLoading(false);

            this.show('body', false);

            this.show('tabs', false);

            this.show('footer', false);

            this.text(
                'error-message',

                message ||
                'No pudimos cargar esta ruta.'
            );

            this.show('error');

            return this;
        },

        // ==========================================
        // RENDER ROUTE
        // ==========================================

        render(route = {}) {

            if (!this.isOpen) {

                return this;
            }

            this.clearContent();

            this.route = route || {};

            this.activeCategory = 'all';

            this.activeTab = 'overview';

            this.mapNeedsFit = true;

            this.tabScroll = {};

            // ======================================
            // GENERAL INFORMATION
            // ======================================

            this.text(
                'route-name',

                this.route.name || 'Explorar ruta'
            );

            this.text(
                'route-description',

                this.route.description ||
                'Descubre los lugares y experiencias de esta ruta.'
            );

            // ======================================
            // PREPARE ROUTE POINTS
            // ======================================

            this.preparePoints(
                this.route.routes_drawing_data
            );

            // ======================================
            // ACTIVITIES
            // ======================================

            this.renderActivities(
                this.route.adventure_type_data
            );
// ======================================
// GUIDE INFORMATION
// ======================================

            this.renderGuides(
                this.route.tourist_guides || []
            );
            // ======================================
            // SUMMARY
            // ======================================

            this.renderRouteSummary();

            // ======================================
            // INITIAL POINT
            // ======================================

            this.activeIndex = this.points.length
                ? 0
                : -1;

            // ======================================
            // TOTEMS
            // ======================================

            this.renderTotemFilters();

            this.renderTotems();

            // ======================================
            // DISPLAY
            // ======================================

            this.setLoading(false);

            this.show('error', false);

            this.show('body');

            this.show('tabs');

            this.show('footer');

            this.setTab(
                this.config.initialTab || 'overview',

                {
                    resetScroll: true
                }
            );

            this.config.onRendered?.({

                route: this.route,

                points: this.points,

                categories: this.categoryGroups,

                activityCount: this.activityCount
            });

            return this;
        },

        // ==========================================
        // TABS
        // ==========================================

        setTab(tab = 'overview', options = {}) {

            if (!this.isOpen) {

                return this;
            }

            const validTabs = [

                'overview',

                'map',

                'totems'
            ];

            if (!validTabs.includes(tab)) {

                return this;
            }

            const settings = {

                resetScroll: false,

                fit: true,

                ...options
            };

            const $body = this.find('body');

            const previousTab = this.activeTab;

            // Save scroll position.

            this.tabScroll[previousTab] =
                $body.scrollTop();

            this.activeTab = tab;

            // Hide all panels.

            this.$root

                .find('[data-panel]')

                .prop('hidden', true);

            // Show selected panel.

            this.$root

                .find(`[data-panel="${tab}"]`)

                .prop('hidden', false);

            // Update tab buttons.

            this.find('tab')

                .removeClass('is-active')

                .attr('aria-pressed', 'false');

            this.find('tab')

                .filter(`[data-tab="${tab}"]`)

                .addClass('is-active')

                .attr('aria-pressed', 'true');

            // Restore scroll position.

            $body.scrollTop(
                settings.resetScroll

                    ? 0

                    : this.tabScroll[tab] || 0
            );

            // ======================================
            // MAP TAB
            // ======================================

            if (tab === 'map') {

                this.ensureRouteMap();

                const currentMap = this.map;

                requestAnimationFrame(() => {

                    if (
                        !this.isOpen ||
                        this.activeTab !== 'map' ||
                        this.map !== currentMap ||
                        !currentMap
                    ) {

                        return;
                    }

                    currentMap.invalidateSize({

                        pan: false
                    });

                    if (
                        settings.fit &&
                        this.mapNeedsFit
                    ) {

                        this.fitMap();

                        this.mapNeedsFit = false;
                    }
                });
            }

            // ======================================
            // TOTEMS TAB
            // ======================================

            if (tab === 'totems') {

                this.renderTotemFilters();

                this.renderTotems();
            }

            if (previousTab !== tab) {

                this.config.onTabChanged?.({

                    previousTab,

                    tab,

                    route: this.route
                });
            }

            return this;
        },

        // ==========================================
        // PREPARE POINTS
        // ==========================================

        preparePoints(drawings = []) {

            const rows = this.getArray(drawings);

            this.points = [];

            rows.forEach(drawing => {

                const type = String(
                    drawing.rd_type ??
                    drawing.type ??
                    ''
                ).toLowerCase();

                if (type !== 'marker') {

                    return;
                }

                const options = this.parseJson(
                    drawing.rd_options_type ??
                    drawing.options,

                    {}
                );

                const position = this.getCoordinates(
                    options.position ?? options
                );

                if (!position) {

                    return;
                }

                this.points.push({

                    ...drawing,

                    position,

                    index: this.points.length
                });
            });

            return this;
        },

        // ==========================================
        // ACTIVITIES
        // ==========================================

        renderActivities(activities = []) {

            const $container =
                this.find('activities');

            $container.empty();

            const rows = this.getArray(activities);

            const registered = new Set();

            rows.forEach(activity => {

                const name = String(
                    activity.adventure_adventure_type_text ||
                    ''
                ).trim();

                const key = this.normalizeText(name);

                if (!key || registered.has(key)) {

                    return;
                }

                registered.add(key);

                const $item = $('<span>', {

                    class: 'yrda__activity'
                });

                $('<i>', {

                    class:
                        `bi ${this.getActivityIcon(name)}`

                }).appendTo($item);

                $('<span>', {

                    text: name

                }).appendTo($item);

                $item.appendTo($container);
            });

            this.activityCount = registered.size;

            this.text(
                'total-activities',

                this.activityCount
            );

            this.show(
                'activities-section',

                this.activityCount > 0
            );

            return this;
        },

        // ==========================================
        // ROUTE SUMMARY
        // ==========================================

        renderRouteSummary() {

            const groups = new Map();

            this.points.forEach(point => {

                const category =
                    this.getPointCategory(point);

                const subcategory =
                    this.getPointSubcategory(point);

                const key =
                    this.getCategoryKey(point);

                if (!groups.has(key)) {

                    groups.set(key, {

                        key,

                        name: category,

                        total: 0,

                        subcategories: new Set(),

                        meta: this.getCategoryMeta(
                            category
                        )
                    });
                }

                const group = groups.get(key);

                group.total++;

                if (subcategory) {

                    group.subcategories.add(
                        subcategory
                    );
                }
            });

            this.categoryGroups = Array.from(
                groups.values()
            );

            // ======================================
            // STATISTICS
            // ======================================

            this.text(
                'total-points',

                this.points.length
            );

            this.text(
                'total-categories',

                this.categoryGroups.length
            );

            // ======================================
            // CATEGORY CARDS
            // ======================================

            const $container =
                this.find('categories');

            $container.empty();

            this.categoryGroups.forEach(group => {

                const $card = $('<button>', {

                    type: 'button',

                    class: 'yrda__category-card',

                    'data-role': 'category-link',

                    'data-filter': group.key,

                    'data-category': group.meta.key
                });

                $('<i>', {

                    class:
                        `yrda__category-icon bi ${group.meta.icon}`

                }).appendTo($card);

                const $content = $('<div>', {

                    class: 'yrda__category-content'

                }).appendTo($card);

                $('<strong>', {

                    text: group.name

                }).appendTo($content);

                if (group.subcategories.size) {

                    $('<small>', {

                        text: Array.from(
                            group.subcategories
                        ).join(' · ')

                    }).appendTo($content);
                }

                $('<span>', {

                    class: 'yrda__category-count',

                    text: group.total

                }).appendTo($card);

                $('<i>', {

                    class: 'bi bi-chevron-right'

                }).appendTo($card);

                $card.appendTo($container);
            });

            this.show(
                'categories-section',

                this.categoryGroups.length > 0
            );

            return this;
        },

        // ==========================================
        // TOTEM FILTERS
        // ==========================================

        renderTotemFilters() {

            const $container =
                this.find('totem-filters');

            $container.empty();

            const filters = [

                {

                    key: 'all',

                    name: 'Todos',

                    total: this.points.length
                },

                ...this.categoryGroups
            ];

            filters.forEach(filter => {

                const selected =

                    this.activeCategory === filter.key;

                $('<button>', {

                    type: 'button',

                    class:

                        'yrda__filter' +

                        (selected ? ' is-active' : ''),

                    text:

                        `${filter.name} (${filter.total})`,

                    'data-role': 'filter-totem',

                    'data-filter': filter.key,

                    'aria-pressed': String(selected)

                }).appendTo($container);
            });

            return this;
        },

        // ==========================================
        // TOTEM DIRECTORY
        // ==========================================

        renderTotems() {

            const $container =
                this.find('totems-list');

            $container.empty();

            const points = this.points.filter(point => {

                if (this.activeCategory === 'all') {

                    return true;
                }

                return this.getCategoryKey(point) ===
                    this.activeCategory;
            });

            this.text(
                'totem-results',

                `${points.length} ${
                    points.length === 1
                        ? 'punto de interés'
                        : 'puntos de interés'
                }`
            );

            if (!points.length) {

                $('<p>', {

                    class: 'yrda__help',

                    text:
                        'No existen puntos de interés para esta selección.'

                }).appendTo($container);

                return this;
            }

            points.forEach(point => {

                const name = this.getPointName(point);

                const category =
                    this.getPointCategory(point);

                const subcategory =
                    this.getPointSubcategory(point);

                const meta =
                    this.getCategoryMeta(category);

                const selected =
                    point.index === this.activeIndex;

                // ==================================
                // CARD
                // ==================================

                const $card = $('<button>', {

                    type: 'button',

                    class:

                        'yrda__totem-card' +

                        (selected ? ' is-active' : ''),

                    'data-role': 'open-totem',

                    'data-index': point.index,

                    'data-category': meta.key,

                    'aria-label':

                        `Explorar parada ${point.index + 1}: ${name}`
                });

                // ==================================
                // IMAGE
                // ==================================

                const $media = $('<div>', {

                    class: 'yrda__totem-image'

                }).appendTo($card);

                const imageUrl = this.getResourceUrl(
                    point.rd_src
                );

                const renderFallback = () => {

                    $media.empty();

                    $('<i>', {

                        class: `bi ${meta.icon}`

                    }).appendTo($media);
                };

                if (imageUrl) {

                    $('<img>', {

                        alt: '',

                        loading: 'lazy',

                        decoding: 'async'
                    })

                        .one('error', renderFallback)

                        .appendTo($media)

                        .attr('src', imageUrl);

                } else {

                    renderFallback();
                }

                // ==================================
                // CONTENT
                // ==================================

                const $content = $('<div>', {

                    class: 'yrda__totem-content'

                }).appendTo($card);

                $('<small>', {

                    class: 'yrda__totem-category',

                    text:

                        `${String(point.index + 1)
                            .padStart(2, '0')} · ${category}`

                }).appendTo($content);

                $('<strong>', {

                    text: name

                }).appendTo($content);

                if (subcategory) {

                    $('<small>', {

                        text: subcategory

                    }).appendTo($content);
                }

                $('<i>', {

                    class: 'bi bi-chevron-right'

                }).appendTo($card);

                $card.appendTo($container);
            });

            return this;
        },

        // ==========================================
        // OPEN TOTEM FROM DIRECTORY
        // ==========================================

        openTotem(index) {

            if (
                !Number.isInteger(index) ||
                index < 0 ||
                index >= this.points.length
            ) {

                return this;
            }

            this.setTab('map', {

                resetScroll: true,

                fit: false
            });

            this.selectPoint(index, {

                focus: false
            });

            this.mapNeedsFit = false;

            const currentMap = this.map;

            requestAnimationFrame(() => {

                if (
                    !this.isOpen ||
                    this.activeTab !== 'map' ||
                    this.map !== currentMap ||
                    this.activeIndex !== index ||
                    !currentMap
                ) {

                    return;
                }

                currentMap.invalidateSize({

                    pan: false
                });

                this.focusPoint(index);
            });

            return this;
        },

        // ==========================================
        // ENSURE ROUTE MAP
        // ==========================================

        ensureRouteMap() {

            if (this.map || !this.route) {

                return this;
            }

            this.initMap();

            if (!this.map || !this.layer) {

                return this;
            }

            this.renderDrawings(
                this.route.routes_drawing_data
            );

            this.renderNavigation();

            if (this.points.length) {

                const index = Math.max(
                    0,

                    Math.min(
                        this.activeIndex,

                        this.points.length - 1
                    )
                );

                this.selectPoint(index, {

                    focus: false,

                    notify: false
                });
            }

            this.mapNeedsFit = true;

            return this;
        },

        // ==========================================
        // MAP INITIALIZATION
        // ==========================================

        initMap() {

            if (this.map) {

                return this;
            }

            const element = document.getElementById(
                this.config.mapId
            );

            if (!element) {

                console.warn(
                    'YapitaRouteDetailAsideV2: map element not found.'
                );

                return this;
            }

            const mapOptions = this.parseJson(
                this.route.options_map,

                {}
            );

            const center =

                this.getCoordinates(mapOptions.center) ||

                this.points[0]?.position ||

                YapitaRouteDetailGeometry.getRouteCoordinates(
                    this.route
                ) ||

                [0, 0];

            const zoom = Number(
                mapOptions.zoom ?? 16
            );

            this.map = L.map(element, {

                zoomControl: true,

                scrollWheelZoom: false,

                attributionControl: true,

                maxZoom: this.config.maxZoom,

                dragging: true,

                touchZoom: true,

                doubleClickZoom: true

            }).setView(
                center,

                Number.isFinite(zoom) ? zoom : 16
            );

            // ======================================
            // BASE LAYER
            // ======================================

            const baseLayer =

                this.config.createBaseLayer?.();

            baseLayer?.addTo(this.map);

            // ======================================
            // ROUTE DRAWINGS
            // ======================================

            this.layer = L.featureGroup()

                .addTo(this.map);

            // ======================================
            // RESIZE OBSERVER
            // ======================================

            if (typeof ResizeObserver !== 'undefined') {

                this.resizeObserver =

                    new ResizeObserver(() => {

                        if (
                            !this.isOpen ||
                            this.activeTab !== 'map'
                        ) {

                            return;
                        }

                        this.map?.invalidateSize({

                            pan: false
                        });
                    });

                this.resizeObserver.observe(element);
            }

            return this;
        },

        // ==========================================
        // DRAWINGS
        // ==========================================

        renderDrawings(drawings = []) {

            if (!this.layer) {

                return this;
            }

            this.layer.clearLayers();

            this.markers = [];

            const rows = this.getArray(drawings);

            // ======================================
            // POLYLINES AND POLYGONS
            // ======================================

            rows.forEach(drawing => {

                const type = String(
                    drawing.rd_type ??
                    drawing.type ??
                    ''
                ).toLowerCase();

                const options = this.parseJson(
                    drawing.rd_options_type ??
                    drawing.options,

                    {}
                );

                // ==================================
                // POLYLINE
                // ==================================

                if (type === 'polyline') {

                    const path =

                        YapitaRouteDetailGeometry.normalizePath(
                            options.path ??
                            options.paths ??
                            []
                        );

                    if (path.length < 2) {

                        return;
                    }

                    L.polyline(path, {

                        color:

                            options.strokeColor ||
                            '#2149bd',

                        weight:

                            Number(options.strokeWeight) || 4,

                        opacity:

                            Number(
                                options.strokeOpacity ?? .85
                            ),

                        interactive: false,

                        bubblingMouseEvents: false

                    }).addTo(this.layer);

                    return;
                }

                // ==================================
                // POLYGON
                // ==================================

                if (type === 'polygon') {

                    const paths =

                        YapitaRouteDetailGeometry.normalizePath(
                            options.paths ??
                            options.path ??
                            []
                        );

                    const nested = Array.isArray(
                        paths[0]?.[0]
                    );

                    const valid = nested

                        ? paths.some(
                            ring => ring.length >= 3
                        )

                        : paths.length >= 3;

                    if (!valid) {

                        return;
                    }

                    L.polygon(paths, {

                        color:

                            options.strokeColor ||
                            '#2149bd',

                        fillColor:

                            options.fillColor ||
                            '#2149bd',

                        weight:

                            Number(options.strokeWeight) || 3,

                        opacity:

                            Number(
                                options.strokeOpacity ?? .85
                            ),

                        fillOpacity:

                            Number(
                                options.fillOpacity ?? .15
                            ),

                        interactive: false,

                        bubblingMouseEvents: false

                    }).addTo(this.layer);
                }
            });

            // ======================================
            // INTERACTIVE MARKERS
            // ======================================

            this.points.forEach(point => {

                this.addMarker(
                    point,

                    point.position
                );
            });

            return this;
        },

        // ==========================================
        // ADD MARKER
        // ==========================================

        addMarker(point, position) {

            const index = point.index;

            const marker = L.marker(position, {

                icon: this.createMarkerIcon(
                    point,

                    index === this.activeIndex
                ),

                title: this.getPointName(point),

                keyboard: true,

                riseOnHover: true,

                bubblingMouseEvents: false
            });

            marker.on('click', () => {

                this.selectPoint(index);
            });

            marker.addTo(this.layer);

            this.markers[index] = marker;

            return this;
        },

        // ==========================================
        // MARKER ICON
        // ==========================================

        createMarkerIcon(point, selected = false) {

            const content = document.createElement(
                'div'
            );

            content.className =

                'yrda-marker__content';

            if (selected) {

                content.classList.add(
                    'is-selected'
                );
            }

            const src = this.getResourceUrl(
                point.rd_src
            );

            if (src) {

                const image = document.createElement(
                    'img'
                );

                image.alt = '';

                image.draggable = false;

                image.addEventListener('error', () => {

                    image.remove();

                    content.textContent =

                        String(point.index + 1);

                }, {

                    once: true
                });

                content.appendChild(image);

                image.src = src;

            } else {

                content.textContent =

                    String(point.index + 1);
            }

            return L.divIcon({

                className: 'yrda-marker',

                html: content,

                iconSize: [32, 39],

                iconAnchor: [16, 39]
            });
        },

        // ==========================================
        // NAVIGATION
        // ==========================================

        renderNavigation() {

            const $container = this.find('points');

            $container.empty();

            this.points.forEach((point, index) => {

                const name = this.getPointName(point);

                $('<button>', {

                    type: 'button',

                    class: 'yrda__point-button',

                    text: index + 1,

                    title: name,

                    'aria-label':

                        `Parada ${index + 1}: ${name}`,

                    'aria-pressed': 'false',

                    'data-role': 'select-point',

                    'data-index': index

                }).appendTo($container);
            });

            const hasPoints = this.points.length > 0;

            this.show('navigation', hasPoints);

            this.show('point-detail', hasPoints);

            return this;
        },

        // ==========================================
        // SELECT POINT
        // ==========================================

        selectPoint(index, options = {}) {

            if (
                !Number.isInteger(index) ||
                index < 0 ||
                index >= this.points.length
            ) {

                return this;
            }

            const settings = {

                focus: true,

                notify: true,

                ...options
            };

            const previousIndex = this.activeIndex;

            // ======================================
            // RESTORE PREVIOUS MARKER
            // ======================================

            if (
                previousIndex >= 0 &&
                previousIndex !== index
            ) {

                this.markers[previousIndex]?.setIcon(
                    this.createMarkerIcon(
                        this.points[previousIndex],

                        false
                    )
                );

                this.markers[previousIndex]

                    ?.setZIndexOffset(0);
            }

            // ======================================
            // SELECT CURRENT MARKER
            // ======================================

            this.activeIndex = index;

            const point = this.points[index];

            const marker = this.markers[index];

            marker?.setIcon(
                this.createMarkerIcon(
                    point,

                    true
                )
            );

            marker?.setZIndexOffset(1000);

            // ======================================
            // UPDATE NAVIGATION
            // ======================================

            this.text(
                'counter',

                `Parada ${index + 1} de ${this.points.length}`
            );

            this.find('previous').prop(
                'disabled',

                index === 0
            );

            this.find('next').prop(
                'disabled',

                index === this.points.length - 1
            );

            const $buttons =

                this.find('points').children();

            $buttons

                .removeClass('is-active')

                .attr('aria-pressed', 'false');

            const $active = $buttons.eq(index);

            $active

                .addClass('is-active')

                .attr('aria-pressed', 'true');

            // ======================================
            // SCROLL ACTIVE NUMBER
            // ======================================

            this.scrollActivePoint($active[0]);

            // ======================================
            // POINT INFORMATION
            // ======================================

            this.renderPoint(point);

            // ======================================
            // MAP FOCUS
            // ======================================

            if (settings.focus) {

                this.focusPoint(index);
            }

            // ======================================
            // EVENT
            // ======================================

            if (settings.notify) {

                this.config.onPointSelected?.({

                    route: this.route,

                    point,

                    index,

                    previousIndex,

                    total: this.points.length
                });
            }

            return this;
        },

        // ==========================================
        // SCROLL ACTIVE POINT
        // ==========================================

        scrollActivePoint(button) {

            const container = this.find('points')[0];

            if (!container || !button) {

                return this;
            }

            const left =

                button.getBoundingClientRect().left -

                container.getBoundingClientRect().left +

                container.scrollLeft;

            container.scrollTo({

                left:

                    left -

                    container.clientWidth / 2 +

                    button.clientWidth / 2,

                behavior: 'smooth'
            });

            return this;
        },

        // ==========================================
        // FOCUS POINT
        // ==========================================

        focusPoint(index) {

            if (
                !this.map ||
                this.activeTab !== 'map'
            ) {

                return this;
            }

            const point = this.points[index];

            if (!point?.position) {

                return this;
            }

            this.map.stop();

            const zoom = Math.min(
                this.config.pointZoom,

                this.config.maxZoom
            );

            const reducedMotion =

                window.matchMedia?.(
                    '(prefers-reduced-motion: reduce)'
                ).matches;

            if (reducedMotion) {

                this.map.setView(
                    point.position,

                    zoom
                );

            } else {

                this.map.flyTo(
                    point.position,

                    zoom,

                    {

                        duration: .65
                    }
                );
            }

            return this;
        },

        // ==========================================
        // POINT DETAILS
        // ==========================================

        // ==========================================
// RENDER POINT
// ==========================================

        renderPoint(point) {

            const name = this.getPointName(point);

            const category = this.getPointCategory(point);

            const subcategory = this.getPointSubcategory(point);

            const subtitle = String(

                point.rd_subtitle || ''

            ).trim();

            const description = String(

                point.rd_description || ''

            ).trim();

            const meta = this.getCategoryMeta(category);

            // ======================================
            // POINT POSITION
            // ======================================

            this.text(

                'point-position',

                `PARADA ${String(point.index + 1)
                    .padStart(2, '0')}`

            );

            // ======================================
            // CLASSIFICATION
            // ======================================

            this.text('category', category);

            this.text('subcategory', subcategory);

            this.show('category', !!category);

            this.show('subcategory', !!subcategory);

            this.show(

                'classification',

                !!category || !!subcategory

            );

            this.find('classification').attr(

                'data-category',

                meta.key

            );

            // ======================================
            // NAME
            // ======================================

            this.text('point-name', name);

            // ======================================
            // SUBTITLE
            // ======================================

            this.text(

                'point-subtitle',

                subtitle

            );

            this.show(

                'point-subtitle',

                !!subtitle &&

                this.normalizeText(subtitle) !== 'marker'

            );

            // ======================================
            // DESCRIPTION
            // ======================================

            this.text(

                'point-description',

                description

            );

            this.show(

                'description-section',

                !!description

            );

            // ======================================
            // IMAGE
            // ======================================

            this.renderPointImage(point);

            // ======================================
            // NEW: EXPERIENCE 3D / AR
            // ======================================

            this.renderPointAR(point);

            // ======================================
            // DIRECTIONS
            // ======================================

            this.renderDirections(point);

            // ======================================
            // SHOW DETAIL
            // ======================================

            this.show('point-detail');

            return this;

        },
// ==========================================
// POINT EXPERIENCE - 3D / AR
// ==========================================

        renderPointAR(point = {}) {

            const $button = this.find('view-ar');

            if (!$button.length) {

                return this;

            }

            // ======================================
            // RESET PREVIOUS RESOURCE
            // ======================================

            $button

                .prop('hidden', true)

                .removeAttr('data-source-rd_src_glb')

                .removeAttr('data-source-rd_src_usdz');

            // ======================================
            // GET GLB RESOURCE
            // ======================================

            const glbUrl = this.getResourceUrl(

                point?.rd_src_glb

            );

            // ======================================
            // RESOURCE NOT AVAILABLE
            // ======================================

            if (!glbUrl) {

                return this;

            }

            // ======================================
            // ASSIGN GLB RESOURCE
            // ======================================

            $button.attr(

                'data-source-rd_src_glb',

                glbUrl

            );

            // ======================================
            // OPTIONAL IOS RESOURCE
            // ======================================

            const usdzUrl = this.getResourceUrl(

                point?.rd_src_usdz

            );

            if (usdzUrl) {

                $button.attr(

                    'data-source-rd_src_usdz',

                    usdzUrl

                );

            }

            // ======================================
            // SHOW EXPERIENCE BUTTON
            // ======================================

            $button.prop('hidden', false);

            return this;

        },
        // ==========================================
        // POINT IMAGE
        // ==========================================

        renderPointImage(point) {

            const imageUrl = this.getResourceUrl(
                point.rd_src
            );

            const $image = this.find('point-image');

            $image

                .off('.yrdaImage')

                .removeAttr('src');

            this.show('media', !!imageUrl);

            if (!imageUrl) {

                return this;
            }

            $image

                .one('error.yrdaImage', () => {

                    this.show('media', false);
                })

                .attr({

                    alt: this.getPointName(point),

                    src: imageUrl
                });

            return this;
        },

        // ==========================================
        // DIRECTIONS
        // ==========================================

        renderDirections(point) {

            const $button = this.find('directions');

            $button.removeAttr('href');

            this.show('directions', false);

            if (!point.position) {

                return this;
            }

            const position = this.getCoordinates(
                point.position
            ) || point.position;

            const lat = Number(position.lat);

            const lng = Number(position.lng);

            if (
                !Number.isFinite(lat) ||
                !Number.isFinite(lng) ||
                Math.abs(lat) > 90 ||
                Math.abs(lng) > 180
            ) {

                return this;
            }

            const params = new URLSearchParams({

                api: '1',

                destination: `${lat},${lng}`
            });

            $button.attr({

                href:

                    `https://www.google.com/maps/dir/?${params.toString()}`,

                target: '_blank',

                rel: 'noopener noreferrer'
            });

            this.show('directions');

            return this;
        },

        // ==========================================
        // FIT COMPLETE ROUTE
        // ==========================================

        fitMap() {

            if (!this.map || !this.layer) {

                return this;
            }

            const bounds = this.layer.getBounds();

            if (!bounds.isValid()) {

                return this;
            }

            // Espacio ocupado por el paginado flotante.

            const navigation = this.find('navigation')[0];

            const navigationHeight =
                navigation && !navigation.hidden
                    ? navigation.offsetHeight
                    : 0;

            this.map.stop();

            this.map.invalidateSize({

                pan: false
            });

            this.map.fitBounds(bounds, {

                paddingTopLeft: [35, 45],

                paddingBottomRight: [
                    35,
                    35 + navigationHeight
                ],

                maxZoom: this.config.maxFitZoom,

                animate: false
            });

            this.mapNeedsFit = false;

            return this;
        },

        // ==========================================
        // SHARE URL
        // ==========================================

        getShareUrl() {

            if (!this.route) {

                return '';
            }

            const value =

                this.config.getShareUrl?.(this.route) ||

                this.route.share_url ||

                '';

            if (!value) {

                return '';
            }

            try {

                const url = new URL(
                    value,

                    window.location.origin
                );

                if (
                    !['http:', 'https:']
                        .includes(url.protocol)
                ) {

                    return '';
                }

                return url.href;

            } catch (error) {

                return '';
            }
        },

        // ==========================================
        // SHARE ROUTE
        // ==========================================

        async shareRoute() {

            if (!this.route) {

                return this;
            }

            const route = this.route;

            const url = this.getShareUrl();

            this.text('share-feedback', '');

            if (!url) {

                this.text(
                    'share-feedback',

                    'El enlace público de esta ruta no está disponible.'
                );

                return this;
            }

            const name =

                route.name || 'Chasqui Ñan';

            const shareData = {

                title: name,

                text:

                    `¡Descubre ${name}! ` +

                    'Explora sus lugares, historias y experiencias ' +

                    'con Chasqui Ñan de Yapita.',

                url
            };

            let method = null;

            try {

                if (

                    typeof navigator.share === 'function' &&

                    (

                        !navigator.canShare ||

                        navigator.canShare(shareData)
                    )
                ) {

                    await navigator.share(shareData);

                    method = 'native';

                } else {

                    const copied = await this.copyText(url);

                    if (copied) {

                        method = 'clipboard';

                        if (this.isOpen && this.route === route) {

                            this.text(
                                'share-feedback',

                                '¡Enlace copiado correctamente!'
                            );
                        }

                    } else {

                        if (this.isOpen && this.route === route) {

                            this.text(
                                'share-feedback',

                                url
                            );
                        }
                    }
                }

            } catch (error) {

                if (error.name === 'AbortError') {

                    return this;
                }

                const copied = await this.copyText(url);

                if (copied) {

                    method = 'clipboard';
                }

                if (this.isOpen && this.route === route) {

                    this.text(
                        'share-feedback',

                        copied

                            ? '¡Enlace copiado correctamente!'

                            : url
                    );
                }
            }

            if (method) {

                this.config?.onShare?.({

                    route,

                    url,

                    method
                });
            }

            return this;
        },

        // ==========================================
        // COPY TEXT
        // ==========================================

        async copyText(value) {

            if (navigator.clipboard?.writeText) {

                try {

                    await navigator.clipboard.writeText(
                        value
                    );

                    return true;

                } catch (error) {

                    // Continue with fallback.
                }
            }

            const textarea = document.createElement(
                'textarea'
            );

            textarea.value = value;

            textarea.setAttribute('readonly', '');

            textarea.style.position = 'fixed';

            textarea.style.left = '-9999px';

            textarea.style.top = '0';

            textarea.style.fontSize = '16px';

            const previousFocus = document.activeElement;

            document.body.appendChild(textarea);

            let copied = false;

            try {

                textarea.focus();

                textarea.select();

                textarea.setSelectionRange(
                    0,

                    textarea.value.length
                );

                copied = document.execCommand('copy');

            } catch (error) {

                copied = false;

            } finally {

                textarea.remove();

                if (previousFocus?.isConnected) {

                    previousFocus.focus({

                        preventScroll: true
                    });
                }
            }

            return copied;
        },

        // ==========================================
        // DESTROY MAP
        // ==========================================

        destroyMap() {

            this.resizeObserver?.disconnect();

            this.resizeObserver = null;

            if (this.map) {

                this.map.stop();

                this.map.remove();
            }

            this.map = null;

            this.layer = null;

            this.markers = [];

            this.mapNeedsFit = true;

            return this;
        },

        // ==========================================
        // CLEAR CONTENT
        // ==========================================

        clearContent() {

            this.destroyMap();

            this.points = [];

            this.markers = [];

            this.categoryGroups = [];

            this.activityCount = 0;

            this.activeIndex = -1;

            this.activeCategory = 'all';

            this.activeTab = 'overview';

            this.tabScroll = {};

            this.mapNeedsFit = true;

            if (!this.$root?.length) {

                return this;
            }

            // ======================================
            // CLEAR DYNAMIC CONTAINERS
            // ======================================

            [

                'points',

                'activities',

                'categories',

                'totem-filters',

                'totems-list'

            ].forEach(role => {

                this.find(role).empty();
            });

            // ======================================
            // CLEAR TEXT
            // ======================================

            [

                'route-description',

                'point-position',

                'point-name',

                'point-subtitle',

                'point-description',

                'category',

                'subcategory',

                'counter',

                'share-feedback',

                'totem-results',

                'error-message'

            ].forEach(role => {

                this.text(role, '');
            });

            // ======================================
            // RESET STATISTICS
            // ======================================

            this.text('total-points', 0);

            this.text('total-activities', 0);

            this.text('total-categories', 0);

            // ======================================
            // RESET IMAGE
            // ======================================

            this.find('point-image')

                .off('.yrdaImage')

                .removeAttr('src')

                .attr('alt', '');

            // ======================================
            // RESET DIRECTIONS
            // ======================================

            this.find('directions')

                .removeAttr('href');
// ======================================
// RESET EXPERIENCE 3D / AR
// ======================================

            this.renderPointAR();
            // ======================================
            // RESET PANELS
            // ======================================

            this.$root

                .find('[data-panel]')

                .prop('hidden', true);

            this.$root

                .find('[data-panel="overview"]')

                .prop('hidden', false);

            // ======================================
            // RESET TABS
            // ======================================

            this.find('tab')

                .removeClass('is-active')

                .attr('aria-pressed', 'false');

            this.find('tab')

                .filter('[data-tab="overview"]')

                .addClass('is-active')

                .attr('aria-pressed', 'true');

            // ======================================
            // HIDE SECTIONS
            // ======================================

            [

                'point-detail',

                'media',

                'directions',

                'navigation',

                'tabs',

                'footer',

                'body',

                'loading',

                'error',

                'activities-section',

                'categories-section'

            ].forEach(role => {

                this.show(role, false);
            });

            this.find('body').scrollTop(0);

            return this;
        },

        // ==========================================
        // CLOSE
        // ==========================================

        close(notify = true) {

            if (!this.$root?.length) {

                this.unlockBody();

                return this;
            }

            const wasOpen = this.isOpen;

            const previousRoute = this.route;

            const previousFocus = this.previousFocus;

            this.isOpen = false;

            this.clearContent();

            this.route = null;

            this.previousFocus = null;

            this.$root

                .prop('hidden', true)

                .attr({

                    'aria-hidden': 'true',

                    'aria-modal': 'false',

                    'aria-busy': 'false'
                });

            this.unlockBody();

            if (wasOpen && notify) {

                this.config?.onClose?.({

                    route: previousRoute
                });

                if (previousFocus?.isConnected) {

                    previousFocus.focus({

                        preventScroll: true
                    });
                }
            }

            return this;
        },

        // ==========================================
        // DESTROY
        // ==========================================

        destroy() {

            this.close(false);

            this.destroyMap();

            this.unlockBody();

            this.$root?.off(
                '.YapitaRouteDetailAsideV2'
            );

            $(document).off(
                '.YapitaRouteDetailAsideV2'
            );

            this.$root = null;

            this.config = null;

            this.route = null;

            this.previousFocus = null;

            return this;
        }
    };


    // ==========================================
    // API / CICLO DE VIDA DEL DETALLE DE RUTA
    // ==========================================
    var YapitaRouteDetailManager = {

        selectors: {
            endpoint: '#route-detail-manager-action',
            aside: '#yapita-route-detail-aside'
        },

        initialized: false,

        request: null,

        active: null,

        sequence: 0,

        init() {

            if (this.initialized) {
                return true;
            }

            const $aside = $(this.selectors.aside);

            if ($aside.length !== 1) {

                console.error(
                    '[YapitaRouteDetailManager] Aside inexistente o duplicado.'
                );

                return false;
            }

            const self = this;

            YapitaRouteDetailAsideV2.init({

                selector: this.selectors.aside,

                mapId: 'yrda-map',

                initialTab: 'overview',

                maxFitZoom: 19,

                pointZoom: 19,

                maxZoom: 19,

                onClose: function () {
                    self.cancel();
                },

                onRetry: function () {

                    if (self.active) {
                        self.open(self.active, true);
                    }

                },

                onRendered: function (data) {

                    console.log(
                        '[YapitaRouteDetailAsideV2] Detalle generado:',
                        data
                    );

                }

            });

            this.initialized = !!YapitaRouteDetailAsideV2.$root?.length;

            return this.initialized;

        },

        cancel() {
            this.sequence++;

            const request = this.request;

            this.request = null;
            this.active = null;

            if (request) request.abort();
        },

        close() {
            this.cancel();

            if (this.initialized && YapitaRouteDetailAsideV2.isOpen) {
                YapitaRouteDetailAsideV2.close(false);
            }
        },

        isCurrent(sequence, selection) {
            return this.sequence === sequence &&
                this.active === selection &&
                selection.context.isCurrent() &&
                YapitaRouteDetailAsideV2.isOpen;
        },

        // selection: { id, row, context }
        open(selection, force = false) {

            if (!selection?.context?.isCurrent?.() ||
                selection.context.mode !== 'routes' ||
                !this.init()) return false;

            const id = Number(selection.row?.routes_map_id ?? selection.id);

            if (!Number.isSafeInteger(id) || id <= 0) return false;

            if (!force && this.active?.id === id &&
                this.active.context === selection.context &&
                YapitaRouteDetailAsideV2.isOpen) {

                return this.request || true;
            }

            this.cancel();

            const self = this;

            const active = {
                id: id,
                row: selection.row || {},
                context: selection.context
            };

            this.active = active;

            const sequence = this.sequence;

            YapitaRouteDetailAsideV2.open(active.row);

            const url = $(this.selectors.endpoint).val();

            if (!url) {
                YapitaRouteDetailAsideV2.showError('Endpoint de detalle no configurado.');
                return false;
            }

            const headers = {Accept: 'application/json'};

            const csrf = $('meta[name="csrf-token"]').attr('content');

            if (csrf) headers['X-CSRF-TOKEN'] = csrf;

            const request = $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                data: {routes_map_id: id},
                headers: headers,
                timeout: 30000
            });

            this.request = request;

            request.done(function (response) {

                if (!self.isCurrent(sequence, active)) return;

                const data = response?.data;

                if (response?.success !== true ||
                    !data ||
                    !Array.isArray(data.routes_drawing_data) ||
                    Number(data.routes_map_id) !== id) {

                    YapitaRouteDetailAsideV2.showError(
                        response?.message || 'No se pudo cargar el detalle de esta ruta.'
                    );

                    return;
                }

                try {

                    YapitaRouteDetailAsideV2.render(data);

                } catch (error) {

                    console.error('[Yapita] Error al renderizar ruta:', error);

                    YapitaRouteDetailAsideV2.showError('No se pudo visualizar el recorrido.');

                }
            });

            request.fail(function (xhr, status) {

                if (status !== 'abort' && self.isCurrent(sequence, active)) {

                    YapitaRouteDetailAsideV2.showError(
                        xhr.responseJSON?.message || 'No se pudo consultar esta ruta.'
                    );

                }
            });

            request.always(function () {

                if (self.sequence === sequence) self.request = null;

            });

            return request;
        }
    };

</script>
