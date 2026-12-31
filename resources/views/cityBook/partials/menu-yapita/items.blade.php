<ul class="yapita-menu-aside__list
    {{ $depth > 0 ? 'yapita-menu-aside__list--nested' : '' }}">

    @foreach($items as $index => $item)

        @php

            $nodeId = $prefix . '-' . $index;

            $children = $item['children'] ?? [];

            $hasChildren = count($children) > 0;

            $expanded = $item['expanded']
                ?? ($depth === 0 && $defaultExpanded);

            $url = $item['url'] ?? null;

            $action = $item['action'] ?? null;

            $modal = $item['modal'] ?? null;

            $highlight = $item['highlight'] ?? false;

            $active = $item['active'] ?? false;

            $isLink = $url && !$action && !$modal;

        @endphp

        <li class="yapita-menu-aside__item">

            {{-- ======================================
                 GRUPO CON SUBMENÚS
            ======================================= --}}

            @if($hasChildren)

                <button
                    type="button"

                    class="yapita-menu-aside__group-toggle
                    {{ $depth > 0
                        ? 'yapita-menu-aside__group-toggle--nested'
                        : '' }}"

                    data-bs-toggle="collapse"

                    data-bs-target="#{{ $nodeId }}"

                    aria-controls="{{ $nodeId }}"

                    aria-expanded="{{ $expanded ? 'true' : 'false' }}"
                >

                    {{-- ICONO PRINCIPAL --}}

                    @if(!empty($item['icon']))

                        <i
                            class="{{ $item['icon'] }}
                            yapita-menu-aside__icon"

                            aria-hidden="true"
                        ></i>

                    @endif

                    {{-- CONTENIDO --}}

                    <span class="yapita-menu-aside__item-content">

                        <span>

                            {{ $item['label'] }}

                        </span>

                        @if(!empty($item['description']))

                            <small class="yapita-menu-aside__description">

                                {{ $item['description'] }}

                            </small>

                        @endif

                    </span>

                    {{-- ==================================
                         ICONO DE EXPANSIÓN
                         SOLO CUANDO EXISTEN HIJOS
                    =================================== --}}

                    <i
                        class="{{ $yapitaMenu['icons']['expand'] }}
                        yapita-menu-aside__chevron"

                        aria-hidden="true"
                    ></i>

                </button>

                {{-- ==================================
                     RENDERIZAR SUBMENÚ RECURSIVO
                =================================== --}}

                <div
                    id="{{ $nodeId }}"

                    class="collapse {{ $expanded ? 'show' : '' }}"
                >

                    @include(
                        'cityBook.partials.menu-yapita.items',
                        [
                            'items' => $children,
                            'prefix' => $nodeId,
                            'depth' => $depth + 1,
                            'defaultExpanded' => false
                        ]
                    )

                </div>

            @else

                {{-- ======================================
                     ELEMENTO FINAL SIN SUBMENÚS
                ======================================= --}}

                @if($isLink)

                    {{-- ENLACE NORMAL --}}

                    <a
                        href="{{ $url }}"

                        class="yapita-menu-aside__link
                        {{ $highlight
                            ? 'yapita-menu-aside__link--highlight'
                            : '' }}
                        {{ $active
                            ? 'yapita-menu-aside__link--active'
                            : '' }}"

                        @if($active)
                            aria-current="page"
                        @endif
                    >

                        @else

                            {{-- BOTÓN CON EVENTO O MODAL --}}

                            <button
                                type="button"

                                class="yapita-menu-aside__link
                        {{ $highlight
                            ? 'yapita-menu-aside__link--highlight'
                            : '' }}
                        {{ $active
                            ? 'yapita-menu-aside__link--active'
                            : '' }}"

                                data-yapita-menu-key="{{ $item['key'] ?? '' }}"

                                data-yapita-menu-action="{{ $action
                            ?? $item['key']
                            ?? 'item' }}"

                                data-yapita-menu-url="{{ $url }}"

                                data-yapita-menu-modal="{{ $modal }}"
                            >

                                @endif

                                {{-- ICONO PRINCIPAL --}}

                                @if(!empty($item['icon']))

                                    <i
                                        class="{{ $item['icon'] }}
                            yapita-menu-aside__icon"

                                        aria-hidden="true"
                                    ></i>

                                @endif

                                {{-- CONTENIDO DEL ELEMENTO FINAL --}}

                                <span class="yapita-menu-aside__item-content">

                        <span>

                            {{ $item['label'] }}

                        </span>

                        @if(!empty($item['description']))

                                        <small class="yapita-menu-aside__description">

                                {{ $item['description'] }}

                            </small>

                                    @endif

                    </span>

                            {{--
                                NO MOSTRAR CHEVRON.

                                Este elemento no tiene hijos,
                                independientemente de su profundidad.
                            --}}

                            @if($isLink)

                    </a>

                    @else

                        </button>

                @endif

            @endif

        </li>

    @endforeach

</ul>
