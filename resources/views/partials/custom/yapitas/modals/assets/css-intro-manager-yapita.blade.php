
<style>
    /* ==========================================
       YAPITA DISCOVERY MODAL
    ========================================== */

    .yapita-discovery-modal {
        --ydm-primary: #304cf4;
        --ydm-primary-dark: #172fbd;
        --ydm-yellow: #ffcc00;
        --ydm-text: #172554;
        --ydm-muted: #64748b;
        --ydm-radius: 24px;

        --ydm-logo-width: 160px;
        --ydm-logo-overlap: 55px;
    }

    /* ==========================================
       DIALOG
    ========================================== */

    .yapita-discovery-modal__dialog {
        position: relative;

        width: min(440px, calc(100% - 28px));
        max-width: 440px;

        /* Space for floating logo */
        margin: 70px auto 20px;
    }

    /* ==========================================
       CONTENT - FLOATING ELEMENT CONTAINER
    ========================================== */

    .yapita-discovery-modal__content {
        position: relative;

        display: block;

        /* Required for floating logo */
        overflow: visible;

        border: 0;
        border-radius: var(--ydm-radius);

        background: transparent;

        box-shadow: 0 24px 65px rgba(12, 25, 65, .25);
    }

    /* ==========================================
       PANEL - ROUNDED AND SCROLLABLE CONTENT
    ========================================== */

    .yapita-discovery-modal__panel {
        position: relative;

        width: 100%;
        max-height: calc(100dvh - 110px);

        overflow-y: auto;
        overflow-x: hidden;

        border-radius: var(--ydm-radius);

        background: #ffffff;

        overscroll-behavior-y: contain;
        -webkit-overflow-scrolling: touch;

        scrollbar-width: thin;
        scrollbar-color: #c5cce0 transparent;
    }

    .yapita-discovery-modal__panel::-webkit-scrollbar {
        width: 4px;
    }

    .yapita-discovery-modal__panel::-webkit-scrollbar-thumb {
        background: #c5cce0;
        border-radius: 10px;
    }

    /* ==========================================
       FLOATING OFFICIAL YAPITA LOGO
    ========================================== */

    .yapita-discovery-modal__logo {
        position: absolute;

        top: calc(-1 * var(--ydm-logo-overlap));
        left: 50%;

        transform: translateX(-50%);

        z-index: 20;

        display: flex;
        align-items: center;
        justify-content: center;

        width: var(--ydm-logo-width);
        max-width: 45%;

        pointer-events: none;
    }

    .yapita-discovery-modal__logo-image {
        display: block;

        width: 100%;
        height: auto;

        object-fit: contain;

        filter: drop-shadow(
            0 5px 10px rgba(0, 0, 0, .20)
        );
    }

    /* ==========================================
       HERO
    ========================================== */

    .yapita-discovery-modal__hero {
        position: relative;
        isolation: isolate;

        width: 100%;

        padding: 0;

        background: #dceaff;
    }

    /* ==========================================
       HERO IMAGE
    ========================================== */

    .yapita-discovery-modal__hero-image {
        display: block;

        width: 100%;
        height: auto;

        aspect-ratio: 685 / 275;

        object-fit: cover;
        object-position: center;
    }

    /* ==========================================
       CLOSE BUTTON
    ========================================== */

    .yapita-discovery-modal__close {
        position: absolute;

        top: 12px;
        right: 12px;

        z-index: 10;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 36px;
        height: 36px;

        padding: 0;

        background: #ffffff;

        border: 0;
        border-radius: 50%;

        color: var(--ydm-primary-dark);
        font-size: 17px;

        cursor: pointer;

        box-shadow: 0 3px 12px rgba(0, 0, 0, .15);

        transition:
            background-color .2s ease,
            color .2s ease;
    }

    .yapita-discovery-modal__close:hover {
        background: #eef2ff;
        color: var(--ydm-primary);
    }

    /* ==========================================
       BODY
    ========================================== */

    .yapita-discovery-modal__body {
        display: flex;
        flex-direction: column;

        gap: 16px;

        padding: 22px 24px 26px;

        text-align: center;
    }

    /* ==========================================
       TITLE
    ========================================== */

    .yapita-discovery-modal__title {
        margin: 0;

        color: var(--ydm-text);

        font-size: clamp(22px, 5vw, 27px);
        font-weight: 800;

        line-height: 1.2;
    }

    /* ==========================================
       TITLE HIGHLIGHT
    ========================================== */

    .yapita-discovery-modal__highlight {
        display: inline-block;

        padding: 0 6px;

        background: var(--ydm-yellow);
        border-radius: 8px;

        color: var(--ydm-primary-dark);
    }

    /* ==========================================
       DESCRIPTION
    ========================================== */

    .yapita-discovery-modal__description {
        margin: 0;

        color: var(--ydm-muted);

        font-size: 13px;
        line-height: 1.6;
    }

    /* ==========================================
       STEPS
    ========================================== */

    .yapita-discovery-modal__steps {
        display: grid;
        grid-template-columns:
            repeat(3, minmax(0, 1fr));

        gap: 10px;
    }

    /* ==========================================
       INDIVIDUAL STEP
    ========================================== */

    .yapita-discovery-modal__step {
        display: flex;
        flex-direction: column;
        align-items: center;

        gap: 7px;

        min-width: 0;
    }

    /* ==========================================
       STEP ICON
    ========================================== */

    .yapita-discovery-modal__step-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 66px;
        height: 66px;

        border-radius: 20px;

        font-size: 29px;
    }

    /* EXPLORE */

    .yapita-discovery-modal__step-icon--explore {
        color: #2853db;
        background: #e8f1ff;
    }

    /* DISCOVER */

    .yapita-discovery-modal__step-icon--discover {
        color: #ad245c;
        background: #fde7ef;
    }

    /* REWARD */

    .yapita-discovery-modal__step-icon--reward {
        color: #b97800;
        background: #fff1cd;
    }

    /* ==========================================
       STEP LABEL
    ========================================== */

    .yapita-discovery-modal__step-label {
        color: var(--ydm-text);

        font-size: 12px;
        font-weight: 700;

        line-height: 1.3;
    }

    /* ==========================================
       ACTIONS
    ========================================== */

    .yapita-discovery-modal__actions {
        display: flex;
        flex-direction: column;

        gap: 10px;
    }

    /* ==========================================
       BUTTON
    ========================================== */

    .yapita-discovery-modal__button {
        display: flex;
        align-items: center;
        justify-content: center;

        gap: 10px;

        width: 100%;
        min-height: 46px;

        padding: 11px 16px;

        border-radius: 999px;

        font-size: 14px;
        font-weight: 700;

        cursor: pointer;

        transition:
            background-color .2s ease,
            border-color .2s ease,
            color .2s ease;
    }

    /* ==========================================
       PRIMARY BUTTON
    ========================================== */

    .yapita-discovery-modal__button--primary {
        border: 1px solid var(--ydm-primary);

        background: var(--ydm-primary);
        color: #ffffff;
    }

    .yapita-discovery-modal__button--primary:hover {
        background: var(--ydm-primary-dark);
        color: #ffffff;
    }

    /* ==========================================
       SECONDARY BUTTON
    ========================================== */

    .yapita-discovery-modal__button--secondary {
        border: 1px solid var(--ydm-primary);

        background: #ffffff;
        color: var(--ydm-primary);
    }

    .yapita-discovery-modal__button--secondary:hover {
        background: #eef2ff;
        color: var(--ydm-primary);
    }

    /* ==========================================
       OPTIONAL HELP
    ========================================== */

    .yapita-discovery-modal__help {
        padding: 14px;

        background: #f5f7ff;

        border: 1px solid #dce4ff;
        border-radius: 12px;

        text-align: left;
    }

    .yapita-discovery-modal__help[hidden] {
        display: none !important;
    }

    .yapita-discovery-modal__help-title {
        margin: 0 0 7px;

        color: var(--ydm-text);
        font-size: 13px;
        font-weight: 800;
    }

    .yapita-discovery-modal__help-text {
        margin: 0;

        color: var(--ydm-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    /* ==========================================
       ACCESSIBILITY
    ========================================== */

    .yapita-discovery-modal__close:focus-visible,
    .yapita-discovery-modal__button:focus-visible {
        outline: 3px solid var(--ydm-yellow);
        outline-offset: 3px;
    }

    /* ==========================================
       MOBILE
    ========================================== */

    @media (max-width: 575.98px) {

        .yapita-discovery-modal {
            --ydm-logo-width: 130px;
            --ydm-logo-overlap: 47px;
        }

        /* DIALOG */

        .yapita-discovery-modal__dialog {
            width: calc(100% - 28px);
            max-width: 440px;

            margin: 65px auto 16px;
        }

        /* PANEL */

        .yapita-discovery-modal__panel {
            max-height: calc(100dvh - 96px);
        }

        /* LOGO */

        .yapita-discovery-modal__logo {
            max-width: 42%;
        }

        /* CLOSE */

        .yapita-discovery-modal__close {
            top: 10px;
            right: 10px;
        }

        /* BODY */

        .yapita-discovery-modal__body {
            gap: 13px;
            padding: 18px 18px 22px;
        }

        /* TITLE */

        .yapita-discovery-modal__title {
            font-size: 22px;
        }

        /* STEP ICON */

        .yapita-discovery-modal__step-icon {
            width: 56px;
            height: 56px;

            font-size: 25px;
        }

        /* STEP LABEL */

        .yapita-discovery-modal__step-label {
            font-size: 11px;
        }

        /* BUTTONS */

        .yapita-discovery-modal__button {
            min-height: 44px;
        }
    }

    /* ==========================================
       SMALL MOBILE
    ========================================== */

    @media (max-width: 360px) {

        .yapita-discovery-modal {
            --ydm-logo-width: 115px;
            --ydm-logo-overlap: 43px;
        }

        .yapita-discovery-modal__body {
            padding: 16px 14px 20px;
        }

        .yapita-discovery-modal__title {
            font-size: 20px;
        }

        .yapita-discovery-modal__step-icon {
            width: 50px;
            height: 50px;

            font-size: 23px;
        }
    }

    /* ==========================================
       SHORT VIEWPORTS
    ========================================== */

    @media (max-height: 620px) {

        .yapita-discovery-modal__dialog {
            margin-top: 55px;
            margin-bottom: 10px;
        }

        .yapita-discovery-modal__panel {
            max-height: calc(100dvh - 72px);
        }

        .yapita-discovery-modal__body {
            gap: 10px;
            padding-top: 14px;
            padding-bottom: 16px;
        }
    }

    /* ==========================================
       REDUCED MOTION
    ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .yapita-discovery-modal__button,
        .yapita-discovery-modal__close {
            transition: none;
        }
    }

</style>
