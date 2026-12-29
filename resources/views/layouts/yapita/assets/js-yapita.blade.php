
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


