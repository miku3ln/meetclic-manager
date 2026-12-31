<style>
    /* ==========================================
   YAPITA - LAYOUT GLOBAL
========================================== */


    /* ==========================================
       1. VARIABLES GLOBALES
    ========================================== */

    :root {

        /* IDENTIDAD VISUAL */

        --yapita-color-primary: #4354E9;
        --yapita-color-primary-dark: #2939C6;
        --yapita-color-primary-soft: #EEF0FF;

        --yapita-color-secondary: #FFD124;
        --yapita-color-secondary-dark: #E8B600;

        /* SUPERFICIES */

        --yapita-color-white: #FFFFFF;
        --yapita-color-background: #F5F6FA;
        --yapita-color-text: #172554;
        --yapita-color-muted: #687085;
        --yapita-color-border: #E5E7EB;

        /* ESTADOS */

        --yapita-color-success: #198754;
        --yapita-color-danger: #DC3545;
        --yapita-color-warning: #FFC107;
        --yapita-color-info: #0DCAF0;

        /* MODALIDAD: COMPRA */

        --yapita-color-shopping: #C21867;
        --yapita-color-shopping-soft: #FCE0EB;
        --yapita-color-shopping-border: #E95492;

        /* MODALIDAD: QUÉ HACER */

        --yapita-color-events: #A56800;
        --yapita-color-events-soft: #FFF2D1;
        --yapita-color-events-border: #E8AF36;

        /* MODALIDAD: DÓNDE IR */

        --yapita-color-routes: #234BCC;
        --yapita-color-routes-soft: #E2EBFC;
        --yapita-color-routes-border: #6489E9;

        /* TIPOGRAFÍA */

        --yapita-font-family: 'Poppins',
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        sans-serif;

        --yapita-font-xs: 11px;
        --yapita-font-sm: 12px;
        --yapita-font-md: 14px;
        --yapita-font-lg: 16px;
        --yapita-font-xl: 20px;

        --yapita-font-weight-normal: 400;
        --yapita-font-weight-medium: 500;
        --yapita-font-weight-semibold: 600;
        --yapita-font-weight-bold: 700;

        /* ESPACIADOS */

        --yapita-spacing-xs: 4px;
        --yapita-spacing-sm: 8px;
        --yapita-spacing-md: 12px;
        --yapita-spacing-lg: 16px;
        --yapita-spacing-xl: 24px;
        --yapita-spacing-xxl: 32px;

        /* BORDES REDONDEADOS */

        --yapita-radius-xs: 4px;
        --yapita-radius-sm: 8px;
        --yapita-radius-md: 12px;
        --yapita-radius-lg: 18px;
        --yapita-radius-xl: 24px;
        --yapita-radius-pill: 999px;

        /* SOMBRAS */

        --yapita-shadow-sm: 0 2px 8px rgba(23, 37, 84, .08);

        --yapita-shadow-md: 0 4px 12px rgba(23, 37, 84, .12);

        --yapita-shadow-floating: 0 4px 16px rgba(23, 37, 84, .16);

        --yapita-shadow-dropdown: 0 8px 28px rgba(23, 37, 84, .18);

        /* ZONAS SEGURAS DEL DISPOSITIVO */

        --yapita-safe-top: env(safe-area-inset-top, 0px);

        --yapita-safe-right: env(safe-area-inset-right, 0px);

        --yapita-safe-bottom: env(safe-area-inset-bottom, 0px);

        --yapita-safe-left: env(safe-area-inset-left, 0px);

        /* DIMENSIONES */

        --yapita-screen-height: 100vh;

        --yapita-header-offset: 16px;

        --yapita-logo-size: 72px;

        --yapita-control-height: 44px;

        /* CAPAS DE LA INTERFAZ */

        --yapita-z-content: 0;
        --yapita-z-floating: 100;
        --yapita-z-navigation: 150;
        --yapita-z-header: 200;
        --yapita-z-dropdown: 250;
        --yapita-z-aside: 300;
        --yapita-z-overlay: 400;
        --yapita-z-modal: 500;
        --yapita-z-toast: 600;

        /* ANIMACIONES */

        --yapita-transition-fast: 120ms ease;
        --yapita-transition: 180ms ease;
        --yapita-transition-slow: 300ms ease;

    }


    /* ==========================================
       2. ALTURA DINÁMICA DEL NAVEGADOR
    ========================================== */

    @supports (height: 100dvh) {

        :root {
            --yapita-screen-height: 100dvh;
        }

    }


    /* ==========================================
       3. RESET GENERAL
    ========================================== */

    html {

        margin: 0;
        padding: 0;

        width: 100%;
        min-height: 100%;

    }

    body.yapita-layout {

        margin: 0;
        padding: 0;

        width: 100%;

        min-height: var(--yapita-screen-height);

        background-color: var(--yapita-color-background);

        color: var(--yapita-color-text);

        font-family: var(--yapita-font-family);

        font-size: var(--yapita-font-md);

        font-weight: var(--yapita-font-weight-normal);

        line-height: 1.5;

        -webkit-tap-highlight-color: transparent;

        -webkit-text-size-adjust: 100%;

    }

    .yapita-layout *,
    .yapita-layout *::before,
    .yapita-layout *::after {

        box-sizing: border-box;

    }

    .yapita-layout button,
    .yapita-layout input,
    .yapita-layout textarea,
    .yapita-layout select {

        font-family: inherit;

    }

    .yapita-layout button {

        cursor: pointer;

    }

    .yapita-layout button:disabled {

        cursor: not-allowed;

    }

    .yapita-layout [hidden] {

        display: none !important;

    }


    /* ==========================================
       4. CONTENEDOR DE APLICACIÓN
    ========================================== */

    .yapita-layout__app {

        position: relative;

        display: flex;

        flex-direction: column;

        width: 100%;

        min-height: var(--yapita-screen-height);

        isolation: isolate;

    }


    /* ==========================================
       5. CONTENIDO PRINCIPAL
    ========================================== */

    .yapita-layout__main {

        position: relative;

        display: flex;

        flex-direction: column;

        flex: 1 1 auto;

        width: 100%;

        min-width: 0;
        min-height: 0;

        z-index: var(--yapita-z-content);

        isolation: isolate;

    }


    /* ==========================================
       6. MODO MAPA
    ========================================== */

    body.yapita-layout--map {

        width: 100%;

        height: var(--yapita-screen-height);

        min-height: 0;

        overflow: hidden;

        overscroll-behavior: none;

    }

    html:has(body.yapita-layout--map) {

        overflow: hidden;

        overscroll-behavior: none;

    }

    .yapita-layout--map .yapita-layout__app {

        width: 100%;

        height: 100%;

        min-height: 0;

        overflow: hidden;

    }

    .yapita-layout--map .yapita-layout__main {

        flex: 1 1 0;

        width: 100%;

        min-height: 0;

        overflow: hidden;

    }


    /* ==========================================
       7. MODO PÁGINA CON SCROLL
    ========================================== */

    body.yapita-layout--page {

        height: auto;

        min-height: var(--yapita-screen-height);

        overflow-x: hidden;
        overflow-y: auto;

    }

    .yapita-layout--page .yapita-layout__app {

        min-height: var(--yapita-screen-height);

    }

    .yapita-layout--page .yapita-layout__main {

        padding-top: calc(
            var(--yapita-safe-top)
            + var(--yapita-logo-size)
            + (var(--yapita-header-offset) * 2)
        );

        padding-bottom: var(--yapita-safe-bottom);

    }


    /* ==========================================
       8. HEADER FLOTANTE
    ========================================== */

    .yapita-header {

        position: absolute;

        top: calc(
            var(--yapita-safe-top)
            + var(--yapita-header-offset)
        );

        left: calc(
            var(--yapita-safe-left)
            + var(--yapita-header-offset)
        );

        right: calc(
            var(--yapita-safe-right)
            + var(--yapita-header-offset)
        );

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: var(--yapita-spacing-md);

        background: transparent;

        z-index: var(--yapita-z-header);

        pointer-events: none;

    }


    /* ==========================================
       9. LOGOTIPO
    ========================================== */

    .yapita-header__brand {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        width: var(--yapita-logo-size);

        height: var(--yapita-logo-size);

        flex-shrink: 0;

        padding: 5px;


        text-decoration: none;

        pointer-events: auto;

        transition: transform var(--yapita-transition),
        box-shadow var(--yapita-transition);

    }

    .yapita-header__brand:active {

        transform: scale(.96);

    }

    .yapita-header__logo {

        display: block;

        width: 100%;
        height: 100%;

        max-width: 100%;
        max-height: 100%;

        object-fit: contain;

        user-select: none;

        -webkit-user-drag: none;

    }


    /* ==========================================
       10. ACCIONES DEL HEADER
    ========================================== */

    .yapita-header__actions {

        display: flex;

        align-items: center;

        justify-content: flex-end;

        flex-wrap: nowrap;

        gap: var(--yapita-spacing-sm);

        min-width: 0;

        pointer-events: none;

    }

    .yapita-header__actions > * {

        pointer-events: auto;

    }

</style>
<style id="accounts">
    /* ==========================================
       YAPITA ACCOUNT
    ========================================== */

    .yapita-account {

        position: relative;

        display: flex;

        flex-shrink: 0;

        pointer-events: auto;

    }


    /* ==========================================
       BOTÓN PRINCIPAL
    ========================================== */

    .yapita-account__trigger {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        min-height: var(--yapita-control-height);

        padding: 7px 13px;

        background: var(--yapita-color-white);

        color: var(--yapita-color-primary);

        border: 1px solid rgba(255, 255, 255, .85);

        border-radius: var(--yapita-radius-pill);

        box-shadow: var(--yapita-shadow-floating);

        text-decoration: none;

        white-space: nowrap;

        cursor: pointer;

        transition: background-color var(--yapita-transition),
        transform var(--yapita-transition);

    }

    .yapita-account__trigger:hover,
    .yapita-account__trigger.show {

        background-color: var(--yapita-color-primary-soft);

        color: var(--yapita-color-primary);

    }

    .yapita-account__trigger:active {

        transform: scale(.97);

    }

    .yapita-account__trigger-icon {

        font-size: 23px;

        line-height: 1;

    }

    .yapita-account__trigger-text {

        font-size: 13px;

        font-weight: var(--yapita-font-weight-semibold);

        line-height: 1.2;

    }

    .yapita-account__trigger-arrow {

        font-size: 11px;

        transition: transform var(--yapita-transition);

    }

    .yapita-account__trigger.show
    .yapita-account__trigger-arrow {

        transform: rotate(180deg);

    }


    /* ==========================================
       AVATAR
    ========================================== */

    .yapita-account__avatar {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 28px;

        height: 28px;

        overflow: hidden;

        background-color: var(--yapita-color-primary-soft);

        color: var(--yapita-color-primary);

        border-radius: 50%;

        font-size: 18px;

    }

    .yapita-account__avatar--large {

        width: 48px;

        height: 48px;

        font-size: 27px;

    }

    .yapita-account__avatar-image {

        display: block;

        width: 100%;

        height: 100%;

        object-fit: cover;

    }


    /* ==========================================
       DROPDOWN
    ========================================== */

    .yapita-account__menu {

        width: 286px;

        max-width: calc(
            100vw
            - var(--yapita-safe-left)
            - var(--yapita-safe-right)
            - 24px
        );

        max-height: calc(
            var(--yapita-screen-height)
            - var(--yapita-safe-top)
            - var(--yapita-safe-bottom)
            - 110px
        );

        margin-top: 8px;

        padding: 8px;

        overflow-y: auto;

        overscroll-behavior: contain;

        background-color: var(--yapita-color-white);

        border: 1px solid var(--yapita-color-border);

        border-radius: var(--yapita-radius-lg);

        box-shadow: var(--yapita-shadow-dropdown);

        z-index: var(--yapita-z-dropdown);

    }


    /* ==========================================
       IDENTIDAD DEL USUARIO
    ========================================== */

    .yapita-account__identity {

        display: flex;

        align-items: center;

        gap: 12px;

        padding: 10px 8px 14px;

    }

    .yapita-account__identity-content {

        display: flex;

        flex: 1;

        flex-direction: column;

        min-width: 0;

    }

    .yapita-account__name {

        overflow: hidden;

        text-overflow: ellipsis;

        white-space: nowrap;

        font-size: 14px;

        font-weight: 600;

        color: var(--yapita-color-text);

    }

    .yapita-account__description {

        font-size: 11px;

        color: var(--yapita-color-muted);

    }


    /* ==========================================
       TARJETA DE YAPITAS
    ========================================== */

    .yapita-account__wallet {

        display: flex;

        align-items: center;

        gap: 10px;

        width: 100%;

        margin: 0 0 8px;

        padding: 12px;

        background-color: #FFF3C4;

        color: #805600;

        border: 1px solid rgba(232, 182, 0, .22);

        border-radius: var(--yapita-radius-md);

        text-decoration: none;

        text-align: left;

        cursor: pointer;

        transition: background-color var(--yapita-transition);

    }

    .yapita-account__wallet:hover {

        background-color: #FFEAA0;

        color: #805600;

    }

    .yapita-account__wallet-icon {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 42px;

        height: 42px;

        background-color: var(--yapita-color-secondary);

        color: #805600;

        border-radius: 50%;

        font-size: 24px;

    }

    .yapita-account__wallet-content {

        display: flex;

        flex: 1;

        flex-direction: column;

        min-width: 0;

    }

    .yapita-account__wallet-label {

        font-size: 11px;

        font-weight: 500;

    }

    .yapita-account__wallet-balance {

        overflow-wrap: anywhere;

        font-size: 20px;

        font-weight: 700;

        line-height: 1.3;

    }


    /* ==========================================
       OPCIONES
    ========================================== */

    .yapita-account__options {

        display: flex;

        flex-direction: column;

        gap: 2px;

    }

    .yapita-account__option {

        display: flex;

        align-items: center;

        gap: 12px;

        width: 100%;

        min-height: 43px;

        padding: 9px 10px;

        background-color: transparent;

        color: var(--yapita-color-text);

        border: 0;

        border-radius: var(--yapita-radius-sm);

        white-space: normal;

        text-decoration: none;

        transition: background-color var(--yapita-transition),
        color var(--yapita-transition);

    }

    .yapita-account__option:hover,
    .yapita-account__option:focus,
    .yapita-account__option:active {

        background-color: var(--yapita-color-primary-soft);

        color: var(--yapita-color-primary);

    }

    .yapita-account__option-icon {

        flex-shrink: 0;

        width: 21px;

        color: var(--yapita-color-primary);

        font-size: 18px;

        text-align: center;

    }

    .yapita-account__option-label {

        flex: 1;

        font-size: 13px;

        font-weight: 500;

    }


    /* ==========================================
       SEPARADOR
    ========================================== */

    .yapita-account__divider {

        height: 1px;

        margin: 8px 4px;

        background-color: var(--yapita-color-border);

    }


    /* ==========================================
       CERRAR SESIÓN
    ========================================== */

    .yapita-account__logout-form {

        margin: 0;

    }

    .yapita-account__option--danger,
    .yapita-account__option--danger
    .yapita-account__option-icon {

        color: var(--yapita-color-danger);

    }

    .yapita-account__option--danger:hover,
    .yapita-account__option--danger:focus,
    .yapita-account__option--danger:active {

        background-color: #FFF0F1;

        color: var(--yapita-color-danger);

    }


    /* ==========================================
       ACCESIBILIDAD
    ========================================== */

    .yapita-account__trigger:focus-visible,
    .yapita-account__wallet:focus-visible,
    .yapita-account__option:focus-visible {

        outline: 2px solid var(--yapita-color-primary);

        outline-offset: 2px;

    }


    /* ==========================================
       RESPONSIVE - MÓVIL
    ========================================== */

    @media (max-width: 575.98px) {


        .yapita-account__trigger {

            gap: 6px;

            padding: 6px 10px;

        }

        .yapita-account__trigger-icon {

            font-size: 21px;

        }

        .yapita-account__trigger-text {

            font-size: 12px;

        }

        .yapita-account__trigger--authenticated
        .yapita-account__trigger-text {

            display: none;

        }

        .yapita-account__menu {

            width: 270px;

        }

    }


    /* ==========================================
       RESPONSIVE - MÓVILES PEQUEÑOS
    ========================================== */

    @media (max-width: 359.98px) {

        .yapita-account__trigger--guest
        .yapita-account__trigger-text {

            font-size: 11px;

        }

        .yapita-account__trigger {

            padding: 6px 8px;

        }

    }


    /* ==========================================
       MOVIMIENTO REDUCIDO
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .yapita-account * {

            transition: none !important;

        }

    }
</style>

<style
    id="yapita-account-progress-css"
    data-module="home"
    data-component="account"
>

    /* ==========================================
       INVITACIÓN VISUAL - USUARIO INVITADO
    ========================================== */

    .yapita-account__trigger--guest {
        position: relative;
        aspect-ratio: 1;
        padding: 0;
        width: var(--yapita-control-height, 44px);
        border-radius: 50%;
        overflow: visible;
    }

    .yapita-account__trigger--guest::before {
        content: '';
        position: absolute;
        inset: -3px;
        border: 2px solid
        var(--yapita-color-secondary, #FFD600);
        border-radius: 50%;
        pointer-events: none;
        animation: yapita-account-invitation 2s ease-out 3;
        animation-fill-mode: forwards;
    }

    .yapita-account__trigger--guest.show::before {
        animation: none;
        opacity: 0;
    }

    .yapita-account__invitation-dot {
        position: absolute;
        top: 0;
        right: 0;
        width: 12px;
        height: 12px;
        background: var(--yapita-color-secondary, #FFD600);
        border: 2px solid #FFFFFF;
        border-radius: 50%;
        pointer-events: none;
    }

    @keyframes yapita-account-invitation {

        0% {
            opacity: 1;
            transform: scale(1);
        }

        100% {
            opacity: 0;
            transform: scale(1.45);
        }

    }


    /* ==========================================
       DROPDOWN INVITADO
    ========================================== */

    .yapita-account__menu--guest {
        width: 310px;
        padding: 10px;
    }

    .yapita-account__welcome {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 16px 12px;
        background: #FFF7D4;
        border-radius: var(--yapita-radius-md);
        text-align: center;
    }

    .yapita-account__welcome-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        background: var(--yapita-color-secondary, #FFD600);
        color: var(--yapita-color-primary, #163DCC);
        border-radius: 50%;
        font-size: 27px;
    }

    .yapita-account__welcome-title {
        margin: 0;
        color: var(--yapita-color-primary);
        font-size: 17px;
        font-weight: 700;
        line-height: 1.3;
    }

    .yapita-account__welcome-description {
        margin: 0;
        color: #68604A;
        font-size: 12px;
        line-height: 1.5;
    }


    /* ==========================================
       BENEFICIOS
    ========================================== */

    .yapita-account__benefits {
        display: flex;
        flex-direction: column;
        gap: 13px;
        padding: 15px 4px;
    }

    .yapita-account__benefit {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .yapita-account__benefit-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 38px;
        height: 38px;
        background: #EDF1FF;
        color: var(--yapita-color-primary);
        border-radius: 10px;
        font-size: 19px;
    }

    .yapita-account__benefit-content {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 2px;
    }

    .yapita-account__benefit-content strong {
        color: #202B49;
        font-size: 13px;
        font-weight: 600;
    }

    .yapita-account__benefit-content small {
        color: #73798B;
        font-size: 11px;
        line-height: 1.4;
    }


    /* ==========================================
       BOTONES
    ========================================== */

    .yapita-account__guest-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .yapita-account__button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid transparent;
        border-radius: var(--yapita-radius-md);
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
    }

    .yapita-account__button i {
        font-size: 17px;
    }

    .yapita-account__button--primary {
        background: var(--yapita-color-secondary, #FFD600);
        color: var(--yapita-color-primary, #163DCC);
    }

    .yapita-account__button--primary:hover {
        background: #F4C900;
        color: var(--yapita-color-primary);
    }

    .yapita-account__button--secondary {
        background: #FFFFFF;
        color: var(--yapita-color-primary);
        border-color: var(--yapita-color-primary);
    }

    .yapita-account__button--secondary:hover {
        background: #EDF1FF;
        color: var(--yapita-color-primary);
    }

    .yapita-account__guest-footer {
        margin: 10px 0 3px;
        color: #73798B;
        font-size: 11px;
        line-height: 1.4;
        text-align: center;
    }


    /* ==========================================
       PROGRESO DEL USUARIO
    ========================================== */

    .yapita-account__progress {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin: 8px 0;
    }

    .yapita-account__stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .yapita-account__stat {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        padding: 12px 10px;
        border-radius: var(--yapita-radius-md);
    }

    .yapita-account__stat--completed {
        background: #E8F6EE;
        color: #238653;
    }

    .yapita-account__stat--pending {
        background: #FFF4CC;
        color: #916500;
    }

    .yapita-account__stat i {
        font-size: 20px;
        line-height: 1;
    }

    .yapita-account__stat-value {
        font-size: 25px;
        font-weight: 700;
        line-height: 1.2;
    }

    .yapita-account__stat-label {
        font-size: 11px;
        font-weight: 500;
        line-height: 1.3;
    }


    /* ==========================================
       ÚLTIMAS MISIONES
    ========================================== */

    .yapita-account__missions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .yapita-account__section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .yapita-account__section-title {
        margin: 0;
        color: #202B49;
        font-size: 13px;
        font-weight: 600;
    }

    .yapita-account__section-link {
        padding: 4px;
        color: var(--yapita-color-primary);
        background: transparent;
        border: 0;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }

    .yapita-account__mission-list {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .yapita-account__mission {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 4px;
    }

    .yapita-account__mission-icon {
        flex-shrink: 0;
        color: #238653;
        font-size: 18px;
    }

    .yapita-account__mission-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        min-width: 0;
        gap: 2px;
    }

    .yapita-account__mission-name {
        color: #26334B;
        font-size: 12px;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .yapita-account__mission-status {
        color: #657C6D;
        font-size: 10px;
    }

    .yapita-account__mission-points {
        flex-shrink: 0;
        color: #238653;
        font-size: 13px;
        font-weight: 700;
    }

    .yapita-account__missions-empty {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px;
        background: #F5F7FC;
        border-radius: var(--yapita-radius-md);
        color: #73798B;
        font-size: 12px;
        line-height: 1.4;
    }


    /* ==========================================
       ACCESIBILIDAD
    ========================================== */

    .yapita-account__button:focus-visible,
    .yapita-account__section-link:focus-visible {
        outline: 2px solid var(--yapita-color-primary);
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {

        .yapita-account__trigger--guest::before {
            animation: none !important;
        }

    }

</style>
<style
    id="yapita-status-bar-css"
    data-module="layout"
    data-component="status-bar"
>
    html,
    body.yapita-layout {

        background-color: var(--yapita-background-color, #FFFFFF);

    }

    .yapita-status-bar {

        position: fixed;

        top: 0;
        left: 0;
        right: 0;

        width: 100%;

        height: max(
            12px,
            env(safe-area-inset-top, 0px)
        );

        background-color: var(--yapita-status-bar-color, #2640f9);

        z-index: 1000;

        pointer-events: none;

    }
</style>

<style id="yapita-menu-aside-css">
    /* YAPITA MENU / COMPONENTE AUTÓNOMO */
    .yapita-menu-trigger {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        width: var(--yapita-control-height, 44px);
        height: var(--yapita-control-height, 44px);
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: var(--yapita-color-secondary, #FFD124);
        color: var(--yapita-color-primary-dark, #2939C6);
        font-size: 27px;
        box-shadow: var(--yapita-shadow-floating, 0 4px 16px #17255426);
        pointer-events: auto;
        transition: transform 150ms ease;
    }

    .yapita-menu-trigger:active {
        transform: scale(.95);
    }

    .yapita-menu-trigger:focus-visible,
    .yapita-menu-aside :is(a, button):focus-visible {
        outline: 2px solid var(--yapita-color-primary, #4354E9);
        outline-offset: 2px;
    }

    /* FUERA de #yapita-app: no queda atrapado en el stacking context del mapa. */
    .yapita-menu-aside.offcanvas {
        --yma-primary: var(--yapita-color-primary, #4354E9);
        --yma-dark: var(--yapita-color-text, #172554);
        --yma-soft: var(--yapita-color-primary-soft, #EEF0FF);
        --yma-yellow: var(--yapita-color-secondary, #FFD124);
        --yma-muted: var(--yapita-color-muted, #687085);
        --yma-border: var(--yapita-color-border, #E5E7EB);
        --bs-offcanvas-width: min(86vw, 410px);
        --bs-offcanvas-zindex: 1045;
        --bs-offcanvas-bg: #fff;
        --bs-offcanvas-color: var(--yma-dark);
        --bs-offcanvas-padding-x: 14px;
        --bs-offcanvas-padding-y: 14px;
        --bs-offcanvas-border-width: 0;
        width: var(--bs-offcanvas-width);
        bottom: var(--yma-bottom-offset, 0px);
        max-width: 100%;
        color: var(--yma-dark);
        font-family: var(--yapita-font-family, Poppins, system-ui, sans-serif);
        border: 0;
        border-radius: 24px 0 0 24px;
        box-shadow: -10px 0 30px rgba(23, 37, 84, .14);
        overflow: hidden;
        z-index: var(--bs-offcanvas-zindex);
    }

    .yapita-menu-aside--above-navigation.offcanvas {
        border-bottom-right-radius: 20px;
    }

    .yapita-menu-aside--above-navigation .yapita-menu-aside__footer {
        padding-bottom: 14px;
    }

    .yapita-menu-aside [hidden] {
        display: none !important;
    }

    .yapita-menu-aside__header {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: calc(12px + env(safe-area-inset-top, 0px)) calc(14px + env(safe-area-inset-right, 0px)) 8px 16px;
        background: #fff;
    }

    .yapita-menu-aside__header-home,
    .yapita-menu-aside__header-management {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 10px;
    }

    .yapita-menu-aside__logo {
        width: 64px;
        height: 56px;
        object-fit: contain;
    }

    .yapita-menu-aside__round-button {
        display: grid;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        place-items: center;
        border: 0;
        border-radius: 50%;
        background: #F2F3F7;
        color: var(--yma-dark);
        font-size: 19px;
    }

    .yapita-menu-aside__body.offcanvas-body {
        flex: 1 1 auto;
        min-height: 0;
        padding: 6px calc(14px + env(safe-area-inset-right, 0px)) 16px 14px;
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior-y: contain;
        -webkit-overflow-scrolling: touch;
    }

    .yapita-menu-aside__panel {
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
    }

    .yapita-menu-aside__heading {
        margin: 0;
        color: var(--yma-dark);
        font-size: clamp(17px, 4.6vw, 22px);
        line-height: 1.25;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .yapita-menu-aside__heading--accent::after {
        content: "";
        display: block;
        width: 44px;
        height: 5px;
        margin-top: 7px;
        border-radius: 20px;
        background: var(--yma-yellow);
    }

    .yapita-menu-aside__welcome {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px;
    }

    .yapita-menu-aside__welcome .yapita-menu-aside__heading {
        flex: 1 1 115px;
    }

    .yapita-menu-aside__auth-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 2px;
    }

    .yapita-menu-aside__login {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 44px;
        padding: 7px 12px;
        border: 0;
        border-radius: 999px;
        background: var(--yma-soft);
        color: var(--yma-primary);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .yapita-menu-aside__register {
        display: inline-flex;
        align-items: center;
        min-height: 36px;
        padding: 3px 0;
        border: 0;
        background: none;
        color: var(--yma-primary);
        font-size: 12px;
        font-weight: 600;
        text-decoration: underline;
    }

    .yapita-menu-aside__identity {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .yapita-menu-aside__identity-content {
        flex: 1;
        min-width: 0;
    }

    .yapita-menu-aside__avatar {
        display: grid;
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        place-items: center;
        border-radius: 50%;
        background: var(--yma-soft);
        color: var(--yma-primary);
        overflow: hidden;
        font-size: 27px;
    }

    .yapita-menu-aside__avatar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .yapita-menu-aside__wallet,
    .yapita-menu-aside__manage,
    .yapita-menu-aside__return {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        min-height: 46px;
        padding: 10px 12px;
        border-radius: 14px;
        font-size: 14px;
        line-height: 1.3;
        font-weight: 600;
        text-decoration: none;
    }

    .yapita-menu-aside__wallet {
        border: 0;
        background: var(--yma-yellow);
        color: var(--yma-dark);
        font-size: 18px;
        font-weight: 700;
    }

    .yapita-menu-aside__wallet-content,
    .yapita-menu-aside__manage span {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .yapita-menu-aside__wallet > i:first-child {
        font-size: 23px;
    }

    .yapita-menu-aside__manage {
        border: 1.5px solid var(--yma-primary);
        background: #fff;
        color: var(--yma-primary);
        text-align: left;
    }

    /* GRUPOS, ACCESOS Y SUBMENÚS */
    .yapita-menu-aside__list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .yapita-menu-aside__list--nested {
        padding: 2px 0 3px 9px;
    }

    .yapita-menu-aside__list--nested .yapita-menu-aside__list--nested {
        margin-left: 7px;
        padding-left: 9px;
        border-left: 2px solid var(--yma-border);
    }

    .yapita-menu-aside__item {
        margin: 0;
        padding: 0;
    }

    .yapita-menu-aside__section-title,
    .yapita-menu-aside__group-toggle {
        margin: 0 0 4px;
        border: 0;
        border-radius: 11px;
        background: var(--yma-soft);
        color: var(--yma-dark);
        font-size: 14px;
        font-weight: 700;
    }

    .yapita-menu-aside__section-title {
        padding: 8px 11px;
    }

    .yapita-menu-aside__group-toggle,
    .yapita-menu-aside__link {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        min-height: 44px;
        padding: 9px 11px;
        line-height: 1.35;
        text-align: left;
        text-decoration: none;
    }

    .yapita-menu-aside__group-toggle {
        margin-top: 6px;
    }

    .yapita-menu-aside__group-toggle--nested {
        margin: 0;
        background: transparent;
        border-bottom: 1px solid var(--yma-border);
        border-radius: 0;
    }

    .yapita-menu-aside__link {
        border: 0;
        border-bottom: 1px solid var(--yma-border);
        background: transparent;
        color: var(--yma-dark);
        font-size: 13px;
        font-weight: 500;
    }

    .yapita-menu-aside__link--highlight {
        background: #FFF3C8;
        border-radius: 11px;
        border-bottom-color: transparent;
        font-weight: 700;
    }

    .yapita-menu-aside__link--active {
        background: var(--yma-soft);
        color: var(--yma-primary);
        border-radius: 11px;
        box-shadow: inset 3px 0 var(--yma-primary);
    }

    .yapita-menu-aside__icon {
        flex: 0 0 23px;
        font-size: 21px;
        text-align: center;
        color: var(--yma-primary);
    }

    .yapita-menu-aside__item-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .yapita-menu-aside__description {
        color: var(--yma-muted);
        font-size: 11px;
        font-weight: 400;
    }

    .yapita-menu-aside__chevron {
        flex: 0 0 12px;
        font-size: 13px;
        transition: transform 160ms ease;
    }

    .yapita-menu-aside__group-toggle[aria-expanded="true"] > .yapita-menu-aside__chevron {
        transform: rotate(180deg);
    }

    .yapita-menu-aside__logout-form {
        margin: 0;
        border-top: 1px solid var(--yma-border);
    }

    .yapita-menu-aside__logout {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        min-height: 44px;
        padding: 10px 11px;
        border: 0;
        background: transparent;
        color: var(--yapita-color-danger, #DC3545);
        font-size: 14px;
        font-weight: 600;
        text-align: left;
    }

    .yapita-menu-aside__logout i {
        font-size: 22px;
    }

    .yapita-menu-aside__footer {
        flex: 0 0 auto;
        padding: 10px calc(14px + env(safe-area-inset-right, 0px)) calc(14px + env(safe-area-inset-bottom, 0px)) 14px;
        border-top: 1px solid var(--yma-border);
        background: #fff;
    }

    .yapita-menu-aside__return {
        border: 0;
        background: var(--yma-primary);
        color: #fff;
    }

    @media (hover: hover) {
        .yapita-menu-aside__link:hover,
        .yapita-menu-aside__group-toggle--nested:hover {
            background: var(--yma-soft);
            color: var(--yma-primary);
        }

        .yapita-menu-aside__return:hover {
            background: var(--yapita-color-primary-dark, #2939C6);
        }
    }

    /* Los tres controles superiores caben en pantallas estrechas. */
    @media (max-width: 575.98px) {
        .yapita-header__actions:has(.yapita-menu-trigger) {
            gap: 6px;
        }

        .yapita-header__actions:has(.yapita-menu-trigger) .yapita-account__trigger-text {
            display: none;
        }

        .yapita-header__actions:has(.yapita-menu-trigger) .yapita-account__trigger {
            min-width: 44px;
            padding-inline: 8px;
        }
    }

    @media (max-width: 359.98px) {
        .yapita-menu-aside.offcanvas {
            --bs-offcanvas-width: min(93vw, 410px);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .yapita-menu-trigger, .yapita-menu-aside__chevron {
            transition: none;
        }
    }
</style>
<style id="menu-top">


    /* ==========================================
       11. SELECTOR DE IDIOMA
    ========================================== */

    .yapita-language {

        position: relative;

        display: block;

        flex-shrink: 0;

        margin: 0;

    }


    /* ==========================================
       12. BOTÓN SELECTOR DE IDIOMA
    ========================================== */

    .yapita-language__trigger {

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        min-height: var(--yapita-control-height);

        padding: 8px 14px;

        background-color: var(--yapita-color-white);

        color: var(--yapita-color-primary);

        border: 1px solid rgba(255, 255, 255, .85);

        border-radius: var(--yapita-radius-pill);

        box-shadow: var(--yapita-shadow-floating);

        cursor: pointer;

        list-style: none;

        white-space: nowrap;

        user-select: none;

        transition: background-color var(--yapita-transition),
        box-shadow var(--yapita-transition),
        transform var(--yapita-transition);

    }

    .yapita-language__trigger::-webkit-details-marker {

        display: none;

    }

    .yapita-language__trigger::marker {

        content: '';

    }

    .yapita-language__trigger:active {

        transform: scale(.97);

    }

    .yapita-language[open] .yapita-language__trigger {

        background-color: var(--yapita-color-primary-soft);

        border-color: rgba(67, 84, 233, .15);

    }


    /* ==========================================
       13. BANDERA DEL IDIOMA
    ========================================== */

    .yapita-language__flag {

        display: block;

        width: 25px;
        height: 25px;

        flex-shrink: 0;

        border-radius: 50%;

        object-fit: cover;

        background-color: var(--yapita-color-background);

        user-select: none;

        -webkit-user-drag: none;

    }


    /* ==========================================
       14. CÓDIGO DEL IDIOMA
    ========================================== */

    .yapita-language__code {

        display: inline-block;

        color: var(--yapita-color-primary);

        font-size: var(--yapita-font-md);

        font-weight: var(--yapita-font-weight-semibold);

        line-height: 1;

    }


    /* ==========================================
       15. FLECHA DEL SELECTOR
    ========================================== */

    .yapita-language__arrow {

        display: block;

        flex-shrink: 0;

        width: 8px;
        height: 8px;

        margin-left: 2px;

        border-right: 2px solid var(--yapita-color-primary);

        border-bottom: 2px solid var(--yapita-color-primary);

        transform: translateY(-2px) rotate(45deg);

        transition: transform var(--yapita-transition);

    }

    .yapita-language[open] .yapita-language__arrow {

        transform: translateY(2px) rotate(225deg);

    }


    /* ==========================================
       16. DROPDOWN DE IDIOMAS
    ========================================== */

    .yapita-language__dropdown {

        position: absolute;

        top: calc(100% + 10px);

        right: 0;

        display: flex;

        flex-direction: column;

        gap: 3px;

        width: 220px;

        max-width: calc(
            100vw
            - var(--yapita-safe-left)
            - var(--yapita-safe-right)
            - 24px
        );

        padding: 6px;

        background-color: var(--yapita-color-white);

        border: 1px solid var(--yapita-color-border);

        border-radius: var(--yapita-radius-lg);

        box-shadow: var(--yapita-shadow-dropdown);

        z-index: var(--yapita-z-dropdown);

        transform-origin: top right;

    }

    .yapita-language:not([open])
    .yapita-language__dropdown {

        display: none;

    }

    .yapita-language[open]
    .yapita-language__dropdown {

        animation: yapita-language-dropdown-in var(--yapita-transition);

    }


    /* ==========================================
       17. OPCIONES DE IDIOMA
    ========================================== */

    .yapita-language__option {

        display: flex;

        align-items: center;

        gap: 10px;

        width: 100%;

        min-height: 46px;

        padding: 8px 10px;

        background-color: transparent;

        color: var(--yapita-color-text);

        border: 1px solid transparent;

        border-radius: var(--yapita-radius-md);

        text-decoration: none;

        transition: background-color var(--yapita-transition),
        color var(--yapita-transition),
        border-color var(--yapita-transition);

    }

    .yapita-language__option:visited {

        color: var(--yapita-color-text);

    }

    .yapita-language__option:active {

        background-color: var(--yapita-color-primary-soft);

    }


    /* ==========================================
       18. IDIOMA ACTIVO
    ========================================== */

    .yapita-language__option.is-active {

        background-color: var(--yapita-color-primary-soft);

        color: var(--yapita-color-primary);

        border-color: rgba(67, 84, 233, .10);

        font-weight: var(--yapita-font-weight-semibold);

    }

    .yapita-language__option.is-active:visited {

        color: var(--yapita-color-primary);

    }


    /* ==========================================
       19. NOMBRE DEL IDIOMA
    ========================================== */

    .yapita-language__name {

        flex: 1;

        min-width: 0;

        overflow: hidden;

        text-overflow: ellipsis;

        white-space: nowrap;

        font-size: var(--yapita-font-md);

        line-height: 1.4;

    }


    /* ==========================================
       20. CÓDIGO SECUNDARIO
    ========================================== */

    .yapita-language__option-code {

        flex-shrink: 0;

        font-size: var(--yapita-font-xs);

        font-weight: var(--yapita-font-weight-medium);

        color: var(--yapita-color-muted);

    }

    .yapita-language__option.is-active
    .yapita-language__option-code {

        color: var(--yapita-color-primary);

    }


    /* ==========================================
       21. INDICADOR DE SELECCIÓN
    ========================================== */

    .yapita-language__check {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 18px;
        height: 18px;

        background-color: var(--yapita-color-primary);

        color: var(--yapita-color-white);

        border-radius: 50%;

        font-size: 11px;

        font-weight: var(--yapita-font-weight-bold);

        line-height: 1;

    }


    /* ==========================================
       22. ESTADOS HOVER
       Solo dispositivos con mouse
    ========================================== */

    @media (hover: hover) and (pointer: fine) {

        .yapita-header__brand:hover {

            transform: translateY(-2px);


        }

        .yapita-language__trigger:hover {

            background-color: var(--yapita-color-primary-soft);

        }

        .yapita-language__option:hover {

            background-color: var(--yapita-color-primary-soft);

            color: var(--yapita-color-primary);

        }

    }


    /* ==========================================
       23. ACCESIBILIDAD
    ========================================== */

    .yapita-header__brand:focus-visible,
    .yapita-language__trigger:focus-visible,
    .yapita-language__option:focus-visible {

        outline: 3px solid var(--yapita-color-primary);

        outline-offset: 3px;

    }


    /* ==========================================
       24. ANIMACIONES
    ========================================== */

    @keyframes yapita-language-dropdown-in {

        from {

            opacity: 0;

            transform: translateY(-6px) scale(.97);

        }

        to {

            opacity: 1;

            transform: translateY(0) scale(1);

        }

    }


    /* ==========================================
       25. RESPONSIVE - MÓVIL
    ========================================== */

    @media (max-width: 575.98px) {

        :root {

            --yapita-header-offset: 12px;

            --yapita-logo-size: 60px;

            --yapita-control-height: 44px;

        }

        .yapita-header {

            gap: var(--yapita-spacing-sm);

        }

        .yapita-header__brand {

            padding: 4px;

            border-radius: 16px;

        }

        .yapita-header__actions {

            gap: 6px;

        }

        .yapita-language__trigger {

            gap: 6px;

            padding: 8px 11px;

        }

        .yapita-language__flag {

            width: 23px;
            height: 23px;

        }

        .yapita-language__code {

            font-size: 13px;

        }

        .yapita-language__dropdown {

            width: 205px;

        }

    }


    /* ==========================================
       26. RESPONSIVE - MÓVILES PEQUEÑOS
    ========================================== */

    @media (max-width: 359.98px) {

        :root {

            --yapita-header-offset: 8px;

            --yapita-logo-size: 54px;

        }

        .yapita-language__trigger {

            padding: 6px 10px;

        }

        .yapita-language__flag {

            width: 22px;
            height: 22px;

        }

        .yapita-language__dropdown {

            width: 190px;

        }

    }


    /* ==========================================
       27. RESPONSIVE - TABLET
    ========================================== */

    @media (min-width: 768px) {

        :root {

            --yapita-header-offset: 18px;

            --yapita-logo-size: 76px;

            --yapita-control-height: 46px;

        }

    }


    /* ==========================================
       28. RESPONSIVE - ESCRITORIO
    ========================================== */

    @media (min-width: 1200px) {

        :root {

            --yapita-header-offset: 20px;

            --yapita-logo-size: 82px;

            --yapita-control-height: 46px;

        }

        .yapita-language__trigger {

            padding: 10px 16px;

        }

        .yapita-language__dropdown {

            width: 230px;

        }

    }


    /* ==========================================
       29. RESPONSIVE - ORIENTACIÓN HORIZONTAL
    ========================================== */

    @media (orientation: landscape)
    and (max-height: 500px) {

        :root {

            --yapita-header-offset: 8px;

            --yapita-logo-size: 54px;

        }

        .yapita-language__dropdown {

            max-height: 180px;

            overflow-y: auto;

            overscroll-behavior: contain;

        }

    }


    /* ==========================================
       30. ACCESIBILIDAD - MOVIMIENTO REDUCIDO
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .yapita-header *,
        .yapita-header *::before,
        .yapita-header *::after {

            animation: none !important;

            transition: none !important;

        }

    }
</style>
