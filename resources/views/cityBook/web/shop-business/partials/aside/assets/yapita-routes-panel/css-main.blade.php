<style id="routes-panel">

    .yapita-routes-panel[hidden],
    .yapita-routes-panel [hidden] {
        display: none !important;
    }

    .yapita-routes-panel {
        display: flex;
        flex-direction: column;
        min-height: 0;
        height: 100%;
        background: #fff;
    }

    .yapita-routes-panel__header {
        padding: 16px;
        border-bottom: 1px solid #e7eaf2;
    }

    .yapita-routes-panel__header h3 {
        margin: 0 0 4px;
        font-size: 17px;
    }

    .yapita-routes-panel__header p {
        margin: 0;
        font-size: 12px;
        color: #667085;
    }

    .yapita-routes-panel__scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    .yapita-routes-panel__list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 12px;
    }

    .yapita-route-card {
        display: flex;
        overflow: hidden;
        border: 1px solid #e1e9f7;
        border-radius: 14px;
        background: #fff;
    }

    .yapita-route-card__media {
        flex: 0 0 110px;
        min-height: 140px;
        display: grid;
        place-items: center;
        background: #eaf3ff;
        color: #123a96;
    }

    .yapita-route-card__image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .yapita-route-card__content {
        flex: 1;
        min-width: 0;
        padding: 12px;
    }

    .yapita-route-card__title {
        margin: 0 0 6px;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.3;
    }

    .yapita-route-card__description {
        display: -webkit-box;
        margin: 0 0 10px;
        overflow: hidden;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        font-size: 12px;
        color: #667085;
    }

    .yapita-route-card__action {
        border: 0;
        padding: 7px 11px;
        border-radius: 8px;
        background: #eaf3ff;
        color: #123a96;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    /* ==========================================
       CHASQUI ÑAN - BOTTOM SHEET HEADER
    ========================================== */

    .yapita-routes-panel__header {
        position: relative;
        padding: 12px 16px 14px;
        background: #fff;
        border-bottom: 1px solid #e8edf5;
        flex-shrink: 0;
    }

    .yapita-routes-panel__handle {
        width: 38px;
        height: 5px;
        margin: 0 auto 14px;
        border-radius: 10px;
        background: #d1d9e8;
    }

    .yapita-routes-panel__header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .yapita-routes-panel__heading {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .yapita-routes-panel__icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #eaf3ff;
        color: #123a96;
        font-size: 21px;
    }

    .yapita-routes-panel__heading-text {
        min-width: 0;
    }

    .yapita-routes-panel__title {
        margin: 0 0 3px;
        font-size: 17px;
        font-weight: 700;
        color: #123a96;
    }

    .yapita-routes-panel__subtitle {
        margin: 0;
        font-size: 12px;
        line-height: 1.4;
        color: #667085;
    }

    .yapita-routes-panel__close {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        padding: 0;
        border: 0;
        border-radius: 10px;
        background: #f2f5fa;
        color: #344054;
        cursor: pointer;
    }

    .yapita-routes-panel__close:hover {
        background: #eaf3ff;
        color: #123a96;
    }

    /* ==========================================
       LOADING AND EMPTY STATES
    ========================================== */

    .yapita-routes-panel__loading-more {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 18px;
        color: #667085;
        font-size: 12px;
    }

    .yapita-routes-panel__empty {
        padding: 40px 16px;
        text-align: center;
        color: #667085;
    }

    .yapita-routes-panel__empty i {
        display: block;
        margin-bottom: 12px;
        font-size: 32px;
        color: #95b8ff;
    }

    .yapita-routes-panel__empty p {
        margin: 0;
        font-size: 13px;
    }

    .yapita-routes-panel__sentinel {
        height: 1px;
    }

    /* Preserve the hidden state */
    #yapita-routes-panel [hidden] {
        display: none !important;
    }

    @media (max-width: 767.98px) {
        .yapita-routes-panel__header {
            padding: 10px 14px 12px;
        }

        .yapita-routes-panel__handle {
            margin-bottom: 12px;
        }

        .yapita-routes-panel__icon {
            width: 38px;
            height: 38px;
            font-size: 19px;
        }

        .yapita-routes-panel__title {
            font-size: 16px;
        }
    }

    /* =====================================================
       YAPITA - CHASQUI ÑAN
       BOTTOM SHEET + FOOTER + MAP MARKERS
    ===================================================== */

    :root {

        /* CONFIGURABLE VALUES */

        --yapita-routes-primary: #123a96;
        --yapita-routes-primary-light: #eaf3ff;
        --yapita-routes-border: #e1e9f7;

        --yapita-routes-footer-offset: 0px;

        --yapita-routes-footer-z: 1040;
        --yapita-routes-backdrop-z: 1050;
        --yapita-routes-sheet-z: 1060;

        --yapita-routes-sheet-height: 72dvh;
        --yapita-routes-sheet-max-height: 740px;

        --yapita-routes-radius: 22px;
    }

    /* =====================================================
       HIDDEN STATE
    ===================================================== */

    #yapita-routes-footer[hidden],
    #yapita-routes-panel[hidden],
    #yapita-routes-backdrop[hidden],
    #yapita-routes-panel [hidden] {
        display: none !important;
    }

    /* =====================================================
       FOOTER - ALWAYS VISIBLE IN ROUTES MODE
    ===================================================== */

    #yapita-routes-footer {

        position: fixed;

        left: 12px;
        right: 12px;

        bottom: calc(
            var(--yapita-routes-footer-offset)
            + env(safe-area-inset-bottom, 0px)
            + 12px
        );

        width: auto;
        max-width: 480px;

        margin: 0 auto;

        z-index: var(--yapita-routes-footer-z);

        pointer-events: none;
    }

    /* FOOTER BUTTON */

    .yapita-routes-footer__button {

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 12px;

        width: 100%;
        min-height: 56px;

        padding: 12px 16px;

        border: 1px solid #557bd3;
        border-radius: 16px;

        background: var(--yapita-routes-primary);
        color: #fff;

        box-shadow:
            0 5px 10px rgba(18, 58, 150, .12),
            0 12px 28px rgba(18, 58, 150, .22);

        cursor: pointer;
        pointer-events: auto;

        text-align: left;

        transition:
            transform .18s ease,
            background .18s ease,
            box-shadow .18s ease;

        -webkit-tap-highlight-color: transparent;
    }

    .yapita-routes-footer__button:hover {
        background: #1749af;
    }

    .yapita-routes-footer__button:active {
        transform: scale(.985);
    }

    .yapita-routes-footer__button:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }

    /* FOOTER ICONS */

    .yapita-routes-footer__button > i {
        font-size: 21px;
        line-height: 1;
        flex-shrink: 0;
    }

    .yapita-routes-footer__text {

        flex: 1;
        min-width: 0;

        font-size: 14px;
        line-height: 1.35;

        font-weight: 700;
        color: #fff;
    }

    /* FOOTER COUNT */

    .yapita-routes-footer__count {

        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 29px;
        height: 29px;

        padding: 0 8px;

        border-radius: 50px;

        background: #fff;
        color: var(--yapita-routes-primary);

        font-size: 12px;
        font-weight: 800;

        font-variant-numeric: tabular-nums;
    }

    /* =====================================================
       BACKDROP
    ===================================================== */

    #yapita-routes-backdrop {

        position: fixed;
        inset: 0;

        z-index: var(--yapita-routes-backdrop-z);

        background: rgba(12, 25, 51, .42);

        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
    }

    /* =====================================================
       BOTTOM SHEET PANEL
    ===================================================== */

    #yapita-routes-panel {

        position: fixed;

        left: 0;
        right: 0;
        bottom: 0;

        width: 100%;

        height: min(
            var(--yapita-routes-sheet-height),
            var(--yapita-routes-sheet-max-height)
        );

        max-height: 90dvh;

        min-height: 0;

        display: flex;
        flex-direction: column;

        margin: 0;

        z-index: var(--yapita-routes-sheet-z);

        border-radius:
            var(--yapita-routes-radius)
            var(--yapita-routes-radius)
            0 0;

        border: 1px solid var(--yapita-routes-border);
        border-bottom: 0;

        background: #fff;

        box-shadow:
            0 -8px 30px rgba(16, 24, 40, .12),
            0 -18px 55px rgba(16, 24, 40, .09);

        overflow: hidden;

        isolation: isolate;
    }

    /* =====================================================
       HEADER
    ===================================================== */

    #yapita-routes-panel .yapita-routes-panel__header {

        flex: 0 0 auto;

        position: relative;

        padding: 12px 16px 14px;

        background: #fff;

        border-bottom: 1px solid #e7eaf2;
    }

    .yapita-routes-panel__handle {

        width: 38px;
        height: 5px;

        margin: 0 auto 14px;

        border-radius: 20px;

        background: #cbd5e1;
    }

    .yapita-routes-panel__header-content {

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 12px;
    }

    /* =====================================================
       SCROLL CONTENT
    ===================================================== */

    #yapita-routes-panel .yapita-routes-panel__scroll {

        flex: 1 1 0%;

        min-height: 0;
        height: auto;

        overflow-y: auto;
        overflow-x: hidden;

        overscroll-behavior-y: contain;

        -webkit-overflow-scrolling: touch;

        padding-bottom: calc(
            18px + env(safe-area-inset-bottom, 0px)
        );

        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    /* ROUTES LIST */

    .yapita-routes-panel__list {

        display: flex;
        flex-direction: column;

        gap: 12px;

        padding: 12px;
    }

    /* =====================================================
       ROUTE CARDS
    ===================================================== */

    .yapita-route-card {

        display: flex;

        width: 100%;
        min-height: 130px;

        overflow: hidden;

        border: 1px solid var(--yapita-routes-border);
        border-radius: 14px;

        background: #fff;

        transition:
            border-color .2s ease,
            box-shadow .2s ease,
            transform .2s ease;
    }

    .yapita-route-card:hover {

        border-color: #a9bfee;

        box-shadow:
            0 5px 18px rgba(18, 58, 150, .08);
    }

    .yapita-route-card__media {

        flex: 0 0 110px;

        width: 110px;
        min-height: 130px;

        display: grid;
        place-items: center;

        overflow: hidden;

        background: var(--yapita-routes-primary-light);

        color: var(--yapita-routes-primary);
        font-size: 28px;
    }

    .yapita-route-card__image {

        display: block;

        width: 100%;
        height: 100%;

        object-fit: cover;
        object-position: center;
    }

    .yapita-route-card__content {

        flex: 1;
        min-width: 0;

        padding: 12px;

        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .yapita-route-card__title {

        width: 100%;

        margin: 0 0 6px;

        font-size: 14px;
        line-height: 1.35;
        font-weight: 700;

        color: #17233d;

        overflow-wrap: anywhere;
    }

    .yapita-route-card__description {

        width: 100%;

        margin: 0 0 10px;

        font-size: 12px;
        line-height: 1.5;

        color: #667085;

        display: -webkit-box;

        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;

        overflow: hidden;

        overflow-wrap: anywhere;
    }

    .yapita-route-card__action {

        margin-top: auto;

        padding: 8px 12px;

        border: 0;
        border-radius: 9px;

        background: var(--yapita-routes-primary-light);
        color: var(--yapita-routes-primary);

        font-size: 12px;
        font-weight: 700;

        cursor: pointer;

        transition:
            background .2s ease,
            transform .2s ease;
    }

    .yapita-route-card__action:hover {
        background: #d5e5ff;
    }

    .yapita-route-card__action:active {
        transform: scale(.97);
    }

    /* =====================================================
       EMPTY AND LOADING
    ===================================================== */

    .yapita-routes-panel__loading-more {

        display: flex;
        align-items: center;
        justify-content: center;

        gap: 10px;

        padding: 18px;

        color: #667085;

        font-size: 12px;
    }

    .yapita-routes-panel__empty {

        padding: 36px 18px;

        text-align: center;
        color: #667085;
    }

    .yapita-routes-panel__empty i {

        display: block;

        margin-bottom: 10px;

        font-size: 30px;

        color: #95b8ff;
    }

    .yapita-routes-panel__sentinel {
        display: block;
        height: 1px;
        pointer-events: none;
    }

    /* =====================================================
       LEAFLET ROUTE MARKERS
    ===================================================== */

    .yapita-route-marker-wrapper {

        border: 0 !important;
        background: transparent !important;
    }

    .yapita-route-marker {

        display: grid;
        place-items: center;

        width: 40px;
        height: 40px;

        border: 3px solid #fff;
        border-radius: 14px 14px 14px 4px;

        background:
            var(--route-marker-color, #123a96);

        color: #fff;

        box-shadow:
            0 4px 15px rgba(18, 58, 150, .3);

        transform: rotate(-45deg);
    }

    .yapita-route-marker i {

        font-size: 19px;
        line-height: 1;

        transform: rotate(45deg);
    }

    .yapita-route-marker.is-selected {

        box-shadow:
            0 0 0 5px rgba(66, 99, 235, .18),
            0 5px 18px rgba(18, 58, 150, .35);
    }

    /* =====================================================
       MOBILE
    ===================================================== */

    @media (max-width: 767.98px) {

        :root {
            --yapita-routes-sheet-height: 76dvh;
        }

        #yapita-routes-panel {
            border-radius: 20px 20px 0 0;
        }

        .yapita-routes-footer__button {
            min-height: 52px;
            padding: 11px 14px;
        }

        .yapita-route-card__media {

            flex-basis: 96px;
            width: 96px;

            min-height: 120px;
        }

        .yapita-route-card__content {
            padding: 10px;
        }

        .yapita-route-card__title {
            font-size: 13px;
        }
    }

    /* =====================================================
       DESKTOP
    ===================================================== */

    @media (min-width: 992px) {

        #yapita-routes-footer {

            left: auto;
            right: 20px;
            bottom: 20px;

            width: 340px;
            max-width: calc(100vw - 40px);

            margin: 0;
        }

        #yapita-routes-panel {

            left: auto;
            right: 20px;
            bottom: 20px;

            width: 440px;
            max-width: calc(100vw - 40px);

            height: min(75vh, 740px);

            border: 1px solid var(--yapita-routes-border);
            border-radius: 20px;
        }
    }

    /* =====================================================
       REDUCED MOTION
    ===================================================== */

    @media (prefers-reduced-motion: reduce) {

        .yapita-routes-footer__button,
        .yapita-route-card,
        .yapita-route-card__action {
            transition: none;
        }
    }

</style>

<style id="route-details">

    /* ==========================================
       01. YAPITA ROUTE MARKER
    ========================================== */

    .yapita-route-marker {
        background: transparent !important;
        border: none !important;
        cursor: pointer;
    }

    .yapita-route-marker__content {
        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 48px;
        height: 48px;

        padding: 0;
        margin: 0;

        background: #ffffff;

        border: 3px solid #2149bd;
        border-radius: 50%;

        box-sizing: border-box;

        box-shadow: 0 3px 10px rgba(0, 0, 0, .25);

        transition:
            transform .2s ease,
            border-color .2s ease,
            box-shadow .2s ease;
    }

    .yapita-route-marker__content::after {
        content: '';

        position: absolute;

        bottom: -9px;
        left: 50%;

        transform: translateX(-50%);

        border-left: 7px solid transparent;
        border-right: 7px solid transparent;
        border-top: 9px solid #2149bd;
    }

    .yapita-route-marker__image {
        display: block !important;

        position: static !important;

        width: 100% !important;
        height: 100% !important;

        max-width: 100% !important;
        max-height: 100% !important;

        object-fit: contain;

        border-radius: 50%;

        padding: 2px;
        margin: 0;

        box-sizing: border-box;

        pointer-events: none;

        opacity: 1;
        visibility: visible;
    }

    .yapita-route-marker__content--fallback {
        font-size: 24px;
    }

    /* SELECTED */

    .yapita-route-marker--selected
    .yapita-route-marker__content {

        border-color: #eab308;

        transform: scale(1.12);

        box-shadow:
            0 0 0 5px rgba(234, 179, 8, .25),
            0 4px 12px rgba(0, 0, 0, .25);
    }

    .yapita-route-marker--selected
    .yapita-route-marker__content::after {

        border-top-color: #eab308;
    }

    /* HOVER: ONLY DEVICES WITH MOUSE */

    @media (hover: hover) and (pointer: fine) {

        .yapita-route-marker:hover
        .yapita-route-marker__content {

            transform: scale(1.12);
        }
    }


    /* ==========================================
       02. POPUP VARIABLES
    ========================================== */

    .yapita-route-popup {

        --route-primary: #2149bd;
        --route-primary-hover: #173794;
        --route-secondary: #eab308;

        --route-background: #ffffff;
        --route-text: #172033;
        --route-text-secondary: #475569;

        --route-border: #e2e8f0;

        --route-popup-width: 360px;
        --route-popup-radius: 16px;

        --route-cover-height: 180px;
        --route-body-padding: 16px;

        --route-title-size: 18px;
        --route-description-size: 13px;

        --route-description-height: 150px;
        --route-button-height: 44px;

        font-family: inherit;
    }


    /* ==========================================
       03. LEAFLET POPUP RESET
    ========================================== */

    .yapita-route-popup
    .leaflet-popup-content-wrapper {

        display: block !important;

        position: relative;

        width: auto !important;
        height: auto !important;

        max-height: none !important;

        padding: 0 !important;
        margin: 0 !important;

        background: var(--route-background);

        border: none !important;
        border-radius: var(--route-popup-radius);

        box-sizing: border-box;

        overflow: hidden !important;

        box-shadow:
            0 8px 32px rgba(15, 23, 42, .22);
    }

    .yapita-route-popup
    .leaflet-popup-content {

        display: block !important;

        width: var(--route-popup-width) !important;

        max-width: calc(100vw - 32px) !important;

        min-width: 0 !important;

        height: auto !important;
        max-height: none !important;

        padding: 0 !important;
        margin: 0 !important;

        box-sizing: border-box;

        line-height: normal;

        overflow: visible !important;
    }

    .yapita-route-popup
    .leaflet-popup-content-scrolled {

        border: none !important;
    }

    .yapita-route-popup
    .leaflet-popup-tip {

        background: var(--route-background);
    }


    /* ==========================================
       04. POPUP CLOSE BUTTON
    ========================================== */

    .yapita-route-popup
    .leaflet-popup-close-button {

        position: absolute !important;

        top: 8px !important;
        right: 8px !important;

        display: flex !important;

        align-items: center;
        justify-content: center;

        width: 36px !important;
        height: 36px !important;

        padding: 0 !important;
        margin: 0 !important;

        background: #ffffff !important;

        color: #172033 !important;

        border: 1px solid #e2e8f0 !important;
        border-radius: 50%;

        font-size: 24px !important;
        font-weight: 400;

        line-height: 1 !important;

        text-decoration: none !important;

        box-shadow:
            0 2px 8px rgba(0, 0, 0, .12);

        cursor: pointer;

        z-index: 100;
    }

    .yapita-route-popup
    .leaflet-popup-close-button span {

        display: block;

        line-height: 1;
    }


    /* ==========================================
       05. ROUTE CARD RESET
    ========================================== */

    .yapita-route-popup
    .yapita-route-card {

        position: relative !important;

        display: flex !important;
        flex-direction: column !important;

        align-items: stretch !important;
        justify-content: flex-start !important;

        flex-wrap: nowrap !important;

        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;

        height: auto !important;

        max-height: min(540px, 65vh);

        padding: 0 !important;
        margin: 0 !important;

        gap: 0 !important;

        float: none !important;

        background: var(--route-background);
        color: var(--route-text);

        border: none !important;
        border-radius: var(--route-popup-radius);

        box-sizing: border-box;

        font-family: inherit;

        overflow: hidden;
    }

    .yapita-route-popup
    .yapita-route-card * {

        box-sizing: border-box;
    }


    /* ==========================================
       06. COVER
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__cover {

        position: relative !important;

        display: flex !important;
        flex-direction: column !important;

        align-items: center !important;
        justify-content: center !important;

        flex: 0 0 var(--route-cover-height) !important;

        width: 100% !important;
        min-width: 0 !important;

        height: var(--route-cover-height) !important;
        min-height: var(--route-cover-height) !important;
        max-height: var(--route-cover-height) !important;

        padding: 0 !important;
        margin: 0 !important;

        float: none !important;

        background: radial-gradient(
            ellipse at center,
            #ffffff 0%,
            #edf2e8 65%,
            #e0e9d9 100%
        );

        border: none !important;

        overflow: hidden;

        visibility: visible !important;
        opacity: 1 !important;
    }


    /* ==========================================
       07. COVER IMAGE
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__image {

        position: static !important;

        display: block !important;

        flex: 0 1 auto !important;

        width: 100% !important;
        height: 100% !important;

        min-width: 0 !important;
        min-height: 0 !important;

        max-width: 100% !important;
        max-height: 100% !important;

        padding: 18px 24px !important;
        margin: 0 !important;

        float: none !important;

        object-fit: contain !important;
        object-position: center !important;

        background: transparent;

        border: none !important;
        border-radius: 0 !important;

        box-shadow: none !important;

        transform: none !important;

        visibility: visible !important;
        opacity: 1 !important;
    }

    /* Hide empty cover */

    .yapita-route-popup
    .yapita-route-card__cover:empty {

        display: none !important;
    }

    /* Cover without image */

    .yapita-route-popup
    .yapita-route-card__cover:not(:has(img)) {

        flex-basis: 52px !important;

        height: 52px !important;
        min-height: 52px !important;
        max-height: 52px !important;
    }


    /* ==========================================
       08. CATEGORY
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__category {

        position: absolute !important;

        display: inline-flex !important;

        align-items: center;

        top: 10px !important;
        left: 10px !important;

        right: auto !important;
        bottom: auto !important;

        width: auto !important;
        height: auto !important;

        max-width: calc(100% - 65px);

        padding: 6px 11px !important;
        margin: 0 !important;

        background: #ffffff;

        color: #38613d;

        border: none;
        border-radius: 20px;

        font-size: 11px;
        font-weight: 700;

        line-height: 1.3;

        white-space: normal;
        overflow-wrap: anywhere;

        box-shadow:
            0 2px 8px rgba(0, 0, 0, .08);

        visibility: visible !important;
        opacity: 1 !important;

        z-index: 5;
    }


    /* ==========================================
       09. CARD BODY
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__body {

        position: relative !important;

        display: flex !important;
        flex-direction: column !important;

        align-items: stretch !important;
        justify-content: flex-start !important;

        flex: 1 1 auto !important;

        width: 100% !important;
        height: auto !important;

        min-width: 0 !important;
        min-height: 0 !important;

        padding: var(--route-body-padding) !important;
        margin: 0 !important;

        gap: 0 !important;

        float: none !important;

        background: var(--route-background);

        overflow-x: hidden;
        overflow-y: auto;

        overscroll-behavior: contain;

        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;

        -webkit-overflow-scrolling: touch;
    }


    /* ==========================================
       10. TITLE
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__title {

        display: block !important;

        flex: 0 0 auto;

        width: 100%;

        padding: 0 !important;
        margin: 0 0 7px !important;

        color: var(--route-text);

        font-size: var(--route-title-size) !important;
        font-weight: 700 !important;

        line-height: 1.35 !important;

        text-align: left !important;
        text-transform: none !important;

        white-space: normal !important;
        overflow-wrap: anywhere;
    }


    /* ==========================================
       11. SUBTITLE
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__subtitle {

        display: block !important;

        flex: 0 0 auto;

        width: 100%;

        padding: 0 !important;
        margin: 0 0 12px !important;

        color: #987025;

        font-size: 12px;
        font-weight: 500;
        font-style: italic;

        line-height: 1.5;

        white-space: normal;
        overflow-wrap: anywhere;
    }


    /* ==========================================
       12. SUBCATEGORY
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__subcategory {

        display: inline-flex !important;

        align-items: center;
        align-self: flex-start;

        flex: 0 0 auto;

        width: auto !important;
        max-width: 100%;

        padding: 6px 10px !important;
        margin: 0 0 12px !important;

        background: #f0f3f8;

        color: #475569;

        border: none;
        border-radius: 6px;

        font-size: 11px;
        font-weight: 600;

        line-height: 1.4;

        white-space: normal;
        overflow-wrap: anywhere;
    }


    /* ==========================================
       13. DESCRIPTION
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__description {

        display: block !important;

        position: relative;

        flex: 0 0 auto;

        width: 100% !important;

        height: auto !important;
        min-height: 0 !important;

        max-height: var(--route-description-height);

        padding: 12px 5px 5px 0 !important;
        margin: 0 !important;

        color: var(--route-text-secondary);

        border-top: 1px solid #edf0f4;

        font-size: var(--route-description-size);
        font-weight: 400;

        line-height: 1.7;

        text-align: left;

        white-space: pre-line !important;
        overflow-wrap: anywhere;

        overflow-x: hidden;
        overflow-y: auto;

        overscroll-behavior: contain;

        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;

        -webkit-overflow-scrolling: touch;
    }


    /* ==========================================
       14. ACTIONS
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__actions {

        display: flex !important;
        flex-direction: column !important;

        align-items: stretch;

        flex: 0 0 auto;

        width: 100% !important;

        gap: 8px;

        padding: 0 !important;
        margin: 14px 0 0 !important;
    }


    /* ==========================================
       15. BUTTONS
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__button {

        position: relative;

        display: flex !important;

        align-items: center !important;
        justify-content: center !important;

        flex: 0 0 auto;

        width: 100% !important;
        min-height: var(--route-button-height);

        height: auto !important;

        padding: 10px 12px !important;
        margin: 0 !important;

        gap: 8px;

        border: 1px solid transparent;
        border-radius: 9px;

        font-family: inherit;

        font-size: 13px;
        font-weight: 600;

        line-height: 1.4;

        text-align: center;
        text-transform: none;
        text-decoration: none;

        white-space: normal;

        cursor: pointer;

        touch-action: manipulation;

        -webkit-tap-highlight-color: transparent;

        transition:
            background .2s ease,
            border-color .2s ease,
            transform .15s ease;
    }

    .yapita-route-popup
    .yapita-route-card__button i {

        flex-shrink: 0;

        font-size: 17px;
        line-height: 1;
    }

    .yapita-route-popup
    .yapita-route-card__button span {

        line-height: 1.4;
    }

    .yapita-route-popup
    .yapita-route-card__button--primary {

        background: var(--route-primary);
        color: #ffffff;

        border-color: var(--route-primary);
    }

    .yapita-route-popup
    .yapita-route-card__button--secondary {

        background: #ffffff;

        color: var(--route-primary);

        border-color: var(--route-border);
    }

    .yapita-route-popup
    .yapita-route-card__button:active {

        transform: scale(.98);
    }

    .yapita-route-popup
    .yapita-route-card__button:focus-visible {

        outline: 2px solid var(--route-primary);
        outline-offset: 2px;
    }

    @media (hover: hover) and (pointer: fine) {

        .yapita-route-popup
        .yapita-route-card__button--primary:hover {

            background: var(--route-primary-hover);
        }

        .yapita-route-popup
        .yapita-route-card__button--secondary:hover {

            background: #f1f5f9;
        }
    }


    /* ==========================================
       16. SCROLLBAR
    ========================================== */

    .yapita-route-popup
    .yapita-route-card__body::-webkit-scrollbar,

    .yapita-route-popup
    .yapita-route-card__description::-webkit-scrollbar {

        width: 5px;
    }

    .yapita-route-popup
    .yapita-route-card__body::-webkit-scrollbar-thumb,

    .yapita-route-popup
    .yapita-route-card__description::-webkit-scrollbar-thumb {

        background: #cbd5e1;

        border-radius: 10px;
    }

    .yapita-route-popup
    .yapita-route-card__body::-webkit-scrollbar-track,

    .yapita-route-popup
    .yapita-route-card__description::-webkit-scrollbar-track {

        background: transparent;
    }


    /* ==========================================
       17. RESPONSIVE: PC
       >= 1024px
    ========================================== */

    @media (min-width: 1024px) {

        .yapita-route-popup {

            --route-popup-width: 360px;

            --route-cover-height: 180px;

            --route-body-padding: 16px;

            --route-title-size: 18px;

            --route-description-size: 13px;

            --route-description-height: 150px;

            --route-button-height: 44px;
        }
    }


    /* ==========================================
       18. RESPONSIVE: TABLET
       768px - 1023px
    ========================================== */

    @media (min-width: 768px) and (max-width: 1023px) {

        .yapita-route-popup {

            --route-popup-width: 320px;

            --route-cover-height: 155px;

            --route-body-padding: 14px;

            --route-title-size: 17px;

            --route-description-size: 13px;

            --route-description-height: 130px;

            --route-button-height: 46px;
        }

        .yapita-route-popup
        .leaflet-popup-close-button {

            width: 40px !important;
            height: 40px !important;
        }
    }


    /* ==========================================
       19. RESPONSIVE: MOBILE
       <= 767px
    ========================================== */

    @media (max-width: 767px) {

        .yapita-route-popup {

            --route-popup-width:
                min(300px, calc(100vw - 32px));

            --route-popup-radius: 14px;

            --route-cover-height: 130px;

            --route-body-padding: 12px;

            --route-title-size: 16px;

            --route-description-size: 13px;

            --route-description-height: none;

            --route-button-height: 46px;
        }

        .yapita-route-popup
        .yapita-route-card {

            max-height: min(460px, 60vh);
            max-height: min(460px, 60dvh);
        }

        .yapita-route-popup
        .yapita-route-card__image {

            padding: 12px 20px !important;
        }

        .yapita-route-popup
        .yapita-route-card__category {

            top: 8px !important;
            left: 8px !important;

            font-size: 10px;
        }

        .yapita-route-popup
        .yapita-route-card__subtitle {

            font-size: 11px;
        }

        .yapita-route-popup
        .yapita-route-card__subcategory {

            font-size: 10px;
        }

        .yapita-route-popup
        .leaflet-popup-close-button {

            top: 6px !important;
            right: 6px !important;

            width: 44px !important;
            height: 44px !important;
        }

        .yapita-route-popup
        .yapita-route-card__actions {

            margin-top: 12px !important;
        }
    }


    /* ==========================================
       20. ACCESSIBILITY
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .yapita-route-marker__content,

        .yapita-route-popup
        .yapita-route-card__button {

            transition: none !important;
        }
    }

</style>
