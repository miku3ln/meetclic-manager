@php
    require resource_path(
        'views/layouts/yapita/assets/utils-manager.php'
    );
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
    @include('layouts.yapita.assets.meta')

    @include('layouts.yapita.assets.css-yapita')

</head>

<body
    class="yapita-layout {{ $bodyClass }}"
    data-layout-mode="{{ $layoutMode }}"
    data-layout-type="{{ $layoutType }}"
    data-header-position="{{ strtolower($headerPosition) }}"
>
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
        @include('layouts.yapita.components.header.header-manager')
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
@include('layouts.yapita.assets.js-yapita')

</body>

</html>
