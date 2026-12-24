<style id="yapita-search-radius-css">

    /* ==========================================
       YAPITA - SEARCH RADIUS
    ========================================== */

    .yapita-search-radius__halo {

        pointer-events: none;

        filter: blur(6px);

        animation: yapita-search-radius-pulse
        3s ease-in-out infinite;

    }


    /* ==========================================
       BORDE PRINCIPAL
    ========================================== */

    .yapita-search-radius__boundary {

        pointer-events: none;

        stroke-linecap: round;

        stroke-linejoin: round;

        transition: opacity 300ms ease;

    }


    /* ==========================================
       ETIQUETA DE RADIO
    ========================================== */

    .leaflet-tooltip.yapita-search-radius__label {

        background: rgba(255, 255, 255, .94);

        color: var(--yapita-color-primary, #4354E9);

        border: 1px solid rgba(67, 84, 233, .18);

        border-radius: 30px;

        padding: 5px 12px;

        font-family: inherit;

        font-size: 12px;

        font-weight: 600;

        box-shadow: 0 2px 8px rgba(0, 0, 0, .08);

        pointer-events: none;

    }

    .yapita-search-radius__label::before {

        display: none;

    }


    /* ==========================================
       ANIMACIÓN GAUSSIANA
    ========================================== */

    @keyframes yapita-search-radius-pulse {

        0%,
        100% {

            opacity: .30;

        }

        50% {

            opacity: .75;

        }

    }


    /* ==========================================
       ACCESIBILIDAD
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .yapita-search-radius__halo {

            animation: none;

            opacity: .45;

        }

    }

</style>
<style id="loading-yapita-map">
    /* ==========================================
   MANAGER MAP - CONTAINER
========================================== */

    .manager-map {
        position: relative;
        isolation: isolate;
    }

    /* ==========================================
       MANAGER MAP - MESSAGE
    ========================================== */

    .manager-map__message {
        position: absolute;

        top: 33%;
        left: 50%;

        transform: translateX(-50%);

        z-index: 700;

        max-width: min(500px, calc(100% - 32px));
    }

    /* ==========================================
       MANAGER MAP - LOADING OVERLAY
    ========================================== */

    .manager-map__loading {
        position: absolute;

        inset: 0;

        width: 100%;
        height: 100%;

        z-index: 1100;

        display: flex;
        align-items: center;
        justify-content: center;

        background: rgba(255, 255, 255, 0.78);

        -webkit-backdrop-filter: blur(3px);
        backdrop-filter: blur(3px);

        pointer-events: auto;
        touch-action: none;

        user-select: none;
        cursor: wait;

        overscroll-behavior: contain;
    }

    .manager-map__loading.d-none {
        display: none !important;
    }

    /* ==========================================
       LOADING CONTENT
    ========================================== */

    .manager-map__loading-content {
        display: flex;

        flex-direction: column;

        align-items: center;
        justify-content: center;

        gap: 16px;

        padding: 24px;

        text-align: center;

        pointer-events: none;
    }

    /* ==========================================
       LOADING BRAND
    ========================================== */

    .manager-map__loading-brand {
        position: relative;

        width: 120px;
        height: 120px;

        display: flex;

        align-items: center;
        justify-content: center;
    }

    /* ==========================================
       LOADING LOGO
    ========================================== */

    .manager-map__loading-logo {
        width: 82px;
        height: 82px;

        object-fit: contain;

        animation: manager-map-logo-pulse
        1.8s ease-in-out infinite;
    }

    /* ==========================================
       LOADING RING
    ========================================== */

    .manager-map__loading-ring {
        position: absolute;

        inset: 0;

        border: 3px solid rgba(67, 84, 235, 0.12);

        border-top-color: #4354eb;
        border-right-color: #ffda35;

        border-radius: 50%;

        animation: manager-map-ring-spin
        1.5s linear infinite;
    }

    /* ==========================================
       LOADING TITLE
    ========================================== */

    .manager-map__loading-title {
        color: #4354eb;

        font-size: 15px;
        font-weight: 600;

        line-height: 1.5;
    }

    /* ==========================================
       LOADING DOTS
    ========================================== */

    .manager-map__loading-dots {
        display: flex;

        align-items: center;
        justify-content: center;

        gap: 7px;
    }

    .manager-map__loading-dots span {
        width: 8px;
        height: 8px;

        border-radius: 50%;

        background: #4354eb;

        animation: manager-map-dot-bounce
        1.2s ease-in-out infinite;
    }

    .manager-map__loading-dots span:nth-child(2) {
        background: #ffda35;
        animation-delay: 0.15s;
    }

    .manager-map__loading-dots span:nth-child(3) {
        animation-delay: 0.30s;
    }

    /* ==========================================
       MAP BLOCKED STATE
    ========================================== */

    .manager-map--loading #business-map {
        pointer-events: none;
        touch-action: none;
    }

    /* ==========================================
       ANIMATIONS
    ========================================== */

    @keyframes manager-map-ring-spin {

        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes manager-map-logo-pulse {

        0%, 100% {
            transform: scale(1);
        }

        50% {
            transform: scale(0.88);
        }
    }

    @keyframes manager-map-dot-bounce {

        0%, 60%, 100% {
            transform: translateY(0);
            opacity: 0.5;
        }

        30% {
            transform: translateY(-7px);
            opacity: 1;
        }
    }

    /* ==========================================
       MOBILE
    ========================================== */

    @media (max-width: 767.98px) {

        .manager-map__loading-brand {
            width: 100px;
            height: 100px;
        }

        .manager-map__loading-logo {
            width: 68px;
            height: 68px;
        }

        .manager-map__loading-title {
            font-size: 14px;
        }
    }

    /* ==========================================
       ACCESSIBILITY
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .manager-map__loading-logo,
        .manager-map__loading-ring,
        .manager-map__loading-dots span {
            animation: none;
        }
    }
</style>

<style id="search-map">

    /* ==========================================
       MAP SEARCH CONTROL
    ========================================== */

    .business-map-layout {
        position: relative;
    }

    .yapita-map-search {
        position: absolute;

        /* BOTTOM POSITION */
        top: auto;
        bottom: 48px;

        /* CENTER HORIZONTALLY */
        left: 50%;
        transform: translateX(-50%);

        z-index: 1000;

        display: flex;
        align-items: center;
        gap: 4px;

        max-width: calc(100% - 100px);
        padding: 4px;

        background: #ffffff;
        border: 1px solid #e3e8f2;
        border-radius: 999px;

        box-shadow: 0 4px 16px rgba(20, 35, 75, 0.16);
    }

    .yapita-map-search[hidden] {
        display: none !important;
    }

    /* ==========================================
       SEARCH BUTTON
    ========================================== */

    .yapita-map-search__button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        min-width: 0;
        min-height: 36px;
        padding: 6px 10px;

        background: transparent;
        border: 0;
        border-radius: 999px;

        color: #304de1;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;

        cursor: pointer;
    }

    .yapita-map-search__button:hover {
        background: #f0f3ff;
    }

    .yapita-map-search__icon {
        flex-shrink: 0;
        font-size: 16px;
    }

    .yapita-map-search__label {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ==========================================
       CLOSE BUTTON
    ========================================== */

    .yapita-map-search__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 36px;
        height: 36px;
        flex-shrink: 0;

        background: #f3f5fb;
        border: 0;
        border-radius: 50%;

        color: #60708c;
        font-size: 13px;

        cursor: pointer;
    }

    .yapita-map-search__close:hover {
        background: #e8ecf5;
        color: #17284a;
    }

    /* ==========================================
       ACCESSIBILITY
    ========================================== */

    .yapita-map-search__button:focus-visible,
    .yapita-map-search__close:focus-visible {
        outline: 2px solid #4354eb;
        outline-offset: 2px;
    }

    /* ==========================================
       MOBILE
    ========================================== */

    @media (max-width: 575.98px) {

        .yapita-map-search {
            top: auto;
            bottom: 54px;

            max-width: calc(100% - 80px);
        }

        .yapita-map-search__button {
            font-size: 12px;
            gap: 6px;
        }
    }

    /* ==========================================
       SMALL MOBILE
    ========================================== */

    @media (max-width: 360px) {

        .yapita-map-search {
            bottom: 58px;
            max-width: calc(100% - 50px);
        }

        .yapita-map-search__button {
            padding: 6px 8px;
            font-size: 11px;
        }

        .yapita-map-search__close {
            width: 32px;
            height: 32px;
        }
    }

</style>

