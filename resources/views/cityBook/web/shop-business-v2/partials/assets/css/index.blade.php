@include('partials.custom.yapitas.index-css-task-yapita')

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
       NAVIGATION
    ========================================== */

    .yapita-navigation {

        --yapita-nav-count: 4;

        display: grid;

        grid-template-columns:
            repeat(
                var(--yapita-nav-count),
                minmax(0, 1fr)
            );

        gap: 4px;

        width: 100%;

        padding: 5px;

        background-color: var(--yapita-color-white);

        border: 1px solid var(--yapita-color-border);

        border-radius: var(--yapita-radius-xl);

        box-shadow: var(--yapita-shadow-floating);

        pointer-events: auto;

    }

    /* ==========================================
       NAVIGATION ITEM
    ========================================== */

    .yapita-navigation__item {

        display: flex;

        flex-direction: column;

        align-items: center;

        justify-content: center;

        gap: 3px;

        min-width: 0;

        min-height: 54px;

        padding: 6px 3px;

        background-color: var(--yapita-item-soft);

        color: var(--yapita-item-color);

        border: 1px solid transparent;

        border-radius: var(--yapita-radius-lg);

        cursor: pointer;

        touch-action: manipulation;

        transition:
            transform var(--yapita-transition),
            border-color var(--yapita-transition),
            background-color var(--yapita-transition);

    }

    /* ==========================================
       ACTIVE STATE
    ========================================== */

    .yapita-navigation__item.is-active {

        border-color: var(--yapita-item-color);

        box-shadow:
            inset 0 0 0 1px
            var(--yapita-item-color);

    }

    .yapita-navigation__item:active {

        transform: scale(.96);

    }

    .yapita-navigation__item:focus-visible {

        outline: 2px solid var(--yapita-item-color);

        outline-offset: 2px;

    }

    /* ==========================================
       ICON
    ========================================== */

    .yapita-navigation__icon {

        display: block;

        font-size: 22px;

        line-height: 1;

    }

    /* ==========================================
       LABEL
    ========================================== */

    .yapita-navigation__label {

        max-width: 100%;

        font-size: 12px;

        font-weight: 600;

        line-height: 1.2;

        text-align: center;

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;

    }

    /* ==========================================
       SMALL MOBILE
    ========================================== */

    @media (max-width: 359.98px) {

        .yapita-navigation {

            gap: 3px;

            padding: 4px;

        }

        .yapita-navigation__item {

            min-height: 49px;

            padding: 5px 2px;

            gap: 3px;

        }

        .yapita-navigation__icon {

            font-size: 20px;

        }

        .yapita-navigation__label {

            font-size: 11px;

        }

    }

    /* ==========================================
       DESKTOP
    ========================================== */

    @media (min-width: 768px) {

        .yapita-navigation__item {

            min-height: 58px;

        }

        .yapita-navigation__icon {

            font-size: 24px;

        }

        .yapita-navigation__label {

            font-size: 13px;

        }

    }

    @media (prefers-reduced-motion: reduce) {

        .yapita-navigation__item {

            transition: none;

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

    /* ==========================================
     ASIDE DINÁMICO
  ========================================== */

    .yapita-explore-aside.offcanvas-bottom {

        --yapita-aside-height: 72dvh;

        --bs-offcanvas-height: min(

            var(--yapita-aside-height),

            max(
                0px,
                calc(
                    var(--yapita-screen-height, 100dvh)
                    - var(--yapita-explore-dock-space, 160px)
                    - var(--yapita-safe-top, 0px)
                    - var(--yapita-safe-bottom, 0px)
                    - 24px
                )
            )
        );

        bottom: calc(
            var(--yapita-safe-bottom, 0px)
            + var(--yapita-explore-dock-space, 160px)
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
       HEADER
    ========================================== */

    .yapita-explore-aside__header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-shrink: 0;

        gap: 12px;

        padding: 12px 16px;

        border-bottom: 1px solid var(--yapita-color-border);

    }

    .yapita-explore-aside__heading {

        display: flex;

        align-items: center;

        flex: 1;

        gap: 10px;

        min-width: 0;

    }

    .yapita-explore-aside__icon {

        flex-shrink: 0;

        color: var(--yapita-mode-color);

        font-size: 24px;

    }

    .yapita-explore-aside__title {

        min-width: 0;

        margin: 0;

        color: var(--yapita-color-text);

        font-size: 16px;

        font-weight: 600;

        line-height: 1.35;

        overflow-wrap: anywhere;

    }

    /* ==========================================
       HEADER ACTIONS
    ========================================== */

    .yapita-explore-aside__header-actions {

        display: flex;

        align-items: center;

        justify-content: flex-end;

        flex-shrink: 0;

        gap: 8px;

    }

    /* ==========================================
       FILTERS SHORTCUT
    ========================================== */

    .yapita-explore-aside__filters-trigger {

        position: relative;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 44px;

        height: 44px;

        padding: 0;

        background-color: var(--yapita-mode-soft);

        color: var(--yapita-mode-color);

        border: 1px solid transparent;

        border-radius: 50%;

        font-size: 22px;

        line-height: 1;

        cursor: pointer;

        transition:
            transform .2s ease,
            background-color .2s ease,
            border-color .2s ease;

    }

    .yapita-explore-aside__filters-trigger:hover {

        border-color: var(--yapita-mode-color);

    }

    .yapita-explore-aside__filters-trigger:active {

        transform: scale(.94);

    }

    /* ==========================================
       ACTIVE FILTERS
    ========================================== */

    .yapita-explore-aside__filters-trigger--active {

        border-color: var(--yapita-mode-color);

    }

    /* ==========================================
       FILTERS COUNT
    ========================================== */

    .yapita-explore-aside__filters-count {

        position: absolute;

        top: -4px;

        right: -4px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-width: 20px;

        height: 20px;

        padding: 0 4px;

        background-color: #FFD600;

        color: #172044;

        border: 2px solid var(--yapita-color-white);

        border-radius: 20px;

        font-size: 10px;

        font-weight: 700;

        line-height: 1;

        pointer-events: none;

    }

    /* ==========================================
       CLOSE BUTTON
    ========================================== */

    .yapita-explore-aside__close {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 44px;

        height: 44px;

        padding: 0;

        color: var(--yapita-color-text);

        background-color: var(--yapita-color-background);

        border: 0;

        border-radius: 50%;

        font-size: 18px;

        cursor: pointer;

        transition: transform .2s ease;

    }

    .yapita-explore-aside__close:active {

        transform: scale(.94);

    }

    /* ==========================================
       ACCESSIBILITY
    ========================================== */

    .yapita-explore-aside__close:focus-visible,

    .yapita-explore-aside__filters-trigger:focus-visible {

        outline: 2px solid var(--yapita-mode-color);

        outline-offset: 3px;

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
       DYNAMIC ACTIONS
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

        flex-shrink: 0;

        font-size: 20px;

    }

    .yapita-explore-aside__action-label {

        flex: 1;

        font-size: 14px;

        font-weight: 500;

    }

    /* ==========================================
       FILTERS FORM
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
       FOOTER
    ========================================== */

    .yapita-explore-aside__footer {

        display: flex;

        flex-shrink: 0;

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

        cursor: pointer;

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

    /* ==========================================
       HIDDEN ELEMENTS
    ========================================== */

    .yapita-explore-aside [hidden] {

        display: none !important;

    }

    /* ==========================================
       MOBILE RESPONSIVE
    ========================================== */

    @media (max-width: 575.98px) {

        .yapita-explore-aside__header {

            gap: 8px;

            padding: 10px 12px;

        }

        .yapita-explore-aside__heading {

            gap: 8px;

        }

        .yapita-explore-aside__title {

            font-size: 14px;

        }

        .yapita-explore-aside__icon {

            font-size: 22px;

        }

        .yapita-explore-aside__header-actions {

            gap: 6px;

        }

        .yapita-explore-aside__filters-trigger {

            font-size: 20px;

        }

    }

    /* ==========================================
       REDUCED MOTION
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .yapita-explore-aside__filters-trigger,

        .yapita-explore-aside__close {

            transition: none;

        }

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
<style
    id="yapita-shop-filters-css"
    data-module="shop"
    data-component="filters"
>

    /* ==========================================
       COMPONENTE PRINCIPAL
    ========================================== */

    .yapita-shop-filters {

        --ysf-primary: #C21867;
        --ysf-soft: #FCE0EB;
        --ysf-border: #F3A7C9;
        --ysf-text: #25283C;
        --ysf-muted: #717689;

        --bs-offcanvas-height: 74dvh;
        --bs-offcanvas-zindex: 1060;

        border: 0 !important;
        border-radius: 26px 26px 0 0;

        background: #FFFFFF;

        color: var(--ysf-text);

        box-shadow: 0 -8px 35px rgba(0, 0, 0, .12);

    }

    .yapita-shop-filters [hidden] {

        display: none !important;

    }

    /* ==========================================
       HEADER
    ========================================== */

    .yapita-shop-filters__header {

        padding: 10px 18px 14px;

        border-bottom: 1px solid #ECEEF2;

    }

    .yapita-shop-filters__handle {

        width: 38px;
        height: 4px;

        margin: 0 auto 15px;

        border-radius: 10px;
        background: #D8DBE2;

    }

    .yapita-shop-filters__heading {

        display: flex;
        align-items: center;
        gap: 12px;

    }

    .yapita-shop-filters__heading-icon {

        width: 44px;
        height: 44px;

        display: grid;
        place-items: center;

        border-radius: 14px;

        background: var(--ysf-soft);
        color: var(--ysf-primary);

        font-size: 22px;

    }

    .yapita-shop-filters__title {

        flex: 1;

        margin: 0;

        font-size: 19px;
        font-weight: 700;

    }

    .yapita-shop-filters__close {

        width: 38px;
        height: 38px;

        border: 0;
        border-radius: 50%;

        background: #F3F4F6;
        color: var(--ysf-muted);

    }

    .yapita-shop-filters__description {

        margin: 10px 0 0;

        font-size: 13px;
        color: var(--ysf-muted);

    }

    /* ==========================================
       BODY
    ========================================== */

    .yapita-shop-filters__form {

        flex: 1;
        min-height: 0;

        display: flex;
        flex-direction: column;

    }

    .yapita-shop-filters__body {

        flex: 1;
        min-height: 0;

        padding: 18px;

        overflow-y: auto;

        overscroll-behavior: contain;

    }

    .yapita-shop-filters__section {

        padding-bottom: 20px;
        margin-bottom: 18px;

        border-bottom: 1px solid #ECEEF2;

    }

    .yapita-shop-filters__section-title {

        display: flex;
        align-items: center;
        gap: 8px;

        font-size: 14px;
        font-weight: 700;

        margin: 0 0 12px;

    }

    .yapita-shop-filters__section-title i {

        color: var(--ysf-primary);

    }

    .yapita-shop-filters__field-header {

        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;

        margin-bottom: 12px;

    }

    .yapita-shop-filters__field-header
    .yapita-shop-filters__section-title {

        margin: 0;

    }

    .yapita-shop-filters__count {

        background: var(--ysf-soft);
        color: var(--ysf-primary);

        padding: 4px 9px;
        border-radius: 20px;

        font-size: 11px;
        font-weight: 600;

    }

    /* ==========================================
       TIPOS DE NEGOCIOS
    ========================================== */

    .yapita-shop-filters__types {

        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;

    }

    /* ==========================================
       OPCIONES
    ========================================== */

    .yapita-shop-filters__option {

        position: relative;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        gap: 8px;

        min-height: 85px;
        padding: 10px 6px;

        background: #FFFFFF;

        border: 1px solid #E2E5EB;
        border-radius: 15px;

        color: var(--ysf-text);

        text-align: center;

        transition: background .2s, border-color .2s;

    }

    .yapita-shop-filters__option-icon {

        font-size: 25px;
        color: var(--ysf-primary);

    }

    .yapita-shop-filters__option-label {

        font-size: 11px;
        font-weight: 600;
        line-height: 1.3;

        overflow-wrap: anywhere;

    }

    .yapita-shop-filters__option-check {

        position: absolute;

        top: 6px;
        right: 6px;

        color: var(--ysf-primary);

        opacity: 0;

    }

    .yapita-shop-filters__option--active {

        background: var(--ysf-soft);
        border-color: var(--ysf-primary);

        color: var(--ysf-primary);

    }

    .yapita-shop-filters__option--active
    .yapita-shop-filters__option-check {

        opacity: 1;

    }

    /* ==========================================
       CAROUSEL NATIVO
    ========================================== */

    .yapita-shop-filters__carousel {

        display: flex;
        gap: 8px;

        overflow-x: auto;

        padding: 2px 1px 8px;

        scroll-snap-type: x proximity;

        scrollbar-width: thin;

    }

    .yapita-shop-filters__carousel
    .yapita-shop-filters__option {

        flex: 0 0 94px;

        min-height: 92px;

        scroll-snap-align: start;

    }

    /* ==========================================
       SWITCH
    ========================================== */

    .yapita-shop-filters__switch {

        display: flex;
        align-items: center;
        gap: 12px;

    }

    .yapita-shop-filters__switch-icon {

        color: var(--ysf-primary);
        font-size: 24px;

    }

    .yapita-shop-filters__switch-content {

        flex: 1;

    }

    .yapita-shop-filters__switch-label {

        display: block;
        font-size: 14px;
        font-weight: 600;

    }

    .yapita-shop-filters__field-description {

        display: block;

        margin: 4px 0 0;

        color: var(--ysf-muted);
        font-size: 12px;

    }

    .yapita-shop-filters__switch
    .form-check-input:checked {

        background-color: var(--ysf-primary);
        border-color: var(--ysf-primary);

    }

    /* ==========================================
       RANGE
    ========================================== */

    .yapita-shop-filters__range-value {

        color: var(--ysf-primary);

        font-size: 13px;
        font-weight: 700;

    }

    .yapita-shop-filters__range {

        margin: 16px 0 4px;

    }

    .yapita-shop-filters__range::-webkit-slider-thumb {

        background: var(--ysf-primary);

    }

    .yapita-shop-filters__range::-moz-range-thumb {

        background: var(--ysf-primary);

    }

    .yapita-shop-filters__marks {

        position: relative;

        height: 24px;

        margin: 0 10px;

        font-size: 10px;
        color: var(--ysf-muted);

    }

    .yapita-shop-filters__mark {

        position: absolute;

        transform: translateX(-50%);

        white-space: nowrap;

    }

    .yapita-shop-filters__empty {

        font-size: 12px;
        color: var(--ysf-muted);

    }

    /* ==========================================
       FOOTER
    ========================================== */

    .yapita-shop-filters__footer {

        display: grid;
        grid-template-columns: 1fr 1.7fr;
        gap: 10px;

        padding: 12px 18px;
        padding-bottom: max(14px, env(safe-area-inset-bottom));

        border-top: 1px solid #ECEEF2;

        background: #FFFFFF;

    }

    .yapita-shop-filters__button {

        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        min-height: 46px;

        border: 0;
        border-radius: 14px;

        font-size: 13px;
        font-weight: 700;

    }

    .yapita-shop-filters__button--primary {

        background: var(--ysf-primary);
        color: #FFFFFF;

    }

    .yapita-shop-filters__button--secondary {

        background: #F3F4F6;
        color: var(--ysf-text);

    }

    /* ==========================================
       DESKTOP
    ========================================== */

    @media (min-width: 768px) {

        .yapita-shop-filters {

            left: auto;
            right: 20px;

            width: 420px;
            max-width: calc(100vw - 40px);

            --bs-offcanvas-height: min(76dvh, 700px);

        }

    }

</style>
<style
    id="yapita-explore-filters-cards-css"
    data-module="home"
    data-component="explore-filters-cards"
>

    /* ==========================================
       GRUPO DE FILTROS
    ========================================== */

    .yapita-explore-aside__field-group--cards {

        padding-bottom: 16px;

        border-bottom: 1px solid #ECEEF2;

    }

    .yapita-explore-aside__field-group--cards[hidden] {

        display: none !important;

    }

    /* ==========================================
       HEADER
    ========================================== */

    .yapita-explore-aside__cards-header {

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 8px;

        margin-bottom: 12px;

    }

    .yapita-explore-aside__cards-title {

        display: flex;
        align-items: center;

        gap: 8px;

        margin: 0;

        font-size: 14px;
        font-weight: 700;

    }

    .yapita-explore-aside__cards-title i {

        color: var(--yapita-mode-color, #4354E9);

        font-size: 17px;

    }

    .yapita-explore-aside__cards-count {

        padding: 4px 9px;

        border-radius: 20px;

        background: var(--yapita-mode-soft, #EEF0FF);

        color: var(--yapita-mode-color, #4354E9);

        font-size: 11px;
        font-weight: 700;

    }

    /* ==========================================
       LAYOUT GRID
    ========================================== */

    .yapita-explore-aside__cards--grid {

        display: grid;

        grid-template-columns: repeat(3, minmax(0, 1fr));

        gap: 8px;

    }

    /* ==========================================
       LAYOUT CAROUSEL
    ========================================== */

    .yapita-explore-aside__cards--carousel {

        display: flex;

        gap: 8px;

        padding: 2px 1px 7px;

        overflow-x: auto;

        scroll-snap-type: x proximity;

        scrollbar-width: thin;

    }

    /* ==========================================
       CARD
    ========================================== */

    .yapita-explore-aside__card {

        position: relative;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        gap: 7px;

        min-height: 86px;

        padding: 12px 7px;

        border: 1px solid #E2E5EB;

        border-radius: 14px;

        background: #FFFFFF;

        color: #343849;

        transition:
            background .18s,
            border-color .18s,
            color .18s;

    }

    .yapita-explore-aside__cards--carousel
    .yapita-explore-aside__card {

        flex: 0 0 94px;

        min-height: 92px;

        scroll-snap-align: start;

    }

    .yapita-explore-aside__card-icon {

        font-size: 24px;

        color: var(--yapita-mode-color, #4354E9);

    }

    .yapita-explore-aside__card-label {

        font-size: 11px;
        font-weight: 600;

        text-align: center;

        line-height: 1.3;

        overflow-wrap: anywhere;

    }

    /* ==========================================
       CHECK DE SELECCIÓN
    ========================================== */

    .yapita-explore-aside__card-check {

        position: absolute;

        top: 6px;
        right: 6px;

        font-size: 13px;

        color: var(--yapita-mode-color, #4354E9);

        opacity: 0;

    }

    /* ==========================================
       ESTADO ACTIVO
    ========================================== */

    .yapita-explore-aside__card--active {

        background: var(--yapita-mode-soft, #EEF0FF);

        border-color: var(--yapita-mode-color, #4354E9);

        color: var(--yapita-mode-color, #4354E9);

    }

    .yapita-explore-aside__card--active
    .yapita-explore-aside__card-check {

        opacity: 1;

    }

    .yapita-explore-aside__card:focus-visible {

        outline: 2px solid var(--yapita-mode-color, #4354E9);

        outline-offset: 2px;

    }

    /* ==========================================
       DESCRIPCIÓN
    ========================================== */

    .yapita-explore-aside__field-description {

        display: block;

        margin-top: 5px;

        font-size: 12px;

        color: #717689;

    }

</style>
<style>
    @media (max-width: 575.98px) {

        .yapita-map-search {
            bottom: 143px !important;

        }


    }
</style>

<style
    id="yapita-paginated-discovery-css"
    data-module="home"
    data-component="paginated-discovery"
>

    /* ======================================
       SCROLL ASIDE
    ======================================= */

    #yapita-explore-aside-body {

        flex: 1 1 auto;

        min-height: 0;

        overflow-y: auto;

        overscroll-behavior-y: contain;

    }

    /* ======================================
       RESULTADOS
    ======================================= */

    .yapita-discovery-results {

        display: flex;

        flex-direction: column;

        gap: 14px;

        padding-bottom: 15px;

    }

    .yapita-discovery-results__count {

        padding: 12px 14px;

        border-radius: 12px;

        color: var(--yapita-mode-color, #234BCC);

        background: var(--yapita-mode-soft, #E2EBFC);

        font-size: 14px;

        font-weight: 700;

    }

    .yapita-discovery-results__list {

        display: grid;

        grid-template-columns:

            repeat(auto-fill, minmax(min(100%, 240px), 1fr));

        gap: 14px;

    }

    .yapita-discovery-results__status {

        display: flex;

        flex-wrap: wrap;

        align-items: center;

        justify-content: center;

        gap: 8px;

        padding: 14px;

        text-align: center;

        color: #64748b;

        font-size: 13px;

    }

    /* ======================================
       TARJETA
    ======================================= */

    .yapita-discovery-card {

        display: flex;

        flex-direction: column;

        width: 100%;

        padding: 0;

        overflow: hidden;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        border-radius: 16px;

        text-align: left;

        font: inherit;

        cursor: pointer;

        transition: border-color .2s, box-shadow .2s;

    }

    .yapita-discovery-card--selected,

    .yapita-discovery-card:hover {

        border-color: var(--yapita-mode-color, #234BCC);

        box-shadow: 0 4px 15px rgba(0, 0, 0, .08);

    }

    .yapita-discovery-card:focus-visible {

        outline: 2px solid var(--yapita-mode-color, #234BCC);

        outline-offset: 2px;

    }

    .yapita-discovery-card:disabled {

        opacity: .7;

        cursor: default;

    }

    .yapita-discovery-card__image {

        width: 100%;

        aspect-ratio: 16 / 9;

        object-fit: cover;

        background: #f1f5f9;

    }

    .yapita-discovery-card__content {

        display: flex;

        flex: 1;

        flex-direction: column;

        gap: 8px;

        padding: 14px;

    }

    .yapita-discovery-card__title {

        font-size: 16px;

        font-weight: 700;

        line-height: 1.4;

        color: #182033;

        margin: 0;

    }

    .yapita-discovery-card__description {

        font-size: 13px;

        line-height: 1.5;

        color: #64748b;

        margin: 0;

        display: -webkit-box;

        -webkit-line-clamp: 3;

        -webkit-box-orient: vertical;

        overflow: hidden;

    }

    .yapita-discovery-card__footer {

        display: flex;

        align-items: center;

        gap: 7px;

        margin-top: auto;

        padding-top: 8px;

        color: var(--yapita-mode-color, #234BCC);

        font-size: 13px;

        font-weight: 700;

    }

    /* ======================================
       MARKERS
    ======================================= */

    .yapita-discovery-marker-wrapper {

        background: transparent;

        border: none;

    }

    .yapita-discovery-marker {

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        width: 40px;

        height: 40px;

        border-radius: 50%;

        color: #ffffff;

        border: 3px solid #ffffff;

        box-shadow: 0 4px 12px rgba(0, 0, 0, .25);

    }

    .yapita-discovery-marker::after {

        position: absolute;

        content: '';

        bottom: -7px;

        left: 50%;

        transform: translateX(-50%);

        border-left: 7px solid transparent;

        border-right: 7px solid transparent;

        border-top: 9px solid #ffffff;

    }

    .yapita-discovery-marker i {

        font-size: 21px;

    }

    /* DÓNDE IR */

    .yapita-discovery-marker--routes {

        background: #234BCC;

    }

    /* QUÉ HACER */

    .yapita-discovery-marker--events {

        background: #E5A000;

    }

    /* MARKER SELECCIONADO */

    .yapita-discovery-marker--selected {

        background: #FFD400;

        color: #234BCC;

        outline: 2px solid #234BCC;

    }

    /* ======================================
       RESPONSIVE
    ======================================= */

    @media (max-width: 575.98px) {

        .yapita-discovery-results__list {

            grid-template-columns: 1fr;

        }

    }

</style>
<style>
    .yapita-map-search {
        bottom: 143px !important;
    }
</style>
<style
    id="yapita-discovery-event-card-css"
    data-module="home"
    data-component="discovery-event-card"
>

    /* ==========================================
       CONTENEDOR DE IMAGEN
    ========================================== */

    .yapita-discovery-card__media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        background-color: #F4F5F8;
    }

    .yapita-discovery-card__media
    .yapita-discovery-card__image {

        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;

    }

    .yapita-discovery-card__placeholder {

        position: absolute;
        inset: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        background-color: var(
            --yapita-mode-soft,
            #FFF2D1
        );

        color: var(
            --yapita-mode-color,
            #A56800
        );

        font-size: 36px;

    }

    /* ==========================================
       PRECIO
    ========================================== */

    .yapita-discovery-card__price {

        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;

        padding: 6px 10px;

        border-radius: 30px;

        font-size: 12px;
        font-weight: 700;

        box-shadow: 0 2px 8px rgba(0, 0, 0, .12);

    }

    .yapita-discovery-card__price--free {

        background-color: #E5F7EB;
        color: #167D39;

    }

    .yapita-discovery-card__price--paid {

        background-color: #FFF2D1;
        color: #925B00;

    }

    .yapita-discovery-card__price--unknown {

        background-color: #F1F3F6;
        color: #667085;

    }

    /* ==========================================
       INFORMACIÓN DEL EVENTO
    ========================================== */

    .yapita-discovery-card__metadata {

        padding: 10px 0;

    }

    .yapita-discovery-card__schedule {

        display: flex;
        flex-direction: column;
        gap: 7px;

    }

    .yapita-discovery-card__meta-item {

        display: flex;
        align-items: flex-start;
        gap: 8px;

        color: #5D6475;

        font-size: 12px;
        font-weight: 500;
        line-height: 1.5;

        text-align: left;

    }

    .yapita-discovery-card__meta-item i {

        flex-shrink: 0;

        color: #A56800;

        font-size: 15px;

    }

    /* ==========================================
       RESPONSIVE
    ========================================== */

    @media (max-width: 576px) {

        .yapita-discovery-card__price {

            top: 8px;
            right: 8px;

            padding: 5px 9px;

            font-size: 11px;

        }

        .yapita-discovery-card__meta-item {

            font-size: 12px;

        }

    }

</style>
<style
    id="yapita-events-filters-css"
    data-module="home"
    data-component="events-filters"
>

    /* ==========================================
       CONTENEDOR GENERAL
    ========================================== */

    #yapita-filters-fields[data-mode="events"] {

        display: grid;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        align-content: start;

        gap: 12px;

    }

    #yapita-filters-fields[data-mode="events"] > * {

        grid-column: 1 / -1;

        min-width: 0;

    }

    /* ==========================================
       PRECIO - DOS COLUMNAS
    ========================================== */

    #yapita-filters-fields[data-mode="events"]
    [data-card-field="priceType"] {

        display: grid;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 8px;

    }

    /* ==========================================
       FECHA - TRES COLUMNAS
    ========================================== */

    #yapita-filters-fields[data-mode="events"]
    [data-card-field="date"] {

        display: grid;

        grid-template-columns: repeat(3, minmax(0, 1fr));

        gap: 8px;

    }

    /* ==========================================
       CARDS COMPACTAS
    ========================================== */

    #yapita-filters-fields[data-mode="events"]
    .yapita-explore-aside__card {

        min-width: 0;

        min-height: 60px;

        padding: 8px;

        gap: 5px;

        border-radius: 12px;

    }

    #yapita-filters-fields[data-mode="events"]
    .yapita-explore-aside__card-icon {

        font-size: 22px;

    }

    #yapita-filters-fields[data-mode="events"]
    .yapita-explore-aside__card-label {

        font-size: 12px;

        line-height: 1.2;

    }

    /* ==========================================
       PRECIO HORIZONTAL
    ========================================== */

    [data-card-field="priceType"]
    .yapita-explore-aside__card {

        flex-direction: row;

        justify-content: center;

        align-items: center;

        min-height: 54px;

        padding: 10px 20px;

    }

    /* ==========================================
       CATEGORÍAS HORIZONTALES
    ========================================== */

    #yapita-filters-fields[data-mode="events"]
    [data-card-field="categoryIds"] {

        display: flex;

        flex-wrap: nowrap;

        gap: 8px;

        overflow-x: auto;

        overflow-y: hidden;

        scroll-snap-type: x proximity;

        padding-bottom: 5px;

    }

    [data-card-field="categoryIds"]
    .yapita-explore-aside__card {

        flex: 0 0 110px;

        scroll-snap-align: start;

    }

    /* ==========================================
       RANGO HORIZONTAL
    ========================================== */

    #yapita-filters-fields[data-mode="events"]
    [data-yapita-filter-group="dateFrom"],

    #yapita-filters-fields[data-mode="events"]
    [data-yapita-filter-group="dateTo"] {

        grid-column: span 1;

        min-width: 0;

    }

    #yapita-filters-fields[data-mode="events"]
    input[type="date"] {

        width: 100%;

        min-width: 0;

        font-size: 13px;

        padding: 9px 7px;

    }

    /* ==========================================
       ESTADO ACTIVO
    ========================================== */

    #yapita-filters-fields[data-mode="events"]
    .yapita-explore-aside__card--active {

        background-color: var(--yapita-mode-soft);

        border-color: var(--yapita-mode-color);

        color: var(--yapita-mode-color);

    }

    #yapita-filters-fields[data-mode="events"]
    [hidden] {

        display: none !important;

    }

</style>
<style id="yapita-events-filters-css" data-module="home" data-component="events-filters">
    #yapita-filters-fields[data-mode="events"] {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-content: start;
        gap: 12px;
    }

    #yapita-filters-fields[data-mode="events"] > * {
        grid-column: 1 / -1;
        min-width: 0;
    }

    #yapita-filters-fields[data-mode="events"] [data-card-field="priceType"] {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    #yapita-filters-fields[data-mode="events"] [data-card-field="date"] {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    #yapita-filters-fields[data-mode="events"] .yapita-explore-aside__card {
        position: relative;
        width: 100%;
        min-width: 0;
        min-height: 48px;
        padding: 8px 12px;
        gap: 4px;
        border-radius: 10px;
    }

    #yapita-filters-fields[data-mode="events"] [data-card-field="priceType"] .yapita-explore-aside__card {
        flex-direction: row;
        align-items: center;
        justify-content: center;
        min-height: 44px;
    }

    #yapita-filters-fields[data-mode="events"] .yapita-explore-aside__card-icon {
        font-size: 19px;
    }

    #yapita-filters-fields[data-mode="events"] .yapita-explore-aside__card-label {
        font-size: 12px;
        line-height: 1.25;
        white-space: normal;
    }

    #yapita-filters-fields[data-mode="events"] .yapita-explore-aside__card--active {
        background-color: var(--yapita-mode-soft, #FFF2D1);
        border-color: var(--yapita-mode-color, #A56800);
        color: var(--yapita-mode-color, #A56800);
    }

    #yapita-filters-fields[data-mode="events"] [data-value="FREE"] .yapita-explore-aside__card-icon {
        color: #198754;
    }

    #yapita-filters-fields[data-mode="events"] [data-card-field="categoryIds"] {
        display: flex;
        flex-wrap: nowrap;
        gap: 8px;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-snap-type: x proximity;
        padding-bottom: 5px;
    }

    #yapita-filters-fields[data-mode="events"] [data-card-field="categoryIds"] .yapita-explore-aside__card {
        flex: 0 0 110px;
        scroll-snap-align: start;
    }

    #yapita-filters-fields[data-mode="events"] [data-yapita-filter-group="dateFrom"],
    #yapita-filters-fields[data-mode="events"] [data-yapita-filter-group="dateTo"] {
        grid-column: span 1;
        min-width: 0;
    }

    #yapita-filters-fields[data-mode="events"] input[type="date"] {
        width: 100%;
        min-width: 0;
        font-size: 13px;
        padding: 9px 7px;
    }

    #yapita-filters-fields[data-mode="events"] [hidden] {
        display: none !important;
    }
</style>
<style
    id="yapita-earn-discovery-css"
    data-module="home"
    data-component="earn-discovery"
>

    /* ==========================================
       RESULTS CONTAINER
    ========================================== */

    .yapita-earn-results {

        display: flex;

        flex-direction: column;

        gap: 12px;

        width: 100%;

        min-width: 0;

    }

    .yapita-earn-results__count {

        padding: 10px 12px;

        color: var(--yapita-mode-color);

        background: var(--yapita-mode-soft);

        border-radius: var(--yapita-radius-md);

        font-size: 13px;

        font-weight: 600;

    }

    /* ==========================================
       TASKS LIST
    ========================================== */

    .yapita-earn-results__list {

        display: grid;

        grid-template-columns: minmax(0, 1fr);

        gap: 12px;

        min-width: 0;

        width: 100%;

    }

    .yapita-earn-results__list .yapita-task {

        min-width: 0;

        width: 100%;

        margin: 0;

    }

    .yapita-earn-results__list .yapita-task--selected {

        outline: 2px solid var(--yapita-mode-color);

        outline-offset: -2px;

    }

    /* ==========================================
       COMPACT CARDS
    ========================================== */

    .yapita-earn-results .yapita-task__content {

        display: grid;

        grid-template-columns:

            68px minmax(0, 1fr) 32px;

        align-items: start;

        gap: 10px;

    }

    .yapita-earn-results .yapita-task__media {

        grid-column: 1;

        width: 68px;

        height: 80px;

        overflow: hidden;

        border-radius: 12px;

    }

    .yapita-earn-results .yapita-task__media img {

        display: block;

        width: 100%;

        height: 100%;

        object-fit: cover;

    }

    .yapita-earn-results .yapita-task__information {

        grid-column: 2;

        min-width: 0;

    }

    .yapita-earn-results .yapita-task__view-details {

        grid-column: 3;

        width: 32px;

        height: 32px;

    }

    .yapita-earn-results .yapita-task__title {

        font-size: 14px;

        font-weight: 700;

        line-height: 1.4;

    }

    .yapita-earn-results .yapita-task__description {

        font-size: 12px;

        line-height: 1.5;

        overflow-wrap: anywhere;

    }

    .yapita-earn-results .yapita-task__business {

        font-size: 12px;

    }

    .yapita-earn-results .yapita-task__frequency {

        font-size: 11px;

    }

    .yapita-earn-results .yapita-task__button {

        min-height: 40px;

        font-size: 13px;

    }

    /* ==========================================
       LOADING / EMPTY / ERRORS
    ========================================== */

    .yapita-earn-results__status {

        display: flex;

        flex-wrap: wrap;

        align-items: center;

        justify-content: center;

        gap: 8px;

        padding: 12px;

        font-size: 12px;

        color: var(--yapita-color-text);

        text-align: center;

    }

    .yapita-earn-results__status:empty {

        display: none;

    }

    .yapita-earn-results__retry {

        padding: 8px 14px;

        background: var(--yapita-mode-soft);

        color: var(--yapita-mode-color);

        border: 0;

        border-radius: 10px;

        font-size: 12px;

        font-weight: 600;

    }

    /* ==========================================
       MAP MARKERS
    ========================================== */

    .yapita-earn-marker-wrapper {

        background: transparent;

        border: 0;

    }

    .yapita-earn-marker {

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        width: 38px;

        height: 38px;

        background: #6241CC;

        color: #FFFFFF;

        border: 3px solid #FFFFFF;

        border-radius: 50%;

        box-shadow: 0 3px 10px rgba(0, 0, 0, .25);

    }

    .yapita-earn-marker i {

        font-size: 20px;

        line-height: 1;

    }

    .yapita-earn-marker__count {

        position: absolute;

        top: -7px;

        right: -7px;

        display: flex;

        align-items: center;

        justify-content: center;

        min-width: 21px;

        height: 21px;

        padding: 0 4px;

        background: #FFDA44;

        color: #533A00;

        border: 2px solid #FFFFFF;

        border-radius: 20px;

        font-size: 10px;

        font-weight: 700;

    }

    @media (min-width: 768px) {

        .yapita-earn-results__list {

            grid-template-columns:

                repeat(2, minmax(0, 1fr));

        }

    }

    @media (max-width: 359.98px) {

        .yapita-earn-results .yapita-task__content {

            grid-template-columns:

                52px minmax(0, 1fr) 28px;

            gap: 6px;

        }

        .yapita-earn-results .yapita-task__media {

            width: 52px;

            height: 64px;

        }

    }

</style>
<style id="tourism-information">
    /* ==========================================
   YAPITA ROUTE CARD
   ========================================== */

    .yapita-route-card {
        display: block;
        width: 100%;
        margin-top: 15px;
        margin-bottom: 15px;
        color: #252525;
    }

    /* TECHNICAL STATISTICS */

    .yapita-route-card__statistics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        padding: 12px 0 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .yapita-route-card__statistic {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        text-align: center;
        gap: 5px;
        min-width: 0;
    }

    .yapita-route-card__statistic i {
        font-size: 20px;
        line-height: 1;
        color: #262626;
    }

    .yapita-route-card__statistic-value {
        font-size: 16px;
        font-weight: 700;
        line-height: 1.4;
    }

    .yapita-route-card__statistic-label {
        font-size: 11px;
        color: #666;
        line-height: 1.4;
    }

    /* TOURISM INFORMATION */

    .yapita-route-card__heading {
        display: block;
        margin-top: 16px;
        margin-bottom: 12px;
        font-size: 14px;
        font-weight: 700;
        text-align: left;
    }

    .yapita-route-card__information {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .yapita-route-card__information-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        text-align: left;
    }

    .yapita-route-card__information-item i {
        font-size: 16px;
        width: 20px;
        flex-shrink: 0;
    }

    .yapita-route-card__label {
        flex: 1;
        color: #373737;
    }

    .yapita-route-card__value {
        font-weight: 500;
        text-align: right;
        max-width: 55%;
        overflow-wrap: anywhere;
    }

    /* BADGES */

    .yapita-route-card__badge {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .yapita-route-card__badge--unknown {
        background: #fff0e3;
        color: #a45420;
    }

    .yapita-route-card__badge--not_required,
    .yapita-route-card__badge--optional {
        background: #e8f6ee;
        color: #237a48;
    }

    .yapita-route-card__badge--recommended {
        background: #fff3d6;
        color: #986500;
    }

    .yapita-route-card__badge--required,
    .yapita-route-card__badge--closed,
    .yapita-route-card__badge--restricted {
        background: #fde8e8;
        color: #b42318;
    }

    /* EMPTY TOURISM INFORMATION */

    .yapita-route-card__empty {
        display: block;
        padding: 10px 12px;
        background: #f5f5f5;
        border-radius: 8px;
        color: #737373;
        font-size: 12px;
        text-align: left;
    }

    /* MOBILE */

    @media (max-width: 575.98px) {

        .yapita-route-card__statistic-value {
            font-size: 14px;
        }

        .yapita-route-card__statistic-label {
            font-size: 10px;
        }

        .yapita-route-card__information-item {
            font-size: 12px;
        }

    }
</style>
<style
    id="yapita-discovery-layout-css"
    data-module="home"
    data-component="discovery-layout"
>

    /* ==========================================
       COMMON SCROLL CONTAINER
    ========================================== */

    #yapita-explore-aside-body {

        flex: 1 1 auto;

        min-height: 0;

        overflow-y: auto;

        overflow-x: hidden;

        overscroll-behavior-y: contain;

        -webkit-overflow-scrolling: touch;

    }

    /* ==========================================
       COMMON RESULTS CONTAINER
    ========================================== */

    .yapita-discovery-results,
    .yapita-earn-results {

        display: flex;

        flex-direction: column;

        flex: 0 0 auto;

        width: 100%;

        min-width: 0;

        overflow: visible;

    }

    /* ==========================================
       STICKY RESULTS COUNT
    ========================================== */

    .yapita-discovery-results__count,
    .yapita-earn-results__count {

        position: sticky;

        top: 0;

        z-index: 10;

        flex-shrink: 0;

        width: 100%;

        padding: 12px 14px;

        border-radius: 12px;

        background-color:
            var(--yapita-mode-soft, #E2EBFC);

        color:
            var(--yapita-mode-color, #234BCC);

        font-size: 14px;

        font-weight: 700;

        line-height: 1.4;

        box-shadow:
            0 0 0 8px var(--yapita-color-white, #FFFFFF);

    }

    /* ==========================================
       RESULTS LIST
    ========================================== */

    .yapita-discovery-results__list,
    .yapita-earn-results__list {

        flex: 0 0 auto;

        min-width: 0;

        width: 100%;

    }

    /* ==========================================
       MOBILE RESPONSIVE
    ========================================== */

    @media (max-width: 575.98px) {

        .yapita-discovery-results__count,
        .yapita-earn-results__count {

            padding: 10px 12px;

            font-size: 13px;

        }

    }

</style>
<style id="marker-manager-buy">
    /* ==========================================
   BUSINESS MARKER - SHAPE FIX
========================================== */

    .business-map-marker-container__scale {

        width: var(--business-marker-base-size, 42px);

        height: var(--business-marker-base-size, 42px);

        aspect-ratio: 1 / 1;

        box-sizing: border-box;

        transform: scale(
            var(--business-marker-scale, 1)
        );

        transform-origin: top left;

        overflow: visible;

    }

    /* ==========================================
       MARKER INTERNAL CONTAINERS
    ========================================== */

    .business-map-marker-container .business-map-marker,
    .business-map-marker-container .business-map-marker__bounce-content {

        width: 100%;

        height: 100%;

        aspect-ratio: 1 / 1;

        box-sizing: border-box;

    }

    /* ==========================================
       CIRCULAR IMAGE
    ========================================== */

    .business-map-marker-container img.business-map-marker__image,
    .business-map-marker-container .business-map-marker__fallback {

        width: 100% !important;

        height: 100% !important;

        min-width: 0;

        min-height: 0;

        max-width: 100% !important;

        max-height: 100% !important;

        aspect-ratio: 1 / 1;

        box-sizing: border-box;

        border-radius: 50% !important;

        overflow: hidden;

    }

    /* ==========================================
       IMAGE FIT
    ========================================== */

    .business-map-marker-container img.business-map-marker__image {

        display: block;

        object-fit: contain !important;

        object-position: center;

        background-color: #ffffff;

    }

    /* ==========================================
       FALLBACK VISIBILITY
    ========================================== */

    .business-map-marker-container [hidden] {

        display: none !important;

    }
</style>
<style
    id="yapita-results-summary-css"
    data-module="home"
    data-component="results-summary"
>

    /* ==========================================
       MAIN SUMMARY
    ========================================== */

    #yapita-explore-aside .yapita-results-summary {

        position: sticky;

        top: 0;

        z-index: 10;

        display: flex;

        flex-direction: column;

        flex-shrink: 0;

        gap: 6px;

        width: 100%;

        min-width: 0;

        padding: 9px 12px;

        border-radius: 12px;

        color: var(--yapita-summary-color, #234BCC);

        background: var(--yapita-summary-soft, #E2EBFC);

        box-shadow:
            0 0 0 5px var(--yapita-color-white, #FFFFFF);

    }

    /* ==========================================
       HEADER
    ========================================== */

    .yapita-results-summary__header {

        display: flex;

        align-items: center;

        gap: 8px;

        min-width: 0;

    }

    .yapita-results-summary__total {

        flex-shrink: 0;

        font-size: 23px;

        font-weight: 700;

        font-variant-numeric: tabular-nums;

        line-height: 1.1;

    }

    .yapita-results-summary__title {

        flex: 1;

        min-width: 0;

        font-size: 12px;

        font-weight: 600;

        line-height: 1.3;

    }

    .yapita-results-summary__icon {

        flex-shrink: 0;

        font-size: 22px;

        line-height: 1;

    }

    /* ==========================================
       PROGRESS
    ========================================== */

    .yapita-results-summary__progress {

        position: relative;

        flex-shrink: 0;

        width: 100%;

        height: 4px;

        overflow: hidden;

        border-radius: 20px;

        background-color: rgba(0, 0, 0, .10);

    }

    .yapita-results-summary__progress[hidden] {

        display: none !important;

    }

    .yapita-results-summary__progress-bar {

        width: 0;

        height: 100%;

        border-radius: 20px;

        background: var(--yapita-summary-color);

        transition: width .3s ease;

    }

    /* ==========================================
       INFORMATION
    ========================================== */

    .yapita-results-summary__information {

        font-size: 11px;

        font-weight: 500;

        line-height: 1.4;

        overflow-wrap: anywhere;

    }

    /* ==========================================
       LOADING
    ========================================== */

    .yapita-results-summary--loading
    .yapita-results-summary__icon {

        animation: yapita-summary-pulse 1.2s ease infinite;

    }

    @keyframes yapita-summary-pulse {

        0%, 100% {

            opacity: 1;

        }

        50% {

            opacity: .35;

        }

    }

    /* ==========================================
       HIDE UNUSED STATUS
    ========================================== */

    .yapita-discovery-results__status[hidden],

    .yapita-earn-results__status[hidden] {

        display: none !important;

    }

    /* ==========================================
       SMALL DEVICES
    ========================================== */

    @media (max-width: 359.98px) {

        .yapita-results-summary__total {

            font-size: 21px;

        }

        .yapita-results-summary__title {

            font-size: 11px;

        }

        .yapita-results-summary__icon {

            font-size: 19px;

        }

        .yapita-results-summary__information {

            font-size: 10px;

        }

    }

    @media (prefers-reduced-motion: reduce) {

        .yapita-results-summary__icon {

            animation: none !important;

        }

        .yapita-results-summary__progress-bar {

            transition: none;

        }

    }

</style>
