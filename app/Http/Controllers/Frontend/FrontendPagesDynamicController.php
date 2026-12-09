<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendBaseController;
use App\Models\FrontendCityBookManager;
use App\Models\LanguageConfigManager;
use App\Services\BusinessAppService;
use Illuminate\Support\Facades\Auth;

class FrontendPagesDynamicController extends FrontendBaseController
{
    const LAYOUT_MAIN = 'cityBook';
    const LAYOUT_PRESENTATION_CARD = 'presentationCard';

    const PROJECT_NAME_FOLDER = 'managerSystemTest';

    const ACCESS_PUBLIC = 'PUBLIC';
    const ACCESS_PRIVATE = 'PRIVATE';

    const STATUS_ACTIVE = 'ACTIVE';
    const STATUS_INACTIVE = 'INACTIVE';

    public $modelInit = null;
    public $modelInitLanguage = null;

    public function __construct(BusinessAppService $service)
    {
        $this->modelInit = new FrontendCityBookManager();
        $this->modelInitLanguage = new LanguageConfigManager();
        $this->serviceUser = $service;
    }

    /**
     * Renderiza una página dinámica según su slug,
     * idioma, estado, permisos y recursos configurados.
     */
    public function renderDynamicPage(
        $language = 'es',
        $slug = ''
    )
    {
        $languageManager = $this->modelInitLanguage
            ->managerLanguagePage($language);

        $language = $languageManager['language'];

        // Obtener configuración de la página.
        $dynamicPage = $this->getDynamicPage($slug);
        // Validar existencia y estado.
        if (
            !$dynamicPage ||
            $dynamicPage['status'] !== self::STATUS_ACTIVE
        ) {
            abort(404);
        }

        // Validar tipo de acceso.
        if (
            $dynamicPage['access_type'] === self::ACCESS_PRIVATE
            && !Auth::check()
        ) {
            abort(403, 'Debes iniciar sesión.');
        }

        // Configuración principal del frontend.
        $paramsSend = $this->modelInit->getParamsPage([
            'page' => $dynamicPage['page'],
            'paramsRequest' => [
                'language' => $language
            ]
        ]);

        // Configuración dinámica.
        $paramsSend['dynamicPage'] = $dynamicPage;

        $renderView = self::LAYOUT_MAIN
            . '.web.dynamic-page';

        return view($renderView, $paramsSend);
    }

    /**
     * Obtiene una página dinámica por su slug.
     */
    private function getDynamicPage($slug)
    {
        $pages = $this->getDynamicPages();
        return $pages[$slug] ?? null;
    }

    /**
     * Configuración temporal de páginas dinámicas.
     *
     * Posteriormente esta información será obtenida
     * desde la base de datos.
     */
    private function getDynamicPages()
    {
        $bookBaseUrl = asset(
                'public/uploads/aya-rondin-2da-edicion/book-data'
            ) . '/';
        return [

            'aya-rondin-2-edicion' => [

                'id' => 1,
                'page' => 'shopBusinessResource',
                'name' => 'Recursos para empresas',
                'slug' => 'recursos',

                'description' => 'Recursos y herramientas para empresas.',

                'access_type' => self::ACCESS_PUBLIC,

                'status' => self::STATUS_ACTIVE,

                // ==============================
                // RECURSOS CSS
                // ==============================

                'resources' => [

                    'css' => [

                        [
                            'type' => 'URL',
                            'source' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
                            'enabled' => true
                        ],

                        [
                            'type' => 'URL',
                            'source' => 'https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css',
                            'enabled' => true
                        ],

                        [
                            'type' => 'URL',
                            'source' => 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css',
                            'enabled' => true
                        ],

                        [
                            'type' => 'INLINE',
                            'enabled' => true,
                            'content' => <<<'CSS'

/* ==========================================
   DYNAMIC BOOK VIEWER
   ========================================== */

.dynamic-book {
padding-top: 17px;
    padding-bottom: 17px;

    --book-background: #ede8e1;
    --book-color: #ffffff;
    --book-border: #404040;

    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    height: calc(100dvh - 120px);
    min-height: 320px;
    background: var(--book-background);
    color: var(--book-color);
    overflow: hidden;
    box-sizing: border-box;
}

/* ==========================================
   CAROUSEL
   ========================================== */

.dynamic-book__carousel {
    position: relative;
    flex: 1;
    min-height: 0;
    width: 100%;
    overflow: hidden;
}

.dynamic-book__carousel .carousel-inner {
    height: 100%;
    width: 100%;
}

.dynamic-book__carousel .carousel-item {
    height: 100%;
    width: 100%;
}

.dynamic-book__page {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    width: 100%;
    padding: 8px 55px;
    box-sizing: border-box;
}

.dynamic-book__image {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    user-select: none;
    -webkit-user-drag: none;
}

/* ==========================================
   HEADER
   ========================================== */

.dynamic-book__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 8px 15px;
    border-bottom: 1px solid var(--book-border);
    flex-shrink: 0;
}

.dynamic-book__title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    font-weight: 600;
    margin: 0;
    color: #ffffff;
}

/* ==========================================
   NAVIGATION
   ========================================== */

.dynamic-book__navigation {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 5;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 42px;
    height: 60px;

    border: none;
    border-radius: 8px;

    background: rgba(0, 0, 0, .55);
    color: #ffffff;
    font-size: 25px;
    cursor: pointer;

    transition: background .2s ease;
}

.dynamic-book__navigation:hover {
    background: rgba(0, 0, 0, .9);
}

.dynamic-book__navigation--prev {
    left: 8px;
}

.dynamic-book__navigation--next {
    right: 8px;
}

.dynamic-book__navigation:disabled {
    opacity: .2;
    cursor: default;
}

/* ==========================================
   TOOLBAR
   ========================================== */

.dynamic-book__toolbar {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    padding: 8px 12px;
    border-top: 1px solid var(--book-border);
    flex-shrink: 0;
}

.dynamic-book__button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;

    border: none;
    border-radius: 6px;

    background: transparent;
    color: #ffffff;
    font-size: 18px;
    cursor: pointer;
}

.dynamic-book__button:hover {
    background: rgba(255, 255, 255, .12);
    color: #ffffff;
}

.dynamic-book__button:disabled {
    opacity: .3;
    cursor: default;
}

.dynamic-book__counter {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
    white-space: nowrap;
}

.dynamic-book__page-input {
    width: 55px;
    height: 32px;
    text-align: center;
    background: #303134;
    color: #ffffff;
    border: 1px solid #555555;
    border-radius: 5px;
    outline: none;
}

/* ==========================================
   PROGRESS
   ========================================== */

.dynamic-book__progress {
    padding: 0 15px 10px;
    flex-shrink: 0;
}

.dynamic-book__range {
    display: block;
    width: 100%;
    height: 5px;
    margin: 0;
    cursor: pointer;
    accent-color: #ffffff;
}

/* ==========================================
   EMPTY STATE
   ========================================== */

.dynamic-book__empty {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    padding: 20px;
    text-align: center;
    color: #aaaaaa;
}

/* ==========================================
   FULLSCREEN
   ========================================== */

.dynamic-book:fullscreen,
.dynamic-book:-webkit-full-screen {
    width: 100%;
    height: 100dvh;
    min-height: 0;
    max-height: none;
}

.dynamic-book--fullscreen {
    position: fixed;
    inset: 0;
    z-index: 99999;
    width: 100%;
    height: 100dvh;
    min-height: 0;
}

body.dynamic-book-body--locked {
    overflow: hidden !important;
}

/* ==========================================
   MOBILE
   ========================================== */

@media (max-width: 767px) {
.dynamic-book__image {
    object-fit: cover !important;
}
    .dynamic-book {
        height: calc(100dvh - 100px);
    }

    .dynamic-book__page {
        padding: 3px;
    }

    .dynamic-book__navigation {
        width: 32px;
        height: 48px;
        font-size: 20px;
    }

    .dynamic-book__navigation--prev {
        left: 3px;
    }

    .dynamic-book__navigation--next {
        right: 3px;
    }

    .dynamic-book__toolbar {
        gap: 8px;
        padding: 6px;
    }

    .dynamic-book__title {
        font-size: 13px;
    }

    .dynamic-book:fullscreen,
    .dynamic-book--fullscreen {
        height: 100dvh;
    }

}

CSS
                        ]
                    ],

                    // ==============================
                    // RECURSOS JAVASCRIPT
                    // ==============================

                    'js' => [

                        [
                            'type' => 'URL',
                            'source' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
                            'enabled' => true
                        ],

                        [
                            'type' => 'URL',
                            'source' => 'https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js',
                            'enabled' => true
                        ],

                        [
                            'type' => 'INLINE',
                            'enabled' => true,
                            'content' => <<<'JS'

class DynamicBookViewer {

    constructor(selector, options = {}) {

        this.$element = $(selector);

        this.options = $.extend(true, {
            title: 'Libro digital',
            images: [],
            startPage: 1,
            keyboard: true,
            touch: true
        }, options);

        this.currentPage = 1;
        this.totalPages = this.options.images.length;

        this.carousel = null;

        if (this.$element.length) {
            this.init();
        }
    }

    // ==========================================
    // INITIALIZATION
    // ==========================================

    init() {

        this.cacheElements();
        this.renderPages();
        this.initCarousel();
        this.bindEvents();
        this.updateNavigation();

        return this;
    }

    cacheElements() {

        this.$carousel = this.$element.find(
            '[data-role="carousel"]'
        );

        this.$carouselInner = this.$element.find(
            '[data-role="carousel-inner"]'
        );

        this.$title = this.$element.find(
            '[data-role="title"]'
        );

        this.$currentPage = this.$element.find(
            '[data-role="current-page"]'
        );

        this.$totalPages = this.$element.find(
            '[data-role="total-pages"]'
        );

        this.$range = this.$element.find(
            '[data-role="page-range"]'
        );

        this.$title.text(this.options.title);

        return this;
    }

    // ==========================================
    // RENDER PAGES
    // ==========================================

    renderPages() {

        const self = this;

        this.$carouselInner.empty();

        if (!this.totalPages) {

            this.$carouselInner.append(
                $('<div>', {
                    class: 'dynamic-book__empty',
                    text: 'No existen páginas disponibles.'
                })
            );

            return this;
        }

        this.currentPage = Math.max(
            1,
            Math.min(
                this.totalPages,
                parseInt(this.options.startPage, 10) || 1
            )
        );

        $.each(this.options.images, function (index, url) {

            const page = index + 1;

            const $item = $('<div>', {
                class: 'carousel-item'
            });

            if (page === self.currentPage) {
                $item.addClass('active');
            }

            const $page = $('<div>', {
                class: 'dynamic-book__page'
            });

            const $image = $('<img>', {
                class: 'dynamic-book__image',
                src: url,
                alt: 'Página ' + page,
                loading: page === self.currentPage
                    ? 'eager'
                    : 'lazy',
                decoding: 'async',
                draggable: false
            });

            $image.on('error', function () {

                $(this).hide();

                $page.append(
                    $('<div>', {
                        class: 'dynamic-book__empty',
                        text: 'No se pudo cargar la página ' + page
                    })
                );

            });

            $page.append($image);
            $item.append($page);

            self.$carouselInner.append($item);

        });

        return this;
    }

    // ==========================================
    // BOOTSTRAP CAROUSEL
    // ==========================================

    initCarousel() {

        if (!this.totalPages) {
            return this;
        }

        this.carousel = bootstrap.Carousel.getOrCreateInstance(
            this.$carousel[0],
            {
                interval: false,
                ride: false,
                keyboard: this.options.keyboard,
                touch: this.options.touch,
                wrap: false
            }
        );

        return this;
    }

    // ==========================================
    // EVENTS
    // ==========================================

    bindEvents() {

        const self = this;

        this.$element
            .off('.dynamicBook')
            .on(
                'click.dynamicBook',
                '[data-action]',
                function () {

                    const action = $(this).data('action');

                    switch (action) {

                        case 'prev':
                            self.prev();
                            break;

                        case 'next':
                            self.next();
                            break;

                        case 'first':
                            self.goToPage(1);
                            break;

                        case 'last':
                            self.goToPage(self.totalPages);
                            break;

                        case 'fullscreen':
                            self.toggleFullscreen();
                            break;

                    }

                }
            )
            .on(
                'change.dynamicBook',
                '[data-role="current-page"]',
                function () {

                    self.goToPage($(this).val());

                }
            )
            .on(
                'change.dynamicBook',
                '[data-role="page-range"]',
                function () {

                    self.goToPage($(this).val());

                }
            )
            .on(
                'keydown.dynamicBook',
                '[data-role="current-page"]',
                function (event) {

                    if (event.key === 'Enter') {

                        event.preventDefault();

                        self.goToPage($(this).val());

                        $(this).blur();
                    }

                }
            );

        this.$carousel[0].addEventListener(
            'slid.bs.carousel',
            function (event) {

                self.currentPage = event.to + 1;

                self.updateNavigation();

            }
        );

        $(document)
            .off('fullscreenchange.dynamicBook webkitfullscreenchange.dynamicBook')
            .on(
                'fullscreenchange.dynamicBook webkitfullscreenchange.dynamicBook',
                function () {

                    self.updateFullscreenIcon();

                }
            );

        $(document)
            .off('keydown.dynamicBook')
            .on('keydown.dynamicBook', function (event) {

                if (event.key === 'Escape') {
                    self.exitFallbackFullscreen();
                }

            });

        return this;
    }

    // ==========================================
    // NAVIGATION
    // ==========================================

    prev() {

        if (this.carousel) {
            this.carousel.prev();
        }

        return this;
    }

    next() {

        if (this.carousel) {
            this.carousel.next();
        }

        return this;
    }

    goToPage(page) {

        if (!this.carousel) {
            return this;
        }

        page = parseInt(page, 10);

        if (Number.isNaN(page)) {
            page = this.currentPage;
        }

        page = Math.max(
            1,
            Math.min(page, this.totalPages)
        );

        if (page === this.currentPage) {

            this.updateNavigation();

            return this;
        }

        this.carousel.to(page - 1);

        return this;
    }

    updateNavigation() {

        const currentPage = this.totalPages
            ? this.currentPage
            : 0;

        this.$currentPage
            .attr('min', this.totalPages ? 1 : 0)
            .attr('max', this.totalPages)
            .prop('disabled', !this.totalPages)
            .val(currentPage);

        this.$totalPages.text(this.totalPages);

        this.$range
            .attr('min', this.totalPages ? 1 : 0)
            .attr('max', this.totalPages)
            .prop('disabled', this.totalPages <= 1)
            .val(currentPage);

        this.$element
            .find('[data-action="prev"], [data-action="first"]')
            .prop(
                'disabled',
                !this.totalPages || currentPage <= 1
            );

        this.$element
            .find('[data-action="next"], [data-action="last"]')
            .prop(
                'disabled',
                !this.totalPages || currentPage >= this.totalPages
            );

        return this;
    }

    // ==========================================
    // FULLSCREEN
    // ==========================================

    async toggleFullscreen() {

        const element = this.$element[0];

        const fullscreenElement =
            document.fullscreenElement ||
            document.webkitFullscreenElement;

        if (fullscreenElement === element) {

            if (document.exitFullscreen) {

                await document.exitFullscreen();

            } else if (document.webkitExitFullscreen) {

                document.webkitExitFullscreen();

            }

            return;
        }

        if (
            this.$element.hasClass(
                'dynamic-book--fullscreen'
            )
        ) {

            this.exitFallbackFullscreen();

            return;
        }

        try {

            if (element.requestFullscreen) {

                await element.requestFullscreen();

                return;
            }

            if (element.webkitRequestFullscreen) {

                element.webkitRequestFullscreen();

                return;
            }

        } catch (error) {

            console.warn('[DynamicBookViewer]', error);

        }

        // Alternativa para navegadores sin Fullscreen API.

        this.$element.addClass(
            'dynamic-book--fullscreen'
        );

        $('body').addClass(
            'dynamic-book-body--locked'
        );

        this.updateFullscreenIcon();
    }

    exitFallbackFullscreen() {

        this.$element.removeClass(
            'dynamic-book--fullscreen'
        );

        $('body').removeClass(
            'dynamic-book-body--locked'
        );

        this.updateFullscreenIcon();

        return this;
    }

    updateFullscreenIcon() {

        const isFullscreen = Boolean(
            document.fullscreenElement === this.$element[0] ||
            document.webkitFullscreenElement === this.$element[0] ||
            this.$element.hasClass('dynamic-book--fullscreen')
        );

        this.$element
            .find('[data-action="fullscreen"] i')
            .toggleClass('bi-arrows-fullscreen', !isFullscreen)
            .toggleClass('bi-fullscreen-exit', isFullscreen);

        return this;
    }

}


// ==========================================
// BOOK CONFIGURATION
// ==========================================

$(function () {

    const bookConfig = {

        title: 'Aya Rondín - Segunda edición',

        startPage: 1,

        keyboard: true,

        touch: true,

        images: [

            'Aya canciones-01.png',
            'Aya canciones-02.png',
            'Aya canciones-03.png',
            'Aya canciones-04.png',
            'Aya canciones-05.png',
            'Aya canciones-06.png',
            'Aya canciones-07.png',
            'Aya canciones-08.png',
            'Aya canciones-09.png',
            'Aya canciones-10.png',
            'Aya canciones-11.png',
            'Aya canciones-12.png',
            'Aya canciones-13.png',
            'Aya canciones-14.png',
            'Aya canciones-15.png',
            'Aya canciones-16.png',
            'Aya canciones-17.png',
            'Aya canciones-18.png',
            'Aya canciones-19.png',
            'Aya canciones-20.png',
            'Aya canciones-21.png',
            'Aya canciones-22.png',
            'Aya canciones-23.png',
            'Aya canciones-24.png',
            'Aya canciones-25.png',
            'Aya canciones-26.png',
            'Aya canciones-27.png',
            'Aya canciones-28.png',
            'Aya canciones-29.png',
            'Aya canciones-30.png',
            'Aya canciones-31.png',
            'Aya canciones-32.png',
            'Aya canciones-33.png',
            'Aya canciones-34.png',
            'Aya canciones-35.png',
            'Aya canciones-36.png',
            'Aya canciones-37.png',
            'Aya canciones-38.png'

        ]

    };

    const baseUrl = new URL(
        $('#dynamic-book-viewer').attr('data-base-url'),
        document.baseURI
    );

    bookConfig.images = bookConfig.images.map(
        filename => new URL(filename, baseUrl).href
    );

    window.dynamicBookViewer = new DynamicBookViewer(
        '#dynamic-book-viewer',
        bookConfig
    );

});

JS
                        ]

                    ]

                ],

                // ==============================
                // CONTENIDO PRINCIPAL HTML
                // ==============================
                'html_content' => <<<HTML

<section
    id="dynamic-book-viewer"
    class="dynamic-book"
    data-base-url="{$bookBaseUrl}"
>

    <!-- HEADER -->

    <header class="dynamic-book__header">

        <h1 class="dynamic-book__title">
            <i class="bi bi-book"></i>
            <span data-role="title"></span>
        </h1>

        <button
            type="button"
            class="dynamic-book__button"
            data-action="fullscreen"
            title="Pantalla completa"
            aria-label="Pantalla completa"
        >
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

    </header>


    <!-- CAROUSEL -->

    <div
        id="dynamic-book-carousel"
        class="carousel slide dynamic-book__carousel"
        data-role="carousel"
        tabindex="0"
        aria-label="Páginas del libro"
    >

        <div
            class="carousel-inner"
            data-role="carousel-inner"
        ></div>

        <button
            type="button"
            class="dynamic-book__navigation dynamic-book__navigation--prev"
            data-action="prev"
            aria-label="Página anterior"
        >
            <i class="bi bi-chevron-left"></i>
        </button>

        <button
            type="button"
            class="dynamic-book__navigation dynamic-book__navigation--next"
            data-action="next"
            aria-label="Página siguiente"
        >
            <i class="bi bi-chevron-right"></i>
        </button>

    </div>


    <!-- TOOLBAR -->

    <footer class="dynamic-book__toolbar">

        <button
            type="button"
            class="dynamic-book__button"
            data-action="first"
            title="Primera página"
            aria-label="Primera página"
        >
            <i class="bi bi-chevron-double-left"></i>
        </button>

        <button
            type="button"
            class="dynamic-book__button"
            data-action="prev"
            title="Página anterior"
            aria-label="Página anterior"
        >
            <i class="bi bi-chevron-left"></i>
        </button>

        <div class="dynamic-book__counter">

            <span>Página</span>

            <input
                type="number"
                class="dynamic-book__page-input"
                data-role="current-page"
                aria-label="Número de página"
                value="1"
                min="1"
            >

            <span>de</span>

            <span data-role="total-pages">0</span>

        </div>

        <button
            type="button"
            class="dynamic-book__button"
            data-action="next"
            title="Página siguiente"
            aria-label="Página siguiente"
        >
            <i class="bi bi-chevron-right"></i>
        </button>

        <button
            type="button"
            class="dynamic-book__button"
            data-action="last"
            title="Última página"
            aria-label="Última página"
        >
            <i class="bi bi-chevron-double-right"></i>
        </button>

    </footer>


    <!-- PROGRESS -->

    <div class="dynamic-book__progress">

        <input
            type="range"
            class="dynamic-book__range"
            data-role="page-range"
            aria-label="Seleccionar página"
            min="1"
            max="1"
            value="1"
            step="1"
        >

    </div>

</section>

HTML

            ]

        ];
    }
}
