@include('frontend.web.shopPage.assets.js.process.utils-filters-categories')
@include('frontend.web.shopPage.assets.js.process.utils-grid-manager')
@include('frontend.web.shopPage.assets.js.process.utils-shop-cart')
@include('frontend.web.shopPage.assets.js.process.utils-shop-product')


<script id="app-script">
    var appInitCurrent = new Vue(
        {
            directives: {
                'init-select': {
                    inserted: function (el, binding, vnode, vm, arg) {
                        var paramsInput = binding.value;
                        var initMethod = paramsInput['initMethod'];
                        initMethod({
                            elementInit: el,
                            params: paramsInput
                        });
                    }
                },
                'init-listing-items': {
                    inserted: function (el, binding, vnode, vm, arg) {
                        var paramsInput = binding.value;
                        var initMethod = paramsInput['initMethod'];
                        initMethod({
                            elementInit: el,
                            params: paramsInput
                        });
                    }
                },
            },
            computed: {

                ...ShopCartComputed,
                ...ShopProductComputed
            },
            mounted: async function () {
                var once = {
                    lat: defaultLatLng[0],
                    lng: defaultLatLng[1]
                };
                this.configDataMapManager.data.latLng = [once.lat, once.lng];
                this.model.attributes.location = {
                    ...this.model.attributes.location,
                    lat: once.lat,
                    lng: once.lng,
                };
                this.configDataFiltersCategories.data.latLng = [defaultLatLng[0], defaultLatLng[1]];
                this.configDataFiltersCategories.allow = true;
                this.initCurrentComponent();
                appThis = this;
                window.addEventListener('keydown', this.onEscClose);
                var dataBusiness = $dataManagerPage.dataBusinessInformation.businessData;

                var configurationSchedule = this.mapperDataScheduleBusiness($dataManagerPage.dataBusinessInformation.dataSchedules);
                console.log("hola--------", configurationSchedule);
                this.businessInformation.information.title = dataBusiness["title"];
                var businessId = dataBusiness["id"];
                this.businessInformation.information.id = businessId;
                this.businessInformation.information.url = $urlRouteBusiness + "/" + businessId;
                this.businessInformation.information.source = $publicAsset + dataBusiness["source"];
                this.businessInformation.subcategory.title = dataBusiness["business_subcategories"];
                this.businessInformation.subcategory.id = dataBusiness["business_subcategories_id"];
                this.businessInformation.category.title = dataBusiness["business_categories"];
                this.businessInformation.category.id = dataBusiness["business_categories_id"];
                var linksManagement = [
                    {
                        id: -1,
                        title: '{{__('frontend.business-details.menu-top.six.title')}}',
                        icon: 'fa fa-gamepad',
                        link: $urlRouteGamesBusiness.replace('/-1', '') + "/" + businessId,
                        'description': '{{__('frontend.business-details.menu-top.six.option-description')}}',
                        'options': [
                            '{{__('frontend.business-details.menu-top.six.option-one')}}',
                            '{{__('frontend.business-details.menu-top.six.option-two')}}',

                        ]
                    },
                    {
                        id: -1,
                        title: '{{__('frontend.business-details.menu-top.seven.title')}}',
                        icon: 'fa fa-gift',
                        link: $urlRouteRewardsBusiness.replace('/-1', '') + "/" + businessId,
                        'description': '{{__('frontend.business-details.menu-top.seven.option-description')}}',
                        'options': [
                            '{{__('frontend.business-details.menu-top.seven.option-one')}}',
                            '{{__('frontend.business-details.menu-top.seven.option-two')}}',
                            '{{__('frontend.business-details.menu-top.seven.option-three')}}',
                        ]
                    },
                    {
                        id: -1,
                        title: '{{__('frontend.business-details.menu-top.eight.title')}}',
                        icon: 'fa fa-commenting',
                        link: $urlRouteRateBusiness.replace('/-1', '') + "/" + businessId,
                        'description': '{{__('frontend.business-details.menu-top.eight.option-description')}}',
                        'options': [
                            '{{__('frontend.business-details.menu-top.eight.option-one')}}',
                            '{{__('frontend.business-details.menu-top.eight.option-two')}}',
                            '{{__('frontend.business-details.menu-top.eight.option-three')}}',
                        ]
                    }
                ];
                this.businessInformation.linksManagement = linksManagement;
                this.managerAside();
            },
            el: '#app-management',
            created: async function () {

                $thisV = this;
                $(window).on('resize orientationchange', function () {
                    $thisV.initViewProcess();
                });
                $(function () {
                    $thisV.initViewProcess();
                });
            },

            beforeDestroy() {
                window.removeEventListener('keydown', this.onEscClose);
                this.destroyShopBusinessAsideEvents();
            },
            data: {
                //MENU
                menuCurrent: [],
                managerLoading: {
                    map: {
                        view: true
                    },
                    data: {
                        view: true
                    },
                    page: {
                        view: true
                    }
                },
                configGridAdmin: {
                    html: '',
                    data: [],
                    isEmpty: false,
                    msj: {
                        empty: '<h1>' + @json(__('shop-business-grid-empty')) + '</h1>',
                    }
                },
                model: {
                    attributes: {
                        'keywords': null,
                        'location': {lat: defaultLatLng[0], lng: defaultLatLng[1]},
                        'country_id': null,
                        'subCategoryIdsString': null,
                        'distance': 2,
                        'check': false,
                        currentPage: 0
                    }
                },
                configDataMapManager: {
                    allow: false,
                    data: {
                        tasks: [],
                        latLng: defaultLatLng,

                    }
                },
                configDataFiltersCategories: {
                    allow: false,
                    data: {
                        latLng: defaultLatLng,
                        distanceKm: 2,
                        locationCheck: false,
                        categories: $dataManagerPage.categoriesData
                    }
                },

                isFiltersOpen: false,
                gridConfig: {
                    selectorCurrent: "#grid-registers-grid",
                    url: $("#action-manager-getAdminShopPageByBusiness").val()
                },
                managerMenuConfig: {
                    view: false,
                    menuCurrent: [],
                    rowId: null
                },
                filters: {
                    categoryId: -1,
                    subcategoryId: -1,

                },
                businessInformation: {
                    information: {title: "", id: -1, source: "", url: ''},
                    category: {title: "", id: -1},
                    subcategory: {title: "", id: -1},
                    starManagement: {count: 0, numberStar: 5, numberPerson: 0},
                    linksManagement: [
                        {id: -1, title: '', icon: '', link: ''}
                    ],

                },
                shopManager: {
                    productAside: {

                        visible: false,

                        data: null,

                        state: {

                            activeImageIndex: 0,

                            promotionsExpanded: false,

                            feedback: {

                                visible: false,

                                type: 'success',

                                message: ''

                            },

                            error: ''

                        },

                        favorites: [],

                        config: {

                            enabled: true,

                            showGallery: true,
                            showCategory: true,
                            showSubcategory: true,
                            showDescription: true,
                            showCode: false,
                            showStock: false,

                            showPrice: true,
                            showOldPrice: true,
                            showDiscount: true,
                            showTax: true,

                            showPoints: true,
                            showPromotions: true,

                            showFavorite: true,
                            showShare: true,
                            showBusiness: true,

                            showQuantity: true,
                            showAdd: true,

                            useMockData: false

                        },

                        translations: {

                            cartQuantity: @json(__('shop-business-cart-quantity')),

                            cartSubtotal: @json(__('shop-business-cart-subtotal')),

                            cartEmpty: @json(__('shop-business-cart-empty')),

                            cartAdded: @json(__('shop-business-cart-added')),

                            cartUpdated: @json(__('shop-business-cart-updated')),

                            cartRemoved: @json(__('shop-business-cart-removed')),

                            cartUnits: @json(__('shop-business-cart-added-units')),

                            title: @json(__('shop-business-product-title')),

                            close: @json(__('shop-business-product-close')),

                            description: @json(__('shop-business-product-description')),

                            noDescription: @json(__('shop-business-product-no-description')),

                            code: @json(__('shop-business-product-code')),

                            stock: @json(__('shop-business-product-stock')),

                            price: @json(__('shop-business-product-price')),

                            oldPrice: @json(__('shop-business-product-old-price')),

                            unavailablePrice: @json(__('shop-business-product-unavailable-price')),

                            savings: @json(__('shop-business-product-savings')),

                            perUnit: @json(__('shop-business-product-per-unit')),

                            points: @json(__('shop-business-product-points')),

                            earnPoints: @json(__('shop-business-product-earn-points')),

                            pointsDescription: @json(__('shop-business-product-points-description')),

                            estimatedPoints: @json(__('shop-business-product-estimated-points')),

                            promotions: @json(__('shop-business-product-promotions')),

                            promotionsDescription: @json(__('shop-business-product-promotions-description')),

                            favorite: @json(__('shop-business-product-favorite')),

                            removeFavorite: @json(__('shop-business-product-remove-favorite')),

                            share: @json(__('shop-business-product-share')),

                            soldBy: @json(__('shop-business-product-sold-by')),

                            quantity: @json(__('shop-business-product-quantity')),

                            increase: @json(__('shop-business-product-increase')),

                            decrease: @json(__('shop-business-product-decrease')),

                            add: @json(__('shop-business-product-add')),

                            added: @json(__('shop-business-product-added')),

                            inCart: @json(__('shop-business-product-in-cart')),

                            previousImage: @json(__('shop-business-product-previous-image')),

                            nextImage: @json(__('shop-business-product-next-image')),

                            quantityLimit: @json(__('shop-business-product-quantity-limit')),

                            unavailable: @json(__('shop-business-product-unavailable'))

                        }

                    },
                    businessAside: {
                        state: {
                            scheduleExpanded: false
                        },

                        showSchedule: true,
                        visible: false,

                        data: null,

                        config: {
                            showStatistics: true,

                            statistics: {

                                useMockData: false,

                                showVisits: true,

                                showCustomers: true,

                                showPrizes: true

                            },
                            showShare: true,
                            showSchedule: true,
                            showLocation: true,
                            showContact: true,
                            showReviews: true,
                            showPromotions: true,
                            showBenefits: true,
                            useMockData: true

                        },

                        translations: {
                            whatsappGreeting: @json(__('shop-business-whatsapp-greeting')),

                            whatsappMessage: @json(__('shop-business-whatsapp-message')),

                            addressAnd: @json(__('shop-business-address-and')),

                            mockPromotionDescription: @json(__('shop-business-mock-promotion-description')),

                            benefitGames: @json(__('shop-business-benefit-games')),

                            benefitDiscounts: @json(__('shop-business-benefit-discounts')),

                            benefitRewards: @json(__('shop-business-benefit-rewards')),
                            statisticsTitle: @json(__('shop-business-aside-statistics-title')),

                            statisticsDescription: @json(__('shop-business-aside-statistics-description')),

                            statisticsVisits: @json(__('shop-business-aside-statistics-visits')),

                            statisticsCustomers: @json(__('shop-business-aside-statistics-customers')),

                            statisticsPrizes: @json(__('shop-business-aside-statistics-prizes')),

                            whatsapp: @json(__('shop-business-aside-whatsapp')),

                            whatsappDescription: @json(__('shop-business-aside-whatsapp-description')),

                            share: @json(__('shop-business-aside-share')),

                            shareDescription: @json(__('shop-business-aside-share-description')),

                            shareTitle: @json(__('shop-business-aside-share-title')),

                            shareMessage: @json(__('shop-business-aside-share-message')),

                            close: @json(__('shop-business-aside-close')),

                            schedule: @json(__('shop-business-aside-schedule')),

                            location: @json(__('shop-business-aside-location')),

                            contact: @json(__('shop-business-aside-contact')),

                            reviews: @json(__('shop-business-aside-reviews')),

                            promotions: @json(__('shop-business-aside-promotions')),

                            benefits: @json(__('shop-business-aside-benefits')),

                            noSchedule: @json(__('shop-business-aside-no-schedule')),

                            noLocation: @json(__('shop-business-aside-no-location')),

                            noContact: @json(__('shop-business-aside-no-contact')),

                            noReviews: @json(__('shop-business-aside-no-reviews')),

                            noPromotions: @json(__('shop-business-aside-no-promotions')),

                            copy: @json(__('shop-business-aside-copy')),

                            copied: @json(__('shop-business-aside-copied')),

                            viewLocation: @json(__('shop-business-aside-view-location')),

                            viewReviews: @json(__('shop-business-aside-view-reviews')),

                            mock: @json(__('shop-business-aside-mock'))

                        }

                    },
                    header: {

                        schedule: {
                            status: 'UNKNOWN',
                            label: @json(__('shop-business-header-unknown')),
                            text: '',
                            data: []

                        },

                        translations: {

                            open: @json(__('shop-business-header-open')),

                            closed: @json(__('shop-business-header-closed')),

                            unknown: @json(__('shop-business-header-unknown')),
                            today: @json(__('shop-business-header-today')),


                            more: @json(__('shop-business-header-more'))

                        }

                    },
                    catalog: {

                        card: {

                            showCategory: true,

                            showDescription: true,

                            showFavorite: false,

                            showAdd: true,

                            showPoints: true,

                            showDiscount: true,

                            showOldPrice: true,

                            showTaxLabel: false,

                            showStock: false,

                            showCode: false,

                            imageMode: 'cover',

                            fallbackImage: '/images/default-product.png'

                        },

                        translations: {
                            taxPercentage: @json(__('shop-business-catalog-tax-percentage')),
                            noName: @json(__('shop-business-catalog-no-name')),

                            add: @json(__('shop-business-catalog-add')),

                            favorite: @json(__('shop-business-catalog-favorite')),

                            viewProduct: @json(__('shop-business-catalog-view-product')),

                            withTax: @json(__('shop-business-catalog-with-tax')),

                            withoutTax: @json(__('shop-business-catalog-without-tax')),

                            unknownTax: @json(__('shop-business-catalog-unknown-tax')),

                            stock: @json(__('shop-business-catalog-stock')),

                            points: @json(__('shop-business-catalog-points')),

                            unavailablePrice: @json(__('shop-business-catalog-unavailable-price'))

                        }
                    },


                    //shop
                    cart: {

                        items: [],

                        config: {

                            enabled: true,

                            showPoints: true,

                            showDiscounts: true,

                            showWhenEmpty: false,

                            currency: 'USD',

                            maxQuantity: 999

                        },

                        translations: {

                            title: @json(__('shop-business-cart-title')),

                            viewOrder: @json(__('shop-business-cart-view-order')),

                            empty: @json(__('shop-business-cart-empty-products')),

                            item: @json(__('shop-business-cart-item')),

                            items: @json(__('shop-business-cart-items')),

                            unit: @json(__('shop-business-cart-unit')),

                            units: @json(__('shop-business-cart-units')),

                            points: @json(__('shop-business-cart-points')),

                            total: @json(__('shop-business-cart-total')),

                            add: @json(__('shop-business-cart-add')),

                            increase: @json(__('shop-business-cart-increase')),

                            decrease: @json(__('shop-business-cart-decrease')),

                            remove: @json(__('shop-business-cart-remove')),

                            unavailablePrice: @json(__('shop-business-cart-unavailable-price'))

                        }

                    },

                    orderAside: {

                        visible: false,

                        notes: '',

                        error: '',

                        config: {

                            showNotes: true,

                            showPoints: true,

                            showDiscounts: true,

                            showBusiness: true

                        },

                        translations: {

                            title: @json(__('shop-business-order-title')),

                            close: @json(__('shop-business-order-close')),

                            products: @json(__('shop-business-order-products')),

                            emptyTitle: @json(__('shop-business-order-empty-title')),

                            emptyDescription: @json(__('shop-business-order-empty-description')),

                            continueShopping: @json(__('shop-business-order-continue-shopping')),

                            subtotal: @json(__('shop-business-order-subtotal')),

                            discounts: @json(__('shop-business-order-discounts')),

                            total: @json(__('shop-business-order-total')),

                            points: @json(__('shop-business-order-points')),

                            earnPoints: @json(__('shop-business-order-earn-points')),

                            notes: @json(__('shop-business-order-notes')),

                            notesPlaceholder: @json(__('shop-business-order-notes-placeholder')),

                            sendWhatsApp: @json(__('shop-business-order-send-whatsapp')),

                            unavailableWhatsApp: @json(__('shop-business-order-unavailable-whatsapp')),

                            confirmation: @json(__('shop-business-order-confirmation')),

                            clear: @json(__('shop-business-order-clear'))

                        }

                    }
                }
            },
            methods: {
                ...ShopCartMethods,
                ...ShopProductMethods,
                normalizeShopBusinessStatistic(value) {

                    if (
                        value === null ||
                        value === undefined ||
                        value === ''
                    ) {
                        return null;
                    }

                    const number = Number(value);

                    if (
                        !Number.isSafeInteger(number) ||
                        number < 0
                    ) {
                        return null;
                    }

                    return number;

                },
                getShopBusinessStatistics(data = {}) {

                    const aside = this.shopManager.businessAside;

                    const config = aside.config.statistics;

                    const translations = aside.translations;

                    let source = data || {};

                    // OPTIONAL MOCK DATA

                    if (config.useMockData) {

                        source = {

                            weekly_visits: 128,
                            satisfied_customers: 86,
                            prizes_won: 24

                        };

                    }

                    // STATISTICS CONFIGURATION

                    const statistics = [

                        // WEEKLY VISITS

                        {
                            id: 'weekly-visits',

                            type: 'visits',

                            icon: 'bi bi-person-walking',

                            value: source.weekly_visits,

                            label: translations.statisticsVisits,

                            enabled: config.showVisits

                        },

                        // SATISFIED CUSTOMERS

                        {
                            id: 'satisfied-customers',

                            type: 'customers',

                            icon: 'bi bi-emoji-smile',

                            value: source.satisfied_customers,

                            label: translations.statisticsCustomers,

                            enabled: config.showCustomers

                        },

                        // PRIZES WON

                        {
                            id: 'prizes-won',

                            type: 'prizes',

                            icon: 'bi bi-trophy-fill',

                            value: source.prizes_won,

                            label: translations.statisticsPrizes,

                            enabled: config.showPrizes

                        }

                    ];

                    return statistics

                        .filter(statistic => statistic.enabled)

                        .map(statistic => ({

                            ...statistic,

                            value: this.normalizeShopBusinessStatistic(
                                statistic.value
                            )

                        }));

                },
                formatShopBusinessStatistic(value) {

                    const number = this.normalizeShopBusinessStatistic(value);

                    if (number === null) {
                        return '—';
                    }

                    return new Intl.NumberFormat('es-EC').format(number);

                },
                managerAside: function () {
                    this.$nextTick(() => {
                        this.mountShopBusinessAside();
                        this.initShopBusinessAsideEvents();


                        // ORDER ASIDE

                        this.mountShopOrderAside();

                        this.initShopOrderAsideEvents();


                        // CART EVENTS

                        this.initShopCartEvents();

                        this.mountShopProductAside();

                        this.initShopProductAsideEvents();
                    });
                },
                _destroyTooltip: _destroyTooltip,
                _resetManagerGrid: _resetManagerGrid,
                _managerMenuGrid: _managerMenuGrid,
                _gridManager: _gridManager,
                toggleBusinessAsideSchedule: function () {
                    const state = this.shopManager.businessAside.state;
                    state.scheduleExpanded = !state.scheduleExpanded;

                },
                resetBusinessAsideSchedule: function () {

                    this.shopManager.businessAside.state.scheduleExpanded = false;

                },
                mapperDataScheduleBusiness: function (data) {
                    const translations =
                        this.shopManager.header.translations;

                    const schedule = {
                        status: 'UNKNOWN',
                        label: translations.unknown,
                        text: '',
                        data: []
                    };

                    // ==========================================
                    // 1. VALIDAR INFORMACIÓN
                    // ==========================================

                    if (!Array.isArray(data) || !data.length) {
                        this.shopManager.header.schedule = schedule;
                        return schedule;
                    }

                    // ==========================================
                    // 2. OBTENER DÍA Y HORA ACTUAL
                    // Zona horaria de Ecuador continental
                    // ==========================================

                    const now = new Date();

                    const parts = new Intl.DateTimeFormat('en-US', {
                        timeZone: 'America/Guayaquil',
                        weekday: 'short',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hourCycle: 'h23'
                    }).formatToParts(now);

                    const getPart = (type) => {
                        return parts.find(item => item.type === type)?.value;
                    };

                    const days = [
                        'Mon', 'Tue', 'Wed', 'Thu',
                        'Fri', 'Sat', 'Sun'
                    ];

                    const currentDay = days.indexOf(getPart('weekday'));

                    const currentTime = [
                        getPart('hour'),
                        getPart('minute'),
                        getPart('second')
                    ].join(':');

                    // ==========================================
                    // 3. FUNCIONES AUXILIARES
                    // ==========================================

                    const timeToSeconds = (time) => {
                        const [hours, minutes, seconds = 0] =
                            time.split(':').map(Number);

                        return hours * 3600 + minutes * 60 + seconds;
                    };

                    const formatTime = (time) => {
                        return time ? time.substring(0, 5) : '';
                    };

                    const isValidTime = (time) => {
                        return typeof time === 'string' &&
                            /^(?:[01]\d|2[0-3]):[0-5]\d:[0-5]\d$/.test(time);
                    };

                    const currentSeconds = timeToSeconds(currentTime);

                    // ==========================================
                    // 4. MAPEAR HORARIOS POR DÍA
                    // ==========================================

                    schedule.data = data.map(day => {

                        const isActive =
                            day.status === 'ACTIVE' &&
                            day.modelDay === true &&
                            day.configTypeSchedule?.type === true;

                        const rawIntervals = day.configTypeSchedule?.data;

                        const intervals = (
                            isActive && Array.isArray(rawIntervals)
                                ? rawIntervals
                                : []
                        )
                            .map(item => ({
                                start_time: item.start_time?.modelBreakdown,
                                end_time: item.end_time?.modelBreakdown
                            }))
                            .filter(item =>
                                isValidTime(item.start_time) &&
                                isValidTime(item.end_time) &&
                                item.start_time !== item.end_time
                            )
                            .sort((a, b) =>
                                a.start_time.localeCompare(b.start_time)
                            );

                        const startTime = intervals.length
                            ? intervals[0].start_time
                            : null;

                        // Considerar horarios que terminan al día siguiente.
                        const getEndSeconds = (interval) => {

                            const start = timeToSeconds(interval.start_time);
                            const end = timeToSeconds(interval.end_time);

                            return end < start ? end + 86400 : end;
                        };

                        const lastInterval = intervals.reduce(
                            (last, interval) => {
                                return !last ||
                                getEndSeconds(interval) > getEndSeconds(last)
                                    ? interval
                                    : last;
                            },
                            null
                        );

                        const endTime = lastInterval?.end_time || null;

                        return {
                            id: day.id,
                            day: day.text,
                            weight_day: Number(day.weight_day),

                            is_active: isActive,
                            is_today: Number(day.weight_day) === currentDay,

                            start_time: startTime,
                            end_time: endTime,

                            text: intervals.length
                                ? `${formatTime(startTime)} - ${formatTime(endTime)}`
                                : translations.closed,

                            intervals: intervals
                        };

                    }).sort((a, b) => a.weight_day - b.weight_day);

                    // ==========================================
                    // 5. OBTENER HORARIO DE HOY Y AYER
                    // ==========================================

                    const today = schedule.data.find(
                        day => day.weight_day === currentDay
                    );

                    const yesterday = schedule.data.find(
                        day => day.weight_day === (currentDay + 6) % 7
                    );

                    // ==========================================
                    // 6. VERIFICAR SI ESTÁ ABIERTO
                    // ==========================================

                    const isOpenToday = today?.intervals.some(interval => {

                        const start = timeToSeconds(interval.start_time);
                        const end = timeToSeconds(interval.end_time);

                        // Horario normal.
                        if (end > start) {
                            return currentSeconds >= start &&
                                currentSeconds < end;
                        }

                        // Horario que continúa después de medianoche.
                        return currentSeconds >= start;

                    }) || false;

                    const isOpenFromYesterday = yesterday?.intervals.some(interval => {

                        const start = timeToSeconds(interval.start_time);
                        const end = timeToSeconds(interval.end_time);

                        return end < start && currentSeconds < end;

                    }) || false;

                    const isOpen = isOpenToday || isOpenFromYesterday;

                    // ==========================================
                    // 7. CONFIGURAR ESTADO FINAL
                    // ==========================================

                    schedule.status = isOpen ? 'OPEN' : 'CLOSED';
                    schedule.label = isOpen ? translations.open : translations.closed;

                    if (today?.intervals.length) {

                        schedule.text = translations.today.replace(
                            '{schedule}',
                            today.text
                        );

                    } else if (isOpenFromYesterday) {

                        const interval = yesterday.intervals.find(item => {
                            return timeToSeconds(item.end_time) <
                                timeToSeconds(item.start_time) &&
                                currentSeconds < timeToSeconds(item.end_time);
                        });

                        schedule.text = translations.until.replace(
                            '{time}',
                            formatTime(interval.end_time));

                    } else {

                        schedule.text = translations.notOpenToday;

                    }

                    // ==========================================
                    // 8. ACTUALIZAR SHOP MANAGER
                    // ==========================================

                    this.shopManager.header.schedule = schedule;

                    return schedule;
                },
                mountShopBusinessAside: function () {

                    const element = document.getElementById(
                        'shop-business-aside'
                    );

                    if (!element) {

                        console.warn(
                            'ShopBusinessAside: element not found'
                        );

                        return;

                    }

                    if (element.parentElement !== document.body) {

                        document.body.appendChild(element);

                    }

                    console.log(
                        'ShopBusinessAside mounted:',
                        element
                    );

                },
                onProcessBusiness: function (params) {
                    window.open(params.link, '_blank');
                },
                generateStars: function (starManagement) {
                    const translations =
                        this.shopManager.businessAside.translations;

                    let html = `
                    <div class="rating-stars  mb-3">
                `;

                    for (let i = 1; i <= starManagement.numberStar; i++) {

                        if (starManagement.count >= i) {

                            html += `<i class="bi bi-star-fill"></i>`;

                        } else if (starManagement.count >= (i - 0.5)) {

                            html += `<i class="bi bi-star-half"></i>`;

                        } else {

                            html += `<i class="bi bi-star"></i>`;

                        }

                    }

                    html += ` <div class="rating-info">
                                                      ${starManagement.count} <span>(0 ${this.escapeProductHtml(translations.reviews)})</span>
                                                    </div>
                    </div>
                `;

                    return html;

                },
                onSubCategorySelect: function (params) {

                    var subCategory = params.subCategory;
                    this.filters.subcategoryId = subCategory.id;
                    this.filters.categoryId = subCategory.categoryId;

                    this.setFiltersGrid();
                },
                onCategorySelect: function (params) {

                    var category = params;
                    this.filters.categoryId = category.id;
                    if (category.subcategories.length == 0) {
                        this.setFiltersGrid();

                    }

                },
                initFiltersGrid: function () {
                    var categories = $dataManagerPage.categoriesShop.categories;
                    generateCategoriesCarousel({categories: categories, $scope: this});

                },
                setFiltersGrid: function () {
                    var gridName = this.gridConfig.selectorCurrent;
                    let gridInit = $(gridName);
                    gridInit.bootgrid("reload");
                },
                closeShopBusinessAside: function () {

                    const element = document.getElementById(
                        'shop-business-aside'
                    );

                    if (!element) {
                        return;
                    }

                    const instance =
                        bootstrap.Offcanvas.getInstance(element);

                    if (instance) {

                        instance.hide();

                    }

                },
                destroyShopBusinessAsideEvents: function () {

                    $(document).off('.shopBusinessAside');

                    const element = document.getElementById(
                        'shop-business-aside'
                    );

                    if (!element) {
                        return;
                    }

                    $(element).off('.shopBusinessAside');

                    const instance =
                        bootstrap.Offcanvas.getInstance(element);

                    if (instance) {

                        instance.dispose();

                    }

                },
                setShopScrollLock: function (locked = true) {

                    const className = 'shop-manager--scroll-locked';

                    document.documentElement.classList.toggle(
                        className,
                        locked
                    );

                    document.body.classList.toggle(
                        className,
                        locked
                    );

                },
                initShopBusinessAsideEvents: function () {

                    const vm = this;

                    const namespace = '.shopBusinessAside';

                    const eventName = 'shop:header:business:click';

                    // ==========================================
                    // HEADER EVENT
                    // ==========================================

                    $(document)
                        .off(eventName + namespace)
                        .on(eventName + namespace, function (event) {

                            const payload = event.originalEvent?.detail || {};

                            vm.openShopBusinessAside(payload.aside);

                        });

                    // ==========================================
                    // ASIDE ELEMENT
                    // ==========================================

                    const element = document.getElementById(
                        'shop-business-aside'
                    );

                    if (!element) {
                        return;
                    }

                    const $aside = $(element);

                    $aside.off(namespace);

                    // ==========================================
                    // BEFORE OPEN
                    // ==========================================

                    $aside.on(
                        'show.bs.offcanvas' + namespace,
                        function () {

                            vm.setShopScrollLock(true);

                        }
                    );

                    // ==========================================
                    // AFTER OPEN
                    // ==========================================

                    $aside.on(
                        'shown.bs.offcanvas' + namespace,
                        function () {

                            vm.shopManager.businessAside.visible = true;

                            vm.emitShopEvent(
                                'aside:opened',
                                {
                                    component: 'businessAside',
                                    business: vm.shopManager.businessAside.data.business,
                                    data: vm.shopManager.businessAside.data
                                },
                                element
                            );

                        }
                    );

                    // ==========================================
                    // AFTER CLOSE
                    // ==========================================

                    $aside.on(
                        'hidden.bs.offcanvas' + namespace,
                        function () {

                            if (!vm.shopManager.orderAside.visible) {

                                vm.setShopScrollLock(false);

                            }

                            vm.shopManager.businessAside.visible = false;

                            vm.emitShopEvent(
                                'aside:closed',
                                {
                                    component: 'businessAside',
                                    data: vm.shopManager.businessAside.data
                                },
                                element
                            );

                        }
                    );

                },
                onShopBusinessAsideAction(action, item = null) {

                    const data = this.shopManager.businessAside.data;

                    if (!data) {
                        return;
                    }

                    const events = {

                        location: 'aside:location:click',

                        whatsapp: 'aside:contact:whatsapp',

                        'share-whatsapp': 'aside:share:whatsapp',

                        reviews: 'aside:reviews:click',

                        promotion: 'aside:promotion:click',

                        benefit: 'aside:benefit:click'

                    };

                    const eventName = events[action];

                    if (!eventName) {
                        return;
                    }

                    const payload = {

                        component: 'businessAside',

                        action,

                        businessId: data.business.id,

                        business: data.business,

                        item,

                        data,

                        share: action === 'share-whatsapp'
                            ? this.getShopShareData()
                            : null,

                        whatsapp: action === 'whatsapp'
                            ? this.getShopBusinessWhatsAppData()
                            : null

                    };

                    const target = document.getElementById(
                        'shop-business-aside'
                    );

                    this.emitShopEvent(
                        eventName,
                        payload,
                        target
                    );

                },
                getShopBusinessWhatsAppData() {

                    const data = this.shopManager.businessAside.data;

                    const phone = this.orderWhatsAppNumber;

                    const translations =
                        this.shopManager.businessAside.translations;
                    if (!data || !phone) {
                        return null;
                    }

                    const businessName = data.business.name;
                    const greeting = translations.whatsappGreeting.replace(
                        '{business}',
                        businessName
                    );

                    const message = [
                        greeting,
                        '',
                        translations.whatsappMessage
                    ].join('\n');


                    const url =
                        `https://wa.me/${phone}` +
                        `?text=${encodeURIComponent(message)}`;

                    return {

                        phone,

                        message,

                        url

                    };

                },
                getShopShareData: function () {

                    const business = this.businessInformation.information;
                    const translations =
                        this.shopManager.businessAside.translations;

                    const title = translations.shareTitle.replace(
                        '{business}',
                        business.title
                    );

                    return {

                        businessId: business.id,

                        title: title,

                        description: translations.shareMessage,

                        url: window.location.href

                    };

                },
                getShopAsideStarClass: function (star, rating) {

                    if (rating >= star) {

                        return 'bi bi-star-fill';

                    }

                    if (rating >= star - 0.5) {

                        return 'bi bi-star-half';

                    }

                    return 'bi bi-star';

                },
                openShopBusinessAside: function (data = null) {

                    const vm = this;

                    this.shopManager.businessAside.data =
                        data || this.getShopBusinessAsideData();

                    this.$nextTick(() => {

                        vm.mountShopBusinessAside();

                        const element = document.getElementById(
                            'shop-business-aside'
                        );

                        if (!element) {
                            return;
                        }

                        const instance =
                            bootstrap.Offcanvas.getOrCreateInstance(
                                element,
                                {
                                    backdrop: true,
                                    keyboard: true,
                                    scroll: false
                                }
                            );

                        instance.show();

                        const backdrops = document.querySelectorAll(
                            '.offcanvas-backdrop'
                        );

                        const backdrop = backdrops[backdrops.length - 1];

                        if (backdrop) {

                            backdrop.classList.add(
                                'shop-business-aside-backdrop'
                            );

                        }

                    });

                },
                onShopHeaderClick: function (event) {

                    const asideData = this.getShopBusinessAsideData();

                    const payload = {

                        component: 'header',

                        action: 'open-business',

                        business: this.businessInformation,

                        businessId: asideData.business.id,

                        schedule: {
                            ...this.shopManager.header.schedule
                        },

                        aside: asideData

                    };

                    this.emitShopEvent(
                        'header:business:click',

                        payload,

                        event.currentTarget
                    );

                },
                getShopBusinessAsideData: function () {

                    const businessInformation = this.businessInformation;

                    const businessData =
                        $dataManagerPage.dataBusinessInformation.businessData || {};
                    const dataStatistics=$dataManagerPage.dataBusinessInformation.statistics;

                    const schedule = this.shopManager.header.schedule;

                    const config = this.shopManager.businessAside.config;

                    const translations =
                        this.shopManager.businessAside.translations;

                    // ==========================================
                    // LOCATION
                    // ==========================================

                    const address = [

                        [
                            businessData.street_1,
                            businessData.street_2

                        ].filter(Boolean).join(' y '),

                        businessData.city,

                        businessData.province?.trim()

                    ].filter(Boolean).join(', ');

                    const latitude = Number(businessData.street_lat);

                    const longitude = Number(businessData.street_lng);

                    const hasLocation =

                        businessData.street_lat != null &&

                        businessData.street_lng != null &&

                        businessData.street_lat !== '' &&

                        businessData.street_lng !== '' &&

                        Number.isFinite(latitude) &&

                        Number.isFinite(longitude) &&

                        Math.abs(latitude) <= 90 &&

                        Math.abs(longitude) <= 180;

                    const mapsUrl = hasLocation

                        ? `https://www.google.com/maps/search/?api=1&query=${latitude},${longitude}`

                        : null;

                    // ==========================================
                    // PHONE
                    // ==========================================

                    const phoneCode = String(
                        businessData.phone_code || ''
                    ).replace(/\D/g, '');

                    const phoneValue = String(
                        businessData.phone_value || ''
                    ).replace(/\D/g, '');

                    let internationalPhone = '';

                    if (phoneValue) {

                        internationalPhone = phoneCode

                            ? '+' + (
                            phoneValue.startsWith(phoneCode)
                                ? phoneValue
                                : phoneCode + phoneValue.replace(/^0+/, '')
                        )

                            : phoneValue;

                    }

                    // ==========================================
                    // REVIEWS
                    // ==========================================

                    const rating = Number(
                        businessInformation.starManagement?.count || 0
                    );

                    const totalReviews = Number(
                        businessInformation.starManagement?.numberPerson || 0
                    );

                    // ==========================================
                    // BUSINESS LINKS
                    // ==========================================

                    const links = businessInformation.linksManagement || [];

                    // ==========================================
                    // PROMOTIONS
                    // TODO: CONNECT REAL SERVICE
                    // ==========================================

                    let promotions = [];

                    if (config.useMockData) {

                        promotions = [

                            {
                                id: 'mock-1',

                                name: 'Combo Trece',

                                description:
                                    'Hamburguesa + Papas + Bebida',

                                image: businessInformation.information.source,

                                price: 5.00,

                                currency: 'USD',

                                isMock: true

                            }

                        ];

                    }

                    // ==========================================
                    // BENEFITS
                    // ==========================================

                    const benefits = [

                        {
                            id: 1,
                            icon: 'bi bi-controller',
                            title:translations.benefitGames,
                            action: 'games',
                            url: links[0]?.link || null
                        },

                        {
                            id: 2,
                            icon: 'bi bi-ticket-perforated',
                            title: translations.benefitDiscounts,
                            action: 'rewards',
                            url: links[1]?.link || null
                        },

                        {
                            id: 3,
                            icon: 'bi bi-gift',
                            title: translations.benefitRewards,
                            action: 'rewards',
                            url: links[1]?.link || null
                        }

                    ];

                    // ==========================================
                    // FINAL DATA
                    // ==========================================
                    return {
                        statistics: this.getShopBusinessStatistics(dataStatistics),
                        business: {

                            id: businessInformation.information.id,

                            name: businessInformation.information.title,

                            logo: businessInformation.information.source,

                            category: businessInformation.category.title,

                            subcategory: businessInformation.subcategory.title,

                            description: businessData.description || '',

                            url: businessInformation.information.url,

                            raw: businessData

                        },

                        schedule: {

                            status: schedule.status,

                            label: schedule.label,

                            text: schedule.text || translations.noSchedule,

                            data: schedule.data

                        },

                        location: {

                            address: address || translations.noLocation,

                            latitude: hasLocation ? latitude : null,

                            longitude: hasLocation ? longitude : null,

                            city: businessData.city || '',

                            province: businessData.province || '',

                            country: businessData.countries || '',

                            mapsUrl: mapsUrl

                        },

                        contact: {

                            phone: internationalPhone,

                            email: businessData.email || '',

                            whatsapp: phoneCode && internationalPhone

                                ? `https://wa.me/${internationalPhone.replace(/\D/g, '')}`

                                : null

                        },

                        reviews: {

                            rating: rating,

                            total: totalReviews,

                            max: 5,

                            url: links[2]?.link || null

                        },

                        promotions: promotions,

                        benefits: benefits,

                        links: links,

                        raw: {

                            businessInformation: businessInformation,

                            businessData: businessData

                        }

                    };

                },

                emitShopEvent(eventName, payload = {}, target = null) {

                    const element = target || this.$el;

                    const customEvent = new CustomEvent(
                        `shop:${eventName}`,

                        {

                            detail: payload,

                            bubbles: true

                        }
                    );

                    element.dispatchEvent(customEvent);
                    // DEBUG EVENT
                    console.group(`🟢 ShopManager: shop:${eventName}`);

                    console.log('Event:', customEvent.type);
                    console.log('Payload:', payload);
                    console.log('Target:', element);
                    console.log('CustomEvent:', customEvent);

                    console.groupEnd();
                },
                setShopHeaderSchedule(data = {}) {

                    const translations =
                        this.shopManager.header.translations;

                    const statusValue = String(
                        data.status || 'UNKNOWN'
                    ).toUpperCase();

                    const status = [
                        'OPEN',
                        'CLOSED'
                    ].includes(statusValue)
                        ? statusValue
                        : 'UNKNOWN';

                    const labels = {

                        OPEN: translations.open,

                        CLOSED: translations.closed,

                        UNKNOWN: translations.unknown

                    };

                    this.shopManager.header.schedule = {

                        status: status,

                        label: labels[status],

                        text: data.text || ''

                    };

                },
                getFiltersGrid: function (request) {
                    var gridName = this.gridConfig.selectorCurrent;
                    var business_id = -1;
                    var dataBusinessInformation = $dataManagerPage.dataBusinessInformation;
                    var business = dataBusinessInformation.business[0];

                    var business_id = business.id;

                    var paramsFilters = {
                        business_id: business_id,
                        subcategoryId: this.filters.subcategoryId,
                        categoryId: this.filters.categoryId,

                    };
                    var result = {
                        ...request,
                        grid_id: gridName,
                        filters: paramsFilters,

                    };
                    return result;

                },
                getProductCardConfig: function () {

                    return this.shopManager.catalog.card;

                },

                getProductImage: function (source, fallback) {

                    if (!source) {
                        return fallback;
                    }

                    try {

                        const url = new URL(
                            source,
                            document.baseURI
                        );

                        if (['http:', 'https:'].includes(url.protocol)) {

                            return url.href;

                        }

                    } catch (error) {

                        return fallback;

                    }

                    return fallback;

                },
                escapeProductHtml: function (value) {

                    const characters = {

                        '&': '&amp;',

                        '<': '&lt;',

                        '>': '&gt;',

                        '"': '&quot;',

                        "'": '&#039;'

                    };

                    return String(value ?? '').replace(
                        /[&<>"']/g,

                        character => characters[character]
                    );

                },
                getProductPriceInformation: function (price = {}) {

                    const rawCurrent = price?.pv;

                    const rawOld = price?.pv_old;

                    const current = Number(rawCurrent);

                    const old = Number(rawOld);

                    const hasPrice =

                        rawCurrent != null &&

                        rawCurrent !== '' &&

                        Number.isFinite(current) &&

                        current >= 0;

                    const hasDiscount =

                        hasPrice &&

                        rawOld != null &&

                        Number.isFinite(old) &&

                        old > 0 &&

                        old > current;

                    const discount = hasDiscount

                        ? Math.round(
                            ((old - current) / old) * 100
                        )

                        : 0;

                    return {

                        hasPrice,

                        current: hasPrice
                            ? current
                            : null,

                        currentText: hasPrice
                            ? `$${current.toFixed(2)}`
                            : this.shopManager.catalog.translations.unavailablePrice,

                        old: hasDiscount
                            ? old
                            : null,

                        oldText: hasDiscount
                            ? `$${old.toFixed(2)}`
                            : '',

                        hasDiscount,

                        discount

                    };

                },
                getProductTaxInformation: function (tax = null) {

                    const translations =
                        this.shopManager.catalog.translations;

                    const value = String(
                        tax?.has_tax ?? ''
                    ).trim().toUpperCase();

                    const rawPercentage = tax?.value_percentage;

                    const percentage = Number(rawPercentage);

                    const validPercentage =
                        rawPercentage != null &&
                        rawPercentage !== '' &&
                        Number.isFinite(percentage) &&
                        percentage >= 0;

                    const config = {

                        SI: {

                            hasTax: true,

                            modifier: 'with-tax',

                            label: translations.withTax

                        },

                        NO: {

                            hasTax: false,

                            modifier: 'without-tax',

                            label: translations.withoutTax

                        }

                    };

                    const current = config[value] || {

                        hasTax: null,

                        modifier: 'unknown-tax',

                        label: translations.unknownTax

                    };

                    return {

                        ...current,

                        percentage: validPercentage
                            ? percentage
                            : null,

                        detail: current.hasTax === true && validPercentage

                            ? translations.taxPercentage.replace(
                                '{percentage}',
                                percentage
                            )
                            : current.label

                    };

                },
                initGridManager: function (vmCurrent) {
                    var shopFiltersStickyManager = new ShopFiltersStickyManager({
                        containerSelector: '.content-manager-grid',
                        gridHeaderSelector: '#grid-registers-grid-header',
                        filtersSelector: '.filters-sections',
                        productsSelector: '#grid-registers-grid',
                        headerSelector: '.main-header',
                        autoTop: true,
                        offset: 0,
                        zIndex: 1020,
                        enabled: true

                    });

                    const vm = this;
                    const gridName = this.gridConfig.selectorCurrent;
                    const urlCurrent = this.gridConfig.url;

                    const gridInit = $(gridName);

                    const cssConfig = {
                        header: "bootgrid-header",
                        table: "xywer-tbl-admin",
                        iconRefresh: "fa fa-refresh",
                        iconDown: "fa-sort-down",
                        iconUp: "fa-sort-up",
                        dropDownMenu: "dropdown",
                        dropDownMenuItems: "dropdown-menu dropdown-menu-end",
                        dropDownItem: "dropdown-item",
                        dropDownItemButton: "dropdown-item"
                    };

                    const labelsConfig = {
                        ...$labelsGridConfigDefault,
                        search: @json(__('shop-business-grid-search'))
                    };

                    gridInit.on(
                        "loaded.rs.jquery.bootgrid",
                        function () {
                            vmCurrent._resetManagerGrid();
                            vmCurrent._gridManager(gridInit);
                            customActionBar(gridInit);
                            vm.bindProductCardEvents(gridInit);

                            shopFiltersStickyManager.init();
                            vm.syncCatalogCartControls();
                        }
                    );

                    gridInit.bootgrid({

                        ajaxSettings: {
                            method: "POST"
                        },

                        ajax: true,

                        requestHandler: function (request) {
                            return vm.getFiltersGrid(request);
                        },

                        url: urlCurrent,

                        labels: labelsConfig,

                        css: cssConfig,

                        templates: getCustomTemplatesBS5(),

                        formatters: {

                            description: function (column, row) {

                                return vm.renderProductCard(row);

                            }

                        }

                    });

                    this.initFiltersGrid();

                },
                renderProductCard: function (row) {//

                    // ==========================================
                    // CONFIG
                    // ==========================================

                    const config = this.getProductCardConfig();

                    const translations =
                        this.shopManager.catalog.translations;

                    const escape = value =>
                        this.escapeProductHtml(value);

                    // ==========================================
                    // PRODUCT INFORMATION
                    // ==========================================

                    const id = row.id ?? '';

                    const name =
                        row.name || translations.noName;

                    const image = this.getProductImage(
                        row.source,

                        config.fallbackImage
                    );

                    const category = row.category || '';

                    const subcategory = row.subcategory || '';

                    const code = row.code || '';

                    const description = row.description || '';

                    const stock = row.stock

                        ? `${row.stock.quantity ?? 0} ${row.stock.unit ?? ''}`

                        : '';

                    // ==========================================
                    // PRICE AND TAX
                    // ==========================================

                    const tax = this.getProductTaxInformation(
                        row.tax
                    );

                    const price = this.getProductPriceInformation(
                        row.price
                    );

                    // ==========================================
                    // DESCRIPTION
                    // ==========================================

                    const descriptionParts = [];

                    if (description) {

                        descriptionParts.push(description);

                    } else if (category) {

                        descriptionParts.push(category);

                    }

                    if (config.showCode && code) {

                        descriptionParts.push(code);

                    }

                    if (config.showStock && stock) {

                        descriptionParts.push(
                            `${translations.stock}: ${stock}`
                        );

                    }

                    const descriptionText =
                        descriptionParts.join(' · ');

                    // ==========================================
                    // BEM MODIFIERS
                    // ==========================================

                    const modifiers = [

                        'shop-product-card'

                    ];

                    if (config.imageMode === 'contain') {

                        modifiers.push(
                            'shop-product-card--contain'
                        );

                    }

                    if (price.hasDiscount && config.showDiscount) {

                        modifiers.push(
                            'shop-product-card--promotion'
                        );

                    }

                    if (config.showAdd) {

                        modifiers.push(
                            'shop-product-card--with-actions'
                        );

                    }

                    if (this.getCartQuantity(id) > 0) {

                        modifiers.push(
                            'shop-product-card--in-cart'
                        );

                    }
                    // ==========================================
                    // CATEGORY
                    // ==========================================

                    const categoryHTML =

                        config.showCategory && subcategory

                            ? `
                <span class="shop-product-card__subcategory">
                    ${escape(subcategory)}
                </span>
            `

                            : '';

                    // ==========================================
                    // FAVORITE
                    // ==========================================

                    const favoriteHTML = config.showFavorite

                        ? `
            <button
                type="button"
                class="shop-product-card__favorite"
                data-action="favorite"
                aria-label="${escape(translations.favorite)}"
                title="${escape(translations.favorite)}"
            >
                <i class="fa fa-heart" aria-hidden="true"></i>
            </button>
        `

                        : '';

                    // ==========================================
                    // DISCOUNT
                    // ==========================================

                    const discountHTML =

                        config.showDiscount && price.hasDiscount

                            ? `
                <span class="shop-product-card__discount">
                    -${price.discount}%
                </span>
            `

                            : '';

                    // ==========================================
                    // OLD PRICE
                    // ==========================================

                    const oldPriceHTML =

                        config.showOldPrice && price.hasDiscount

                            ? `
                <span class="shop-product-card__price-old">
                    ${escape(price.oldText)}
                </span>
            `

                            : '';

                    // ==========================================
                    // TAX LABEL - OPTIONAL
                    // ==========================================

                    const taxHTML = config.showTaxLabel

                        ? `
            <span class="
                shop-product-card__tax
                shop-product-card__tax--${tax.modifier}
            ">
                ${escape(tax.detail)}
            </span>
        `

                        : '';

                    // ==========================================
                    // DESCRIPTION - OPTIONAL
                    // ==========================================

                    const descriptionHTML =

                        config.showDescription && descriptionText

                            ? `
                <div class="shop-product-card__description">
                    ${escape(descriptionText)}
                </div>
            `

                            : '';

                    // ==========================================
                    // YAPITAS - OPTIONAL
                    // ==========================================

                    const points = Number(row.points);

                    const pointsHTML =

                        config.showPoints &&
                        Number.isFinite(points) &&
                        points > 0

                            ? `
                <div class="shop-product-card__points">

                    <i
                        class="fa fa-trophy"
                        aria-hidden="true"
                    ></i>

                    <span>
                        +${points}
                        ${escape(translations.points)}
                    </span>

                </div>
            `

                            : '';

                    // ==========================================
                    // ADD ACTION
                    // ==========================================

                    const actionsHTML =
                        config.showAdd &&
                        this.shopManager.cart.config.enabled &&
                        price.hasPrice

                            ? `
            <div class="shop-product-card__actions">

                <button
                    type="button"
                    class="shop-product-card__add"
                    data-action="add"
                    aria-label="${escape(`${translations.add} ${name}`)}"
                    title="${escape(translations.add)}"
                >

                    <i
                        class="bi bi-plus-circle"
                        aria-hidden="true"
                    ></i>

                </button>

            </div>
        `

                            : '';

                    // ==========================================
                    // FINAL TEMPLATE
                    // ==========================================

                    return `

        <article
            class="${modifiers.join(' ')}"
            data-product-id="${escape(id)}"
        >

            <!-- MEDIA -->

            <div class="shop-product-card__media">

                <button
                    type="button"
                    class="shop-product-card__media-action"
                    data-action="view"
                    aria-label="${escape(`${translations.viewProduct}: ${name}`)}"
                >

                    <img
                        src="${escape(image)}"
                        alt="${escape(name)}"
                        class="shop-product-card__image"
                        loading="lazy"
                        decoding="async"
                    >

                </button>

                <!-- TOP -->

                <div class="shop-product-card__top">

                    ${categoryHTML}

                    ${favoriteHTML}

                </div>

                ${discountHTML}

            </div>

            <!-- CONTENT -->

            <div class="shop-product-card__content">

                <!-- NAME -->

                <h3 class="shop-product-card__name">

                    <button
                        type="button"
                        class="shop-product-card__name-action"
                        data-action="view"
                    >
                        ${escape(name)}
                    </button>

                </h3>

                ${descriptionHTML}

                ${pointsHTML}

                <!-- FOOTER -->

                <div class="shop-product-card__footer">

                    <div class="shop-product-card__prices">

                        ${oldPriceHTML}

                        <span
                            class="
                                shop-product-card__price
                                shop-product-card__price--${tax.modifier}
                            "
                            title="${escape(tax.detail)}"
                        >

                            ${escape(price.currentText)}

                            <span class="visually-hidden">
                                ${escape(tax.detail)}
                            </span>

                        </span>

                        ${taxHTML}

                    </div>

                    ${actionsHTML}

                </div>

            </div>

        </article>

    `;

                },
                bindProductCardEvents: function (gridInit) {

                    const vm = this;

                    const selector = '.shop-product-card [data-action]';

                    const $buttons = gridInit.find(selector);

                    const events = {
                        view: 'catalog:product:click',
                        add: 'catalog:product:add',
                        increase: 'catalog:product:increase',
                        decrease: 'catalog:product:decrease',
                        favorite: 'catalog:product:favorite'
                    };

                    console.log('ShopManager: Buttons found', $buttons.length);

                    $buttons
                        .off('click.shopProductCard')
                        .on('click.shopProductCard', function (event) {

                            event.preventDefault();
                            event.stopPropagation();

                            console.log('ShopManager: CLICK DETECTED');

                            const $button = $(this);

                            const $card = $button.closest(
                                '.shop-product-card'
                            );

                            const action = $button.attr('data-action');

                            const productId =
                                $card.attr('data-product-id') ||
                                $card.closest('tr').attr('data-row-id');

                            const eventName = events[action];

                            if (!eventName || !productId) {
                                return;
                            }

                            const rows = gridInit.bootgrid(
                                'getCurrentRows'
                            ) || [];

                            const product = Array.isArray(rows)
                                ? rows.find(
                                    row => String(row.id) === String(productId)
                                )
                                : null;

                            if (!product) {

                                console.warn(
                                    'ShopManager: Product not found',
                                    productId
                                );

                                return;

                            }

                            const payload = {

                                component: 'catalog',

                                action,

                                productId: product.id,

                                product,

                                business: vm.businessInformation

                            };

                            vm.emitShopEvent(
                                eventName,
                                payload,
                                $card[0]
                            );

                        });

                },

                onEscClose(e) {
                    if (e.key === 'Escape') this.isFiltersOpen = false;
                },
                initViewProcess: function () {
                    var isDesktop = isDesktopOnly();
                    if (isDesktop) {
                        if ($("#view-expand a").hasClass("active")) {
                            $("#view-expand a").click();
                        }
                        $("#view-expand").addClass("not-view");
                    } else {
                        $("#view-expand a").click();
                        $("#view-expand").addClass("not-view");

                    }
                },
                ...$methodsFormValid,
                _submitForm: function (e) {
                    console.log(e);
                },
                initCurrentComponent: function () {
                    // this.getDataBusinessGamesTask({this: this});
                    $(document).ready(function () {
                        $("#view-rows a").click();
                    });
                    this.initGridManager(this);
                }, initManagement: function () {
                    console.log("init app");
                },
                /*---EVENTS CHILDREN to Parent COMPONENTS----*/
                _updateParentByChildren: function (params) {
                    console.log(params);
                    if (params.child == 'map-manager') {
                        if (params.action == "whenReady") {
                            console.log("params", params)
                        }
                    } else if (params.child == 'filters-categories') {
                        if (["resetAll", "applyFilters"].includes(params.action)) {
                            this.isFiltersOpen = false;
                            var dataSend = params.data;
                            this.model.attributes.check = dataSend.locationCheck;
                            this.model.attributes.distance = dataSend.distance;
                            this.model.attributes.location = {
                                ...this.model.attributes.location,
                                lat: dataSend.lat,
                                lng: dataSend.lng
                            };
                            this.model.attributes.subCategoryIdsString = dataSend.subCategoryIdsString;
                            this.paginationState = {
                                ...this.paginationState,
                                total: 0,          // response.total
                                rowCount: 10,      // response.rowCount
                                current: 0,        // response.current (página actual que ya cargaste)
                                // control de infinito
                                loading: false,    // lock anti-paralelo
                                hasMore: true,     // cortar cuando ya no hay más
                                throttleMs: 300,   // anti overload
                                lastFireAt: 0,     // throttle timestamp
                                // control: cuántos items ya tengo en UI
                                loadedCount: 0     // this.configGridAdmin.data.length
                            };
                            this.configDataMapManager.allow = false;
                            this.configDataMapManager.data = {
                                ...this.configDataMapManager.data,
                                data: {
                                    tasks: [],

                                }
                            };
                            this.configGridAdmin.data = [];
                            this.configGridAdmin.isEmpty = true;

                        }
                    }
                },
                sendDataChildren: function (params) {
                    var nameChild = params["nameChild"];
                    this.$root.$emit(nameChild, params);
                },
                _element: function (e) {
                    console.log(e);
                },
                initCategories: function (params) {
                    var el = params.elementInit
                    var dataCurrent = [];
                    if (this.model.attributes.category) {
                        dataCurrent = [
                            {
                                'id': this.model.attributes.category.id,
                                'text': this.model.attributes.category.text

                            }
                        ];
                    }
                    var $scope = this
                    var elementInit = $(el).select2({
                        allow: true,
                        placeholder: @json(__('shop-business-filter-select')),
                        data: dataCurrent,
                        ajax: {
                            url: $("#action-business-categoriesSearchBee").val(),
                            type: 'get',
                            dataType: 'json',
                            data: function (term, page) {

                                var paramsFilters = {
                                    filters: {
                                        search_value: term,
                                    }
                                };
                                return paramsFilters;
                            },
                            processResults: function (data, page) {
                                return {results: data};
                            }
                        },
                        allowClear: true,
                        multiple: false,
                        width: '100%'
                    });

                    elementInit.on('select2:select', function (e) {
                        var data = e.params.data;
                        $scope.model.attributes.category = data.id;
                    }).on("select2:unselecting", function (e) {
                        $scope.model.attributes.category = null;
                    });
                },


                _resetManagerMaps: function (items) {

                },


            }
        })
    ;
</script>
