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
