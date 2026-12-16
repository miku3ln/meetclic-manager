<style>

    .rondin-editor {
        --cells: 24;
        --ink: #38261d;
        --muted: #796b5e;
        --line: #ded5c9;
        --accent: #795b40;
        --paper: #fff;
        --canvas: #eeeae3;
        box-sizing: border-box;
        color: var(--ink);
        background: var(--canvas);
        font: 14px/1.5 system-ui, sans-serif;
        padding: 16px;
        border-radius: 12px;
        max-width: 100%;
        text-align: left;
        --toolbar-offset: 0px;
        overflow: visible;
    }
    /* ==========================================
       RONDIN - STICKY TOOLBAR FIX
       ========================================== */

    #rondin-editor.rondin-editor {
        overflow: visible !important;
    }

    .rondin-editor .rondin-editor__toolbar {
        position: sticky;
        top: var(--toolbar-offset, 0px);
        z-index: 100;
    }
    .rondin-editor {
        --toolbar-offset: 80px;
    }
    .rondin-editor *, .rondin-editor *::before, .rondin-editor *::after {
        box-sizing: border-box
    }

    .rondin-editor button, .rondin-editor input, .rondin-editor select {
        font: inherit;
        color: var(--ink);
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 7px;
        padding: 8px 10px;
        min-height: 38px;
        max-width: 100%
    }

    .rondin-editor button {
        cursor: pointer;
        transition: background .15s
    }

    .rondin-editor button:hover {
        background: #f1e8db
    }

    .rondin-editor :focus-visible {
        outline: 2px solid #a47848;
        outline-offset: 2px
    }

    .rondin-editor [hidden] {
        display: none !important
    }

    .rondin-editor__toolbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        background: #fff;
        padding: 12px;
        border: 1px solid var(--line);
        border-radius: 10px;
        margin-bottom: 14px;

        /* STICKY TOOLBAR */
        position: sticky;
        top: var(--toolbar-offset);
        z-index: 100;
    }

    .rondin-editor__brand {
        margin-right: auto;
        min-width: 145px;
        display: flex;
        flex-direction: column
    }

    .rondin-editor__brand strong {
        font-size: 19px;
        line-height: 1.2
    }

    .rondin-editor__brand small {
        color: var(--muted)
    }

    .rondin-editor [aria-pressed=true] {
        background: var(--ink);
        color: #fff
    }

    .rondin-editor [data-action=play] {
        background: #38634c;
        color: white;
        border-color: #38634c
    }

    .rondin-editor [data-action=stop] {
        color: #8a4138
    }

    .rondin-editor [data-role=bpm] {
        width: 68px
    }

    .rondin-editor__workspace {
        display: grid;
        grid-template-columns:minmax(210px, 250px) minmax(0, 1fr);
        gap: 16px;
        align-items: start
    }

    .rondin-editor__sidebar {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 16px;
        min-width: 0
    }

    .rondin-editor__sidebar h3 {
        font: 700 11px/1.5 system-ui;
        text-transform: uppercase;
        letter-spacing: .09em;
        color: var(--muted);
        margin: 0 0 10px
    }

    .rondin-editor__sidebar h3:not(:first-child) {
        border-top: 1px solid var(--line);
        padding-top: 16px;
        margin-top: 18px
    }

    .rondin-editor__meta {
        display: grid;
        gap: 10px
    }

    .rondin-editor__meta label {
        display: grid;
        gap: 5px;
        font-size: 12px
    }

    .rondin-editor__meta input {
        width: 100%
    }

    .rondin-editor__tools {
        display: grid;
        gap: 6px
    }

    .rondin-editor__tools button {
        text-align: left;
        min-height: 44px
    }

    .rondin-editor__tools .is-selected {
        background: #e9dcc8;
        border-color: #b59a75
    }

    .rondin-editor__repeat-config {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px
    }

    .rondin-editor__repeat-config input {
        width: 65px
    }

    .rondin-editor [data-repeat-add] {
        border-style: dashed;
        touch-action: none
    }

    .rondin-editor [data-role=image] {
        width: 100%;
        font-size: 11px;
        margin-top: 6px
    }

    .rondin-editor__scroll {
        overflow-x: auto;
        min-width: 0;
        padding: 18px;
        background: #e4dfd6;
        border-radius: 10px
    }

    .rondin-editor__paper {
        width: 100%;
        max-width: 820px;
        min-width: 0;
        margin: auto;
        background: var(--paper);
        padding: clamp(12px, 3vw, 36px);
        box-shadow: 0 4px 18px #38261d12;
        border-radius: 3px
    }

    .rondin-editor__paper h2 {
        font: italic 700 clamp(26px, 4vw, 42px)/1.2 Georgia, serif;
        text-align: center;
        margin: 0 0 10px;
        color: var(--ink)
    }

    .rondin-editor__author {
        text-align: center;
        color: var(--muted);
        margin: 0 0 18px
    }

    .rondin-editor__author:empty {
        display: none
    }

    .rondin-editor [data-role=instrument] {
        margin-top: 24px;
        margin-right: 38px
    }

    .rondin-editor__cap {
        border: 1px solid #795b40;
        border-radius: 22px 22px 0 0;
        background: #e6d5bd;
        padding: 14px;
        text-align: center;
        font-weight: 600
    }

    .rondin-editor__instrument, .rondin-editor__grid, .rondin-editor__groups {
        display: grid;
        grid-template-columns:repeat(var(--cells), minmax(0, 1fr))
    }

    .rondin-editor__hole {
        min-width: 0;
        text-align: center;
        background: #d8c1a2;
        border: 1px solid #a98e6c;
        padding: 2px
    }

    .rondin-editor__hole i {
        display: block;
        height: 9px;
        background: #513a2a;
        margin: 1px 0;
        border-radius: 1px
    }

    .rondin-editor__hole small {
        font-size: 9px
    }

    .rondin-editor__groups span {
        text-align: center;
        font-size: 11px;
        border-bottom: 1px solid #c7b69e;
        border-left: 1px solid #c7b69e
    }

    .rondin-editor__groups span:last-child {
        border-right: 1px solid #c7b69e
    }

    .rondin-editor [data-role=rows] {
        position: relative;
        margin-right: 38px
    }

    .rondin-editor__row {
        position: relative
    }

    .rondin-editor__grid {
        position: relative;
        border-right: 1px dashed #a5917e
    }

    .rondin-editor .rondin-editor__cell {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
        min-height: 48px;
        border: 0;
        border-left: 1px dotted #eee7df;
        border-radius: 0;
        padding: 0;
        font: 600 25px/1 system-ui;/*flechas*/
        background: transparent;
        white-space: nowrap;
        overflow: visible
    }

    .rondin-editor .rondin-editor__cell.is-group {
        border-left: 1px dashed #a5917e
    }

    .rondin-editor .rondin-editor__cell:hover {
        background: #f5ead9
    }

    .rondin-editor .is-playing {
        background: #f2cf83 !important
    }

    .rondin-editor .rondin-editor__row-menu {
        position: absolute;
        left: calc(100% + 5px);
        top: 5px;
        width: 30px;
        min-height: 36px;
        padding: 0;
        font-size: 22px;
        color: var(--muted);
        background: #f7f4ef
    }

    .rondin-editor__row-controls {
        position: absolute;
        right: 0;
        top: 100%;
        z-index: 12;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        width: min(100%, 430px);
        padding: 12px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 9px;
        box-shadow: 0 8px 24px #38261d25;
        font-size: 12px
    }

    .rondin-editor__row-controls input {
        width: 65px
    }

    .rondin-editor__row-controls button, .rondin-editor__row-controls select {
        min-height: 36px
    }

    .rondin-editor [data-action=delete] {
        color: #a43c32
    }

    .rondin-editor [data-action=add] {
        display: block;
        margin: 20px auto 0;
        border-style: dashed;
        background: #faf7f2
    }

    .rondin-editor__repeat {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        pointer-events: none;
        background: white
    }

    .rondin-repeat-layer {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 4
    }

    .rondin-bracket {
        position: absolute;
        width: 13px;
        border: 2px solid currentColor;
        border-right: 0;
        color: var(--ink);
        pointer-events: auto;
        touch-action: none;
        cursor: move
    }

    .rondin-bracket__count {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        white-space: nowrap;
        font-weight: 700;
        background: #fff;
        padding: 0 2px
    }

    .rondin-editor .rondin-bracket__handle {
        position: absolute;
        left: -10px;
        width: 20px;
        height: 20px;
        min-height: 0;
        padding: 0;
        border: 1px solid #9e815b;
        background: #f0e2ce;
        border-radius: 50%;
        touch-action: none;
        cursor: ns-resize
    }

    .rondin-bracket__handle.top {
        top: -10px
    }

    .rondin-bracket__handle.bottom {
        bottom: -10px
    }

    .rondin-editor .rondin-bracket__delete {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        min-height: 24px;
        width: 24px;
        padding: 0;
        font-size: 12px
    }

    .rondin-editor__images {
        position: relative;
        height: 180px;
        border: 1px dashed var(--line);
        margin-top: 16px;
        border-radius: 6px
    }

    .rondin-editor__images:empty {
        height: 54px;
        display: grid;
        place-items: center
    }

    .rondin-editor__images:empty::before {
        content: 'Arrastra una imagen o QR aquí';
        font-size: 12px;
        color: var(--muted);
        pointer-events: none
    }

    .rondin-editor__image {
        position: absolute;
        width: 120px;
        max-width: 40%;
        touch-action: none;
        cursor: move
    }

    .rondin-editor__image img {
        width: 100%;
        max-height: 150px;
        object-fit: contain
    }

    .rondin-editor__image button {
        position: absolute;
        right: 0;
        top: 0;
        min-height: 26px;
        padding: 0 6px
    }

    .rondin-editor [data-role=status] {
        color: var(--muted);
        font-size: 12px;
        margin: 8px 0 0
    }

    .rondin-editor [data-role=status]:empty {
        display: none
    }

    .rondin-editor--view .rondin-editor__sidebar, .rondin-editor--view .rondin-editor__row-menu, .rondin-editor--view .rondin-editor__row-controls, .rondin-editor--view [data-action=add], .rondin-editor--view [data-action=save], .rondin-editor--view [data-action=load], .rondin-editor--view [data-action=export], .rondin-editor--view .rondin-bracket button, .rondin-editor--view .rondin-editor__image button, .rondin-editor--view .rondin-editor__images:empty {
        display: none !important
    }

    .rondin-editor--view .rondin-editor__workspace {
        display: block
    }

    .rondin-editor--view .rondin-editor__paper {
        max-width: 650px
    }

    .rondin-editor--view [data-role=instrument], .rondin-editor--view [data-role=rows] {
        margin-right: 0
    }

    .rondin-editor--view .rondin-editor__cell {
        pointer-events: none;
        border-left-color: transparent
    }

    .rondin-editor--view .rondin-editor__cell.is-group {
        border-left-color: #a5917e
    }

    .rondin-editor--view .rondin-editor__hole small {
        display: none
    }

    .rondin-editor--view .rondin-bracket {
        pointer-events: none
    }

    .rondin-editor--view .rondin-editor__images {
        border: 0
    }

    .rondin-editor--view .rondin-editor__image {
        touch-action: auto;
        cursor: default
    }

    @media (max-width: 900px) {
        .rondin-editor__workspace {
            grid-template-columns:1fr
        }

        .rondin-editor__tools {
            grid-template-columns:repeat(auto-fit, minmax(130px, 1fr))
        }

        .rondin-editor__meta {
            grid-template-columns:repeat(2, minmax(0, 1fr))
        }

        .rondin-editor__scroll {
            padding: 10px
        }
    }

    @media (max-width: 520px) {
        .rondin-editor {
            padding: 6px
        }

        .rondin-editor__toolbar {
            padding: 8px
        }

        .rondin-editor__brand {
            width: 100%
        }

        .rondin-editor__sidebar {
            padding: 10px
        }

        .rondin-editor__paper {
            padding: 12px 8px
        }

        .rondin-editor:not(.rondin-editor--view) .rondin-editor__paper {
            min-width: 365px
        }

        .rondin-editor__hole small {
            display: none
        }

        .rondin-editor__hole {
            padding: 0
        }

        .rondin-editor__row-controls {
            width: min(100%, 340px)
        }

        .rondin-editor__tools button {
            font-size: 12px
        }

        .rondin-editor--view .rondin-editor__scroll {
            padding: 0
        }
    }

    @media print {
        .rondin-editor {
            padding: 0;
            background: white
        }

        .rondin-editor__toolbar, .rondin-editor__sidebar, .rondin-editor__row-menu, .rondin-editor__row-controls, .rondin-editor [data-action], .rondin-editor [data-role=status], .rondin-bracket button, .rondin-editor__image button, .rondin-editor__images:empty {
            display: none !important
        }

        .rondin-editor__workspace {
            display: block
        }

        .rondin-editor__scroll {
            overflow: visible;
            padding: 0;
            background: white
        }

        .rondin-editor__paper {
            min-width: 0 !important;
            max-width: none;
            box-shadow: none;
            padding: 0
        }

        .rondin-editor [data-role=instrument], .rondin-editor [data-role=rows] {
            margin-right: 0
        }

        .rondin-editor__images {
            border: 0
        }

        .rondin-editor__row {
            break-inside: avoid
        }

        .rondin-editor__hole, .rondin-editor__hole i, .rondin-editor__cap {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact
        }
    }


    .rondin-editor__configuration select {
        width: 100%;
        min-width: 0;
    }

    .rondin-editor__configuration {
        grid-template-columns:1fr;
    }

    .rondin-editor__configuration small {
        color: var(--muted);
    }

    /* Free image layer across the score */
    .rondin-editor .rondin-editor__paper {
        position: relative;
        isolation: isolate;
    }

    .rondin-editor .rondin-editor__images {
        position: absolute;
        inset: 0;
        height: auto;
        margin: 0;
        border: 0;
        pointer-events: none;
        z-index: 6;
    }

    .rondin-editor .rondin-editor__images:empty {
        display: none;
    }

    .rondin-editor .rondin-editor__images:empty::before {
        content: none;
    }

    .rondin-editor .rondin-editor__image {
        max-width: none;
        pointer-events: auto;
        touch-action: none;
    }

    .rondin-editor .rondin-editor__image img {
        display: block;
        width: 100%;
        height: auto;
        max-height: none;
        user-select: none;
    }

    .rondin-editor .rondin-editor__image:hover {
        outline: 1px dashed #795b40;
    }

    .rondin-editor .rondin-editor__image .rondin-image-resize {
        top: auto;
        bottom: 0;
        right: 0;
        min-width: 32px;
        min-height: 32px;
        cursor: nwse-resize;
        touch-action: none;
    }

    .rondin-editor--view .rondin-editor__image {
        pointer-events: none;
        outline: none;
    }

    .rondin-editor--view .rondin-editor__image button {
        display: none !important;
    }

    @media print {
        .rondin-editor .rondin-editor__image {
            outline: none;
        }

        .rondin-editor .rondin-editor__image button {
            display: none !important;
        }
    }

    /* Optional multimedia reference, outside the printable score. */
    .rondin-editor__media-stage {
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
    }

    .rondin-editor__media-stage > .rondin-editor__scroll {
        min-width: 0;
        flex: 1;
    }

    .rondin-editor__media-stage[data-position="top"] > .rondin-editor__video {
        order: -1;
    }

    .rondin-editor__media-stage[data-position="side"] {
        display: grid;
        grid-template-columns:minmax(0, 1fr) minmax(240px, 35%);
        align-items: start;
    }

    .rondin-editor__video {
        min-width: 0;
        padding: 12px;
        background: #fff;
        border: 1px solid #d8c9b7;
        border-radius: 10px;
        color: #38261d;
    }

    .rondin-editor__video h3 {
        font-size: 14px;
        margin: 0 0 10px;
    }

    .rondin-editor__video-frame {
        aspect-ratio: 16/9;
        background: #171717;
        overflow: hidden;
        border-radius: 6px;
    }

    .rondin-editor__video-frame iframe {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .rondin-editor__video a {
        display: inline-block;
        margin-top: 8px;
        font-size: 13px;
    }

    .rondin-editor__media-settings, .rondin-editor__media-settings [data-media="fields"] {
        display: grid;
        gap: 8px;
        min-width: 0;
    }

    .rondin-editor__media-settings label {
        display: grid;
        gap: 4px;
    }

    .rondin-editor__media-settings .rondin-editor__media-toggle {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .rondin-editor__media-settings input:not([type="checkbox"]), .rondin-editor__media-settings select {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .rondin-editor__media-settings button {
        min-height: 40px;
    }

    .rondin-editor__media-settings [hidden], .rondin-editor__video[hidden] {
        display: none !important;
    }

    @media (max-width: 1100px) {
        .rondin-editor__media-stage[data-position="side"] {
            display: flex;
            flex-direction: column;
        }
    }

    @media print {
        .rondin-editor__video, .rondin-editor__media-settings {
            display: none !important;
        }

        .rondin-editor__media-stage {
            display: block !important;
        }
    }

    .rondin-editor [data-action="save"]:disabled {
        opacity: .45;
        cursor: not-allowed;
        box-shadow: none;
    }


</style>
<style>
    /* ==========================================
   RONDIN - CONFIGURATION OFFCANVAS
   ========================================== */

    .rondin-editor {
        --sidebar-width: 460px;
        --sidebar-z-index: 10050;
    }

    /* ==========================================
       WORKSPACE
       ========================================== */

    .rondin-editor .rondin-editor__workspace {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr);
    }

    /* ==========================================
       BACKDROP
       ========================================== */

    .rondin-editor .rondin-editor__sidebar-backdrop {
        position: fixed;
        inset: 0;

        background: rgba(0, 0, 0, .40);

        z-index: var(--sidebar-z-index);

        touch-action: none;

        animation: rondin-backdrop-in .2s ease;
    }

    /* ==========================================
       SIDEBAR
       ========================================== */

    .rondin-editor .rondin-editor__sidebar {
        position: fixed;

        top: 0;
        right: 0;
        bottom: 0;
        left: auto;

        width: var(--sidebar-width);
        max-width: 94vw;

        height: 100vh;
        height: 100dvh;

        margin: 0;
        padding: 0;

        display: flex;
        flex-direction: column;

        background: #fff;

        border: 0;
        border-radius: 0;

        overflow: hidden;

        z-index: calc(var(--sidebar-z-index) + 1);

        box-shadow: -8px 0 32px rgba(0, 0, 0, .15);

        animation: rondin-sidebar-in .25s ease;
    }

    /* ==========================================
       HEADER
       ========================================== */

    .rondin-editor__sidebar-header {
        flex-shrink: 0;

        padding: 20px 16px;

        background: #fff;

        border-bottom: 1px solid var(--line);
    }

    .rondin-editor__sidebar-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 12px;

        font-size: 19px;
        font-weight: 500;
    }

    .rondin-editor__sidebar-heading > i {
        font-size: 23px;
        color: var(--accent);
    }

    .rondin-editor__sidebar-header p {
        text-align: center;

        font-size: 13px;
        color: var(--muted);

        margin: 12px 0 0;
    }

    /* CLOSE BUTTON */

    .rondin-editor .rondin-editor__sidebar-heading button {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 36px;
        height: 36px;

        min-height: 36px;

        padding: 0;

        border: 0;
        background: transparent;
    }

    /* ==========================================
       SCROLLABLE CONTENT
       ========================================== */

    .rondin-editor__sidebar-content {
        flex: 1;

        min-height: 0;

        padding: 16px;

        overflow-y: auto;
        overflow-x: hidden;

        overscroll-behavior: contain;

        -webkit-overflow-scrolling: touch;

        padding-bottom: calc(
            24px + env(safe-area-inset-bottom, 0px)
        );
    }

    /* ==========================================
       CONFIGURATION BUTTON
       ========================================== */

    .rondin-editor .rondin-editor__configuration-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 6px;

        white-space: nowrap;
        cursor: pointer;
    }

    .rondin-editor .rondin-editor__configuration-toggle.is-active {
        background: var(--ink);
        border-color: var(--ink);
        color: #fff;
    }

    /* ==========================================
       HIDDEN STATES
       ========================================== */

    .rondin-editor .rondin-editor__sidebar[hidden],
    .rondin-editor .rondin-editor__sidebar-backdrop[hidden],
    .rondin-editor--view .rondin-editor__configuration-toggle {
        display: none !important;
    }

    /* ==========================================
       ANIMATIONS
       ========================================== */

    @keyframes rondin-sidebar-in {
        from {
            transform: translateX(100%);
        }

        to {
            transform: translateX(0);
        }
    }

    @keyframes rondin-backdrop-in {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    /* ==========================================
       MOBILE
       ========================================== */

    @media (max-width: 520px) {

        .rondin-editor {
            --sidebar-width: 94vw;
        }

        .rondin-editor .rondin-editor__sidebar {
            padding: 0;
        }

        .rondin-editor__sidebar-content {
            padding: 14px;
        }

        .rondin-editor__sidebar-header {
            padding: 16px 14px;
        }

    }

    /* ==========================================
       PRINT
       ========================================== */

    @media print {

        .rondin-editor .rondin-editor__sidebar,
        .rondin-editor .rondin-editor__sidebar-backdrop {
            display: none !important;
        }

    }
    /* ==========================================
   RONDIN - OFFCANVAS STACKING CONTEXT FIX
   ========================================== */

    #rondin-editor.rondin-editor--configuration-open {
        position: relative;
        z-index: 100000;
    }

    /* PARENT CONTAINERS */

    #wrapper:has(#rondin-editor.rondin-editor--configuration-open),
    .content-render-process:has(#rondin-editor.rondin-editor--configuration-open) {
        z-index: auto;
        overflow: visible;
    }
</style>
<style id="aside-foot">
    /* ==========================================
   RONDIN - FIXED MUSICAL TOOLS
   ========================================== */

    .rondin-editor {
        --musical-sheet-height: 0px;
        --musical-sheet-max-width: 1100px;
        --musical-sheet-z-index: 10000;
    }

    /* ==========================================
       RESERVE SPACE FOR FIXED PANEL
       ========================================== */

    .rondin-editor:not(.rondin-editor--view) {
        padding-bottom: calc(
            var(--musical-sheet-height) + 16px
        );
    }

    /* ==========================================
       FIXED MUSICAL SHEET
       ========================================== */

    .rondin-editor .rondin-editor__musical-sheet {

        position: fixed;

        bottom: 0;
        left: 50%;

        transform: translateX(-50%);

        width: 100%;
        max-width: var(--musical-sheet-max-width);

        box-sizing: border-box;

        z-index: var(--musical-sheet-z-index);

        background: #fff;

        border: 1px solid var(--line);
        border-bottom: 0;

        border-radius: 18px 18px 0 0;

        box-shadow: 0 -6px 28px rgba(56, 38, 29, .15);

        padding: 12px 16px;

        padding-bottom: calc(
            12px + env(safe-area-inset-bottom, 0px)
        );

        max-height: 45vh;
        max-height: 45dvh;

        overflow-y: auto;

        overscroll-behavior: contain;
    }

    /* ==========================================
       HEADER
       ========================================== */

    .rondin-editor__musical-sheet-header {

        display: flex;

        align-items: center;

        gap: 8px;

        margin-bottom: 10px;

        font-size: 13px;

        font-weight: 600;

        color: var(--ink);
    }

    .rondin-editor__musical-sheet-header i {

        font-size: 18px;

        color: var(--accent, #795b40);
    }

    /* ==========================================
       CONTENT
       ========================================== */

    .rondin-editor__musical-sheet-content {

        width: 100%;

        min-width: 0;
    }

    /* ==========================================
       MUSICAL TOOLS - DESKTOP
       ========================================== */

    .rondin-editor
    .rondin-editor__musical-sheet
    .rondin-editor__tools {

        display: grid;

        grid-template-columns:
        repeat(5, minmax(0, 1fr))
        minmax(110px, auto)
        minmax(150px, auto);

        align-items: stretch;

        gap: 8px;

        margin: 0;

        padding: 0;
    }

    /* ==========================================
       MUSICAL BUTTONS
       ========================================== */

    .rondin-editor
    .rondin-editor__musical-sheet
    .rondin-editor__tools > button {

        display: flex;

        align-items: center;

        justify-content: center;

        min-height: 44px;

        padding: 8px;

        font-size: 12px;

        line-height: 1.3;

        white-space: normal;

        text-align: center;

        cursor: pointer;
    }

    /* ==========================================
       SELECTED MUSICAL ACTION
       ========================================== */

    .rondin-editor
    .rondin-editor__musical-sheet
    [data-tool].is-selected {

        background: #e9dcc5;

        border-color: #ad9574;

        color: #38261d;
    }

    /* ==========================================
       REPEAT CONFIGURATION
       ========================================== */

    .rondin-editor
    .rondin-editor__musical-sheet
    .rondin-editor__repeat-config {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 6px;

        margin: 0;

        font-size: 12px;
    }

    .rondin-editor
    .rondin-editor__musical-sheet
    [data-role="repeat-count"] {

        width: 54px;

        min-width: 0;

        min-height: 40px;

        text-align: center;
    }

    /* ==========================================
       TABLETS
       ========================================== */

    @media (max-width: 1024px) {

        .rondin-editor .rondin-editor__musical-sheet {

            max-width: 100%;

            padding: 10px 12px;

            padding-bottom: calc(
                10px + env(safe-area-inset-bottom, 0px)
            );
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__tools {

            grid-template-columns:
            repeat(5, minmax(0, 1fr));
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__repeat-config {

            grid-column: span 2;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        [data-repeat-add] {

            grid-column: span 3;
        }
    }

    /* ==========================================
       MOBILE
       ========================================== */

    @media (max-width: 600px) {

        .rondin-editor .rondin-editor__musical-sheet {

            padding: 10px;

            padding-bottom: calc(
                10px + env(safe-area-inset-bottom, 0px)
            );

            border-radius: 16px 16px 0 0;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__tools {

            grid-template-columns:
            repeat(3, minmax(0, 1fr));

            gap: 6px;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__tools > button {

            min-height: 44px;

            font-size: 11px;

            padding: 6px;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        [data-repeat-add] {

            grid-column: 3;

            grid-row: 2;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__repeat-config {

            grid-column: 1 / -1;

            grid-row: 3;

            justify-content: space-between;
        }

        /* MUSICAL ACTION ORDER */

        .rondin-editor__musical-sheet
        [data-tool="blow"] {
            grid-column: 1;
            grid-row: 1;
        }

        .rondin-editor__musical-sheet
        [data-tool="draw"] {
            grid-column: 2;
            grid-row: 1;
        }

        .rondin-editor__musical-sheet
        [data-tool="rest"] {
            grid-column: 3;
            grid-row: 1;
        }

        .rondin-editor__musical-sheet
        [data-tool="blow-slide"] {
            grid-column: 1;
            grid-row: 2;
        }

        .rondin-editor__musical-sheet
        [data-tool="draw-slide"] {
            grid-column: 2;
            grid-row: 2;
        }
    }

    /* ==========================================
       VIEW MODE
       ========================================== */

    .rondin-editor--view
    .rondin-editor__musical-sheet {

        display: none !important;
    }

    /* ==========================================
       PRINT
       ========================================== */

    @media print {

        .rondin-editor
        .rondin-editor__musical-sheet {

            display: none !important;
        }

        .rondin-editor {

            padding-bottom: 0 !important;
        }
    }
    /* ==========================================
   RONDIN - FIXED COMPONENTS STACKING CONTEXT
   ========================================== */

    #rondin-editor:not(.rondin-editor--view) {

        position: relative;

        z-index: 100000;
    }

     #wrapper:has(#rondin-editor:not(.rondin-editor--view)),
       .content-render-process:has(#rondin-editor:not(.rondin-editor--view)) {

    /*    z-index: auto;*/

      overflow: visible;
  }
</style>

<style id="tool-options-row-option">

    /* ==========================================
       RONDIN - RESPONSIVE ROW CONFIGURATION
       ========================================== */

    .rondin-editor .rondin-editor__row-controls {

        position: relative;

        top: auto;
        right: auto;

        display: flex;
        flex-direction: column;
        align-items: stretch;

        width: 100%;
        max-width: 100%;
        min-width: 0;

        gap: 12px;

        margin: 8px 0 12px;
        padding: 12px;

        background: #faf8f4;

        border: 1px solid #b59a75;
        border-radius: 10px;

        box-shadow: 0 4px 12px rgba(56, 38, 29, .08);

        z-index: 12;

        font-size: 12px;
    }

    /* ==========================================
       HEADER
       ========================================== */

    .rondin-editor__row-controls-header {

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 10px;

        padding-bottom: 10px;

        border-bottom: 1px solid var(--line);
    }

    .rondin-editor__row-controls-identity {

        display: flex;
        align-items: center;

        min-width: 0;
        gap: 10px;
    }

    .rondin-editor__row-controls-symbol {

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        width: 42px;
        height: 42px;

        border-radius: 8px;

        background: #e9dcc5;
        color: var(--accent);

        font-size: 23px;
        font-weight: 600;
    }

    .rondin-editor__row-controls-heading {

        display: flex;
        flex-direction: column;

        min-width: 0;
        gap: 2px;
    }

    .rondin-editor__row-controls-heading strong {

        font-size: 14px;
        color: var(--ink);
    }

    .rondin-editor__row-controls-heading small {

        font-size: 11px;
        color: var(--muted);
    }

    .rondin-editor .rondin-editor__row-controls-close {

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        width: 44px;
        height: 44px;

        padding: 0;

        background: transparent;
        border: 0;

        font-size: 15px;
    }

    /* ==========================================
       BODY - DESKTOP
       ========================================== */

    .rondin-editor__row-controls-body {

        display: grid;

        grid-template-columns:
            repeat(4, minmax(0, 1fr));

        gap: 10px;
    }

    /* ==========================================
       FIELD
       ========================================== */

    .rondin-editor__row-field {

        display: flex;
        flex-direction: column;

        gap: 6px;

        min-width: 0;
        margin: 0;
    }

    .rondin-editor__row-field-label {

        display: flex;
        align-items: center;

        gap: 5px;

        color: var(--muted);

        font-size: 11px;
        font-weight: 600;
    }

    .rondin-editor__row-field-label i {

        font-size: 13px;
        color: var(--accent);
    }

    .rondin-editor
    .rondin-editor__row-field input,

    .rondin-editor
    .rondin-editor__row-field select {

        width: 100%;
        min-width: 0;
        min-height: 44px;

        padding: 8px;

        background: #fff;

        font-size: 12px;
    }

    /* ==========================================
       FOOTER
       ========================================== */

    .rondin-editor__row-controls-footer {

        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 8px;

        padding-top: 10px;

        border-top: 1px solid var(--line);
    }

    .rondin-editor
    .rondin-editor__row-controls-footer button {

        display: flex;
        align-items: center;
        justify-content: center;

        gap: 6px;

        min-height: 44px;
        min-width: 0;

        padding: 8px;

        font-size: 12px;
    }

    .rondin-editor
    .rondin-editor__row-controls-footer
    [data-action="delete"] {

        color: #a43c32;
        border-color: #e5c7c2;
    }

    /* ==========================================
       ACTIVE MUSICAL ROW
       ========================================== */

    .rondin-editor
    .rondin-editor__row.is-configuring
    .rondin-editor__grid {

        background: #faf4e9;
    }

    .rondin-editor
    .rondin-editor__cell.is-active-cell {

        background: #e9dcc5;

        color: var(--ink);

        box-shadow: inset 0 0 0 1px #b59a75;
    }

    .rondin-editor
    .rondin-editor__row.is-configuring
    .rondin-editor__row-menu {

        background: var(--accent);
        color: #fff;
    }

    /* ==========================================
       TABLET
       ========================================== */

    @media (max-width: 1199.98px) {

        .rondin-editor__row-controls-body {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }
    }

    /* ==========================================
       MOBILE
       ========================================== */

    @media (max-width: 767.98px) {

        .rondin-editor .rondin-editor__row-controls {

            padding: 10px;

            gap: 10px;
        }

        .rondin-editor__row-controls-body {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 8px;
        }

        .rondin-editor__row-field[data-row-field="type"],

        .rondin-editor__row-field[data-row-field="register"],

        .rondin-editor__row-field[data-row-field="target"] {

            grid-column: 1 / -1;
        }

        .rondin-editor
        .rondin-editor__row-field input,

        .rondin-editor
        .rondin-editor__row-field select {

            font-size: 16px;
        }

        .rondin-editor__row-controls-heading strong {

            font-size: 13px;
        }

        .rondin-editor__row-controls-symbol {

            width: 36px;
            height: 36px;

            font-size: 20px;
        }
    }

    /* ==========================================
       VIEW MODE
       ========================================== */

    .rondin-editor--view
    .rondin-editor__row-controls {

        display: none !important;
    }

    /* ==========================================
       PRINT
       ========================================== */

    @media print {

        .rondin-editor
        .rondin-editor__row-controls {

            display: none !important;
        }
    }
    /* ==========================================
       RONDIN - LANDSCAPE MUSICAL TOOLS
       ========================================== */

    .rondin-editor
    .rondin-editor__musical-sheet
    .rondin-editor__tools > * {

        min-width: 0;
    }

    @media (orientation: landscape)
    and (max-height: 600px)
    and (min-width: 650px) {

        .rondin-editor .rondin-editor__musical-sheet {

            max-width: 100%;

            padding: 6px 10px;

            padding-bottom: calc(
                6px + env(safe-area-inset-bottom, 0px)
            );

            border-radius: 10px 10px 0 0;
        }

        .rondin-editor__musical-sheet-header {

            display: none;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__tools {

            grid-template-columns:
            repeat(5, minmax(0, 1fr))
            minmax(75px, auto)
            minmax(90px, auto);

            gap: 4px;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__tools > * {

            grid-column: auto;
            grid-row: auto;

            min-width: 0;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__tools > button {

            min-height: 44px;

            padding: 4px;

            font-size: 11px;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        .rondin-editor__repeat-config {

            flex-direction: column;

            gap: 2px;

            font-size: 10px;
        }

        .rondin-editor
        .rondin-editor__musical-sheet
        [data-role="repeat-count"] {

            min-height: 28px;

            width: 45px;

            padding: 2px;
        }
    }
</style>
<style id="rondin-toolbar-component">

    /* ==========================================
       RONDIN - TOOLBAR COMPONENT
       ========================================== */

    .rondin-editor .rondin-editor__toolbar {
        display: grid;

        grid-template-columns:
            minmax(145px, 1fr)
            auto
            auto
            auto;

        align-items: center;
        gap: 10px;

        position: sticky;
        top: var(--toolbar-offset, 80px);
        z-index: 100;

        padding: 10px 12px;
        background: #fff;
    }

    /* ==========================================
       BRAND
       ========================================== */

    .rondin-editor .rondin-editor__brand {
        width: auto;
        min-width: 0;
        margin: 0;
    }

    .rondin-editor__brand strong {
        font-size: 18px;
    }

    .rondin-editor__brand small {
        font-size: 11px;
    }

    /* ==========================================
       ACTION GROUPS
       ========================================== */

    .rondin-editor__toolbar-mode,
    .rondin-editor__toolbar-playback,
    .rondin-editor__toolbar-document {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }

    .rondin-editor__toolbar-playback,
    .rondin-editor__toolbar-document {
        padding-left: 10px;
        border-left: 1px solid var(--line);
    }

    /* ==========================================
       ICON BUTTONS
       ========================================== */

    .rondin-editor .rondin-editor__toolbar-icon,
    .rondin-editor .rondin-editor__configuration-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 44px;
        height: 44px;
        min-height: 44px;

        flex-shrink: 0;
        padding: 0;

        font-size: 18px;
    }

    /* ==========================================
       DOCUMENT BUTTONS
       ========================================== */

    .rondin-editor .rondin-editor__toolbar-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 6px;

        height: 44px;
        min-height: 44px;

        padding: 8px 12px;

        white-space: nowrap;
        font-size: 12px;
    }

    .rondin-editor__toolbar-button i {
        font-size: 17px;
    }

    /* ==========================================
       BPM COMPONENT
       ========================================== */

    .rondin-editor__toolbar-bpm {
        display: flex;
        align-items: center;
        gap: 5px;

        margin: 0;

        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
    }

    .rondin-editor .rondin-editor__toolbar-bpm input {
        width: 60px;
        min-height: 44px;
        padding: 4px;
        text-align: center;
    }

    /* ==========================================
       TABLET
       ========================================== */

    @media (max-width: 1199.98px) {

        .rondin-editor .rondin-editor__toolbar {
            grid-template-columns:
                minmax(0, 1fr)
                auto;

            gap: 8px;
        }

        .rondin-editor__brand {
            grid-column: 1;
            grid-row: 1;
        }

        .rondin-editor__toolbar-mode {
            grid-column: 2;
            grid-row: 1;
            justify-content: flex-end;
        }

        .rondin-editor__toolbar-playback {
            grid-column: 1;
            grid-row: 2;
        }

        .rondin-editor__toolbar-document {
            grid-column: 2;
            grid-row: 2;
            justify-content: flex-end;
        }

        .rondin-editor__toolbar-playback,
        .rondin-editor__toolbar-document {
            border-left: 0;
            padding-left: 0;
        }
    }

    /* ==========================================
       MOBILE
       ========================================== */

    @media (max-width: 767.98px) {

        .rondin-editor .rondin-editor__toolbar {
            padding: 8px;
            gap: 6px;
        }

        .rondin-editor .rondin-editor__brand {
            width: auto;
            min-width: 0;
        }

        .rondin-editor__brand strong {
            font-size: 15px;
        }

        .rondin-editor__brand small {
            font-size: 10px;
        }

        .rondin-editor__toolbar-mode,
        .rondin-editor__toolbar-playback,
        .rondin-editor__toolbar-document {
            gap: 4px;
        }

        .rondin-editor .rondin-editor__toolbar-button {
            width: 44px;
            height: 44px;
            padding: 0;
        }

        .rondin-editor__toolbar-button span {
            display: none;
        }

        .rondin-editor .rondin-editor__toolbar-bpm input {
            width: 48px;
            font-size: 16px;
        }
    }

    /* ==========================================
       VIEW MODE
       ========================================== */

    .rondin-editor--view .rondin-editor__toolbar-document {
        display: none;
    }

    /* ==========================================
       PRINT
       ========================================== */

    @media print {

        .rondin-editor .rondin-editor__toolbar {
            display: none !important;
        }
    }

</style>
<style id="rondin-instrument-component">

    /* ==========================================
       COMPONENT: InstrumentComponent
       ========================================== */

    .rondin-editor {

        --instrument-border: #594b3d;

        --instrument-cover-background: #eee4d3;

        --instrument-wing-background: #e5d8c3;

        --instrument-mouthpiece-background: #e5d8c3;

        --instrument-hole-background: #faf6ed;

        --instrument-hole-active: #f2cf83;

        --instrument-cover-height: 68px;

        --instrument-hole-height: 16px;

        --instrument-side-width: 38px;

        --instrument-logo-size: 54px;

        --instrument-border-width: 2px;

        --instrument-tuning-font-size: 18px;

    }

    /* ==========================================
       INSTRUMENT CONTAINER
       ========================================== */

    .rondin-editor .rondin-editor__instrument-component {

        position: relative;

        width: 100%;

        min-width: 0;

        user-select: none;

    }

    /* ==========================================
       INSTRUMENT COVER
       ========================================== */

    .rondin-editor .rondin-editor__instrument-cover {

        position: relative;

        display: grid;

        grid-template-columns:
            var(--instrument-side-width)
            minmax(0, 1fr)
            var(--instrument-side-width);

        align-items: end;

        height: var(--instrument-cover-height);

    }

    /* ==========================================
       MAIN COVER
       ========================================== */

    .rondin-editor .rondin-editor__cap {

        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;

        justify-content: center;

        height: 100%;

        padding: 0;

        margin: 0;

        background: var(--instrument-cover-background);

        border:
            var(--instrument-border-width)
            solid
            var(--instrument-border);

        border-bottom: 0;

        border-radius: 24px 24px 0 0;

    }

    /* ==========================================
       INSTRUMENT SIDE WINGS
       ========================================== */

    .rondin-editor .rondin-editor__instrument-wing {

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        height: 72%;

        background: var(--instrument-wing-background);

        border:
            var(--instrument-border-width)
            solid
            var(--instrument-border);

        border-bottom: 0;

    }

    .rondin-editor .rondin-editor__instrument-wing--left {

        border-radius: 24px 0 0 0;

        border-right: 0;

    }

    .rondin-editor .rondin-editor__instrument-wing--right {

        border-radius: 0 24px 0 0;

        border-left: 0;

    }

    /* ==========================================
       INSTRUMENT SCREWS
       ========================================== */

    .rondin-editor .rondin-editor__instrument-screw {

        display: block;

        width: 15px;

        height: 9px;

        background: var(--instrument-cover-background);

        border: 2px solid var(--instrument-border);

        border-radius: 50%;

    }

    /* ==========================================
       INSTRUMENT BRAND
       ========================================== */

    .rondin-editor .rondin-editor__instrument-brand {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 100%;

        height: 100%;

        padding: 5px;

    }

    .rondin-editor .rondin-editor__instrument-logo {

        display: block;

        width: var(--instrument-logo-size);

        height: var(--instrument-logo-size);

        max-width: 100%;

        max-height: 100%;

        object-fit: contain;

        pointer-events: none;

        user-select: none;

    }

    /* ==========================================
       INSTRUMENT MOUTHPIECE
       ========================================== */

    .rondin-editor .rondin-editor__instrument-mouthpiece {

        display: grid;

        grid-template-columns:
            var(--instrument-side-width)
            minmax(0, 1fr)
            var(--instrument-side-width);

        background:
            var(--instrument-mouthpiece-background);

    }

    /* ==========================================
       INSTRUMENT TUNING
       ========================================== */

    .rondin-editor .rondin-editor__instrument-tuning {

        display: flex;

        align-items: center;

        justify-content: center;

        min-width: 0;

        font-size: var(--instrument-tuning-font-size);

        font-weight: 700;

        line-height: 1;

        color: var(--instrument-border);

        border:
            var(--instrument-border-width)
            solid
            var(--instrument-border);

        border-right: 0;

    }

    /* ==========================================
       INSTRUMENT END
       ========================================== */

    .rondin-editor .rondin-editor__instrument-end {

        border:
            var(--instrument-border-width)
            solid
            var(--instrument-border);

        border-left: 0;

    }

    /* ==========================================
       INSTRUMENT HOLE GRID
       ========================================== */

    .rondin-editor .rondin-editor__instrument {

        display: grid;

        grid-template-columns:
            repeat(var(--cells), minmax(0, 1fr));

        min-width: 0;

        border-top:
            var(--instrument-border-width)
            solid
            var(--instrument-border);

        border-bottom:
            var(--instrument-border-width)
            solid
            var(--instrument-border);

    }

    /* ==========================================
       INSTRUMENT HOLE
       ========================================== */

    .rondin-editor .rondin-editor__hole {

        display: grid;

        grid-template-rows:
            repeat(2, var(--instrument-hole-height));

        min-width: 0;

        padding: 0;

        margin: 0;

        border: 0;

        border-left: 1px solid var(--instrument-border);

        background: var(--instrument-hole-background);

    }

    .rondin-editor .rondin-editor__hole:last-child {

        border-right: 1px solid var(--instrument-border);

    }

    .rondin-editor .rondin-editor__hole i {

        display: block;

        width: 100%;

        height: 100%;

        margin: 0;

        padding: 0;

        border: 0;

        border-radius: 0;

        background: transparent;

    }

    .rondin-editor .rondin-editor__hole i:first-child {

        border-bottom: 1px solid var(--instrument-border);

    }

    /* ==========================================
       PLAYBACK STATE
       ========================================== */

    .rondin-editor .rondin-editor__hole.is-playing {

        background: var(--instrument-hole-active) !important;

    }

    /* ==========================================
       GROUP ALIGNMENT
       ========================================== */

    .rondin-editor .rondin-editor__groups {

        display: grid;

        grid-template-columns:
            repeat(var(--cells), minmax(0, 1fr));

        margin-left: var(--instrument-side-width);

        margin-right: var(--instrument-side-width);

    }

    .rondin-editor .rondin-editor__groups span {

        min-width: 0;

        font-size: 11px;

        text-align: center;

    }

    /* ==========================================
       SCORE GRID ALIGNMENT
       ========================================== */

    .rondin-editor .rondin-editor__grid {

        margin-left: var(--instrument-side-width);

        margin-right: var(--instrument-side-width);

    }

    /* ==========================================
       TABLET
       ========================================== */

    @media (max-width: 1199.98px) {

        .rondin-editor {

            --instrument-cover-height: 58px;

            --instrument-hole-height: 13px;

            --instrument-side-width: 30px;

            --instrument-logo-size: 44px;

            --instrument-tuning-font-size: 15px;

        }

    }

    /* ==========================================
       MOBILE
       ========================================== */

    @media (max-width: 767.98px) {

        .rondin-editor {

            --instrument-cover-height: 46px;

            --instrument-hole-height: 10px;

            --instrument-side-width: 24px;

            --instrument-logo-size: 34px;

            --instrument-tuning-font-size: 12px;

            --instrument-border-width: 1px;

        }

        .rondin-editor .rondin-editor__cap {

            border-radius: 16px 16px 0 0;

        }

        .rondin-editor .rondin-editor__instrument-wing--left {

            border-radius: 14px 0 0 0;

        }

        .rondin-editor .rondin-editor__instrument-wing--right {

            border-radius: 0 14px 0 0;

        }

        .rondin-editor .rondin-editor__instrument-screw {

            width: 10px;

            height: 6px;

            border-width: 1px;

        }

        .rondin-editor .rondin-editor__groups span {

            font-size: 9px;

        }

    }

    /* ==========================================
       PRINT MODE
       ========================================== */

    @media print {

        .rondin-editor__instrument-component,
        .rondin-editor__instrument-component * {

            print-color-adjust: exact;

            -webkit-print-color-adjust: exact;

        }

    }

</style>

<style id="rondin-status-component">

    /* ==========================================
       COMPONENT: StatusComponent
       ========================================== */

    .rondin-editor {

        --status-width: 420px;
        --status-z-index: 10100;
        --status-radius: 12px;
        --status-top: 16px;

    }

    .rondin-editor .rondin-editor__status-component {

        --status-background: #eff6ff;
        --status-color: #245da5;
        --status-border: #b9d3f5;

        position: fixed;

        top: var(--status-top);
        right: 20px;

        display: flex;
        align-items: flex-start;

        gap: 12px;

        width: var(--status-width);
        max-width: calc(100vw - 32px);

        padding: 16px;
        margin: 0;

        background: var(--status-background);
        color: var(--status-color);

        border: 1px solid var(--status-border);
        border-left: 4px solid var(--status-color);

        border-radius: var(--status-radius);

        box-shadow: 0 8px 30px rgba(0, 0, 0, .15);

        z-index: var(--status-z-index);

        animation: rondin-status-enter .25s ease-out;

    }

    /* ==========================================
       STATUS TYPES
       ========================================== */

    .rondin-editor
    .rondin-editor__status-component[data-status-type="success"] {
        --status-background: #edf8f0;
        --status-color: #287a46;
        --status-border: #b7ddc3;
    }

    .rondin-editor
    .rondin-editor__status-component[data-status-type="error"] {
        --status-background: #fff0ef;
        --status-color: #b42318;
        --status-border: #efb9b5;
    }

    .rondin-editor
    .rondin-editor__status-component[data-status-type="warning"] {
        --status-background: #fff7e6;
        --status-color: #94620e;
        --status-border: #efd5a0;
    }

    .rondin-editor
    .rondin-editor__status-component[data-status-type="loading"] {
        --status-background: #f4f0e9;
        --status-color: #795b40;
        --status-border: #ded5c9;
    }

    /* ==========================================
       STATUS ICON
       ========================================== */

    .rondin-editor__status-icon {

        display: flex;
        align-items: center;
        justify-content: center;

        width: 30px;
        height: 30px;

        flex-shrink: 0;

        font-size: 25px;
        line-height: 1;

        color: var(--status-color);

    }

    /* ==========================================
       STATUS CONTENT
       ========================================== */

    .rondin-editor__status-content {

        display: flex;
        flex-direction: column;

        flex: 1;

        gap: 5px;

        min-width: 0;

    }

    .rondin-editor__status-content strong {

        font-size: 14px;
        font-weight: 700;

        line-height: 1.4;

        color: var(--status-color);

    }

    .rondin-editor__status-content span {

        font-size: 13px;
        line-height: 1.5;

        overflow-wrap: anywhere;

        color: var(--status-color);
        white-space: pre-line;

    }

    /* ==========================================
       CLOSE BUTTON
       ========================================== */

    .rondin-editor .rondin-editor__status-close {

        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 32px;
        height: 32px;
        min-height: 32px;

        flex-shrink: 0;

        padding: 0;

        border: 0;
        background: transparent;

        color: var(--status-color);

        font-size: 15px;

    }

    .rondin-editor .rondin-editor__status-close:hover {

        background: rgba(0, 0, 0, .05);

    }

    /* ==========================================
       LOADING ANIMATION
       ========================================== */

    .rondin-editor__status-component[data-status-type="loading"]
    .rondin-editor__status-icon i {

        animation: rondin-status-spin 1s linear infinite;

    }

    @keyframes rondin-status-spin {

        to {
            transform: rotate(360deg);
        }

    }

    @keyframes rondin-status-enter {

        from {
            opacity: 0;
            transform: translateY(-12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }

    }

    /* ==========================================
       MOBILE
       ========================================== */

    @media (max-width: 767.98px) {

        .rondin-editor .rondin-editor__status-component {

            top: 12px;

            left: 12px;
            right: 12px;

            width: auto;
            max-width: none;

            padding: 12px;

            gap: 10px;

        }

        .rondin-editor .rondin-editor__status-close {

            width: 44px;
            height: 44px;

        }

    }

    /* ==========================================
       HIDDEN STATE
       ========================================== */

    .rondin-editor .rondin-editor__status-component[hidden] {

        display: none !important;

    }

    /* ==========================================
       REDUCED MOTION
       ========================================== */

    @media (prefers-reduced-motion: reduce) {

        .rondin-editor .rondin-editor__status-component,
        .rondin-editor .rondin-editor__status-icon i {

            animation: none !important;

        }

    }

    /* ==========================================
       PRINT
       ========================================== */

    @media print {

        .rondin-editor .rondin-editor__status-component {

            display: none !important;

        }

    }

</style>
