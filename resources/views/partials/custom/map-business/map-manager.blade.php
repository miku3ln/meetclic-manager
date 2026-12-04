<script>

    class BusinessMapHtmlUtil {

        static translations = {

            shop: {
                title: @json(__('maskana-business-shop-title')),
                description: @json(__('maskana-business-shop-description')),
                button: @json(__('maskana-business-shop-button')),
                aria: @json(__('maskana-business-shop-aria'))
            },

            days: {
                monday: @json(__('maskana-business-day-monday')),
                tuesday: @json(__('maskana-business-day-tuesday')),
                wednesday: @json(__('maskana-business-day-wednesday')),
                thursday: @json(__('maskana-business-day-thursday')),
                friday: @json(__('maskana-business-day-friday')),
                saturday: @json(__('maskana-business-day-saturday')),
                sunday: @json(__('maskana-business-day-sunday'))
            },

            schedule: {
                empty: @json(__('maskana-business-schedule-empty')),
                noInformation: @json(__('maskana-business-schedule-no-information')),
                unspecified: @json(__('maskana-business-schedule-unspecified')),
                title: @json(__('maskana-business-schedule-title'))
            },

            business: {
                nameDefault: @json(__('maskana-business-name-default')),
                detailEmpty: @json(__('maskana-business-detail-empty'))
            },

            group: {
                empty: @json(__('maskana-business-group-empty')),
                title: @json(__('maskana-business-group-title')),
                foundSingle: @json(__('maskana-business-group-found-single')),
                foundMultiple: @json(__('maskana-business-group-found-multiple'))
            },

            rating: {
                empty: @json(__('maskana-business-rating-empty')),
                single: @json(__('maskana-business-rating-single')),
                multiple: @json(__('maskana-business-rating-multiple'))
            },

            address: {
                empty: @json(__('maskana-business-address-empty')),
                and: @json(__('maskana-business-address-and')),
                title: @json(__('maskana-business-address-title')),
                map: @json(__('maskana-business-address-map'))
            },

            promotion: {
                default: @json(__('maskana-business-promotion-default')),
                active: @json(__('maskana-business-promotion-active')),
                inactive: @json(__('maskana-business-promotion-inactive')),
                view: @json(__('maskana-business-promotion-view')),
                detail: @json(__('maskana-business-promotion-detail')),
                close: @json(__('maskana-business-promotion-close')),
                title: @json(__('maskana-business-promotion-title')),
                description: @json(__('maskana-business-promotion-description'))
            },

            description: {
                empty: @json(__('maskana-business-description-empty')),
                title: @json(__('maskana-business-description-title'))
            },

            route: {
                title: @json(__('maskana-business-route-title')),
                description: @json(__('maskana-business-route-description'))
            },

            contact: {
                title: @json(__('maskana-business-contact-title')),
                phone: @json(__('maskana-business-contact-phone')),
                email: @json(__('maskana-business-contact-email')),
                website: @json(__('maskana-business-contact-website'))
            },

            tabs: {
                title: @json(__('maskana-business-tabs-title')),
                information: @json(__('maskana-business-tab-information')),
                promotions: @json(__('maskana-business-tab-promotions')),
                advertisements: @json(__('maskana-business-tab-advertisements')),
                schedules: @json(__('maskana-business-tab-schedules'))
            },

            socialNetworks: @json(__('maskana-business-social-networks')),

            community: {
                title: @json(__('maskana-business-community-title')),
                visits: @json(__('maskana-business-community-visits')),
                trophies: @json(__('maskana-business-community-trophies'))
            },

            advertisement: {
                title: @json(__('maskana-business-advertisement-title')),
                description: @json(__('maskana-business-advertisement-description'))
            }

        };

        static locale = @json(app()->getLocale());

        static translate(template, params = {}) {

            return String(template ?? '').replace(
                /\{(\w+)\}/g,
                (match, key) => {

                    return Object.prototype.hasOwnProperty.call(params, key)
                        ? String(params[key] ?? '')
                        : match;

                }
            );

        }
        static renderDetailShop(data) {
            const businessId = Number(data.business?.id);
            const translations = this.translations.shop;
            if (!Number.isSafeInteger(businessId) || businessId <= 0) {
                return '';
            }

            const shopUrl ="{{route('shop-business', app()->getLocale())}}"+ `/${businessId}`;
            const ariaLabel = this.translate(
                translations.aria,
                {
                    business: data.name
                }
            );
            return `
        <section class="business-detail__shop">

            <div class="business-detail__shop-header">

                <div class="business-detail__shop-icon">
                    <i class="bi bi-shop-window" aria-hidden="true"></i>
                </div>

                <div class="business-detail__shop-content">

                    <h3 class="business-detail__shop-title">
                      ${escapeHtml(translations.title)}
                    </h3>

                    <p class="business-detail__shop-description">
                                     ${escapeHtml(translations.description)}

                    </p>

                </div>

            </div>

            <a
target="_blank"
                href="${shopUrl}"
                class="business-detail__shop-button"
                aria-label="${escapeHtml(ariaLabel)}"
            >
                <i class="bi bi-cart3" aria-hidden="true"></i>

                <span>${escapeHtml(translations.button)}</span>

                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>

        </section>
    `;
        }

        static getBusinessNewsState(business = {}) {

            business = business || {};

            const hasActiveItems = items => {

                return Array.isArray(items) &&
                    items.some(item =>
                        item &&
                        String(item.status || '')
                            .toUpperCase() === 'ACTIVE'
                    );
            };

            const isRoute = [
                true,
                1,
                '1',
                'true'
            ].includes(business.is_route);

            const hasPromotions = hasActiveItems(
                business.promotions
            );

            const hasEvents = hasActiveItems(
                business.events
            );

            const hasAdvertisements = hasActiveItems(
                business.advertisements
            );

            return {
                isRoute,
                hasPromotions,
                hasEvents,
                hasAdvertisements,

                hasNews:
                    hasPromotions ||
                    hasEvents ||
                    hasAdvertisements
            };
        }
        static shouldAnimateMarker(
            business,
            count = 1,
            options = {}
        ) {

            if (!options.enabled) {
                return false;
            }

            const isGrouped = count > 1;

            if (isGrouped && !options.allowGrouped) {
                return false;
            }

            const state = this.getBusinessNewsState(
                business
            );

            const conditions = {

                'always': true,

                'none': false,

                'promotions': state.hasPromotions,

                'events': state.hasEvents,

                'advertisements': state.hasAdvertisements,

                'route': state.isRoute,

                'news': state.hasNews,

                'route-or-promotions':
                    state.isRoute ||
                    state.hasPromotions,

                'route-and-promotions':
                    state.isRoute &&
                    state.hasPromotions
            };

            const condition =
                options.condition ?? 'none';

            // Permitir una condición personalizada.

            if (typeof condition === 'function') {

                return Boolean(
                    condition(business, state, count)
                );
            }

            // Permitir varias condiciones (OR).

            if (Array.isArray(condition)) {

                return condition.some(key =>
                    conditions[key] === true
                );
            }

            return conditions[condition] === true;
        }
        static getBusinessNewsBadge(
            business,
            options = {},
            count = 1
        ) {

            if (!options.enabled) {
                return '';
            }

            if (
                count > 1 &&
                options.allowGrouped === false
            ) {
                return '';
            }

            const state = this.getBusinessNewsState(
                business
            );

            const conditions = {

                route: state.isRoute,

                promotion: state.hasPromotions,

                event: state.hasEvents,

                advertisement: state.hasAdvertisements
            };

            const priority = Array.isArray(options.priority)
                ? options.priority
                : [
                    'promotion',
                    'event',
                    'advertisement',
                    'route'
                ];

            let news = null;

            for (const type of priority) {

                if (
                    conditions[type] === true &&
                    options[type]?.enabled
                ) {

                    news = options[type];

                    break;
                }
            }

            if (!news) {
                return '';
            }

            const config = $.extend(
                true,
                {},
                options,
                news
            );

            const htmlIcon = config.isIcon
                ? `
            <i
                class="bi ${escapeHtml(config.icon)}"
                aria-hidden="true"
            ></i>
        `
                : escapeHtml(config.icon);

            const styles = [

                `--business-badge-color:${config.color}`,

                `--business-badge-text-color:${config.textColor}`,

                `--business-badge-size:${config.size}px`,

                `--business-badge-font-size:${config.fontSize}px`,

                `--business-badge-border-color:${config.borderColor}`,

                `--business-badge-border-width:${config.borderWidth}px`,

                `--business-badge-top:${config.top}px`,

                `--business-badge-right:${config.right}px`

            ].join(';');

            return `
        <span
            class="business-map-marker__news"
            title="${escapeHtml(config.title)}"
            aria-label="${escapeHtml(config.title)}"
            style="${escapeHtml(styles)}"
        >
            ${htmlIcon}
        </span>
    `;
        }
        static getMarkerPulseHtml(options = {}) {

            if (!options.enabled) {
                return '';
            }

            const waves = Math.max(
                0,
                Math.min(
                    10,
                    Math.floor(Number(options.waves) || 0)
                )
            );

            const delay = Math.max(
                0,
                Number(options.delay) || 0
            );

            return Array.from(
                { length: waves },
                (_, index) => {

                    const waveDelay = index * delay;

                    return `
                <span
                    class="business-map-marker__pulse-wave"

                    style="
                        --business-pulse-wave-delay:${waveDelay}ms
                    "

                    aria-hidden="true"
                ></span>
            `;
                }
            ).join('');
        }
        static getMarkerCounterHtml(
            count = 1,
            options = {}
        ) {

            if (
                count <= 1 ||
                !options.enabled
            ) {
                return '';
            }

            const styles = [

                `--business-counter-background:${options.background}`,

                `--business-counter-color:${options.color}`,

                `--business-counter-border-color:${options.borderColor}`,

                `--business-counter-border-width:${options.borderWidth}px`,

                `--business-counter-size:${options.size}px`,

                `--business-counter-font-size:${options.fontSize}px`,

                `--business-counter-bottom:${options.bottom}px`,

                `--business-counter-right:${options.right}px`

            ].join(';');

            return `
        <span
            class="business-map-marker__count"
            style="${escapeHtml(styles)}"
        >
            ${escapeHtml(count)}
        </span>
    `;
        }
        static getMarkerImageHtml(
            business,
            options = {}
        ) {

            const url =
                safeUrl(business.source) ||
                safeUrl(options.fallbackImage);

            const fallbackIcon = escapeHtml(
                options.fallbackIcon ?? '🏪'
            );

            const fallback = `
        <span
            class="business-map-marker__fallback"
            ${url ? 'hidden' : ''}
            aria-hidden="true"
        >
            ${fallbackIcon}
        </span>
    `;

            if (!url) {
                return fallback;
            }

            return `
        <img
            class="business-map-marker__image"

            src="${escapeHtml(url)}"

            alt=""

            loading="lazy"

            draggable="false"

            onerror="
                this.hidden = true;
                this.nextElementSibling.hidden = false;
            "
        >

        ${fallback}
    `;
        }
        static getMarkerStyles(config) {

            const appearance = config.appearance;

            const bounce = config.bounce;

            const pulse = config.pulse;

            const styles = {

                // APARIENCIA

                '--business-marker-background':
                appearance.background,

                '--business-marker-color':
                appearance.color,

                '--business-marker-border-color':
                appearance.borderColor,

                '--business-marker-border-width':
                    `${appearance.borderWidth}px`,

                '--business-marker-border-radius':
                appearance.borderRadius,

                '--business-marker-shadow':
                appearance.shadow,

                '--business-marker-fallback-font-size':
                    `${appearance.fallbackFontSize}px`,

                '--business-marker-object-fit':
                appearance.objectFit,

                // REBOTE

                '--business-bounce-duration':
                    `${bounce.duration}ms`,

                '--business-bounce-height':
                    `${bounce.height}px`,

                '--business-bounce-timing':
                bounce.timingFunction,

                // PULSO

                '--business-pulse-color':
                pulse.color,

                '--business-pulse-duration':
                    `${pulse.duration}ms`,

                '--business-pulse-scale':
                pulse.scale,

                '--business-pulse-border-width':
                    `${pulse.borderWidth}px`,

                '--business-pulse-opacity':
                pulse.opacity,

                '--business-pulse-timing':
                pulse.timingFunction

            };

            return Object.entries(styles)
                .map(([key, value]) => `${key}:${value}`)
                .join(';');
        }
        static renderSchedules(schedules = []) {

            const translations = this.translations;

            const weekdays = [
                {
                    value: 'Lunes',
                    label: translations.days.monday
                },
                {
                    value: 'Martes',
                    label: translations.days.tuesday
                },
                {
                    value: 'Miércoles',
                    label: translations.days.wednesday
                },
                {
                    value: 'Jueves',
                    label: translations.days.thursday
                },
                {
                    value: 'Viernes',
                    label: translations.days.friday
                },
                {
                    value: 'Sábado',
                    label: translations.days.saturday
                },
                {
                    value: 'Domingo',
                    label: translations.days.sunday
                }
            ];

            const normalizeDay = value =>
                String(value || '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase();

            const formatTime = value => {

                const time = typeof value === 'object'
                    ? value?.modelBreakdown
                    : value;

                return typeof time === 'string' &&
                /^\d{2}:\d{2}/.test(time)
                    ? time.slice(0, 5)
                    : null;

            };

            if (!Array.isArray(schedules) || !schedules.length) {

                return `
            <p class="business-detail__empty">
                ${escapeHtml(translations.schedule.empty)}
            </p>
        `;

            }

            const byDay = new Map(
                schedules.map(schedule => [
                    normalizeDay(schedule.text),
                    schedule
                ])
            );

            return `
        <div class="business-detail__schedules">

            ${weekdays.map(day => {

                const schedule =
                    byDay.get(normalizeDay(day.value)) ||
                    byDay.get(normalizeDay(day.label));

                if (!schedule) {

                    return `
                        <div class="business-detail__schedule">

                            <span class="business-detail__schedule-day">
                                ${escapeHtml(day.label)}
                            </span>

                            <span class="business-detail__schedule-time business-detail__schedule-time--empty">
                                ${escapeHtml(translations.schedule.noInformation)}
                            </span>

                        </div>
                    `;

                }

                const periods = Array.isArray(
                    schedule.configTypeSchedule?.data
                )
                    ? schedule.configTypeSchedule.data
                    : [];

                const ranges = periods
                    .map(period => {

                        const from = formatTime(
                            period.start_time
                        );

                        const to = formatTime(
                            period.end_time
                        );

                        return from && to
                            ? `${from} – ${to}`
                            : null;

                    })
                    .filter(Boolean);

                const label = ranges.length
                    ? ranges.join(' / ')
                    : translations.schedule.unspecified;

                return `
                    <div class="business-detail__schedule">

                        <span class="business-detail__schedule-day">
                            ${escapeHtml(day.label)}
                        </span>

                        <span class="business-detail__schedule-time ${!ranges.length ? 'business-detail__schedule-time--empty' : ''}">
                            ${escapeHtml(label)}
                        </span>

                    </div>
                `;

            }).join('')}

        </div>
    `;

        }


        static renderGroup(businesses = [], options = {}) {

            if (!Array.isArray(businesses) || !businesses.length) {
                return `
            <div class="business-group__empty">
                ${escapeHtml(this.translations.group.empty)}
            </div>
        `;
            }

            const fallbackImage = safeUrl(
                options.fallbackImage
            );

            const renderCard = business => {

                const image =
                    safeUrl(business.source) ||
                    fallbackImage;

                const name =
                    business.business_name ||
                    business.title ||
                    this.translations.business.nameDefault;

                const category =
                    business.subcategory_name ||
                    this.translations.business.nameDefault;

                const address = this.formatBusinessAddress(business);

                const rating =
                    business.getRatingSummaryForClientData;

                const stars = Number(
                    rating?.average_stars
                );

                const totalRatings = Number(
                    rating?.total_ratings || 0
                );

                const ratingText =
                    Number.isFinite(stars) &&
                    totalRatings > 0
                        ? `${stars.toFixed(2)} / 5 (${totalRatings})`
                        : this.translations.rating.empty;

                return `
            <button
                type="button"
                class="business-group__card"
                data-business-select="${escapeHtml(business.id)}"
            >

                <div class="business-group__card-image">

                    ${image
                    ? `
                            <img
                                src="${escapeHtml(image)}"
                                alt="${escapeHtml(name)}"
                                loading="lazy"
                                onerror="this.hidden=true;this.nextElementSibling.hidden=false;"
                            >

                            <span
                                class="business-group__card-fallback"
                                hidden
                            >
                                🏪
                            </span>
                        `
                    : `
                            <span class="business-group__card-fallback">
                                🏪
                            </span>
                        `
                }

                </div>

                <div class="business-group__card-content">

                    <span class="business-group__card-category">
                        ${escapeHtml(category)}
                    </span>

                    <h3 class="business-group__card-title">
                        ${escapeHtml(name)}
                    </h3>

                    <p class="business-group__card-address">
                        ${escapeHtml(
                    address || this.translations.address.empty
                )}
                    </p>

                    <span class="business-group__card-rating">
                        ★ ${escapeHtml(ratingText)}
                    </span>

                </div>

                <span
                    class="business-group__card-arrow"
                    aria-hidden="true"
                >
                    ›
                </span>

            </button>
        `;
            };

            return `
        <div class="business-group">

            <header class="business-group__header">

                <h2 class="business-group__title">
                    ${escapeHtml(this.translations.group.title)}
                </h2>

                <p class="business-group__subtitle">
                    ${escapeHtml(this.translate(
                businesses.length === 1
                    ? this.translations.group.foundSingle
                    : this.translations.group.foundMultiple,
                {count: businesses.length}
            ))}
                </p>

            </header>

            <div class="business-group__list">
                ${businesses.map(renderCard).join('')}
            </div>

        </div>
    `;
        }

        static renderPromotionCard(promotion, index = 0) {
            const name = promotion.name || this.translations.promotion.default;
            const description = promotion.description || '';
            const image = safeUrl(promotion.source);

            const status = String(promotion.status || '').toUpperCase();
            const isActive = status === 'ACTIVE';

            const statusText = isActive ? this.translations.promotion.active : this.translations.promotion.inactive;

            const formatDate = (value) => {
                if (!value) return '';

                const date = new Date(
                    String(value).replace(' ', 'T')
                );

                if (Number.isNaN(date.getTime())) {
                    return '';
                }

                const locale = {
                    es: 'es-EC',
                    en: 'en-US',
                    ki: 'qu-EC',
                    qu: 'qu-EC'
                }[this.locale] || 'es-EC';

                return date.toLocaleDateString(
                    Intl.DateTimeFormat.supportedLocalesOf([locale]).length
                        ? locale
                        : 'es-EC', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });
            };

            const startDate = formatDate(promotion.start_time);
            const endDate = formatDate(promotion.en_time);

            const dateText = startDate && endDate
                ? `${startDate} - ${endDate}`
                : startDate || endDate;

            return `
        <article class="business-detail__promotion">

            <button
                type="button"
                class="business-detail__promotion-action"
                data-promotion-open
                data-promotion-image="${escapeHtml(image || '')}"
                data-promotion-name="${escapeHtml(name)}"
                data-promotion-description="${escapeHtml(description)}"
                aria-label="${escapeHtml(this.translate(this.translations.promotion.view, {name}))}"
            >
                <span class="business-detail__promotion-image-wrap">
                    ${image ? `
                        <img
                            class="business-detail__promotion-image"
                            src="${escapeHtml(image)}"
                            alt="${escapeHtml(name)}"
                            loading="lazy"
                        >
                    ` : `
                        <span class="business-detail__promotion-placeholder">
                            <i class="bi bi-image"></i>
                        </span>
                    `}
                </span>

                <span class="business-detail__promotion-content">
                    <strong class="business-detail__promotion-name">
                        ${escapeHtml(name)}
                    </strong>

                    ${description ? `
                        <span class="business-detail__promotion-description">
                            ${escapeHtml(description)}
                        </span>
                    ` : ''}

                    <span class="business-detail__promotion-status
                        ${isActive
                ? 'business-detail__promotion-status--active'
                : 'business-detail__promotion-status--inactive'
            }"
                    >
                        <i class="bi bi-circle-fill"></i>
                        ${escapeHtml(statusText)}
                    </span>

                    ${dateText ? `
                        <span class="business-detail__promotion-date">
                            <i class="bi bi-calendar3"></i>
                            ${escapeHtml(dateText)}
                        </span>
                    ` : ''}
                </span>

                <span class="business-detail__promotion-arrow">
                    <i class="bi bi-chevron-right"></i>
                </span>
            </button>

        </article>
    `;
        }

        /**
         * CENTRALIZADOR
         */
        static renderDetails(business, options = {}) {
            if (!business) {
                return `
        <div class="business-detail__empty">
            ${escapeHtml(this.translations.business.detailEmpty)}
        </div>
    `;
            }

            const data = this.buildDetailData(business, options);

            return `
    <article
        class="business-detail"
        data-business-id="${escapeHtml(business.id ?? '')}"
    >
        <!-- HERO -->
        ${this.renderDetailHero(data)}

        <div class="business-detail__body">

            <!-- IDENTIDAD -->
            ${this.renderDetailHeader(data)}

            <!-- CONTACTOS -->
            ${this.renderDetailContacts(data)}
      ${this.renderDetailShop(data)}
            <!-- DIRECCIÓN -->
            ${this.renderDetailLocation(data)}



            <!-- PESTAÑAS -->
            ${this.renderDetailTabs(data)}

            <!-- PANEL INFORMACIÓN -->
            ${this.renderDetailInformation(data)}

            <!-- PANEL PROMOCIONES -->
            ${this.renderDetailPromotions(data)}

            <!-- PANEL PUBLICIDAD -->
            ${this.renderDetailAdvertisements(data)}

            <!-- PANEL HORARIOS -->
            ${this.renderDetailSchedules(data)}

        </div>
    </article>
`;
        }

        /**
         * PREPARACIÓN DE DATOS
         */
        static formatBusinessAddress(business = {}) {

            const streets = [
                business.street_1,
                business.street_2
            ].filter(value =>
                value &&
                value !== 'null'
            );

            if (streets.length === 0) {
                return '';
            }

            if (streets.length === 1) {
                return streets[0];
            }

            return this.translate(
                this.translations.address.and,
                {
                    first: streets[0],
                    second: streets[1]
                }
            );

        }
        static buildDetailData(business, options = {}) {
            const isRoute = [true, 1, '1', 'true'].includes(business.is_route);
            const image = safeUrl(business.source)
                || safeUrl(options.fallbackImage);

            const name = business.business_name
                || business.title
                || this.translations.business.nameDefault;

            const category = business.subcategory_name || this.translations.business.nameDefault;
            const description = business.description || this.translations.description.empty;

            const rating = business.getRatingSummaryForClientData;
            const stars = Number(rating?.average_stars);
            const totalRatings = Number(rating?.total_ratings || 0);

            const ratingText = Number.isFinite(stars) && totalRatings > 0
                ? `${stars.toFixed(2)} / 5 (${this.translate(totalRatings === 1 ? this.translations.rating.single : this.translations.rating.multiple, {count: totalRatings})})`
                : this.translations.rating.empty;

            const phone = String(business.phone_value || '')
                .replace(/[^+\d]/g, '');

            const email = String(business.email || '').trim();
            const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            const website = safeUrl(business.page_url);

            const whatsappNumber = phone.replace(/\D/g, '');

            const address = this.formatBusinessAddress(business);

            const lat = Number(business.street_lat);
            const lng = Number(business.street_lng);

            const hasCoordinates =
                business.street_lat != null &&
                business.street_lat !== '' &&
                business.street_lng != null &&
                business.street_lng !== '' &&
                Number.isFinite(lat) &&
                Number.isFinite(lng) &&
                Math.abs(lat) <= 90 &&
                Math.abs(lng) <= 180;

            const promotions = Array.isArray(business.promotions)
                ? business.promotions.filter(item => item && typeof item === 'object')
                : [];

            // Preparado para cuando el backend incorpore publicidad.
            const advertisements = Array.isArray(business.advertisements)
                ? business.advertisements.filter(item => item && typeof item === 'object')
                : [];

            const yapitas = business.summary?.yapitas?.currentBalance ?? 0;
            const visits = business.summary?.visits?.total ?? 0;
            const trophies = business.summary?.trophies?.total ?? 0;

            const socials = Object.entries(business.socialNetworksData || {})
                .filter(([, url]) => safeUrl(url));

            return {
                business,
                image,
                name,
                category,
                description,
                ratingText,
                phone,
                email,
                validEmail,
                website,
                whatsappNumber,
                address,
                hasCoordinates,
                promotions,
                advertisements,
                yapitas,
                visits,
                trophies,
                socials,
                isRoute
            };
        }

        /**
         * HERO
         */

        /**
         * DISTINTIVO DE EMPRESA PARTICIPANTE EN LA RUTA
         */
        static renderDetailRouteBadge(data) {
            if (!data.isRoute) {
                return '';
            }

            return `
        <div class="business-detail__route-badge">
            <span class="business-detail__route-badge-icon">
                <i class="bi bi-gift-fill"></i>
            </span>

            <span class="business-detail__route-badge-text">
                <strong>${escapeHtml(this.translations.route.title)}</strong>
                <small>${escapeHtml(this.translations.route.description)}</small>
            </span>

            <i class="bi bi-patch-check-fill business-detail__route-badge-check"></i>
        </div>
    `;
        }


        static renderDetailHero(data) {
            const {image, name} = data;

            return `
        <div class="business-detail__hero">
            ${image ? `
                <img
                    class="business-detail__hero-image"
                    src="${escapeHtml(image)}"
                    alt="${escapeHtml(name)}"
                    loading="lazy"
                    onerror="this.hidden=true;this.nextElementSibling.hidden=false;"
                >
                <div class="business-detail__hero-fallback" hidden>
                    <i class="bi bi-shop"></i>
                </div>
            ` : `
                <div class="business-detail__hero-fallback">
                    <i class="bi bi-shop"></i>
                </div>
            `}

            ${this.renderDetailRouteBadge(data)}
        </div>
    `;
        }


        /**
         * IDENTIDAD Y CALIFICACIÓN
         */
        static renderDetailHeader(data) {
            const {category, name, ratingText} = data;

            return `
        <header class="business-detail__header">
            <span class="business-detail__category">
                ${escapeHtml(category)}
            </span>

            <h2 class="business-detail__title">
                ${escapeHtml(name)}
            </h2>

            <p class="business-detail__rating">
                <i class="bi bi-star-fill"></i>
                ${escapeHtml(ratingText)}
            </p>
        </header>
    `;
        }

        /**
         * ELEMENTO INDIVIDUAL DE CONTACTO
         */
        static renderDetailContactItem(url, icon, label, modifier, external = false) {
            if (!url) return '';

            return `
        <a
            class="business-detail__contact-item business-detail__contact-item--${modifier}"
            href="${escapeHtml(url)}"
            ${external ? 'target="_blank" rel="noopener noreferrer"' : ''}
            aria-label="${escapeHtml(label)}"
        >
            <span class="business-detail__contact-icon">
                <i class="bi ${icon}" aria-hidden="true"></i>
            </span>
            <span class="business-detail__contact-label">
                ${escapeHtml(label)}
            </span>
        </a>
    `;
        }

        /**
         * CONTACTOS
         */
        static renderDetailContacts(data) {
            const {whatsappNumber, phone, validEmail, email, website} = data;
            const businessName = data.title || data.business_name || data.name || '';
            const whatsappLink = MaskanaContactUtil.getWhatsAppLink(
                whatsappNumber || phone,
                businessName
            );
            return `
        <nav
            class="business-detail__contacts"
            aria-label="${escapeHtml(this.translations.contact.title)}"
        >
            ${this.renderDetailContactItem(
                whatsappLink,
                'bi-whatsapp',
                'WhatsApp',
                'whatsapp',
                true
            )}

            ${this.renderDetailContactItem(
                phone ? `tel:${phone}` : '',
                'bi-telephone-fill',
                this.translations.contact.phone,
                'phone'
            )}

            ${this.renderDetailContactItem(
                validEmail ? `mailto:${email}` : '',
                'bi-envelope',
                this.translations.contact.email,
                'email'
            )}

            ${this.renderDetailContactItem(
                website || '',
                'bi-globe',
                this.translations.contact.website,
                'website',
                true
            )}
        </nav>
    `;
        }

        /**
         * DIRECCIÓN Y MAPA
         */
        static renderDetailLocation(data) {
            const {address, hasCoordinates} = data;

            return `
        <section class="business-detail__location">
            <div class="business-detail__location-info">
                <i class="bi bi-geo-alt-fill business-detail__location-icon"></i>

                <div class="business-detail__location-text">
                    <h3>${escapeHtml(this.translations.address.title)}</h3>
                    <p>
                        ${escapeHtml(address || this.translations.address.empty)}
                    </p>
                </div>
            </div>

            <button
                type="button"
                class="business-detail__map-button"
                data-business-action="center"
                ${!hasCoordinates ? 'disabled' : ''}
            >
                <i class="bi bi-map"></i>
                <span>${escapeHtml(this.translations.address.map)}</span>
            </button>
        </section>
    `;
        }

        /**
         * BOTÓN INDIVIDUAL DE PESTAÑA
         */
        static renderDetailTabButton(key, label, icon, active = false) {
            return `
        <button
            type="button"
            class="business-detail__tab ${active ? 'business-detail__tab--active' : ''}"
            data-business-tab="${key}"
            role="tab"
            aria-selected="${active}"
        >
            <i class="bi ${icon}" aria-hidden="true"></i>
            <span>${escapeHtml(label)}</span>
        </button>
    `;
        }

        /**
         * PESTAÑAS
         */
        static renderDetailTabs(data) {
            const {promotions, advertisements} = data;

            return `
        <nav
            class="business-detail__tabs"
            role="tablist"
            aria-label="${escapeHtml(this.translations.tabs.title)}"
        >
            ${this.renderDetailTabButton(
                'information',
                this.translations.tabs.information,
                'bi-file-text',
                true
            )}

            ${promotions.length > 0
                ? this.renderDetailTabButton(
                    'promotions',
                    this.translations.tabs.promotions,
                    'bi-tag'
                )
                : ''
            }

            ${advertisements.length > 0
                ? this.renderDetailTabButton(
                    'advertisements',
                    this.translations.tabs.advertisements,
                    'bi-megaphone'
                )
                : ''
            }

            ${this.renderDetailTabButton(
                'schedules',
                this.translations.tabs.schedules,
                'bi-clock'
            )}
        </nav>
    `;
        }

        /**
         * PANEL DE INFORMACIÓN
         */
        static renderDetailInformation(data) {
            return `
        <div
            class="business-detail__panel business-detail__panel--active"
            data-business-panel="information"
            role="tabpanel"
        >
            ${this.renderDetailDescription(data)}

            ${this.renderDetailSocialNetworks(data)}

            <!-- COMUNIDAD -->
            ${this.renderDetailCommunity(data)}
        </div>
    `;
        }

        /**
         * DESCRIPCIÓN
         */
        static renderDetailDescription(data) {
            return `
        <section class="business-detail__card">
            <div class="business-detail__card-icon">
                <i class="bi bi-file-text"></i>
            </div>

            <div class="business-detail__card-content">
                <h3>${escapeHtml(this.translations.description.title)}</h3>
                <p>${escapeHtml(data.description)}</p>
            </div>
        </section>
    `;
        }

        /**
         * REDES SOCIALES
         */
        static renderDetailSocialNetworks(data) {
            const {socials} = data;

            if (!socials.length) return '';

            return `
        <section class="business-detail__card">
            <div class="business-detail__card-icon">
                <i class="bi bi-share"></i>
            </div>

            <div class="business-detail__card-content">
                <h3>${escapeHtml(this.translations.socialNetworks)}</h3>

                <div class="business-detail__socials">
                    ${socials.map(([socialName, url]) => `
                        <a
                            class="business-detail__social-link"
                            href="${escapeHtml(safeUrl(url))}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            ${escapeHtml(socialName)}
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    `).join('')}
                </div>
            </div>
        </section>
    `;
        }

        /**
         * COMUNIDAD
         */
        static renderDetailCommunity(data) {
            const {yapitas, visits, trophies} = data;

            return `
        <section class="business-detail__community-card">
            <h3 class="business-detail__community-title">
                <i class="bi bi-people-fill"></i>
                ${escapeHtml(this.translations.community.title)}
            </h3>

            <div class="business-detail__community">
                <div class="business-detail__community-item">
                    <i class="bi bi-heart business-detail__community-icon--heart"></i>
                    <div>
                        <strong>${escapeHtml(yapitas)}</strong>
                        <span>Yapitas</span>
                    </div>
                </div>

                <div class="business-detail__community-item">
                    <i class="bi bi-eye-fill business-detail__community-icon--eye"></i>
                    <div>
                        <strong>${escapeHtml(visits)}</strong>
                        <span>${escapeHtml(this.translations.community.visits)}</span>
                    </div>
                </div>

                <div class="business-detail__community-item">
                    <i class="bi bi-trophy-fill business-detail__community-icon--trophy"></i>
                    <div>
                        <strong>${escapeHtml(trophies)}</strong>
                        <span>${escapeHtml(this.translations.community.trophies)}</span>
                    </div>
                </div>
            </div>
        </section>
    `;
        }

        /**
         * PANEL PROMOCIONES
         */
        static renderDetailPromotions(data) {
            const {promotions} = data;

            if (!promotions.length) return '';

            return `
        <div
            class="business-detail__panel"
            data-business-panel="promotions"
            role="tabpanel"
            hidden
        >
            <header class="business-detail__panel-header">
                <h3>${escapeHtml(this.translations.promotion.title)}</h3>
                <p>${escapeHtml(this.translations.promotion.description)}</p>
            </header>

            <div class="business-detail__promotions">
                ${promotions.map((promotion, index) =>
                this.renderPromotionCard(promotion, index)
            ).join('')}
            </div>
        </div>
    `;
        }

        /**
         * PANEL PUBLICIDAD
         */
        static renderDetailAdvertisements(data) {
            const {advertisements} = data;

            if (!advertisements.length) return '';

            return `
        <div
            class="business-detail__panel"
            data-business-panel="advertisements"
            role="tabpanel"
            hidden
        >
            <header class="business-detail__panel-header">
                <h3>${escapeHtml(this.translations.advertisement.title)}</h3>
                <p>${escapeHtml(this.translations.advertisement.description)}</p>
            </header>

            <div class="business-detail__promotions">
                ${advertisements.map((ad, index) =>
                this.renderPromotionCard(ad, index)
            ).join('')}
            </div>
        </div>
    `;
        }

        /**
         * PANEL HORARIOS
         */
        static renderDetailSchedules(data) {
            return `
        <div
            class="business-detail__panel"
            data-business-panel="schedules"
            role="tabpanel"
            hidden
        >
            <section class="business-detail__card">
                <div class="business-detail__card-icon">
                    <i class="bi bi-clock"></i>
                </div>

                <div class="business-detail__card-content">
                    <h3>${escapeHtml(this.translations.schedule.title)}</h3>
                    ${this.renderSchedules(data.business.schedules)}
                </div>
            </section>
        </div>
    `;
        }


        static initDetailInteractions() {
            if (this._detailInteractionsInitialized) return;

            this._detailInteractionsInitialized = true;

            document.addEventListener('click', (event) => {

                // ==========================
                // CAMBIAR PESTAÑAS
                // ==========================
                const tab = event.target.closest('[data-business-tab]');

                if (tab) {
                    const detail = tab.closest('.business-detail');
                    if (!detail) return;

                    const selectedTab = tab.dataset.businessTab;

                    detail.querySelectorAll('[data-business-tab]').forEach(button => {
                        const active = button.dataset.businessTab === selectedTab;

                        button.classList.toggle(
                            'business-detail__tab--active',
                            active
                        );

                        button.setAttribute(
                            'aria-selected',
                            String(active)
                        );
                    });

                    detail.querySelectorAll('[data-business-panel]').forEach(panel => {
                        const active = panel.dataset.businessPanel === selectedTab;

                        panel.classList.toggle(
                            'business-detail__panel--active',
                            active
                        );

                        panel.hidden = !active;
                    });

                    return;
                }

                // ==========================
                // ABRIR PROMOCIÓN
                // ==========================
                const promotionButton = event.target.closest('[data-promotion-open]');

                if (promotionButton) {
                    const image = promotionButton.dataset.promotionImage;
                    const name = promotionButton.dataset.promotionName || this.translations.promotion.default;
                    const description = promotionButton.dataset.promotionDescription || '';

                    this.openPromotionViewer({
                        image,
                        name,
                        description
                    });

                    return;
                }

                // ==========================
                // CERRAR VISOR
                // ==========================
                if (
                    event.target.closest('[data-promotion-close]') ||
                    event.target.matches('[data-promotion-overlay]')
                ) {
                    this.closePromotionViewer();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    this.closePromotionViewer();
                }
            });
        }

        static openPromotionViewer({image, name, description}) {
            this.closePromotionViewer();

            const viewer = document.createElement('div');

            viewer.className = 'business-detail__viewer';
            viewer.setAttribute('data-promotion-overlay', '');
            viewer.setAttribute('role', 'dialog');
            viewer.setAttribute('aria-modal', 'true');
            viewer.setAttribute('aria-label', this.translations.promotion.detail);

            // Se construyen nodos DOM para no interpretar texto externo como HTML.
            const container = document.createElement('div');
            container.className = 'business-detail__viewer-container';

            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.className = 'business-detail__viewer-close';
            closeButton.setAttribute('data-promotion-close', '');
            closeButton.setAttribute('aria-label', this.translations.promotion.close);

            const closeIcon = document.createElement('i');
            closeIcon.className = 'bi bi-x-lg';
            closeButton.appendChild(closeIcon);

            const content = document.createElement('div');
            content.className = 'business-detail__viewer-content';

            if (image && safeUrl(image)) {
                const img = document.createElement('img');
                img.src = safeUrl(image);
                img.alt = name;
                img.className = 'business-detail__viewer-image';

                content.appendChild(img);
            }

            const information = document.createElement('div');
            information.className = 'business-detail__viewer-information';

            const title = document.createElement('h3');
            title.textContent = name;
            information.appendChild(title);

            if (description) {
                const paragraph = document.createElement('p');
                paragraph.textContent = description;
                information.appendChild(paragraph);
            }

            container.append(closeButton, content, information);
            viewer.appendChild(container);

            document.body.appendChild(viewer);
            closeButton.focus();
        }

        static closePromotionViewer() {
            document.querySelectorAll('[data-promotion-overlay]')
                .forEach(viewer => viewer.remove());
        }

        static getIconBusinessHtml(
            business,
            count = 1,
            options = {}
        ) {

            // ============================================
            // 1. CONFIGURACIÓN CENTRAL
            // ============================================

            const config = $.extend(
                true,
                {},
                YapitaMapConfig.businessMarker,
                options
            );

            // ============================================
            // 2. ESTADOS
            // ============================================

            const isGrouped = count > 1;

            const shouldBounce = this.shouldAnimateMarker(
                business,
                count,
                config.bounce
            );

            const shouldPulse = this.shouldAnimateMarker(
                business,
                count,
                config.pulse
            );

            // ============================================
            // 3. CLASES BEM
            // ============================================

            const markerClasses = [

                'business-map-marker',

                isGrouped
                    ? 'business-map-marker--grouped'
                    : '',

                shouldBounce
                    ? 'business-map-marker--bounce'
                    : '',

                shouldPulse
                    ? 'business-map-marker--pulse'
                    : ''

            ].filter(Boolean).join(' ');

            // ============================================
            // 4. ESTILOS DINÁMICOS
            // ============================================

            const styles = this.getMarkerStyles(
                config
            );

            // ============================================
            // 5. IMAGEN
            // ============================================

            const imageHtml = this.getMarkerImageHtml(
                business,
                config
            );

            // ============================================
            // 6. ONDAS
            // ============================================

            const pulseHtml = shouldPulse
                ? this.getMarkerPulseHtml(
                    config.pulse
                )
                : '';

            // ============================================
            // 7. DISTINTIVO
            // ============================================

            const badgeHtml = this.getBusinessNewsBadge(
                business,
                config.badge,
                count
            );

            // ============================================
            // 8. CONTADOR
            // ============================================

            const counterHtml = this.getMarkerCounterHtml(
                count,
                config.counter
            );

            // ============================================
            // 9. GENERAR MARCADOR
            // ============================================

            return `
        <div
            class="${markerClasses}"
            style="${escapeHtml(styles)}"
        >

            <div class="business-map-marker__bounce-content">

                ${pulseHtml}

                ${imageHtml}

                ${badgeHtml}

                ${counterHtml}

            </div>

        </div>
    `;
        }





    }

    window.BusinessMapHtmlUtil = BusinessMapHtmlUtil;
    const escapeHtml = (value) =>
        String(value ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[c]));
    const safeUrl = (value) => {
        if (!value || value === 'null') return '';

        try {
            const url = new URL(String(value), document.baseURI);
            return ['http:', 'https:'].includes(url.protocol)
                ? url.href
                : '';
        } catch (_) {
            return '';
        }
    };

    /**
     * BusinessMapController
     * Leaflet 1.9.x + Bootstrap 5
     *
     * Muestra empresas de la API Laravel en un mapa.
     * No utiliza popups de Leaflet.
     */

    function getIconBusiness(
        business,
        count = 1,
        options = {}
    ) {

        const config = $.extend(
            true,
            {},
            YapitaMapConfig.businessMarker,
            options
        );

        const baseSize = config.size ?? 56;

        const size = options.renderSize ?? baseSize;

        const scale = size / baseSize;

        const html = BusinessMapHtmlUtil.getIconBusinessHtml(
            business,
            count,
            config
        );

        return L.divIcon({

            html: `
            <div
                class="business-map-marker-container__scale"
                style="
                    --business-marker-base-size:${baseSize}px;
                    --business-marker-scale:${scale};
                "
            >
                ${html}
            </div>
        `,

            className: 'business-map-marker-container',

            iconSize: [size, size],

            iconAnchor: [size / 2, size]
        });
    }


    (function (global) {
        'use strict';

        const numberOrNull = value => {
            if (value === '' || value == null) {
                return null;
            }

            const number = Number(value);

            return Number.isFinite(number)
                ? number
                : null;
        };

        class BusinessMapController {

            getMarkerSize(zoom = null) {//TODO

                const baseSize = this.config.markerSize;

                const options = this.config.markerZoom;

                if (!options?.enabled) {
                    return baseSize;
                }

                const currentZoom = zoom
                    ?? this.map?.getZoom()
                    ?? this.config.zoom;

                const size = baseSize +
                    (currentZoom - options.baseZoom) * options.step;

                return Math.round(
                    Math.max(
                        options.minSize,
                        Math.min(options.maxSize, size)
                    )
                );
            }

            getMarkerScale(zoom = null) {//TODO

                return this.getMarkerSize(zoom) /
                    this.config.markerSize;
            }

            updateMarkerSizes(zoom = null) {//TODO

                if (!this.map) return;

                const currentZoom = zoom ?? this.map.getZoom();

                const size = this.getMarkerSize(currentZoom);

                const scale = this.getMarkerScale(currentZoom);

                const container = this.map.getContainer();

                container.style.setProperty(
                    '--business-marker-size',
                    `${size}px`
                );

                container.style.setProperty(
                    '--business-marker-scale',
                    scale
                );

                container.dataset.markerZoom = currentZoom;

                // Evitar actualizar varias veces un marcador agrupado.
                const markers = new Set(this.markers.values());

                markers.forEach(marker => {

                    const element = marker.getElement();

                    if (!element) return;

                    // Actualizar dimensiones reales del marcador.
                    element.style.width = `${size}px`;
                    element.style.height = `${size}px`;

                    // Mantener el anclaje geográfico inferior.
                    element.style.marginLeft = `${-size / 2}px`;
                    element.style.marginTop = `${-size}px`;

                    // Mantener sincronizada la configuración de Leaflet.
                    marker.options.icon.options.iconSize = [
                        size,
                        size
                    ];

                    marker.options.icon.options.iconAnchor = [
                        size / 2,
                        size
                    ];

                });

                return this;
            }

            constructor(config = {}) {

                // ============================================
                // 1. CONFIGURACIÓN PREDETERMINADA
                // ============================================

                const defaultConfig = {

                    containerId: 'business-map',

                    singleBusinessZoom: 16,

                    fitMaxZoom: 16,

                    fitPadding: [70, 70],

                    detailAsideId: 'businessDetailAside',

                    groupAsideId: 'businessGroupAside',

                    // Centro de Otavalo, Imbabura
                    position: [0.2343, -78.2625],

                    zoom: 15,

                    focusZoom: 17,

                    maxZoom: 19,

                    tileUrl:
                        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',

                    tileAttribution:
                        '&copy; OpenStreetMap contributors',

                    fitOnRender: true,

                    openDetailsOnClick: true,

                    fallbackImage: '',

                    // ========================================
                    // CONFIGURACIÓN ANTERIOR
                    // Se conserva por compatibilidad.
                    // ========================================

                    markerSize: 56,

                    markerZoom: {
                        enabled: true,
                        baseZoom: 17,
                        minSize: 18,
                        maxSize: 68,
                        step: 7
                    }
                };

                // ============================================
                // 2. CONFIGURACIÓN CENTRAL DEL MARCADOR
                // ============================================

                const centralMarkerConfig =
                    typeof YapitaMapConfig !== 'undefined'
                        ? (YapitaMapConfig.businessMarker ?? {})
                        : {};

                // ============================================
                // 3. CONFIGURACIÓN GENERAL
                // ============================================

                this.config = {

                    ...defaultConfig,

                    ...config
                };

                // ============================================
                // 4. UNIFICAR CONFIGURACIÓN DEL MARCADOR
                // ============================================

                this.config.businessMarker = $.extend(

                    true,

                    {},

                    {
                        size: defaultConfig.markerSize,

                        zoom: defaultConfig.markerZoom,

                        fallbackImage: defaultConfig.fallbackImage,

                        fallbackIcon: '🏪'
                    },

                    centralMarkerConfig,

                    config.businessMarker || {}
                );

                // ============================================
                // 5. RESOLVER TAMAÑO DEL MARCADOR
                // ============================================
                // Prioridad:
                //
                // 1. Nueva configuración enviada.
                // 2. Configuración anterior enviada.
                // 3. Configuración central.
                // 4. Configuración predeterminada.
                // ============================================

                this.config.businessMarker.size =

                    config.businessMarker?.size ??

                    config.markerSize ??

                    centralMarkerConfig.size ??

                    defaultConfig.markerSize;

                // ============================================
                // 6. RESOLVER CONFIGURACIÓN DEL ZOOM
                // ============================================

                this.config.businessMarker.zoom = $.extend(

                    true,

                    {},

                    defaultConfig.markerZoom,

                    centralMarkerConfig.zoom || {},

                    config.markerZoom || {},

                    config.businessMarker?.zoom || {}
                );

                // ============================================
                // 7. RESOLVER IMAGEN PREDETERMINADA
                // ============================================

                this.config.businessMarker.fallbackImage =

                    config.businessMarker?.fallbackImage ??

                    config.fallbackImage ??

                    centralMarkerConfig.fallbackImage ??

                    defaultConfig.fallbackImage;

                // ============================================
                // 8. SINCRONIZAR COMPATIBILIDAD
                // ============================================
                // Los métodos anteriores pueden continuar
                // utilizando markerSize, markerZoom y
                // fallbackImage.
                // ============================================

                this.config.markerSize =
                    this.config.businessMarker.size;

                this.config.markerZoom =
                    this.config.businessMarker.zoom;

                this.config.fallbackImage =
                    this.config.businessMarker.fallbackImage;

                // ============================================
                // 9. INSTANCIAS DEL MAPA
                // ============================================

                this.map = null;

                this.markerLayer = null;

                // ============================================
                // 10. COLECCIONES
                // ============================================

                this.businesses = new Map();

                this.markers = new Map();

                this.groups = new Map();

                // ============================================
                // 11. PANELES ASIDE
                // ============================================

                this.detailAside = null;

                this.groupAside = null;

                // ============================================
                // 12. EMPRESA SELECCIONADA
                // ============================================

                this.selectedBusiness = null;

                // ============================================
                // 13. ADMINISTRACIÓN DE EVENTOS
                // ============================================

                this.listeners = new Map();

                // ============================================
                // 14. EVENTO CLICK DEL ASIDE
                // ============================================

                this._asideClickHandler = event => {

                    this._onAsideClick(event);
                };

                // ============================================
                // 15. EVENTO MOVIMIENTO DEL MAPA
                // ============================================

                this._mapMoveHandler = () => {

                    if (!this.map) return;

                    this.emit('map:moveend', {

                        center: this.map.getCenter(),

                        zoom: this.map.getZoom(),

                        bounds: this.map.getBounds()
                    });
                };

                // ============================================
                // 16. EVENTO ZOOM DEL MAPA
                // ============================================

                this._mapZoomHandler = () => {

                    if (!this.map) return;

                    const zoom = this.map.getZoom();

                    // Actualizar dimensiones de los marcadores.

                    this.updateMarkerSizes(zoom);

                    // Notificar a los demás componentes.

                    this.emit('map:zoomend', {

                        zoom: zoom,

                        markerSize: this.getMarkerSize(zoom),

                        markerScale: this.getMarkerScale(zoom)
                    });
                };
            }
            assignDemoNews(input = []) {

                const businesses = Array.isArray(input)
                    ? input
                    : [];

                businesses.forEach(business => {

                    if (!business || typeof business !== 'object') {
                        return;
                    }

                    const state =
                        BusinessMapHtmlUtil.getBusinessNewsState(
                            business
                        );

                    business.is_route = state.isRoute;

                    business.newsTypes = [];

                    if (state.hasPromotions) {
                        business.newsTypes.push('promotion');
                    }

                    if (state.hasEvents) {
                        business.newsTypes.push('event');
                    }

                    if (state.hasAdvertisements) {
                        business.newsTypes.push('advertisement');
                    }

                    business.hasNews = state.hasNews;

                    // Compatibilidad con componentes anteriores.
                    business.demoNewsType =
                        business.newsTypes[0] ?? null;

                });

                return businesses;
            }


            // ============================================
            // EVENT MANAGEMENT
            // ============================================

            on(event, callback) {

                if (typeof callback !== 'function') {
                    return () => {
                    };
                }

                if (!this.listeners.has(event)) {
                    this.listeners.set(event, new Set());
                }

                this.listeners.get(event).add(callback);

                return () => this.off(event, callback);
            }

            off(event, callback) {
                this.listeners.get(event)?.delete(callback);
            }

            emit(event, detail = {}) {

                this.listeners.get(event)?.forEach(callback => {
                    try {
                        callback(detail);
                    } catch (error) {
                        console.error(error);
                    }
                });

                this.listeners.get('*')?.forEach(callback => {
                    try {
                        callback({
                            event,
                            ...detail
                        });
                    } catch (error) {
                        console.error(error);
                    }
                });

                document.dispatchEvent(
                    new CustomEvent(`business-map:${event}`, {
                        detail
                    })
                );
            }

            // ============================================
            // MAP INITIALIZATION
            // ============================================

            init(data = []) {

                if (!global.L) {
                    throw new Error(
                        'Leaflet no está cargado.'
                    );
                }

                if (!global.BusinessMapHtmlUtil) {
                    throw new Error(
                        'BusinessMapHtmlUtil no está cargado.'
                    );
                }

                if (this.map) {
                    throw new Error(
                        'El mapa ya fue inicializado. Usa setBusinesses().'
                    );
                }

                const mapElement = document.getElementById(
                    this.config.containerId
                );

                const detailAside = document.getElementById(
                    this.config.detailAsideId
                );

                const groupAside = document.getElementById(
                    this.config.groupAsideId
                );

                if (!mapElement) {
                    throw new Error(
                        'No se encontró el contenedor del mapa.'
                    );
                }

                if (!detailAside || !groupAside) {
                    throw new Error(
                        'No se encontraron los dos paneles aside.'
                    );
                }

                if (
                    !detailAside.querySelector(
                        '[data-business-detail-content]'
                    ) ||
                    !groupAside.querySelector(
                        '[data-business-group-content]'
                    )
                ) {
                    throw new Error(
                        'Faltan los contenedores de contenido de los asides.'
                    );
                }

                this.detailAside = detailAside;
                this.groupAside = groupAside;

                [this.detailAside, this.groupAside].forEach(aside => {

                    aside.classList.remove(
                        'business-map-aside--open'
                    );

                    aside.setAttribute(
                        'aria-hidden',
                        'true'
                    );

                    aside.inert = true;

                    aside.addEventListener(
                        'click',
                        this._asideClickHandler
                    );
                });

                this.map = L.map(mapElement, {
                    zoomControl: true
                }).setView(
                    this.config.position,
                    this.config.zoom
                );

                L.tileLayer(this.config.tileUrl, {
                    maxZoom: this.config.maxZoom,
                    attribution: this.config.tileAttribution
                }).addTo(this.map);

                this.markerLayer = L.layerGroup()
                    .addTo(this.map);

                this.map.on(
                    'moveend',
                    this._mapMoveHandler
                );

                this.map.on(
                    'zoomend',
                    this._mapZoomHandler
                );
                this.updateMarkerSizes();

                this.setBusinesses(data);

                this.emit('map:init', {
                    map: this.map,
                    count: this.businesses.size
                });

                requestAnimationFrame(() => {
                    this.map?.invalidateSize();
                });

                return this;
            }

            // ============================================
            // BUSINESS MARKERS
            // ============================================


            setBusinesses(input = [], options = {}) {

                // ============================================
                // 1. CONFIGURACIÓN DEL PROCESO
                // ============================================

                const fitOnRender =
                    options.fitOnRender ??
                    this.config.fitOnRender;

                const closeAsides =
                    options.closeAsides ?? true;

                // ============================================
                // 2. NORMALIZAR INFORMACIÓN
                // ============================================

                const list = Array.isArray(input)
                    ? input
                    : (
                        Array.isArray(input?.data)
                            ? input.data
                            : []
                    );

                this.assignDemoNews(list);

                if (closeAsides) {
                    this.closeAsides();
                }

                // ============================================
                // 3. LIMPIAR INFORMACIÓN ANTERIOR
                // ============================================

                this.businesses.clear();
                this.groups.clear();
                this.markers.clear();

                this.markerLayer?.clearLayers();

                // ============================================
                // 4. PROCESAR EMPRESAS
                // ============================================

                for (const business of list) {

                    if (!business || business.id == null) {
                        continue;
                    }

                    this.businesses.set(
                        String(business.id),
                        business
                    );

                    const lat = numberOrNull(
                        business.street_lat
                    );

                    const lng = numberOrNull(
                        business.street_lng
                    );

                    if (
                        lat === null ||
                        lng === null ||
                        Math.abs(lat) > 90 ||
                        Math.abs(lng) > 180
                    ) {
                        continue;
                    }

                    // Agrupar empresas con la misma ubicación.

                    const key =
                        `${lat.toFixed(6)},${lng.toFixed(6)}`;

                    if (!this.groups.has(key)) {

                        this.groups.set(key, {
                            lat,
                            lng,
                            businesses: []
                        });
                    }

                    this.groups.get(key)
                        .businesses.push(business);
                }

                // ============================================
                // 5. CREAR MARCADORES
                // ============================================

                const bounds = [];

                for (const group of this.groups.values()) {

                    const business = group.businesses[0];

                    const count = group.businesses.length;

                    const marker = L.marker(
                        [group.lat, group.lng],
                        {
                            icon: this._icon(
                                business,
                                count
                            ),

                            title: count > 1
                                ? `${count} ` +
                                MaskanaTranslations[
                                    'frontend.maskana.filter.businesses'
                                    ]
                                : (
                                    business.business_name ||
                                    business.title ||
                                    MaskanaTranslations[
                                        'frontend.maskana.filter.businesses'
                                        ]
                                )
                        }
                    );

                    // ========================================
                    // 6. EVENTO CLICK DEL MARCADOR
                    // ========================================

                    marker.on('click', () => {

                        this.emit('marker:click', {
                            marker,
                            businesses: group.businesses,
                            business: count === 1
                                ? business
                                : null
                        });

                        if (count === 1) {

                            this.selectBusiness(
                                business.id,
                                {
                                    openDetails:
                                    this.config.openDetailsOnClick,

                                    fly: false
                                }
                            );

                        } else {

                            this.openGroup(
                                group.businesses
                            );
                        }
                    });

                    // Agregar marcador al mapa.

                    marker.addTo(this.markerLayer);

                    // Registrar marcador por empresa.

                    group.businesses.forEach(item => {

                        this.markers.set(
                            String(item.id),
                            marker
                        );
                    });

                    // Registrar coordenadas para el encuadre.

                    bounds.push([
                        group.lat,
                        group.lng
                    ]);
                }

                // ============================================
                // 7. CENTRAR MAPA AUTOMÁTICAMENTE
                // ============================================

                if (
                    this.map &&
                    bounds.length > 0 &&
                    fitOnRender
                ) {

                    const singleBusinessZoom =
                        this.config.singleBusinessZoom ?? 16;

                    const fitMaxZoom =
                        this.config.fitMaxZoom ?? 16;

                    const fitPadding =
                        this.config.fitPadding ?? [70, 70];

                    // ========================================
                    // UNA SOLA UBICACIÓN
                    // ========================================

                    if (bounds.length === 1) {

                        this.map.setView(
                            bounds[0],
                            Math.min(
                                singleBusinessZoom,
                                this.config.maxZoom
                            ),
                            {
                                animate: false
                            }
                        );

                    } else {

                        // ====================================
                        // VARIAS UBICACIONES
                        // ====================================

                        const businessBounds =
                            L.latLngBounds(bounds);

                        this.map.fitBounds(
                            businessBounds,
                            {
                                padding: fitPadding,

                                maxZoom: Math.min(
                                    fitMaxZoom,
                                    this.config.maxZoom
                                ),

                                animate: false
                            }
                        );
                    }

                    // ========================================
                    // INFORMACIÓN DE DEPURACIÓN
                    // ========================================

                    const center = this.map.getCenter();

                    console.log(
                        '[BusinessMapController] Mapa ajustado',
                        {
                            totalBusinesses: this.businesses.size,

                            totalLocations: this.groups.size,

                            center: {
                                latitude: center.lat,
                                longitude: center.lng
                            },

                            zoom: this.map.getZoom()
                        }
                    );
                }

                // ============================================
                // 8. SINCRONIZAR TAMAÑO DE MARCADORES
                // ============================================

                this.updateMarkerSizes();

                // ============================================
                // 9. EVENTO DE RENDERIZACIÓN
                // ============================================

                this.emit('businesses:rendered', {
                    total: this.businesses.size,
                    locations: this.groups.size
                });

                return this;
            }


            // ============================================
            // MARKER ICON
            // ============================================

            _icon(business, count = 1) {

                const size = this.getMarkerSize();
                const baseSize = this.config.markerSize;

                const html = BusinessMapHtmlUtil.getIconBusinessHtml(
                    business,
                    count,
                    {
                        ...this.config.businessMarker,

                        fallbackImage:
                            this.config.businessMarker.fallbackImage ||
                            this.config.fallbackImage
                    }
                );

                return L.divIcon({

                    html: `
            <div
                class="business-map-marker-container__scale"
                style="--business-marker-base-size:${baseSize}px"
            >
                ${html}
            </div>
        `,

                    className: 'business-map-marker-container',

                    iconSize: [size, size],

                    iconAnchor: [size / 2, size]

                });
            }

            // ============================================
            // BUSINESS SELECTION
            // ============================================

            getBusiness(id) {

                return this.businesses.get(
                    String(id)
                ) || null;
            }

            selectBusiness(
                id,
                {
                    openDetails = true,
                    fly = true,
                    zoom = this.config.focusZoom
                } = {}
            ) {

                const business = this.getBusiness(id);

                if (!business) {
                    return false;
                }

                const marker = this.markers.get(
                    String(id)
                );

                this.selectedBusiness = business;

                if (fly && marker && this.map) {

                    this.map.flyTo(
                        marker.getLatLng(),

                        Math.min(
                            zoom,
                            this.config.maxZoom
                        ),

                        {
                            duration: 0.6
                        }
                    );
                }

                this.emit('business:selected', {
                    business,
                    marker
                });

                if (openDetails) {
                    return this.openDetails(id);
                }

                return true;
            }

            flyTo(
                id,
                zoom = this.config.focusZoom
            ) {

                return this.selectBusiness(id, {
                    openDetails: false,
                    fly: true,
                    zoom
                });
            }

            // ============================================
            // ASIDE MANAGEMENT
            // ============================================

            _setAsideState(aside, isOpen) {

                if (!aside) {
                    return;
                }

                aside.classList.toggle(
                    'business-map-aside--open',
                    isOpen
                );

                aside.setAttribute(
                    'aria-hidden',
                    String(!isOpen)
                );

                aside.inert = !isOpen;
            }

            openDetails(id) {

                const business = this.getBusiness(id);

                if (!business || !this.detailAside) {
                    return false;
                }

                const content = this.detailAside.querySelector(
                    '[data-business-detail-content]'
                );

                if (!content) {
                    return false;
                }

                if (
                    typeof BusinessMapHtmlUtil.renderDetails !==
                    'function'
                ) {
                    throw new Error(
                        'Falta BusinessMapHtmlUtil.renderDetails().'
                    );
                }

                content.innerHTML =
                    BusinessMapHtmlUtil.renderDetails(
                        business,
                        {
                            fallbackImage:
                            this.config.fallbackImage
                        }
                    );

                this.selectedBusiness = business;

                this._setAsideState(
                    this.groupAside,
                    false
                );

                this._setAsideState(
                    this.detailAside,
                    true
                );

                content.scrollTop = 0;

                this.emit('business:details:open', {
                    business
                });

                return true;
            }

            openGroup(businesses) {

                if (
                    !this.groupAside ||
                    !Array.isArray(businesses) ||
                    businesses.length === 0
                ) {
                    return false;
                }

                const content = this.groupAside.querySelector(
                    '[data-business-group-content]'
                );

                if (!content) {
                    return false;
                }

                if (
                    typeof BusinessMapHtmlUtil.renderGroup !==
                    'function'
                ) {
                    throw new Error(
                        'Falta BusinessMapHtmlUtil.renderGroup().'
                    );
                }

                content.innerHTML =
                    BusinessMapHtmlUtil.renderGroup(
                        businesses,
                        {
                            fallbackImage:
                            this.config.fallbackImage
                        }
                    );

                const previousBusiness =
                    this.selectedBusiness;

                this.selectedBusiness = null;

                this._setAsideState(
                    this.detailAside,
                    false
                );

                this._setAsideState(
                    this.groupAside,
                    true
                );

                content.scrollTop = 0;

                if (previousBusiness) {
                    this.emit('business:details:close', {
                        business: previousBusiness
                    });
                }

                this.emit('marker:group', {
                    businesses
                });

                return true;
            }

            closeAsides() {

                const previousBusiness =
                    this.selectedBusiness;

                const wasGroupOpen =
                    this.groupAside?.classList.contains(
                        'business-map-aside--open'
                    ) || false;
                const wasDetailOpen =
                    this.detailAside?.classList.contains(
                        'business-map-aside--open'
                    ) || false;

                this._setAsideState(
                    this.detailAside,
                    false
                );

                this._setAsideState(
                    this.groupAside,
                    false
                );

                this.selectedBusiness = null;

                if (wasDetailOpen) {

                    this.emit('business:details:close', {
                        business: previousBusiness
                    });
                }
                if (wasGroupOpen) {

                    this.emit('marker:group:close');
                }

                return this;
            }

            // ============================================
            // ASIDE EVENTS
            // ============================================

            _onAsideClick(event) {

                const target = event.target;

                if (!(target instanceof Element)) {
                    return;
                }

                const closeButton = target.closest(
                    '[data-business-aside-close]'
                );

                if (closeButton) {

                    this.closeAsides();

                    return;
                }

                const selected = target.closest(
                    '[data-business-select]'
                );

                if (selected) {

                    const businessId =
                        selected.dataset.businessSelect;

                    this.selectBusiness(
                        businessId,
                        {
                            openDetails: true,
                            fly: false
                        }
                    );

                    return;
                }

                const action = target.closest(
                    '[data-business-action]'
                );

                if (!action) {
                    return;
                }

                const business =
                    this.selectedBusiness;

                if (!business) {
                    return;
                }

                const actionName =
                    action.dataset.businessAction;

                this.emit(
                    `business:action:${actionName}`,
                    {
                        business
                    }
                );

                if (actionName === 'center') {

                    const businessId = business.id;

                    this.closeAsides();

                    this.flyTo(businessId);
                }
            }

            // ============================================
            // HTML UTIL COMPATIBILITY
            // ============================================

            _schedulesHtml(schedules) {

                return BusinessMapHtmlUtil.renderSchedules(
                    schedules
                );
            }

            _detailsHtml(business) {

                return BusinessMapHtmlUtil.renderDetails(
                    business,
                    {
                        fallbackImage:
                        this.config.fallbackImage
                    }
                );
            }

            // ============================================
            // MAP UTILITIES
            // ============================================

            invalidateSize() {

                this.map?.invalidateSize();

                return this;
            }

            // ============================================
            // DESTROY
            // ============================================

            destroy() {

                this.closeAsides();

                [this.detailAside, this.groupAside].forEach(
                    aside => {

                        if (!aside) {
                            return;
                        }

                        aside.removeEventListener(
                            'click',
                            this._asideClickHandler
                        );

                        aside.classList.remove(
                            'business-map-aside--open'
                        );

                        aside.setAttribute(
                            'aria-hidden',
                            'true'
                        );

                        aside.inert = true;
                    }
                );

                if (this.map) {

                    this.map.off(
                        'moveend',
                        this._mapMoveHandler
                    );

                    this.map.off(
                        'zoomend',
                        this._mapZoomHandler
                    );

                    this.map.remove();
                }

                this.map = null;
                this.markerLayer = null;

                this.detailAside = null;
                this.groupAside = null;

                this.selectedBusiness = null;

                this.businesses.clear();
                this.groups.clear();
                this.markers.clear();
                this.listeners.clear();

                return this;
            }
        }

        global.BusinessMapController =
            BusinessMapController;

    })(window);


</script>
