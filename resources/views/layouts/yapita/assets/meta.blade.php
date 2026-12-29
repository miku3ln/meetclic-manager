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
