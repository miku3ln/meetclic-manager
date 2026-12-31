<style
    id="yapita-auth-dynamic-css"
    data-module="auth"
    data-component="dynamic-register"
>

    /* ==========================================
       AUTHENTICATION MODES
    ========================================== */

    #yapitaRegisterModal .yapita-auth-modes {

        display: grid;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 4px;

        width: 100%;

        padding: 5px;

        margin: 10px 0 14px;

        background: #F0F3FA;

        border: 1px solid #E2E7F0;

        border-radius: 13px;

    }

    /* ==========================================
       MODE BUTTON
    ========================================== */

    #yapitaRegisterModal .yapita-auth-modes__item {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        min-width: 0;

        width: 100%;

        min-height: 43px;

        padding: 8px 6px;

        background: transparent;

        color: var(--yr-muted, #778299);

        border: 1px solid transparent;

        border-radius: 10px;

        font-family: inherit;

        font-size: 12px;

        font-weight: 600;

        line-height: 1.3;

        text-align: center;

        cursor: pointer;

        transition:
            background-color .2s,
            color .2s,
            box-shadow .2s;

    }

    #yapitaRegisterModal .yapita-auth-modes__item i {

        flex-shrink: 0;

        font-size: 17px;

        line-height: 1;

    }

    /* ==========================================
       SELECTED MODE
    ========================================== */

    #yapitaRegisterModal .yapita-auth-modes__item.is-active {

        background: #FFFFFF;

        color: var(--yr-primary, #163DCC);

        border-color: #DCE4FA;

        box-shadow:
            0 2px 7px rgba(17, 27, 96, .09);

        font-weight: 700;

    }

    #yapitaRegisterModal
    .yapita-auth-modes__item[data-yapita-auth-mode="register"].is-active {

        background: #FFF6C9;

        color: var(--yr-primary, #163DCC);

        border-color: #FFD600;

    }

    #yapitaRegisterModal .yapita-auth-modes__item:hover:not(:disabled) {

        color: var(--yr-primary, #163DCC);

    }

    #yapitaRegisterModal .yapita-auth-modes__item:disabled {

        opacity: .55;

        cursor: not-allowed;

    }

    #yapitaRegisterModal .yapita-auth-modes__item:focus-visible {

        outline: 2px solid var(--yr-primary, #163DCC);

        outline-offset: 2px;

    }


    /* ==========================================
       DYNAMIC FIELDS CONTAINER
    ========================================== */

    #yapitaRegisterModal .yapita-auth-fields {

        display: flex;

        flex-direction: column;

        gap: 10px;

        width: 100%;

        min-width: 0;

    }

    #yapitaRegisterModal .yapita-auth-fields[hidden] {

        display: none !important;

    }


    /* ==========================================
       FIELD DESCRIPTION
    ========================================== */

    #yapitaRegisterModal .yapita-auth-fields__description {

        display: block;

        width: 100%;

        margin: 4px 0 0;

        padding: 0 4px;

        color: var(--yr-muted, #778299);

        font-size: 11px;

        line-height: 1.4;

        text-align: left;

    }


    /* ==========================================
       TEXTAREA
    ========================================== */

    #yapitaRegisterModal .yapita-auth-fields__textarea {

        width: 100%;

        min-height: 64px;

        height: auto;

        padding-top: 4px;

        line-height: 1.5;

        resize: vertical;

    }


    /* ==========================================
       CHECKBOX
    ========================================== */

    #yapitaRegisterModal .yapita-auth-fields__checkbox {

        width: 20px;

        height: 20px;

        margin-top: 6px;

        border-color: var(--yr-border, #DCE1E9);

        cursor: pointer;

    }

    #yapitaRegisterModal .yapita-auth-fields__checkbox:checked {

        background-color: var(--yr-primary, #163DCC);

        border-color: var(--yr-primary, #163DCC);

    }


    /* ==========================================
       SELECT
    ========================================== */

    #yapitaRegisterModal
    .yapita-auth-fields select.yapita-register-form__input {

        width: 100%;

        height: 28px;

        padding-right: 8px;

        background-color: transparent;

        cursor: pointer;

    }


    /* ==========================================
       DATE AND TIME
    ========================================== */

    #yapitaRegisterModal
    .yapita-auth-fields input[type="date"],

    #yapitaRegisterModal
    .yapita-auth-fields input[type="time"],

    #yapitaRegisterModal
    .yapita-auth-fields input[type="datetime-local"] {

        width: 100%;

        min-width: 0;

        min-height: 26px;

        height: auto;

        color: var(--yr-primary, #163DCC);

    }


    /* ==========================================
       FIELD ANIMATION
    ========================================== */

    #yapitaRegisterModal
    .yapita-auth-fields:not([hidden]) {

        animation: yapita-auth-fields-enter .25s ease-out;

    }

    @keyframes yapita-auth-fields-enter {

        from {

            opacity: 0;

            transform: translateY(-6px);

        }

        to {

            opacity: 1;

            transform: translateY(0);

        }

    }


    /* ==========================================
       MOBILE RESPONSIVE
    ========================================== */

    @media (max-width: 359.98px) {

        #yapitaRegisterModal .yapita-auth-modes__item {

            font-size: 11px;

            gap: 4px;

        }

        #yapitaRegisterModal .yapita-auth-modes__item i {

            font-size: 15px;

        }

    }

    @media (prefers-reduced-motion: reduce) {

        #yapitaRegisterModal .yapita-auth-fields,

        #yapitaRegisterModal .yapita-auth-modes__item {

            animation: none;

            transition: none;

        }

    }

</style>

<style id="yapita-register-modal">
    section.yapita-register-hero {
        padding-top: 0px;
        padding-bottom: 0px;
    }

    /* =====================================================
       YAPITA REGISTER MODAL
       BEM / MOBILE FIRST / BOOTSTRAP 5.3.8
    ===================================================== */

    #yapitaRegisterModal {
        --yr-primary: #111b60;
        --yr-yellow: #ffd600;
        --yr-blue: #0866ff;
        --yr-border: #dce1e9;
        --yr-muted: #778299;
        --yr-radius: 20px;

        --bs-modal-width: 390px;

        padding: 0 !important;
        color: var(--yr-primary);
        font-family: inherit;
    }

    #yapitaRegisterModal *,
    #yapitaRegisterModal *::before,
    #yapitaRegisterModal *::after {
        box-sizing: border-box;
    }

    /* =====================================================
       MODAL CONTAINER
    ===================================================== */

    #yapitaRegisterModal .modal-dialog {
        width: calc(100% - 24px);
        max-width: 390px;
        margin: 12px auto;
    }

    #yapitaRegisterModal .yapita-register-modal__content {
        position: relative;
        display: flex;
        flex-direction: column;

        width: 100%;
        min-width: 0;
        max-height: calc(100dvh - 24px);

        padding: 0;
        margin: 0;

        background: #ffffff;
        border: 0;
        border-radius: 22px;

        overflow: hidden;
        box-shadow: 0 20px 65px rgba(12, 20, 60, .24);
    }

    #yapitaRegisterModal .yapita-register-modal__body {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        justify-content: flex-start;

        width: 100%;
        min-width: 0;
        min-height: 0;

        padding: 0 16px 20px;
        margin: 0;

        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
    }

    #yapitaRegisterModal .yapita-register-modal__body > * {
        flex: 0 0 auto;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        margin-left: 0;
        margin-right: 0;
    }

    /* CLOSE BUTTON */

    #yapitaRegisterModal .yapita-register-modal__close {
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
        border: 0;
        border-radius: 50%;

        background: rgba(245, 247, 252, .96);
        color: #26334c;

        font-size: 18px;
        line-height: 1;
        cursor: pointer;

        transition: background .2s, transform .2s;
    }

    #yapitaRegisterModal .yapita-register-modal__close:hover {
        background: #e8edfa;
        transform: rotate(90deg);
    }

    /* =====================================================
       HERO
    ===================================================== */

    #yapitaRegisterModal .yapita-register-hero {
        display: block;
        padding: 0;
        margin: 0;
        text-align: center;
    }

    #yapitaRegisterModal .yapita-register-hero__image-wrapper {
        position: relative;
        width: calc(100% + 32px);
        aspect-ratio: 16 / 7;

        margin: 0 -16px;
        overflow: hidden;

        background: #f1e8ff;
    }

    #yapitaRegisterModal .yapita-register-hero__image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    #yapitaRegisterModal .yapita-register-hero__content {
        width: 100%;
        padding: 12px 4px 0;
        margin: 0;
    }

    #yapitaRegisterModal .yapita-register-hero__title {
        display: block;
        margin: 0 0 5px;
        padding: 0;

        color: var(--yr-primary);
        font-size: 24px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.5px;
        text-align: center;
    }

    #yapitaRegisterModal .yapita-register-hero__description {
        margin: 0;
        padding: 0;

        color: var(--yr-primary);
        font-size: 13px;
        font-weight: 450;
        line-height: 1.45;
        text-align: center;
    }

    /* =====================================================
       BENEFITS
    ===================================================== */

    #yapitaRegisterModal .yapita-register-benefits {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;

        width: 100%;
        margin: 0;
        padding: 18px 0 17px;
    }

    #yapitaRegisterModal .yapita-register-benefits__item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: 6px;

        min-width: 0;
        padding: 0;
        margin: 0;
        text-align: center;
    }

    #yapitaRegisterModal .yapita-register-benefits__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 34px;
        height: 34px;

        font-size: 26px;
        line-height: 1;
    }

    #yapitaRegisterModal .yapita-register-benefits__icon--pink {
        color: #f72570;
    }

    #yapitaRegisterModal .yapita-register-benefits__icon--yellow {
        color: #f5a400;
    }

    #yapitaRegisterModal .yapita-register-benefits__icon--blue {
        color: #0866ff;
    }

    #yapitaRegisterModal .yapita-register-benefits__label {
        display: block;
        width: 100%;
        margin: 0;

        color: var(--yr-primary);
        font-size: 11px;
        font-weight: 650;
        line-height: 1.35;
        text-align: center;
    }

    /* =====================================================
       REGISTER FORM
    ===================================================== */

    #yapitaRegisterModal .yapita-register-form {
        display: flex;
        flex-direction: column;
        gap: 9px;

        width: 100%;
        padding: 0;
        margin: 0;
    }

    #yapitaRegisterModal .yapita-register-form__group {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 0;
        margin: 0;
    }

    /* FIELD CONTAINER */

    #yapitaRegisterModal .yapita-register-form__field {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;

        width: 100%;
        min-width: 0;
        min-height: 55px;

        margin: 0;
        padding: 8px 12px;

        border: 1px solid var(--yr-border);
        border-radius: 12px;
        background: #ffffff;

        transition: border-color .2s, box-shadow .2s;
    }

    #yapitaRegisterModal .yapita-register-form__field:focus-within {
        border-color: #3264ff;
        box-shadow: 0 0 0 3px rgba(50, 100, 255, .10);
    }

    /* MAIN ICON */

    #yapitaRegisterModal .yapita-register-form__icon {
        display: flex;
        align-items: center;
        justify-content: center;

        flex: 0 0 22px;
        width: 22px;
        height: 24px;

        color: #344563;
        font-size: 20px;
        line-height: 1;
    }

    /* INPUT WRAPPER */

    #yapitaRegisterModal .yapita-register-form__input-wrapper {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        justify-content: center;
        gap: 2px;

        flex: 1 1 auto;
        min-width: 0;
        width: auto;

        padding: 0;
        margin: 0;
    }

    /* LABEL */

    #yapitaRegisterModal .yapita-register-form__label {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;

        color: #344563;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.3;
        text-align: left;
    }

    /* INPUT */

    #yapitaRegisterModal .yapita-register-form__input {
        display: block;

        width: 100%;
        min-width: 0;
        height: 22px;
        min-height: 0;

        padding: 0;
        margin: 0;

        border: 0;
        border-radius: 0;
        outline: 0;

        background: transparent;
        box-shadow: none;

        color: #1e2c47;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        line-height: 22px;
        text-align: left;
    }

    #yapitaRegisterModal .yapita-register-form__input:focus {
        border: 0;
        outline: 0;
        box-shadow: none;
    }

    #yapitaRegisterModal .yapita-register-form__input::placeholder {
        color: #929bad;
        opacity: 1;
    }

    /* VALID ICON */

    #yapitaRegisterModal .yapita-register-form__valid-icon {
        display: none;
        flex: 0 0 auto;
        color: #16a34a;
        font-size: 16px;
    }

    #yapitaRegisterModal .yapita-register-form__group.is-valid
    .yapita-register-form__valid-icon {
        display: inline-flex;
    }

    #yapitaRegisterModal .yapita-register-form__group.is-invalid
    .yapita-register-form__field {
        border-color: #dc3545;
    }

    /* PASSWORD VISIBILITY */

    #yapitaRegisterModal .yapita-register-form__toggle-password {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        flex: 0 0 32px;
        width: 32px;
        height: 32px;

        padding: 0;
        margin: 0;

        border: 0;
        border-radius: 8px;
        background: transparent;

        color: #344563;
        font-size: 19px;
        line-height: 1;
        cursor: pointer;
    }

    #yapitaRegisterModal .yapita-register-form__toggle-password:hover {
        background: #f0f3fa;
    }

    /* VALIDATION ERRORS */

    #yapitaRegisterModal .yapita-register-form__error {
        display: block;
        margin: 0;
        padding: 0;

        color: #dc3545;
        font-size: 11px;
        line-height: 1.4;
    }

    #yapitaRegisterModal .yapita-register-form__error:empty {
        display: none;
    }

    /* SUBMIT */

    #yapitaRegisterModal .yapita-register-form__submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;

        width: 100%;
        min-height: 47px;

        margin: 2px 0 0;
        padding: 11px 14px;

        border: 0;
        border-radius: 12px;

        background: var(--yr-yellow);
        color: #161616;

        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.3;

        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    #yapitaRegisterModal .yapita-register-form__submit i {
        font-size: 19px;
    }

    #yapitaRegisterModal .yapita-register-form__submit:hover:not(:disabled) {
        background: #f2ca00;
        transform: translateY(-1px);
    }

    #yapitaRegisterModal .yapita-register-form__submit:disabled {
        background: #ffe56a;
        color: #6b5a17;
        opacity: .65;
        cursor: not-allowed;
    }

    /* FEEDBACK */

    #yapitaRegisterModal .yapita-register-form__feedback {
        margin: 0;
        padding: 0;

        font-size: 11px;
        line-height: 1.4;
        text-align: center;
    }

    #yapitaRegisterModal .yapita-register-form__feedback:empty {
        display: none;
    }

    /* =====================================================
       SOCIAL AUTHENTICATION
    ===================================================== */

    #yapitaRegisterModal .yapita-register-social {
        display: block;
        width: 100%;
        margin: 14px 0 0;
        padding: 0;
    }

    /* DIVIDER */

    #yapitaRegisterModal .yapita-register-social__divider {
        display: flex;
        align-items: center;
        gap: 10px;

        width: 100%;
        margin: 0 0 12px;

        color: #64748b;
        font-size: 12px;
        text-align: center;
    }

    #yapitaRegisterModal .yapita-register-social__divider::before,
    #yapitaRegisterModal .yapita-register-social__divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #d6dbe4;
    }

    #yapitaRegisterModal .yapita-register-social__divider span {
        flex: 0 0 auto;
        white-space: nowrap;
    }

    /* BUTTONS GRID */

    #yapitaRegisterModal .yapita-register-social__actions {

        width: 100%;
        margin: 0;
        padding: 0;
    }

    #yapitaRegisterModal .yapita-register-social__button {
        width: 100%;
        min-width: 0;
        height: 44px;
        min-height: 44px;
        margin: 0;
        padding: 8px 10px;

        border: 1px solid var(--yr-border);
        border-radius: 12px;
        background: #fff;
        color: var(--yr-primary);
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;

        cursor: pointer;
        transition: transform .2s, box-shadow .2s;
    }

    #yapitaRegisterModal .yapita-register-social__button:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
    }

    /* FACEBOOK */

    #yapitaRegisterModal .yapita-register-social__button--facebook {
        background: var(--yr-blue);
        border-color: var(--yr-blue);
        color: #ffffff;
    }

    #yapitaRegisterModal .yapita-register-social__button--facebook i {
        flex: 0 0 auto;
        color: #fff;
        font-size: 20px;
        line-height: 1;
    }


    #yapitaRegisterModal .yapita-register-social__google-icon {
        display: block !important;

        flex: 0 0 20px !important;
        width: 20px !important;
        height: 20px !important;

        min-width: 20px !important;
        min-height: 20px !important;

        max-width: 20px !important;
        max-height: 20px !important;

        margin: 0 !important;
        padding: 0 !important;

        overflow: visible;
        vertical-align: middle;
    }

    /* =====================================================
       FOOTER
    ===================================================== */
    .row.row--manager-auth {
        padding-bottom: 15px;
    }

    div#yapita-google-login {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        min-height: 44px;
        margin: 0 auto;
    }

    /* ==========================================
   SOCIAL LOGIN - LOADING
========================================== */

    [data-social-loading-target] {
        position: relative;
        isolation: isolate;
    }

    /* Bloquear interacciones mientras se autentica */
    [data-social-loading-target].is-social-loading {
        pointer-events: none;
        cursor: wait;
    }

    /* Capa sobre el botón */
    [data-social-loading-target].is-social-loading::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 20;
        background: rgba(255, 255, 255, 0.88);
        border-radius: inherit;
    }

    /* Spinner */
    [data-social-loading-target].is-social-loading::after {
        content: "";
        position: absolute;
        z-index: 21;

        width: 22px;
        height: 22px;

        top: 50%;
        left: 50%;

        border: 3px solid #dbe4ff;
        border-top-color: #435cf0;
        border-radius: 50%;

        animation: yapita-social-spin 0.75s linear infinite;
    }

    @keyframes yapita-social-spin {
        to {
            transform: translate(-50%, -50%) rotate(360deg);
        }

        from {
            transform: translate(-50%, -50%) rotate(0deg);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        [data-social-loading-target].is-social-loading::after {
            animation-duration: 2s;
        }
    }

    #yapitaRegisterModal .yapita-register-footer {
        display: block;
        width: 100%;

        margin: 0;
        padding: 17px 0 0;
        text-align: center;
    }

    #yapitaRegisterModal .yapita-register-footer__login {
        margin: 0 0 12px;
        padding: 0;
        color: var(--yr-primary);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.5;
    }

    #yapitaRegisterModal .yapita-register-footer__login-link,
    #yapitaRegisterModal .yapita-register-footer__link {
        color: #2459d9;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    #yapitaRegisterModal .yapita-register-footer__legal {
        margin: 0;
        padding: 0 5px;

        color: #697791;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.5;
        text-align: center;
    }

    /* =====================================================
       MOBILE
    ===================================================== */

    @media (max-width: 480px) {
        #yapitaRegisterModal .modal-dialog {
            width: calc(100% - 16px);
            margin: 8px auto;
        }

        #yapitaRegisterModal .yapita-register-modal__content {
            max-height: calc(100dvh - 16px);
        }

        #yapitaRegisterModal .yapita-register-modal__body {
            padding-left: 15px;
            padding-right: 15px;
        }

        #yapitaRegisterModal .yapita-register-hero__image-wrapper {
            width: calc(100% + 30px);
            margin-left: -15px;
            margin-right: -15px;
        }

        #yapitaRegisterModal .yapita-register-hero__title {
            font-size: 22px;
        }

        #yapitaRegisterModal .yapita-register-hero__description {
            font-size: 12px;
        }
    }

    /* VERY SMALL SCREENS */

    @media (max-width: 350px) {
        #yapitaRegisterModal .yapita-register-benefits__label {
            font-size: 10px;
        }

        #yapitaRegisterModal .yapita-register-form__submit {
            font-size: 12px;
        }

        #yapitaRegisterModal .yapita-register-social__button {
            font-size: 11px;
        }
    }

    /* SHORT SCREENS */

    @media (max-height: 650px) {
        #yapitaRegisterModal .yapita-register-hero__image-wrapper {
            aspect-ratio: 16 / 6;
        }

        #yapitaRegisterModal .yapita-register-benefits {
            padding-top: 12px;
            padding-bottom: 12px;
        }
    }

    .nav-button-wrap.color-bg.nav-button-wrap--menu-mobiles {
        background: #ffcd02;
    }


    .business-detail__hero {
        position: relative;
    }

    .business-detail__route-badge {
        position: absolute;
        z-index: 3;
        bottom: 5px;
        left: 12px;

        display: flex;
        align-items: center;
        gap: 9px;

        max-width: calc(100% - 24px);
        padding: 9px 12px;

        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(245, 177, 39, 0.45);
        border-radius: 13px;

        box-shadow: 0 5px 18px rgba(24, 38, 80, 0.12);
        backdrop-filter: blur(8px);
    }

    .business-detail__route-badge-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 34px;
        height: 34px;
        flex-shrink: 0;

        background: #fff0c7;
        color: #db8b00;
        border-radius: 10px;
        font-size: 18px;
    }

    .business-detail__route-badge-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .business-detail__route-badge-text strong {
        color: #654400;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.25;
    }

    .business-detail__route-badge-text small {
        color: #966300;
        font-size: 10px;
        font-weight: 500;
        line-height: 1.25;
    }

    .business-detail__route-badge-check {
        color: #e5a000;
        font-size: 17px;
        flex-shrink: 0;
    }

</style>
<style
    id="yapita-register-validation-css"
    data-module="auth"
    data-component="validation"
>

    #yapitaRegisterForm {

        --yapita-auth-valid: #16A34A;

        --yapita-auth-valid-soft: #F0FDF4;

        --yapita-auth-invalid: #DC2626;

        --yapita-auth-invalid-soft: #FEF2F2;

    }

    /* FIELD */

    #yapitaRegisterForm
    .yapita-register-form__field {

        display: flex;

        align-items: center;

        gap: 10px;

        transition:

            border-color .18s ease,

            background-color .18s ease;

    }

    #yapitaRegisterForm
    .yapita-register-form__input-wrapper {

        flex: 1;

        min-width: 0;

    }

    #yapitaRegisterForm
    .yapita-register-form__input {

        width: 100%;

        min-width: 0;

    }

    /* STATUS ICON */

    .yapita-register-form__status-icon {

        flex: 0 0 20px;

        font-size: 19px;

        line-height: 1;

        pointer-events: none;

    }

    .yapita-register-form__status-icon[hidden] {

        display: none !important;

    }

    /* VALID */

    #yapitaRegisterForm
    [data-yapita-validation="valid"]
    .yapita-register-form__field {

        border-color: var(--yapita-auth-valid);

        background-color: var(--yapita-auth-valid-soft);

    }

    #yapitaRegisterForm
    [data-yapita-validation="valid"]
    .yapita-register-form__status-icon {

        color: var(--yapita-auth-valid);

    }

    /* INVALID */

    #yapitaRegisterForm
    [data-yapita-validation="invalid"]
    .yapita-register-form__field {

        border-color: var(--yapita-auth-invalid);

        background-color: var(--yapita-auth-invalid-soft);

    }

    #yapitaRegisterForm
    [data-yapita-validation="invalid"]
    .yapita-register-form__status-icon {

        color: var(--yapita-auth-invalid);

    }

    /* ERRORS */

    #yapitaRegisterForm
    .yapita-register-form__error {

        display: block;

        margin-top: 4px;

        font-size: 12px;

        color: var(--yapita-auth-invalid);

    }

    #yapitaRegisterForm
    .yapita-register-form__error:empty {

        display: none;

    }

    /* DISABLED BUTTON */

    #yapitaRegisterSubmit:disabled {

        opacity: .45;

        cursor: not-allowed;

        box-shadow: none;

    }

</style>
