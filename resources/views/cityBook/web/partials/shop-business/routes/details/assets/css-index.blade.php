<style id="yapita-route-detail-aside-css">

    /* ==========================================
       BASE ASIDE
    ========================================== */

    .yrda {
        --yrda-primary: #2149bd;
        --yrda-yellow: #eab308;
        --yrda-text: #172033;
        --yrda-muted: #64748b;
        --yrda-border: #e2e8f0;

        position: fixed;
        inset: 0 0 0 auto;

        width: min(100%, 460px);

        height: 100vh;
        height: 100dvh;

        z-index: 12000;

        display: flex;
        flex-direction: column;

        background: #fff;
        color: var(--yrda-text);

        font-family: inherit;
        text-align: left;

        isolation: isolate;

        box-shadow: -8px 0 40px rgba(15, 23, 42, .16);
    }

    .yrda *,
    .yrda *::before,
    .yrda *::after {
        box-sizing: border-box;
    }

    .yrda[hidden],
    .yrda [hidden] {
        display: none !important;
    }

    .yrda button {
        font-family: inherit;
        cursor: pointer;
    }

    .yrda h3,
    .yrda h4,
    .yrda p {
        text-align: left;
    }

    /* ==========================================
       HEADER
    ========================================== */

    .yrda__header {
        display: flex;
        align-items: center;
        gap: 12px;

        padding: 14px 16px;

        border-bottom: 1px solid var(--yrda-border);

        flex-shrink: 0;
        background: #fff;
    }

    .yrda__heading {
        flex: 1;
        min-width: 0;
    }

    .yrda__eyebrow {
        display: none;

        color: var(--yrda-primary);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        line-height: 1.5;
    }

    .yrda__heading h3 {
        margin: 5px 0 0;

        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;

        overflow-wrap: anywhere;
    }

    /* ==========================================
       TABS
    ========================================== */

    .yrda__tabs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));

        gap: 5px;
        padding: 8px 12px;

        border-bottom: 1px solid var(--yrda-border);

        flex-shrink: 0;
    }

    .yrda__tab {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;

        gap: 4px;
        min-height: 52px;
        padding: 7px 4px;

        border: 0;
        border-radius: 9px;

        background: transparent;
        color: var(--yrda-muted);

        font-size: 11px;
        font-weight: 600;
    }

    .yrda__tab i {
        font-size: 19px;
    }

    .yrda__tab.is-active {
        background: #eaf0ff;
        color: var(--yrda-primary);
    }

    /* ==========================================
       BODY AND PANELS
    ========================================== */

    .yrda__body {
        flex: 1;
        min-height: 0;

        overflow-y: auto;
        overflow-x: hidden;

        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    .yrda__panel {
        padding: 16px;
    }

    .yrda__panel--map {
        padding: 0;
    }

    .yrda__intro h3 {
        margin: 8px 0 12px;

        font-size: 19px;
        font-weight: 700;
        line-height: 1.4;
    }

    .yrda__intro p {
        margin: 0 0 16px;

        color: #475569;

        font-size: 13px;
        line-height: 1.75;

        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .yrda__section {
        margin: 22px 0;
    }

    .yrda__section h4,
    .yrda__point-story h4 {
        display: flex;
        align-items: center;
        gap: 8px;

        margin: 0 0 7px;

        font-size: 14px;
        font-weight: 700;
    }

    .yrda__section h4 i,
    .yrda__point-story h4 i {
        color: var(--yrda-primary);
        font-size: 17px;
    }

    .yrda__help {
        margin: 0 0 12px;

        color: var(--yrda-muted);

        font-size: 12px;
        line-height: 1.5;
    }

    /* ==========================================
       STATISTICS
    ========================================== */

    .yrda__stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));

        gap: 7px;
        margin: 18px 0;
    }

    .yrda__stat {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        gap: 5px;
        padding: 12px 4px;

        border-radius: 10px;

        background: #f0f4ff;
        color: var(--yrda-primary);

        text-align: center;
    }

    .yrda__stat:nth-child(2) {
        background: #eef6e9;
        color: #46772d;
    }

    .yrda__stat:nth-child(3) {
        background: #fff5e5;
        color: #a66a16;
    }

    .yrda__stat i {
        font-size: 19px;
    }

    .yrda__stat strong {
        font-size: 23px;
        line-height: 1.2;
    }

    .yrda__stat small {
        font-size: 10px;
        line-height: 1.4;
    }

    /* ==========================================
       ACTIVITIES
    ========================================== */

    .yrda__activities {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .yrda__activity {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 8px 11px;

        background: #eaf4df;
        color: #46772d;

        border-radius: 20px;

        font-size: 11px;
        font-weight: 600;
    }

    /* ==========================================
       CATEGORY COLORS
    ========================================== */

    .yrda [data-category] {
        --category-bg: #f1f5f9;
        --category-color: #475569;
    }

    .yrda [data-category="turistico"] {
        --category-bg: #eaf2ff;
        --category-color: #2149bd;
    }

    .yrda [data-category="cultural"] {
        --category-bg: #fff3df;
        --category-color: #a66a16;
    }

    .yrda [data-category="educativo"] {
        --category-bg: #eaf6ec;
        --category-color: #287343;
    }

    .yrda [data-category="cosmovision"] {
        --category-bg: #f2ebfa;
        --category-color: #7543a2;
    }

    .yrda [data-category="natural"] {
        --category-bg: #e9f4e0;
        --category-color: #46772d;
    }

    .yrda [data-category="gastronomico"] {
        --category-bg: #fff0e5;
        --category-color: #b45309;
    }

    .yrda [data-category="comercial"] {
        --category-bg: #fcebf2;
        --category-color: #a83265;
    }

    /* ==========================================
       CATEGORY DIRECTORY
    ========================================== */

    .yrda__categories {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .yrda__category-card {
        display: flex;
        align-items: center;
        gap: 10px;

        width: 100%;
        padding: 10px;

        border: 1px solid var(--yrda-border);
        border-radius: 10px;

        background: #fff;
        text-align: left;
    }

    .yrda__category-icon {
        display: grid;
        place-items: center;

        width: 42px;
        height: 42px;

        flex-shrink: 0;

        border-radius: 9px;

        background: var(--category-bg);
        color: var(--category-color);

        font-size: 20px;
    }

    .yrda__category-content {
        flex: 1;
        min-width: 0;
    }

    .yrda__category-content strong {
        display: block;

        font-size: 12px;
        color: var(--category-color);
    }

    .yrda__category-content small {
        display: block;
        margin-top: 4px;

        font-size: 11px;
        line-height: 1.5;

        color: var(--yrda-muted);

        overflow-wrap: anywhere;
    }

    .yrda__category-count {
        display: grid;
        place-items: center;

        min-width: 28px;
        height: 28px;

        border-radius: 7px;

        background: var(--category-bg);
        color: var(--category-color);

        font-size: 12px;
        font-weight: 700;
    }

    /* ==========================================
       MAP
    ========================================== */

    .yrda__map-heading {
        padding: 12px 14px 0;
    }

    .yrda__map-heading strong,
    .yrda__map-heading small {
        display: block;
    }

    .yrda__map-heading strong {
        font-size: 14px;
    }

    .yrda__map-heading small {
        margin-top: 4px;

        font-size: 11px;
        color: var(--yrda-muted);
    }

    .yrda__map-wrapper {
        position: relative;
        isolation: isolate;

        margin: 10px 12px;

        border: 1px solid var(--yrda-border);
        border-radius: 12px;

        overflow: hidden;
    }

    .yrda__map {
        width: 100%;

        height: clamp(210px, 30dvh, 310px);

        background: #eef2f6;
    }

    .yrda__map-reset {
        position: absolute;
        top: 10px;
        right: 10px;

        z-index: 1000;

        width: 36px;
        height: 36px;

        border: 1px solid var(--yrda-border);
        border-radius: 8px;

        background: #fff;
        color: var(--yrda-primary);
    }

    /* ==========================================
       NAVIGATION
    ========================================== */
    /* ==========================================
       FLOATING MAP MARKER PAGINATION
    ========================================== */

    .yrda__navigation {

        position: absolute;

        bottom: 0;
        left: 50%;

        transform: translateX(-50%);

        z-index: 1001;

        display: flex;
        flex-direction: column;
        align-items: center;

        gap: 4px;

        width: max-content;
        max-width: calc(100% - 16px);

        padding: 0;
        margin: 0;

        border: none;

        pointer-events: none;
    }

    /* CONTADOR DE PARADAS */

    .yrda__counter {

        display: none;
        align-items: center;
        justify-content: center;

        padding: 5px 12px;

        border-radius: 30px;

        background: rgba(255, 255, 255, .96);

        color: var(--yrda-text);

        text-align: center;

        pointer-events: auto;
    }

    .yrda__counter strong {

        display: block;

        font-size: 12px;
        font-weight: 700;

        line-height: 1.3;

        white-space: nowrap;
    }

    /* CONTENEDOR DE PAGINACIÓN */

    .yrda__navigation-controls {

        display: flex;

        align-items: center;

        gap: 0;

        width: max-content;
        max-width: 100%;

        min-width: 0;

        padding: 3px;

        margin: 0;

        background: rgba(255, 255, 255, .97);

        border-radius: 12px;

        box-shadow: 0 2px 10px rgba(0, 0, 0, .08);

        box-sizing: border-box;

        pointer-events: auto;
    }

    /* FLECHAS ANTERIOR Y SIGUIENTE */

    .yrda__navigation .yrda__icon-button {

        display: grid;
        place-items: center;

        flex: 0 0 36px;

        width: 36px;
        height: 40px;

        padding: 0;

        border: none;
        border-radius: 8px;

        background: transparent;

        color: var(--yrda-primary);

        font-size: 16px;

        cursor: pointer;
    }

    .yrda__navigation .yrda__icon-button:disabled {

        opacity: .30;

        cursor: default;
    }

    /* CONTENEDOR DESPLAZABLE DE NÚMEROS */

    .yrda__points {

        display: flex;
        align-items: center;

        flex: 0 1 auto;

        min-width: 0;

        gap: 2px;

        padding: 0;
        margin: 0;

        overflow-x: auto;
        overflow-y: hidden;

        overscroll-behavior-x: contain;

        touch-action: pan-x;

        -webkit-overflow-scrolling: touch;

        scrollbar-width: none;
    }

    .yrda__points::-webkit-scrollbar {

        display: none;
    }

    /* NÚMERO DE PARADA */

    .yrda__navigation .yrda__point-button {

        display: grid;
        place-items: center;

        flex: 0 0 32px;

        width: 32px;
        height: 40px;

        padding: 0;

        border: none;
        border-radius: 9px;

        background: transparent;

        color: var(--yrda-muted);

        font-size: 13px;
        font-weight: 600;

        cursor: pointer;

        transition:
            background-color .2s ease,
            color .2s ease;
    }

    /* PARADA SELECCIONADA */

    .yrda__navigation .yrda__point-button.is-active {

        background: var(--yrda-primary);

        color: #fff;

        font-weight: 700;
    }

    /* ACCESIBILIDAD POR TECLADO */

    .yrda__navigation button:focus-visible {

        outline: 2px solid var(--yrda-primary);

        outline-offset: -2px;
    }

    /* RESPONSIVE */

    @media (max-width: 360px) {

        .yrda__navigation .yrda__point-button {

            flex-basis: 30px;

            width: 30px;
        }

        .yrda__navigation .yrda__icon-button {

            flex-basis: 32px;

            width: 32px;
        }
    }

    /* ==========================================
       POINT DETAILS
    ========================================== */

    .yrda__detail {
        padding: 16px 14px;
        text-align: left;
    }

    .yrda__point-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .yrda__point-heading {
        flex: 1;
        min-width: 0;
    }

    .yrda__point-heading h3 {
        margin: 7px 0 4px;

        font-size: 17px;
        font-weight: 700;
        line-height: 1.4;

        overflow-wrap: anywhere;
    }

    .yrda__subtitle {
        display: block;

        color: var(--yrda-muted);

        font-size: 12px;
        line-height: 1.5;
    }

    /* FIX IMAGE CROPPING */

    .yrda__media {
        display: flex;
        align-items: center;
        justify-content: center;

        flex: 0 0 96px;

        width: 96px;
        height: 110px;

        padding: 6px;

        background: #f5f7fa;
        border-radius: 10px;

        overflow: hidden;
    }

    .yrda .yrda__media img {
        display: block;

        width: 100% !important;
        height: 100% !important;

        max-width: 100%;
        max-height: 100%;

        object-fit: contain !important;
        object-position: center center !important;
    }

    .yrda__classification {
        display: flex;
        align-items: center;
        flex-wrap: wrap;

        gap: 5px;
        margin: 6px 0;
    }

    .yrda__classification strong,
    .yrda__classification span {
        padding: 4px 7px;

        border-radius: 5px;

        background: var(--category-bg);
        color: var(--category-color);

        font-size: 10px;
        font-weight: 600;
        line-height: 1.4;
    }

    .yrda__point-story {
        margin: 18px 0;
    }

    .yrda__description {
        margin: 8px 0;

        color: #475569;

        font-size: 13px;
        line-height: 1.75;

        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* ==========================================
       TOTEM FILTERS
    ========================================== */

    .yrda__filters {
        display: flex;
        gap: 6px;

        overflow-x: auto;

        padding: 4px 0 10px;
    }

    .yrda__filter {
        flex-shrink: 0;

        padding: 8px 12px;

        border: 1px solid var(--yrda-border);
        border-radius: 20px;

        background: #fff;
        color: var(--yrda-muted);

        font-size: 11px;
        font-weight: 600;
    }

    .yrda__filter.is-active {
        background: var(--yrda-primary);
        border-color: var(--yrda-primary);
        color: #fff;
    }

    .yrda__results {
        display: block;

        margin: 4px 0 10px;

        color: var(--yrda-muted);
        font-size: 11px;
    }

    /* ==========================================
       TOTEM LIST
    ========================================== */

    .yrda__totems {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .yrda__totem-card {
        display: flex;
        align-items: center;
        gap: 10px;

        width: 100%;
        padding: 10px;

        border: 1px solid var(--yrda-border);
        border-radius: 10px;

        background: #fff;
        text-align: left;
    }

    .yrda__totem-card.is-active {
        border-color: var(--yrda-primary);
        background: #f8faff;
    }

    .yrda__totem-image {
        display: grid;
        place-items: center;

        width: 56px;
        height: 64px;

        flex-shrink: 0;

        border-radius: 8px;
        overflow: hidden;

        background: #f1f5f9;
        color: var(--yrda-primary);
    }

    .yrda__totem-image img {
        display: block;

        width: 100%;
        height: 100%;

        object-fit: contain;
    }

    .yrda__totem-content {
        flex: 1;
        min-width: 0;
    }

    .yrda__totem-content strong {
        display: block;

        margin: 4px 0;

        color: var(--yrda-text);

        font-size: 13px;
        line-height: 1.4;
    }

    .yrda__totem-content small {
        display: block;

        color: var(--yrda-muted);

        font-size: 11px;
        line-height: 1.4;
    }

    .yrda__totem-category {
        color: var(--category-color) !important;
        font-weight: 600;
    }

    /* ==========================================
       BUTTONS
    ========================================== */

    .yrda__icon-button {
        display: grid;
        place-items: center;

        flex-shrink: 0;

        width: 40px;
        height: 40px;

        border: 1px solid var(--yrda-border);
        border-radius: 10px;

        background: #fff;
        color: var(--yrda-primary);
    }

    .yrda__icon-button:disabled {
        opacity: .35;
        cursor: default;
    }

    .yrda__button {
        display: flex;
        align-items: center;
        justify-content: center;

        gap: 8px;

        width: 100%;
        min-height: 44px;

        margin: 8px 0;
        padding: 10px 12px;

        border: 1px solid var(--yrda-primary);
        border-radius: 9px;

        background: #fff;
        color: var(--yrda-primary);

        font-size: 12px;
        font-weight: 600;

        text-decoration: none;
        text-align: center;
    }

    .yrda__button--primary {
        background: var(--yrda-primary);
        color: #fff;
    }

    .yrda__button--primary:hover {
        color: #fff;
        background: #193a99;
    }

    /* ==========================================
       FOOTER
    ========================================== */

    .yrda__footer {
        flex-shrink: 0;

        padding: 10px 14px;
        padding-bottom: max(10px, env(safe-area-inset-bottom));

        background: #fff;

        border-top: 1px solid var(--yrda-border);
    }

    .yrda__share {
        display: flex;
        align-items: center;
        gap: 10px;

        width: 100%;
        padding: 10px;

        border: 0;
        border-radius: 9px;

        background: #f0f4ff;
        color: var(--yrda-primary);

        text-align: left;
    }

    .yrda__share > i:first-child {
        font-size: 20px;
    }

    .yrda__share > div {
        flex: 1;
    }

    .yrda__share strong {
        display: block;
        font-size: 12px;
    }

    .yrda__share small {
        display: block;

        margin-top: 3px;

        color: var(--yrda-muted);
        font-size: 10px;
    }

    .yrda__feedback {
        display: block;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .yrda__feedback:empty {
        display: none;
    }

    /* ==========================================
       LOADING
    ========================================== */

    .yrda__state {
        flex: 1;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        gap: 12px;
        padding: 24px;

        text-align: center;
    }

    .yrda__state small {
        color: var(--yrda-muted);
        font-size: 12px;
    }

    .yrda__spinner {
        width: 38px;
        height: 38px;

        border: 3px solid #e2e8f0;
        border-top-color: var(--yrda-primary);
        border-radius: 50%;

        animation: yrda-spin .75s linear infinite;
    }

    @keyframes yrda-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* ==========================================
       MAP MARKERS
    ========================================== */

    .yrda-marker {
        background: transparent !important;
        border: 0 !important;
        opacity: 1 !important;
        overflow: visible !important;
    }

    .yrda-marker__content {
        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 32px;
        height: 32px;

        padding: 3px;

        border: 2px solid #2149bd;
        border-radius: 50%;

        background: #fff;
        color: #2149bd;

        font-size: 12px;
        font-weight: 700;

        box-shadow: 0 2px 5px rgba(0, 0, 0, .18);
    }

    .yrda-marker__content::after {
        content: '';

        position: absolute;
        bottom: -7px;
        left: 50%;

        transform: translateX(-50%);

        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-top: 7px solid #2149bd;
    }

    .yrda-marker__content img {
        display: block;

        width: 100%;
        height: 100%;

        object-fit: contain;
        border-radius: 50%;

        pointer-events: none;
    }

    .yrda-marker__content.is-selected {
        border-color: #eab308;

        transform: scale(1.15);

        box-shadow: 0 0 0 3px rgba(234, 179, 8, .25);
    }

    .yrda-marker__content.is-selected::after {
        border-top-color: #eab308;
    }

    /* ==========================================
       RESPONSIVE
    ========================================== */

    @media (min-width: 768px) and (max-width: 1024px) {

        .yrda {
            width: 420px;
        }
    }

    @media (max-width: 767px) {

        .yrda {
            width: 100%;
        }

        .yrda__header {
            padding-top: max(
                12px,
                env(safe-area-inset-top)
            );
        }

        .yrda__panel {
            padding: 14px;
        }

        .yrda__panel--map {
            padding: 0;
        }

        .yrda__heading h3 {
            font-size: 14px;
        }

        .yrda__point-button {
            width: 38px;
            height: 38px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .yrda__spinner {
            animation-duration: 2s;
        }
    }


    }/* ==========================================
   YAPITA - TOURIST GUIDES
========================================== */

    .yrda__guides-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .yrda__guide-card {
        display: flex;
        align-items: center;
        gap: 12px;

        padding: 12px;

        border: 1px solid var(--yrda-border);
        border-radius: 12px;

        background: #fff;
        color: var(--yrda-text);

        text-decoration: none !important;

        transition:
            background .2s ease,
            border-color .2s ease;
    }

    .yrda__guide-card:hover,
    .yrda__guide-card:focus-visible {
        background: #f4f7ff;
        border-color: var(--yrda-primary);
        color: var(--yrda-text);
    }

    .yrda__guide-avatar {
        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 50px;
        height: 50px;

        flex: 0 0 50px;

        border-radius: 50%;
        overflow: hidden;

        background: #eef2ff;
        color: var(--yrda-primary);

        font-size: 17px;
        font-weight: 700;
    }

    .yrda__guide-avatar img {
        position: absolute;
        inset: 0;

        width: 100%;
        height: 100%;

        object-fit: cover;
        border-radius: inherit;
    }

    .yrda__guide-content {
        flex: 1;
        min-width: 0;

        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .yrda__guide-name {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;

        overflow-wrap: anywhere;
    }

    .yrda__guide-experience {
        color: var(--yrda-muted);
        font-size: 11px;
        line-height: 1.4;
    }

    .yrda__guide-link {
        color: var(--yrda-primary);
        font-size: 11px;
        font-weight: 600;
    }

    .yrda__guide-arrow {
        flex-shrink: 0;
        color: var(--yrda-muted);
        font-size: 15px;
    }

</style>
