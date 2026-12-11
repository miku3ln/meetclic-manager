<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendBaseController;
use App\Models\FrontendCityBookManager;
use App\Models\LanguageConfigManager;
use App\Models\Rondin\RondinGrouping;
use App\Models\Rondin\RondinInstrument;
use App\Models\Rondin\RondinScore;
use App\Models\Rondin\RondinScoreImage;
use App\Models\Rondin\RondinTuning;
use App\Services\BusinessAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
     * Recupera una imagen almacenada de una partitura.
     *
     * Valida:
     * - Existencia del registro.
     * - Propietario de la partitura.
     * - Existencia del archivo físico.
     *
     * @param int $id
     * @return mixed
     */
    public function getImage(int $id)
    {
        $step = 1;
        $stepName = 'GET_IMAGE';

        try {

            // ==========================================
            // STEP 1 - GET IMAGE
            // ==========================================

            $image = RondinScoreImage::query()
                ->where('id', $id)
                ->first();

            if (!$image) {

                return response()->json([
                    'success' => false,
                    'msj' => 'Imagen no encontrada.',
                    'data' => [],
                    'step' => $step,
                    'stepName' => $stepName
                ], 404);
            }

            // ==========================================
            // STEP 2 - VALIDATE STORAGE
            // ==========================================

            $step = 2;
            $stepName = 'VALIDATE_STORAGE';

            $storage = Storage::disk($image->disk);

            // ==========================================
            // STEP 3 - VALIDATE FILE
            // ==========================================

            $step = 3;
            $stepName = 'VALIDATE_FILE';

            if (!$storage->exists($image->file_path)) {

                return response()->json([
                    'success' => false,
                    'msj' => 'El archivo físico no existe.',
                    'data' => [],
                    'step' => $step,
                    'stepName' => $stepName
                ], 404);
            }

            // ==========================================
            // STEP 4 - RETURN IMAGE
            // ==========================================

            $step = 4;
            $stepName = 'RETURN_IMAGE';

            return $storage->response(

                $image->file_path,

                null,

                [
                    'Content-Type' => $image->mime_type,
                    'Cache-Control' => 'private, no-cache',
                    'X-Content-Type-Options' => 'nosniff'
                ]

            );

        } catch (\Throwable $e) {


            return response()->json([

                'success' => false,

                'msj' => 'No se pudo recuperar la imagen.',

                'data' => [],

                'step' => $step,

                'stepName' => $stepName,

                'errors' => [
                    'image' => [
                        config('app.debug')
                            ? $e->getMessage()
                            : 'Error recuperando la imagen.'
                    ]
                ]

            ], 500);
        }
    }
    public function rondinManager(
        $language = 'es',
    )
    {
        $languageManager = $this->modelInitLanguage
            ->managerLanguagePage($language);

        $language = $languageManager['language'];


        // Configuración principal del frontend.
        $paramsSend = $this->modelInit->getParamsPage([
            'page' => "rondin-manager",
            'paramsRequest' => [
                'language' => $language
            ]
        ]);

        $modelRondinScore = new RondinScore();
        $renderView = self::LAYOUT_MAIN
            . '.web.rondin-manager';
        $paramsSend["dataManagerPage"]["configProcessCurrent"] = $modelRondinScore->getRondinConfiguration();
        $scoreId = request()->query('id');
        if(!$scoreId){
            $scoreId=-1;
        }
        $paramsSend["dataManagerPage"]["dataGetSave"] = $modelRondinScore->getDataByParent(["id"=>$scoreId]);
        return view($renderView, $paramsSend);
    }

    public function rondinManagerSave(Request $request
    )
    {
        $model = new RondinScore();

        $result = $model->saveDataByParent([
            'attributesPost' =>
                $request->input(
                    'attributesPost',
                    $request->all()
                )
        ]);

        $status = 200;
        return response()->json(
            $result
        );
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

            ],
            'plugin-rondin' => [
                'id' => 2,
                'page' => 'shopBusinessResource',
                'name' => 'Plugin Rondín',
                'slug' => 'plugin-rondin',
                'description' => 'Editor y visor de tablaturas de rondín andino.',
                'access_type' => self::ACCESS_PUBLIC,
                'status' => self::STATUS_ACTIVE,
                'resources' => [
                    'css' => [
                        ['type' => 'INLINE', 'enabled' => true, 'content' => <<<'CSS'
.rondin-editor{--cells:24;color:#38261d;background:#f5f1ea;padding:12px;font-family:system-ui}.rondin-editor button,.rondin-editor input,.rondin-editor select{font:inherit;border:1px solid #c8bba9;border-radius:5px;padding:5px;background:white;color:#38261d}.rondin-editor__toolbar,.rondin-editor__tools,.rondin-editor__row-controls{display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin:8px 0}.rondin-editor__toolbar input[type=number],.rondin-editor__row-controls input{width:65px}.rondin-editor__scroll{overflow-x:auto}.rondin-editor__paper{min-width:720px;background:white;padding:16px}.rondin-editor__paper h2{text-align:center}.rondin-editor__cap{text-align:center;background:#bfa17d;border:1px solid #65452e;border-radius:22px 22px 0 0;padding:14px}.rondin-editor__instrument,.rondin-editor__grid,.rondin-editor__groups{display:grid;grid-template-columns:repeat(var(--cells),minmax(0,1fr))}.rondin-editor__hole{text-align:center;border:1px solid #bfa17d;background:#e5d6bf;padding:2px}.rondin-editor__hole i{display:block;height:10px;background:#4e3526;margin:2px}.rondin-editor__groups span{text-align:center;border:1px solid #bfa17d}.rondin-editor__cell{min-height:48px;border:0!important;border-left:1px dotted #ddd!important;border-radius:0!important;padding:0!important;font-size:18px!important;white-space:nowrap}.rondin-editor__cell.is-group{border-left:2px dotted #987d60!important}.rondin-editor__row{border-bottom:1px solid #ddd}.rondin-editor__row-controls{font-size:12px}.rondin-editor .is-playing,.rondin-editor .is-selected{background:#f2cf83!important}.rondin-editor__images{position:relative;height:240px;border:1px dashed #bfa17d;margin-top:12px}.rondin-editor__image{position:absolute;width:120px;touch-action:none;cursor:move}.rondin-editor__image img{width:100%;max-height:150px;object-fit:contain}.rondin-editor__image button{position:absolute;right:0;top:0}@media print{.rondin-editor__toolbar,.rondin-editor__tools,.rondin-editor__row-controls,.rondin-editor [data-action],.rondin-editor>label,.rondin-editor__image button{display:none!important}.rondin-editor__paper{min-width:0}.rondin-editor__scroll{overflow:visible}}

/* Vista de partitura */
.rondin-editor__author{text-align:center;margin:0 0 12px;font-size:14px}
.rondin-editor__grid{position:relative}
.rondin-editor__repeat{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;font-weight:bold;background:#fff}
.rondin-editor [aria-pressed=true]{background:#38261d;color:white}
.rondin-editor--view .rondin-editor__tools,.rondin-editor--view .rondin-editor__row-controls,.rondin-editor--view [data-action=add],.rondin-editor--view [data-action=save],.rondin-editor--view [data-action=load],.rondin-editor--view [data-action=export],.rondin-editor--view [data-role=title],.rondin-editor--view [data-role=author],.rondin-editor--view>label,.rondin-editor--view .rondin-editor__image button{display:none!important}
.rondin-editor--view .rondin-editor__paper{min-width:0;max-width:650px;margin:auto;padding:24px 12px;color:#38170e}
.rondin-editor--view .rondin-editor__paper h2{font-family:Georgia,serif;font-style:italic;font-weight:bold;font-size:clamp(24px,5vw,42px)}
.rondin-editor--view .rondin-editor__row{border:0}
.rondin-editor--view .rondin-editor__cell{pointer-events:none;border-left:0!important;min-height:42px;font-size:clamp(12px,3vw,24px)!important;background:transparent}
.rondin-editor--view .rondin-editor__cell.is-group{border-left:2px dotted #9b7668!important}
.rondin-editor--view .rondin-editor__grid{border-right:2px dotted #9b7668}
.rondin-editor--view .rondin-editor__hole small{display:none}
.rondin-editor--view .rondin-editor__hole{padding:0;min-width:0}
.rondin-editor--view .rondin-editor__images{border:0}
.rondin-editor--view .rondin-editor__images:empty{display:none}
.rondin-editor--view .rondin-editor__image{cursor:default;touch-action:auto}
@media print{.rondin-editor [data-role=status]{display:none!important}.rondin-editor__images{border:0}.rondin-editor__images:empty{display:none}}

CSS
                        ]
                    ],
                    'js' => [
                        ['type' => 'INLINE', 'enabled' => true, 'content' => <<<'JS'
(function($){
'use strict';
class RondinEditor {
 constructor(selector, options={}) {
 this.$root=$(selector); this.options=$.extend(true,{groups:8,cellsPerGroup:3,bpm:90,tuning:'Em',noteMap:{},storageKey:'rondin-v2',initialRows:4},options);
 this.total=this.options.groups*this.options.cellsPerGroup; this.rows=[]; this.images=[]; this.tool='blow'; this.run=0; this.playing=false; this.mode='edit'; this.init();
 }
 init(){this.$root.html(`<div class="rondin-editor__toolbar"><button type="button" data-action="edit" aria-pressed="true">✎ Editar</button><button type="button" data-action="view" aria-pressed="false">◉ Ver</button><input data-role="title" placeholder="Título"><input data-role="author" placeholder="Autor"><label>BPM <input data-role="bpm" type="number" min="30" max="240" value="${this.options.bpm}"></label><button data-action="play">▶ Play</button><button data-action="stop">■ Stop</button><button data-action="save">Guardar</button><button data-action="load">Abrir</button><button data-action="export">JSON</button><button data-action="print">Imprimir</button></div><div class="rondin-editor__tools"></div><div class="rondin-editor__scroll"><div class="rondin-editor__paper"><h2 data-role="heading">Nueva melodía</h2><p class="rondin-editor__author" data-role="author-heading"></p><div data-role="instrument"></div><div data-role="rows"></div><button data-action="add">＋ Agregar fila</button><div data-role="images" class="rondin-editor__images"></div></div></div><label>Imagen / QR <input type="file" accept="image/png,image/jpeg,image/webp" data-role="image"></label><p data-role="status" aria-live="polite"></p>`);
 const tools={blow:'↓ Soplar',draw:'↑ Inhalar', 'blow-slide':'↓→ Soplar y mover','draw-slide':'←↑ Inhalar y mover',repeat:'[×2] Repetir',rest:'— Silencio'};
 Object.entries(tools).forEach(([k,v])=>this.$root.find('.rondin-editor__tools').append($('<button>',{type:'button',draggable:true,'data-tool':k,text:v}))); this.$root.find('[data-tool="blow"]').addClass('is-selected');
 this.renderInstrument(); for(let i=0;i<this.options.initialRows;i++)this.rows.push(this.newRow()); this.bindEvents(); this.renderRows(); this.setMode(this.options.mode||'edit'); }
 setMode(mode){this.mode=mode==='view'?'view':'edit';this.$root.toggleClass('rondin-editor--view',this.mode==='view');this.$root.find('[data-action="edit"]').attr('aria-pressed',String(this.mode==='edit'));this.$root.find('[data-action="view"]').attr('aria-pressed',String(this.mode==='view'));return this;}
 newRow(){return {type:'rest',cell:1,count:1,register:'normal',beats:1,target:2,start:1,end:1};}
 renderInstrument(){let $i=this.$root.find('[data-role="instrument"]').empty(); let $body=$('<div class="rondin-editor__instrument">'); for(let i=1;i<=this.total;i++)$body.append($('<div class="rondin-editor__hole">').attr('data-hole',i).append('<i></i><i></i>').append($('<small>').text(i))); $i.append($('<div class="rondin-editor__cap">').text('Rondín · '+this.options.tuning),$body); let $g=$('<div class="rondin-editor__groups">'); for(let i=1;i<=this.options.groups;i++)$g.append($('<span>').text(i)); $g.css('grid-template-columns',`repeat(${this.options.groups},1fr)`); $i.append($g); this.$root[0].style.setProperty('--cells',this.total); }
 symbol(r){return ({blow:'↓',draw:'↑','blow-slide':'↓→','draw-slide':'←↑',repeat:'×'+r.count,rest:'—'})[r.type]||'—';}
 renderRows(){let $list=this.$root.find('[data-role="rows"]').empty(); this.rows.forEach((r,i)=>{let $row=$('<div class="rondin-editor__row">').attr('data-row',i); let $grid=$('<div class="rondin-editor__grid">'); for(let c=1;c<=this.total;c++){let $cell=$('<button type="button" class="rondin-editor__cell">').attr({'data-cell':c,'aria-label':`Fila ${i+1}, celda ${c}`}); if((c-1)%this.options.cellsPerGroup===0)$cell.addClass('is-group'); if(r.cell===c&&r.type!=='repeat'&&r.type!=='rest')$cell.text((r.count>1?r.count:'')+this.symbol(r)+(r.register==='low'?'ₗ':r.register==='high'?'ʰ':'')); $grid.append($cell);} let $controls=$('<div class="rondin-editor__row-controls">').append($('<b>').text(i+1+' · '+this.symbol(r))); const field=(key,values)=>{let $s=$('<select>').attr('data-field',key); values.forEach(([v,t])=>$s.append($('<option>').val(v).text(t))); return $s.val(String(r[key]));}; const num=(key,min,max)=>$('<input type="number">').attr({'data-field':key,min,max,title:key,'aria-label':key}).val(r[key]); $controls.append(field('type',[['rest','Silencio'],['blow','Soplar'],['draw','Inhalar'],['blow-slide','Soplar →'],['draw-slide','Inhalar ←'],['repeat','Repetir']])); if(r.type==='repeat')$controls.append(' Desde ',num('start',1,i||1),' hasta ',num('end',1,i||1),' veces ',num('count',2,16)); else $controls.append(field('register',[['normal','Normal'],['low','Grave'],['high','Aguda']]),' veces ',num('count',1,16),' pulsos ',num('beats',0.25,16).attr('step','.25')); if(r.type.includes('slide'))$controls.append(' destino ',num('target',1,this.total)); $controls.append('<button data-action="insert">＋</button><button data-action="delete">✕</button>'); if(r.type==='repeat'){$grid.append($('<span class="rondin-editor__repeat">').text('↶ ×'+r.count+' · '+r.start+'–'+r.end));} $row.append($grid,$controls); $list.append($row);}); }
 bindEvents(){let self=this,$r=this.$root; $r.on('click.rondin','[data-tool]',function(){self.tool=this.dataset.tool;$r.find('[data-tool]').removeClass('is-selected');$(this).addClass('is-selected');}).on('dragstart.rondin','[data-tool]',function(e){e.originalEvent.dataTransfer.setData('text/plain',this.dataset.tool);}).on('dragover.rondin','[data-cell], [data-role="images"]',e=>e.preventDefault()).on('drop.rondin','[data-cell]',function(e){e.preventDefault();let t=e.originalEvent.dataTransfer.getData('text/plain');if(self.mode!=='edit')return;self.place(+$(this).closest('[data-row]').attr('data-row'),+this.dataset.cell,t);}).on('click.rondin','[data-cell]',function(){if(self.mode!=='edit')return;self.place(+$(this).closest('[data-row]').attr('data-row'),+this.dataset.cell,self.tool);}).on('change.rondin','[data-field]',function(){self.stop();let i=+$(this).closest('[data-row]').attr('data-row'),k=this.dataset.field;self.rows[i][k]=this.type==='number'?Math.max(+this.min,Math.min(+this.max,+this.value||+this.min)):this.value;self.renderRows();}).on('input.rondin','[data-role="title"]',function(){$r.find('[data-role="heading"]').text(this.value||'Nueva melodía');}).on('input.rondin','[data-role="author"]',function(){$r.find('[data-role="author-heading"]').text(this.value);}).on('click.rondin','[data-action]',function(){let i=+$(this).closest('[data-row]').attr('data-row');switch(this.dataset.action){case 'edit':self.setMode('edit');break;case 'view':self.setMode('view');break;case 'add':self.addRow();break;case 'insert':self.addRow(i+1);break;case 'delete':self.deleteRow(i);break;case 'play':self.play();break;case 'stop':self.stop();break;case 'save':self.save();break;case 'load':self.load();break;case 'export':self.export();break;case 'print':window.print();break;}}).on('change.rondin','[data-role="image"]',function(){self.addImage(this.files[0]);this.value='';}).on('drop.rondin','[data-role="images"]',function(e){e.preventDefault();let f=e.originalEvent.dataTransfer.files[0];if(f&&self.mode==='edit')self.addImage(f);}); }
 place(i,c,t){if(!['blow','draw','blow-slide','draw-slide','repeat','rest'].includes(t))return;this.stop();Object.assign(this.rows[i],{type:t,cell:c,target:Math.max(1,Math.min(this.total,c+(t==='draw-slide'?-1:1)))});if(t==='repeat')Object.assign(this.rows[i],{start:Math.max(1,i-1),end:Math.max(1,i),count:2});this.renderRows();}
 addRow(i=this.rows.length){this.stop();this.rows.splice(i,0,this.newRow());this.renderRows();}
 deleteRow(i){this.stop();this.rows.splice(i,1);this.renderRows();}
 status(t){this.$root.find('[data-role="status"]').text(t);}
 addImage(file){if(!file||!['image/png','image/jpeg','image/webp'].includes(file.type)||file.size>2000000){this.status('Imagen inválida o mayor a 2 MB');return;}let reader=new FileReader();reader.onload=()=>{this.images.push({src:reader.result,x:10,y:10});this.renderImages();};reader.readAsDataURL(file);}
 renderImages(){let $area=this.$root.find('[data-role="images"]').empty();this.images.forEach((im,i)=>{let $box=$('<div class="rondin-editor__image">').css({left:im.x+'%',top:im.y+'%'}).append($('<img draggable="false">').attr('src',im.src),$('<button type="button">✕</button>').on('click',()=>{this.images.splice(i,1);this.renderImages();}));$box.on('pointerdown',e=>{if(this.mode!=='edit'||e.target.tagName==='BUTTON')return;e.preventDefault();let el=$box[0],p=e.originalEvent;el.setPointerCapture(p.pointerId);let rect=$area[0].getBoundingClientRect(),x=p.clientX-el.getBoundingClientRect().left,y=p.clientY-el.getBoundingClientRect().top;el.onpointermove=m=>{im.x=Math.max(0,Math.min(100*(rect.width-el.offsetWidth)/rect.width,100*(m.clientX-rect.left-x)/rect.width));im.y=Math.max(0,Math.min(100*(rect.height-el.offsetHeight)/rect.height,100*(m.clientY-rect.top-y)/rect.height));$box.css({left:im.x+'%',top:im.y+'%'});};el.onpointerup=el.onpointercancel=()=>{el.onpointermove=null;};});$area.append($box);});}
 getData(){return {title:this.$root.find('[data-role="title"]').val(),author:this.$root.find('[data-role="author"]').val(),bpm:+this.$root.find('[data-role="bpm"]').val(),tuning:this.options.tuning,rows:this.rows,images:this.images};}
 save(){try{localStorage.setItem(this.options.storageKey,JSON.stringify(this.getData()));this.status('Guardado localmente');}catch(e){this.status('No se pudo guardar: almacenamiento lleno o bloqueado');}}
 load(){try{let d=JSON.parse(localStorage.getItem(this.options.storageKey));if(!d)return;this.stop();this.rows=d.rows;this.images=d.images||[];for(let k of ['title','author','bpm'])this.$root.find(`[data-role="${k}"]`).val(d[k]);this.$root.find('[data-role="title"]').trigger('input');this.$root.find('[data-role="author"]').trigger('input');this.renderRows();this.renderImages();}catch(e){this.status('No se pudo abrir');}}
 export(){let url=URL.createObjectURL(new Blob([JSON.stringify(this.getData(),null,2)],{type:'application/json'}));let a=document.createElement('a');a.href=url;a.download='rondin.json';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);}
 stop(){this.run++;this.playing=false;if(this.osc){try{this.osc.stop();}catch(e){}this.osc=null;}this.$root.find('.is-playing').removeClass('is-playing');}
 async play(){this.stop();let token=this.run;this.playing=true;let sequence=[];this.rows.forEach((r,i)=>{if(r.type==='repeat'){let start=Math.max(0,r.start-1),end=Math.min(i,r.end);for(let n=1;n<r.count;n++)for(let j=start;j<end;j++)if(this.rows[j].type!=='repeat')sequence.push(j);}else sequence.push(i);});let bpm=Math.max(30,Math.min(240,+this.getData().bpm||90));let wait=ms=>new Promise(r=>setTimeout(r,ms));this.status('Reproducción visual; audio solo con mapa de notas configurado');for(let i of sequence){if(token!==this.run)return;let r=this.rows[i];this.$root.find('.is-playing').removeClass('is-playing');this.$root.find(`[data-row="${i}"]`).addClass('is-playing');for(let n=0;n<r.count;n++){if(token!==this.run)return;let cells=r.type.includes('slide')?Array.from({length:Math.abs(r.target-r.cell)+1},(_,j)=>r.cell+j*Math.sign(r.target-r.cell)): [r.cell];for(let c of cells){if(token!==this.run)return;this.$root.find('[data-hole]').removeClass('is-playing');if(r.type!=='rest')this.$root.find(`[data-hole="${c}"]`).addClass('is-playing');await wait(60000/bpm*r.beats/cells.length);}}}if(token===this.run){this.stop();this.status('Reproducción finalizada');}}
}
window.RondinEditor=RondinEditor;
})(jQuery);

$(function () {
    window.rondinEditor = new RondinEditor('#rondin-editor', {
        groups: 8, cellsPerGroup: 3, tuning: 'Em', bpm: 90,
        initialRows: 4, storageKey: 'rondin-v2', mode: 'edit', noteMap: {}
    });
});

JS
                        ]
                    ]
                ],
                'html_content' => <<<'HTML'
<section id="rondin-editor" class="rondin-editor"></section>
HTML
            ],

            'plugin-rondin-v4' => [
                'id' => 2,
                'page' => 'shopBusinessResource',
                'name' => 'Plugin Rondín',
                'slug' => 'plugin-rondin-v4',
                'description' => 'Editor y visor de tablaturas de rondín andino.',
                'access_type' => self::ACCESS_PUBLIC,
                'status' => self::STATUS_ACTIVE,
                'resources' => [
                    'css' => [
                        ['type' => 'INLINE', 'enabled' => true, 'content' => <<<'CSS'
.rondin-editor{--cells:24;color:#38261d;background:#f5f1ea;padding:12px;font-family:system-ui}.rondin-editor button,.rondin-editor input,.rondin-editor select{font:inherit;border:1px solid #c8bba9;border-radius:5px;padding:5px;background:white;color:#38261d}.rondin-editor__toolbar,.rondin-editor__tools,.rondin-editor__row-controls{display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin:8px 0}.rondin-editor__toolbar input[type=number],.rondin-editor__row-controls input{width:65px}.rondin-editor__scroll{overflow-x:auto}.rondin-editor__paper{min-width:720px;background:white;padding:16px}.rondin-editor__paper h2{text-align:center}.rondin-editor__cap{text-align:center;background:#bfa17d;border:1px solid #65452e;border-radius:22px 22px 0 0;padding:14px}.rondin-editor__instrument,.rondin-editor__grid,.rondin-editor__groups{display:grid;grid-template-columns:repeat(var(--cells),minmax(0,1fr))}.rondin-editor__hole{text-align:center;border:1px solid #bfa17d;background:#e5d6bf;padding:2px}.rondin-editor__hole i{display:block;height:10px;background:#4e3526;margin:2px}.rondin-editor__groups span{text-align:center;border:1px solid #bfa17d}.rondin-editor__cell{min-height:48px;border:0!important;border-left:1px dotted #ddd!important;border-radius:0!important;padding:0!important;font-size:18px!important;white-space:nowrap}.rondin-editor__cell.is-group{border-left:2px dotted #987d60!important}.rondin-editor__row{border-bottom:1px solid #ddd}.rondin-editor__row-controls{font-size:12px}.rondin-editor .is-playing,.rondin-editor .is-selected{background:#f2cf83!important}.rondin-editor__images{position:relative;height:240px;border:1px dashed #bfa17d;margin-top:12px}.rondin-editor__image{position:absolute;width:120px;touch-action:none;cursor:move}.rondin-editor__image img{width:100%;max-height:150px;object-fit:contain}.rondin-editor__image button{position:absolute;right:0;top:0}@media print{.rondin-editor__toolbar,.rondin-editor__tools,.rondin-editor__row-controls,.rondin-editor [data-action],.rondin-editor>label,.rondin-editor__image button{display:none!important}.rondin-editor__paper{min-width:0}.rondin-editor__scroll{overflow:visible}}

/* Vista de partitura */
.rondin-editor__author{text-align:center;margin:0 0 12px;font-size:14px}
.rondin-editor__grid{position:relative}
.rondin-editor__repeat{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;font-weight:bold;background:#fff}
.rondin-editor [aria-pressed=true]{background:#38261d;color:white}
.rondin-editor--view .rondin-editor__tools,.rondin-editor--view .rondin-editor__row-controls,.rondin-editor--view [data-action=add],.rondin-editor--view [data-action=save],.rondin-editor--view [data-action=load],.rondin-editor--view [data-action=export],.rondin-editor--view [data-role=title],.rondin-editor--view [data-role=author],.rondin-editor--view>label,.rondin-editor--view .rondin-editor__image button{display:none!important}
.rondin-editor--view .rondin-editor__paper{min-width:0;max-width:650px;margin:auto;padding:24px 12px;color:#38170e}
.rondin-editor--view .rondin-editor__paper h2{font-family:Georgia,serif;font-style:italic;font-weight:bold;font-size:clamp(24px,5vw,42px)}
.rondin-editor--view .rondin-editor__row{border:0}
.rondin-editor--view .rondin-editor__cell{pointer-events:none;border-left:0!important;min-height:42px;font-size:clamp(12px,3vw,24px)!important;background:transparent}
.rondin-editor--view .rondin-editor__cell.is-group{border-left:2px dotted #9b7668!important}
.rondin-editor--view .rondin-editor__grid{border-right:2px dotted #9b7668}
.rondin-editor--view .rondin-editor__hole small{display:none}
.rondin-editor--view .rondin-editor__hole{padding:0;min-width:0}
.rondin-editor--view .rondin-editor__images{border:0}
.rondin-editor--view .rondin-editor__images:empty{display:none}
.rondin-editor--view .rondin-editor__image{cursor:default;touch-action:auto}
@media print{.rondin-editor [data-role=status]{display:none!important}.rondin-editor__images{border:0}.rondin-editor__images:empty{display:none}}

.rondin-editor [data-role=rows]{position:relative}.rondin-repeat-layer{position:absolute;inset:0;pointer-events:none;z-index:4}.rondin-bracket{position:absolute;width:16px;border-left:2px solid currentColor;border-top:2px solid currentColor;border-bottom:2px solid currentColor;color:#38170e;pointer-events:auto;touch-action:none;cursor:move}.rondin-bracket__count{position:absolute;right:20px;top:50%;transform:translateY(-50%);white-space:nowrap;font-weight:bold}.rondin-editor .rondin-bracket__handle{position:absolute;left:-12px;width:24px;height:24px;background:#e4efff;border:1px solid #2563eb;touch-action:none;padding:0;cursor:ns-resize}.rondin-bracket__handle.top{top:-12px}.rondin-bracket__handle.bottom{bottom:-12px}.rondin-bracket__delete{position:absolute;left:17px;top:50%;transform:translateY(-50%)}.rondin-editor--view .rondin-bracket{pointer-events:none}.rondin-editor--view .rondin-bracket button{display:none}.rondin-editor__paper{min-width:0;width:100%;max-width:760px;margin:auto;box-sizing:border-box}.rondin-editor__cell{min-width:0;overflow:visible}.rondin-editor__toolbar button,.rondin-editor__tools button{min-height:40px}.rondin-editor__cap{background:white;border-color:#38170e}.rondin-editor__hole{background:white;border-color:#38170e}.rondin-editor__hole i{background:white;border:1px solid #38170e;margin:0}.rondin-editor--view .rondin-editor__groups span{border:0;font-weight:bold}.rondin-editor--view .rondin-editor__grid{border-right:2px dotted #38170e}.rondin-editor--view .rondin-editor__cell.is-group{border-left-color:#38170e!important}.rondin-editor--view .rondin-editor__repeat{background:transparent}.rondin-editor__tools [data-repeat-add]{touch-action:none}.rondin-editor__tools input{width:65px}@media(max-width:600px){.rondin-editor{padding:4px}.rondin-editor__paper{padding:12px 8px}.rondin-editor__cell{font-size:14px!important}.rondin-editor__row-controls{gap:4px}.rondin-editor__hole small{display:none}.rondin-editor__hole{padding:0}.rondin-editor__toolbar{justify-content:center}}@media print{.rondin-bracket button{display:none!important}}

CSS
                        ]
                    ],
                    'js' => [
                        ['type' => 'INLINE', 'enabled' => true, 'content' => <<<'JS'
(function($){
'use strict';
class RondinEditor {
 constructor(selector, options={}) {
 this.$root=$(selector); this.options=$.extend(true,{groups:8,cellsPerGroup:3,bpm:90,tuning:'Em',noteMap:{},storageKey:'rondin-v2',initialRows:4},options);
 this.total=this.options.groups*this.options.cellsPerGroup; this.rows=[]; this.images=[]; this.tool='blow'; this.run=0; this.playing=false; this.mode='edit'; this.init();
 }
 init(){this.$root.html(`<div class="rondin-editor__toolbar"><button type="button" data-action="edit" aria-pressed="true">✎ Editar</button><button type="button" data-action="view" aria-pressed="false">◉ Ver</button><input data-role="title" placeholder="Título"><input data-role="author" placeholder="Autor"><label>BPM <input data-role="bpm" type="number" min="30" max="240" value="${this.options.bpm}"></label><button data-action="play">▶ Play</button><button data-action="stop">■ Stop</button><button data-action="save">Guardar</button><button data-action="load">Abrir</button><button data-action="export">JSON</button><button data-action="print">Imprimir</button></div><div class="rondin-editor__tools"></div><div class="rondin-editor__scroll"><div class="rondin-editor__paper"><h2 data-role="heading">Nueva melodía</h2><p class="rondin-editor__author" data-role="author-heading"></p><div data-role="instrument"></div><div data-role="rows"></div><button data-action="add">＋ Agregar fila</button><div data-role="images" class="rondin-editor__images"></div></div></div><label>Imagen / QR <input type="file" accept="image/png,image/jpeg,image/webp" data-role="image"></label><p data-role="status" aria-live="polite"></p>`);
 const tools={blow:'↓ Soplar',draw:'↑ Inhalar', 'blow-slide':'↓→ Soplar y mover','draw-slide':'←↑ Inhalar y mover',repeat:'[×2] Repetir',rest:'— Silencio'};
 Object.entries(tools).forEach(([k,v])=>this.$root.find('.rondin-editor__tools').append($('<button>',{type:'button',draggable:true,'data-tool':k,text:v}))); this.$root.find('[data-tool="blow"]').addClass('is-selected');
 this.renderInstrument(); for(let i=0;i<this.options.initialRows;i++)this.rows.push(this.newRow()); this.bindEvents(); this.renderRows(); this.setMode(this.options.mode||'edit'); }
 setMode(mode){this.mode=mode==='view'?'view':'edit';this.$root.toggleClass('rondin-editor--view',this.mode==='view');this.$root.find('[data-action="edit"]').attr('aria-pressed',String(this.mode==='edit'));this.$root.find('[data-action="view"]').attr('aria-pressed',String(this.mode==='view'));return this;}
 newRow(){return {type:'rest',cell:1,count:1,register:'normal',beats:1,target:2,start:1,end:1};}
 renderInstrument(){let $i=this.$root.find('[data-role="instrument"]').empty(); let $body=$('<div class="rondin-editor__instrument">'); for(let i=1;i<=this.total;i++)$body.append($('<div class="rondin-editor__hole">').attr('data-hole',i).append('<i></i><i></i>').append($('<small>').text(i))); $i.append($('<div class="rondin-editor__cap">').text('Rondín · '+this.options.tuning),$body); let $g=$('<div class="rondin-editor__groups">'); for(let i=1;i<=this.options.groups;i++)$g.append($('<span>').text(i)); $g.css('grid-template-columns',`repeat(${this.options.groups},1fr)`); $i.append($g); this.$root[0].style.setProperty('--cells',this.total); }
 symbol(r){return ({blow:'↓',draw:'↑','blow-slide':'↓→','draw-slide':'←↑',repeat:'×'+r.count,rest:'—'})[r.type]||'—';}
 renderRows(){let $list=this.$root.find('[data-role="rows"]').empty(); this.rows.forEach((r,i)=>{let $row=$('<div class="rondin-editor__row">').attr('data-row',i); let $grid=$('<div class="rondin-editor__grid">'); for(let c=1;c<=this.total;c++){let $cell=$('<button type="button" class="rondin-editor__cell">').attr({'data-cell':c,'aria-label':`Fila ${i+1}, celda ${c}`}); if((c-1)%this.options.cellsPerGroup===0)$cell.addClass('is-group'); if(r.cell===c&&r.type!=='repeat'&&r.type!=='rest')$cell.text((r.count>1?r.count:'')+this.symbol(r)+(r.register==='low'?'ₗ':r.register==='high'?'ʰ':'')); $grid.append($cell);} let $controls=$('<div class="rondin-editor__row-controls">').append($('<b>').text(i+1+' · '+this.symbol(r))); const field=(key,values)=>{let $s=$('<select>').attr('data-field',key); values.forEach(([v,t])=>$s.append($('<option>').val(v).text(t))); return $s.val(String(r[key]));}; const num=(key,min,max)=>$('<input type="number">').attr({'data-field':key,min,max,title:key,'aria-label':key}).val(r[key]); $controls.append(field('type',[['rest','Silencio'],['blow','Soplar'],['draw','Inhalar'],['blow-slide','Soplar →'],['draw-slide','Inhalar ←'],...(r.type==='repeat'?[['repeat','Repetir (anterior)']]:[])])); if(r.type==='repeat')$controls.append(' Desde ',num('start',1,i||1),' hasta ',num('end',1,i||1),' veces ',num('count',2,16)); else $controls.append(field('register',[['normal','Normal'],['low','Grave'],['high','Aguda']]),' veces ',num('count',1,16),' pulsos ',num('beats',0.25,16).attr('step','.25')); if(r.type.includes('slide'))$controls.append(' destino ',num('target',1,this.total)); $controls.append('<button data-action="insert">＋</button><button data-action="delete">✕</button>'); if(r.type==='repeat'){$grid.append($('<span class="rondin-editor__repeat">').text('↶ ×'+r.count+' · '+r.start+'–'+r.end));} $row.append($grid,$controls); $list.append($row);}); }
 bindEvents(){let self=this,$r=this.$root; $r.on('click.rondin','[data-tool]',function(){self.tool=this.dataset.tool;$r.find('[data-tool]').removeClass('is-selected');$(this).addClass('is-selected');}).on('dragstart.rondin','[data-tool]',function(e){e.originalEvent.dataTransfer.setData('text/plain',this.dataset.tool);}).on('dragover.rondin','[data-cell], [data-role="images"]',e=>e.preventDefault()).on('drop.rondin','[data-cell]',function(e){e.preventDefault();let t=e.originalEvent.dataTransfer.getData('text/plain');if(self.mode!=='edit')return;self.place(+$(this).closest('[data-row]').attr('data-row'),+this.dataset.cell,t);}).on('click.rondin','[data-cell]',function(){if(self.mode!=='edit')return;self.place(+$(this).closest('[data-row]').attr('data-row'),+this.dataset.cell,self.tool);}).on('change.rondin','[data-field]',function(){self.stop();let i=+$(this).closest('[data-row]').attr('data-row'),k=this.dataset.field;self.rows[i][k]=this.type==='number'?Math.max(+this.min,Math.min(+this.max,+this.value||+this.min)):this.value;self.renderRows();}).on('input.rondin','[data-role="title"]',function(){$r.find('[data-role="heading"]').text(this.value||'Nueva melodía');}).on('input.rondin','[data-role="author"]',function(){$r.find('[data-role="author-heading"]').text(this.value);}).on('click.rondin','[data-action]',function(){let i=+$(this).closest('[data-row]').attr('data-row');switch(this.dataset.action){case 'edit':self.setMode('edit');break;case 'view':self.setMode('view');break;case 'add':self.addRow();break;case 'insert':self.addRow(i+1);break;case 'delete':self.deleteRow(i);break;case 'play':self.play();break;case 'stop':self.stop();break;case 'save':self.save();break;case 'load':self.load();break;case 'export':self.export();break;case 'print':window.print();break;}}).on('change.rondin','[data-role="image"]',function(){self.addImage(this.files[0]);this.value='';}).on('drop.rondin','[data-role="images"]',function(e){e.preventDefault();let f=e.originalEvent.dataTransfer.files[0];if(f&&self.mode==='edit')self.addImage(f);}); }
 place(i,c,t){if(!['blow','draw','blow-slide','draw-slide','repeat','rest'].includes(t))return;this.stop();Object.assign(this.rows[i],{type:t,cell:c,target:Math.max(1,Math.min(this.total,c+(t==='draw-slide'?-1:1)))});if(t==='repeat')Object.assign(this.rows[i],{start:Math.max(1,i-1),end:Math.max(1,i),count:2});this.renderRows();}
 addRow(i=this.rows.length){this.stop();this.rows.splice(i,0,this.newRow());this.renderRows();}
 deleteRow(i){this.stop();this.rows.splice(i,1);this.renderRows();}
 status(t){this.$root.find('[data-role="status"]').text(t);}
 addImage(file){if(!file||!['image/png','image/jpeg','image/webp'].includes(file.type)||file.size>2000000){this.status('Imagen inválida o mayor a 2 MB');return;}let reader=new FileReader();reader.onload=()=>{this.images.push({src:reader.result,x:10,y:10});this.renderImages();};reader.readAsDataURL(file);}
 renderImages(){let $area=this.$root.find('[data-role="images"]').empty();this.images.forEach((im,i)=>{let $box=$('<div class="rondin-editor__image">').css({left:im.x+'%',top:im.y+'%'}).append($('<img draggable="false">').attr('src',im.src),$('<button type="button">✕</button>').on('click',()=>{this.images.splice(i,1);this.renderImages();}));$box.on('pointerdown',e=>{if(this.mode!=='edit'||e.target.tagName==='BUTTON')return;e.preventDefault();let el=$box[0],p=e.originalEvent;el.setPointerCapture(p.pointerId);let rect=$area[0].getBoundingClientRect(),x=p.clientX-el.getBoundingClientRect().left,y=p.clientY-el.getBoundingClientRect().top;el.onpointermove=m=>{im.x=Math.max(0,Math.min(100*(rect.width-el.offsetWidth)/rect.width,100*(m.clientX-rect.left-x)/rect.width));im.y=Math.max(0,Math.min(100*(rect.height-el.offsetHeight)/rect.height,100*(m.clientY-rect.top-y)/rect.height));$box.css({left:im.x+'%',top:im.y+'%'});};el.onpointerup=el.onpointercancel=()=>{el.onpointermove=null;};});$area.append($box);});}
 getData(){return {title:this.$root.find('[data-role="title"]').val(),author:this.$root.find('[data-role="author"]').val(),bpm:+this.$root.find('[data-role="bpm"]').val(),tuning:this.options.tuning,rows:this.rows,images:this.images};}
 save(){try{localStorage.setItem(this.options.storageKey,JSON.stringify(this.getData()));this.status('Guardado localmente');}catch(e){this.status('No se pudo guardar: almacenamiento lleno o bloqueado');}}
 load(){try{let d=JSON.parse(localStorage.getItem(this.options.storageKey));if(!d)return;this.stop();this.rows=d.rows;this.images=d.images||[];for(let k of ['title','author','bpm'])this.$root.find(`[data-role="${k}"]`).val(d[k]);this.$root.find('[data-role="title"]').trigger('input');this.$root.find('[data-role="author"]').trigger('input');this.renderRows();this.renderImages();}catch(e){this.status('No se pudo abrir');}}
 export(){let url=URL.createObjectURL(new Blob([JSON.stringify(this.getData(),null,2)],{type:'application/json'}));let a=document.createElement('a');a.href=url;a.download='rondin.json';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);}
 stop(){this.run++;this.playing=false;if(this.osc){try{this.osc.stop();}catch(e){}this.osc=null;}this.$root.find('.is-playing').removeClass('is-playing');}
 async play(){this.stop();let token=this.run;this.playing=true;let sequence=[];this.rows.forEach((r,i)=>{if(r.type==='repeat'){let start=Math.max(0,r.start-1),end=Math.min(i,r.end);for(let n=1;n<r.count;n++)for(let j=start;j<end;j++)if(this.rows[j].type!=='repeat')sequence.push(j);}else {sequence.push(i);for(const b of this.repeats.filter(b=>b.end===i)){for(let n=1;n<b.count;n++)for(let j=b.start;j<=b.end;j++)if(this.rows[j].type!=='repeat')sequence.push(j);}}});let bpm=Math.max(30,Math.min(240,+this.getData().bpm||90));let wait=ms=>new Promise(r=>setTimeout(r,ms));this.status('Reproducción visual; audio solo con mapa de notas configurado');for(let i of sequence){if(token!==this.run)return;let r=this.rows[i];this.$root.find('.is-playing').removeClass('is-playing');this.$root.find(`[data-row="${i}"]`).addClass('is-playing');for(let n=0;n<r.count;n++){if(token!==this.run)return;let cells=r.type.includes('slide')?Array.from({length:Math.abs(r.target-r.cell)+1},(_,j)=>r.cell+j*Math.sign(r.target-r.cell)): [r.cell];for(let c of cells){if(token!==this.run)return;this.$root.find('[data-hole]').removeClass('is-playing');if(r.type!=='rest')this.$root.find(`[data-hole="${c}"]`).addClass('is-playing');await wait(60000/bpm*r.beats/cells.length);}}}if(token===this.run){this.stop();this.status('Reproducción finalizada');}}
}

const proto=RondinEditor.prototype;
const oldInit=proto.init, oldRender=proto.renderRows, oldData=proto.getData, oldLoad=proto.load, oldAdd=proto.addRow, oldDelete=proto.deleteRow;
proto.init=function(){this.repeats=[];oldInit.call(this);if(window.ResizeObserver){this.repeatObserver=new ResizeObserver(()=>this.renderRepeats());this.repeatObserver.observe(this.$root.find('[data-role=rows]')[0]);}const $r=this.$root; $r.find('[data-tool=repeat]').remove();$r.find('.rondin-editor__tools').append('<label>Repeticiones <input data-role="repeat-count" type="number" min="2" max="16" value="2"></label><button type="button" data-repeat-add>［ ×N Arrastrar o tocar</button>');const el=$r.find('[data-repeat-add]')[0];el.addEventListener('pointerdown',e=>{if(this.mode!=='edit')return;e.preventDefault();el.setPointerCapture(e.pointerId);let moved=false;const move=m=>{moved=true;};const end=m=>{el.removeEventListener('pointermove',move);el.removeEventListener('pointerup',end);el.removeEventListener('pointercancel',cancel);if(moved)this.createRepeat(m.clientX,m.clientY);else this.createRepeat();};const cancel=()=>{el.removeEventListener('pointermove',move);el.removeEventListener('pointerup',end);el.removeEventListener('pointercancel',cancel);};el.addEventListener('pointermove',move);el.addEventListener('pointerup',end);el.addEventListener('pointercancel',cancel);});el.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();this.createRepeat();}});};
proto.createRepeat=function(x,y){if(!this.rows.length)this.addRow();this.stop();const grids=this.$root.find('.rondin-editor__grid').toArray();let start=0; if(y!==undefined){let distances=grids.map(g=>Math.abs(y-(g.getBoundingClientRect().top+g.offsetHeight/2)));start=distances.indexOf(Math.min(...distances));}let rect=grids[0].getBoundingClientRect();this.repeats.push({start,end:Math.min(start+2,this.rows.length-1),x:x===undefined?35:Math.max(5,Math.min(95,(x-rect.left)/rect.width*100)),count:Math.max(2,Math.min(16,+this.$root.find('[data-role=repeat-count]').val()||2))});this.renderRepeats();};
proto.renderRows=function(){oldRender.call(this);this.renderRepeats();};
proto.renderRepeats=function(){const list=this.$root.find('[data-role=rows]')[0];if(!list)return;$(list).children('.rondin-repeat-layer').remove();const grids=$(list).find('.rondin-editor__grid').toArray();if(!grids.length)return;const layer=$('<div class="rondin-repeat-layer">').appendTo(list);const base=list.getBoundingClientRect();const bounds=()=>grids.map(g=>{const r=g.getBoundingClientRect();return {top:r.top-list.getBoundingClientRect().top,bottom:r.bottom-list.getBoundingClientRect().top,mid:(r.top+r.bottom)/2};});this.repeats.forEach((r,i)=>{const b=$('<div class="rondin-bracket"><span class="rondin-bracket__count"></span><button type="button" class="rondin-bracket__handle top" aria-label="Ajustar inicio"></button><button type="button" class="rondin-bracket__handle bottom" aria-label="Ajustar final"></button><button type="button" class="rondin-bracket__delete" aria-label="Eliminar repetición">×</button></div>').appendTo(layer);b.find('span').text('×'+r.count);const update=()=>{let a=bounds();b.css({left:r.x+'%',top:a[r.start].top+4,height:Math.max(12,a[r.end].bottom-a[r.start].top-8)});};update();b.find('.rondin-bracket__delete').on('click',()=>{this.stop();this.repeats.splice(i,1);this.renderRepeats();});b[0].addEventListener('pointerdown',e=>{if(this.mode!=='edit'||e.target.closest('.rondin-bracket__delete'))return;e.preventDefault();this.stop();const mode=e.target.classList.contains('top')?'top':e.target.classList.contains('bottom')?'bottom':'move';const initial={...r}, y=e.clientY,x=e.clientX;const node=b[0];node.setPointerCapture(e.pointerId);const nearest=v=>{let a=bounds().map(q=>Math.abs(q.mid-v));return a.indexOf(Math.min(...a));};const move=m=>{if(mode==='top')r.start=Math.min(r.end,nearest(m.clientY));else if(mode==='bottom')r.end=Math.max(r.start,nearest(m.clientY));else{let a=bounds(),span=initial.end-initial.start;r.start=Math.max(0,Math.min(grids.length-1-span,nearest(a[initial.start].mid+m.clientY-y)));r.end=r.start+span;r.x=Math.max(5,Math.min(95,initial.x+(m.clientX-x)/list.clientWidth*100));}update();};const end=()=>{node.removeEventListener('pointermove',move);node.removeEventListener('pointerup',end);node.removeEventListener('pointercancel',end);};node.addEventListener('pointermove',move);node.addEventListener('pointerup',end);node.addEventListener('pointercancel',end);});});};
const oldMode=proto.setMode;proto.setMode=function(m){oldMode.call(this,m);this.renderRepeats();return this;};
proto.addRow=function(i=this.rows.length){this.repeats.forEach(r=>{if(i<=r.start)r.start++;if(i<=r.end)r.end++;});oldAdd.call(this,i);};
proto.deleteRow=function(i){this.repeats=this.repeats.filter(r=>!(r.start===i&&r.end===i));this.repeats.forEach(r=>{if(i<r.start)r.start--;if(i<=r.end)r.end--;});oldDelete.call(this,i);};
proto.getData=function(){return {...oldData.call(this),repeats:this.repeats};};
proto.load=function(){try{const d=JSON.parse(localStorage.getItem(this.options.storageKey));if(!d)return;this.repeats=(d.repeats||[]).filter(r=>Number.isInteger(r.start)&&Number.isInteger(r.end)&&r.start>=0&&r.end>=r.start&&r.end<d.rows.length);oldLoad.call(this);this.renderRepeats();}catch(e){this.status('No se pudo abrir');}};

window.RondinEditor=RondinEditor;
})(jQuery);

$(function () {
    window.rondinEditor = new RondinEditor('#rondin-editor', {
        groups: 8, cellsPerGroup: 3, tuning: 'Em', bpm: 90,
        initialRows: 4, storageKey: 'rondin-v2', mode: 'edit', noteMap: {}
    });
});

JS
                        ]
                    ]
                ],
                'html_content' => <<<'HTML'
<section id="rondin-editor" class="rondin-editor"></section>
HTML
            ],

        ];
    }
}
