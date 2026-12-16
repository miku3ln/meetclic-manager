@include('partials.mangerVueCss')
@include('partials.plugins.resourcesCss',['bootgrid'=>true])
@include('partials.plugins.resourcesCss',['select2'=>true])
@include('cityBook.web.partials.businessPullkay.assets.css.grid-style',array())
@include('utils.dictionary.assets.css.config-grid-manager')
<link href="{{ URL::asset($resourcePathServer.'css/bootstrapManager.css') }}" rel="stylesheet"
      type="text/css">
<link href="{{ asset($resourcePathServer."plugins/bootgrid-2024/bootstrap.css") }}" rel="stylesheet"
      type="text/css">
<link href="{{ asset($resourcePathServer."plugins/bootgrid-2024/jquery.bootgrid.min.css") }}" rel="stylesheet"
      type="text/css">
@include('partials.plugins.resourcesCss',['toast'=>true])
@include('partials.plugins.resourcesCss',['croppie'=>true])
@include('partials.custom.rondin-manager.assets.css-manager')
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
>
<style>
    /* Bloquea interacción de una fila completa */
    .row-loading {
        position: relative;
        pointer-events: none; /* bloquea clicks/inputs */
        opacity: 0.6;
    }

    /* Overlay encima de la fila */
    .row-loading:after {
        content: "Consultando cédula...";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.75);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        z-index: 20;
    }

    /* Opcional: spinner simple */
    .row-loading:before {
        content: "";
        position: absolute;
        top: 50%;
        left: 18px;
        width: 16px;
        height: 16px;
        margin-top: -8px;
        border: 2px solid rgba(0,0,0,0.2);
        border-top-color: rgba(0,0,0,0.55);
        border-radius: 50%;
        animation: rowSpin 0.8s linear infinite;
        z-index: 21;
    }

    @keyframes rowSpin {
        to { transform: rotate(360deg); }
    }

    /* Wrapper fijo abajo-derecha */
    .embark-actions{
        position: fixed;
        right: 16px;
        bottom: 12%;
        z-index: 10101;

        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    /* Botón base */
    .embark-actions__btn{
        border: 0;
        outline: none;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(0,0,0,.18);
    }

    /* Botón enviar (rectangular) */
    .embark-actions__btn--send{
        height: 54px;
        padding: 0 18px;
        border-radius: 14px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        font-weight: 600;
        white-space: nowrap;

        /* colores (ajústalos a tu paleta) */
        background: #9E9E9E;
        color: #fff;

        margin-right: 12px; /* separación con el + */
    }

    /* Botón + (círculo) */
    .embark-actions__btn--add{
        width: 54px;
        height: 54px;
        border-radius: 50%;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        /* colores (ajústalos a tu paleta) */
        background: #4C4CFF;
        color: #fff;
    }

    .embark-actions__icon{
        font-size: 20px;
        line-height: 1;
    }

    .embark-actions__text{
        margin-left: 10px;
    }

    /* Responsive: en pantallas muy pequeñas acorta texto si necesitas */
    @media (max-width: 380px){
        .embark-actions__btn--send{
            padding: 0 12px;
        }
        .embark-actions__text{
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }


</style>
<style>
    .management {
        height: 450px;
        overflow-y: scroll;
        overflow-x: hidden;
    }

    .btn.btn-success {
        background-color: #445ef2;
        border-color: #445ef2;
    }

    span.data-value {

        color: #FACC39 !important;
        border-radius: 50%;
        font-size: 19px;

    }

    div#container-data canvas {
        width: 100% !important;
        height: 100% !important;
    }


    /*-----INFORMATION-----*/
    .map-information {
        height: 350px;
    }

    .modal-mask {
        position: fixed;
        z-index: 9998;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, .5);
        display: table;
        transition: opacity .3s ease;
    }

    .modal-wrapper {
        display: table-cell;
        vertical-align: middle;
    }

    .modal-container {
        width: 98%;
        margin: 0px auto;
        padding: 20px 30px;
        background-color: #fff;
        border-radius: 2px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .33);
        transition: all .3s ease;
        font-family: Helvetica, Arial, sans-serif;
    }

    .modal-header h3 {
        margin-top: 0;
        color: #42b983;
    }

    .modal-body {
        margin: 20px 0;
    }

    .modal-default-button {
        float: right;
    }

    /*
     * The following styles are auto-applied to elements with
     * transition="modal" when their visibility is toggled
     * by Vue.js.
     *
     * You can easily play with the modal transition by editing
     * these styles.
     */

    .modal-enter {
        opacity: 0;
    }

    .modal-leave-active {
        opacity: 0;
    }

    .modal-enter .modal-container,
    .modal-leave-active .modal-container {
        -webkit-transform: scale(1.1);
        transform: scale(1.1);
    }

    .not-view {
        display: none;
    }

    /*
    -------MANAGER-----*/
    label.label--schedule {
        width: 38%;
    }

    .remove--schedule-day {
        position: absolute;
        /* top: 66px; */
        right: 0px;
    }

    #btn-add-url_img {
        width: 100%;
        height: 49px;
        margin-top: 0px;
    }

    .content-box-image__preview {
        width: 100%;
        height: 170px;
    }


    #btn-add-url_src {
        width: 100%;
        height: 49px;
    }

    /*
    ------panorama------*/
    #btn-add-url_panorama {
        width: 100%;
        height: 49px;
    }

    /*
    ----s2--*/


    .d-center {
        display: flex;
        align-items: center;
    }

    .selected img {
        width: auto;
        margin-right: 0.5rem;
    }

    .v-select .dropdown li {
        border-bottom: 1px solid rgba(112, 128, 144, 0.1);
    }

    .v-select .dropdown li:last-child {
        border-bottom: none;
    }

    .v-select .dropdown li a {
        padding: 10px 20px;
        width: 100%;
        font-size: 1.25em;
        color: #3c3c3c;
    }

    .v-select .dropdown-menu .active > a {
        color: #fff;
    }

    /*
    ---panorama--*/
    img.content-description__image {
        width: 150px;
        height: auto;
    }

    .content-description__title {
        color: #5867dd;
        font-weight: 600;
    }

    /*
    ----Loding---*/
    .manager-add-guests {

        overflow-y: scroll;
        margin-top: 2%;
    }

    .btn--delete {
        color: #fff;
        background-color: #f4516c;
        border-color: #f4516c;
        padding: 6px 4px !important;
    }
    .btn.btn--delete i{
        padding-left: 3px!important;
        padding-right: 3px !important;
    }
    .title-information {
        color: #716aca;
        text-align: center;
        font-style: italic;
        font-weight: 700;
        padding-top: 2%;
        padding-bottom: 2%;
        text-decoration: underline;
    }

    .map-guests {
        height: 350px;
    }

    .floating-panel-manager {
        position: absolute;
        top: 10px;
        left: 25%;
        z-index: 5;
        background-color: #fff;
        padding: 5px;
        border: 1px solid #999;
        text-align: center;
        font-family: 'Roboto', 'sans-serif';
        line-height: 30px;
        padding-left: 10px;
    }

    .fade.alert {
        z-index: 150000 !important;
    }

    .alert-error {
        background-color: #f2dede;
        border-color: #ebccd1;
        color: #a94442;
    }


    .toggle {
        position: relative;
    }

    .toggle *, .toggle *:before, .toggle *:after {
        box-sizing: border-box;
    }

    .toggle input[type="checkbox"] {
        opacity: 0;
        position: absolute;
        top: 0;
        left: 0;
    }

    .toggle input[type="checkbox"][disabled] ~ label {
        pointer-events: none;
    }

    .toggle input[type="checkbox"][disabled] ~ label .toggle__switch {
        opacity: 0.4;
    }

    .toggle label {
        position: relative;
    }

    .toggle label .toggle__switch {
        position: relative;
        display: inline-block;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.1);
    }

    .toggle label .toggle__switch:after {
        content: "";
        position: absolute;
        display: inline-block;
        height: 2.125rem;
        width: 2.125rem;
        z-index: 5;
        background: white;
        transform: translate3d(0, 0, 0);
    }

    .toggle input[type="checkbox"][disabled] ~ label {
        color: rgba(187, 187, 187, 0.5);
    }

    .toggle input[type="checkbox"]:focus ~ label .toggle__switch, .toggle input[type="checkbox"]:hover ~ label .toggle__switch {
        background-color: #bbb;
    }

    .toggle input[type="checkbox"]:checked ~ label .toggle__switch {
        background-color: #51c28f;
    }

    .toggle input[type="checkbox"]:checked:focus ~ label .toggle__switch, .toggle input[type="checkbox"]:checked:hover ~ label .toggle__switch {
        background-color: #41B883;
    }

    .toggle label .toggle__switch {
        transition: background-color 0.3s cubic-bezier(0, 1, 0.5, 1);
        background: #c8c8c8;
    }

    .toggle label .toggle__switch:after {
        transition: transform 0.3s cubic-bezier(0, 1, 0.5, 1);
    }

    .toggle input[type="checkbox"]:focus ~ label .toggle__switch:after, .toggle input[type="checkbox"]:hover ~ label .toggle__switch:after {
        box-shadow: 0 3px 3px rgba(0, 0, 0, 0.3);
    }

    .toggle input[type="checkbox"]:checked ~ label .toggle__switch:after {
        transform: translate3d(36px, 0, 0);
    }

    .toggle__switch .toggle input[type="checkbox"]:checked:focus ~ label:after, .toggle__switch .toggle input[type="checkbox"]:checked:hover ~ label:after {
        box-shadow: 0 3px 3px rgba(0, 0, 0, 0.3);
    }

    .toggle label {
        position: relative;
        margin-bottom: 1rem;
    }

    .toggle label .toggle__switch {
        height: 24px;
        width: 60px;
        border-radius: 100px;
    }

    .toggle label .toggle__switch:after {
        content: "";
        top: 3px;
        left: 3px;
        border-radius: 50px;
        width: 18px;
        height: 18px;
        z-index: 5;
    }

    .toggle label .toggle__switch:hover:after {
        box-shadow: 0 3px 3px rgba(0, 0, 0, 0.3);
    }

    /* Tablets (768–1024px) */
    @media (min-width: 768px) and (max-width: 1024px) {
        .col-auto {
            width: 100%;
        }
        footer.main-footer.dark-footer{
            z-index: 0;
        }
        img.mc-ticket-card-view__logo-img {
            width: 85px;
            height: 85px;
        }
        .container {
            max-width: 100% !important;
            padding-right: 0px!important;
            padding-left: 0px!important;
        }
        .mc-ticket-card-view__logo-col{
            padding-bottom: 14%;
        }
        a.to-top.to-top--bee {

            display: none !important;
        }
        .embark-actions{
            bottom: 5%!important;
        }
        label.form__label {
            color: #225278;
            font-size: 18px;
        }
        span.content-description__value {
            font-size: 18px;
        }
        td {
            font-size: 13px;
        }
        th {
            font-size: 18px;
        }
        .div-manager-process{
            position: absolute;
            right: 0;
            margin-top: -43px;

        }
    }

    @media (max-width: 767px) {
        /* SOLO teléfonos */
        .mc-ticket-card-view__logo-col {
            padding-bottom: 57px;
        }


        .col-auto {
            width: 100%;
        }
        footer.main-footer.dark-footer{
            z-index: 0;
        }
        img.mc-ticket-card-view__logo-img {
            width: 85px;
            height: 85px;
        }
        .container {
            max-width: 100% !important;
            padding-right: 0px!important;
            padding-left: 0px!important;
        }
        .mc-ticket-card-view__logo-col{
            padding-bottom: 14%;
        }
        a.to-top.to-top--bee {

            display: none !important;
        }
        .embark-actions{
            bottom: 5%!important;
        }
        label.form__label {
            color: #225278;
            font-size: 18px;
        }
        span.content-description__value {
            font-size: 18px;
        }
        td {
            font-size: 13px;
        }
        th {
            font-size: 18px;
        }
        .div-manager-process{
            position: absolute;
            right: 0;
            margin-top: -43px;

        }
    }
    @media (min-width: 321px) and (max-width: 480px) {
        /* SOLO 321 a 480 */
        .mc-ticket-card-view__logo-col {
            padding-bottom: 57px;
        }
        .col-auto {
            width: 100%;
        }
        footer.main-footer.dark-footer{
            z-index: 0;
        }
        img.mc-ticket-card-view__logo-img {
            width: 85px;
            height: 85px;
        }
        .container {
            max-width: 100% !important;
            padding-right: 0px!important;
            padding-left: 0px!important;
        }
        .mc-ticket-card-view__logo-col{
            padding-bottom: 14%;
        }
        a.to-top.to-top--bee {

            display: none !important;
        }
        .embark-actions{
            bottom: 5%!important;
        }
        label.form__label {
            color: #225278;
            font-size: 18px;
        }
        span.content-description__value {
            font-size: 18px;
        }
        td {
            font-size: 13px;
        }
        th {
            font-size: 18px;
        }
        .div-manager-process{
            position: absolute;
            right: 0;
            margin-top: -43px;

        }
    }
    @media (max-width: 320px) {
        /* SOLO <= 320 */
        .mc-ticket-card-view__logo-col {
            padding-bottom: 57px;
        }
        .col-auto {
            width: 100%;
        }
        footer.main-footer.dark-footer{
            z-index: 0;
        }
        img.mc-ticket-card-view__logo-img {
            width: 85px;
            height: 85px;
        }
        .container {
            max-width: 100% !important;
            padding-right: 0px!important;
            padding-left: 0px!important;
        }
        .mc-ticket-card-view__logo-col{
            padding-bottom: 14%;
        }
        a.to-top.to-top--bee {

            display: none !important;
        }
        .embark-actions{
            bottom: 5%!important;
        }
        label.form__label {
            color: #225278;
            font-size: 18px;
        }
        span.content-description__value {
            font-size: 18px;
        }
        td {
            font-size: 13px;
        }
        th {
            font-size: 18px;
        }
        .div-manager-process{
            position: absolute;
            right: 0;
            margin-top: -43px;

        }
    }

    @media (min-width: 1025px) {
        /* SOLO desktop */
    }
    .content-form {
        margin-top: 3%;
    }

    /*
    ----MANAGER BUTTONS--*/

    .content-badge-information-type-guest {
        font-size: 20px;
        margin-top: 2%;
        margin-bottom: 3%;
        padding-bottom: 2%;
        padding-top: 2%;
        border-bottom: 2px solid #445ef2;
    }

    .content-description {
        padding-top: 1%;
        padding-bottom: 1%;
    }

    .content-manager-grid {
        margin-top: 4%;
    }

    button#btn-manager {
        margin-top: 28px;
    }

    .content-row-manager-reports {
        z-index: 15;
        position: fixed;
        display: inline-block;
        top: 7%;
    }

    .loading-results-data {
        text-align: center;
        position: absolute;
        color: #fff;
        z-index: 9;
        background: #5c4084;
        padding: 8px 18px;
        border-radius: 5px;
        left: calc(50% - 45px);
        top: calc(50% - 18px);
    }

    .container-infinite {
        padding: 40px 80px 15px 80px;
        background-color: #fff;
        border-radius: 8px;

    }

    .list-group {
        overflow: auto;
        height: 50vh;
        border: 2px solid #dce4ec;
        border-radius: 5px;
    }


    .content-description__value.free {
        background: #0b8b0f;
        text-align: center;
        color: #fff !important;

    }

    .content-description__value.occupied {
        background: #c11111;
        text-align: center;
        color: #fff !important;

    }

    .content-description__value.cleaning {
        background: #f15f11;
        text-align: center;
        color: #fff !important;

    }

    .btn--xs {
        cursor: pointer;
        padding: 0.5%;
        font-size: 19px;
    }

    .content-row-manager-buttons {
        text-align: right;
        width: auto;
    }
    a#manager-contact-whatsapp-main {
        display: none !important;
    }



    .form-group--error .form-control {
        border-color: #dc3545;
        background-color: #fff5f5;
    }
    .form-group--success .form-control {
        border-color: #43AC6A;
        background-color: #fff5f5;
    }



    .mc-ticket-card-view{
        width: 100%;
    }
    img.mc-ticket-card-view__logo-img {
        width: 110px;
        height: 110px;
    }

    .mc-ticket-card-view {
        background: #fff;
        display: inline-block;
        width: 100%;

    }

    .mc-ticket-card-view__inner {
        border: 1px solid #445ef2;
        padding-bottom: 5%;
        padding-top: 2%;
    }

    .mc-ticket-card-view__header {
        margin-bottom: 8px;
    }

    .mc-ticket-card-view__logo {
        width: 56px;
        height: 56px;
    }

    .mc-ticket-card-view__logo-img {
        width: 56px;
        height: 56px;
        display: block;
        object-fit: contain;
    }

    .mc-ticket-card-view__title-wrap {
        padding-left: 6px;
    }

    .mc-ticket-card-view__maritime-name {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin: 0 0 6px 0;
        line-height: 1.2;
    }

    .mc-ticket-card-view__meta {
        margin-top: 4px;
    }


    /* ITEM = UNA SOLA LÍNEA (label + value) */
    .mc-ticket-card-view__item {
        text-align: left;
        font-size: 12px;
        line-height: 1.35;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    span.mc-ticket-card-view__item-label {
        font-weight: bold;
    }
    .bootgrid-header{
        display: block !important;
    }

</style>




<style id="grid-row-card">
    /* ==========================================
   COMPONENT: RONDIN SCORE CARD
   ========================================== */

    .rondin-score-card {

        --rsc-primary: #795b40;
        --rsc-primary-hover: #63482f;
        --rsc-text: #38261d;
        --rsc-muted: #796b5e;
        --rsc-border: #ded5c9;
        --rsc-surface: #ffffff;
        --rsc-surface-soft: #f8f5ef;
        --rsc-radius: 14px;

        display: flex;
        flex-direction: column;

        width: 100%;
        min-width: 0;

        padding: 16px;

        background: var(--rsc-surface);
        border: 1px solid var(--rsc-border);
        border-radius: var(--rsc-radius);

        color: var(--rsc-text);

        text-align: left;
        white-space: normal;

        box-sizing: border-box;

        transition:
            box-shadow .2s ease,
            border-color .2s ease;

    }

    .rondin-score-card:hover {

        border-color: #bca68d;

        box-shadow: 0 5px 18px rgba(56, 38, 29, .08);

    }

    /* ==========================================
       COMPONENT: HEADER
       ========================================== */

    .rondin-score-card__header {

        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;

        gap: 8px;

        margin-bottom: 12px;

    }

    .rondin-score-card__reference {

        color: var(--rsc-muted);

        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;

    }

    .rondin-score-card__indicators {

        display: flex;
        align-items: center;
        flex-wrap: wrap;

        gap: 8px;

    }

    /* ==========================================
       COMPONENT: STATUS BADGE
       ========================================== */

    .rondin-score-card__badge {

        display: inline-flex;
        align-items: center;

        gap: 5px;

        padding: 5px 9px;

        border-radius: 20px;

        font-size: 11px;
        font-weight: 600;

    }

    .rondin-score-card__badge--draft {

        background: #fff3d7;
        color: #916b19;

    }

    .rondin-score-card__badge--published {

        background: #e5f3e9;
        color: #287747;

    }

    .rondin-score-card__badge--inactive {

        background: #eeeeee;
        color: #666666;

    }

    /* ==========================================
       COMPONENT: VISIBILITY
       ========================================== */

    .rondin-score-card__visibility {

        display: inline-flex;
        align-items: center;

        gap: 4px;

        font-size: 11px;

        color: var(--rsc-muted);

    }

    /* ==========================================
       COMPONENT: COVER
       ========================================== */

    .rondin-score-card__cover {

        width: 100%;
        height: 140px;

        border-radius: 10px;

        overflow: hidden;

        background: var(--rsc-surface-soft);

    }

    .rondin-score-card__cover img {

        display: block;

        width: 100%;
        height: 100%;

        object-fit: cover;

    }

    /* ==========================================
       COMPONENT: INSTRUMENT PREVIEW
       ========================================== */

    .rondin-score-card__instrument {

        display: flex;
        align-items: center;
        justify-content: center;

        min-height: 115px;

        padding: 16px;

        background: #f4eee4;

        border-radius: 10px;

    }

    .rondin-score-card__instrument-body {

        width: 100%;
        max-width: 460px;

        padding: 5px;

        background: #795b40;

        border: 1px solid #63482f;
        border-radius: 12px;

        box-shadow: 0 4px 6px rgba(56, 38, 29, .15);

    }

    .rondin-score-card__instrument-header {

        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        min-height: 42px;

        padding: 5px 35px;

        background: linear-gradient(
            180deg,
            #ead9bd,
            #cbb18d
        );

        border-radius: 7px 7px 2px 2px;

    }

    .rondin-score-card__instrument-tuning {

        position: absolute;

        left: 8px;
        top: 50%;

        transform: translateY(-50%);

        font-size: 15px;
        font-weight: 800;

        color: #59412b;

    }

    .rondin-score-card__instrument-brand {

        color: #59412b;

        font-size: 11px;
        font-weight: 800;

        text-align: center;

        letter-spacing: 1px;

    }

    .rondin-score-card__instrument-logo {

        display: block;

        max-width: 70%;
        max-height: 35px;

        object-fit: contain;

    }

    .rondin-score-card__instrument-grid {

        display: grid;

        grid-template-columns:
        repeat(var(--instrument-cells, 24), minmax(0, 1fr));

        gap: 1px;

        padding-top: 3px;

    }

    .rondin-score-card__instrument-cell {

        display: grid;

        grid-template-rows: repeat(2, 1fr);

        gap: 1px;

        min-width: 0;

    }

    .rondin-score-card__instrument-cell span {

        display: block;

        height: 12px;

        background: #f8f2e7;

        border: 1px solid #c9b69c;

        border-radius: 1px;

    }

    .rondin-score-card__instrument-cell--group:not(:first-child) {

        border-left: 1px solid #38261d;

    }

    /* ==========================================
       COMPONENT: BODY
       ========================================== */

    .rondin-score-card__body {

        display: flex;
        flex-direction: column;

        gap: 6px;

        padding-top: 14px;

    }

    .rondin-score-card__title {

        margin: 0;

        font-size: 21px;
        font-weight: 700;
        line-height: 1.3;

        color: var(--rsc-text);

        overflow-wrap: anywhere;

    }

    .rondin-score-card__author {

        display: flex;
        align-items: center;

        gap: 6px;

        font-size: 13px;

        color: var(--rsc-muted);

    }

    .rondin-score-card__instrument-name {

        font-size: 12px;

        color: var(--rsc-muted);

    }

    .rondin-score-card__description {

        display: -webkit-box;

        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;

        overflow: hidden;
        overflow-wrap: anywhere;

        margin: 4px 0;

        font-size: 13px;
        line-height: 1.5;

        color: var(--rsc-muted);

    }

    /* ==========================================
       COMPONENT: METRICS
       ========================================== */

    .rondin-score-card__metrics {

        display: grid;

        grid-template-columns:
        repeat(4, minmax(0, 1fr));

        gap: 8px;

        margin-top: 10px;

    }

    .rondin-score-card__metric {

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        gap: 3px;

        min-width: 0;

        padding: 10px 4px;

        background: var(--rsc-surface-soft);

        border: 1px solid #eee7dc;
        border-radius: 9px;

    }

    .rondin-score-card__metric > i {

        color: var(--rsc-primary);

        font-size: 16px;

    }

    .rondin-score-card__metric-value {

        font-size: 19px;
        font-weight: 700;

        line-height: 1.2;

        color: var(--rsc-text);

    }

    .rondin-score-card__metric-label {

        font-size: 10px;

        color: var(--rsc-muted);

        text-align: center;

    }

    /* ==========================================
       COMPONENT: METADATA
       ========================================== */

    .rondin-score-card__metadata {

        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;

        gap: 8px;

        padding: 13px 0;

        color: var(--rsc-muted);

        font-size: 11px;

    }

    .rondin-score-card__metadata > span {

        display: inline-flex;
        align-items: center;

        gap: 5px;

    }

    /* ==========================================
       COMPONENT: FOOTER
       ========================================== */

    .rondin-score-card__footer {

        margin-top: auto;

        padding-top: 12px;

        border-top: 1px solid var(--rsc-border);

    }

    /* ==========================================
       COMPONENT: ACTIONS
       ========================================== */

    .rondin-score-card__actions {

        display: grid;

        grid-template-columns:
        minmax(0, 1fr)
        minmax(0, 1fr)
        40px;

        gap: 8px;

    }

    .rondin-score-card__button {

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 6px;

        min-height: 40px;

        padding: 7px 10px;

        border-radius: 8px;

        font-size: 12px;
        font-weight: 600;

    }

    .rondin-score-card__button > i {

        font-size: 15px;

    }

    .rondin-score-card__button--view {

        border: 1px solid var(--rsc-border);

        background: #ffffff;

        color: var(--rsc-primary) !important;

    }

    .rondin-score-card__button--view:hover {

        background: var(--rsc-surface-soft);

        color: var(--rsc-primary);

        border-color: var(--rsc-primary);

    }

    .rondin-score-card__button--edit {

        background: var(--rsc-primary);

        border: 1px solid var(--rsc-primary);

        color: #ffffff;

    }

    .rondin-score-card__button--edit:hover {

        background: var(--rsc-primary-hover);

        border-color: var(--rsc-primary-hover);

        color: #ffffff;

    }

    .rondin-score-card__button--menu {

        width: 100%;

        border: 1px solid var(--rsc-border);

        color: var(--rsc-primary) !important;

    }

    .rondin-score-card .dropdown-menu {

        min-width: 190px;

        padding: 5px;

        border: 1px solid var(--rsc-border);

        border-radius: 9px;

        box-shadow: 0 5px 20px rgba(0, 0, 0, .1);

    }

    .rondin-score-card .dropdown-item {

        display: flex;
        align-items: center;

        gap: 9px;

        padding: 9px 10px;

        border-radius: 5px;

        font-size: 13px;

    }

    /* ==========================================
       RESPONSIVE: TABLET
       ========================================== */

    @media (max-width: 991.98px) {

        .rondin-score-card {

            padding: 14px;

        }

        .rondin-score-card__title {

            font-size: 19px;

        }

        .rondin-score-card__metrics {

            gap: 6px;

        }

    }

    /* ==========================================
       RESPONSIVE: MOBILE
       ========================================== */

    @media (max-width: 575.98px) {

        .rondin-score-card {

            padding: 12px;

            border-radius: 12px;

        }

        .rondin-score-card__title {

            font-size: 18px;

        }

        .rondin-score-card__visibility > span {

            display: none;

        }

        .rondin-score-card__instrument {

            padding: 10px;

            min-height: 100px;

        }

        .rondin-score-card__metric {

            padding: 8px 2px;

        }

        .rondin-score-card__metric-value {

            font-size: 17px;

        }

        .rondin-score-card__metric-label {

            font-size: 9px;

        }

        .rondin-score-card__actions {

            grid-template-columns:
            minmax(0, 1fr)
            minmax(0, 1fr)
            44px;

            gap: 6px;

        }

        .rondin-score-card__button {

            min-height: 44px;

            padding: 6px;

            font-size: 11px;

        }

    }
    .rondin-score-card__button--view span {
        color: #795b40;
    }
</style>
