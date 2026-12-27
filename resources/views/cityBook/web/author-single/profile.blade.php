@php

    $guideProfile = $tourismData['profile'] ?? [];

    $routes = collect($tourismData['routes'] ?? []);

    $previewMode = app()->environment('local')
        && ($tourismPreviewMode ?? false);

    // ==========================================
    // NSTRATION DOCUMENTS
    // ==========================================

    $isDocument = static function ($document) {

        return ($document['is_'] ?? false)
            || str_starts_with(
                (string) ($document['name'] ?? ''),
                ''
            )
            || str_starts_with(
                (string) ($document['issuer'] ?? ''),
                ''
            );
    };

    // ==========================================
    // PUBLIC CERTIFICATIONS
    // ==========================================

    $certifications = collect(
        $tourismData['certifications'] ?? []
    )->filter(function ($document) use (
        $previewMode,
        $isDocument
    ) {


        return ($document['status'] ?? '') === 'ACTIVE'

            && in_array(
                $document['verification_status'] ?? '',
                ['PENDING', 'VERIFIED'],
                true
            )

            && in_array(
                $document['expiration_status'] ?? '',
                ['VALID', 'EXPIRING_SOON', 'NO_EXPIRY'],
                true
            );
    });

    // ==========================================
    // CERTIFICATION GROUPS
    // ==========================================

    $certificationGroups = $certifications->groupBy(
        function ($document) {

            return $document['certification_type_code']
                ?? 'OTHER';
        }
    );

    // ==========================================
    // SUMMARY
    // ==========================================

    $verifiedCount = $certifications->filter(
        function ($document) use ($isDocument) {

            return !$isDocument($document)

                && ($document['verification_status'] ?? '')
                    === 'VERIFIED';
        }
    )->count();

    $Count = $certifications->filter(
        $isDocument
    )->count();

    $yearsExperience = (int) (
        $guideProfile['years_experience'] ?? 0
    );

    $languages = collect(
        $guideProfile['languages'] ?? []
    )->filter(fn ($item) => is_string($item));

    $specialties = collect(
        $guideProfile['specialties'] ?? []
    )->filter(fn ($item) => is_string($item));

    $languageLabels = [
        'es' => 'Español',
        'en' => 'Inglés',
        'ki' => 'Kichwa',
        'qu' => 'Kichwa',
        'fr' => 'Francés',
        'de' => 'Alemán',
        'pt' => 'Portugués',
        'it' => 'Italiano'
    ];

    $specialtyLabels = [
        'HIKING' => 'Senderismo',
        'CULTURAL' => 'Turismo cultural',
        'HERITAGE' => 'Patrimonio',
        'NATURE' => 'Turismo de naturaleza',
        'MEDIUM_MOUNTAIN' => 'Media montaña',
        'HIGH_MOUNTAIN' => 'Alta montaña',
        'CYCLING' => 'Cicloturismo',
        'COMMUNITY_TOURISM' => 'Turismo comunitario',
        'BIRD_WATCHING' => 'Avistamiento de aves',
        'CLIMBING' => 'Escalada'
    ];

@endphp

<section class="ytp" id="tourism-profile">

    <!-- ==========================================
         PROFESSIONAL PROFILE
    =========================================== -->

    <header class="ytp__hero">

        <div class="ytp__hero-icon">

            <i class="fa fa-compass"
               aria-hidden="true"></i>

        </div>

        <div class="ytp__hero-content">

            <h2>Guía turístico</h2>

            <span class="ytp__hero-subtitle">
                Chaski Ñan · Yapita
            </span>

            @if($previewMode)

                <span class="ytp__-label">
                    Perfil de stración
                </span>

            @endif

            @if(!empty($guideProfile['professional_description']))

                <p>
                    {{ $guideProfile['professional_description'] }}
                </p>

            @endif

            @if($yearsExperience > 0)

                <div class="ytp__experience">

                    <i class="fa fa-calendar"></i>

                    {{ $yearsExperience }}

                    {{ $yearsExperience === 1
                        ? 'año de experiencia'
                        : 'años de experiencia' }}

                </div>

            @endif

            @if(!empty($guideProfile['can_travel']))

                <div class="ytp__experience">

                    <i class="fa fa-map-marker"></i>

                    Disponible para desplazarse

                </div>

            @endif

        </div>

    </header>

    <!-- ==========================================
         SUMMARY
    =========================================== -->

    <div class="ytp__stats">

        <div class="ytp__stat ytp__stat--routes">

            <i class="fa fa-map-o"></i>

            <strong>{{ $routes->count() }}</strong>

            <small>Rutas asociadas</small>

        </div>

        <div class="ytp__stat ytp__stat--documents">

            <i class="fa fa-file-text-o"></i>

            <strong>{{ $certifications->count() }}</strong>

            <small>
                {{ $previewMode && $Count > 0
                    ? 'Documentos de ejemplo'
                    : 'Documentos presentados' }}
            </small>

        </div>

        <div class="ytp__stat ytp__stat--verified">

            <i class="fa fa-shield"></i>

            <strong>{{ $verifiedCount }}</strong>

            <small>Verificados</small>

        </div>

    </div>

    <!-- ==========================================
         LANGUAGES AND SPECIALTIES
    =========================================== -->

    @if($languages->isNotEmpty() || $specialties->isNotEmpty())

        <section class="ytp__panel">

            @if($languages->isNotEmpty())

                <div class="ytp__information-group">

                    <h3>

                        <i class="fa fa-language"></i>

                        Idiomas

                    </h3>

                    <div class="ytp__tags">

                        @foreach($languages as $language)

                            <span class="ytp__tag">

                                {{ $languageLabels[$language]
                                    ?? $language }}

                            </span>

                        @endforeach

                    </div>

                </div>

            @endif

            @if($specialties->isNotEmpty())

                <div class="ytp__information-group">

                    <h3>

                        <i class="fa fa-compass"></i>

                        Especialidades declaradas

                    </h3>

                    <div class="ytp__tags">

                        @foreach($specialties as $specialty)

                            <span class="ytp__tag">

                                {{ $specialtyLabels[$specialty]
                                    ?? str_replace('_', ' ', $specialty) }}

                            </span>

                        @endforeach

                    </div>

                </div>

            @endif

        </section>

    @endif

    <!-- ==========================================
         CHASKI ÑAN ROUTES
    =========================================== -->

    <section class="ytp__panel">

        <div class="ytp__section-heading">

            <h3>

                <i class="fa fa-map-o"></i>

                Chaski Ñan asociados

            </h3>

            <span class="ytp__counter">
                {{ $routes->count() }}
            </span>

        </div>

        @if($routes->isNotEmpty())

            <div class="ytp__routes">

                @foreach($routes as $route)

                    <article class="ytp__route-card">

                        <div class="ytp__route-image">

                            @if(!empty($route['src']))

                                <img src="{{ $route['src'] }}"
                                     alt=""
                                     loading="lazy">

                            @else

                                <i class="fa fa-map-o"></i>

                            @endif

                        </div>

                        <div class="ytp__route-content">

                            <h4>
                                {{ $route['name'] ?? '' }}
                            </h4>

                            @if(!empty($route['route_url']))

                                <a href="{{ $route['route_url'] }}"
                                   class="ytp__route-link">

                                    Ver recorrido

                                    <i class="fa fa-angle-right"></i>

                                </a>

                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            <p class="ytp__empty">
                Todavía no tiene rutas asociadas.
            </p>

        @endif

    </section>

    <!-- ==========================================
         CERTIFICATIONS
    =========================================== -->

    <section class="ytp__panel">

        <div class="ytp__section-heading">

            <h3>

                <i class="fa fa-certificate"></i>

                Acreditaciones profesionales

            </h3>

            <span class="ytp__counter">
                {{ $certifications->count() }}
            </span>

        </div>

        @if($certificationGroups->isNotEmpty())

            <div class="ytp__certifications">

                @foreach($certificationGroups as $groupCode => $documents)

                    @php
                        $firstDocument = $documents->first();
                    @endphp

                    <details class="ytp__certification-group">

                        <summary class="ytp__certification-summary">

                            <div class="ytp__certificate-icon">

                                <i class="fa fa-file-text-o"></i>

                            </div>

                            <div class="ytp__certificate-heading">

                                <strong>

                                    {{ $firstDocument['certification_type_name']
                                        ?? 'Otros documentos' }}

                                </strong>

                                <small>

                                    {{ $documents->count() }}

                                    {{ $documents->count() === 1
                                        ? 'documento'
                                        : 'documentos' }}

                                </small>

                            </div>

                            <i class="fa fa-angle-down
                                      ytp__certificate-arrow"></i>

                        </summary>

                        <div class="ytp__certificate-list">

                            @foreach($documents as $document)

                                @php

                                    $is = $isDocument(
                                        $document
                                    );

                                    $isVerified = !$is
                                        && ($document['verification_status'] ?? '')
                                            === 'VERIFIED';

                                @endphp

                                <article class="ytp__certificate">

                                    <div class="ytp__certificate-data">

                                        <strong>

                                            {{ $document['modality_name']
                                                ?? $document['certification_type_name']
                                                ?? 'Documento profesional' }}

                                        </strong>

                                        @if(!$is && !empty($document['issuer']))

                                            <small>
                                                {{ $document['issuer'] }}
                                            </small>

                                        @endif

                                        @if(!empty($document['expires_on']))

                                            <small>

                                                Vencimiento:
                                                {{ $document['expires_on'] }}

                                            </small>

                                        @endif

                                    </div>

                                    <div class="ytp__certificate-status">

                                        @if($is)

                                            <span class="ytp__badge
                                                         ytp__badge--">
                                                stración
                                            </span>

                                        @elseif($isVerified)

                                            <span class="ytp__badge
                                                         ytp__badge--verified">

                                                <i class="fa fa-check-circle"></i>

                                                Verificado

                                            </span>

                                        @else

                                            <span class="ytp__badge
                                                         ytp__badge--pending">
                                                Presentado
                                            </span>

                                        @endif

                                    </div>

                                </article>

                            @endforeach

                        </div>

                    </details>

                @endforeach

            </div>

        @else

            <p class="ytp__empty">
                No hay acreditaciones profesionales disponibles
                para mostrar.
            </p>

        @endif

    </section>

</section>
