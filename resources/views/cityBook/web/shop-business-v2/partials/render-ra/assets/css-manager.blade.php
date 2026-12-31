<style id="view-data-render-css">
    .vdr-viewer {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100vh;
        height: 100dvh;
        max-width: none;
        max-height: none;
        margin: 0;
        padding: 0;
        border: 0;
        overflow: hidden;
        background: #F3F6FC;
        font-family: inherit
    }

    .vdr-viewer[open] {
        display: flex;
        flex-direction: column
    }

    .vdr-viewer [hidden] {
        display: none !important
    }

    .vdr-viewer::backdrop {
        background: rgba(0, 0, 0, .65)
    }

    .vdr-viewer__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: calc(16px + env(safe-area-inset-top)) 16px 16px;
        background: white;
        border-bottom: 1px solid #E2EBFC
    }

    .vdr-viewer__title {
        color: #234BCC;
        font-size: 18px;
        font-weight: 700;
        margin: 0
    }

    .vdr-viewer__close {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        border: 0;
        border-radius: 50%;
        background: #E2EBFC;
        color: #234BCC;
        font-size: 22px;
        cursor: pointer;
        flex-shrink: 0
    }

    .vdr-viewer__content {
        position: relative;
        flex: 1;
        min-height: 0;
        overflow: hidden
    }

    .vdr-viewer__model {
        display: block;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, #fff, #E2EBFC);
        --progress-bar-color: #234BCC
    }

    .vdr-viewer__model::part(default-ar-button) {
        display: none
    }

    .vdr-viewer__ar-button {
        position: absolute;
        z-index: 2;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: calc(100% - 40px);
        max-width: 320px;
        padding: 15px 20px;
        border: 0;
        border-radius: 14px;
        background: #F7D52B;
        color: #234BCC;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 5px 20px rgba(35, 75, 204, .20)
    }

    .vdr-viewer__ar-button:disabled {
        opacity: .65;
        cursor: default
    }

    .vdr-viewer__ar-button i {
        font-size: 22px
    }

    .vdr-viewer__status {
        padding: 12px 16px;
        color: #234BCC;
        background: #E2EBFC;
        font-size: 13px;
        text-align: center;
        overflow-wrap: anywhere
    }

    .vdr-viewer__status[data-phase="error"] {
        background: #FFF2D1;
        color: #895800
    }

    .vdr-viewer__status[data-phase="success"] {
        background: #E5F5E9;
        color: #17623B
    }

    .vdr-viewer__status[data-phase="loading"] [data-role="status-text"]::before {
        content: "";
        display: inline-block;
        width: 15px;
        height: 15px;
        margin-right: 8px;
        border: 2px solid #B6C9F0;
        border-top-color: #234BCC;
        border-radius: 50%;
        vertical-align: -3px;
        animation: vdr-spin .8s linear infinite
    }

    .vdr-viewer__ar-button.is-loading i {
        display: none
    }

    .vdr-viewer__ar-button.is-loading::before {
        content: "";
        width: 20px;
        height: 20px;
        border: 2px solid rgba(35, 75, 204, .25);
        border-top-color: #234BCC;
        border-radius: 50%;
        animation: vdr-spin .8s linear infinite
    }

    @keyframes vdr-spin {
        to {
            transform: rotate(360deg)
        }
    }

    .vdr-viewer__footer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 16px calc(14px + env(safe-area-inset-bottom));
        background: #fff;
        color: #667085;
        font-size: 12px;
        text-align: center
    }

    .vdr-viewer__action {
        border: 1px solid #D4E0F7;
        border-radius: 9px;
        padding: 8px 10px;
        min-height: 38px;
        background: #fff;
        color: #234BCC;
        font: inherit;
        font-weight: 600;
        cursor: pointer
    }

    .vdr-viewer__action:disabled {
        opacity: .5;
        cursor: default
    }

    .vdr-viewer__technical {
        background: #fff;
        border-top: 1px solid #E2EBFC;
        padding: 8px 12px;
        max-height: 25vh;
        overflow: auto;
        color: #344054;
        font-size: 12px
    }

    .vdr-viewer__technical summary {
        font-weight: 700;
        cursor: pointer;
        color: #234BCC
    }

    .vdr-viewer__technical pre {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        font-size: 11px;
        margin: 8px 0
    }

    @media (min-width: 768px) {
        .vdr-viewer {
            width: min(800px, 95vw);
            height: min(650px, 90vh);
            margin: auto;
            border-radius: 18px
        }

        .vdr-viewer__header {
            padding: 16px
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .vdr-viewer__status [data-role="status-text"]::before, .vdr-viewer__ar-button.is-loading::before {
            animation: none !important
        }
    }
</style>
