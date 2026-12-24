
{{-- ==========================================
     IDENTIDAD DE LA PÁGINA - HATUNA
========================================== --}}

@section('site-name', 'Yapita')

@section('theme-color', '#143BCC')

@section('status-bar-color', '#143BCC')

@section('background-color', '#FFFFFF')

@section('body-class', 'yapita-layout--map')

{{-- ==========================================
     SEO PRINCIPAL
========================================== --}}

@section('title',
    'HATUNA | Comercios locales— Yapita'
)

@section('meta-description',
    'Descubre negocios, productos y servicios locales. Con HATUNA de Yapita, cada compra fortalece la comunidad, la reciprocidad y nuestra identidad andina.'
)

@section('meta-author', 'Yapita')

@section('meta-robots',
    app()->environment('production')
        ? 'index, follow, max-image-preview:large'
        : 'noindex, nofollow'
)

@section('meta-canonical',
    url('es/shop-business')
)

{{-- ==========================================
     IMAGEN PRINCIPAL
========================================== --}}

@section('meta-image',
    asset('public/yapitas/assets/meta/hatuna-og.jpg')
)

@section('meta-image-alt',
    'HATUNA de Yapita: comercio local, reciprocidad y comunidad entre artesanos y productores locales.'
)

{{-- ==========================================
     OPEN GRAPH
     Facebook, WhatsApp y otras plataformas
========================================== --}}

@section('og-title',
    'HATUNA | Más que comprar y vender, compartimos vida'
)

@section('og-description',
    'Conecta con nuestros productores, artesanos y negocios locales. Descubre una nueva forma de comerciar que fortalece nuestra comunidad y valora nuestra identidad andina.'
)

@section('og-type', 'website')

@section('og-locale', 'es_EC')

{{-- ==========================================
     TWITTER / X
========================================== --}}

@section('twitter-card', 'summary_large_image')

@section('twitter-title',
    'HATUNA | Compartimos vida con Yapita'
)

@section('twitter-description',
    'Descubre los comercios y fortalece nuestra comunidad. Más que comprar y vender, compartimos vida.'
)

{{-- ==========================================
     METADATOS ADICIONALES
========================================== --}}

@section('data-meta')

    <meta property="og:image:width" content="1600">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
@endsection
