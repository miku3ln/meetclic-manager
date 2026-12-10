<style>
    .ytlm {
        font: 14px/1.5 system-ui, sans-serif;
        color: #253247;
        background: #fff;
        border: 1px solid #e2e5ea;
        border-radius: 16px;
        padding: 20px;
        box-sizing: border-box;
        margin: 16px 0
    }

    .ytlm * {
        box-sizing: border-box
    }

    .ytlm__header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 18px
    }

    .ytlm__header > i {
        color: #2454d6;
        font-size: 22px
    }

    .ytlm__header > div {
        flex: 1
    }

    .ytlm small {
        display: block;
        color: #64748b;
        font-size: 12px
    }

    .ytlm__field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-bottom: 15px;
        font-size: 13px
    }

    .ytlm input, .ytlm select {
        width: 100%;
        min-width: 0;
        border: 1px solid #d9dde4;
        border-radius: 22px;
        background: white;
        padding: 9px 14px;
        font: inherit;
        color: inherit
    }

    .ytlm__grid {
        display: grid;
        grid-template-columns:repeat(2, minmax(0, 1fr));
        gap: 12px
    }

    .ytlm button, .ytlm a {
        font: inherit;
        border: 1px solid #d9dde4;
        border-radius: 18px;
        padding: 7px 12px;
        background: white;
        color: #253247;
        cursor: pointer;
        text-decoration: none
    }

    .ytlm button:hover, .ytlm a:hover {
        background: #eef2ff
    }

    .ytlm__languages, .ytlm__toolbar, .ytlm__actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center
    }

    .ytlm__languages button {
        border-color: transparent
    }

    .ytlm__languages button[aria-pressed=true] {
        background: #edf0f5;
        font-weight: 600
    }

    .ytlm__toolbar {
        border-top: 1px solid #e5e7eb;
        padding: 14px 0
    }

    .ytlm__toolbar strong {
        margin-right: auto
    }

    .ytlm__links {
        max-height: 420px;
        overflow: auto;
        display: grid;
        gap: 8px
    }

    .ytlm__item {
        display: flex;
        gap: 12px;
        align-items: center;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px
    }

    .ytlm__item-text {
        flex: 1;
        min-width: 0
    }

    .ytlm__url {
        overflow-wrap: anywhere
    }

    .ytlm__actions a {
        background: #2454d6;
        color: white;
        border-color: #2454d6
    }

    .ytlm [data-role=status] {
        color: #475569;
        overflow-wrap: anywhere
    }

    .ytlm__dialog {
        border: 1px solid #ddd;
        border-radius: 16px;
        padding: 24px;
        text-align: center
    }

    .ytlm__dialog > div {
        margin: 16px auto
    }

    .ytlm__dialog canvas, .ytlm__dialog img {
        margin: auto
    }

    .ytlm__dialog::backdrop {
        background: #0007
    }

    .ytlm [hidden] {
        display: none !important
    }

    @media (max-width: 600px) {
        .ytlm {
            padding: 14px
        }

        .ytlm__grid {
            grid-template-columns:1fr;
            gap: 0
        }

        .ytlm__item {
            align-items: flex-start;
            flex-direction: column
        }

        .ytlm__actions {
            width: 100%
        }
    }

</style>
