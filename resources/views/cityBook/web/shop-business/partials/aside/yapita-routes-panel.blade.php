
<!-- ==========================================
     YAPITA - CHASQUI ÑAN
     ROUTES BOTTOM SHEET
========================================== -->

<aside
    id="yapita-routes-panel"
    class="yapita-routes-panel"
    role="dialog"
    aria-modal="true"
    aria-labelledby="yapita-routes-panel-title"
    aria-hidden="true"
    hidden
>
    <!-- ======================================
         HEADER
    ====================================== -->
    <header class="yapita-routes-panel__header">

        <!-- Drag indicator (visual) -->
        <div
            class="yapita-routes-panel__handle"
            aria-hidden="true"
        ></div>

        <div class="yapita-routes-panel__header-content">

            <div class="yapita-routes-panel__heading">

                <div class="yapita-routes-panel__icon">
                    <i
                        class="bi bi-signpost-split"
                        aria-hidden="true"
                    ></i>
                </div>

                <div class="yapita-routes-panel__heading-text">

                    <h3
                        id="yapita-routes-panel-title"
                        class="yapita-routes-panel__title"
                    >
                        Chasqui Ñan
                    </h3>

                    <p
                        class="yapita-routes-panel__subtitle"
                        data-role="routes-total"
                        aria-live="polite"
                    >
                        Descubre rutas y lugares por explorar
                    </p>

                </div>
            </div>

            <!-- Close bottom sheet -->
            <button
                type="button"
                class="yapita-routes-panel__close"
                data-role="close-routes"
                aria-label="Cerrar rutas"
                title="Cerrar"
            >
                <i
                    class="bi bi-x-lg"
                    aria-hidden="true"
                ></i>
            </button>

        </div>
    </header>

    <!-- ======================================
         SCROLLABLE ROUTES
    ====================================== -->
    <div
        class="yapita-routes-panel__scroll"
        data-role="routes-scroll"
    >
        <!-- Routes are inserted here -->
        <div
            class="yapita-routes-panel__list"
            data-role="routes-list"
        ></div>

        <!-- Loading more results -->
        <div
            class="yapita-routes-panel__loading-more"
            data-role="routes-loading-more"
            role="status"
            hidden
        >
            <span
                class="spinner-border spinner-border-sm"
                aria-hidden="true"
            ></span>

            <span>Cargando más rutas...</span>
        </div>

        <!-- No routes found -->
        <div
            class="yapita-routes-panel__empty"
            data-role="routes-empty"
            hidden
        >
            <i
                class="bi bi-signpost-2"
                aria-hidden="true"
            ></i>

            <p>No encontramos rutas con estos filtros.</p>
        </div>

        <!-- Infinite scroll sentinel -->
        <div
            class="yapita-routes-panel__sentinel"
            data-role="routes-sentinel"
            aria-hidden="true"
        ></div>
    </div>

</aside>




<!-- ==========================================
     YAPITA - CHASQUI ÑAN
     FOOTER - EXPLORE ROUTES
========================================== -->

<div
    id="yapita-routes-footer"
    class="yapita-routes-footer"
    hidden
>
    <button
        type="button"
        class="yapita-routes-footer__button"
        data-role="open-routes"
        aria-controls="yapita-routes-panel"
        aria-expanded="false"
    >
        <i
            class="bi bi-signpost-split"
            aria-hidden="true"
        ></i>

        <span class="yapita-routes-footer__text">
            Explorar rutas
        </span>

        <span
            class="yapita-routes-footer__count"
            data-role="footer-routes-count"
        >
            0
        </span>

        <i
            class="bi bi-chevron-up"
            aria-hidden="true"
        ></i>
    </button>
</div>

<!-- ==========================================
     YAPITA - ROUTES BACKDROP
========================================== -->

<div
    id="yapita-routes-backdrop"
    class="yapita-routes-backdrop"
    hidden
></div>
