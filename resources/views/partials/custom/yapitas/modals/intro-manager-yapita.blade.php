
<!-- ==========================================
     YAPITA - DISCOVERY WELCOME MODAL
========================================== -->

<div
    class="modal fade yapita-discovery-modal"
    id="yapita-discovery-modal"
    tabindex="-1"
    aria-labelledby="yapita-discovery-modal-title"
    aria-describedby="yapita-discovery-modal-description"
    aria-hidden="true"
    data-bs-backdrop="static"
    data-bs-keyboard="true"
>
    <div
        class="modal-dialog modal-dialog-centered yapita-discovery-modal__dialog"
    >
        <div
            class="modal-content yapita-discovery-modal__content"
        >

            <!-- ==================================
                 FLOATING OFFICIAL LOGO
            ================================== -->

            <div class="yapita-discovery-modal__logo">

                <img
                    src="{{ asset('public/uploads/frontend/templateBySource/1750454099_logo-one.png') }}"
                    class="yapita-discovery-modal__logo-image"
                    alt="Yapita"
                >

            </div>

            <!-- ==================================
                 INTERNAL SCROLLABLE PANEL
            ================================== -->

            <div class="yapita-discovery-modal__panel">

                <!-- ==================================
                     HERO IMAGE
                ================================== -->

                <div class="yapita-discovery-modal__hero">

                    <img
                        src="{{ asset('public/images/yapita/yapita-modal-otavalo-hero.png') }}"
                        class="yapita-discovery-modal__hero-image"
                        alt="Comercios, artesanías y experiencias de Otavalo"
                    >

                    <!-- CLOSE BUTTON -->
                    <button
                        type="button"
                        class="yapita-discovery-modal__close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    >
                        <i
                            class="bi bi-x-lg"
                            aria-hidden="true"
                        ></i>
                    </button>

                </div>

                <!-- ==================================
                     BODY
                ================================== -->

                <div class="yapita-discovery-modal__body">

                    <!-- TITLE -->
                    <h2
                        class="yapita-discovery-modal__title"
                        id="yapita-discovery-modal-title"
                    >
                        Descubre negocios y gana

                        <span class="yapita-discovery-modal__highlight">
                            Yapitas
                        </span>

                        mientras exploras Otavalo.
                    </h2>

                    <!-- DESCRIPTION -->
                    <p
                        class="yapita-discovery-modal__description"
                        id="yapita-discovery-modal-description"
                    >
                        Explora lugares, sabores y compras.
                        Descubre lo que ofrece cada negocio
                        y participa por recompensas.
                    </p>

                    <!-- ==================================
                         DISCOVERY STEPS
                    ================================== -->

                    <div class="yapita-discovery-modal__steps">

                        <!-- STEP 1 -->
                        <div class="yapita-discovery-modal__step">

                            <div
                                class="yapita-discovery-modal__step-icon yapita-discovery-modal__step-icon--explore"
                            >
                                <i
                                    class="bi bi-geo-alt"
                                    aria-hidden="true"
                                ></i>
                            </div>

                            <span class="yapita-discovery-modal__step-label">
                                Explora
                            </span>

                        </div>

                        <!-- STEP 2 -->
                        <div class="yapita-discovery-modal__step">

                            <div
                                class="yapita-discovery-modal__step-icon yapita-discovery-modal__step-icon--discover"
                            >
                                <i
                                    class="bi bi-shop"
                                    aria-hidden="true"
                                ></i>
                            </div>

                            <span class="yapita-discovery-modal__step-label">
                                Descubre
                            </span>

                        </div>

                        <!-- STEP 3 -->
                        <div class="yapita-discovery-modal__step">

                            <div
                                class="yapita-discovery-modal__step-icon yapita-discovery-modal__step-icon--reward"
                            >
                                <i
                                    class="bi bi-gift"
                                    aria-hidden="true"
                                ></i>
                            </div>

                            <span class="yapita-discovery-modal__step-label">
                                Gana Yapitas
                            </span>

                        </div>

                    </div>

                    <!-- ==================================
                         CALL TO ACTION
                    ================================== -->

                    <div class="yapita-discovery-modal__actions">

                        <!-- EXPLORE -->
                        <button
                            type="button"
                            class="yapita-discovery-modal__button yapita-discovery-modal__button--primary"
                            data-role="discovery-start"
                            data-bs-dismiss="modal"
                        >
                            <span>¡Explorar ahora!</span>

                            <i
                                class="bi bi-arrow-right"
                                aria-hidden="true"
                            ></i>
                        </button>

                        <!-- HOW IT WORKS -->
                        <button
                            type="button"
                            class="yapita-discovery-modal__button yapita-discovery-modal__button--secondary"
                            data-role="discovery-how-it-works"
                            aria-expanded="false"
                            aria-controls="yapita-discovery-modal-help"
                        >
                            <i
                                class="bi bi-info-circle"
                                aria-hidden="true"
                            ></i>

                            <span>Ver cómo funciona</span>
                        </button>

                    </div>

                    <!-- ==================================
                         OPTIONAL HELP
                    ================================== -->

                    <div
                        id="yapita-discovery-modal-help"
                        class="yapita-discovery-modal__help"
                        data-role="discovery-help"
                        hidden
                    >
                        <p class="yapita-discovery-modal__help-title">
                            ¿Cómo participar?
                        </p>

                        <p class="yapita-discovery-modal__help-text">
                            Explora el mapa, selecciona una empresa
                            y descubre sus productos, servicios y
                            promociones. Cuando haya actividades
                            disponibles, podrás participar para
                            obtener Yapitas según sus condiciones.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>
