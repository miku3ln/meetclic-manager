@extends('layouts.cityBook')
@section('data-header')

@endsection
@section('data-modal')


@endsection
@section('additional-styles')
    <link href="{{ URL::asset($resourcePathServer.'libs/toast/jquery.toast.min.css') }}" rel="stylesheet"
          type="text/css">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet"/>
    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >
    <style>
        section {
            padding: 5px 0 !important;
        }

    </style>
    <style id="tracking-report-filter-business">

        /* ==========================================
           BUSINESS FILTER
           ========================================== */

        .tracking-report-filter__business {
            margin-bottom: 12px;
            min-width: 0;
        }

        .tracking-report-filter__business-count {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            white-space: nowrap;
        }

        .tracking-report-filter__business-help {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin-top: 8px;
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

        /* ==========================================
           SELECT2
           ========================================== */

        .tracking-report-filter__business
        .select2-container {
            width: 100% !important;
            min-width: 0;
        }

        .tracking-report-filter__business
        .select2-selection--single {
            min-height: 44px;
            height: auto;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            background: #ffffff;
        }

        .tracking-report-filter__business
        .select2-selection__rendered {
            min-height: 42px;
            display: flex !important;
            align-items: center;
            padding-left: 12px !important;
            padding-right: 48px !important;
        }

        .tracking-report-filter__business
        .select2-selection__arrow {
            height: 42px !important;
            right: 6px !important;
        }

        .tracking-report-filter__business
        .select2-selection__clear {
            position: absolute;
            right: 26px;
            top: 8px;
        }

        .tracking-report-filter__business
        .select2-container--focus
        .select2-selection--single,

        .tracking-report-filter__business
        .select2-container--open
        .select2-selection--single {
            border-color: #2454d6;
        }

        /* ==========================================
           BUSINESS OPTION
           ========================================== */

        .tracking-report-business-option {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 48px;
            padding: 4px;
        }

        .tracking-report-business-option__avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #64748b;
            overflow: hidden;
        }

        .tracking-report-business-option__avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tracking-report-business-option__information {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
            gap: 3px;
        }

        .tracking-report-business-option__name {
            font-size: 13px;
            font-weight: 600;
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.3;
        }

        .tracking-report-business-option__detail {
            font-size: 11px;
            color: #64748b;
        }

        .tracking-report-business-option__status {
            padding: 4px 7px;
            font-size: 10px;
            font-weight: 600;
            border-radius: 6px;
            white-space: nowrap;
        }

        .tracking-report-business-option__status--active {
            background: #dcfce7;
            color: #15803d;
        }

        .tracking-report-business-option__status--inactive {
            background: #f1f5f9;
            color: #64748b;
        }

        /* ==========================================
           SELECTED BUSINESS
           ========================================== */

        .tracking-report-business-selection {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            font-size: 13px;
            font-weight: 600;
        }

        .tracking-report-business-selection i {
            color: #2454d6;
        }

        .tracking-report-business-selection span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .select2-results__option--highlighted
        .tracking-report-business-option__detail {
            color: inherit;
        }

        /* ==========================================
           RESPONSIVE
           ========================================== */

        @media (max-width: 576px) {

            .tracking-report-business-option {
                gap: 8px;
            }

            .tracking-report-business-option__avatar {
                width: 34px;
                height: 34px;
                flex-basis: 34px;
            }

            .tracking-report-business-option__name {
                font-size: 12px;
            }

            .tracking-report-business-option__status {
                font-size: 9px;
                padding: 3px 5px;
            }

            .tracking-report-filter__business-count {
                font-size: 10px;
            }

        }

    </style>
    <style id="behavior">

        /* ==========================================
           BEHAVIOR REPORT
           ========================================== */

        .tracking-report-behavior {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        /* ==========================================
           SUMMARY
           ========================================== */

        .tracking-report-behavior__summary {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .tracking-report-behavior__kpi {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            min-width: 0;
        }

        .tracking-report-behavior__kpi i {
            font-size: 20px;
        }

        .tracking-report-behavior__kpi span {
            font-size: 12px;
            color: #64748b;
        }

        .tracking-report-behavior__kpi strong {
            font-size: 25px;
            font-weight: 700;
            color: #1e293b;
        }

        /* ==========================================
           TABS
           ========================================== */

        .tracking-report-behavior__tabs {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px;
            border-radius: 10px;
            background: #f1f5f9;
            max-width: 100%;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .tracking-report-behavior__tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 1 0 auto;
            gap: 7px;
            padding: 10px 14px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: background .2s ease,
            color .2s ease;
        }

        .tracking-report-behavior__tab:hover {
            background: rgba(255, 255, 255, .65);
        }

        .tracking-report-behavior__tab--active {
            background: #fff;
            color: #2454d6;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
        }

        /* ==========================================
           FILTERS
           ========================================== */

        .tracking-report-behavior__filters {
            display: grid;
            grid-template-columns:
            minmax(0, 1fr) 120px 42px;
            gap: 10px;
        }

        .tracking-report-behavior__search {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            color: #64748b;
            min-width: 0;
        }

        .tracking-report-behavior__search:focus-within {
            border-color: #2454d6;
        }

        .tracking-report-behavior__search input {
            width: 100%;
            min-width: 0;
            padding: 0;
            border: 0;
            outline: none;
            background: transparent;
            color: #334155;
            font-size: 13px;
        }

        .tracking-report-behavior__select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font-size: 12px;
        }

        .tracking-report-behavior__reset {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            color: #64748b;
            cursor: pointer;
        }

        .tracking-report-behavior__reset:hover {
            color: #2454d6;
            background: #eff6ff;
        }

        /* ==========================================
           BODY
           ========================================== */

        .tracking-report-behavior__body {
            display: grid;
            grid-template-columns:
            minmax(0, 1.15fr)
            minmax(0, 1fr);
            align-items: start;
            gap: 20px;
        }

        .tracking-report-behavior__chart {
            width: 100%;
            min-width: 0;
            max-height: 650px;
            overflow-y: auto;
        }

        .tracking-report-behavior__details {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 10px;
            min-width: 0;
            max-height: 650px;
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .tracking-report-behavior__details-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
        }

        /* ==========================================
           DETAIL ITEM
           ========================================== */

        .tracking-report-behavior__item {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            min-width: 0;
        }

        .tracking-report-behavior__item-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .tracking-report-behavior__rank {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 8px;
            background: #eff6ff;
            color: #2454d6;
            font-size: 12px;
            font-weight: 700;
        }

        .tracking-report-behavior__identity {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .tracking-report-behavior__identity strong {
            font-size: 13px;
            line-height: 1.5;
            color: #1e293b;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .tracking-report-behavior__identity small {
            font-size: 11px;
            color: #64748b;
        }

        .tracking-report-behavior__value {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            flex-shrink: 0;
        }

        .tracking-report-behavior__value strong {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }

        .tracking-report-behavior__value small {
            font-size: 11px;
            color: #64748b;
        }

        /* ==========================================
           PROGRESS
           ========================================== */

        .tracking-report-behavior__progress {
            width: 100%;
            height: 7px;
            background: #edf2f7;
            border-radius: 10px;
            overflow: hidden;
        }

        .tracking-report-behavior__bar {
            height: 100%;
            border-radius: 10px;
            transition: width .3s ease;
        }

        /* ==========================================
           METRICS
           ========================================== */

        .tracking-report-behavior__metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .tracking-report-behavior__metrics span {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 8px;
            border-radius: 6px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            min-width: 0;
        }

        .tracking-report-behavior__metrics i {
            color: #475569;
            flex-shrink: 0;
        }

        /* ==========================================
           URL ACTIONS
           ========================================== */

        .tracking-report-behavior__url-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }

        .tracking-report-behavior__url-actions button,
        .tracking-report-behavior__url-actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #fff;
            color: #2454d6;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .tracking-report-behavior__url-actions button:hover,
        .tracking-report-behavior__url-actions a:hover {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        /* ==========================================
           RESPONSIVE - DESKTOP
           ========================================== */

        @media (max-width: 1199.98px) {

            .tracking-report-behavior__summary {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

        }

        /* ==========================================
           RESPONSIVE - TABLET
           ========================================== */

        @media (max-width: 991.98px) {

            .tracking-report-behavior__body {
                grid-template-columns: minmax(0, 1fr);
            }

        }

        /* ==========================================
           RESPONSIVE - MOBILE
           ========================================== */

        @media (max-width: 767.98px) {

            .tracking-report-behavior {
                gap: 12px;
            }

            .tracking-report-behavior__summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .tracking-report-behavior__kpi {
                padding: 12px;
            }

            .tracking-report-behavior__kpi strong {
                font-size: 22px;
            }

            .tracking-report-behavior__tabs {
                width: 100%;
            }

            .tracking-report-behavior__tab {
                padding: 9px 12px;
            }

            .tracking-report-behavior__filters {
                grid-template-columns:
                minmax(0, 1fr) 90px 36px;
                gap: 6px;
            }

            .tracking-report-behavior__details {
                padding: 4px;
            }

            .tracking-report-behavior__item {
                padding: 10px;
            }

        }

        @media (max-width: 359.98px) {

            .tracking-report-behavior__search {
                grid-column: 1 / -1;
            }

            .tracking-report-behavior__filters {
                grid-template-columns: minmax(0, 1fr) 40px;
            }

            .tracking-report-behavior__metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

    </style>

    <style id="business">

        .tracking-report-business {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        .tracking-report-business__summary {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .tracking-report-business__kpi {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
        }

        .tracking-report-business__kpi i {
            font-size: 20px;
        }

        .tracking-report-business__kpi span {
            font-size: 12px;
            color: #64748b;
        }

        .tracking-report-business__kpi strong {
            font-size: 25px;
            color: #1e293b;
            font-weight: 700;
        }

        /* PLATFORM */

        .tracking-report-business__platform {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            color: #475569;
        }

        .tracking-report-business__platform > i {
            font-size: 22px;
        }

        .tracking-report-business__platform > div {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 3px;
        }

        .tracking-report-business__platform small {
            font-size: 11px;
            color: #64748b;
        }

        /* FILTERS */

        .tracking-report-business__filters {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 220px 110px;
            gap: 10px;
        }

        .tracking-report-business__search {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 9px 12px;
            color: #64748b;
            min-width: 0;
        }

        .tracking-report-business__search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: none;
            background: transparent;
            font-size: 13px;
        }

        .tracking-report-business__select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font-size: 12px;
        }

        /* BODY */

        .tracking-report-business__body {
            display: grid;
            grid-template-columns:
            minmax(0, 1.15fr)
            minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .tracking-report-business__chart {
            min-width: 0;
            width: 100%;
            max-height: 620px;
            overflow-y: auto;
        }

        .tracking-report-business__details {
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-height: 620px;
            overflow-y: auto;
            padding: 10px;
            min-width: 0;
        }

        .tracking-report-business__details-header {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
        }

        /* BUSINESS ITEM */

        .tracking-report-business__item {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .tracking-report-business__item-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tracking-report-business__rank {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 8px;
            background: #eff6ff;
            color: #2454d6;
            font-size: 12px;
            font-weight: 700;
        }

        .tracking-report-business__identity {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .tracking-report-business__identity strong {
            font-size: 13px;
            color: #1e293b;
            overflow-wrap: anywhere;
        }

        .tracking-report-business__identity small {
            font-size: 11px;
            color: #64748b;
        }

        .tracking-report-business__value {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            flex-shrink: 0;
        }

        .tracking-report-business__value strong {
            font-size: 16px;
            color: #1e293b;
        }

        .tracking-report-business__value small {
            font-size: 11px;
            color: #64748b;
        }

        .tracking-report-business__progress {
            width: 100%;
            height: 7px;
            border-radius: 10px;
            background: #edf2f7;
            overflow: hidden;
        }

        .tracking-report-business__bar {
            height: 100%;
            border-radius: 10px;
            transition: width .3s ease;
        }

        .tracking-report-business__metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .tracking-report-business__metrics span {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 8px;
            border-radius: 6px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 1199.98px) {

            .tracking-report-business__summary {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

        }

        @media (max-width: 991.98px) {

            .tracking-report-business__body {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 767.98px) {

            .tracking-report-business__summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .tracking-report-business__kpi {
                padding: 12px;
            }

            .tracking-report-business__filters {
                grid-template-columns: minmax(0, 1fr) 100px;
            }

            .tracking-report-business__search {
                grid-column: 1 / -1;
            }

            .tracking-report-business__details {
                padding: 4px;
            }

        }

    </style>
    <style id="geographic">

        .tracking-report-geographic {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        .tracking-report-geographic__summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .tracking-report-geographic__kpi {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
        }

        .tracking-report-geographic__kpi i {
            font-size: 20px;
        }

        .tracking-report-geographic__kpi span {
            color: #64748b;
            font-size: 12px;
        }

        .tracking-report-geographic__kpi strong {
            font-size: 25px;
            font-weight: 700;
            color: #1e293b;
        }

        .tracking-report-geographic__filters {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px;
            background: #f1f5f9;
            border-radius: 10px;
            width: fit-content;
            max-width: 100%;
            overflow-x: auto;
        }

        .tracking-report-geographic__tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 15px;
            border: 0;
            background: transparent;
            border-radius: 8px;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
        }

        .tracking-report-geographic__tab--active {
            background: #fff;
            color: #2454d6;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
        }

        .tracking-report-geographic__body {
            display: grid;
            grid-template-columns:
            minmax(0, 1.15fr)
            minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .tracking-report-geographic__chart {
            min-width: 0;
            width: 100%;
        }

        .tracking-report-geographic__details {
            display: flex;
            flex-direction: column;
            gap: 18px;
            max-height: 520px;
            overflow-y: auto;
            padding: 12px;
            min-width: 0;
        }

        .tracking-report-geographic__details-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
            color: #64748b;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .tracking-report-geographic__item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .tracking-report-geographic__item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #253247;
        }

        .tracking-report-geographic__item-header span {
            overflow-wrap: anywhere;
        }

        .tracking-report-geographic__item-header i {
            color: #64748b;
            margin-right: 4px;
        }

        .tracking-report-geographic__progress {
            width: 100%;
            height: 8px;
            background: #edf2f7;
            border-radius: 10px;
            overflow: hidden;
        }

        .tracking-report-geographic__bar {
            height: 100%;
            border-radius: 10px;
            transition: width .3s ease;
        }

        .tracking-report-geographic__metrics {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            font-size: 11px;
            color: #64748b;
        }

        @media (max-width: 991.98px) {

            .tracking-report-geographic__body {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 767.98px) {

            .tracking-report-geographic__summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .tracking-report-geographic__kpi {
                padding: 12px;
            }

            .tracking-report-geographic__filters {
                width: 100%;
            }

            .tracking-report-geographic__tab {
                flex: 1 0 auto;
                padding: 9px 12px;
            }

            .tracking-report-geographic__details {
                padding: 6px;
            }

        }

    </style>
    <style id="placement">

        /* ==========================================
           PLACEMENT SUMMARY
           ========================================== */

        .tracking-report-placement__summary {

            display: grid;

            grid-template-columns:
            repeat(5, minmax(0, 1fr));

            gap: 12px;

            margin-bottom: 20px;
        }

        .tracking-report-placement__indicator {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 14px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 10px;

            min-width: 0;
        }

        .tracking-report-placement__indicator i {

            font-size: 24px;

            color: #2454d6;
        }

        .tracking-report-placement__indicator div {

            display: flex;

            flex-direction: column;

            gap: 4px;

            min-width: 0;
        }

        .tracking-report-placement__indicator span {

            font-size: 11px;

            color: #64748b;
        }

        .tracking-report-placement__indicator strong {

            font-size: 22px;

            color: #253247;

            overflow-wrap: anywhere;
        }

        /* ==========================================
           CHART AND DISTRIBUTION
           ========================================== */

        .tracking-report-placement__grid {

            display: grid;

            grid-template-columns:
            minmax(0, 1.2fr)
            minmax(0, 1fr);

            gap: 16px;

            align-items: start;
        }

        .tracking-report-placement__panel {

            padding: 14px;

            min-width: 0;

            border: 1px solid #e2e8f0;

            border-radius: 10px;

            background: #ffffff;
        }

        .tracking-report-placement__title {

            display: flex;

            align-items: center;

            gap: 8px;

            font-size: 14px;

            font-weight: 700;

            margin: 0 0 16px;

            color: #253247;
        }

        .tracking-report-placement__title i {

            color: #2454d6;
        }

        .tracking-report-placement__chart {

            width: 100%;

            min-width: 0;
        }

        .tracking-report-placement__sources {

            display: flex;

            flex-direction: column;

            gap: 14px;

            max-height: 440px;

            overflow-y: auto;

            padding-right: 6px;
        }

        .tracking-report-placement__source {

            display: flex;

            flex-direction: column;

            gap: 7px;
        }

        .tracking-report-placement__source-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 8px;

            font-size: 12px;

            color: #475569;
        }

        .tracking-report-placement__source-header span {

            display: flex;

            align-items: center;

            gap: 6px;
        }

        .tracking-report-placement__source-header strong {

            white-space: nowrap;
        }

        .tracking-report-placement__progress {

            height: 8px;

            width: 100%;

            background: #edf2f7;

            border-radius: 8px;

            overflow: hidden;
        }

        .tracking-report-placement__bar {

            height: 100%;

            border-radius: 8px;

            transition: width .3s ease;
        }

        /* ==========================================
           TABLE
           ========================================== */

        .tracking-report-placement__table-panel {

            margin-top: 16px;
        }

        .tracking-report-placement__table-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 12px;

            margin-bottom: 12px;
        }

        .tracking-report-placement__table-header
        .tracking-report-placement__title {

            margin: 0;
        }

        .tracking-report-placement__search {

            max-width: 280px;

            font-size: 12px;
        }

        .tracking-report-placement__table {

            width: 100%;

            font-size: 12px;

            white-space: nowrap;

            margin-bottom: 0;
        }

        .tracking-report-placement__table th {

            background: #f8fafc;

            color: #475569;

            font-weight: 600;
        }

        .tracking-report-placement__table td {

            vertical-align: middle;
        }

        .tracking-report-placement__code {

            display: inline-block;

            padding: 4px 8px;

            border-radius: 5px;

            background: #eef3ff;

            color: #2454d6;

            font-size: 11px;
        }

        .tracking-report-placement__pagination {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 10px;

            padding-top: 14px;

            font-size: 12px;

            color: #64748b;
        }

        .tracking-report-placement__pagination-actions {

            display: flex;

            gap: 6px;
        }

        /* ==========================================
           RESPONSIVE
           ========================================== */

        @media (max-width: 1199.98px) {

            .tracking-report-placement__summary {

                grid-template-columns:
                repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {

            .tracking-report-placement__summary {

                grid-template-columns:
                repeat(2, minmax(0, 1fr));

                gap: 8px;
            }

            .tracking-report-placement__grid {

                grid-template-columns:
                minmax(0, 1fr);
            }

            .tracking-report-placement__indicator {

                padding: 10px;

                gap: 8px;
            }

            .tracking-report-placement__indicator strong {

                font-size: 18px;
            }

            .tracking-report-placement__indicator i {

                font-size: 20px;
            }

            .tracking-report-placement__panel {

                padding: 10px;
            }

            .tracking-report-placement__search {

                max-width: 100%;
            }
        }

        @media (max-width: 359.98px) {

            .tracking-report-placement__summary {

                grid-template-columns:
                minmax(0, 1fr);
            }
        }

    </style>
    <style id="technology">

        /* ==========================================
           TECHNOLOGY REPORT
           ========================================== */

        .tracking-report-technology__summary {

            display: grid;

            grid-template-columns:
            repeat(4, minmax(0, 1fr));

            gap: 12px;

            margin-bottom: 16px;
        }

        .tracking-report-technology__indicator {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 12px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 8px;

            min-width: 0;
        }

        .tracking-report-technology__indicator i {

            color: #2454d6;

            font-size: 24px;
        }

        .tracking-report-technology__indicator div {

            display: flex;

            flex-direction: column;

            gap: 4px;

            min-width: 0;
        }

        .tracking-report-technology__indicator span {

            font-size: 11px;

            color: #64748b;
        }

        .tracking-report-technology__indicator strong {

            font-size: 22px;

            color: #253247;

            overflow-wrap: anywhere;
        }

        /* ==========================================
           DIMENSIONS GRID
           ========================================== */

        .tracking-report-technology__grid {

            display: grid;

            grid-template-columns:
            repeat(2, minmax(0, 1fr));

            gap: 14px;
        }

        .tracking-report-technology__card {

            min-width: 0;

            padding: 14px;

            background: #ffffff;

            border: 1px solid #e2e8f0;

            border-radius: 10px;
        }

        .tracking-report-technology__title {

            display: flex;

            align-items: center;

            gap: 8px;

            margin: 0 0 12px;

            font-size: 14px;

            font-weight: 700;

            color: #253247;
        }

        .tracking-report-technology__title i {

            color: #2454d6;
        }

        .tracking-report-technology__chart {

            width: 100%;

            min-width: 0;
        }

        /* ==========================================
           DETAILS
           ========================================== */

        .tracking-report-technology__details {

            display: flex;

            flex-direction: column;

            gap: 0;

            margin-top: 12px;
        }

        .tracking-report-technology__item {

            display: flex;

            align-items: center;

            gap: 8px;

            padding: 10px 0;

            border-bottom: 1px solid #f1f5f9;

            font-size: 12px;
        }

        .tracking-report-technology__item:last-child {

            border-bottom: 0;
        }

        .tracking-report-technology__dot {

            width: 9px;

            height: 9px;

            flex-shrink: 0;

            border-radius: 50%;
        }

        .tracking-report-technology__name {

            flex: 1;

            min-width: 0;

            color: #475569;

            overflow-wrap: anywhere;
        }

        .tracking-report-technology__value {

            color: #64748b;

            text-align: right;

            font-variant-numeric: tabular-nums;
        }

        .tracking-report-technology__percentage {

            min-width: 58px;

            color: #253247;

            text-align: right;

            font-variant-numeric: tabular-nums;
        }

        /* ==========================================
           TABLET
           ========================================== */

        @media (max-width: 1199.98px) {

            .tracking-report-technology__summary {

                grid-template-columns:
                repeat(2, minmax(0, 1fr));
            }
        }

        /* ==========================================
           MOBILE
           ========================================== */

        @media (max-width: 767.98px) {

            .tracking-report-technology__grid {

                grid-template-columns: minmax(0, 1fr);

                gap: 10px;
            }

            .tracking-report-technology__card {

                padding: 10px;
            }

            .tracking-report-technology__indicator {

                gap: 8px;

                padding: 10px;
            }

            .tracking-report-technology__indicator strong {

                font-size: 18px;
            }

            .tracking-report-technology__indicator i {

                font-size: 20px;
            }
        }

        @media (max-width: 359.98px) {

            .tracking-report-technology__summary {

                grid-template-columns: minmax(0, 1fr);
            }
        }

    </style>
    <style id="language">
        /* ==========================================
   LANGUAGE REPORT COMPONENT
   ========================================== */

        .tracking-report-language {

            display: grid;

            grid-template-columns:
        repeat(2, minmax(0, 1fr));

            align-items: center;

            gap: 20px;
        }

        .tracking-report-language__chart {

            width: 100%;

            min-width: 0;
        }

        .tracking-report-language__details {

            display: flex;

            flex-direction: column;

            gap: 20px;

            min-width: 0;

            padding: 12px;
        }

        .tracking-report-language__item {

            display: flex;

            flex-direction: column;

            gap: 8px;
        }

        .tracking-report-language__header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 8px;

            font-size: 13px;

            color: #253247;
        }

        .tracking-report-language__name {

            display: flex;

            align-items: center;

            gap: 8px;

            font-weight: 600;
        }

        .tracking-report-language__dot {

            width: 10px;

            height: 10px;

            flex-shrink: 0;

            border-radius: 50%;
        }

        .tracking-report-language__progress {

            width: 100%;

            height: 8px;

            background: #edf2f7;

            border-radius: 10px;

            overflow: hidden;
        }

        .tracking-report-language__bar {

            height: 100%;

            border-radius: 10px;

            transition: width .3s ease;
        }

        .tracking-report-language__metrics {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 6px;

            font-size: 11px;

            color: #64748b;
        }

        /* ==========================================
           RESPONSIVE
           ========================================== */

        @media (max-width: 767.98px) {

            .tracking-report-language {

                grid-template-columns: minmax(0, 1fr);

                gap: 8px;
            }

            .tracking-report-language__details {

                padding: 8px;
            }
        }
    </style>
    <style id="highchart">

        /* ==========================================
           REPORT INDICATORS
           ========================================== */

        .tracking-report-indicators {

            display: grid;

            grid-template-columns:
        repeat(5, minmax(0, 1fr));

            gap: 12px;

            margin-top: 16px;
            margin-bottom: 16px;
        }

        .tracking-report-indicator {

            display: flex;
            align-items: center;

            gap: 12px;

            min-width: 0;

            padding: 16px 12px;

            background: #ffffff;

            border: 1px solid #e2e8f0;
            border-radius: 10px;

            box-shadow: 0 3px 10px rgba(15, 23, 42, .035);
        }

        .tracking-report-indicator__icon {

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            width: 42px;
            height: 42px;

            border-radius: 9px;

            font-size: 20px;
        }

        .tracking-report-indicator__icon--blue {

            background: #eef3ff;
            color: #2454d6;
        }

        .tracking-report-indicator__icon--purple {

            background: #f3e8ff;
            color: #8b5cf6;
        }

        .tracking-report-indicator__icon--orange {

            background: #fff7ed;
            color: #ea580c;
        }

        .tracking-report-indicator__icon--green {

            background: #dcfce7;
            color: #16a34a;
        }

        .tracking-report-indicator__icon--cyan {

            background: #ecfeff;
            color: #0891b2;
        }

        .tracking-report-indicator__content {

            display: flex;
            flex-direction: column;

            min-width: 0;

            gap: 4px;
        }

        .tracking-report-indicator__label {

            color: #64748b;

            font-size: 11px;
            font-weight: 500;
        }

        .tracking-report-indicator__value {

            color: #253247;

            font-size: 24px;
            font-weight: 700;
            line-height: 1.2;

            overflow-wrap: anywhere;
        }

        .tracking-report-indicator__variation {

            display: inline-flex;
            align-items: center;

            gap: 4px;

            font-size: 11px;
            font-weight: 600;
        }

        .tracking-report-indicator__variation--up {

            color: #16a34a;
        }

        .tracking-report-indicator__variation--down {

            color: #dc2626;
        }

        .tracking-report-indicator__variation--equal {

            color: #64748b;
        }

        /* ==========================================
           REPORT DASHBOARD
           ========================================== */

        .tracking-report-dashboard {

            position: relative;

            display: flex;
            flex-direction: column;

            gap: 12px;

            min-width: 0;
        }

        .tracking-report-chart {

            min-width: 0;

            padding: 16px;

            background: #ffffff;

            border: 1px solid #e2e8f0;
            border-radius: 12px;

            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        .tracking-report-chart__header {

            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 14px;
        }

        .tracking-report-chart__title {

            display: flex;
            align-items: center;

            gap: 8px;

            margin: 0 0 5px;

            color: #253247;

            font-size: 16px;
            font-weight: 700;
        }

        .tracking-report-chart__title i {

            color: #2454d6;
        }

        .tracking-report-chart__description {

            margin: 0;

            color: #64748b;

            font-size: 12px;
        }

        .tracking-report-chart__canvas,
        .tracking-report-chart__comparison {

            width: 100%;
            min-width: 0;
        }

        .tracking-report-chart__comparison {

            margin-top: 20px;
            padding-top: 16px;

            border-top: 1px solid #e2e8f0;
        }

        /* ==========================================
           LOADING
           ========================================== */

        .tracking-report-dashboard__loading {

            position: absolute;

            inset: 0;

            z-index: 10;

            display: flex;
            align-items: center;
            justify-content: center;

            gap: 10px;

            min-height: 120px;

            background: rgba(255, 255, 255, .88);

            border-radius: 12px;

            color: #2454d6;

            font-size: 13px;
            font-weight: 600;
        }

        /* ==========================================
           ERROR AND EMPTY STATE
           ========================================== */

        .tracking-report-dashboard__error {

            padding: 12px 14px;

            background: #fff1f2;

            border: 1px solid #fecdd3;
            border-radius: 8px;

            color: #be123c;

            font-size: 13px;
        }

        .tracking-report-chart__empty {

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            gap: 12px;

            min-height: 260px;

            color: #64748b;

            font-size: 13px;
            text-align: center;
        }

        .tracking-report-chart__empty i {

            color: #cbd5e1;

            font-size: 42px;
        }

        .tracking-report-dashboard [hidden] {

            display: none !important;
        }

        /* ==========================================
           TABLET
           ========================================== */

        @media (max-width: 1199.98px) {

            .tracking-report-indicators {

                grid-template-columns:
            repeat(3, minmax(0, 1fr));
            }
        }

        /* ==========================================
           MOBILE
           ========================================== */

        @media (max-width: 767.98px) {

            .tracking-report-indicators {

                grid-template-columns:
            repeat(2, minmax(0, 1fr));

                gap: 8px;
            }

            .tracking-report-indicator {

                padding: 12px 8px;

                gap: 8px;
            }

            .tracking-report-indicator__icon {

                width: 34px;
                height: 34px;

                font-size: 16px;
            }

            .tracking-report-indicator__value {

                font-size: 20px;
            }

            .tracking-report-chart {

                padding: 12px;
            }

            .tracking-report-chart__title {

                font-size: 14px;
            }
        }

        @media (max-width: 359.98px) {

            .tracking-report-indicators {

                grid-template-columns: 1fr;
            }
        }

    </style>
    <style id="dasboard-head">

        /* ==========================================
           TRACKING REPORT MANAGER
           ========================================== */

        .tracking-report-manager {

            --trf-primary: #2454d6;
            --trf-primary-light: #eef3ff;
            --trf-text: #253247;
            --trf-muted: #718096;
            --trf-border: #e2e8f0;
            --trf-background: #ffffff;

            width: 100%;
            padding: 16px;

            text-align: left;
            color: var(--trf-text);
        }

        .tracking-report-manager__header {

            margin-bottom: 16px;
        }

        .tracking-report-manager__title {

            display: flex;
            align-items: center;
            gap: 10px;

            margin: 0 0 5px;

            font-size: 24px;
            font-weight: 700;

            color: var(--trf-text);
        }

        .tracking-report-manager__title i {

            color: var(--trf-primary);
        }

        .tracking-report-manager__description {

            margin: 0;

            font-size: 13px;

            color: var(--trf-muted);
        }

        .tracking-report-manager__filters {

            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* ==========================================
           FILTER PANEL
           ========================================== */

        .tracking-report-filter {

            width: 100%;
            min-width: 0;
        }

        .tracking-report-filter__panel {

            padding: 16px;

            background: var(--trf-background);

            border: 1px solid var(--trf-border);
            border-radius: 12px;

            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        .tracking-report-filter__header {

            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;

            gap: 8px;

            margin-bottom: 14px;
        }

        .tracking-report-filter__heading {

            display: flex;
            align-items: center;
            gap: 8px;

            font-size: 15px;
            font-weight: 700;
        }

        .tracking-report-filter__heading i {

            color: var(--trf-primary);
            font-size: 18px;
        }

        .tracking-report-filter__timezone {

            display: flex;
            align-items: center;
            gap: 5px;

            color: var(--trf-muted);
            font-size: 11px;
        }

        /* ==========================================
           QUICK PERIODS
           ========================================== */

        .tracking-report-filter__quick-periods {

            display: flex;
            flex-wrap: wrap;
            align-items: center;

            gap: 6px;

            margin-bottom: 16px;
        }

        .tracking-report-filter__quick-button {

            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 32px;

            padding: 6px 12px;

            border: 1px solid var(--trf-border);
            border-radius: 6px;

            background: #ffffff;
            color: var(--trf-text);

            font-size: 12px;
            font-weight: 500;

            cursor: pointer;

            transition: background .2s, color .2s, border-color .2s;
        }

        .tracking-report-filter__quick-button:hover {

            border-color: var(--trf-primary);

            color: var(--trf-primary);

            background: var(--trf-primary-light);
        }

        .tracking-report-filter__quick-button--active,
        .tracking-report-filter__quick-button--active:hover {

            background: var(--trf-primary);
            border-color: var(--trf-primary);

            color: #ffffff;
        }

        /* ==========================================
           TEMPORAL GRID
           ========================================== */

        .tracking-report-filter__grid {

            display: grid;

            grid-template-columns:
        minmax(0, 1.3fr)
        minmax(0, 1fr)
        minmax(0, 1fr)
        minmax(0, 1fr);

            gap: 12px;
        }

        .tracking-report-filter__field {

            display: flex;
            flex-direction: column;

            min-width: 0;

            gap: 5px;
        }

        .tracking-report-filter__field label {

            margin: 0;

            color: var(--trf-text);

            font-size: 12px;
            font-weight: 600;
        }

        .tracking-report-filter__field .form-control,
        .tracking-report-filter__field .form-select {

            width: 100%;
            min-width: 0;
            min-height: 40px;

            margin: 0;

            border: 1px solid var(--trf-border);
            border-radius: 7px;

            background-color: #ffffff;

            font-size: 13px;
            color: var(--trf-text);

            box-shadow: none;
        }

        .tracking-report-filter__field .form-control:focus,
        .tracking-report-filter__field .form-select:focus {

            border-color: var(--trf-primary);

            box-shadow: 0 0 0 3px rgba(36, 84, 214, .08);
        }

        /* ==========================================
           COMPARISON
           ========================================== */

        .tracking-report-filter__comparison {

            display: flex;
            align-items: center;

            margin-top: 16px;

            font-size: 13px;
        }

        .tracking-report-filter__comparison .form-check {

            margin: 0;
        }

        .tracking-report-filter__comparison .form-check-input {

            cursor: pointer;
        }

        .tracking-report-filter__comparison
        .form-check-input:checked {

            background-color: var(--trf-primary);
            border-color: var(--trf-primary);
        }

        /* ==========================================
           HISTORY
           ========================================== */

        .tracking-report-filter__history {

            display: flex;
            align-items: center;

            gap: 6px;

            margin-top: 12px;

            color: var(--trf-muted);

            font-size: 11px;
        }

        /* ==========================================
           VALIDATION
           ========================================== */

        .tracking-report-filter__error {

            margin-top: 12px;
            padding: 10px 12px;

            background: #fff1f2;
            color: #be123c;

            border: 1px solid #fecdd3;
            border-radius: 6px;

            font-size: 12px;
        }

        .tracking-report-filter__error[hidden] {

            display: none !important;
        }

        /* ==========================================
           ACTIONS
           ========================================== */

        .tracking-report-filter__actions {

            display: flex;
            justify-content: flex-end;
            align-items: center;

            gap: 8px;

            margin-top: 14px;
            padding-top: 14px;

            border-top: 1px solid var(--trf-border);
        }

        .tracking-report-filter__actions .btn {

            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 6px;

            min-height: 36px;

            padding: 7px 14px;

            font-size: 12px;
            font-weight: 600;

            border-radius: 6px;
        }

        .tracking-report-filter__apply {

            background: var(--trf-primary);
            border-color: var(--trf-primary);

            color: #ffffff;
        }

        .tracking-report-filter__apply:hover {

            background: #1944bc;
            border-color: #1944bc;

            color: #ffffff;
        }

        /* ==========================================
           FILTER SUMMARY
           ========================================== */

        .tracking-report-manager__summary {

            margin-top: 12px;
        }

        .tracking-report-summary {

            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 10px;

            padding: 10px 12px;

            background: #f8fafc;

            border: 1px solid var(--trf-border);
            border-radius: 8px;
        }

        .tracking-report-summary__title {

            display: inline-flex;
            align-items: center;

            gap: 6px;

            font-size: 12px;
            font-weight: 600;
        }

        .tracking-report-summary__items {

            display: flex;
            flex-wrap: wrap;

            gap: 6px;
        }

        .tracking-report-summary__item {

            display: inline-flex;
            align-items: center;

            gap: 5px;

            padding: 5px 9px;

            background: var(--trf-primary-light);

            border-radius: 5px;

            color: var(--trf-primary);

            font-size: 11px;
            font-weight: 500;
        }

        /* ==========================================
           TABLET
           ========================================== */

        @media (max-width: 991.98px) {

            .tracking-report-filter__grid {

                grid-template-columns:
            repeat(2, minmax(0, 1fr));
            }
        }

        /* ==========================================
           MOBILE
           ========================================== */

        @media (max-width: 575.98px) {

            .tracking-report-manager {

                padding: 10px;
            }

            .tracking-report-manager__title {

                font-size: 20px;
            }

            .tracking-report-filter__panel {

                padding: 12px;
            }

            .tracking-report-filter__grid {

                grid-template-columns:
            repeat(2, minmax(0, 1fr));

                gap: 10px;
            }

            .tracking-report-filter__quick-periods {

                flex-wrap: nowrap;

                overflow-x: auto;

                padding-bottom: 5px;

                scrollbar-width: thin;
            }

            .tracking-report-filter__quick-button {

                flex-shrink: 0;

                white-space: nowrap;
            }

            .tracking-report-filter__actions .btn {

                flex: 1;
            }

            .tracking-report-summary {

                align-items: flex-start;
                flex-direction: column;
            }

            .tracking-report-filter__timezone {

                font-size: 10px;
            }
        }

        @media (max-width: 359.98px) {

            .tracking-report-filter__grid {

                grid-template-columns: minmax(0, 1fr);
            }
        }

    </style>

    @include('partials.custom.yapit-tracking-link-manager.assets.css-manager')

@endsection
@section('additional-scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ URL::asset($resourcePathServer.'libs/blockui/blockui.min.js') }}"></script>

    <script src="{{ URL::asset($resourcePathServer.'libs/toast/jquery.toast.min.js') }}"
            type='text/javascript'></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    @include('partials.custom.yapit-tracking-link-manager.assets.js-manager')

    <script>
        class TrackingReportLanguageUtil {

            constructor($root, charts) {

                this.$root = $root;

                this.charts = charts;

                this.key = 'language';

                this.numberFormatter =
                    new Intl.NumberFormat('es-EC', {
                        maximumFractionDigits: 2
                    });
            }

            // ==========================================
            // MAIN RENDER
            // ==========================================

            render(data = {}) {

                const report = data.reports?.language;

                const $component = this.$root.find(
                    '[data-role="language-component"]'
                );

                if (!report) {

                    this.destroy();

                    $component.prop('hidden', true);

                    return this;
                }

                $component.prop('hidden', false);

                this.renderChart(report);

                this.renderDetails(report);

                return this;
            }

            // ==========================================
            // HIGHCHARTS
            // ==========================================

            renderChart(report) {

                const container = this.$root.find(
                    '[data-role="language-chart"]'
                ).get(0);

                if (!container) {
                    return this;
                }

                const total = Number(report.total || 0);

                this.charts.destroyChart(this.key);

                if (total <= 0) {

                    $(container).html(`
                <div class="tracking-report-chart__empty">
                    <i class="bi bi-translate"></i>
                    <span>No existe actividad registrada.</span>
                </div>
            `);

                    return this;
                }

                $(container).empty();

                this.charts.create(
                    this.key,
                    container,
                    {
                        chart: {
                            type: 'pie',
                            height: 320,
                            backgroundColor: 'transparent'
                        },

                        title: {
                            text: this.formatNumber(total),
                            verticalAlign: 'middle',
                            floating: true,
                            y: -10,
                            style: {
                                fontSize: '26px',
                                fontWeight: '700'
                            }
                        },

                        subtitle: {
                            text: 'Interacciones',
                            verticalAlign: 'middle',
                            floating: true,
                            y: 14
                        },

                        tooltip: {
                            pointFormat:
                                '<b>{point.y:,.0f}</b> interacciones' +
                                '<br/>{point.percentage:.2f}% del total'
                        },

                        plotOptions: {

                            pie: {
                                innerSize: '68%',

                                size: '85%',

                                borderWidth: 2,

                                borderColor: '#ffffff',

                                allowPointSelect: true,

                                cursor: 'pointer',

                                showInLegend: false,

                                dataLabels: {
                                    enabled: false
                                }
                            }
                        },

                        series: report.chart.series,

                        exporting: {
                            enabled: true,
                            filename: 'yapita-language-activity'
                        }
                    }
                );

                return this;
            }

            // ==========================================
            // LANGUAGE DETAILS
            // ==========================================

            renderDetails(report) {

                const rows = report.chart?.rows || [];

                const html = rows.map(item => {

                    const percentage = Math.max(
                        0,
                        Math.min(
                            100,
                            Number(item.percentage) || 0
                        )
                    );

                    const color = /^#[0-9a-f]{6}$/i.test(item.color)
                        ? item.color
                        : '#64748b';

                    return `
                <div class="tracking-report-language__item">

                    <div class="tracking-report-language__header">

                        <div class="tracking-report-language__name">

                            <span
                                class="tracking-report-language__dot"
                                style="background:${color}"
                            ></span>

                            ${this.escapeHtml(item.name)}

                        </div>

                        <strong>
                            ${this.formatNumber(percentage)}%
                        </strong>

                    </div>

                    <div class="tracking-report-language__progress">

                        <div
                            class="tracking-report-language__bar"
                            style="
                                width:${percentage}%;
                                background:${color};
                            "
                        ></div>

                    </div>

                    <div class="tracking-report-language__metrics">

                        <span>
                            ${this.formatNumber(
                        item.totalInteractions
                    )} interacciones
                        </span>

                        <span>
                            ${this.formatNumber(
                        item.uniqueVisitors
                    )} visitantes únicos
                        </span>

                    </div>

                </div>
            `;

                }).join('');

                this.$root.find(
                    '[data-role="language-details"]'
                ).html(html);

                return this;
            }

            // ==========================================
            // HELPERS
            // ==========================================

            formatNumber(value) {

                return this.numberFormatter.format(
                    Number(value || 0)
                );
            }

            escapeHtml(value) {

                return String(value ?? '').replace(
                    /[&<>"']/g,
                    character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[character]
                );
            }

            // ==========================================
            // DESTROY
            // ==========================================

            destroy() {

                this.charts.destroyChart(this.key);

                this.$root.find(
                    '[data-role="language-details"]'
                ).empty();

                this.$root.find(
                    '[data-role="language-chart"]'
                ).empty();

                return this;
            }
        }

        window.TrackingReportLanguageUtil =
            TrackingReportLanguageUtil;
    </script>
    <script>
        function initTrackingReportFilters() {

            trackingReportFilter =
                new TrackingReportFilterUtil({

                    selector: '#tracking-report-manager',

                    config: window.TrackingReportConfig

                });

            initTrackingReportEvents();

            trackingReportFilter.init();
        }

        function initTrackingReportEvents() {

            // ==========================================
            // INITIAL FILTERS
            // ==========================================

            trackingReportFilter.on(
                'filters:ready',
                filters => {

                    console.log(
                        '[FILTERS READY]',
                        filters
                    );

                }
            );

            // ==========================================
            // FILTER CHANGE
            // ==========================================

            trackingReportFilter.on(
                'filters:change',
                ({dimension, filters, valid}) => {

                    console.log(
                        '[FILTERS CHANGE]',
                        dimension,
                        filters,
                        valid
                    );

                }
            );

            // ==========================================
            // APPLY FILTERS
            // ==========================================

            trackingReportFilter.on(
                'filters:apply',
                filters => {

                    console.log(
                        '[FILTERS APPLY]',
                        filters
                    );

                    // TODO:
                    // Request report data using AJAX.

                }
            );

            // ==========================================
            // RESET FILTERS
            // ==========================================

            trackingReportFilter.on(
                'filters:reset',
                filters => {

                    console.log(
                        '[FILTERS RESET]',
                        filters
                    );

                }
            );

        }
    </script>
    <script id="technology-util">

        class TrackingReportTechnologyUtil {

            constructor($root, charts) {

                this.$root = $root;

                this.charts = charts;

                this.key = 'technology';

                this.chartKeys = new Set();

                this.numberFormatter =
                    new Intl.NumberFormat('es-EC', {
                        maximumFractionDigits: 2
                    });
            }

            // ==========================================
            // MAIN RENDER
            // ==========================================

            render(data = {}) {

                const report = data.reports?.technology;

                const $component = this.$root.find(
                    '[data-role="technology-component"]'
                );

                this.destroy();

                if (!report) {

                    $component.prop('hidden', true);

                    return this;
                }

                $component.prop('hidden', false);

                this.renderSummary(report.summary || {});

                this.renderDimensions(
                    report.dimensions || {}
                );

                return this;
            }

            // ==========================================
            // SUMMARY
            // ==========================================

            renderSummary(summary) {

                const items = [
                    {
                        label: 'Interacciones',
                        value: this.formatNumber(
                            summary.totalInteractions
                        ),
                        icon: 'bi-cursor'
                    },
                    {
                        label: 'Sin bot detectado',
                        value: this.formatNumber(
                            summary.nonBotInteractions
                        ),
                        icon: 'bi-person'
                    },
                    {
                        label: 'Bots detectados',
                        value: this.formatNumber(
                            summary.botInteractions
                        ),
                        icon: 'bi-robot'
                    },
                    {
                        label: 'Actividad automatizada detectada',
                        value: this.formatNumber(
                            summary.botPercentage
                        ) + '%',
                        icon: 'bi-percent'
                    }
                ];

                const html = items.map(item => `

                <div class="tracking-report-technology__indicator">

                    <i class="bi ${item.icon}"></i>

                    <div>

                        <span>
                            ${item.label}
                        </span>

                        <strong>
                            ${item.value}
                        </strong>

                    </div>

                </div>

            `).join('');

                this.$root.find(
                    '[data-role="technology-summary"]'
                ).html(html);

                return this;
            }

            // ==========================================
            // DIMENSION LAYOUT
            // ==========================================

            renderDimensions(dimensions) {

                const items = Object.entries(dimensions);

                const html = items.map(([key, report]) => {

                    const safeKey = this.escapeHtml(key);

                    const icon = /^bi-[a-z0-9-]+$/.test(report.icon)
                        ? report.icon
                        : 'bi-bar-chart';

                    return `

                    <article
                        class="tracking-report-technology__card"
                        data-technology="${safeKey}"
                    >

                        <h4 class="tracking-report-technology__title">

                            <i class="bi ${icon}"></i>

                            ${this.escapeHtml(report.title)}

                        </h4>

                        <div
                            class="tracking-report-technology__chart"
                            data-role="technology-chart"
                        ></div>

                        <div
                            class="tracking-report-technology__details"
                            data-role="technology-details"
                        ></div>

                    </article>

                `;

                }).join('');

                this.$root.find(
                    '[data-role="technology-grid"]'
                ).html(html);

                items.forEach(([key, report]) => {

                    this.renderChart(key, report);

                    this.renderDetails(key, report);
                });

                return this;
            }

            // ==========================================
            // GET DIMENSION CONTAINER
            // ==========================================

            getDimensionContainer(key) {

                return this.$root.find(
                    '[data-technology]'
                ).filter(function () {

                    return $(this).attr(
                        'data-technology'
                    ) === key;
                });
            }

            // ==========================================
            // HIGHCHARTS
            // ==========================================

            renderChart(key, report) {

                const $dimension =
                    this.getDimensionContainer(key);

                const container = $dimension.find(
                    '[data-role="technology-chart"]'
                ).get(0);

                if (!container) {

                    return this;
                }

                const rows = report.chart?.rows || [];

                const total = Number(report.total || 0);

                if (!rows.length || total <= 0) {

                    $(container).html(`

                    <div class="tracking-report-chart__empty">

                        <i class="bi bi-bar-chart"></i>

                        <span>
                            No existe actividad registrada.
                        </span>

                    </div>

                `);

                    return this;
                }

                const chartKey = `${this.key}-${key}`;

                const options = key === 'device'

                    ? this.getPieOptions(report)

                    : this.getBarOptions(report);

                const chart = this.charts.create(
                    chartKey,
                    container,
                    options
                );

                if (chart) {

                    this.chartKeys.add(chartKey);
                }

                return this;
            }

            // ==========================================
            // PIE OPTIONS
            // ==========================================

            getPieOptions(report) {

                return {

                    chart: {
                        type: 'pie',
                        height: 300,
                        backgroundColor: 'transparent'
                    },

                    title: {
                        text: this.formatNumber(report.total),
                        verticalAlign: 'middle',
                        floating: true,
                        y: -8,
                        style: {
                            fontSize: '25px',
                            fontWeight: '700'
                        }
                    },

                    subtitle: {
                        text: 'Interacciones',
                        verticalAlign: 'middle',
                        floating: true,
                        y: 14
                    },

                    tooltip: {
                        pointFormat:
                            '<b>{point.y:,.0f}</b> interacciones' +
                            '<br/>{point.percentage:.2f}% del total'
                    },

                    plotOptions: {

                        pie: {
                            innerSize: '68%',
                            size: '85%',
                            borderWidth: 2,
                            borderColor: '#ffffff',

                            dataLabels: {
                                enabled: false
                            }
                        }
                    },

                    series: report.chart.series,

                    exporting: {
                        enabled: true,
                        filename: 'yapita-devices'
                    }
                };
            }

            // ==========================================
            // BAR OPTIONS
            // ==========================================

            getBarOptions(report) {

                const rows = report.chart?.rows || [];

                return {

                    chart: {
                        type: 'bar',
                        height: Math.max(
                            300,
                            rows.length * 35 + 100
                        ),
                        backgroundColor: 'transparent'
                    },

                    title: {
                        text: null
                    },

                    xAxis: {

                        categories: rows.map(
                            item => item.name
                        ),

                        title: {
                            text: null
                        },

                        labels: {
                            style: {
                                fontSize: '11px'
                            }
                        }
                    },

                    yAxis: {
                        min: 0,
                        max: 100,

                        title: {
                            text: 'Participación (%)'
                        },

                        labels: {
                            format: '{value}%'
                        }
                    },

                    legend: {
                        enabled: false
                    },

                    tooltip: {

                        pointFormat:
                            '<b>{point.custom.totalInteractions:,.0f}</b>' +
                            ' interacciones<br/>' +
                            '{point.y:.2f}% del total'
                    },

                    plotOptions: {

                        bar: {

                            borderRadius: 4,

                            dataLabels: {
                                enabled: true,
                                format: '{point.y:.2f}%'
                            }
                        }
                    },

                    series: [
                        {
                            name: 'Participación',

                            data: rows.map(item => ({

                                y: Number(
                                    item.percentage || 0
                                ),

                                color: item.color,

                                custom: {

                                    totalInteractions: Number(
                                        item.totalInteractions || 0
                                    )
                                }
                            }))
                        }
                    ],

                    exporting: {
                        enabled: true,
                        filename: `yapita-${report.key}`
                    }
                };
            }

            // ==========================================
            // DETAILS
            // ==========================================

            renderDetails(key, report) {

                const rows = report.chart?.rows || [];

                const html = rows.map(item => {

                    const color = /^#[0-9a-f]{6}$/i.test(item.color)
                        ? item.color
                        : '#64748b';

                    return `

                    <div class="tracking-report-technology__item">

                        <span
                            class="tracking-report-technology__dot"
                            style="background:${color}"
                        ></span>

                        <span
                            class="tracking-report-technology__name"
                        >
                            ${this.escapeHtml(item.name)}
                        </span>

                        <span
                            class="tracking-report-technology__value"
                        >
                            ${this.formatNumber(
                        item.totalInteractions
                    )}
                        </span>

                        <strong
                            class="tracking-report-technology__percentage"
                        >
                            ${this.formatNumber(
                        item.percentage
                    )}%
                        </strong>

                    </div>

                `;

                }).join('');

                this.getDimensionContainer(key).find(
                    '[data-role="technology-details"]'
                ).html(html);

                return this;
            }

            // ==========================================
            // HELPERS
            // ==========================================

            formatNumber(value) {

                return this.numberFormatter.format(
                    Number(value || 0)
                );
            }

            escapeHtml(value) {

                return String(value ?? '').replace(
                    /[&<>"']/g,
                    character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[character]
                );
            }

            // ==========================================
            // DESTROY
            // ==========================================

            destroy() {

                this.chartKeys.forEach(key => {

                    this.charts.destroyChart(key);
                });

                this.chartKeys.clear();

                this.$root.find(
                    '[data-role="technology-grid"]'
                ).empty();

                this.$root.find(
                    '[data-role="technology-summary"]'
                ).empty();

                return this;
            }
        }

        window.TrackingReportTechnologyUtil =
            TrackingReportTechnologyUtil;

    </script>
    <script id="tracking-report-geographic">

        class TrackingReportGeographicUtil {

            constructor($root, charts) {

                this.$root = $root;
                this.charts = charts;

                this.key = 'geographic';
                this.level = 'country';
                this.report = null;

                this.numberFormatter =
                    new Intl.NumberFormat('es-EC', {
                        maximumFractionDigits: 2
                    });
            }

            getComponent() {

                return this.$root.find(
                    '[data-role="geographic-component"]'
                );
            }

            render(data = {}) {

                this.report = data.reports?.geographic;

                const $component = this.getComponent();

                if (!this.report) {

                    this.destroy();

                    $component.prop('hidden', true);

                    return this;
                }

                $component.prop('hidden', false);

                if (!this.report.levels?.[this.level]) {

                    this.level =
                        this.report.defaultLevel || 'country';
                }

                this.renderSummary();
                this.renderFilters();
                this.renderChart();
                this.renderDetails();
                this.bindEvents();

                return this;
            }

            renderSummary() {

                const summary = this.report.summary || {};

                const items = [
                    {
                        label: 'Países',
                        value: summary.totalCountries,
                        icon: 'bi-globe',
                        color: '#2454d6'
                    },
                    {
                        label: 'Regiones',
                        value: summary.totalRegions,
                        icon: 'bi-map',
                        color: '#16a34a'
                    },
                    {
                        label: 'Ciudades',
                        value: summary.totalCities,
                        icon: 'bi-buildings',
                        color: '#8b5cf6'
                    },
                    {
                        label: 'Cobertura geográfica',
                        value:
                            this.formatNumber(
                                summary.coveragePercentage
                            ) + '%',
                        icon: 'bi-geo-alt',
                        color: '#0891b2',
                        formatted: true
                    }
                ];

                const html = items.map(item => `

                <div class="tracking-report-geographic__kpi">

                    <i class="bi ${item.icon}"
                       style="color:${item.color}"></i>

                    <span>${item.label}</span>

                    <strong>
                        ${item.formatted
                    ? item.value
                    : this.formatNumber(item.value)}
                    </strong>

                </div>

            `).join('');

                this.getComponent()
                    .find('[data-role="geographic-summary"]')
                    .html(html);

                return this;
            }

            renderFilters() {

                const catalog = this.report.catalog || {};

                const html = Object.entries(catalog)
                    .map(([key, item]) => `

                    <button
                        type="button"
                        class="tracking-report-geographic__tab
                            ${this.level === key
                        ? 'tracking-report-geographic__tab--active'
                        : ''}"
                        data-geographic-level="${key}"
                        aria-pressed="${this.level === key}">

                        <i class="bi ${this.escapeHtml(item.icon)}"></i>

                        ${this.escapeHtml(item.name)}

                    </button>

                `).join('');

                this.getComponent()
                    .find('[data-role="geographic-filters"]')
                    .html(html);

                return this;
            }

            getRows() {

                return this.report
                    ?.levels?.[this.level]?.rows || [];
            }

            renderChart() {

                const container = this.getComponent()
                    .find('[data-role="geographic-chart"]')
                    .get(0);

                if (!container) {
                    return this;
                }

                const rows = this.getRows();

                this.charts.destroyChart(this.key);

                if (!rows.length ||
                    Number(this.report.total) <= 0) {

                    $(container).html(`
                    <div class="tracking-report-chart__empty">
                        <i class="bi bi-globe"></i>
                        <span>
                            No existe actividad geográfica.
                        </span>
                    </div>
                `);

                    return this;
                }

                $(container).empty();

                const topRows = rows.slice(0, 10);

                const config =
                    this.report.catalog?.[this.level] || {};

                this.charts.create(
                    this.key,
                    container,
                    {
                        chart: {
                            type: 'bar',
                            height: Math.max(
                                280,
                                topRows.length * 42 + 100
                            ),
                            backgroundColor: 'transparent'
                        },

                        title: {
                            text: null
                        },

                        subtitle: {
                            text:
                                'Principales ubicaciones por interacciones'
                        },

                        xAxis: {
                            categories: topRows.map(
                                item => item.label
                            ),
                            title: {
                                text: null
                            },
                            labels: {
                                style: {
                                    fontSize: '11px'
                                }
                            }
                        },

                        yAxis: {
                            min: 0,
                            allowDecimals: false,
                            title: {
                                text: 'Interacciones'
                            }
                        },

                        legend: {
                            enabled: false
                        },

                        tooltip: {
                            headerFormat: '<b>{point.key}</b><br/>',
                            pointFormat:
                                '{point.y:,.0f} interacciones<br/>' +
                                '{point.custom.percentage:.2f}% del total'
                        },

                        plotOptions: {
                            bar: {
                                borderRadius: 5,
                                borderWidth: 0,

                                dataLabels: {
                                    enabled: true,
                                    format: '{point.y:,.0f}'
                                }
                            }
                        },

                        series: [
                            {
                                name: 'Interacciones',

                                data: topRows.map(item => ({
                                    y: Number(
                                        item.totalInteractions || 0
                                    ),

                                    color: item.isUnknown
                                        ? '#94a3b8'
                                        : config.color || '#2454d6',

                                    custom: {
                                        percentage:
                                            Number(item.percentage || 0)
                                    }
                                }))
                            }
                        ],

                        credits: {
                            enabled: false
                        },

                        exporting: {
                            enabled: true,

                            filename:
                                'yapita-geographic-' + this.level
                        }
                    }
                );

                return this;
            }

            renderDetails() {

                const rows = this.getRows();

                const total = Number(
                    this.report.total || 0
                );

                const config =
                    this.report.catalog?.[this.level] || {};

                const color = /^#[0-9a-f]{6}$/i.test(
                    config.color || ''
                )
                    ? config.color
                    : '#2454d6';

                const html = rows.map(item => {

                    const percentage = Math.max(
                        0,
                        Math.min(
                            100,
                            Number(item.percentage) || 0
                        )
                    );

                    return `

                    <div class="tracking-report-geographic__item">

                        <div class="tracking-report-geographic__item-header">

                            <span>
                                <i class="bi bi-geo-alt"></i>

                                ${this.escapeHtml(item.label)}
                            </span>

                            <strong>
                                ${this.formatNumber(percentage)}%
                            </strong>

                        </div>

                        <div class="tracking-report-geographic__progress">

                            <div
                                class="tracking-report-geographic__bar"
                                style="
                                    width:${percentage}%;
                                    background:${item.isUnknown
                        ? '#94a3b8'
                        : color};
                                ">
                            </div>

                        </div>

                        <div class="tracking-report-geographic__metrics">

                            <span>
                                ${this.formatNumber(
                        item.totalInteractions
                    )} interacciones
                            </span>

                            <span>
                                ${this.formatNumber(
                        item.uniqueVisitors
                    )} visitantes únicos
                            </span>

                        </div>

                    </div>

                `;

                }).join('');

                this.getComponent()
                    .find('[data-role="geographic-details"]')
                    .html(`
                    <div class="tracking-report-geographic__details-header">
                        <strong>
                            ${this.formatNumber(rows.length)}
                            ubicaciones agrupadas
                        </strong>

                        <span>
                            ${this.formatNumber(total)}
                            interacciones
                        </span>
                    </div>

                    ${html || '<p>Sin información disponible.</p>'}
                `);

                return this;
            }

            bindEvents() {

                const self = this;

                this.getComponent()
                    .off('.trackingReportGeographic')
                    .on(
                        'click.trackingReportGeographic',
                        '[data-geographic-level]',
                        function () {

                            const level = $(this).attr(
                                'data-geographic-level'
                            );

                            self.setLevel(level);
                        }
                    );

                return this;
            }

            setLevel(level) {

                if (!this.report?.levels?.[level]) {
                    return this;
                }

                this.level = level;

                this.renderFilters();
                this.renderChart();
                this.renderDetails();

                return this;
            }

            formatNumber(value) {

                return this.numberFormatter.format(
                    Number(value || 0)
                );
            }

            escapeHtml(value) {

                return String(value ?? '').replace(
                    /[&<>"']/g,
                    character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[character]
                );
            }

            destroy() {

                this.charts.destroyChart(this.key);

                this.getComponent()
                    .off('.trackingReportGeographic');

                this.getComponent()
                    .find(
                        '[data-role="geographic-chart"],' +
                        '[data-role="geographic-details"]'
                    )
                    .empty();

                this.report = null;

                return this;
            }
        }

        window.TrackingReportGeographicUtil =
            TrackingReportGeographicUtil;

    </script>
    <script id="init-process">

        window.TrackingReportConfig =
            {{ Illuminate\Support\Js::from($dataManagerPage["managerDataReports"]) }};

        let trackingReportFilter = null;

        let trackingReportManager = null;

        $(document).ready(function () {
            new YapitaTrackingLinkManager().init();
            initTrackingReportManager();

            initTrackingReportFilters();

        });

        // ==========================================
        // REPORT MANAGER
        // ==========================================

        function initTrackingReportManager() {

            trackingReportManager =
                new TrackingReportManager({

                    selector: '#tracking-report-manager',

                    url: $('#route-tracking-report-data').val(),

                    csrfToken: $('#tracking-report-csrf-token').val()

                });

            trackingReportManager.init();
        }

        // ==========================================
        // FILTER MANAGER
        // ==========================================


        // ==========================================
        // FILTER EVENTS
        // ==========================================

        function initTrackingReportEvents() {

            // INITIAL LOAD

            trackingReportFilter.on(
                'filters:ready',
                filters => {

                    console.log(
                        '[FILTERS READY]',
                        filters
                    );

                    trackingReportManager.loadReports(
                        filters
                    );
                }
            );

            // FILTER CHANGE

            trackingReportFilter.on(
                'filters:change',
                ({dimension, filters, valid}) => {

                    console.log(
                        '[FILTERS CHANGE]',
                        dimension,
                        filters,
                        valid
                    );

                }
            );

            // APPLY FILTERS

            trackingReportFilter.on(
                'filters:apply',
                filters => {

                    console.log(
                        '[FILTERS APPLY]',
                        filters
                    );

                    trackingReportManager.loadReports(
                        filters
                    );
                }
            );

            // RESET FILTERS

            trackingReportFilter.on(
                'filters:reset',
                filters => {

                    console.log(
                        '[FILTERS RESET]',
                        filters
                    );

                    trackingReportManager.loadReports(
                        filters
                    );
                }
            );

        }

    </script>
    <script id="tracking-report-filter-util">

        class TrackingReportFilterUtil {

            constructor(options = {}) {

                this.options = {
                    selector: '#tracking-report-manager',
                    config: {},
                    ...options
                };

                this.$root = $(this.options.selector);

                this.config = this.options.config;

                this.state = {};

                this.events = new Map();

                this.initialized = false;
            }

            // ==========================================
            // INITIALIZATION
            // ==========================================

            init() {

                if (!this.$root.length) {
                    console.error(
                        '[TrackingReportFilterUtil] Root not found.'
                    );

                    return this;
                }

                this.initState();
                this.render();
                this.bindEvents();
                this.syncBusiness();
                this.syncTemporal();
                this.renderSummary();

                this.initialized = true;

                this.emit('filters:ready', this.getFilters());

                return this;
            }
            syncBusiness() {

                const config =
                    this.getDimensionConfig('business');

                const state = this.state.business;

                if (!config || !state) {
                    return this;
                }

                const $select = this.$root.find(
                    '[data-role="business-select"]'
                );

                const value = state.businessId !== null &&
                state.businessId !== undefined

                    ? String(state.businessId)

                    : '';

                $select

                    .val(value)

                    .prop('disabled', Boolean(config.locked))

                    .trigger('change.select2');

                return this;
            }
// ==========================================
// BUSINESS STATE
// ==========================================

            setBusiness(value) {//*

                const config =
                    this.getDimensionConfig('business');

                const state = this.state.business;

                if (!config || !state || config.locked) {

                    return this;
                }

                const empty =
                    value === null ||
                    value === undefined ||
                    value === '';

                if (empty) {

                    if (!config.allowAll) {

                        this.syncBusiness();

                        return this;
                    }

                    state.businessId = null;

                } else {

                    const selected = (config.options || []).find(

                        item =>
                            String(item.value) === String(value)

                    );

                    if (!selected) {

                        this.syncBusiness();

                        return this;
                    }

                    state.businessId = Number(selected.value);
                }

                this.syncBusiness();

                this.notifyChange('business');

                return this;
            }
            initState() {

                this.state = {};

                const filters = this.config.filters || {};

                Object.entries(filters).forEach(([key, config]) => {

                    if (config.enabled === false) {
                        return;
                    }

                    this.state[key] = {
                        ...(config.defaults || {})
                    };
                });

                return this;
            }

            // ==========================================
            // CONFIGURATION
            // ==========================================

            getDimensionConfig(dimension) {

                return this.config.filters?.[dimension] || null;
            }

            getDimensionState(dimension) {

                return this.state[dimension] || {};
            }

            getFilters() {

                return JSON.parse(
                    JSON.stringify(this.state)
                );
            }

            // ==========================================
            // MAIN RENDER
            // ==========================================

            render() {

                this.renderTemporal();

                // FUTURE DIMENSIONS
                this.renderBusiness();
                // this.renderLanguage();
                // this.renderAudience();
                // this.renderGeographic();
                // this.renderTechnology();
                // this.renderAcquisition();
                // this.renderPlacement();
                // this.renderBehavior();
                // this.renderEntity();

                return this;
            }

            // ==========================================
            // TEMPORAL RENDER
            // ==========================================
// ==========================================
// BUSINESS RENDER
// ==========================================

            renderBusiness() {

                const config =
                    this.getDimensionConfig('business');

                const $container = this.$root.find(
                    '[data-role="business-content"]'
                );

                if (!config || config.enabled === false) {

                    $container.prop('hidden', true);

                    return this;
                }

                this.destroyBusinessSelect();

                $container.prop('hidden', false);

                const html = `

        <div class="tracking-report-filter__panel">

            <div class="tracking-report-filter__header">

                <div class="tracking-report-filter__heading">

                    <i class="bi bi-shop"></i>

                    <span>
                        ${this.escapeHtml(config.label)}
                    </span>

                </div>

                <span class="tracking-report-filter__business-count">

                    ${(config.options || []).length}
                    disponibles

                </span>

            </div>

            <div class="tracking-report-filter__field">

                <select
                    id="trf-business"
                    class="form-select"
                    data-role="business-select"
                    aria-label="${this.escapeHtml(config.label)}"
                    ${config.locked ? 'disabled' : ''}
                >
                </select>

            </div>

            <div class="tracking-report-filter__business-help">

                <i class="bi bi-info-circle"></i>

                ${this.escapeHtml(config.description)}

            </div>

        </div>

    `;

                $container.html(html);

                this.initBusinessSelect();

                this.syncBusiness();

                return this;
            }
            formatBusinessSelection(item) {

                if (!item.id) {

                    return 'Todas las empresas';
                }

                const $selection = $('<span>', {

                    class: 'tracking-report-business-selection'

                });

                $selection.append(

                    $('<i>', {
                        class: 'bi bi-shop'
                    }),

                    $('<span>', {
                        text: item.text
                    })

                );

                return $selection;
            }
            resolveBusinessImage(source) {

                if (!source) {
                    return null;
                }

                const value = String(source).trim();

                const baseUrl = String(
                    window.TrackingReportBaseUrl ||
                    window.location.origin
                ).replace(/\/+$/, '');

                try {

                    const url = new URL(
                        value.replace(/^\/+/, ''),
                        baseUrl + '/'
                    );

                    if (!['http:', 'https:'].includes(url.protocol)) {

                        return null;
                    }

                    return url.href;

                } catch (error) {

                    return null;
                }
            }
            formatBusinessOption(item) {

                if (!item.id) {
                    return item.text || 'Todas las empresas';
                }

                const $option = $('<div>', {

                    class: 'tracking-report-business-option'

                });

                const $avatar = $('<div>', {

                    class: 'tracking-report-business-option__avatar'

                });

                const imageUrl =
                    this.resolveBusinessImage(item.source);

                if (imageUrl) {

                    const $image = $('<img>', {

                        src: imageUrl,

                        alt: '',

                        loading: 'lazy'

                    });

                    $image.one('error', () => {

                        $avatar.empty().append(
                            $('<i>', {
                                class: 'bi bi-shop'
                            })
                        );
                    });

                    $avatar.append($image);

                } else {

                    $avatar.append(
                        $('<i>', {
                            class: 'bi bi-shop'
                        })
                    );
                }

                const $information = $('<div>', {

                    class: 'tracking-report-business-option__information'

                });

                const $name = $('<span>', {

                    class: 'tracking-report-business-option__name',

                    text: item.text

                });

                const $detail = $('<span>', {

                    class: 'tracking-report-business-option__detail',

                    text: `ID: ${item.id}` +
                        (item.isPlatform ? ' · Plataforma' : '')

                });

                $information.append(
                    $name,
                    $detail
                );

                const active = item.status === 'ACTIVE';

                const $status = $('<span>', {

                    class:
                        'tracking-report-business-option__status ' +
                        (
                            active
                                ? 'tracking-report-business-option__status--active'
                                : 'tracking-report-business-option__status--inactive'
                        ),

                    text: active
                        ? 'Activo'
                        : item.status || 'Sin estado'

                });

                return $option.append(

                    $avatar,

                    $information,

                    $status

                );
            }
            // ==========================================
// BUSINESS SELECT2
// ==========================================

            initBusinessSelect() {

                const config =
                    this.getDimensionConfig('business');

                const $select = this.$root.find(
                    '[data-role="business-select"]'
                );

                if (!config || !$select.length) {
                    return this;
                }

                const data = (config.options || []).map(item => ({

                    id: String(item.value),

                    text: String(item.label || '').trim(),

                    source: item.source || null,

                    status: item.status || 'UNKNOWN',

                    isPlatform: Boolean(item.isPlatform)

                }));

                $select.empty();

                if (config.allowAll) {

                    $select.append(
                        new Option('', '', false, false)
                    );
                }

                // FALLBACK WITHOUT SELECT2

                if (typeof $.fn.select2 !== 'function') {

                    if (config.allowAll) {

                        $select.find('option[value=""]')
                            .text('Todas las empresas');
                    }

                    data.forEach(item => {

                        $select.append(
                            new Option(
                                item.text,
                                item.id,
                                false,
                                false
                            )
                        );
                    });

                    return this;
                }

                // SELECT2 INITIALIZATION

                $select.select2({

                    data: data,

                    width: '100%',

                    placeholder: config.allowAll
                        ? 'Todas las empresas'
                        : config.placeholder,

                    allowClear:
                        Boolean(config.allowAll) &&
                        Boolean(config.allowClear) &&
                        !config.locked,

                    minimumResultsForSearch: 0,

                    templateResult: item =>
                        this.formatBusinessOption(item),

                    templateSelection: item =>
                        this.formatBusinessSelection(item),

                    matcher: (params, item) => {

                        const term = String(params.term || '')
                            .trim()
                            .toLowerCase();

                        if (!term) {
                            return item;
                        }

                        const searchable = [
                            item.text,
                            item.id,
                            item.status,
                            item.isPlatform ? 'plataforma yapita' : ''
                        ]
                            .join(' ')
                            .toLowerCase();

                        return searchable.includes(term)
                            ? item
                            : null;
                    },

                    language: {

                        noResults: () =>
                            'No se encontraron empresas',

                        searching: () =>
                            'Buscando empresas...',

                        removeAllItems: () =>
                            'Limpiar selección'

                    }

                });

                return this;
            }
            renderTemporal() {

                const config =
                    this.getDimensionConfig('temporal');

                if (!config || config.enabled === false) {
                    return this;
                }

                const $container = this.$root.find(
                    '[data-role="temporal-content"]'
                );

                const html = `
            <div class="tracking-report-filter__panel">

                <!-- HEADER -->

                <div class="tracking-report-filter__header">

                    <div class="tracking-report-filter__heading">

                        <i class="bi bi-calendar-range"></i>

                        <span>
                            ${this.escapeHtml(config.label)}
                        </span>

                    </div>

                    <span class="tracking-report-filter__timezone">

                        <i class="bi bi-clock"></i>

                        ${this.escapeHtml(config.timezone)}

                    </span>

                </div>

                <!-- QUICK PERIODS -->

                <div
                    class="tracking-report-filter__quick-periods"
                    data-role="quick-periods"
                >
                    ${this.renderQuickPeriods(config)}
                </div>

                <!-- FORM -->

                <div class="tracking-report-filter__grid">

                    <!-- PERIOD -->

                    <div class="tracking-report-filter__field">

                        <label for="trf-period">
                            Período
                        </label>

                        <select
                            id="trf-period"
                            class="form-select"
                            data-role="temporal-period"
                        >
                            ${this.renderOptions(config.periods)}
                        </select>

                    </div>

                    <!-- START DATE -->

                    <div class="tracking-report-filter__field">

                        <label for="trf-start-date">
                            Desde
                        </label>

                        <input
                            id="trf-start-date"
                            type="date"
                            class="form-control"
                            data-role="temporal-start-date"
                        >

                    </div>

                    <!-- END DATE -->

                    <div class="tracking-report-filter__field">

                        <label for="trf-end-date">
                            Hasta
                        </label>

                        <input
                            id="trf-end-date"
                            type="date"
                            class="form-control"
                            data-role="temporal-end-date"
                        >

                    </div>

                    <!-- GROUPING -->

                    <div class="tracking-report-filter__field">

                        <label for="trf-group-by">
                            Agrupar por
                        </label>

                        <select
                            id="trf-group-by"
                            class="form-select"
                            data-role="temporal-group-by"
                        >
                            ${this.renderOptions(config.groupings)}
                        </select>

                    </div>

                </div>

                <!-- COMPARISON -->

                <div class="tracking-report-filter__comparison">

                    <div class="form-check form-switch">

                        <input
                            id="trf-compare-previous"
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            data-role="temporal-compare"
                        >

                        <label
                            class="form-check-label"
                            for="trf-compare-previous"
                        >
                            Comparar con el período anterior
                        </label>

                    </div>

                </div>

                <!-- AVAILABLE DATES -->

                <div class="tracking-report-filter__history">

                    <i class="bi bi-info-circle"></i>

                    ${this.renderAvailableDates(config)}

                </div>

                <!-- VALIDATION -->

                <div
                    class="tracking-report-filter__error"
                    data-role="temporal-error"
                    role="alert"
                    hidden
                ></div>

                <!-- ACTIONS -->

                <div class="tracking-report-filter__actions">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-action="reset-filters"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Restablecer
                    </button>

                    <button
                        type="button"
                        class="btn tracking-report-filter__apply"
                        data-action="apply-filters"
                    >
                        <i class="bi bi-check2"></i>
                        Aplicar filtros
                    </button>

                </div>

            </div>
        `;

                $container.html(html);

                return this;
            }

            // ==========================================
            // HTML BUILDERS
            // ==========================================

            renderOptions(items = []) {

                return items.map(item => {

                    const disabled =
                        item.enabled === false
                            ? 'disabled'
                            : '';

                    return `
                <option
                    value="${this.escapeHtml(item.value)}"
                    ${disabled}
                >
                    ${this.escapeHtml(item.label)}
                </option>
            `;

                }).join('');
            }

            renderQuickPeriods(config) {

                const periods = config.periods || [];

                const quickPeriods = config.quickPeriods || [];

                return quickPeriods.map(key => {

                    const period = periods.find(
                        item => item.value === key
                    );

                    if (!period || period.enabled === false) {
                        return '';
                    }

                    return `
                <button
                    type="button"
                    class="tracking-report-filter__quick-button"
                    data-action="select-period"
                    data-period="${this.escapeHtml(period.value)}"
                >
                    ${this.escapeHtml(period.label)}
                </button>
            `;

                }).join('');
            }

            renderAvailableDates(config) {

                const dates = config.availableDates || {};

                if (!dates.hasData) {

                    return 'Todavía no existen registros disponibles.';
                }

                return `
            Historial disponible:
            ${this.escapeHtml(this.formatDate(dates.minDate))}
            al
            ${this.escapeHtml(this.formatDate(dates.maxDate))}
        `;
            }

            // ==========================================
            // EVENTS
            // ==========================================

            bindEvents() {

                const namespace = '.trackingReportFilter';

                this.$root.off(namespace);

                // QUICK PERIOD

                this.$root.on(
                    `click${namespace}`,
                    '[data-action="select-period"]',
                    event => {

                        const period = $(event.currentTarget)
                            .attr('data-period');

                        this.setPeriod(period);
                    }
                );

                // PERIOD SELECT

                this.$root.on(
                    `change${namespace}`,
                    '[data-role="temporal-period"]',
                    event => {

                        this.setPeriod(event.target.value);
                    }
                );

                // START DATE

                this.$root.on(
                    `change${namespace}`,
                    '[data-role="temporal-start-date"]',
                    event => {

                        this.setCustomDate(
                            'startDate',
                            event.target.value
                        );
                    }
                );

                // END DATE

                this.$root.on(
                    `change${namespace}`,
                    '[data-role="temporal-end-date"]',
                    event => {

                        this.setCustomDate(
                            'endDate',
                            event.target.value
                        );
                    }
                );

                // GROUPING

                this.$root.on(
                    `change${namespace}`,
                    '[data-role="temporal-group-by"]',
                    event => {

                        this.state.temporal.groupBy =
                            event.target.value;

                        this.notifyChange('temporal');
                    }
                );

                // COMPARE

                this.$root.on(
                    `change${namespace}`,
                    '[data-role="temporal-compare"]',
                    event => {

                        this.state.temporal.comparePrevious =
                            event.target.checked;

                        this.notifyChange('temporal');
                    }
                );

                // RESET

                this.$root.on(
                    `click${namespace}`,
                    '[data-action="reset-filters"]',
                    () => {

                        this.reset();
                    }
                );

                // APPLY

                this.$root.on(
                    `click${namespace}`,
                    '[data-action="apply-filters"]',
                    () => {

                        this.apply();
                    }
                );
                this.$root.on(

                    `change${namespace}`,

                    '[data-role="business-select"]',

                    event => {

                        this.setBusiness(
                            $(event.currentTarget).val()
                        );
                    }

                );
                return this;
            }

            // ==========================================
            // TEMPORAL STATE
            // ==========================================

            setPeriod(value) {

                const config =
                    this.getDimensionConfig('temporal');

                const period = (config.periods || []).find(
                    item => item.value === value
                );

                if (!period || period.enabled === false) {
                    return this;
                }

                const state = this.state.temporal;

                state.period = value;

                if (value !== 'custom') {

                    state.startDate = period.startDate;
                    state.endDate = period.endDate;

                    state.groupBy =
                        period.groupBy || 'day';
                }

                this.syncTemporal();

                this.notifyChange('temporal');

                return this;
            }

            setCustomDate(key, value) {

                if (!['startDate', 'endDate'].includes(key)) {
                    return this;
                }

                this.state.temporal[key] = value;

                this.state.temporal.period = 'custom';

                this.syncTemporal();

                this.notifyChange('temporal');

                return this;
            }

            // ==========================================
            // SYNCHRONIZE HTML WITH STATE
            // ==========================================

            syncTemporal() {

                const state = this.state.temporal;

                const config =
                    this.getDimensionConfig('temporal');

                if (!state || !config) {
                    return this;
                }

                const today = (config.periods || []).find(
                    item => item.value === 'today'
                )?.endDate || '';

                this.$root.find(
                    '[data-role="temporal-period"]'
                ).val(state.period);

                this.$root.find(
                    '[data-role="temporal-start-date"]'
                )
                    .val(state.startDate || '')
                    .attr('max', today || null);

                this.$root.find(
                    '[data-role="temporal-end-date"]'
                )
                    .val(state.endDate || '')
                    .attr('max', today || null);

                this.$root.find(
                    '[data-role="temporal-group-by"]'
                ).val(state.groupBy);

                this.$root.find(
                    '[data-role="temporal-compare"]'
                ).prop(
                    'checked',
                    Boolean(state.comparePrevious)
                );

                this.$root.find(
                    '[data-action="select-period"]'
                ).each(function () {

                    const $button = $(this);

                    const active =
                        $button.attr('data-period') === state.period;

                    $button
                        .toggleClass(
                            'tracking-report-filter__quick-button--active',
                            active
                        )
                        .attr(
                            'aria-pressed',
                            String(active)
                        );
                });

                return this;
            }

            // ==========================================
            // FILTER SUMMARY
            // ==========================================

            renderSummary() {

                const state = this.state.temporal;

                const config =
                    this.getDimensionConfig('temporal');

                if (!state || !config) {
                    return this;
                }

                const period = (config.periods || []).find(
                    item => item.value === state.period
                );

                const grouping = (config.groupings || []).find(
                    item => item.value === state.groupBy
                );

                const items = [

                    {
                        icon: 'bi-calendar-range',
                        label: period?.label || 'Personalizado'
                    },

                    {
                        icon: 'bi-calendar-event',
                        label:
                            `${this.formatDate(state.startDate)} - ` +
                            `${this.formatDate(state.endDate)}`
                    },

                    {
                        icon: 'bi-bar-chart',
                        label: grouping?.label || state.groupBy
                    }
                ];

                if (state.comparePrevious) {

                    items.push({
                        icon: 'bi-arrow-left-right',
                        label: 'Comparación activa'
                    });
                    // ==========================================
// BUSINESS SUMMARY
// ==========================================

                    const businessConfig =
                        this.getDimensionConfig('business');

                    const businessState =
                        this.getDimensionState('business');

                    if (
                        businessConfig &&
                        businessConfig.enabled !== false
                    ) {

                        const business = (
                            businessConfig.options || []
                        ).find(item =>

                            String(item.value) ===
                            String(businessState.businessId)

                        );

                        items.unshift({

                            icon: 'bi-shop',

                            label: business

                                ? String(business.label).trim()

                                : 'Todas las empresas'

                        });
                    }
                }

                const html = `
            <div class="tracking-report-summary">

                <span class="tracking-report-summary__title">

                    <i class="bi bi-funnel"></i>

                    Filtros seleccionados

                </span>

                <div class="tracking-report-summary__items">

                    ${items.map(item => `
                        <span class="tracking-report-summary__item">

                            <i class="bi ${item.icon}"></i>

                            ${this.escapeHtml(item.label)}

                        </span>
                    `).join('')}

                </div>

            </div>
        `;

                this.$root.find(
                    '[data-role="filter-summary"]'
                ).html(html);

                return this;
            }

            // ==========================================
            // VALIDATION
            // ==========================================

            validateTemporal() {

                const state = this.state.temporal;

                const config =
                    this.getDimensionConfig('temporal');

                const today = (config.periods || []).find(
                    item => item.value === 'today'
                )?.endDate;

                if (!state.startDate || !state.endDate) {

                    return {
                        success: false,
                        message: 'Selecciona la fecha inicial y final.'
                    };
                }

                if (state.startDate > state.endDate) {

                    return {
                        success: false,
                        message: 'La fecha inicial no puede superar la fecha final.'
                    };
                }

                if (today && state.endDate > today) {

                    return {
                        success: false,
                        message: 'La fecha final no puede ser futura.'
                    };
                }

                const validGrouping = (config.groupings || []).some(
                    item => item.value === state.groupBy
                );

                if (!validGrouping) {

                    return {
                        success: false,
                        message: 'La agrupación seleccionada no es válida.'
                    };
                }

                return {
                    success: true,
                    message: ''
                };
            }

            showError(message = '') {

                this.$root.find(
                    '[data-role="temporal-error"]'
                )
                    .text(message)
                    .prop('hidden', !message);

                return this;
            }

            // ==========================================
            // CHANGE / APPLY / RESET
            // ==========================================

            notifyChange(dimension) {

                const validation = this.validateTemporal();

                this.showError(
                    validation.success
                        ? ''
                        : validation.message
                );

                this.renderSummary();

                this.emit('filters:change', {

                    dimension,

                    filters: this.getFilters(),

                    valid: validation.success
                });

                return this;
            }

            apply() {

                const validation = this.validateTemporal();

                if (!validation.success) {

                    this.showError(validation.message);

                    return this;
                }

                this.showError();

                this.emit(
                    'filters:apply',
                    this.getFilters()
                );

                return this;
            }
            destroyBusinessSelect() {

                const $select = this.$root.find(
                    '[data-role="business-select"]'
                );

                if (
                    typeof $.fn.select2 === 'function' &&
                    $select.hasClass('select2-hidden-accessible')
                ) {

                    $select.select2('destroy');
                }

                return this;
            }
            reset() {

                this.initState();
                this.syncBusiness();
                this.syncTemporal();

                this.showError();

                this.renderSummary();

                this.emit(
                    'filters:reset',
                    this.getFilters()
                );

                return this;
            }

            // ==========================================
            // CUSTOM EVENT MANAGER
            // ==========================================

            on(eventName, callback) {

                if (typeof callback !== 'function') {
                    return this;
                }

                if (!this.events.has(eventName)) {

                    this.events.set(
                        eventName,
                        new Set()
                    );
                }

                this.events.get(eventName).add(callback);

                return this;
            }

            off(eventName, callback = null) {

                if (!this.events.has(eventName)) {
                    return this;
                }

                if (callback) {

                    this.events.get(eventName).delete(callback);

                } else {

                    this.events.delete(eventName);
                }

                return this;
            }

            emit(eventName, data = {}) {

                const callbacks = this.events.get(eventName);

                if (!callbacks) {
                    return this;
                }

                callbacks.forEach(callback => {

                    callback(data);
                });

                return this;
            }

            // ==========================================
            // HELPERS
            // ==========================================

            formatDate(value) {

                if (!value) {
                    return 'Sin fecha';
                }

                const parts = String(value).split('-');

                if (parts.length !== 3) {
                    return value;
                }

                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }

            escapeHtml(value) {

                return String(value ?? '').replace(
                    /[&<>"']/g,
                    character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[character]
                );
            }

            destroy() {
                this.destroyBusinessSelect();

                this.$root.off('.trackingReportFilter');

                this.events.clear();

                this.initialized = false;

                return this;
            }
        }

        window.TrackingReportFilterUtil =
            TrackingReportFilterUtil;

    </script>
    <script>

        window.TrackingReportBaseUrl = @json(url('/public'));

    </script>

    <!-- HIGHCHARTS CORE -->

    <script src="https://code.highcharts.com/highcharts.js"></script>

    <!-- EXPORTING -->

    <script src="https://code.highcharts.com/modules/exporting.js"></script>

    <!-- EXPORT DATA -->

    <script src="https://code.highcharts.com/modules/export-data.js"></script>

    <!-- ACCESSIBILITY -->

    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script>

        class TrackingReportManager {

            constructor(options = {}) {

                this.options = {

                    selector: '#tracking-report-manager',

                    url: '',

                    csrfToken: '',

                    ...options

                };

                this.$root = $(this.options.selector);

                this.charts = new Map();
                this.components = new Map();
                this.request = null;

                this.data = null;

                this.requestId = 0;

                this.loading = false;

                this.numberFormatter = new Intl.NumberFormat(
                    'es-EC'
                );
            }

            // ==========================================
            // INITIALIZATION
            // ==========================================

            init() {

                this.renderLayout();

                this.initHighcharts();
                this.initComponents();

                return this;
            }
// ==========================================
// COMPONENT MANAGEMENT
// ==========================================

            initComponents() {

                this.registerComponent(
                    'language',
                    new TrackingReportLanguageUtil(
                        this.$root,
                        this
                    )
                );
                this.registerComponent(
                    'technology',
                    new TrackingReportTechnologyUtil(
                        this.$root,
                        this
                    )
                );
                this.registerComponent(
                    'placement',
                    new TrackingReportPlacementUtil(
                        this.$root,
                        this
                    )
                );
                this.registerComponent(
                    'geographic',
                    new TrackingReportGeographicUtil(
                        this.$root,
                        this
                    )
                );
                this.registerComponent(
                    'business',
                    new TrackingReportBusinessUtil(
                        this.$root,
                        this
                    )
                );
                this.registerComponent(
                    'behavior',
                    new TrackingReportBehaviorUtil(
                        this.$root,
                        this
                    )
                );
                return this;
            }

            registerComponent(key, component) {

                this.components.get(key)?.destroy();

                this.components.set(key, component);

                return this;
            }
// ==========================================
// GENERIC HIGHCHARTS CREATOR
// ==========================================

            create(key, container, options = {}) {

                if (!container) {

                    console.warn(
                        '[TrackingReportManager] Container not found:',
                        key
                    );

                    return null;
                }

                this.destroyChart(key);

                const chart = Highcharts.chart(
                    container,
                    options
                );

                this.charts.set(key, chart);

                return chart;
            }
            renderComponents(data = {}) {

                this.components.forEach(component => {

                    component.render(data);

                });

                return this;
            }
            initHighcharts() {

                Highcharts.setOptions({

                    lang: {

                        decimalPoint: ',',

                        thousandsSep: '.',

                        contextButtonTitle: 'Opciones del gráfico',

                        downloadPNG: 'Descargar PNG',

                        downloadJPEG: 'Descargar JPEG',

                        downloadSVG: 'Descargar SVG',

                        downloadPDF: 'Descargar PDF',

                        downloadCSV: 'Descargar CSV',

                        downloadXLS: 'Descargar XLS',

                        viewFullscreen: 'Ver pantalla completa',

                        exitFullscreen: 'Salir de pantalla completa',

                        printChart: 'Imprimir gráfico',

                        viewData: 'Ver tabla de datos',

                        hideData: 'Ocultar tabla de datos'

                    }

                });

                return this;
            }

            // ==========================================
            // RENDER LAYOUT
            // ==========================================

            renderLayout() {

                this.$root.find(
                    '[data-role="report-charts"]'
                ).html(`

            <div
                class="tracking-report-dashboard"
                data-role="report-dashboard"
            >

                <div
                    class="tracking-report-dashboard__loading"
                    data-role="report-loading"
                    hidden
                >

                    <div
                        class="spinner-border spinner-border-sm"
                        role="status"
                    ></div>

                    <span>Consultando información...</span>

                </div>

                <div
                    class="tracking-report-dashboard__error"
                    data-role="report-error"
                    role="alert"
                    hidden
                ></div>

                <article class="tracking-report-chart">

                    <div class="tracking-report-chart__header">

                        <div>

                            <h3 class="tracking-report-chart__title">

                                <i class="bi bi-graph-up-arrow"></i>

                                Evolución de actividad

                            </h3>

                            <p class="tracking-report-chart__description">

                                Visitantes e interacciones durante
                                el período seleccionado.

                            </p>

                        </div>

                    </div>

                    <div
                        class="tracking-report-chart__canvas"
                        data-role="temporal-chart"
                    ></div>

                    <div
                        class="tracking-report-chart__comparison"
                        data-role="temporal-comparison-chart"
                        hidden
                    ></div>

                    <div
                        class="tracking-report-chart__empty"
                        data-role="temporal-empty"
                        hidden
                    >

                        <i class="bi bi-bar-chart"></i>

                        <span>
                            No existen eventos registrados
                            durante este período.
                        </span>

                    </div>

                </article>
<article
    class="tracking-report-chart"
    data-role="language-component"
    hidden
>

    <div class="tracking-report-chart__header">

        <div>

            <h3 class="tracking-report-chart__title">

                <i class="bi bi-translate"></i>

                Actividad por idioma

            </h3>

            <p class="tracking-report-chart__description">

                Distribución y participación de los idiomas
                durante el período seleccionado.

            </p>

        </div>

    </div>

    <div class="tracking-report-language">

        <div
            class="tracking-report-language__chart"
            data-role="language-chart"
        ></div>

        <div
            class="tracking-report-language__details"
            data-role="language-details"
        ></div>

    </div>

</article>
<!-- TECHNOLOGY COMPONENT -->

<article
    class="tracking-report-chart"
    data-role="technology-component"
    hidden
>

    <div class="tracking-report-chart__header">

        <div>

            <h3 class="tracking-report-chart__title">

                <i class="bi bi-pc-display"></i>

                Actividad tecnológica

            </h3>

            <p class="tracking-report-chart__description">

                Conoce los dispositivos, sistemas operativos
                y navegadores utilizados para acceder a Yapita.

            </p>

        </div>

    </div>

    <div class="tracking-report-technology">

        <div
            class="tracking-report-technology__summary"
            data-role="technology-summary"
        ></div>

        <div
            class="tracking-report-technology__grid"
            data-role="technology-grid"
        ></div>

    </div>

</article>

<!-- ==========================================
     PLACEMENT COMPONENT
     ========================================== -->

<article
    class="tracking-report-chart"
    data-role="placement-component"
    hidden
>

    <div class="tracking-report-chart__header">

        <div>

            <h3 class="tracking-report-chart__title">

                <i class="bi bi-qr-code"></i>

                Rendimiento de publicidad física

            </h3>

            <p class="tracking-report-chart__description">

                Conoce el impacto de los códigos QR
                y elementos publicitarios de las empresas.

            </p>

        </div>

    </div>

    <div class="tracking-report-placement">

        <!-- SUMMARY -->

        <div
            class="tracking-report-placement__summary"
            data-role="placement-summary"
        ></div>

        <!-- CHARTS -->

        <div class="tracking-report-placement__grid">

            <section class="tracking-report-placement__panel">

                <h4 class="tracking-report-placement__title">

                    <i class="bi bi-bar-chart"></i>

                    Actividad por tipo de publicidad

                </h4>

                <div
                    class="tracking-report-placement__chart"
                    data-role="placement-chart"
                ></div>

            </section>

            <section class="tracking-report-placement__panel">

                <h4 class="tracking-report-placement__title">

                    <i class="bi bi-percent"></i>

                    Participación porcentual

                </h4>

                <div
                    class="tracking-report-placement__sources"
                    data-role="placement-sources"
                ></div>

            </section>

        </div>

        <!-- PLACEMENT TABLE -->

        <section
            class="
                tracking-report-placement__panel
                tracking-report-placement__table-panel
            "
        >

            <div class="tracking-report-placement__table-header">

                <h4 class="tracking-report-placement__title">

                    <i class="bi bi-list-ul"></i>

                    Detalle de ubicaciones publicitarias

                </h4>

                <input
                    type="search"
                    class="
                        form-control
                        tracking-report-placement__search
                    "
                    data-role="placement-search"
                    placeholder="Buscar empresa o código QR..."
                    aria-label="Buscar empresa o código QR"
                    autocomplete="off"
                >

            </div>

            <div class="table-responsive">

                <table
                    class="
                        table
                        table-hover
                        tracking-report-placement__table
                    "
                >

                    <thead>

                        <tr>

                            <th>Empresa</th>

                            <th>Tipo de publicidad</th>

                            <th>Ubicación</th>

                            <th class="text-end">
                                Visitantes
                            </th>

                            <th class="text-end">
                                Interacciones
                            </th>

                            <th class="text-end">
                                Participación
                            </th>

                        </tr>

                    </thead>

                    <tbody
                        data-role="placement-table-body"
                    ></tbody>

                </table>

            </div>

            <!-- PAGINATION -->

            <div class="tracking-report-placement__pagination">

                <span
                    data-role="placement-pagination-info"
                ></span>

                <div
                    class="tracking-report-placement__pagination-actions"
                >

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-action="placement-prev"
                        aria-label="Página anterior"
                    >

                        <i class="bi bi-chevron-left"></i>

                    </button>

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary"
                        data-action="placement-next"
                        aria-label="Página siguiente"
                    >

                        <i class="bi bi-chevron-right"></i>

                    </button>

                </div>

            </div>

        </section>

    </div>

</article>

<article
    class="tracking-report-chart"
    data-role="geographic-component"
    hidden
>
    <div class="tracking-report-chart__header">

        <div>

            <h3 class="tracking-report-chart__title">
                <i class="bi bi-globe"></i>
                Distribución geográfica
            </h3>

            <p class="tracking-report-chart__description">
                Conoce desde dónde interactúan las personas
                con tu empresa y con Yapita.
            </p>

        </div>

    </div>

    <div class="tracking-report-geographic">

        <div
            class="tracking-report-geographic__summary"
            data-role="geographic-summary">
        </div>

        <div
            class="tracking-report-geographic__filters"
            data-role="geographic-filters">
        </div>

        <div class="tracking-report-geographic__body">

            <div
                class="tracking-report-geographic__chart"
                data-role="geographic-chart">
            </div>

            <div
                class="tracking-report-geographic__details"
                data-role="geographic-details">
            </div>

        </div>

    </div>

</article>
<article
    class="tracking-report-chart"
    data-role="business-component"
    hidden
>

    <div class="tracking-report-chart__header">

        <div>

            <h3 class="tracking-report-chart__title">

                <i class="bi bi-shop"></i>

                Rendimiento empresarial

            </h3>

            <p class="tracking-report-chart__description">

                Conoce y compara la actividad comercial
                de los establecimientos.

            </p>

        </div>

    </div>

    <div class="tracking-report-business">

        <div
            class="tracking-report-business__summary"
            data-role="business-summary">
        </div>

        <div data-role="business-platform"></div>

        <div
            class="tracking-report-business__filters"
            data-role="business-filters">
        </div>

        <div class="tracking-report-business__body">

            <div
                class="tracking-report-business__chart"
                data-role="business-chart">
            </div>

            <div
                class="tracking-report-business__details"
                data-role="business-details">
            </div>

        </div>

    </div>

</article>

<article
    class="tracking-report-chart"
    data-role="behavior-component"
    hidden
>

    <div class="tracking-report-chart__header">

        <div>

            <h3 class="tracking-report-chart__title">

                <i class="bi bi-activity"></i>

                Comportamiento y navegación

            </h3>

            <p class="tracking-report-chart__description">

                Conoce las acciones realizadas, las secciones
                utilizadas y las URLs de procedencia de
                los visitantes.

            </p>

        </div>

    </div>

    <div class="tracking-report-behavior">

        <!-- SUMMARY -->

        <div
            class="tracking-report-behavior__summary"
            data-role="behavior-summary">
        </div>

        <!-- TABS -->

        <div
            class="tracking-report-behavior__tabs"
            data-role="behavior-tabs">
        </div>

        <!-- FILTERS -->

        <div
            class="tracking-report-behavior__filters"
            data-role="behavior-filters">
        </div>

        <!-- CONTENT -->

        <div class="tracking-report-behavior__body">

            <div
                class="tracking-report-behavior__chart"
                data-role="behavior-chart">
            </div>

            <div
                class="tracking-report-behavior__details"
                data-role="behavior-details">
            </div>

        </div>

    </div>

</article>


            </div>

        `);

                return this;
            }

            // ==========================================
            // REQUEST DATA
            // ==========================================

            loadReports(filters = {}) {

                const currentRequestId = ++this.requestId;

                // Cancel the previous request.

                if (this.request) {

                    this.request.abort();

                    this.request = null;
                }

                this.setLoading(true);

                this.showError();

                this.request = $.ajax({

                    url: this.options.url,

                    method: 'POST',

                    dataType: 'json',

                    contentType: 'application/json',

                    headers: {

                        'X-CSRF-TOKEN':
                        this.options.csrfToken,

                        'Accept': 'application/json'

                    },

                    data: JSON.stringify({

                        filters: filters

                    })

                })

                    .done(response => {

                        if (currentRequestId !== this.requestId) {
                            return;
                        }

                        if (!response.success) {

                            this.showError(
                                response.message
                                || 'No fue posible obtener los reportes.'
                            );

                            return;
                        }

                        this.data = response.data;

                        this.renderReports(this.data);

                    })

                    .fail((xhr, status) => {

                        if (
                            status === 'abort'
                            || currentRequestId !== this.requestId
                        ) {
                            return;
                        }

                        const response = xhr.responseJSON || {};

                        const message = response.message
                            || 'Ocurrió un error al consultar los reportes.';

                        this.showError(message);

                    })

                    .always(() => {

                        if (currentRequestId !== this.requestId) {
                            return;
                        }

                        this.request = null;

                        this.setLoading(false);

                    });

                return this;
            }

            // ==========================================
            // RENDER ALL REPORTS
            // ==========================================

            renderReports(data = {}) {

                this.renderSummary(
                    data.summary || {},

                    data.comparison?.variation || null
                );

                const temporal = data.reports?.temporal;

                if (temporal) {

                    this.renderTemporalChart(
                        temporal,
                        data.summary || {}
                    );
                }

                this.renderComparison(
                    data.comparison
                );

                this.renderComponents(data);
                return this;
            }

            // ==========================================
            // SUMMARY INDICATORS
            // ==========================================

            renderSummary(summary, comparison = null) {

                const indicators = [

                    {
                        key: 'uniqueVisitors',
                        label: 'Visitantes únicos',
                        icon: 'bi-people',
                        color: 'blue'
                    },

                    {
                        key: 'totalInteractions',
                        label: 'Interacciones',
                        icon: 'bi-cursor',
                        color: 'purple'
                    },

                    {
                        key: 'uniqueGuests',
                        label: 'Invitados únicos',
                        icon: 'bi-person',
                        color: 'orange'
                    },

                    {
                        key: 'uniqueUsers',
                        label: 'Usuarios únicos',
                        icon: 'bi-person-check',
                        color: 'green'
                    },

                    {
                        key: 'totalBusinesses',
                        label: 'Empresas',
                        icon: 'bi-shop',
                        color: 'cyan'
                    }

                ];

                const html = indicators.map(item => {

                    const value = this.formatNumber(
                        summary[item.key] || 0
                    );

                    const variation = comparison?.[item.key];

                    return `

                <article class="tracking-report-indicator">

                    <div
                        class="
                            tracking-report-indicator__icon
                            tracking-report-indicator__icon--${item.color}
                        "
                    >

                        <i class="bi ${item.icon}"></i>

                    </div>

                    <div class="tracking-report-indicator__content">

                        <span class="tracking-report-indicator__label">

                            ${item.label}

                        </span>

                        <strong class="tracking-report-indicator__value">

                            ${value}

                        </strong>

                        ${this.renderVariation(variation)}

                    </div>

                </article>

            `;

                }).join('');

                this.$root.find(
                    '[data-role="report-indicators"]'
                ).html(`

            <div class="tracking-report-indicators">

                ${html}

            </div>

        `);

                return this;
            }

            renderVariation(variation) {

                if (!variation) {
                    return '';
                }

                const direction = [

                    'up',
                    'down',
                    'equal'

                ].includes(variation.direction)

                    ? variation.direction
                    : 'equal';

                const icons = {

                    up: 'bi-arrow-up-right',

                    down: 'bi-arrow-down-right',

                    equal: 'bi-dash'

                };

                const percentage = variation.percentage;

                const label = percentage === null

                    ? 'Sin base anterior'

                    : `${percentage > 0 ? '+' : ''}${
                        this.formatNumber(percentage)
                    }%`;

                return `

            <span
                class="
                    tracking-report-indicator__variation
                    tracking-report-indicator__variation--${direction}
                "
            >

                <i class="bi ${icons[direction]}"></i>

                ${label}

            </span>

        `;
            }

            // ==========================================
            // TEMPORAL CHART
            // ==========================================

            renderTemporalChart(report, summary) {

                const hasData =
                    Number(summary.totalEvents || 0) > 0;

                const $container = this.$root.find(
                    '[data-role="temporal-chart"]'
                );

                const $empty = this.$root.find(
                    '[data-role="temporal-empty"]'
                );

                $container.prop('hidden', !hasData);

                $empty.prop('hidden', hasData);

                if (!hasData) {

                    this.destroyChart('temporal');

                    return this;
                }

                this.renderActivityChart(
                    'temporal',

                    $container.get(0),

                    report,

                    'Actividad del período seleccionado'
                );

                return this;
            }

            // ==========================================
            // COMMON ACTIVITY CHART
            // ==========================================

            renderActivityChart(
                key,
                container,
                report,
                title
            ) {

                if (!container) {
                    return this;
                }

                this.destroyChart(key);

                const chartData = report.chart || {};

                const categories = chartData.categories || [];

                const series = chartData.series || [];

                const colors = {

                    uniqueVisitors: '#2454d6',

                    totalInteractions: '#8b5cf6',

                    uniqueGuests: '#f59e0b',

                    uniqueUsers: '#16a34a',

                    totalEvents: '#0891b2',

                    totalSessions: '#64748b'

                };

                const chart = Highcharts.chart(container, {

                    chart: {

                        type: 'spline',

                        backgroundColor: 'transparent',

                        height: 350,

                        zooming: {

                            type: 'x'

                        },

                        style: {

                            fontFamily: 'inherit'

                        }

                    },

                    title: {

                        text: title,

                        align: 'left',

                        style: {

                            fontSize: '13px',

                            fontWeight: '500'

                        }

                    },

                    subtitle: {

                        text: `${report.range.startDate} — ${
                            report.range.endDate
                        }`,

                        align: 'left'

                    },

                    xAxis: {

                        categories: categories,

                        tickInterval: Math.max(
                            1,

                            Math.ceil(categories.length / 10)
                        ),

                        labels: {

                            style: {

                                fontSize: '11px'

                            }

                        }

                    },

                    yAxis: {

                        min: 0,

                        allowDecimals: false,

                        title: {

                            text: 'Cantidad'

                        },

                        gridLineColor: '#edf2f7'

                    },

                    tooltip: {

                        shared: true,

                        valueDecimals: 0

                    },

                    legend: {

                        enabled: true,

                        align: 'center',

                        verticalAlign: 'bottom'

                    },

                    plotOptions: {

                        series: {

                            lineWidth: 2,

                            animation: categories.length < 500,

                            marker: {

                                enabled: categories.length <= 31,

                                radius: 3

                            }

                        }

                    },

                    series: series.map(item => ({

                        name: item.name,

                        data: item.data,

                        color: colors[item.key],

                        visible: item.visible !== false

                    })),

                    credits: {

                        enabled: true

                    },

                    exporting: {

                        enabled: true,

                        filename: `yapita-analytics-${key}`

                    },

                    responsive: {

                        rules: [

                            {

                                condition: {

                                    maxWidth: 480

                                },

                                chartOptions: {

                                    chart: {

                                        height: 300

                                    },

                                    legend: {

                                        itemStyle: {

                                            fontSize: '10px'

                                        }

                                    },

                                    yAxis: {

                                        title: {

                                            text: null

                                        }

                                    }

                                }

                            }

                        ]

                    }

                });

                this.charts.set(key, chart);

                return this;
            }

            // ==========================================
            // PREVIOUS PERIOD
            // ==========================================

            renderComparison(comparison) {

                const $container = this.$root.find(
                    '[data-role="temporal-comparison-chart"]'
                );

                const report = comparison?.reports?.temporal;

                if (!report) {

                    this.destroyChart('temporal-comparison');

                    $container.prop('hidden', true);

                    return this;
                }

                $container.prop('hidden', false);

                this.renderActivityChart(
                    'temporal-comparison',

                    $container.get(0),

                    report,

                    'Actividad del período anterior'
                );

                return this;
            }

            // ==========================================
            // LOADING
            // ==========================================

            setLoading(status) {

                this.loading = Boolean(status);

                this.$root.find(
                    '[data-role="report-loading"]'
                ).prop('hidden', !this.loading);

                this.$root.find(
                    '[data-role="report-dashboard"]'
                ).attr(
                    'aria-busy',
                    String(this.loading)
                );

                this.$root.find(
                    '[data-action="apply-filters"]'
                ).prop('disabled', this.loading);

                return this;
            }

            showError(message = '') {

                this.$root.find(
                    '[data-role="report-error"]'
                )
                    .text(message)
                    .prop('hidden', !message);

                return this;
            }

            // ==========================================
            // HELPERS
            // ==========================================

            formatNumber(value) {

                return this.numberFormatter.format(
                    Number(value || 0)
                );
            }

            getData() {

                return this.data;
            }

            destroyChart(key) {

                const chart = this.charts.get(key);

                if (chart) {

                    chart.destroy();

                    this.charts.delete(key);
                }

                return this;
            }

            destroy() {

                ++this.requestId;

                // CANCEL AJAX REQUEST

                if (this.request) {

                    this.request.abort();

                    this.request = null;
                }

                // DESTROY REGISTERED COMPONENTS

                this.components.forEach(component => {

                    component.destroy();

                });

                this.components.clear();

                // DESTROY REMAINING CHARTS

                this.charts.forEach(chart => {

                    chart.destroy();

                });

                this.charts.clear();

                // RESET STATE

                this.setLoading(false);

                this.data = null;

                return this;
            }
        }

        window.TrackingReportManager =
            TrackingReportManager;

    </script>

    <script id="tracking-report-behavior">

        class TrackingReportBehaviorUtil {

            constructor($root, charts) {

                this.$root = $root;
                this.charts = charts;

                this.key = 'behavior';
                this.level = 'actions';

                this.report = null;
                this.search = '';
                this.limit = 10;

                this.numberFormatter =
                    new Intl.NumberFormat('es-EC', {
                        maximumFractionDigits: 2
                    });
            }

            // ==========================================
            // COMPONENT
            // ==========================================

            getComponent() {

                return this.$root.find(
                    '[data-role="behavior-component"]'
                );
            }

            render(data = {}) {

                this.report = data.reports?.behavior;

                const $component = this.getComponent();

                if (!this.report) {

                    this.destroy();

                    $component.prop('hidden', true);

                    return this;
                }

                $component.prop('hidden', false);

                if (!this.report.levels?.[this.level]) {

                    this.level =
                        this.report.defaultLevel || 'actions';
                }

                this.renderSummary();
                this.renderTabs();
                this.renderFilters();
                this.renderChart();
                this.renderDetails();
                this.bindEvents();

                return this;
            }

            // ==========================================
            // DATA
            // ==========================================

            getLevelConfig() {

                return this.report
                    ?.catalog?.[this.level] || {};
            }

            getLevelData() {

                return this.report
                    ?.levels?.[this.level] || {};
            }

            getAllRows() {

                return this.getLevelData().rows || [];
            }

            getRows() {

                const search = this.normalizeText(
                    this.search.trim()
                );

                return this.getAllRows()
                    .filter(item => {

                        if (!search) {
                            return true;
                        }

                        return [
                            item.name,
                            item.label,
                            item.key
                        ].some(value =>
                            this.normalizeText(value)
                                .includes(search)
                        );
                    })
                    .sort((a, b) =>

                        Number(b.totalInteractions || 0)
                        -
                        Number(a.totalInteractions || 0)
                    );
            }

            normalizeText(value) {

                return String(value ?? '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase();
            }

            // ==========================================
            // SUMMARY
            // ==========================================

            renderSummary() {

                const levels = this.report.levels || {};

                const items = [
                    {
                        label: 'Interacciones',
                        value: this.report.total,
                        icon: 'bi-cursor',
                        color: '#2454d6'
                    },
                    {
                        label: 'Acciones diferentes',
                        value: levels.actions?.totalIdentified,
                        icon: 'bi-activity',
                        color: '#16a34a'
                    },
                    {
                        label: 'URLs de eventos',
                        value: levels.pages?.totalIdentified,
                        icon: 'bi-file-earmark-text',
                        color: '#0891b2'
                    },
                    {
                        label: 'URLs de procedencia',
                        value: levels.referrers?.totalIdentified,
                        icon: 'bi-box-arrow-in-right',
                        color: '#8b5cf6'
                    },
                    {
                        label: 'Tipos de interacción',
                        value: levels.types?.totalIdentified,
                        icon: 'bi-lightning',
                        color: '#f59e0b'
                    }
                ];

                const html = items.map(item => `

                <div class="tracking-report-behavior__kpi">

                    <i
                        class="bi ${item.icon}"
                        style="color:${item.color}">
                    </i>

                    <span>${item.label}</span>

                    <strong>
                        ${this.formatNumber(item.value)}
                    </strong>

                </div>

            `).join('');

                this.getComponent()
                    .find('[data-role="behavior-summary"]')
                    .html(html);

                return this;
            }

            // ==========================================
            // TABS
            // ==========================================

            renderTabs() {

                const catalog = this.report.catalog || {};

                const html = Object.entries(catalog)
                    .map(([key, item]) => `

                    <button
                        type="button"
                        class="tracking-report-behavior__tab
                            ${this.level === key
                        ? 'tracking-report-behavior__tab--active'
                        : ''}"
                        data-behavior-level="${this.escapeHtml(key)}"
                        aria-pressed="${this.level === key}">

                        <i class="bi ${this.escapeHtml(item.icon)}"></i>

                        <span>
                            ${this.escapeHtml(item.name)}
                        </span>

                    </button>

                `).join('');

                this.getComponent()
                    .find('[data-role="behavior-tabs"]')
                    .html(html);

                return this;
            }

            // ==========================================
            // FILTERS
            // ==========================================

            renderFilters() {

                const placeholders = {
                    actions: 'Buscar acción...',
                    pages: 'Buscar URL de evento...',
                    referrers: 'Buscar URL de procedencia...',
                    sections: 'Buscar sección...',
                    types: 'Buscar tipo de interacción...'
                };

                this.getComponent()
                    .find('[data-role="behavior-filters"]')
                    .html(`

                    <div class="tracking-report-behavior__search">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            data-role="behavior-search"
                            aria-label="Buscar actividad"
                            autocomplete="off"
                            placeholder="${placeholders[this.level]
                    || 'Buscar...'}"
                            value="${this.escapeHtml(this.search)}">

                    </div>

                    <select
                        class="tracking-report-behavior__select"
                        data-role="behavior-limit"
                        aria-label="Cantidad de resultados del gráfico">

                        ${[5, 10, 20, 50].map(value => `

                            <option
                                value="${value}"
                                ${this.limit === value
                        ? 'selected'
                        : ''}>

                                Top ${value}

                            </option>

                        `).join('')}

                    </select>

                    <button
                        type="button"
                        class="tracking-report-behavior__reset"
                        data-role="behavior-reset"
                        title="Limpiar filtros"
                        aria-label="Limpiar filtros">

                        <i class="bi bi-arrow-counterclockwise"></i>

                    </button>

                `);

                return this;
            }

            // ==========================================
            // HIGHCHARTS
            // ==========================================

            renderChart() {

                const container = this.getComponent()
                    .find('[data-role="behavior-chart"]')
                    .get(0);

                if (!container) {
                    return this;
                }

                const rows = this.getRows()
                    .slice(0, this.limit);

                const config = this.getLevelConfig();

                this.charts.destroyChart(this.key);

                if (!rows.length) {

                    $(container).html(`

                    <div class="tracking-report-chart__empty">

                        <i class="bi bi-activity"></i>

                        <span>
                            No existe actividad para mostrar.
                        </span>

                    </div>

                `);

                    return this;
                }

                $(container).empty();

                const self = this;

                this.charts.create(
                    this.key,
                    container,
                    {
                        chart: {
                            type: 'bar',

                            height: Math.max(
                                300,
                                rows.length * 42 + 100
                            ),

                            backgroundColor: 'transparent'
                        },

                        title: {
                            text: null
                        },

                        subtitle: {
                            text:
                                'Principales resultados por interacciones'
                        },

                        xAxis: {

                            categories: rows.map(item =>
                                self.escapeHtml(
                                    self.truncateText(
                                        item.label || item.name,
                                        42
                                    )
                                )
                            ),

                            title: {
                                text: null
                            },

                            labels: {
                                style: {
                                    fontSize: '11px'
                                }
                            }
                        },

                        yAxis: {
                            min: 0,
                            allowDecimals: false,

                            title: {
                                text: 'Interacciones'
                            }
                        },

                        legend: {
                            enabled: false
                        },

                        tooltip: {

                            useHTML: true,

                            formatter: function () {

                                const point = this.point || this;

                                const custom = point.custom || {};

                                return `

                                <div style="max-width:320px;
                                            white-space:normal;
                                            overflow-wrap:anywhere;">

                                    <strong>
                                        ${self.escapeHtml(custom.label)}
                                    </strong>

                                    <br>

                                    Interacciones:
                                    <b>
                                        ${self.formatNumber(point.y)}
                                    </b>

                                    <br>

                                    Participación:
                                    <b>
                                        ${self.formatNumber(
                                    custom.percentage
                                )}%
                                    </b>

                                    <br>

                                    Visitantes únicos:
                                    <b>
                                        ${self.formatNumber(
                                    custom.uniqueVisitors
                                )}
                                    </b>

                                </div>

                            `;
                            }
                        },

                        plotOptions: {

                            bar: {

                                borderRadius: 5,

                                borderWidth: 0,

                                dataLabels: {
                                    enabled: true,
                                    format: '{point.y:,.0f}'
                                }
                            }
                        },

                        series: [
                            {
                                name: 'Interacciones',

                                data: rows.map(item => ({

                                    y: Number(
                                        item.totalInteractions || 0
                                    ),

                                    color: item.isUnknown
                                        ? '#94a3b8'
                                        : this.getSafeColor(config.color),

                                    custom: {

                                        label:
                                            item.label || item.name,

                                        percentage:
                                            Number(item.percentage || 0),

                                        uniqueVisitors:
                                            Number(item.uniqueVisitors || 0)
                                    }
                                }))
                            }
                        ],

                        credits: {
                            enabled: false
                        },

                        exporting: {

                            enabled: true,

                            filename:
                                'yapita-behavior-' + this.level
                        }
                    }
                );

                return this;
            }

            // ==========================================
            // DETAILS
            // ==========================================

            renderDetails() {

                const rows = this.getRows();

                const config = this.getLevelConfig();

                const total = Number(
                    this.report.total || 0
                );

                const filteredInteractions = rows.reduce(
                    (sum, item) =>
                        sum + Number(item.totalInteractions || 0),
                    0
                );

                const html = rows.map((item, index) => {

                    const percentage = Math.max(
                        0,
                        Math.min(
                            100,
                            Number(item.percentage) || 0
                        )
                    );

                    const color = item.isUnknown
                        ? '#94a3b8'
                        : this.getSafeColor(config.color);

                    const label = item.label || item.name || '';

                    const isUrl = this.isValidUrl(item.key);

                    const showUrlActions =
                        ['pages', 'referrers'].includes(this.level)
                        && isUrl
                        && !item.isUnknown;

                    return `

                    <div class="tracking-report-behavior__item">

                        <div class="tracking-report-behavior__item-header">

                            <span class="tracking-report-behavior__rank">
                                ${index + 1}
                            </span>

                            <div class="tracking-report-behavior__identity">

                                <strong
                                    title="${this.escapeHtml(label)}">

                                    ${this.escapeHtml(label)}

                                </strong>

                                <small>
                                    ${this.escapeHtml(config.name || '')}
                                </small>

                            </div>

                            <div class="tracking-report-behavior__value">

                                <strong>
                                    ${this.formatNumber(
                        item.totalInteractions
                    )}
                                </strong>

                                <small>
                                    ${this.formatNumber(percentage)}%
                                </small>

                            </div>

                        </div>

                        <div class="tracking-report-behavior__progress">

                            <div
                                class="tracking-report-behavior__bar"
                                style="
                                    width:${percentage}%;
                                    background:${color};
                                ">
                            </div>

                        </div>

                        <div class="tracking-report-behavior__metrics">

                            <span title="Interacciones">
                                <i class="bi bi-cursor"></i>

                                ${this.formatNumber(
                        item.totalInteractions
                    )}
                            </span>

                            <span title="Visitantes únicos">
                                <i class="bi bi-people"></i>

                                ${this.formatNumber(
                        item.uniqueVisitors
                    )}
                            </span>

                            <span title="Invitados">
                                <i class="bi bi-person"></i>

                                ${this.formatNumber(
                        item.uniqueGuests
                    )}
                            </span>

                            <span title="Usuarios registrados">
                                <i class="bi bi-person-check"></i>

                                ${this.formatNumber(
                        item.uniqueUsers
                    )}
                            </span>

                            <span title="Empresas relacionadas">
                                <i class="bi bi-shop"></i>

                                ${this.formatNumber(
                        item.totalBusinesses
                    )}
                            </span>

                            <span title="Eventos registrados">
                                <i class="bi bi-activity"></i>

                                ${this.formatNumber(
                        item.totalEvents
                    )}
                            </span>

                        </div>

                        ${showUrlActions ? `

                            <div class="tracking-report-behavior__url-actions">

                                <button
                                    type="button"
                                    data-role="behavior-copy-url"
                                    data-url="${this.escapeHtml(item.key)}">

                                    <i class="bi bi-copy"></i>

                                    Copiar URL

                                </button>

                                <a
                                    href="${this.escapeHtml(item.key)}"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    <i class="bi bi-box-arrow-up-right"></i>

                                    Abrir URL

                                </a>

                            </div>

                        ` : ''}

                    </div>

                `;

                }).join('');

                this.getComponent()
                    .find('[data-role="behavior-details"]')
                    .html(`

                    <div class="tracking-report-behavior__details-header">

                        <strong>
                            ${this.formatNumber(rows.length)}
                            resultados
                        </strong>

                        <span>
                            ${this.formatNumber(filteredInteractions)}
                            de
                            ${this.formatNumber(total)}
                            interacciones
                        </span>

                    </div>

                    ${html || `

                        <div class="tracking-report-chart__empty">

                            <i class="bi bi-search"></i>

                            <span>
                                No existen resultados.
                            </span>

                        </div>

                    `}

                `);

                return this;
            }

            // ==========================================
            // EVENTS
            // ==========================================

            bindEvents() {

                const self = this;

                this.getComponent()

                    .off('.trackingReportBehavior')

                    .on(
                        'click.trackingReportBehavior',
                        '[data-behavior-level]',
                        function () {

                            self.setLevel(
                                $(this).attr('data-behavior-level')
                            );
                        }
                    )

                    .on(
                        'input.trackingReportBehavior',
                        '[data-role="behavior-search"]',
                        function () {

                            self.search = $(this).val() || '';

                            self.renderChart();
                            self.renderDetails();
                        }
                    )

                    .on(
                        'change.trackingReportBehavior',
                        '[data-role="behavior-limit"]',
                        function () {

                            self.limit =
                                Number($(this).val()) || 10;

                            self.renderChart();
                        }
                    )

                    .on(
                        'click.trackingReportBehavior',
                        '[data-role="behavior-reset"]',
                        function () {

                            self.reset();
                        }
                    )

                    .on(
                        'click.trackingReportBehavior',
                        '[data-role="behavior-copy-url"]',
                        function () {

                            self.copyUrl(
                                $(this).attr('data-url')
                            );
                        }
                    );

                return this;
            }

            setLevel(level) {

                if (!this.report?.levels?.[level]) {
                    return this;
                }

                this.level = level;
                this.search = '';

                this.renderTabs();
                this.renderFilters();
                this.renderChart();
                this.renderDetails();

                return this;
            }

            reset() {

                this.search = '';
                this.limit = 10;

                this.renderFilters();
                this.renderChart();
                this.renderDetails();

                return this;
            }

            // ==========================================
            // URL MANAGEMENT
            // ==========================================

            isValidUrl(value) {

                try {

                    const url = new URL(String(value));

                    return ['http:', 'https:']
                            .includes(url.protocol)
                        && !url.username
                        && !url.password;

                } catch (error) {

                    return false;
                }
            }

            async copyUrl(value) {

                if (!this.isValidUrl(value)) {
                    return this;
                }

                try {

                    if (navigator.clipboard?.writeText) {

                        await navigator.clipboard.writeText(value);

                    } else {

                        const textarea =
                            document.createElement('textarea');

                        textarea.value = value;
                        textarea.style.position = 'fixed';
                        textarea.style.opacity = '0';

                        document.body.appendChild(textarea);

                        textarea.select();

                        let copied = false;

                        try {

                            copied = document.execCommand('copy');

                        } finally {

                            textarea.remove();
                        }

                        if (!copied) {
                            throw new Error('Copy failed.');
                        }
                    }

                    this.showMessage(
                        'URL copiada correctamente.',
                        'success'
                    );

                } catch (error) {

                    this.showMessage(
                        'No fue posible copiar la URL.',
                        'error'
                    );
                }

                return this;
            }

            showMessage(message, type = 'success') {

                if (typeof $.toast === 'function') {

                    $.toast({
                        heading: type === 'success'
                            ? 'Yapita Analytics'
                            : 'Error',

                        text: message,

                        icon: type,

                        position: 'top-right',

                        hideAfter: 2500
                    });

                } else {

                    window.alert(message);
                }

                return this;
            }

            // ==========================================
            // HELPERS
            // ==========================================

            truncateText(value, maxLength = 42) {

                const text = String(value ?? '');

                return text.length > maxLength
                    ? text.substring(0, maxLength) + '...'
                    : text;
            }

            getSafeColor(value) {

                return /^#[0-9a-f]{6}$/i.test(value || '')
                    ? value
                    : '#2454d6';
            }

            formatNumber(value) {

                return this.numberFormatter.format(
                    Number(value || 0)
                );
            }

            escapeHtml(value) {

                return String(value ?? '').replace(
                    /[&<>"']/g,
                    character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[character]
                );
            }

            // ==========================================
            // DESTROY
            // ==========================================

            destroy() {

                this.charts.destroyChart(this.key);

                this.getComponent()
                    .off('.trackingReportBehavior');

                this.getComponent()
                    .find(
                        '[data-role="behavior-summary"],' +
                        '[data-role="behavior-tabs"],' +
                        '[data-role="behavior-filters"],' +
                        '[data-role="behavior-chart"],' +
                        '[data-role="behavior-details"]'
                    )
                    .empty();

                this.report = null;

                return this;
            }
        }

        window.TrackingReportBehaviorUtil =
            TrackingReportBehaviorUtil;

    </script>

    <script id="placement-util">

        class TrackingReportPlacementUtil {

            constructor($root, charts) {

                this.$root = $root;

                this.charts = charts;

                this.key = 'placement';

                this.rows = [];

                this.filteredRows = [];

                this.page = 1;

                this.pageSize = 10;

                this.numberFormatter =
                    new Intl.NumberFormat('es-EC', {
                        maximumFractionDigits: 2
                    });
            }

            // ==========================================
            // MAIN RENDER
            // ==========================================

            render(data = {}) {

                const report = data.reports?.placement;

                this.destroy();

                const $component = this.getComponent();

                if (!report) {

                    $component.prop('hidden', true);

                    return this;
                }

                $component.prop('hidden', false);

                this.rows = report.placements?.rows || [];

                this.filteredRows = [...this.rows];

                this.page = 1;

                this.renderSummary(
                    report.summary || {}
                );

                this.renderChart(report);

                this.renderSources(report);

                this.renderTable();

                this.bindEvents();

                return this;
            }

            getComponent() {

                return this.$root.find(
                    '[data-role="placement-component"]'
                );
            }

            // ==========================================
            // SUMMARY
            // ==========================================

            renderSummary(summary) {

                const items = [
                    {
                        label: 'Interacciones QR',
                        value: summary.totalInteractions,
                        icon: 'bi-qr-code'
                    },
                    {
                        label: 'Visitantes únicos',
                        value: summary.uniqueVisitors,
                        icon: 'bi-people'
                    },
                    {
                        label: 'Empresas',
                        value: summary.totalBusinesses,
                        icon: 'bi-shop'
                    },
                    {
                        label: 'Ubicaciones identificadas',
                        value: summary.totalPlacements,
                        icon: 'bi-geo-alt'
                    },
                    {
                        label: 'Interacciones sin ubicación',
                        value: summary.unassignedInteractions,
                        icon: 'bi-exclamation-circle'
                    }
                ];

                const html = items.map(item => `

                <div class="tracking-report-placement__indicator">

                    <i class="bi ${item.icon}"></i>

                    <div>

                        <span>${item.label}</span>

                        <strong>
                            ${this.formatNumber(item.value)}
                        </strong>

                    </div>

                </div>

            `).join('');

                this.getComponent().find(
                    '[data-role="placement-summary"]'
                ).html(html);

                return this;
            }

            // ==========================================
            // HIGHCHARTS
            // ==========================================

            renderChart(report) {

                const container = this.getComponent().find(
                    '[data-role="placement-chart"]'
                ).get(0);

                if (!container) {

                    return this;
                }

                const rows = report.sources?.chart?.rows || [];

                const activeRows = rows.filter(
                    item => Number(item.totalInteractions) > 0
                );

                this.charts.destroyChart(this.key);

                if (!activeRows.length) {

                    $(container).html(`

                    <div class="tracking-report-chart__empty">

                        <i class="bi bi-qr-code"></i>

                        <span>
                            No existe actividad QR
                            durante el período seleccionado.
                        </span>

                    </div>

                `);

                    return this;
                }

                $(container).empty();

                this.charts.create(
                    this.key,
                    container,
                    {
                        chart: {

                            type: 'bar',

                            height: Math.max(
                                300,
                                activeRows.length * 42 + 100
                            ),

                            backgroundColor: 'transparent'
                        },

                        title: {
                            text: null
                        },

                        xAxis: {

                            categories: activeRows.map(
                                item => this.escapeHtml(item.name)
                            ),

                            title: {
                                text: null
                            }
                        },

                        yAxis: {

                            min: 0,

                            allowDecimals: false,

                            title: {
                                text: 'Interacciones'
                            }
                        },

                        legend: {
                            enabled: false
                        },

                        tooltip: {

                            pointFormat:

                                '<b>{point.y:,.0f}</b> interacciones' +

                                '<br/>{point.custom.percentage:.2f}%' +

                                '<br/>{point.custom.uniqueVisitors:,.0f}' +

                                ' visitantes únicos'
                        },

                        plotOptions: {

                            bar: {

                                borderRadius: 4,

                                dataLabels: {

                                    enabled: true,

                                    format:
                                        '{point.y:,.0f} ' +
                                        '({point.custom.percentage:.2f}%)'
                                }
                            }
                        },

                        series: [
                            {
                                name: 'Interacciones',

                                data: activeRows.map(item => ({

                                    y: Number(
                                        item.totalInteractions || 0
                                    ),

                                    color: item.color,

                                    custom: {

                                        percentage: Number(
                                            item.percentage || 0
                                        ),

                                        uniqueVisitors: Number(
                                            item.uniqueVisitors || 0
                                        )
                                    }
                                }))
                            }
                        ],

                        exporting: {

                            enabled: true,

                            filename: 'yapita-placement-activity'
                        }
                    }
                );

                return this;
            }

            // ==========================================
            // SOURCE DISTRIBUTION
            // ==========================================

            renderSources(report) {

                const rows = report.sources?.chart?.rows || [];

                const html = rows.map(item => {

                    const percentage = Math.max(
                        0,
                        Math.min(
                            100,
                            Number(item.percentage) || 0
                        )
                    );

                    const color = /^#[0-9a-f]{6}$/i.test(item.color)
                        ? item.color
                        : '#64748b';

                    const icon = /^bi-[a-z0-9-]+$/.test(item.icon)
                        ? item.icon
                        : 'bi-qr-code';

                    return `

                    <div class="tracking-report-placement__source">

                        <div class="tracking-report-placement__source-header">

                            <span>

                                <i class="bi ${icon}"></i>

                                ${this.escapeHtml(item.name)}

                            </span>

                            <strong>

                                ${this.formatNumber(
                        item.totalInteractions
                    )}

                                ·

                                ${this.formatNumber(percentage)}%

                            </strong>

                        </div>

                        <div class="tracking-report-placement__progress">

                            <div
                                class="tracking-report-placement__bar"
                                style="
                                    width:${percentage}%;
                                    background:${color};
                                "
                            ></div>

                        </div>

                    </div>

                `;

                }).join('');

                this.getComponent().find(
                    '[data-role="placement-sources"]'
                ).html(html);

                return this;
            }

            // ==========================================
            // TABLE
            // ==========================================

            renderTable() {

                const start = (this.page - 1) * this.pageSize;

                const rows = this.filteredRows.slice(
                    start,
                    start + this.pageSize
                );

                const html = rows.map(item => `

                <tr>

                    <td>
                        #${this.escapeHtml(item.businessId)}
                    </td>

                    <td>
                        ${this.escapeHtml(item.sourceName)}
                    </td>

                    <td>

                        <span class="tracking-report-placement__code">

                            ${this.escapeHtml(
                    item.placementCode ||
                    'Sin identificar'
                )}

                        </span>

                    </td>

                    <td class="text-end">

                        ${this.formatNumber(
                    item.uniqueVisitors
                )}

                    </td>

                    <td class="text-end">

                        ${this.formatNumber(
                    item.totalInteractions
                )}

                    </td>

                    <td class="text-end">

                        <strong>

                            ${this.formatNumber(
                    item.percentage
                )}%

                        </strong>

                    </td>

                </tr>

            `).join('');

                this.getComponent().find(
                    '[data-role="placement-table-body"]'
                ).html(

                    html || `

                    <tr>

                        <td colspan="6" class="text-center">

                            No existen ubicaciones registradas.

                        </td>

                    </tr>

                `
                );

                this.renderPagination();

                return this;
            }

            // ==========================================
            // PAGINATION
            // ==========================================

            renderPagination() {

                const total = this.filteredRows.length;

                const pages = Math.max(
                    1,
                    Math.ceil(total / this.pageSize)
                );

                const start = total
                    ? (this.page - 1) * this.pageSize + 1
                    : 0;

                const end = Math.min(
                    this.page * this.pageSize,
                    total
                );

                const $component = this.getComponent();

                $component.find(
                    '[data-role="placement-pagination-info"]'
                ).text(
                    `${start} - ${end} de ${total} registros`
                );

                $component.find(
                    '[data-action="placement-prev"]'
                ).prop(
                    'disabled',
                    this.page <= 1
                );

                $component.find(
                    '[data-action="placement-next"]'
                ).prop(
                    'disabled',
                    this.page >= pages
                );

                return this;
            }

            // ==========================================
            // SEARCH
            // ==========================================

            search(value = '') {

                const term = String(value)
                    .trim()
                    .toLowerCase();

                this.filteredRows = this.rows.filter(item => {

                    const content = [
                        item.businessId,
                        item.sourceName,
                        item.sourceCode,
                        item.placementCode || 'Sin identificar'
                    ].join(' ').toLowerCase();

                    return content.includes(term);
                });

                this.page = 1;

                this.renderTable();

                return this;
            }

            // ==========================================
            // EVENTS
            // ==========================================

            bindEvents() {

                const $component = this.getComponent();

                $component.off('.trackingPlacement');

                $component.on(
                    'input.trackingPlacement',
                    '[data-role="placement-search"]',
                    event => {

                        this.search(
                            $(event.currentTarget).val()
                        );
                    }
                );

                $component.on(
                    'click.trackingPlacement',
                    '[data-action="placement-prev"]',
                    () => {

                        if (this.page > 1) {

                            this.page--;

                            this.renderTable();
                        }
                    }
                );

                $component.on(
                    'click.trackingPlacement',
                    '[data-action="placement-next"]',
                    () => {

                        const pages = Math.ceil(
                            this.filteredRows.length /
                            this.pageSize
                        );

                        if (this.page < pages) {

                            this.page++;

                            this.renderTable();
                        }
                    }
                );

                return this;
            }

            // ==========================================
            // HELPERS
            // ==========================================

            formatNumber(value) {

                return this.numberFormatter.format(
                    Number(value || 0)
                );
            }

            escapeHtml(value) {

                return String(value ?? '').replace(
                    /[&<>"']/g,
                    character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[character]
                );
            }

            // ==========================================
            // DESTROY
            // ==========================================

            destroy() {

                this.charts.destroyChart(this.key);

                const $component = this.getComponent();

                $component.off('.trackingPlacement');

                $component.find(
                    '[data-role="placement-chart"],' +
                    '[data-role="placement-summary"],' +
                    '[data-role="placement-sources"],' +
                    '[data-role="placement-table-body"],' +
                    '[data-role="placement-pagination-info"]'
                ).empty();

                $component.find(
                    '[data-role="placement-search"]'
                ).val('');

                this.rows = [];

                this.filteredRows = [];

                this.page = 1;

                return this;
            }
        }

        window.TrackingReportPlacementUtil =
            TrackingReportPlacementUtil;

    </script>

    <script>

    </script>
    <script id="tracking-report-business">

        class TrackingReportBusinessUtil {

            constructor($root, charts) {

                this.$root = $root;
                this.charts = charts;

                this.key = 'business';
                this.metric = 'totalInteractions';

                this.report = null;
                this.search = '';
                this.limit = 10;

                this.numberFormatter =
                    new Intl.NumberFormat('es-EC', {
                        maximumFractionDigits: 2
                    });
            }

            getComponent() {

                return this.$root.find(
                    '[data-role="business-component"]'
                );
            }

            render(data = {}) {

                this.report = data.reports?.business;

                const $component =
                    this.getComponent();

                if (!this.report) {

                    this.destroy();

                    $component.prop('hidden', true);

                    return this;
                }

                $component.prop('hidden', false);

                if (!this.report.catalog?.[this.metric]) {

                    this.metric =
                        this.report.defaultMetric
                        || 'totalInteractions';
                }

                this.renderSummary();
                this.renderPlatform();
                this.renderFilters();
                this.renderChart();
                this.renderDetails();
                this.bindEvents();

                return this;
            }

            // ==========================================
            // SUMMARY
            // ==========================================

            renderSummary() {

                const summary =
                    this.report.summary || {};

                const items = [
                    {
                        label: 'Empresas con actividad',
                        value: summary.totalBusinesses,
                        icon: 'bi-shop',
                        color: '#2454d6'
                    },
                    {
                        label: 'Interacciones',
                        value: summary.totalInteractions,
                        icon: 'bi-cursor',
                        color: '#16a34a'
                    },
                    {
                        label: 'Actividad QR',
                        value: summary.totalQrInteractions,
                        icon: 'bi-qr-code',
                        color: '#8b5cf6'
                    },
                    {
                        label: 'Publicidad física',
                        value: summary.totalPlacements,
                        icon: 'bi-signpost',
                        color: '#0891b2'
                    },
                    {
                        label: 'Promedio por empresa',
                        value: summary.averageInteractions,
                        icon: 'bi-bar-chart',
                        color: '#f59e0b'
                    }
                ];

                const html = items.map(item => `

                <div class="tracking-report-business__kpi">

                    <i class="bi ${item.icon}"
                       style="color:${item.color}"></i>

                    <span>${item.label}</span>

                    <strong>
                        ${this.formatNumber(item.value)}
                    </strong>

                </div>

            `).join('');

                this.getComponent()
                    .find('[data-role="business-summary"]')
                    .html(html);

                return this;
            }

            // ==========================================
            // PLATFORM
            // ==========================================

            renderPlatform() {

                const platform =
                    this.report.platform || {};

                const total =
                    Number(platform.totalInteractions || 0);

                this.getComponent()
                    .find('[data-role="business-platform"]')
                    .html(`

                    <div class="tracking-report-business__platform">

                        <i class="bi bi-globe"></i>

                        <div>
                            <strong>
                                Actividad de Yapita
                            </strong>

                            <small>
                                No incluida en el ranking empresarial
                            </small>
                        </div>

                        <strong>
                            ${this.formatNumber(total)}
                        </strong>

                    </div>

                `);

                return this;
            }

            // ==========================================
            // FILTERS
            // ==========================================

            renderFilters() {

                const catalog =
                    this.report.catalog || {};

                const options = Object.entries(catalog)
                    .map(([key, item]) => `

                    <option
                        value="${this.escapeHtml(key)}"
                        ${this.metric === key
                        ? 'selected'
                        : ''}>

                        ${this.escapeHtml(item.name)}

                    </option>

                `).join('');

                this.getComponent()
                    .find('[data-role="business-filters"]')
                    .html(`

                    <div class="tracking-report-business__search">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            data-role="business-search"
                            placeholder="Buscar empresa..."
                            value="${this.escapeHtml(this.search)}">

                    </div>

                    <select
                        class="tracking-report-business__select"
                        data-role="business-metric">

                        ${options}

                    </select>

                    <select
                        class="tracking-report-business__select"
                        data-role="business-limit">

                        ${[5, 10, 20, 50].map(value => `
                            <option
                                value="${value}"
                                ${this.limit === value
                        ? 'selected'
                        : ''}>
                                Top ${value}
                            </option>
                        `).join('')}

                    </select>

                `);

                return this;
            }

            // ==========================================
            // DATA
            // ==========================================

            getAllRows() {

                return this.report?.chart?.rows || [];
            }

            getRows() {

                const search =
                    this.search.trim().toLowerCase();

                return this.getAllRows()
                    .filter(item => {

                        if (!search) {
                            return true;
                        }

                        return String(item.name || '')
                                .toLowerCase()
                                .includes(search)

                            || String(item.businessId)
                            === search;
                    })
                    .sort((a, b) =>

                        Number(b[this.metric] || 0)
                        -
                        Number(a[this.metric] || 0)
                    );
            }

            getMetricConfig() {

                return this.report
                    ?.catalog?.[this.metric] || {};
            }

            getMetricTotal() {

                return this.getAllRows().reduce(
                    (total, item) =>

                        total +
                        Number(item[this.metric] || 0),

                    0
                );
            }

            getPercentage(value) {

                const total =
                    this.getMetricTotal();

                return total > 0
                    ? (Number(value || 0) / total) * 100
                    : 0;
            }

            // ==========================================
            // HIGHCHARTS
            // ==========================================

            renderChart() {

                const container = this.getComponent()
                    .find('[data-role="business-chart"]')
                    .get(0);

                if (!container) {
                    return this;
                }

                const rows =
                    this.getRows().slice(0, this.limit);

                const metric =
                    this.getMetricConfig();

                this.charts.destroyChart(this.key);

                if (!rows.length) {

                    $(container).html(`

                    <div class="tracking-report-chart__empty">

                        <i class="bi bi-shop"></i>

                        <span>
                            No existen empresas para mostrar.
                        </span>

                    </div>

                `);

                    return this;
                }

                $(container).empty();

                this.charts.create(
                    this.key,
                    container,
                    {
                        chart: {
                            type: 'bar',

                            height: Math.max(
                                300,
                                rows.length * 38 + 100
                            ),

                            backgroundColor: 'transparent'
                        },

                        title: {
                            text: null
                        },

                        subtitle: {
                            text:
                                'Ranking por ' +
                                (metric.name || 'actividad')
                        },

                        xAxis: {

                            categories: rows.map(
                                item => item.name
                            ),

                            title: {
                                text: null
                            }
                        },

                        yAxis: {

                            min: 0,

                            allowDecimals: false,

                            title: {
                                text: metric.name
                            }
                        },

                        legend: {
                            enabled: false
                        },

                        tooltip: {

                            headerFormat:
                                '<b>{point.key}</b><br/>',

                            pointFormat:
                                '{series.name}: ' +
                                '<b>{point.y:,.0f}</b><br/>' +
                                'Participación: ' +
                                '{point.custom.percentage:.2f}%'
                        },

                        plotOptions: {

                            bar: {

                                borderRadius: 5,

                                borderWidth: 0,

                                dataLabels: {
                                    enabled: true,
                                    format: '{point.y:,.0f}'
                                }
                            }
                        },

                        series: [
                            {
                                name: metric.name,

                                color:
                                    metric.color || '#2454d6',

                                data: rows.map(item => ({

                                    y: Number(
                                        item[this.metric] || 0
                                    ),

                                    custom: {

                                        businessId:
                                        item.businessId,

                                        percentage:
                                            this.getPercentage(
                                                item[this.metric]
                                            )
                                    }
                                }))
                            }
                        ],

                        credits: {
                            enabled: false
                        },

                        exporting: {

                            enabled: true,

                            filename:
                                'yapita-business-' +
                                this.metric
                        }
                    }
                );

                return this;
            }

            // ==========================================
            // BUSINESS DETAILS
            // ==========================================

            renderDetails() {

                const rows =
                    this.getRows();

                const metric =
                    this.getMetricConfig();

                const color =
                    /^#[0-9a-f]{6}$/i.test(
                        metric.color || ''
                    )
                        ? metric.color
                        : '#2454d6';

                const html = rows.map((item, index) => {

                    const value =
                        Number(item[this.metric] || 0);

                    const percentage =
                        this.getPercentage(value);

                    return `

                    <div class="tracking-report-business__item">

                        <div class="tracking-report-business__item-header">

                            <span class="tracking-report-business__rank">
                                ${index + 1}
                            </span>

                            <div class="tracking-report-business__identity">

                                <strong>
                                    ${this.escapeHtml(item.name)}
                                </strong>

                                <small>
                                    #${Number(item.businessId)}
                                    ·
                                    ${this.escapeHtml(item.typeName)}
                                </small>

                            </div>

                            <div class="tracking-report-business__value">

                                <strong>
                                    ${this.formatNumber(value)}
                                </strong>

                                <small>
                                    ${this.formatNumber(percentage)}%
                                </small>

                            </div>

                        </div>

                        <div class="tracking-report-business__progress">

                            <div
                                class="tracking-report-business__bar"
                                style="
                                    width:${Math.min(
                        100,
                        Math.max(0, percentage)
                    )}%;
                                    background:${color};
                                ">
                            </div>

                        </div>

                        <div class="tracking-report-business__metrics">

                            <span title="Interacciones">
                                <i class="bi bi-cursor"></i>
                                ${this.formatNumber(
                        item.totalInteractions
                    )}
                            </span>

                            <span title="Visitantes únicos">
                                <i class="bi bi-people"></i>
                                ${this.formatNumber(
                        item.uniqueVisitors
                    )}
                            </span>

                            <span title="Actividad QR">
                                <i class="bi bi-qr-code"></i>
                                ${this.formatNumber(
                        item.qrInteractions
                    )}
                            </span>

                            <span title="Ubicaciones publicitarias">
                                <i class="bi bi-signpost"></i>
                                ${this.formatNumber(
                        item.totalPlacements
                    )}
                            </span>

                            <span title="Idiomas">
                                <i class="bi bi-translate"></i>
                                ${this.formatNumber(
                        item.totalLanguages
                    )}
                            </span>

                            <span title="Días con actividad">
                                <i class="bi bi-calendar"></i>
                                ${this.formatNumber(
                        item.activeDays
                    )}
                            </span>

                        </div>

                    </div>

                `;

                }).join('');

                this.getComponent()
                    .find('[data-role="business-details"]')
                    .html(`

                    <div class="tracking-report-business__details-header">

                        <strong>
                            ${rows.length} empresas
                        </strong>

                        <span>
                            ${this.escapeHtml(metric.name || '')}
                        </span>

                    </div>

                    ${html || '<p>No existen resultados.</p>'}

                `);

                return this;
            }

            // ==========================================
            // EVENTS
            // ==========================================

            bindEvents() {

                const self = this;

                this.getComponent()

                    .off('.trackingReportBusiness')

                    .on(
                        'change.trackingReportBusiness',
                        '[data-role="business-metric"]',
                        function () {

                            self.setMetric($(this).val());
                        }
                    )

                    .on(
                        'change.trackingReportBusiness',
                        '[data-role="business-limit"]',
                        function () {

                            self.limit =
                                Number($(this).val()) || 10;

                            self.renderChart();
                        }
                    )

                    .on(
                        'input.trackingReportBusiness',
                        '[data-role="business-search"]',
                        function () {

                            self.search = $(this).val();

                            self.renderChart();
                            self.renderDetails();
                        }
                    );

                return this;
            }

            setMetric(metric) {

                if (!this.report?.catalog?.[metric]) {
                    return this;
                }

                this.metric = metric;

                this.renderChart();
                this.renderDetails();

                return this;
            }

            formatNumber(value) {

                return this.numberFormatter.format(
                    Number(value || 0)
                );
            }

            escapeHtml(value) {

                return String(value ?? '').replace(
                    /[&<>"']/g,
                    character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[character]
                );
            }

            destroy() {

                this.charts.destroyChart(this.key);

                this.getComponent()
                    .off('.trackingReportBusiness');

                this.getComponent()
                    .find(
                        '[data-role="business-chart"],' +
                        '[data-role="business-details"],' +
                        '[data-role="business-summary"],' +
                        '[data-role="business-platform"],' +
                        '[data-role="business-filters"]'
                    )
                    .empty();

                this.report = null;

                return this;
            }
        }

        window.TrackingReportBusinessUtil =
            TrackingReportBusinessUtil;

    </script>
@endsection

@section('content')

    <div id="app-management" class="manager-map">
        @include('partials.custom.yapit-tracking-link-manager.html-manager')

        <!-- EXISTING ROUTES -->

        <input
            type="hidden"
            id="route-tracking-report-data"
            value="{{ route('getTrackingReportData',app()->getLocale()) }}"
        >
        <input
            type="hidden"
            id="tracking-report-csrf-token"
            value="{{ csrf_token() }}"
        >
        <section
            id="tracking-report-manager"
            class="tracking-report-manager"
        >

            <!-- HEADER -->

            <header class="tracking-report-manager__header">

                <h2 class="tracking-report-manager__title">
                    <i class="bi bi-bar-chart-line"></i>
                    Yapita Analytics
                </h2>

                <p class="tracking-report-manager__description">
                    Reportes e inteligencia comercial
                </p>

            </header>

            <!-- FILTERS -->

            <section
                class="tracking-report-manager__filters"
                data-role="report-filters"
            >

                <!-- TEMPORAL DIMENSION -->

                <div
                    class="tracking-report-filter"
                    data-dimension="temporal"
                >
                    <div
                        class="tracking-report-filter__business"
                        data-role="business-content"
                    ></div>
                    <div
                        class="tracking-report-filter__content"
                        data-role="temporal-content"
                    ></div>

                </div>

            </section>

            <!-- ACTIVE FILTERS SUMMARY -->

            <section
                class="tracking-report-manager__summary"
                data-role="filter-summary"
            ></section>

            <!-- REPORT INDICATORS -->

            <section
                class="tracking-report-manager__indicators"
                data-role="report-indicators"
            ></section>

            <!-- HIGHCHARTS -->

            <section
                class="tracking-report-manager__charts"
                data-role="report-charts"
            ></section>

        </section>

    </div>

@endsection
@section('aside-manager')

@endsection
