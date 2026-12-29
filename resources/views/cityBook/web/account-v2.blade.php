
@extends('layouts.yapita')
@include('cityBook.web.shop-business-v2.partials.data.configuration-page')
@section('layout-type', 'HEADER_ONLY')
@section('header-position', 'FIXED')
@section('body-class', 'yapita-layout--page')
@section('data-css')
    <style id="yapita-header-static">

        /* ======================================
           STATIC HEADER
        ======================================= */

        body[data-header-position="static"] .yapita-header {

            position: static;

            inset: auto;

            flex: 0 0 auto;

            width: 100%;

            min-width: 0;

            padding:

                calc(
                    var(--yapita-safe-top)
                    + var(--yapita-header-offset)
                )

                calc(
                    var(--yapita-safe-right)
                    + var(--yapita-header-offset)
                )

                var(--yapita-header-offset)

                calc(
                    var(--yapita-safe-left)
                    + var(--yapita-header-offset)
                );

            background: var(
                --yapita-header-background,
                #ffffff
            );

            pointer-events: auto;

        }

        /* ======================================
           REMOVE PREVIOUS HEADER SPACING
        ======================================= */

        body.yapita-layout--page[data-header-position="static"]
        .yapita-layout__main {

            padding-top: 0;

        }

    </style>
    <style id="yapita-header-fixed">

        /* ======================================
           HEADER DIMENSIONS
        ======================================= */

        body[data-header-position="fixed"] {

            --yapita-header-height: calc(

                var(--yapita-safe-top)

                + var(--yapita-logo-size)

                + (var(--yapita-header-offset) * 2)

            );

        }

        /* ======================================
           FIXED HEADER
        ======================================= */

        body[data-header-position="fixed"] .yapita-header {

            position: fixed;

            top: 0;

            left: 0;

            right: 0;

            width: 100%;

            min-height: var(--yapita-header-height);

            padding:

                calc(
                    var(--yapita-safe-top)
                    + var(--yapita-header-offset)
                )

                calc(
                    var(--yapita-safe-right)
                    + var(--yapita-header-offset)
                )

                var(--yapita-header-offset)

                calc(
                    var(--yapita-safe-left)
                    + var(--yapita-header-offset)
                );

            background: var(
                --yapita-header-background,
                #ffffff
            );

            box-shadow: 0 3px 14px rgba(23, 37, 84, .08);

            z-index: var(--yapita-z-header);

            pointer-events: auto;

        }

        /* ======================================
           RESERVE HEADER SPACE IN PAGE MODE
        ======================================= */

        body.yapita-layout--page[data-header-position="fixed"]
        .yapita-layout__main {

            padding-top: var(--yapita-header-height);

        }

    </style>
    <style>
        .data-money {

            position: absolute;
            width: 61px;
            height: auto;
            text-align: right;
            color: #facc39;
            border-radius: 4%;
        }

        .data-money--up {
            background-color: #4DB7FE;

        }

        .data-money--down {
            background-color: #4DB7FE;

        }
    </style>

    <style>
        /* Account movement card. Independent of Bootstrap and Bootgrid wrappers. */
        .movement-card {
            --mc-primary: var(--yapita-theme-color, #4354e9);
            --mc-text: #172554;
            --mc-muted: #667085;
            --mc-border: #e5e9f2;
            --mc-surface: #fff;
            --mc-tone: #475569;
            --mc-tone-soft: #f1f5f9;
            --mc-icon-bg: #eef2ff;
            --mc-icon-color: #4354e9;

            box-sizing: border-box;
            display: grid;
            grid-template-columns: 44px minmax(0, 1fr) auto;
            align-items: start;
            gap: 12px;
            width: 100%;
            min-width: 0;
            margin: 0;
            padding: 14px;
            color: var(--mc-text);
            background: var(--mc-surface);
            border: 1px solid var(--mc-border);
            border-radius: 14px;
            font-family: inherit;
            line-height: 1.45;
            text-align: start;
        }

        .movement-card *,
        .movement-card *::before,
        .movement-card *::after {
            box-sizing: border-box;
        }

        .movement-card--in {
            --mc-tone: #08794e;
            --mc-tone-soft: #e8f8ef;
            --mc-icon-bg: #fff2cc;
            --mc-icon-color: #805000;
        }

        .movement-card--out {
            --mc-tone: #b42335;
            --mc-tone-soft: #fff0f2;
            --mc-icon-bg: #fff0f2;
            --mc-icon-color: #b42335;
        }

        .movement-card__icon {
            display: inline-grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            color: var(--mc-icon-color);
            background: var(--mc-icon-bg);
            font-size: 20px;
            line-height: 1;
        }

        .movement-card__body {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .movement-card__header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px 10px;
        }

        .movement-card__state {
            color: var(--mc-tone);
            font-size: 11px;
            font-weight: 700;
        }

        .movement-card__date {
            color: var(--mc-muted);
            font-size: 11px;
            font-weight: 400;
        }

        .movement-card__title {
            color: var(--mc-text);
            font-size: 14px;
            font-weight: 600;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .movement-card__meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 10px;
            min-width: 0;
        }

        .movement-card__source {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            min-width: 0;
            color: var(--mc-muted);
            font-size: 12px;
        }

        .movement-card .movement-card__entity {
            color: var(--mc-primary);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .movement-card a.movement-card__entity:hover {
            text-decoration: underline;
        }

        .movement-card a.movement-card__entity:focus-visible {
            outline: 2px solid var(--mc-primary);
            outline-offset: 3px;
            border-radius: 3px;
        }

        .movement-card__type {
            color: var(--mc-muted);
            font-size: 11px;
            font-weight: 400;
        }

        .movement-card__reward {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            min-width: 78px;
            max-width: 100%;
            min-height: 48px;
            padding: 9px 10px;
            color: var(--mc-tone);
            background: var(--mc-tone-soft);
            border-radius: 12px;
            font-variant-numeric: tabular-nums;
        }

        .movement-card__amount {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            color: inherit;
            font-size: 19px;
            font-weight: 700;
            line-height: 1.1;
            white-space: nowrap;
        }

        .movement-card__amount > i {
            font-size: 13px;
        }

        .movement-card__currency {
            color: inherit;
            font-size: 10px;
            line-height: 1.2;
            font-weight: 600;
        }

        .movement-card__expiration,
        .movement-card__code {
            font-size: 11px;
            color: var(--mc-muted);
            overflow-wrap: anywhere;
        }

        .movement-card__code {
            display: block;
            white-space: normal;
        }

        /* Compact phone layout. Amount remains visible; body uses full width. */
        @media (max-width: 575.98px) {
            .movement-card {
                grid-template-columns: 38px minmax(0, 1fr);
                gap: 8px 10px;
                padding: 12px;
            }

            .movement-card__icon {
                grid-column: 1;
                grid-row: 1;
                width: 38px;
                height: 38px;
                font-size: 17px;
                align-self: center;
            }

            .movement-card__reward {
                grid-column: 2;
                grid-row: 1;
                justify-self: end;
                align-self: center;
                flex-direction: row;
                gap: 6px;
                padding: 7px 9px;
                min-height: 34px;
                min-width: 0;
            }

            .movement-card__body {
                grid-column: 1 / -1;
                grid-row: 2;
            }

            .movement-card__amount {
                font-size: 16px;
            }

            .movement-card__title {
                font-size: 13px;
            }
        }

    </style>
    @include('cityBook.web.partials.businessPullkay.assets.css.grid-style',array())
    @include('partials.plugins.bootgrid.manager-grid-yapita',array())

@endsection

@section('data-content')
    @include(  'cityBook.web.partials.profile.actions.dashboards')
    <div id="app-management">
    <div class="profile-edit-container">


        <div class="profile-edit-header fl-wrap" style="margin-top:30px">
            <h4>  {{__('frontend.greeting.hi')}} , <span>{{$dataManagerPage['profileConfig']['data']['user']->name}}</span>
            </h4>
        </div>

        <div class="statistic-container fl-wrap">

            <div class="statistic-item-wrap">
                <div class="statistic-item gradient-bg fl-wrap">
                    <i class="fa fa fa fa-star-o"></i>
                    <span class="statistic-item-title">Saldo Disponible</span>
                    <div
                        class="statistic-item-numder">{{$dataManagerPage['profileConfig']['data']['user']['gaming']['bee']}}</div>
                    <h5>{{env('namePointsOne') }} </h5>
                </div>
            </div>


            @if(env('allowViewPointsTwo'))
                <div class="statistic-item-wrap ">
                    <div class="statistic-item gradient-bg fl-wrap">
                        <i class="fa fa fa-trophy"></i>
                        <div
                            class="statistic-item-numder">{{$dataManagerPage['profileConfig']['data']['user']['gaming']['queen']}}</div>
                        <h5>{{env('namePointsTwo') }}  </h5>


                    </div>
                </div>
            @endif
        </div>

        <div class="statistic-container fl-wrap">
            @if(env("allowMashisProcess"))
                <div class="statistic-item-wrap">
                    <div class="statistic-item gradient-bg fl-wrap">
                        <i class="fa fa-map-marker"></i>
                        <div class="statistic-item-numder">21</div>
                        <h5> {{__('frontend.account.dashboard.counters.total-listings')}}</h5>
                    </div>
                </div>
            @endif
            @if(env("allowMashisBusinessProcess"))
                <div class="statistic-item-wrap">
                    <div class="statistic-item gradient-bg fl-wrap">
                        <i class="fa fa fa-eye"></i>
                        <div class="statistic-item-numder">1054</div>
                        <h5>{{__('frontend.account.dashboard.counters.total-listings-views')}}</h5>
                    </div>
                </div>
            @endif
            @if(env("allowReviewsProcess"))
                <div class="statistic-item-wrap">
                    <div class="statistic-item gradient-bg fl-wrap">
                        <i class="fa fa-comments-o"></i>
                        <div class="statistic-item-numder">675</div>
                        <h5>{{__('frontend.account.dashboard.counters.total-reviews')}}</h5>
                    </div>
                </div>
            @endif
            @if(env("allowHearthProcess"))
                <div class="statistic-item-wrap">
                    <div class="statistic-item gradient-bg fl-wrap">
                        <i class="fa fa-heart-o"></i>
                        <div class="statistic-item-numder">154</div>
                        <h5>{{__('frontend.account.dashboard.counters.total-times-bookmarked')}}</h5>
                    </div>
                </div>
            @endif

        </div>

    </div>
    <div class="manager-grid">
        <grid-manager-component

            ref="refBusiness"
            :params="configDataBusiness"
            v-on:_actions-emit="_updateParentByChildren($event)"

        ></grid-manager-component>

    </div>
    </div>

@endsection


@section('data-js')
    @include( 'cityBook.web.partials.profile.assets.js.account-v2')

@endsection

@section('data-floating')


@endsection

@push('asides')


@endpush
@section('data-modal')

@endsection
