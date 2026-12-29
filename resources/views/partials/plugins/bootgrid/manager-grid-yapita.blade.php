<style id="yapita-bootgrid-native">
    /* =========================================================
       YAPITA — BOOTGRID TEMPLATE THEME
       jQuery Bootgrid 1.3.1 / configured BS5 templates
       No additional wrapper or custom formatter styles required.
       Load after Bootstrap and existing Bootgrid CSS.
       ========================================================= */

    /* 01. DESIGN TOKENS */
    :is(.bootgrid-header, .bootgrid-footer, table.xywer-tbl-admin, table.bootgrid-table) {
        --yg-primary: var(--yapita-color-primary, var(--yapita-theme-color, #4354e9));
        --yg-primary-dark: var(--yapita-color-primary-dark, #2939c6);
        --yg-primary-soft: var(--yapita-color-primary-soft, #eef0ff);
        --yg-surface: #ffffff;
        --yg-surface-alt: #f7f8fc;
        --yg-text: #172554;
        --yg-muted: #687085;
        --yg-border: #e3e7f0;
        --yg-focus: rgba(67, 84, 233, .24);
        --yg-success: #08794e;
        --yg-success-soft: #e5f7ed;
        --yg-danger: #b42335;
        --yg-danger-soft: #fff0f2;
        --yg-warning: #805000;
        --yg-warning-soft: #fff3d6;
        --yg-info: #234bcc;
        --yg-info-soft: #e8efff;
        --yg-radius: 12px;
        --yg-radius-sm: 8px;
        --yg-control-height: 42px;
        --yg-cell-padding: 13px 14px;
        --yg-dropdown-shadow: 0 10px 26px rgba(23, 37, 84, .15);
        --yg-transition: 150ms ease;
        --yg-font: var(--yapita-font-family, Poppins, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif);

        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        color: var(--yg-text);
        font-family: var(--yg-font);
        font-size: 13px;
        line-height: 1.5;
        text-align: start;
    }


    /* 02. BOOTGRID HEADER */
    .bootgrid-header *,
    .bootgrid-header *::before,
    .bootgrid-header *::after,
    .bootgrid-footer *,
    .bootgrid-footer *::before,
    .bootgrid-footer *::after {
        box-sizing: border-box;
    }

    .bootgrid-header,
    .bootgrid-footer {
        position: relative;
        float: none;
        width: 100%;
        margin: 0;
        padding: 0;
        overflow: visible;
        color: var(--yg-text);
        border: 0;
    }

    .bootgrid-header {
        margin-bottom: 12px;
        z-index: 3;
    }

    /* 03. TOOLBAR / SEARCH / ACTIONS */
    .bootgrid-header .actionBar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-width: 0;
        text-align: start;
    }

    .bootgrid-header .search {
        float: none;
        display: block;
        flex: 1 1 210px;
        width: auto !important; /* neutralize old .search width:45% / 100% */
        min-width: 0;
        max-width: 380px;
        margin: 0 !important; /* old mobile Bootgrid rule used !important */
        padding: 0;
        text-align: start;
    }

    .bootgrid-header .input-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
        min-width: 0;
        overflow: visible;
    }

    .bootgrid-header .input-group-text,
    .bootgrid-header .input-group-addon {
        position: static;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 43px;
        width: 43px;
        height: var(--yg-control-height);
        margin: 0;
        padding: 0;
        color: var(--yg-primary) !important;
        background: var(--yg-primary-soft) !important;
        border: 1px solid var(--yg-border) !important;
        border-radius: var(--yg-radius) 0 0 var(--yg-radius) !important;
        font-size: 16px !important;
        line-height: 1;
    }

    .bootgrid-header .input-group-text .icon,
    .bootgrid-header .input-group-addon .icon {
        margin: 0;
    }

    .bootgrid-header input.search-field {
        flex: 1 1 0;
        width: 1%;
        min-width: 0;
        height: var(--yg-control-height);
        margin: 0;
        padding: 8px 12px;
        color: var(--yg-text);
        background: var(--yg-surface);
        border: 1px solid var(--yg-border);
        border-radius: 0 var(--yg-radius) var(--yg-radius) 0;
        font-size: 13px;
        line-height: 1.4;
        outline: none;
        box-shadow: none;
    }

    .bootgrid-header input.search-field::placeholder {
        color: var(--yg-muted);
        opacity: 1;
    }

    .bootgrid-header input.search-field:focus {
        border-color: var(--yg-primary);
        box-shadow: 0 0 0 3px var(--yg-focus);
        outline: none;
    }

    .bootgrid-header .actions.btn-group {
        float: none;
        display: inline-flex;
        flex: 0 0 auto;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        width: auto;
        max-width: 100%;
        margin: 0 !important;
        padding: 0;
        vertical-align: middle;
    }

    .bootgrid-header .actions > .btn,
    .bootgrid-header .actions > .dropdown,
    .bootgrid-header .actions > .btn-group {
        position: relative;
        flex: 0 0 auto;
        margin: 0;
    }

    .bootgrid-header .actions .dropdown {
        overflow: visible;
    }

    .bootgrid-header .actions .btn {
        --bs-btn-color: var(--yg-primary);
        --bs-btn-bg: var(--yg-primary-soft);
        --bs-btn-border-color: transparent;
        --bs-btn-hover-color: #fff;
        --bs-btn-hover-bg: var(--yg-primary);
        --bs-btn-hover-border-color: var(--yg-primary);
        --bs-btn-active-color: #fff;
        --bs-btn-active-bg: var(--yg-primary-dark);
        --bs-btn-active-border-color: var(--yg-primary-dark);
        --bs-btn-disabled-color: var(--yg-muted);
        --bs-btn-disabled-bg: var(--yg-surface-alt);
        --bs-btn-disabled-border-color: var(--yg-border);

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: var(--yg-control-height);
        min-height: var(--yg-control-height);
        margin: 0;
        padding: 8px 12px;
        border: 1px solid transparent;
        border-radius: var(--yg-radius);
        color: var(--yg-primary);
        background: var(--yg-primary-soft);
        box-shadow: none;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color var(--yg-transition),
        color var(--yg-transition),
        border-color var(--yg-transition);
    }

    /* Neutralize Bootstrap's adjacent grouped-button negative margins/radii. */
    .bootgrid-header .btn-group > .btn:not(:first-child),
    .bootgrid-header .btn-group > .btn-group:not(:first-child) {
        margin-inline-start: 0;
    }

    .bootgrid-header .actions .btn:hover,
    .bootgrid-header .actions .btn.show,
    .bootgrid-header .actions .open > .dropdown-toggle {
        color: #fff;
        background: var(--yg-primary);
        border-color: var(--yg-primary);
    }

    .bootgrid-header .actions .btn:active {
        color: #fff;
        background: var(--yg-primary-dark);
    }

    .bootgrid-header .actions .btn:disabled,
    .bootgrid-header .actions .btn.disabled {
        opacity: .55;
        cursor: not-allowed;
        pointer-events: none;
    }

    .bootgrid-header .actions .btn .icon,
    .bootgrid-header .actions .btn .bi {
        font-size: 17px;
        line-height: 1;
    }

    /* Legacy caret, only when a modern CSS-generated caret is also present. */
    .bootgrid-header .dropdown-toggle[data-bs-toggle="dropdown"] > .caret {
        display: none;
    }

    /* 04. DROPDOWNS (ROW COUNT / COLUMN VISIBILITY) */
    .bootgrid-header .dropdown-menu {
        --bs-dropdown-bg: var(--yg-surface);
        --bs-dropdown-color: var(--yg-text);
        --bs-dropdown-border-color: var(--yg-border);
        --bs-dropdown-link-color: var(--yg-text);
        --bs-dropdown-link-hover-color: var(--yg-primary-dark);
        --bs-dropdown-link-hover-bg: var(--yg-primary-soft);
        --bs-dropdown-link-active-color: #fff;
        --bs-dropdown-link-active-bg: var(--yg-primary);
        --bs-dropdown-link-disabled-color: var(--yg-muted);

        min-width: 135px;
        max-width: min(290px, calc(100vw - 28px));
        max-height: min(320px, 60vh);
        margin: 5px 0 0;
        padding: 5px;
        overflow-y: auto;
        overscroll-behavior: contain;
        border: 1px solid var(--yg-border);
        border-radius: var(--yg-radius);
        background: var(--yg-surface);
        box-shadow: var(--yg-dropdown-shadow);
        color: var(--yg-text);
        font-size: 13px;
        z-index: 10;
    }

    /* Do not override display: none/show; Bootstrap controls visibility. */
    .bootgrid-header .dropdown-menu > li {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .bootgrid-header .dropdown-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        min-height: 37px;
        margin: 0;
        padding: 8px 10px;
        border: 0;
        border-radius: var(--yg-radius-sm);
        background: transparent;
        color: var(--yg-text);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.35;
        text-align: start;
        text-decoration: none;
        white-space: normal;
        cursor: pointer;
    }

    .bootgrid-header .dropdown-menu .dropdown-item:hover,
    .bootgrid-header .dropdown-menu .dropdown-item:focus {
        color: var(--yg-primary-dark);
        background: var(--yg-primary-soft);
    }

    .bootgrid-header .dropdown-menu > li.active > .dropdown-item,
    .bootgrid-header .dropdown-menu > li[aria-selected="true"] > .dropdown-item,
    .bootgrid-header .dropdown-menu .dropdown-item.active {
        color: #fff;
        background: var(--yg-primary);
        font-weight: 600;
    }

    .bootgrid-header .dropdown-menu .dropdown-item.disabled,
    .bootgrid-header .dropdown-menu .dropdown-item:disabled {
        color: var(--yg-muted);
        opacity: .65;
        cursor: not-allowed;
        pointer-events: none;
    }

    .bootgrid-header .dropdown-item-checkbox,
    :is(table.xywer-tbl-admin, table.bootgrid-table) .select-box {
        position: static;
        display: inline-block;
        flex: 0 0 16px;
        float: none;
        width: 16px;
        height: 16px;
        margin: 0;
        vertical-align: middle;
        accent-color: var(--yg-primary);
        cursor: pointer;
    }

    .bootgrid-header .dropdown-item-checkbox.form-check-input:checked,
    :is(table.xywer-tbl-admin, table.bootgrid-table) .select-box.form-check-input:checked {
        border-color: var(--yg-primary);
        background-color: var(--yg-primary);
    }

    .bootgrid-header .dropdown-item-checkbox.form-check-input:focus,
    :is(table.xywer-tbl-admin, table.bootgrid-table) .select-box.form-check-input:focus {
        border-color: var(--yg-primary);
        box-shadow: 0 0 0 3px var(--yg-focus);
    }


    .bootgrid-header > .row,
    .bootgrid-footer > .row {
        --bs-gutter-x: 0;
        margin-inline: 0;
    }

    .bootgrid-header > .row > .actionBar {
        padding-inline: 0;
    }
    /* 05. TABLE / HEADER / CELLS */
    :is(table.xywer-tbl-admin, table.bootgrid-table) {
        --bs-table-color: var(--yg-text);
        --bs-table-bg: var(--yg-surface);
        --bs-table-border-color: var(--yg-border);
        --bs-table-striped-color: var(--yg-text);
        --bs-table-striped-bg: var(--yg-surface-alt);
        --bs-table-hover-color: var(--yg-text);
        --bs-table-hover-bg: var(--yg-primary-soft);
        --bs-table-active-color: var(--yg-primary-dark);
        --bs-table-active-bg: var(--yg-primary-soft);

        width: 100%;
        max-width: 100%;
        margin: 0;
        border: 1px solid var(--yg-border);
        border-collapse: separate;
        border-spacing: 0;
        border-radius: var(--yg-radius);
        background: var(--yg-surface);
        color: var(--yg-text);
        font-family: inherit;
        font-size: 13px;
        text-align: start;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) > thead > tr > th {
        position: relative;
        padding: 12px 14px;
        border: 0;
        border-bottom: 1px solid var(--yg-border);
        background: var(--yg-primary-soft);
        color: var(--yg-primary-dark) !important;
        box-shadow: none;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.4;
        vertical-align: middle;
        white-space: nowrap;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) thead th:first-child {
        border-start-start-radius: var(--yg-radius);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) thead th:last-child {
        border-start-end-radius: var(--yg-radius);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) thead .column-header-anchor {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 100%;
        padding: 0;
        color: var(--yg-primary-dark) !important; /* old th.text-left a rule */
        font: inherit;
        text-decoration: none !important;
        white-space: nowrap;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) thead .column-header-anchor.sortable {
        cursor: pointer;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) thead .column-header-anchor .icon {
        color: var(--yg-primary);
        flex: 0 0 auto;
        font-size: 12px;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) > tbody > tr > td {
        padding: var(--yg-cell-padding);
        border: 0;
        border-bottom: 1px solid var(--yg-border);
        background-color: var(--yg-surface);
        color: var(--yg-text);
        font-size: 13px;
        font-weight: 400;
        line-height: 1.55;
        vertical-align: middle;
        box-shadow: none;
        transition: background-color var(--yg-transition);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) > tbody > tr:last-child > td {
        border-bottom: 0;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) > tbody > tr:last-child > td:first-child {
        border-end-start-radius: var(--yg-radius);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) > tbody > tr:last-child > td:last-child {
        border-end-end-radius: var(--yg-radius);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) :is(th, td).text-start,
    :is(table.xywer-tbl-admin, table.bootgrid-table) :is(th, td).text-left {
        text-align: start;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) :is(th, td).text-end,
    :is(table.xywer-tbl-admin, table.bootgrid-table) :is(th, td).text-right {
        text-align: end;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) :is(th, td).text-center,
    :is(table.xywer-tbl-admin, table.bootgrid-table) .select-cell {
        text-align: center;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) .select-cell {
        width: 42px;
        min-width: 42px;
        padding-inline: 8px;
    }

    /* 06. ROW STATES / SELECTION */
    :is(table.xywer-tbl-admin, table.bootgrid-table) tbody tr:is(.table-success, .success) > td {
        background: var(--yg-success-soft);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) tbody tr:is(.table-info, .info) > td {
        background: var(--yg-info-soft);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) tbody tr:is(.table-warning, .warning) > td {
        background: var(--yg-warning-soft);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) tbody tr:is(.table-danger, .danger) > td {
        background: var(--yg-danger-soft);
    }

    @media (hover: hover) and (pointer: fine) {
        :is(table.xywer-tbl-admin, table.bootgrid-table) tbody tr[data-row-id]:hover > td {
            background: var(--yg-surface-alt);
        }
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) tbody tr:is(.selected, .active, .table-active, [aria-selected="true"]) > td {
        background: var(--yg-primary-soft);
        color: var(--yg-text);
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) tbody tr:is(.selected, .active, .table-active, [aria-selected="true"]) > td:first-child {
        box-shadow: inset 3px 0 var(--yg-primary);
    }

    /* 07. FOOTER / PAGINATION / RESULT COUNT */
    .bootgrid-footer {
        position: relative;
        margin-top: 12px;
        padding: 12px 0 0;
        border-top: 1px solid var(--yg-border);
        background: var(--yg-surface);
    }

    .bootgrid-footer > .row {
        display: flex;
        align-items: center;
        row-gap: 9px;
        flex-wrap: wrap;
    }

    .bootgrid-footer .pagination {
        --bs-pagination-color: var(--yg-primary);
        --bs-pagination-bg: var(--yg-surface);
        --bs-pagination-border-color: var(--yg-border);
        --bs-pagination-hover-color: var(--yg-primary-dark);
        --bs-pagination-hover-bg: var(--yg-primary-soft);
        --bs-pagination-active-color: #fff;
        --bs-pagination-active-bg: var(--yg-primary);
        --bs-pagination-active-border-color: var(--yg-primary);

        float: none;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
        width: auto;
        max-width: 100%;
        margin: 0 !important;
        padding: 0;
        list-style: none;
    }

    .bootgrid-footer .pagination > li {
        float: none;
        display: inline-flex;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .bootgrid-footer .pagination > li > :is(a, button) {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        width: auto !important; /* old mobile pagination a rule */
        min-height: 36px;
        height: auto !important;
        margin: 0;
        padding: 5px 9px;
        color: var(--yg-primary);
        background: var(--yg-surface);
        border: 1px solid var(--yg-border);
        border-radius: var(--yg-radius-sm) !important;
        box-shadow: none;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        text-align: center;
        text-decoration: none !important;
        cursor: pointer;
        transition: color var(--yg-transition), background-color var(--yg-transition);
    }

    .bootgrid-footer .pagination > li > :is(a, button):hover {
        color: var(--yg-primary-dark);
        background: var(--yg-primary-soft);
        border-color: var(--yg-primary-soft);
    }

    .bootgrid-footer .pagination > li:is(.active, [aria-selected="true"]) > :is(a, button) {
        color: #fff;
        background: var(--yg-primary);
        border-color: var(--yg-primary);
        font-weight: 700;
    }

    .bootgrid-footer .pagination > li:is(.disabled, [aria-disabled="true"]) > :is(a, button) {
        color: var(--yg-muted);
        border-color: var(--yg-border);
        background: var(--yg-surface-alt);
        opacity: .6;
        cursor: default;
        pointer-events: none;
    }

    .bootgrid-footer .pagination .active.disabled > :is(a, button) {
        color: var(--yg-muted);
        background: var(--yg-surface-alt);
    }

    .bootgrid-footer .infoBar {
        position: static !important;
        float: none;
        margin-top: 0 !important; /* old 54px mobile margin */
        color: var(--yg-muted);
        text-align: end;
    }

    .bootgrid-footer .infos {
        display: inline-block;
        margin: 0;
        padding: 7px 11px;
        border: 1px solid var(--yg-border);
        border-radius: var(--yg-radius-sm);
        background: var(--yg-surface-alt);
        color: var(--yg-muted);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.45;
    }

    /* 08. LOADING / EMPTY RESULTS */
    :is(table.xywer-tbl-admin, table.bootgrid-table)[aria-busy="true"] {
        cursor: progress;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) td:is(.loading, .no-results) {
        height: 112px;
        padding: 26px 14px !important;
        color: var(--yg-muted);
        background: var(--yg-surface);
        font-size: 13px;
        text-align: center;
        vertical-align: middle;
    }

    :is(table.xywer-tbl-admin, table.bootgrid-table) td.loading::before {
        display: inline-block;
        width: 17px;
        height: 17px;
        margin-inline-end: 9px;
        border: 2px solid var(--yg-primary-soft);
        border-top-color: var(--yg-primary);
        border-radius: 50%;
        content: "";
        vertical-align: -4px;
        animation: yapita-grid-spin .75s linear infinite;
    }

    @keyframes yapita-grid-spin {
        to { transform: rotate(360deg); }
    }


    /* 09. RESPONSIVE / ACCESSIBILITY */
    @media (max-width: 767.98px) {
        .bootgrid-header .actionBar {
            justify-content: flex-end;
            gap: 8px;
        }
        .bootgrid-header .search {
            flex: 1 1 100%;
            max-width: none;
        }
        .bootgrid-header .actions.btn-group {
            justify-content: flex-end;
            gap: 6px;
        }
        :is(table.xywer-tbl-admin, table.bootgrid-table) > thead > tr > th {
            padding: 10px;
        }
        :is(table.xywer-tbl-admin, table.bootgrid-table) > tbody > tr > td {
            padding: 11px 10px;
        }
        .bootgrid-footer .infoBar {
            text-align: start;
        }
    }
    @media (max-width: 359.98px) {
        .bootgrid-footer .pagination {
            gap: 3px;
        }
        .bootgrid-footer .pagination > li > :is(a, button) {
            min-width: 30px;
            min-height: 32px;
            padding: 4px 7px;
        }
    }
    .bootgrid-header :is(button, a, input):focus-visible,
    .bootgrid-footer .pagination :is(a, button):focus-visible,
    :is(table.xywer-tbl-admin, table.bootgrid-table) :is(.column-header-anchor, .select-box):focus-visible {
        outline: 2px solid var(--yg-primary);
        outline-offset: 2px;
    }
    @media (prefers-reduced-motion: reduce) {
        .bootgrid-header .actions .btn,
        .bootgrid-footer .pagination > li > :is(a, button),
        :is(table.xywer-tbl-admin, table.bootgrid-table) > tbody > tr > td {
            transition: none;
        }
        :is(table.xywer-tbl-admin, table.bootgrid-table) td.loading::before {
            animation: none;
        }
    }
</style>
