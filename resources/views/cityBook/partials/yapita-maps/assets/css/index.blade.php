

{{-- ======================================
     FUENTES - GOOGLE FONTS
======================================= --}}

<link rel="preconnect"
      href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">

{{-- ======================================
     BOOTSTRAP 5 - CDN
======================================= --}}

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

{{-- ======================================
     BOOTSTRAP ICONS - CDN
======================================= --}}

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet">

@yield('data-css-global')

{{-- ======================================
     CSS ESPECÍFICO
======================================= --}}

@yield('data-css')

@stack('styles')
