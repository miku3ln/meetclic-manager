<style
    id="yapita-search-css"
    data-module="home"
    data-component="search"
>

    /* ==========================================
       BUSCADOR
    ========================================== */

    .yapita-search {

        display: flex;

        align-items: center;

        gap: 6px;

        width: 100%;

        min-height: 54px;

        padding: 5px 8px;

        background-color: var(--yapita-color-white);

        border: 1px solid var(--yapita-color-border);

        border-radius: var(--yapita-radius-pill);

        box-shadow: var(--yapita-shadow-floating);

        pointer-events: auto;

    }

    .yapita-search:focus-within {

        border-color: var(--yapita-mode-color);

    }

    .yapita-search__submit {

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 38px;

        height: 38px;

        padding: 0;

        background: transparent;

        color: var(--yapita-mode-color);

        border: 0;

        border-radius: 50%;

        font-size: 22px;

    }

    .yapita-search__input {

        flex: 1;

        min-width: 0;

        width: 100%;

        height: 42px;

        padding: 0;

        outline: none;

        background: transparent;

        border: 0;

        color: var(--yapita-color-text);

        font-size: 16px;

        text-overflow: ellipsis;

    }

    .yapita-search__input::placeholder {

        color: var(--yapita-color-muted);

        opacity: 1;

        font-size: 13px;

    }

    .yapita-search__input::-webkit-search-cancel-button {

        display: none;

    }

    .yapita-search__clear {

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 30px;

        height: 34px;

        padding: 0;

        color: var(--yapita-color-muted);

        background: transparent;

        border: 0;

        border-radius: 50%;

    }

    .yapita-search__clear[hidden] {

        display: none;

    }

    .yapita-search__submit:focus-visible,

    .yapita-search__clear:focus-visible {

        outline: 2px solid var(--yapita-mode-color);

        outline-offset: 2px;

    }

</style>
<style
    id="yapita-filters-css"
    data-module="home"
    data-component="filters"
>

    /* ==========================================
       COMPONENTE FILTROS
    ========================================== */

    .yapita-filters {

        display: flex;

        align-items: center;

        flex-shrink: 0;

        padding-left: 6px;

        border-left: 1px solid var(--yapita-color-border);

    }

    .yapita-filters__trigger {

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        width: 44px;

        height: 42px;

        padding: 0;

        color: var(--yapita-mode-color);

        background: transparent;

        border: 0;

        border-radius: var(--yapita-radius-md);

        font-size: 23px;

        cursor: pointer;

    }

    .yapita-filters__trigger:hover,

    .yapita-filters__trigger.is-active {

        background-color: var(--yapita-mode-soft);

    }

    .yapita-filters__count {

        position: absolute;

        top: 0;

        right: 0;

        display: flex;

        align-items: center;

        justify-content: center;

        min-width: 18px;

        height: 18px;

        padding: 0 3px;

        background-color: var(--yapita-color-secondary);

        color: var(--yapita-color-text);

        border: 1px solid var(--yapita-color-white);

        border-radius: var(--yapita-radius-pill);

        font-size: 10px;

        font-weight: 700;

    }

    .yapita-filters__count[hidden] {

        display: none;

    }

    .yapita-filters__trigger:focus-visible {

        outline: 2px solid var(--yapita-mode-color);

        outline-offset: 2px;

    }

</style>
<style
    id="yapita-navigation-css"
    data-module="home"
    data-component="navigation"
>

    /* ==========================================
       NAVEGACIÓN PRINCIPAL
    ========================================== */

    .yapita-navigation {

        display: grid;

        grid-template-columns: repeat(3, minmax(0, 1fr));

        gap: 5px;

        width: 100%;

        padding: 6px;

        background-color: var(--yapita-color-white);

        border: 1px solid var(--yapita-color-border);

        border-radius: var(--yapita-radius-xl);

        box-shadow: var(--yapita-shadow-floating);

        pointer-events: auto;

    }


    /* ==========================================
       ITEMS DEL MENÚ
    ========================================== */

    .yapita-navigation__item {

        display: flex;

        flex-direction: column;

        align-items: center;

        justify-content: center;

        gap: 4px;

        min-width: 0;

        min-height: 62px;

        padding: 8px 4px;

        background-color: var(--yapita-item-soft);

        color: var(--yapita-item-color);

        border: 1px solid transparent;

        border-radius: var(--yapita-radius-lg);

        cursor: pointer;

        transition:
            transform var(--yapita-transition),
            border-color var(--yapita-transition);

    }

    .yapita-navigation__item.is-active {

        border-color: var(--yapita-item-color);

        box-shadow: inset 0 0 0 1px
        var(--yapita-item-color);

    }

    .yapita-navigation__item:active {

        transform: scale(.96);

    }

    .yapita-navigation__item:focus-visible {

        outline: 2px solid var(--yapita-item-color);

        outline-offset: 2px;

    }

    .yapita-navigation__icon {

        font-size: 25px;

        line-height: 1;

    }

    .yapita-navigation__label {

        max-width: 100%;

        font-size: 13px;

        font-weight: 600;

        line-height: 1.2;

        text-align: center;

    }

    @media (max-width: 359.98px) {

        .yapita-navigation__icon {

            font-size: 22px;

        }

        .yapita-navigation__label {

            font-size: 11px;

        }

    }

</style>
<style
    id="yapita-explore-css"
    data-module="home"
    data-component="explore"
>

    /* ==========================================
       VARIABLES DEL EXPLORADOR
    ========================================== */

    :root {

        --yapita-mode-color: var(--yapita-color-primary);

        --yapita-mode-soft: var(--yapita-color-primary-soft);

        --yapita-explore-dock-space: 160px;

    }


    /* ==========================================
       CONTENEDOR INFERIOR FLOTANTE
    ========================================== */

    .yapita-explore {

        position: absolute;

        bottom: calc(
            var(--yapita-safe-bottom)
            + 14px
        );

        left: 50%;

        transform: translateX(-50%);

        display: flex;

        flex-direction: column;

        gap: 10px;

        width: calc(
            100%
            - var(--yapita-safe-left)
            - var(--yapita-safe-right)
            - 24px
        );

        max-width: 560px;

        z-index: var(--yapita-z-navigation);

        pointer-events: none;

    }

</style>
<style
    id="yapita-explore-aside-css"
    data-module="home"
    data-component="explore-aside"
>

    /* ==========================================
       ASIDE DINÁMICO
    ========================================== */

    .yapita-explore-aside.offcanvas-bottom {

        --bs-offcanvas-height:
            min(
                55dvh,
                calc(
                    var(--yapita-screen-height)
                    - var(--yapita-explore-dock-space)
                    - var(--yapita-safe-top)
                    - var(--yapita-safe-bottom)
                    - 24px
                )
            );

        bottom: calc(
            var(--yapita-safe-bottom)
            + var(--yapita-explore-dock-space)
        );

        left: 12px;

        right: 12px;

        width: auto;

        max-width: 560px;

        margin-inline: auto;

        background-color: var(--yapita-color-white);

        border: 1px solid var(--yapita-color-border);

        border-radius: var(--yapita-radius-xl);

        box-shadow: var(--yapita-shadow-dropdown);

    }


    /* ==========================================
       HEADER DEL ASIDE
    ========================================== */

    .yapita-explore-aside__header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 12px;

        padding: 12px 16px;

        border-bottom: 1px solid var(--yapita-color-border);

    }

    .yapita-explore-aside__heading {

        display: flex;

        align-items: center;

        gap: 10px;

        min-width: 0;

    }

    .yapita-explore-aside__icon {

        color: var(--yapita-mode-color);

        font-size: 24px;

    }

    .yapita-explore-aside__title {

        margin: 0;

        color: var(--yapita-color-text);

        font-size: 16px;

        font-weight: 600;

    }

    .yapita-explore-aside__close {

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 40px;

        height: 40px;

        color: var(--yapita-color-text);

        background-color: var(--yapita-color-background);

        border: 0;

        border-radius: 50%;

    }


    /* ==========================================
       BODY
    ========================================== */

    .yapita-explore-aside__body {

        display: flex;

        flex-direction: column;

        gap: 8px;

        min-height: 0;

        padding: 14px;

        overflow-y: auto;

        overscroll-behavior: contain;

    }


    /* ==========================================
       ACCIONES DINÁMICAS
    ========================================== */

    .yapita-explore-aside__action {

        display: flex;

        align-items: center;

        gap: 12px;

        width: 100%;

        min-height: 52px;

        padding: 12px;

        background-color: var(--yapita-mode-soft);

        color: var(--yapita-mode-color);

        border: 0;

        border-radius: var(--yapita-radius-md);

        text-align: left;

    }

    .yapita-explore-aside__action-icon {

        font-size: 20px;

    }

    .yapita-explore-aside__action-label {

        flex: 1;

        font-size: 14px;

        font-weight: 500;

    }


    /* ==========================================
       FORMULARIO DE FILTROS
    ========================================== */

    .yapita-explore-aside__form {

        display: flex;

        flex-direction: column;

        flex: 1;

        min-height: 0;

    }

    .yapita-explore-aside__fields {

        display: flex;

        flex-direction: column;

        flex: 1;

        min-height: 0;

        gap: 16px;

        padding: 16px;

        overflow-y: auto;

        overscroll-behavior: contain;

    }

    .yapita-explore-aside__field-label {

        display: block;

        margin-bottom: 8px;

        font-size: 13px;

        font-weight: 600;

    }

    .yapita-explore-aside__field {

        accent-color: var(--yapita-mode-color);

    }

    .yapita-explore-aside__field-value {

        margin-left: 8px;

        color: var(--yapita-mode-color);

        font-weight: 600;

    }


    /* ==========================================
       BOTONES DEL ASIDE
    ========================================== */

    .yapita-explore-aside__footer {

        display: flex;

        gap: 10px;

        padding: 12px 16px;

        border-top: 1px solid var(--yapita-color-border);

    }

    .yapita-explore-aside__button {

        flex: 1;

        min-height: 44px;

        padding: 10px;

        border-radius: var(--yapita-radius-md);

        font-size: 13px;

        font-weight: 600;

    }

    .yapita-explore-aside__button--primary {

        background-color: var(--yapita-mode-color);

        border: 1px solid var(--yapita-mode-color);

        color: var(--yapita-color-white);

    }

    .yapita-explore-aside__button--secondary {

        background-color: var(--yapita-color-white);

        color: var(--yapita-color-text);

        border: 1px solid var(--yapita-color-border);

    }

    .yapita-explore-aside [hidden] {

        display: none !important;

    }

</style>
<style
    id="yapita-map-css"
    data-module="home"
    data-component="map"
>

    .yapita-map {

        position: absolute;

        inset: 0;

        width: 100%;

        height: 100%;

        overflow: hidden;

        isolation: isolate;

    }

    .yapita-map__canvas {

        position: absolute;

        inset: 0;

        width: 100% !important;

        height: 100% !important;

        min-height: 0;

        z-index: 0;

    }

    .yapita-map__loading {

        position: absolute;

        top: calc(var(--yapita-safe-top) + 100px);

        left: 50%;

        transform: translateX(-50%);

        display: flex;

        align-items: center;

        gap: 8px;

        padding: 10px 18px;

        background-color: var(--yapita-color-white);

        color: var(--yapita-color-primary);

        border-radius: var(--yapita-radius-pill);

        box-shadow: var(--yapita-shadow-floating);

        font-size: 12px;

        z-index: 1100;

        pointer-events: none;

    }

    .yapita-map__message {

        position: absolute;

        top: calc(var(--yapita-safe-top) + 150px);

        left: 50%;

        transform: translateX(-50%);

        width: max-content;

        max-width: calc(100% - 32px);

        padding: 10px 16px;

        font-size: 12px;

        z-index: 1100;

    }

</style>
<style
    id="yapita-map-search-css"
    data-module="home"
    data-component="map-search"
>

    .yapita-map-search {

        display: flex;

        align-items: center;

        justify-content: center;

        align-self: center;

        min-height: 44px;

        padding: 3px;

        background-color: var(--yapita-color-white);

        border-radius: var(--yapita-radius-pill);

        box-shadow: var(--yapita-shadow-floating);

        pointer-events: auto;

    }

    .yapita-map-search[hidden] {

        display: none;

    }

    .yapita-map-search__apply {

        display: flex;

        align-items: center;

        gap: 8px;

        min-height: 38px;

        padding: 8px 15px;

        background: transparent;

        color: var(--yapita-color-primary);

        border: 0;

        font-size: 13px;

        font-weight: 600;

    }

    .yapita-map-search__dismiss {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 38px;

        height: 38px;

        background-color: var(--yapita-color-background);

        color: var(--yapita-color-muted);

        border: 0;

        border-radius: 50%;

    }

</style>
<style
    id="yapita-business-aside-css"
    data-module="business"
    data-component="aside"
>

    /* ==========================================
       CONTENEDOR COMPARTIDO
    ========================================== */

    .business-map-aside {

        position: fixed;

        left: 12px;

        right: 12px;

        bottom: calc(
            var(--yapita-safe-bottom)
            + var(--yapita-explore-dock-space, 160px)
        );

        display: flex;

        flex-direction: column;

        width: auto;

        max-width: 560px;

        max-height: min(
            65vh,
            calc(
                var(--yapita-screen-height, 100vh)
                - var(--yapita-safe-top)
                - var(--yapita-safe-bottom)
                - var(--yapita-explore-dock-space, 160px)
                - 24px
            )
        );

        margin-inline: auto;

        padding: 0;

        background-color: var(--yapita-color-white);

        border-radius: var(--yapita-radius-xl);

        border: 1px solid var(--yapita-color-border);

        box-shadow: var(--yapita-shadow-dropdown);

        overflow: hidden;

        visibility: hidden;

        opacity: 0;

        pointer-events: none;

        transform: translateY(20px);

        z-index: var(--yapita-z-aside, 300);

        transition:
            opacity .2s ease,
            transform .2s ease,
            visibility .2s ease;

    }


    /* ==========================================
       ESTADO ABIERTO
    ========================================== */

    .business-map-aside.business-map-aside--open {

        visibility: visible;

        opacity: 1;

        pointer-events: auto;

        transform: translateY(0);

    }


    /* ==========================================
       CONTENIDO CON SCROLL
    ========================================== */

    .business-map-aside__content {

        flex: 1;

        min-height: 0;

        width: 100%;

        overflow-x: hidden;

        overflow-y: auto;

        overscroll-behavior: contain;

        -webkit-overflow-scrolling: touch;

    }


    /* ==========================================
       BOTÓN CERRAR
    ========================================== */

    .business-map-aside__close {

        position: absolute;

        top: 10px;

        right: 10px;

        display: flex;

        align-items: center;

        justify-content: center;

        width: 40px;

        height: 40px;

        padding: 0;

        background-color: #FFFFFF;

        color: var(--yapita-color-text);

        border: 0;

        border-radius: 50%;

        box-shadow: var(--yapita-shadow-sm);

        font-size: 25px;

        line-height: 1;

        cursor: pointer;

        z-index: 10;

    }

    .business-map-aside [hidden] {

        display: none !important;

    }

    @media (prefers-reduced-motion: reduce) {

        .business-map-aside {

            transition: none;

        }

    }

</style>
<style
    id="yapita-business-group-css"
    data-module="business"
    data-component="group"
>

    .business-group {

        padding: 16px;

    }

    .business-group__header {

        padding-right: 42px;

        margin-bottom: 14px;

    }

    .business-group__title {

        margin: 0 0 4px;

        color: var(--yapita-color-text);

        font-size: 17px;

        font-weight: 600;

    }

    .business-group__subtitle {

        margin: 0;

        color: var(--yapita-color-muted);

        font-size: 12px;

    }

    .business-group__list {

        display: flex;

        flex-direction: column;

        gap: 10px;

    }


    /* TARJETAS */

    .business-group__card {

        display: flex;

        align-items: center;

        gap: 12px;

        width: 100%;

        min-height: 84px;

        padding: 10px;

        color: var(--yapita-color-text);

        background-color: var(--yapita-color-white);

        border: 1px solid var(--yapita-color-border);

        border-radius: var(--yapita-radius-md);

        text-align: left;

        cursor: pointer;

    }

    .business-group__card:hover {

        background-color: var(--yapita-color-primary-soft);

        border-color: var(--yapita-color-primary);

    }

    .business-group__card-image {

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 64px;

        height: 64px;

        overflow: hidden;

        background-color: var(--yapita-color-background);

        border-radius: var(--yapita-radius-md);

    }

    .business-group__card-image img {

        width: 100%;

        height: 100%;

        object-fit: cover;

    }

    .business-group__card-fallback {

        font-size: 28px;

    }

    .business-group__card-content {

        display: flex;

        flex-direction: column;

        flex: 1;

        min-width: 0;

        gap: 3px;

    }

    .business-group__card-category {

        color: var(--yapita-color-primary);

        font-size: 10px;

        font-weight: 600;

    }

    .business-group__card-title {

        margin: 0;

        font-size: 14px;

        font-weight: 600;

    }

    .business-group__card-address {

        margin: 0;

        color: var(--yapita-color-muted);

        font-size: 11px;

        overflow-wrap: anywhere;

    }

    .business-group__card-rating {

        color: #A56800;

        font-size: 11px;

    }

    .business-group__card-arrow {

        flex-shrink: 0;

        color: var(--yapita-color-primary);

        font-size: 25px;

    }

</style>
<style
    id="yapita-business-detail-css"
    data-module="business"
    data-component="detail"
>

    .business-detail {

        width: 100%;

        background-color: var(--yapita-color-white);

    }


    /* IMAGEN PRINCIPAL */

    .business-detail__hero {

        position: relative;

        width: 100%;

        height: clamp(140px, 23vh, 220px);

        overflow: hidden;

        background-color: var(--yapita-color-background);

    }

    .business-detail__hero-image {

        display: block;

        width: 100%;

        height: 100%;

        object-fit: cover;

    }

    .business-detail__hero-fallback {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 100%;

        height: 100%;

        color: var(--yapita-color-primary);

        font-size: 42px;

    }


    /* CONTENIDO */

    .business-detail__body {

        display: flex;

        flex-direction: column;

        gap: 16px;

        padding: 16px;

    }

    .business-detail__header {

        display: flex;

        flex-direction: column;

        gap: 4px;

    }

    .business-detail__category {

        color: var(--yapita-color-primary);

        font-size: 12px;

        font-weight: 600;

    }

    .business-detail__title {

        margin: 0;

        font-size: 22px;

        font-weight: 700;

    }

    .business-detail__rating {

        margin: 0;

        color: #A56800;

        font-size: 12px;

    }


    /* CONTACTOS */

    .business-detail__contacts {

        display: flex;

        flex-wrap: wrap;

        gap: 8px;

    }

    .business-detail__contact-item {

        display: flex;

        flex: 1 1 64px;

        flex-direction: column;

        align-items: center;

        justify-content: center;

        gap: 6px;

        padding: 10px;

        color: var(--yapita-color-primary);

        text-decoration: none;

        background-color: var(--yapita-color-primary-soft);

        border-radius: var(--yapita-radius-md);

    }

    .business-detail__contact-icon {

        font-size: 20px;

    }

    .business-detail__contact-label {

        font-size: 10px;

        font-weight: 500;

    }

    .business-detail__contact-item--whatsapp {

        background-color: #E6F8EC;

        color: #198754;

    }


    /* TARJETAS DE INFORMACIÓN */

    .business-detail__card,

    .business-detail__location,

    .business-detail__shop,

    .business-detail__community-card {

        padding: 14px;

        background-color: var(--yapita-color-background);

        border-radius: var(--yapita-radius-md);

    }

    .business-detail__card,

    .business-detail__location-info,

    .business-detail__shop-header {

        display: flex;

        align-items: flex-start;

        gap: 10px;

    }

    .business-detail__card-icon,

    .business-detail__location-icon,

    .business-detail__shop-icon {

        flex-shrink: 0;

        color: var(--yapita-color-primary);

        font-size: 20px;

    }

    .business-detail__card h3,

    .business-detail__location h3,

    .business-detail__shop-title,

    .business-detail__community-title {

        margin: 0 0 5px;

        font-size: 14px;

        font-weight: 600;

    }

    .business-detail__card p,

    .business-detail__location p,

    .business-detail__shop-description {

        margin: 0;

        color: var(--yapita-color-muted);

        font-size: 12px;

    }


    /* BOTONES PRINCIPALES */

    .business-detail__map-button,

    .business-detail__shop-button {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        width: 100%;

        min-height: 42px;

        margin-top: 12px;

        padding: 10px;

        background-color: var(--yapita-color-primary);

        color: var(--yapita-color-white);

        border: 0;

        border-radius: var(--yapita-radius-md);

        text-decoration: none;

        font-size: 13px;

        font-weight: 600;

    }


    /* PESTAÑAS */

    .business-detail__tabs {

        display: flex;

        gap: 6px;

        overflow-x: auto;

    }

    .business-detail__tab {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        flex-shrink: 0;

        padding: 10px 14px;

        background-color: var(--yapita-color-background);

        color: var(--yapita-color-text);

        border: 0;

        border-radius: var(--yapita-radius-md);

        font-size: 12px;

        white-space: nowrap;

    }

    .business-detail__tab--active {

        background-color: var(--yapita-color-primary);

        color: var(--yapita-color-white);

    }


    /* PANELES */

    .business-detail__panel {

        display: none;

    }

    .business-detail__panel--active {

        display: flex;

        flex-direction: column;

        gap: 12px;

    }


    /* HORARIOS */

    .business-detail__schedules {

        display: flex;

        flex-direction: column;

        gap: 6px;

    }

    .business-detail__schedule {

        display: flex;

        justify-content: space-between;

        gap: 10px;

        padding: 9px 12px;

        background-color: var(--yapita-color-background);

        border-radius: 8px;

        font-size: 12px;

    }


    /* COMUNIDAD */

    .business-detail__community {

        display: flex;

        justify-content: space-around;

        gap: 10px;

    }

    .business-detail__community-item {

        display: flex;

        flex-direction: column;

        align-items: center;

        gap: 5px;

        font-size: 12px;

    }


    /* BADGE DE RUTA */

    .business-detail__route-badge {

        position: absolute;

        left: 10px;

        right: 58px;

        bottom: 10px;

        display: flex;

        align-items: center;

        gap: 8px;

        padding: 8px;

        background-color: #FFFFFF;

        color: var(--yapita-color-text);

        border-radius: 10px;

        font-size: 11px;

    }

    .business-detail__route-badge-text {

        display: flex;

        flex-direction: column;

        flex: 1;

        min-width: 0;

    }

</style>
