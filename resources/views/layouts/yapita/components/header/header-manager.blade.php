<header
    id="yapita-header"
    class="yapita-header"
>

    {{-- ==========================
         LOGOTIPO
    =========================== --}}

    <a
        href="{{ $rootUrlLanguage }}"
        class="yapita-header__brand"
        aria-label="{{ $siteName }}"
    >

        <img
            class="yapita-header__logo"
            src="{{ $logoUrl }}"
            alt="{{ $siteName }}"
            decoding="async"
        >

    </a>

    {{-- ==========================
         ACCIONES DEL HEADER
    =========================== --}}

    <div class="yapita-header__actions">

        {{-- ======================
             SELECTOR DE IDIOMA
        ======================= --}}

        <details
            id="yapita-language"
            class="yapita-language"
        >

            {{-- BOTÓN PRINCIPAL --}}

            <summary
                class="yapita-language__trigger"
                aria-label="{{ $languageLabel }}: {{ $languageCurrentText }}"
            >

                <img
                    class="yapita-language__flag"
                    src="{{ $languageCurrentImg }}"
                    alt=""
                >

                <span class="yapita-language__code">

                                {{ $languageCurrentCode }}

                            </span>

                <span
                    class="yapita-language__arrow"
                    aria-hidden="true"
                ></span>

            </summary>

            {{-- ==================
                 LISTA DE IDIOMAS
            =================== --}}

            <div class="yapita-language__dropdown">

                @foreach($languages as $key => $item)

                    <a
                        href="{{ $item['url'] }}"
                        lang="{{ $item['html_lang'] }}"
                        hreflang="{{ $item['html_lang'] }}"
                        data-language="{{ $key }}"

                        class="yapita-language__option {{ $key === $languageCurrent ? 'is-active' : '' }}"

                        @if($key === $languageCurrent)
                            aria-current="true"
                        @endif
                    >

                        {{-- BANDERA --}}

                        <img
                            class="yapita-language__flag"
                            src="{{ $item['image_url'] }}"
                            alt=""
                        >

                        {{-- NOMBRE --}}

                        <span class="yapita-language__name">

                                        {{ $item['name'] }}

                                    </span>

                        {{-- CÓDIGO --}}

                        <span class="yapita-language__option-code">

                                        {{ $item['code'] }}

                                    </span>

                        {{-- ESTADO ACTIVO --}}

                        @if($key === $languageCurrent)

                            <span
                                class="yapita-language__check"
                                aria-hidden="true"
                            >

                                            ✓

                                        </span>

                        @endif

                    </a>

                @endforeach

            </div>

        </details>

        {{-- ======================
             ACCIONES ADICIONALES
        ======================= --}}
        {{-- ==========================================
             COMPONENTE DE CUENTA
        =========================================== --}}

        <div id="yapita-account"
             class="yapita-account dropdown">

            @guest

                {{-- ==================================
                     USUARIO NO AUTENTICADO
                =================================== --}}

                <button
                    type="button"
                    id="yapita-account-trigger"
                    class="yapita-account__trigger
               yapita-account__trigger--guest"

                    data-bs-toggle="dropdown"
                    data-bs-auto-close="true"

                    aria-expanded="false"
                    aria-label="Mi cuenta"
                    aria-controls="yapita-account-guest-menu"
                >

                    <i
                        class="bi bi-person
                   yapita-account__trigger-icon"
                        aria-hidden="true"
                    ></i>

                    <span
                        class="yapita-account__invitation-dot"
                        aria-hidden="true"
                    ></span>

                </button>

                {{-- ==================================
                     DROPDOWN INVITADO
                =================================== --}}

                <div
                    id="yapita-account-guest-menu"
                    class="dropdown-menu
               dropdown-menu-end
               yapita-account__menu
               yapita-account__menu--guest"

                    aria-labelledby="yapita-account-trigger"
                >

                    {{-- ==================================
                         INVITACIÓN
                    =================================== --}}

                    <div class="yapita-account__welcome">

                        <div class="yapita-account__welcome-icon">

                            <i class="bi bi-gift"
                               aria-hidden="true"></i>

                        </div>

                        <h3 class="yapita-account__welcome-title">

                            ¡Tu aventura comienza aquí!

                        </h3>

                        <p class="yapita-account__welcome-description">

                            Explora tu ciudad, completa misiones
                            y gana Yapitas.

                        </p>

                    </div>

                    {{-- ==================================
                         BENEFICIOS
                    =================================== --}}

                    <div class="yapita-account__benefits">

                        <div class="yapita-account__benefit">

                <span class="yapita-account__benefit-icon">

                    <i class="bi bi-bullseye"
                       aria-hidden="true"></i>

                </span>

                            <div class="yapita-account__benefit-content">

                                <strong>Completa misiones</strong>

                                <small>Descubre nuevos retos.</small>

                            </div>

                        </div>

                        <div class="yapita-account__benefit">

                <span class="yapita-account__benefit-icon">

                    <i class="bi bi-coin"
                       aria-hidden="true"></i>

                </span>

                            <div class="yapita-account__benefit-content">

                                <strong>Gana Yapitas</strong>

                                <small>Recibe recompensas al participar.</small>

                            </div>

                        </div>

                        <div class="yapita-account__benefit">

                <span class="yapita-account__benefit-icon">

                    <i class="bi bi-gift"
                       aria-hidden="true"></i>

                </span>

                            <div class="yapita-account__benefit-content">

                                <strong>Canjea premios</strong>

                                <small>Disfruta beneficios exclusivos.</small>

                            </div>

                        </div>

                    </div>

                    {{-- ==================================
                         ACCIONES
                    =================================== --}}

                    <div class="yapita-account__guest-actions">

                        {{-- REGISTRARSE --}}

                        @if($accountCanRegister)

                            <a
                                data-yapita-auth-open="register"
                                class="yapita-account__button
                           yapita-account__button--primary"
                            >

                                <i class="bi bi-person-plus"
                                   aria-hidden="true"></i>

                                Registrarme gratis

                            </a>

                        @endif

                        {{-- INICIAR SESIÓN --}}

                        <a

                            id="yapita-account-login"
                            data-yapita-auth-open="login"
                            class="yapita-account__button yapita-account__button--secondary"

                            @if($loginModalId)
                                data-bs-toggle="modal"
                            data-bs-target="#{{ $loginModalId }}"
                            @endif
                        >

                            <i class="bi bi-box-arrow-in-right"
                               aria-hidden="true"></i>

                            Iniciar sesión

                        </a>

                    </div>

                    <p class="yapita-account__guest-footer">

                        También puedes continuar explorando
                        como visitante.

                    </p>

                </div>


            @else

                {{-- ==================================
                     USUARIO AUTENTICADO
                =================================== --}}

                <button

                    type="button"

                    id="yapita-account-trigger"

                    class="yapita-account__trigger
                   yapita-account__trigger--authenticated"

                    data-bs-toggle="dropdown"

                    aria-expanded="false"

                    aria-label="Mi cuenta"

                >

                    {{-- AVATAR --}}

                    <span class="yapita-account__avatar">

                @if($accountAvatar)

                            <img

                                src="{{ $accountAvatar }}"

                                class="yapita-account__avatar-image"

                                alt=""

                            >

                        @else

                            <i class="bi bi-person"
                               aria-hidden="true"></i>

                        @endif

            </span>

                    <span class="yapita-account__trigger-text">

                Mi cuenta

            </span>

                    <i class="bi bi-chevron-down
                      yapita-account__trigger-arrow"
                       aria-hidden="true">
                    </i>

                </button>

                {{-- ==================================
                     DROPDOWN DEL USUARIO
                =================================== --}}

                <div

                    class="dropdown-menu
                   dropdown-menu-end
                   yapita-account__menu"

                    aria-labelledby="yapita-account-trigger"

                >

                    {{-- ==============================
                         INFORMACIÓN DEL USUARIO
                    =============================== --}}

                    <div class="yapita-account__identity">

                        <div class="yapita-account__avatar
                            yapita-account__avatar--large">

                            @if($accountAvatar)

                                <img

                                    src="{{ $accountAvatar }}"

                                    class="yapita-account__avatar-image"

                                    alt=""

                                >

                            @else

                                <i class="bi bi-person"
                                   aria-hidden="true"></i>

                            @endif

                        </div>

                        <div class="yapita-account__identity-content">

                    <span class="yapita-account__name">

                        {{ $accountName }}

                    </span>

                            <span class="yapita-account__description">

                        Mi cuenta Yapita

                    </span>

                        </div>

                    </div>

                    {{-- ==============================
                         SALDO DE YAPITAS
                    =============================== --}}

                    @if(!empty($accountUrls['wallet']))

                        <a
                            href="{{ $accountUrls['wallet'] }}"
                            class="yapita-account__wallet"
                        >

                            @else

                                <button
                                    type="button"
                                    class="yapita-account__wallet"
                                    data-yapita-account-action="wallet"
                                >

                                    @endif

                                    <span class="yapita-account__wallet-icon">

                    <i class="bi bi-coin"
                       aria-hidden="true"></i>

                </span>

                                    <span class="yapita-account__wallet-content">

                    <span class="yapita-account__wallet-label">

                        Mis Yapitas

                    </span>

                    <span class="yapita-account__wallet-balance">

                        @if(is_numeric($accountBalance))

                            {{ number_format($accountBalance, 0, ',', '.') }}

                        @else

                            Consultar saldo

                        @endif

                    </span>

                </span>

                                    <i class="bi bi-chevron-right"
                                       aria-hidden="true"></i>

                                @if(!empty($accountUrls['wallet']))

                        </a>

                        @else

                            </button>

                    @endif

                    {{-- ==============================
                         OPCIONES DEL USUARIO
                    =============================== --}}

                    <div class="yapita-account__options">

                        @foreach($accountMenu as $item)

                            @if($item['enabled'])

                                @if(!empty($item['url']))

                                    <a

                                        href="{{ $item['url'] }}"

                                        class="dropdown-item
                                       yapita-account__option"

                                    >

                                        <i class="bi {{ $item['icon'] }}
                                          yapita-account__option-icon"
                                           aria-hidden="true">
                                        </i>

                                        <span class="yapita-account__option-label">

                                    {{ $item['label'] }}

                                </span>

                                    </a>

                                @else

                                    <button

                                        type="button"

                                        class="dropdown-item
                                       yapita-account__option"

                                        data-yapita-account-action="{{ $item['key'] }}"

                                    >

                                        <i class="bi {{ $item['icon'] }}
                                          yapita-account__option-icon"
                                           aria-hidden="true">
                                        </i>

                                        <span class="yapita-account__option-label">

                                    {{ $item['label'] }}

                                </span>

                                    </button>

                                @endif

                            @endif

                        @endforeach

                    </div>

                    {{-- ==============================
                         CERRAR SESIÓN
                    =============================== --}}

                    @if($accountLogoutUrl)

                        <div class="yapita-account__divider"></div>

                        <form

                            method="POST"

                            action="{{ $accountLogoutUrl }}"

                            class="yapita-account__logout-form"

                        >

                            @csrf

                            <button

                                type="submit"

                                class="dropdown-item
                               yapita-account__option
                               yapita-account__option--danger"

                            >

                                <i class="bi bi-box-arrow-right
                                  yapita-account__option-icon"
                                   aria-hidden="true">
                                </i>

                                <span class="yapita-account__option-label">

                            Cerrar sesión

                        </span>

                            </button>

                        </form>

                    @endif

                </div>

            @endguest

        </div>
        @if(!empty($yapitaMenu['enabled']))

            @include('cityBook.partials.menu-yapita.trigger')

        @endif
        @stack('header-actions')

    </div>

</header>
