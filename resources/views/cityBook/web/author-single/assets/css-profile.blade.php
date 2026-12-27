<style>

    /* ==========================================
       YAPITA TOURISM PROFILE
    ========================================== */

    .ytp {
        --ytp-primary: #445EF2;
        --ytp-yellow: #FACC39;

        --ytp-text: #172033;
        --ytp-muted: #64748b;
        --ytp-border: #e2e8f0;
        --ytp-surface: #f8fafc;

        display: grid;
        gap: 16px;

        width: 100%;

        margin-bottom: 24px;

        color: var(--ytp-text);
        text-align: left;
    }

    .ytp *,
    .ytp *::before,
    .ytp *::after {
        box-sizing: border-box;
    }

    .ytp h2,
    .ytp h3,
    .ytp h4,
    .ytp p {
        margin: 0;
        float: none;
        text-align: left;
        text-transform: none;
    }

    /* ==========================================
       PROFESSIONAL PROFILE
    ========================================== */

    .ytp__hero {
        display: flex;
        align-items: flex-start;
        gap: 16px;

        padding: 24px;

        border-radius: 14px;

        background: linear-gradient(
            135deg,
            #445EF2,
            #3046c7
        );

        color: #fff;
    }

    .ytp__hero-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 54px;
        height: 54px;
        flex-shrink: 0;

        border-radius: 14px;

        background: rgba(255,255,255,.16);

        font-size: 28px;
    }

    .ytp__hero-content {
        min-width: 0;
        flex: 1;
    }

    .ytp__hero h2 {
        color: #fff;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.4;
    }

    .ytp__hero-subtitle {
        display: block;

        margin-top: 3px;

        font-size: 12px;
        color: #e0e7ff;
    }

    .ytp__hero p {
        margin-top: 14px;

        color: #f8faff !important;

        font-size: 13px;
        line-height: 1.7;

        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .ytp__experience {
        display: flex;
        align-items: center;
        gap: 8px;

        margin-top: 12px;

        color: #fff;

        font-size: 12px;
    }

    .ytp__demo-label {
        display: inline-block;

        margin-top: 8px;
        padding: 4px 8px;

        border-radius: 5px;

        background: rgba(255,255,255,.16);
        color: #fff;

        font-size: 11px;
    }

    /* ==========================================
       STATISTICS
    ========================================== */

    .ytp__stats {
        display: grid;

        grid-template-columns:
        repeat(3, minmax(0, 1fr));

        gap: 10px;
    }

    .ytp__stat {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;

        padding: 16px;

        border: 1px solid var(--ytp-border);
        border-radius: 12px;

        background: #fff;
    }

    .ytp__stat > i {
        color: var(--ytp-primary);
        font-size: 19px;
    }

    .ytp__stat strong {
        color: var(--ytp-text);

        font-size: 25px;
        font-weight: 700;
        line-height: 1.1;
    }

    .ytp__stat small {
        color: var(--ytp-muted);

        font-size: 11px;
        line-height: 1.4;
    }

    .ytp__stat--verified > i {
        color: #168557;
    }

    /* ==========================================
       PANELS
    ========================================== */

    .ytp__panel {
        padding: 20px;

        border: 1px solid var(--ytp-border);
        border-radius: 14px;

        background: #fff;
    }

    .ytp__section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;

        margin-bottom: 16px;
    }

    .ytp h3 {
        display: flex;
        align-items: center;
        gap: 8px;

        color: var(--ytp-text);

        font-size: 16px;
        font-weight: 700;
        line-height: 1.4;
    }

    .ytp h3 i {
        color: var(--ytp-primary);
    }

    .ytp__counter {
        display: flex;
        align-items: center;
        justify-content: center;

        min-width: 28px;
        height: 28px;

        padding: 0 8px;

        border-radius: 8px;

        background: #eef2ff;

        color: var(--ytp-primary);

        font-size: 12px;
        font-weight: 600;
    }

    /* ==========================================
       LANGUAGES AND SPECIALTIES
    ========================================== */

    .ytp__information-group
    + .ytp__information-group {
        margin-top: 18px;
    }

    .ytp__tags {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;

        margin-top: 12px;
    }

    .ytp__tag {
        padding: 7px 11px;

        border-radius: 20px;

        background: #eef2ff;
        color: #3046c7;

        font-size: 11px;
        font-weight: 500;
    }

    /* ==========================================
       ROUTE CARDS
    ========================================== */

    .ytp__routes {
        display: grid;

        grid-template-columns:
        repeat(2, minmax(0, 1fr));

        gap: 10px;
    }

    .ytp__route-card {
        display: flex;
        align-items: center;
        gap: 10px;

        min-width: 0;

        padding: 8px;

        border: 1px solid var(--ytp-border);
        border-radius: 11px;

        background: #fff;
    }

    .ytp__route-card:hover {
        border-color: #a9b5fb;
    }

    .ytp__route-image {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 88px;
        height: 88px;
        flex: 0 0 88px;

        border-radius: 8px;
        overflow: hidden;

        background: #eef2ff;
        color: var(--ytp-primary);
    }

    .ytp__route-image img {
        display: block;

        width: 100%;
        height: 100%;

        object-fit: cover;
    }

    .ytp__route-image > i {
        font-size: 24px;
    }

    .ytp__route-content {
        min-width: 0;
        flex: 1;
    }

    .ytp__route-content h4 {
        color: var(--ytp-text);

        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;

        overflow-wrap: anywhere;
    }

    .ytp__route-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;

        margin-top: 8px;

        color: var(--ytp-primary) !important;

        font-size: 11px;
        font-weight: 600;
    }

    /* ==========================================
       CERTIFICATIONS
    ========================================== */

    .ytp__certifications {
        display: grid;
        gap: 9px;
    }

    .ytp__certification-group {
        overflow: hidden;

        border: 1px solid var(--ytp-border);
        border-radius: 10px;
    }

    .ytp__certification-summary {
        display: flex;
        align-items: center;
        gap: 12px;

        padding: 13px;

        list-style: none;
        cursor: pointer;

        user-select: none;
    }

    .ytp__certification-summary::-webkit-details-marker {
        display: none;
    }

    .ytp__certification-summary:hover {
        background: #f5f7ff;
    }

    .ytp__certificate-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        flex: 0 0 38px;
        width: 38px;
        height: 38px;

        border-radius: 9px;

        background: #eef2ff;
        color: var(--ytp-primary);

        font-size: 17px;
    }

    .ytp__certificate-heading {
        display: flex;
        flex-direction: column;
        gap: 4px;

        min-width: 0;
        flex: 1;
    }

    .ytp__certificate-heading strong {
        color: var(--ytp-text);

        font-size: 13px;
        font-weight: 600;
        line-height: 1.5;
    }

    .ytp__certificate-heading small {
        color: var(--ytp-muted);
        font-size: 11px;
    }

    .ytp__certificate-arrow {
        color: var(--ytp-muted);

        transition: transform .2s ease;
    }

    .ytp__certification-group[open]
    .ytp__certificate-arrow {
        transform: rotate(180deg);
    }

    .ytp__certificate-list {
        padding: 0 13px 8px;

        border-top: 1px solid var(--ytp-border);

        background: #fafbfc;
    }

    .ytp__certificate {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;

        padding: 12px 0;

        border-bottom: 1px solid var(--ytp-border);
    }

    .ytp__certificate:last-child {
        border-bottom: 0;
    }

    .ytp__certificate-data {
        display: flex;
        flex-direction: column;
        gap: 4px;

        min-width: 0;
        flex: 1;
    }

    .ytp__certificate-data strong {
        color: var(--ytp-text);
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }

    .ytp__certificate-data small {
        color: var(--ytp-muted);

        font-size: 11px;
        line-height: 1.4;

        overflow-wrap: anywhere;
    }

    .ytp__certificate-status {
        flex-shrink: 0;
    }

    /* ==========================================
       STATUS BADGES
    ========================================== */

    .ytp__badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;

        padding: 5px 8px;

        border-radius: 20px;

        font-size: 10px;
        font-weight: 600;
    }

    .ytp__badge--verified {
        background: #e6f7ec;
        color: #168557;
    }

    .ytp__badge--pending {
        background: #fff4dd;
        color: #946000;
    }

    .ytp__badge--demo {
        background: #f1f5f9;
        color: #64748b;
    }

    /* ==========================================
       EMPTY STATES
    ========================================== */

    .ytp__empty {
        padding: 14px;

        border-radius: 8px;

        background: var(--ytp-surface);

        color: var(--ytp-muted) !important;

        font-size: 12px;
        line-height: 1.6;
    }

    /* ==========================================
       RESPONSIVE
    ========================================== */

    @media (max-width: 767px) {

        .ytp {
            gap: 12px;
        }

        .ytp__hero {
            padding: 18px;
            gap: 12px;
        }

        .ytp__hero h2 {
            font-size: 18px;
        }

        .ytp__panel {
            padding: 15px;
        }

        .ytp__stats {
            gap: 6px;
        }

        .ytp__stat {
            padding: 12px 9px;
        }

        .ytp__stat strong {
            font-size: 22px;
        }

        .ytp__routes {
            grid-template-columns: 1fr;
        }

        .ytp__route-image {
            width: 80px;
            height: 80px;
            flex-basis: 80px;
        }

        .ytp__certificate {
            flex-wrap: wrap;
        }

    }

</style>
