@php

    $menu = $yapitaMenu;

    $menuPublic = $menu['public'] ?? [];

    $menuShortcuts = $menu['shortcuts'] ?? [];

    $menuManagement = $menu['management'] ?? [];

    $menuLabels = $menu['labels'];

    $menuIcons = $menu['icons'];

    $menuUser = $menu['user'] ?? [];

    $menuAuth = $menu['auth'] ?? [];

    $menuLogo = $menu['logo'] ?? $logoUrl ?? null;

    $menuAuthenticated = $isUser ?? false;

@endphp


<aside

    id="yapita-menu-aside"

    class="offcanvas offcanvas-end yapita-menu-aside"

    tabindex="-1"

    aria-labelledby="yapita-menu-aside-title"

    data-bs-backdrop="true"

    data-bs-scroll="false"

    data-authenticated="{{ $menuAuthenticated ? '1' : '0' }}"

    data-yma-keep-navigation="{{ !empty($menu['keepNavigationVisible'])
        ? '1'
        : '0' }}"

>

    {{-- ======================================
         HEADER
    ======================================= --}}

    <header class="yapita-menu-aside__header">

        <h2
            id="yapita-menu-aside-title"
            class="visually-hidden"
        >

            {{ $menuLabels['menu'] }}

        </h2>

        {{-- HEADER PRINCIPAL --}}

        <div
            class="yapita-menu-aside__header-home"
            data-yma-header="home"
        >

            @if($menuLogo)

                <img
                    src="{{ $menuLogo }}"
                    class="yapita-menu-aside__logo"
                    alt="Yapita"
                >

            @endif

        </div>

        {{-- HEADER GESTIÓN --}}

        <div
            class="yapita-menu-aside__header-management"
            data-yma-header="management"
            hidden
        >

            <button
                type="button"
                class="yapita-menu-aside__round-button"
                data-yma-panel-target="home"
                aria-label="{{ $menuLabels['back'] }}"
            >

                <i class="{{ $menuIcons['back'] }}"
                   aria-hidden="true"></i>

            </button>

            <h2 class="yapita-menu-aside__heading">

                {{ $menuLabels['management'] }}

            </h2>

        </div>

        {{-- CERRAR --}}

        <button
            type="button"
            class="yapita-menu-aside__round-button"
            data-bs-dismiss="offcanvas"
            aria-label="{{ $menuLabels['close'] }}"
        >

            <i class="{{ $menuIcons['close'] }}"
               aria-hidden="true"></i>

        </button>

    </header>


    {{-- ======================================
         BODY
    ======================================= --}}

    <div class="offcanvas-body yapita-menu-aside__body">

        {{-- ==================================
             PANEL PRINCIPAL
        =================================== --}}

        <div
            class="yapita-menu-aside__panel"
            data-yma-panel="home"
        >

            {{-- ==================================
                 SIN AUTENTICACIÓN
            =================================== --}}

            @if(!$menuAuthenticated)

                <div class="yapita-menu-aside__welcome">

                    <h2 class="yapita-menu-aside__heading
                        yapita-menu-aside__heading--accent">

                        {{ $menuLabels['welcome'] }}

                    </h2>

                    <div class="yapita-menu-aside__auth-actions">

                        {{-- INGRESAR --}}

                        @if(!empty($menuAuth['login']['url']))

                            <a
                                href="{{ $menuAuth['login']['url'] }}"
                                class="yapita-menu-aside__login"
                            >

                                <i class="{{ $menuIcons['login'] }}"
                                   aria-hidden="true"></i>

                                {{ $menuLabels['login'] }}

                            </a>

                        @endif

                        {{-- REGISTRO --}}

                        @if(!empty($menuAuth['register']['url']))

                            <a
                                href="{{ $menuAuth['register']['url'] }}"
                                class="yapita-menu-aside__register"
                            >

                                {{ $menuLabels['register'] }}

                            </a>

                        @endif

                    </div>

                </div>

            @else

                {{-- ==================================
                     USUARIO AUTENTICADO
                =================================== --}}

                <div class="yapita-menu-aside__identity">

                    {{-- AVATAR --}}

                    <span class="yapita-menu-aside__avatar">

                        @if(!empty($menuUser['avatar']))

                            <img

                                src="{{ $menuUser['avatar'] }}"

                                class="yapita-menu-aside__avatar-image"

                                alt=""

                            >

                        @else

                            <i class="{{ $menuIcons['avatar'] }}"
                               aria-hidden="true"></i>

                        @endif

                    </span>

                    {{-- INFORMACIÓN --}}

                    <div class="yapita-menu-aside__identity-content">

                        <h2 class="yapita-menu-aside__heading">

                            {{ $menuLabels['hello'] }}

                            {{ $menuUser['name'] ?? '' }}

                        </h2>

                        @if(!empty($menuAuth['profile']['url']))

                            <a
                                href="{{ $menuAuth['profile']['url'] }}"
                                class="yapita-menu-aside__register"
                            >

                                {{ $menuLabels['profile'] }}

                            </a>

                        @endif

                    </div>

                </div>


                {{-- ==================================
                     MIS YAPITAS
                =================================== --}}

                @if(!empty($menuAuth['wallet']['url']))

                    <a
                        href="{{ $menuAuth['wallet']['url'] }}"
                        class="yapita-menu-aside__wallet"
                    >

                        <i class="{{ $menuIcons['wallet'] }}"
                           aria-hidden="true"></i>

                        <span class="yapita-menu-aside__wallet-content">

                            {{ number_format(
                                $menuUser['balance'] ?? 0,
                                0,
                                ',',
                                '.'
                            ) }}

                            {{ $menuLabels['points'] }}

                        </span>

                        <i class="{{ $menuIcons['next'] }}"
                           aria-hidden="true"></i>

                    </a>

                @endif


                {{-- ==================================
                     GESTIONAR MI CUENTA
                =================================== --}}

                @if(count($menuManagement) > 0)

                    <button

                        type="button"

                        class="yapita-menu-aside__manage"

                        data-yma-panel-target="management"

                    >

                        <i class="{{ $menuIcons['manage'] }}"
                           aria-hidden="true"></i>

                        <span>

                            {{ $menuLabels['manage'] }}

                        </span>

                        <i class="{{ $menuIcons['next'] }}"
                           aria-hidden="true"></i>

                    </button>

                @endif


                {{-- ==================================
                     ACCESOS DIRECTOS
                =================================== --}}

                @if(count($menuShortcuts) > 0)

                    <section class="yapita-menu-aside__section">

                        <h3 class="yapita-menu-aside__section-title">

                            {{ $menuLabels['shortcuts'] }}

                        </h3>

                        @include(
                            'cityBook.partials.menu-yapita.items',
                            [
                                'items' => $menuShortcuts,
                                'prefix' => 'yma-shortcuts',
                                'depth' => 0,
                                'defaultExpanded' => true
                            ]
                        )

                    </section>

                @endif

            @endif


            {{-- ==================================
                 MENÚ PÚBLICO
            =================================== --}}

            @if(count($menuPublic) > 0)

                <nav

                    class="yapita-menu-aside__navigation"

                    aria-label="{{ $menuLabels['exploration'] }}"

                >

                    @include(
                        'cityBook.partials.menu-yapita.items',
                        [
                            'items' => $menuPublic,
                            'prefix' => 'yma-public',
                            'depth' => 0,
                            'defaultExpanded' => !$menuAuthenticated
                        ]
                    )

                </nav>

            @endif


            {{-- ==================================
                 CERRAR SESIÓN
            =================================== --}}

            @if($menuAuthenticated
                && !empty($menuAuth['logout']['url']))

                <form

                    action="{{ $menuAuth['logout']['url'] }}"

                    method="POST"

                    class="yapita-menu-aside__logout-form"

                >

                    @csrf

                    <button

                        type="submit"

                        class="yapita-menu-aside__logout"

                    >

                        <i class="{{ $menuIcons['logout'] }}"
                           aria-hidden="true"></i>

                        {{ $menuLabels['logout'] }}

                    </button>

                </form>

            @endif

        </div>


        {{-- ======================================
             PANEL GESTIÓN
        ======================================= --}}

        @if($menuAuthenticated && count($menuManagement) > 0)

            <div

                class="yapita-menu-aside__panel"

                data-yma-panel="management"

                hidden

            >

                <nav aria-label="{{ $menuLabels['management'] }}">

                    @include(
                        'cityBook.partials.menu-yapita.items',
                        [
                            'items' => $menuManagement,
                            'prefix' => 'yma-management',
                            'depth' => 0,
                            'defaultExpanded' => true
                        ]
                    )

                </nav>

            </div>

        @endif

    </div>


    {{-- ======================================
         FOOTER
    ======================================= --}}

    <footer class="yapita-menu-aside__footer">

        <button

            type="button"

            class="yapita-menu-aside__return"

            data-bs-dismiss="offcanvas"

        >

            <i class="{{ $menuIcons['return'] }}"
               aria-hidden="true"></i>

            {{ $menuLabels['return'] }}

        </button>
        <button

            type="button"

            class="view-data-render"
            data-source-rd_src_glb="http://192.168.0.103:80/meetclic-manager/public/uploads/business/chasquinian/coraza-one.glb"


            id="view-data"

        >
            VER
        </button>
    </footer>

</aside>
