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
<!-- Bootstrap Icons -->
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
>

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
