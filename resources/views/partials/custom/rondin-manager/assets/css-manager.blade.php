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
        text-align: left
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
        margin-bottom: 14px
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
        font: 500 clamp(13px, 2vw, 23px)/1 system-ui;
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
