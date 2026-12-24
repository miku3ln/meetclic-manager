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
