<aside id="yapita-route-detail-aside"
       class="yrda"
       role="dialog"
       aria-label="Explorar ruta turística"
       aria-hidden="true"
       hidden>

    <!-- HEADER -->

    <header class="yrda__header">

        <div class="yrda__heading">

            <span class="yrda__eyebrow">
                CHASQUI ÑAN · YAPITA
            </span>

            <h3 data-role="route-name"></h3>

        </div>

        <button type="button"
                class="yrda__icon-button"
                data-role="close"
                aria-label="Cerrar ruta">

            <i class="bi bi-x-lg"></i>

        </button>

    </header>

    <!-- LOADING -->

    <div class="yrda__state"
         data-role="loading"
         hidden>

        <div class="yrda__spinner"></div>

        <strong>Preparando tu recorrido</strong>

        <small>
            Descubre los lugares y experiencias
            que te esperan.
        </small>

    </div>

    <!-- ERROR -->

    <div class="yrda__state"
         data-role="error"
         hidden>

        <i class="bi bi-exclamation-circle"></i>

        <strong data-role="error-message"></strong>

        <button type="button"
                class="yrda__button"
                data-role="retry">

            Intentar nuevamente

        </button>

    </div>

    <!-- TABS -->

    <nav class="yrda__tabs"
         data-role="tabs"
         hidden>

        <button type="button"
                class="yrda__tab is-active"
                data-role="tab"
                data-tab="overview">

            <i class="bi bi-compass"></i>
            <span>La ruta</span>

        </button>

        <button type="button"
                class="yrda__tab"
                data-role="tab"
                data-tab="map">

            <i class="bi bi-map"></i>
            <span>Recorrido</span>

        </button>

        <button type="button"
                class="yrda__tab"
                data-role="tab"
                data-tab="totems">

            <i class="bi bi-signpost-split"></i>
            <span>Tótems</span>

        </button>

    </nav>

    <!-- SCROLLABLE CONTENT -->

    <div class="yrda__body"
         data-role="body"
         hidden>

        <!-- ==================================
             TAB 1: ROUTE INFORMATION
        =================================== -->

        <section class="yrda__panel"
                 data-panel="overview">

            <div class="yrda__intro">

                <span class="yrda__eyebrow">
                    DESCUBRE NUESTRO TERRITORIO
                </span>

                <h3>Una ruta por descubrir</h3>

                <p data-role="route-description"></p>

            </div>
            <!-- ==========================================
                 TOURIST GUIDES
            =========================================== -->

            <section class="yrda__section yrda__guides"
                     data-role="guides-section"
                     hidden>

                <h4>
                    <i class="bi bi-people"></i>
                    Guías recomendados
                </h4>

                <p class="yrda__help">
                    Conoce a los guías que pueden orientarte
                    sobre este recorrido.
                </p>

                <div class="yrda__guides-list"
                     data-role="guides">
                </div>

            </section>
            <!-- STATISTICS -->

            <div class="yrda__stats">

                <div class="yrda__stat">

                    <i class="bi bi-geo-alt"></i>

                    <strong data-role="total-points">
                        0
                    </strong>

                    <small>Puntos de interés</small>

                </div>

                <div class="yrda__stat">

                    <i class="bi bi-compass"></i>

                    <strong data-role="total-activities">
                        0
                    </strong>

                    <small>Actividades</small>

                </div>

                <div class="yrda__stat">

                    <i class="bi bi-signpost-split"></i>

                    <strong data-role="total-categories">
                        0
                    </strong>

                    <small>Clasificaciones</small>

                </div>

            </div>

            <!-- ACTIVITIES -->

            <section class="yrda__section"
                     data-role="activities-section"
                     hidden>

                <h4>
                    <i class="bi bi-compass"></i>
                    ¿Qué puedes hacer?
                </h4>

                <p class="yrda__help">
                    Experiencias que puedes disfrutar
                    durante tu visita.
                </p>

                <div class="yrda__activities"
                     data-role="activities">
                </div>

            </section>

            <!-- CLASSIFICATIONS -->

            <section class="yrda__section"
                     data-role="categories-section"
                     hidden>

                <h4>
                    <i class="bi bi-signpost-split"></i>
                    ¿Qué encontrarás en la ruta?
                </h4>

                <p class="yrda__help">
                    Descubre los lugares, historias
                    y conocimientos de cada parada.
                </p>

                <div class="yrda__categories"
                     data-role="categories">
                </div>

            </section>

            <!-- START EXPLORING -->

            <button type="button"
                    class="yrda__button yrda__button--primary"
                    data-role="go-map">

                <i class="bi bi-map"></i>

                Explorar el recorrido

                <i class="bi bi-arrow-right"></i>

            </button>

        </section>

        <!-- ==================================
             TAB 2: MAP AND POINT DETAILS
        =================================== -->

        <section class="yrda__panel yrda__panel--map"
                 data-panel="map"
                 hidden>

            <div class="yrda__map-heading">

                <strong>Explora cada parada</strong>

                <small>
                    Selecciona un marcador o utiliza
                    los controles del recorrido.
                </small>

            </div>

            <div class="yrda__map-wrapper">

                <!-- MAPA LEAFLET -->

                <div id="yrda-map"
                     class="yrda__map">
                </div>

                <!-- MOSTRAR RUTA COMPLETA -->

                <button type="button"
                        class="yrda__map-reset"
                        data-role="fit-map"
                        aria-label="Mostrar ruta completa">

                    <i class="bi bi-arrows-fullscreen"></i>

                </button>

                <!-- PAGINACIÓN FLOTANTE DE MARCADORES -->

                <nav class="yrda__navigation"
                     data-role="navigation"
                     aria-label="Navegación entre paradas"
                     hidden>

                    <!-- CONTADOR -->

                    <div class="yrda__counter">

                        <strong data-role="counter"
                                aria-live="polite">
                        </strong>

                    </div>

                    <!-- CONTROLES DE PAGINACIÓN -->

                    <div class="yrda__navigation-controls">

                        <!-- ANTERIOR -->

                        <button type="button"
                                class="yrda__icon-button"
                                data-role="previous"
                                aria-label="Parada anterior">

                            <i class="bi bi-chevron-left"></i>

                        </button>

                        <!-- NÚMEROS DINÁMICOS -->

                        <div class="yrda__points"
                             data-role="points">
                        </div>

                        <!-- SIGUIENTE -->

                        <button type="button"
                                class="yrda__icon-button"
                                data-role="next"
                                aria-label="Siguiente parada">

                            <i class="bi bi-chevron-right"></i>

                        </button>

                    </div>

                </nav>

            </div>

            <!-- POINT NAVIGATION -->

            <!-- POINT DETAILS -->

            <article class="yrda__detail"
                     data-role="point-detail"
                     hidden>

                <div class="yrda__point-header">

                    <div class="yrda__media"
                         data-role="media"
                         hidden>

                        <img data-role="point-image"
                             alt="">

                    </div>

                    <div class="yrda__point-heading">

                        <span class="yrda__eyebrow"
                              data-role="point-position">
                        </span>

                        <div class="yrda__classification"
                             data-role="classification">

                            <strong data-role="category"></strong>

                            <span data-role="subcategory"></span>

                        </div>

                        <h3 data-role="point-name"></h3>

                        <span class="yrda__subtitle"
                              data-role="point-subtitle"
                              hidden>
                        </span>

                    </div>

                </div>
                <!-- ==========================================
                     EXPERIENCIA 3D / REALIDAD AUMENTADA
                =========================================== -->

                <button
                    type="button"
                    class="yrda__button yrda__button--ar view-data-render"
                    data-role="view-ar"
                    hidden>

                    <i class="bi bi-box yrda__ar-icon"></i>

                    <span class="yrda__ar-content">

        <strong>Ver en AR</strong>

        <small>Descubre este lugar en 3D</small>

    </span>

                    <i class="bi bi-chevron-right"></i>

                </button>
                <div class="yrda__point-story"
                     data-role="description-section">

                    <h4>
                        <i class="bi bi-book"></i>
                        Conoce este lugar
                    </h4>

                    <p class="yrda__description"
                       data-role="point-description">
                    </p>

                </div>

                <a class="yrda__button yrda__button--primary"
                   data-role="directions"
                   target="_blank"
                   rel="noopener noreferrer"
                   hidden>

                    <i class="bi bi-cursor"></i>
                    Cómo llegar a esta parada

                </a>

                <button type="button"
                        class="yrda__button"
                        data-role="go-totems">

                    <i class="bi bi-list-ul"></i>
                    Ver todas las paradas

                </button>

            </article>

        </section>

        <!-- ==================================
             TAB 3: TOTEM DIRECTORY
        =================================== -->

        <section class="yrda__panel"
                 data-panel="totems"
                 hidden>

            <div class="yrda__intro">

                <h3>Descubre los tótems</h3>

                <p>
                    Cada parada tiene una historia.
                    Selecciona un lugar para conocer
                    su información y ubicación.
                </p>

            </div>

            <div class="yrda__filters"
                 data-role="totem-filters">
            </div>

            <small class="yrda__results"
                   data-role="totem-results">
            </small>

            <div class="yrda__totems"
                 data-role="totems-list">
            </div>

        </section>

    </div>

    <!-- FIXED FOOTER -->

    <footer class="yrda__footer"
            data-role="footer"
            hidden>

        <button type="button"
                class="yrda__share"
                data-role="share">

            <i class="bi bi-share"></i>

            <div>

                <strong>Comparte esta experiencia</strong>

                <small>
                    Invita a descubrir nuestro territorio.
                </small>

            </div>

            <i class="bi bi-chevron-right"></i>

        </button>

        <small class="yrda__feedback"
               data-role="share-feedback"
               aria-live="polite">
        </small>

    </footer>

</aside>
