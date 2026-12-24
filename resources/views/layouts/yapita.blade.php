@php
    // ==========================================
    // CONFIGURACIÓN DE RECURSOS
    // ==========================================

    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\URL;


    // ==========================================
// CONFIGURACIÓN DEL USUARIO
// ==========================================

$isUser = Auth::check();

$accountUser = Auth::user();

$accountName = data_get(
    $accountUser,
    'name'
) ?: 'Mi cuenta';

$accountAvatar = $accountAvatar ?? null;

// ==========================================
// SALDO DE YAPITAS
// ==========================================

$accountBalance = $accountBalance ?? null;
if($isUser) {
  $accountBalance= $userGamification["points"]["bee"];
  $accountAvatar= $userGamification["user"]["avatar"];
  $accountName= $userGamification["user"]["name"];
}




// ==========================================
// CONFIGURACIÓN DE LOGIN
// ==========================================

// ID del modal existente, sin el símbolo #.

$loginModalId = $loginModalId ?? null;

// ==========================================
// PERMISOS
// ==========================================

$accountCanManageBusiness =
    $accountCanManageBusiness ?? false;

// ==========================================
// URLS DEL USUARIO
// ==========================================

$accountUrls = $accountUrls ?? [];

// ==========================================
// LOGOUT
// ==========================================

$accountLogoutUrl = $accountLogoutUrl
    ?? (
        Route::has('logout')
            ? route('logout')
            : null
    );

// ==========================================
// OPCIONES DEL USUARIO
// ==========================================

$accountMenu = [

    [
        'key' => 'rewards',
        'label' => 'Mis recompensas',
        'icon' => 'bi-gift',
        'url' => $accountUrls['rewards'] ?? null,
        'enabled' => true
    ],

    [
        'key' => 'favorites',
        'label' => 'Mis favoritos',
        'icon' => 'bi-heart',
        'url' => $accountUrls['favorites'] ?? null,
        'enabled' => true
    ],

    [
        'key' => 'routes',
        'label' => 'Mis rutas y experiencias',
        'icon' => 'bi-map',
        'url' => $accountUrls['routes'] ?? null,
        'enabled' => true
    ],

    [
        'key' => 'activity',
        'label' => 'Mi actividad',
        'icon' => 'bi-clock-history',
        'url' => $accountUrls['activity'] ?? null,
        'enabled' => true
    ],

    [
        'key' => 'profile',
        'label' => 'Mi perfil',
        'icon' => 'bi-person-gear',
        'url' => $accountUrls['profile'] ?? null,
        'enabled' => true
    ],

    [
        'key' => 'business',
        'label' => 'Mi negocio',
        'icon' => 'bi-shop',
        'url' => $accountUrls['business'] ?? null,
        'enabled' => $accountCanManageBusiness
    ]

];
    $resourcePathServer = env('APP_IS_SERVER')
        ? 'public/'
        : '';
$logoMain= URL::asset(
            $resourcePathServer ."".$dataManagerPage["logoMainData"]->source);
    $themePath = $resourcePathServer
        . 'templates/cityBookHtml/';

    $rootUrl = rtrim(route('homePage'), '/');

    $isUser = Auth::check();

    $layoutMeta = $layoutMeta ?? [];

    // ==========================================
    // RESOLUCIÓN DE VARIABLES
    // Variable > Section > Default
    // ==========================================

    $resolve = function (
        $key,
        $section,
        $default = ''
    ) use ($layoutMeta, $__env) {

        $values = [
            data_get($layoutMeta, $key),
            $__env->yieldContent($section, ''),
            $default
        ];

        foreach ($values as $value) {

            if (
                is_scalar($value) &&
                trim((string) $value) !== ''
            ) {

                return trim((string) $value);

            }

        }

        return '';

    };

    // ==========================================
    // IDIOMAS DISPONIBLES
    // ==========================================

    $languages = [

        'es' => [
            'code' => 'ES',
            'name' => 'Español',
            'html_lang' => 'es-EC',
            'og_locale' => 'es_EC',
            'image' => 'spanish.svg'
        ],

        'en' => [
            'code' => 'EN',
            'name' => 'English',
            'html_lang' => 'en',
            'og_locale' => 'en_US',
            'image' => 'english.svg'
        ],

        'ki' => [
            'code' => 'KI',
            'name' => 'Kichwa',
            'html_lang' => 'qu-EC',
            'og_locale' => 'qu_EC',
            'image' => 'kichwa.svg'
        ]

    ];

    // ==========================================
    // CONFIGURACIÓN DEL IDIOMA ACTUAL
    // ==========================================

    $languageView = data_get(
        $pageSectionsConfig ?? [],
        'contactTop.language.view',
        false
    );

    $languageDefault = $languageView
        ? data_get(
            $dataManagerPage ?? [],
            'languageHeader.language'
        )
        : app()->getLocale();

    $languageCurrent = $resolve(
        'language',
        'language',
        $languageDefault ?: app()->getLocale()
    );

    $languageCurrent = strtolower(
        str_replace('_', '-', $languageCurrent)
    );

    $languageCurrent = explode(
        '-',
        $languageCurrent
    )[0];

    if ($languageCurrent === 'qu') {
        $languageCurrent = 'ki';
    }

    if (!isset($languages[$languageCurrent])) {
        $languageCurrent = 'es';
    }

    $languageData = $languages[$languageCurrent];

    $language = $languageData['html_lang'];

    $languageCurrentText = $languageData['name'];

    $languageCurrentCode = $languageData['code'];

    $languageCurrentImg = URL::asset(
        $resourcePathServer
        . 'images/frontend/translator/'
        . $languageData['image']
    );

    // ==========================================
    // COMPATIBILIDAD CON VARIABLES ANTERIORES
    // ==========================================

    $selectEs = $languageCurrent === 'es'
        ? 'selected'
        : '';

    $selectEn = $languageCurrent === 'en'
        ? 'selected'
        : '';

    $selectKi = $languageCurrent === 'ki'
        ? 'selected'
        : '';

    // ==========================================
    // URL DE INICIO Y LOGIN
    // ==========================================

    $rootUrlLanguage = $rootUrl
        . '/'
        . $languageCurrent;

    $rootUrlLogin = $rootUrlLanguage
        . '/login';

    // ==========================================
    // URLS DE LOS IDIOMAS
    // ==========================================

    $languageUrls = $languageUrls ?? [];

    foreach ($languages as $key => &$item) {

        $item['image_url'] = URL::asset(
            $resourcePathServer
            . 'images/frontend/translator/'
            . $item['image']
        );

        $segments = request()->segments();

        if (
            isset($segments[0]) &&
            isset($languages[$segments[0]])
        ) {

            $segments[0] = $key;

            $path = implode(
                '/',
                array_map('rawurlencode', $segments)
            );

            $defaultUrl = url($path);

            if (request()->getQueryString()) {

                $defaultUrl .= '?'
                    . request()->getQueryString();

            }

        } else {

            $defaultUrl = $rootUrl
                . '/'
                . $key;

        }

        $item['url'] = $languageUrls[$key]
            ?? $defaultUrl;

    }

    unset($item);

    // ==========================================
    // CONFIGURACIÓN DE MARCA
    // ==========================================

    $siteName = $resolve(
        'site_name',
        'site-name',
        'Yapita'
    );

    $themeColor = $resolve(
        'theme_color',
        'theme-color',
        '#4354E9'
    );

    $logoUrl =$logoMain;

    // ==========================================
    // TEXTOS PREDETERMINADOS
    // ==========================================

    $defaultTitle = $languageCurrent === 'en'
        ? 'Yapita | Discover, shop and explore'
        : 'Yapita | Descubre, compra y explora';

    $defaultDescription = $languageCurrent === 'en'
        ? 'Discover local businesses, products, services, '
            . 'events, experiences and tourist routes.'
        : 'Descubre negocios, productos, servicios, '
            . 'eventos, experiencias y rutas turísticas '
            . 'cerca de ti con Yapita.';

    // ==========================================
    // SEO PRINCIPAL
    // ==========================================

    $metaTitle = $resolve(
        'title',
        'title',
        $defaultTitle
    );

    $metaDescription = $resolve(
        'description',
        'meta-description',
        $defaultDescription
    );

    $metaAuthor = $resolve(
        'author',
        'meta-author',
        $siteName
    );

    $metaRobots = $resolve(
        'robots',
        'meta-robots',
        app()->environment('production')
            ? 'index, follow'
            : 'noindex, nofollow'
    );

    $canonicalUrl = $resolve(
        'canonical',
        'meta-canonical',
        request()->url()
    );

    // ==========================================
    // IMAGEN PRINCIPAL
    // ==========================================

    $metaImage = URL::asset(
        $resolve(
            'image',
            'meta-image',
            $resourcePathServer
                . 'assets/yapita/images/og-default.jpg'
        )
    );

    $metaImageAlt = $resolve(
        'image_alt',
        'meta-image-alt',
        $metaTitle
    );

    // ==========================================
    // OPEN GRAPH
    // ==========================================

    $ogTitle = $resolve(
        'og.title',
        'og-title',
        $metaTitle
    );

    $ogDescription = $resolve(
        'og.description',
        'og-description',
        $metaDescription
    );

    $ogImage = URL::asset(
        $resolve(
            'og.image',
            'og-image',
            $metaImage
        )
    );

    // Propiedades de la imagen para redes sociales.
    $ogImageSecureUrl = $resolve(
        'og.image_secure_url',
        'og-image-secure-url',
        str_starts_with($ogImage, 'https://') ? $ogImage : ''
    );

    $ogImageWidth = $resolve(
        'og.image_width',
        'og-image-width',
        ''
    );

    $ogImageHeight = $resolve(
        'og.image_height',
        'og-image-height',
        ''
    );

    $ogImageType = $resolve(
        'og.image_type',
        'og-image-type',
        ''
    );

    $ogImageAlt = $resolve(
        'og.image_alt',
        'og-image-alt',
        $metaImageAlt
    );

    $ogType = $resolve(
        'og.type',
        'og-type',
        'website'
    );

    $ogUrl = $resolve(
        'og.url',
        'og-url',
        $canonicalUrl
    );

    $ogLocale = $resolve(
        'og.locale',
        'og-locale',
        $languageData['og_locale']
    );

    // ==========================================
    // TWITTER / X
    // ==========================================

    $twitterCard = $resolve(
        'twitter.card',
        'twitter-card',
        'summary_large_image'
    );

    $twitterTitle = $resolve(
        'twitter.title',
        'twitter-title',
        $ogTitle
    );

    $twitterDescription = $resolve(
        'twitter.description',
        'twitter-description',
        $ogDescription
    );

    $twitterImage = URL::asset(
        $resolve(
            'twitter.image',
            'twitter-image',
            $ogImage
        )
    );

    $twitterImageAlt = $resolve(
        'twitter.image_alt',
        'twitter-image-alt',
        $ogImageAlt
    );

    // ==========================================
    // FAVICON E ICONOS
    // ==========================================

    $favicon = URL::asset(
        $resolve(
            'favicon',
            'favicon',
            $resourcePathServer
                . 'assets/yapita/images/favicon.ico'
        )
    );

    $appleTouchIcon = URL::asset(
        $resolve(
            'apple_touch_icon',
            'apple-touch-icon',
            $resourcePathServer
                . 'assets/yapita/images/apple-touch-icon.png'
        )
    );

    // ==========================================
    // CONFIGURACIÓN DEL LAYOUT
    // ==========================================

    $bodyClass = $resolve(
        'body_class',
        'body-class',
        'yapita-layout--map'
    );

$statusBarColor = $resolve(
    'status_bar_color',
    'status-bar-color',
    $themeColor
);

$backgroundColor = $resolve(
    'background_color',
    'background-color',
    '#FFFFFF'
);

    // ==========================================
    // ACCESIBILIDAD
    // ==========================================

    $languageLabel = $languageCurrent === 'en'
        ? 'Language'
        : 'Idioma';

@endphp

    <!DOCTYPE html>

<html lang="{{ $language }}"
      style="
        --yapita-theme-color: {{ $themeColor }};
        --yapita-status-bar-color: {{ $statusBarColor }};
        --yapita-background-color: {{ $backgroundColor }};
    "
>

<head id="template__web-head">

    {{-- ======================================
         CONFIGURACIÓN DEL DOCUMENTO
    ======================================= --}}

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
                   initial-scale=1,
                   viewport-fit=cover">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="theme-color"
          content="{{ $themeColor }}">

    <meta name="application-name"
          content="{{ $siteName }}">

    <meta name="apple-mobile-web-app-title"
          content="{{ $siteName }}">

    {{-- ======================================
         SEO PRINCIPAL
    ======================================= --}}

    <title>{{ $metaTitle }}</title>

    <meta name="description"
          content="{{ $metaDescription }}">

    <meta name="author"
          content="{{ $metaAuthor }}">

    <meta name="robots"
          content="{{ $metaRobots }}">

    <link rel="canonical"
          href="{{ $canonicalUrl }}">

    {{-- ======================================
         OPEN GRAPH
    ======================================= --}}

    <meta property="og:site_name"
          content="{{ $siteName }}">

    <meta property="og:title"
          content="{{ $ogTitle }}">

    <meta property="og:description"
          content="{{ $ogDescription }}">

    <meta property="og:type"
          content="{{ $ogType }}">

    <meta property="og:url"
          content="{{ $ogUrl }}">

    <meta property="og:image"
          content="{{ $ogImage }}">

    @if(str_starts_with($ogImageSecureUrl, 'https://'))
        <meta property="og:image:secure_url"
              content="{{ $ogImageSecureUrl }}">
    @endif

    @if(!empty($ogImageType))
        <meta property="og:image:type"
              content="{{ $ogImageType }}">
    @endif

    @if(ctype_digit($ogImageWidth) && (int) $ogImageWidth > 0)
        <meta property="og:image:width"
              content="{{ $ogImageWidth }}">
    @endif

    @if(ctype_digit($ogImageHeight) && (int) $ogImageHeight > 0)
        <meta property="og:image:height"
              content="{{ $ogImageHeight }}">
    @endif

    <meta property="og:image:alt"
          content="{{ $ogImageAlt }}">

    <meta property="og:locale"
          content="{{ $ogLocale }}">

    {{-- ======================================
         TWITTER / X
    ======================================= --}}

    <meta name="twitter:card"
          content="{{ $twitterCard }}">

    <meta name="twitter:title"
          content="{{ $twitterTitle }}">

    <meta name="twitter:description"
          content="{{ $twitterDescription }}">

    <meta name="twitter:image"
          content="{{ $twitterImage }}">

    <meta name="twitter:image:alt"
          content="{{ $twitterImageAlt }}">

    {{-- ======================================
         FAVICON E ICONOS
    ======================================= --}}

    <link rel="icon"
          href="{{ $favicon }}">

    <link rel="apple-touch-icon"
          href="{{ $appleTouchIcon }}">

    {{-- ======================================
         METADATOS ADICIONALES
    ======================================= --}}

    @yield('data-meta')

    @stack('meta')

    {{-- ======================================
         TIPOGRAFÍA GLOBAL
    ======================================= --}}

    @section('data-fonts')
        <style>
            .not-view {
                display: none !important;
            }
        </style>
        <link rel="preconnect"
              href="https://fonts.googleapis.com">

        <link rel="preconnect"
              href="https://fonts.gstatic.com"
              crossorigin>

        <link
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
            rel="stylesheet">

    @show

    {{-- ======================================
         CONEXIONES EXTERNAS
    ======================================= --}}

    @yield('data-preconnect')

    {{-- ======================================
         CSS GLOBAL
    ======================================= --}}

    @yield('data-css-global')


    {{-- ======================================
         CSS ESPECÍFICO
    ======================================= --}}

    @yield('data-css')

    @stack('styles')
    @include('cityBook.partials.yapita-maps.assets.css.index')
    @if(!empty($yapitaMenu['enabled']))

        @include('cityBook.partials.menu-yapita.assets.index-css')

    @endif
</head>

<body class="yapita-layout {{ $bodyClass }}">
{{-- =====================================
     COMPONENTE STATUS BAR
====================================== --}}

<div
    id="yapita-status-bar"
    class="yapita-status-bar"
    aria-hidden="true"
></div>
{{-- ======================================
     CONTENEDOR DE LA APLICACIÓN
======================================= --}}

<div
    id="yapita-app"
    class="yapita-layout__app"
    data-language="{{ $languageCurrent }}"
    data-authenticated="{{ $isUser ? '1' : '0' }}"
>

    {{-- ==================================
         HEADER PRINCIPAL
    =================================== --}}

    @section('data-header')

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

                        <a
                            href="{{ $rootUrlLogin }}"
                            class="yapita-account__trigger
                   yapita-account__trigger--guest"

                            id="yapita-account-login"

                            @if($loginModalId)

                                data-bs-toggle="modal"

                            data-bs-target="#{{ $loginModalId }}"

                            @endif
                        >

                            <i class="bi bi-person
                      yapita-account__trigger-icon"
                               aria-hidden="true">
                            </i>

                            <span class="yapita-account__trigger-text">

                Ingresar

            </span>

                        </a>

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

    @show

    {{-- ==================================
         CONTENIDO PRINCIPAL
    =================================== --}}

    <main
        id="yapita-main"
        class="yapita-layout__main"
    >

        @yield('data-content')

    </main>

    {{-- ==================================
         COMPONENTES FLOTANTES
    =================================== --}}

    @yield('data-floating')

    @stack('floating')

    {{-- ==================================
         FOOTER OPCIONAL
    =================================== --}}

    @yield('data-footer')

</div>
@include('cityBook.partials.yapita-maps.assets.js.index')
{{-- ======================================
     ASIDES
======================================= --}}

@yield('data-aside')
@if(!empty($yapitaMenu['enabled']))

    @include('cityBook.partials.menu-yapita.aside')

@endif
@stack('asides')

{{-- ======================================
     MODALES
======================================= --}}

@yield('data-modal')

@stack('modals')

{{-- ======================================
     JAVASCRIPT GLOBAL
======================================= --}}

@yield('data-js-global')

{{-- ======================================
     JAVASCRIPT ESPECÍFICO
======================================= --}}

@yield('data-js')

@stack('scripts')

@if(!empty($yapitaMenu['enabled']))

    @include('cityBook.partials.menu-yapita.assets.index-js')

@endif
</body>

</html>
