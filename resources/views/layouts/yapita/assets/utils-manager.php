<?php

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
if ($isUser) {
    $accountBalance = $userGamification["points"]["bee"];
    $accountAvatar = $userGamification["user"]["avatar"];
    $accountName = $userGamification["user"]["name"];
}


// ==========================================
// CONFIGURACIÓN DE LOGIN
// ==========================================

// ID del modal existente, sin el símbolo #.

$loginModalId = $loginModalId ?? null;
$accountRegisterModalId=false;
$accountCanRegister=!$isUser;
$accountRegisterUrl="";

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
$logoMain = URL::asset(
    $resourcePathServer . "" . $dataManagerPage["logoMainData"]->source);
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
            trim((string)$value) !== ''
        ) {

            return trim((string)$value);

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

$logoUrl = $logoMain;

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

// ==========================================
// LAYOUT CONFIGURATION
// ==========================================

// Layout type defined by the Blade view.

$layoutType = strtoupper(
    trim($__env->yieldContent('layout-type', ''))
);

// Layout type defined by the controller.

if ($layoutType === '') {

    $layoutType = strtoupper(
        trim((string) data_get(
            $layoutMeta,
            'layout_type',
            ''
        ))
    );

}

// ==========================================
// CUSTOM BODY CLASSES
// ==========================================

$bodyClassCurrent = trim(
    $__env->yieldContent('body-class', '')
);

if ($bodyClassCurrent === '') {

    $bodyClassCurrent = trim((string) data_get(

        $layoutMeta,

        'body_class',

        ''

    ));

}

$bodyClasses = preg_split(

    '/\s+/',

    $bodyClassCurrent,

    -1,

    PREG_SPLIT_NO_EMPTY

);

// ==========================================
// RESOLVE LAYOUT MODE
// ==========================================

switch ($layoutType) {

    case 'HEADER_ONLY':

    case 'PAGE':

        $layoutMode = 'PAGE';

        break;

    case 'MAP':

        $layoutMode = 'MAP';

        break;

    default:

        $layoutMode = in_array(

            'yapita-layout--page',

            $bodyClasses,

            true

        ) ? 'PAGE' : 'MAP';

        break;

}

// ==========================================
// REMOVE CONFLICTING LAYOUT CLASSES
// ==========================================

$bodyClasses = array_diff(

    $bodyClasses,

    [

        'yapita-layout',

        'yapita-layout--map',

        'yapita-layout--page'

    ]

);

// ==========================================
// APPLY CURRENT MODE
// ==========================================

$bodyClasses[] = $layoutMode === 'PAGE'

    ? 'yapita-layout--page'

    : 'yapita-layout--map';

$bodyClass = implode(

    ' ',

    array_unique($bodyClasses)

);

// ==========================================
// LAYOUT FLAGS
// ==========================================

$isMapLayout = $layoutMode === 'MAP';

$isPageLayout = $layoutMode === 'PAGE';

$isHeaderOnly = $layoutType === 'HEADER_ONLY';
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
// HEADER CONFIGURATION
// ==========================================

$headerPosition = strtoupper(

    trim($__env->yieldContent('header-position', ''))

);

if ($headerPosition === '') {

    $headerPosition = strtoupper(

        trim((string) data_get(

            $layoutMeta,

            'header_position',

            'FLOATING'

        ))

    );

}

// ==========================================
// VALID HEADER POSITIONS
// ==========================================

$headerPositions = [

    'FLOATING',

    'STATIC',

    'FIXED'

];

if (!in_array($headerPosition, $headerPositions, true)) {

    $headerPosition = 'FLOATING';

}

// ==========================================
// HEADER FLAGS
// ==========================================

$isFloatingHeader = $headerPosition === 'FLOATING';

$isStaticHeader = $headerPosition === 'STATIC';

$isFixedHeader = $headerPosition === 'FIXED';
// ==========================================
// ACCESIBILIDAD
// ==========================================

$languageLabel = $languageCurrent === 'en'
    ? 'Language'
    : 'Idioma';

