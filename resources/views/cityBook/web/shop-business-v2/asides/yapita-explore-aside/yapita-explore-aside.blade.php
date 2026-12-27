<aside
    id="yapita-earn-business-aside"
    class="offcanvas offcanvas-bottom
           yapita-explore-aside
           yapita-earn-business-aside"
    tabindex="-1"
    aria-labelledby="yapita-earn-business-title"
    data-bs-backdrop="false"
    data-bs-scroll="true"
>

    {{-- HEADER --}}

    <div class="yapita-explore-aside__header">

        <div class="yapita-explore-aside__heading">

            <i
                class="bi bi-coin yapita-explore-aside__icon"
                aria-hidden="true"
            ></i>

            <h2
                id="yapita-earn-business-title"
                class="yapita-explore-aside__title"
            >
                Misiones disponibles
            </h2>

        </div>

        <button
            type="button"
            class="yapita-explore-aside__close"
            data-bs-dismiss="offcanvas"
            aria-label="Cerrar"
        >
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>

    </div>

    {{-- BODY --}}

    <div
        id="yapita-earn-business-body"
        class="offcanvas-body yapita-explore-aside__body"
    >

        {{-- INFORMACIÓN DE LA EMPRESA --}}

        <section
            id="yapita-earn-business-info"
            class="yapita-earn-business__info"
        ></section>

        {{-- LISTADO DE TAREAS AGRUPADAS --}}

        <section
            id="yapita-earn-business-results"
            class="yapita-earn-results"
        >

            <div
                id="yapita-earn-business-list"
                class="yapita-earn-results__list"
            ></div>

        </section>

    </div>

</aside>
