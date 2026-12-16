<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>


    (function ($) {
        'use strict';

        class RondinEditor {
            constructor(selector, options = {}) {
                this.$root = $(selector);

                if (this.$root.length !== 1) {

                    throw new Error(
                        '[RondinEditor] Se requiere un único contenedor.'
                    );

                }

// ==========================================
// DESTROY PREVIOUS INSTANCE
// ==========================================

                const previousInstance = this.$root.data('rondinEditor');

                if (previousInstance) {

                    previousInstance.destroy();

                }

// ==========================================
// INSTANCE LIFECYCLE
// ==========================================

                this.destroyed = false;

                this.statusTimer = null;

                this.pendingReaders = new Set();

                this.persistenceContext = {};

                this.saving = false;
                this.options = $.extend(true, {
                    groups: 8,
                    cellsPerGroup: 3,
                    bpm: 90,
                    tuning: 'Em',
                    noteMap: {},
                    instrumentAppearance: {
                        logoUrl: '',
                        logoAlt: 'Rondín',
                        showLogo: true
                    },
                    storageKey: 'rondin-v2',
                    initialRows: 4,
                    media: {
                        youtube: {
                            available: true,
                            enabled: false,
                            url: "",
                            position: "bottom",
                            autoplay: false,
                            allowFullscreen: true
                        }
                    }
                }, options);
                for (const k of ['instruments', 'tunings', 'groupings']) this.options[k] = options[k] || [];
                this.resolveConfiguration(options);
                this.youtube = {...this.options.media.youtube};
                if (this.youtube.url && !this.getYouTubeId(this.youtube.url)) this.youtube.url = "";
                this.rows = [];
                this.images = [];
                this.tool = 'blow';
                this.run = 0;
                this.playing = false;
                this.mode = 'edit';
                try {

                    this.init();

                    this.$root.data('rondinEditor', this);

                } catch (error) {

                    this.destroy();

                    throw error;

                }
            }

            init() {
                var dataHtmlManager=[`<div class="rondin-editor__toolbar"><button type="button" data-action="edit" aria-pressed="true">✎ Editar</button><button type="button" data-action="view" aria-pressed="false">◉ Ver</button><input data-role="title" placeholder="Título"><input data-role="author" placeholder="Autor"><label>BPM <input data-role="bpm" type="number" min="30" max="240" value="${this.options.bpm}"></label><button data-action="play">▶ Play</button><button data-action="stop">■ Stop</button><button data-action="save">Guardar</button><button data-action="load">Abrir</button><button data-action="export">JSON</button><button data-action="print">Imprimir</button></div><div class="rondin-editor__tools"></div><div class="rondin-editor__scroll"><div class="rondin-editor__paper"><h2 data-role="heading">Nueva melodía</h2><p class="rondin-editor__author" data-role="author-heading"></p><div data-role="instrument"></div><div data-role="rows"></div><button data-action="add">＋ Agregar fila</button><div data-role="images" class="rondin-editor__images"></div></div></div><label>Imagen / QR <input type="file" accept="image/png,image/jpeg,image/webp" data-role="image"></label>`,
                    `<div class="rondin-editor__status-component"
     data-role="status"
     data-status-type="info"
     hidden>

    <div class="rondin-editor__status-icon">
        <i data-role="status-icon" class="bi bi-info-circle"></i>
    </div>

    <div class="rondin-editor__status-content"
         role="status"
         aria-live="polite"
         aria-atomic="true">

        <strong data-role="status-title"></strong>

        <span data-role="status-message"></span>

    </div>

    <button type="button"
            class="rondin-editor__status-close"
            data-action="status-close"
            aria-label="Cerrar notificación">

        <i class="bi bi-x-lg"></i>

    </button>

</div>`
                ];
                this.$root.html(dataHtmlManager.join(""));
                const tools = {
                    blow: '↓ Soplar',
                    draw: '↑ Inhalar',
                    'blow-slide': '↓→ Soplar y mover',
                    'draw-slide': '←↑ Inhalar y mover',
                    repeat: '[×2] Repetir',
                    rest: '— Silencio'
                };
                Object.entries(tools).forEach(([k, v]) => this.$root.find('.rondin-editor__tools').append($('<button>', {
                    type: 'button',
                    draggable: true,
                    'data-tool': k,
                    text: v
                })));
                this.$root.find('[data-tool="blow"]').addClass('is-selected');
                this.buildStudio();
                this.renderInstrument();
                for (let i = 0; i < this.options.initialRows; i++) this.rows.push(this.newRow());
                this.bindEvents();
                this.renderRows();
                this.setMode(this.options.mode || 'edit');
            }

            setMode(mode) {
                this.mode = mode === 'view' ? 'view' : 'edit';
                this.$root.toggleClass('rondin-editor--view', this.mode === 'view');
                this.$root.find('[data-action="edit"]').attr('aria-pressed', String(this.mode === 'edit'));
                this.$root.find('[data-action="view"]').attr('aria-pressed', String(this.mode === 'view'));
                return this;
            }

            newRow() {
                return {type: 'rest', cell: 1, count: 1, register: 'normal', beats: 1, target: 2, start: 1, end: 1};
            }

            /**
             * COMPONENT: InstrumentComponent
             *
             * Render the instrument using its current configuration.
             *
             * - Dynamic cells
             * - Double hole structure
             * - Dynamic tuning
             * - Custom center logo
             * - Dynamic cell grouping
             * - Playback compatibility
             */
            renderInstrument() {

                const $container = this.$root
                    .find('[data-role="instrument"]')
                    .empty();

                const appearance = this.options.instrumentAppearance || {};

                // ==========================================
                // INSTRUMENT COMPONENT
                // ==========================================

                const $instrument = $(`
        <div class="rondin-editor__instrument-component">

            <div class="rondin-editor__instrument-cover">

                <div class="rondin-editor__instrument-wing
                            rondin-editor__instrument-wing--left">

                    <span class="rondin-editor__instrument-screw"></span>

                </div>

                <div class="rondin-editor__cap">

                    <div class="rondin-editor__instrument-brand"></div>

                </div>

                <div class="rondin-editor__instrument-wing
                            rondin-editor__instrument-wing--right">

                    <span class="rondin-editor__instrument-screw"></span>

                </div>

            </div>

            <div class="rondin-editor__instrument-mouthpiece">

                <div class="rondin-editor__instrument-tuning"
                     data-role="instrument-tuning">
                </div>

                <div class="rondin-editor__instrument"></div>

                <div class="rondin-editor__instrument-end"></div>

            </div>

            <div class="rondin-editor__groups"></div>

        </div>
    `);

                // ==========================================
                // INSTRUMENT TUNING
                // ==========================================

                $instrument
                    .find('[data-role="instrument-tuning"]')
                    .text(this.options.tuning);

                // ==========================================
                // INSTRUMENT BRAND / LOGO
                // ==========================================

                const $brand = $instrument.find(
                    '.rondin-editor__instrument-brand'
                );

                if (appearance.showLogo !== false && appearance.logoUrl) {

                    const $logo = $('<img>', {
                        class: 'rondin-editor__instrument-logo',
                        src: appearance.logoUrl,
                        alt: appearance.logoAlt || 'Rondín',
                        draggable: false
                    });

                    $logo.on('error', function () {
                        $(this).prop('hidden', true);
                    });

                    $brand.append($logo);
                }

                // ==========================================
                // INSTRUMENT CELLS
                // ==========================================

                const $body = $instrument.find(
                    '.rondin-editor__instrument'
                );

                for (let i = 1; i <= this.total; i++) {

                    const $hole = $('<div>', {
                        class: 'rondin-editor__hole',
                        'data-hole': i,
                        'aria-label': `Celda ${i}`
                    });

                    $hole.append(
                        '<i></i>',
                        '<i></i>'
                    );

                    $body.append($hole);
                }

                // ==========================================
                // INSTRUMENT GROUPS
                // ==========================================

                const $groups = $instrument.find(
                    '.rondin-editor__groups'
                );

                for (let i = 1; i <= this.options.groups; i++) {

                    const span = Math.min(
                        this.options.cellsPerGroup,
                        this.total -
                        (i - 1) * this.options.cellsPerGroup
                    );

                    $groups.append(
                        $('<span>')
                            .text(i)
                            .css('grid-column', `span ${span}`)
                    );
                }

                // ==========================================
                // SYNCHRONIZE GRID CONFIGURATION
                // ==========================================

                this.$root[0].style.setProperty(
                    '--cells',
                    this.total
                );

                // ==========================================
                // RENDER INSTRUMENT
                // ==========================================

                $container.append($instrument);

                return this;
            }

            symbol(r) {
                return ({
                    blow: '↓',
                    draw: '↑',
                    'blow-slide': '↓→',
                    'draw-slide': '←↑',
                    repeat: '×' + r.count,
                    rest: '—'
                })[r.type] || '—';
            }

            renderRows() {

                const $list = this.$root
                    .find('[data-role="rows"]')
                    .empty();

                this.rows.forEach((r, i) => {

                    // ==========================================
                    // ROW CONTAINER
                    // ==========================================

                    const $row = $('<div>', {
                        class: 'rondin-editor__row',
                        'data-row': i
                    });

                    // ==========================================
                    // MUSICAL GRID
                    // ==========================================

                    const $grid = $('<div>', {
                        class: 'rondin-editor__grid'
                    });

                    // ==========================================
                    // BUILD INSTRUMENT CELLS
                    // ==========================================

                    for (let c = 1; c <= this.total; c++) {

                        const $cell = $('<button>', {
                            type: 'button',
                            class: 'rondin-editor__cell',
                            'data-cell': c,
                            'aria-label': `Fila ${i + 1}, celda ${c}`
                        });

                        // ==========================================
                        // INSTRUMENT GROUP SEPARATOR
                        // ==========================================

                        if (
                            (c - 1) % this.options.cellsPerGroup === 0
                        ) {

                            $cell.addClass('is-group');
                        }

                        // ==========================================
                        // VERIFY MUSICAL ACTION
                        // ==========================================

                        const hasMusicalAction =
                            r.cell === c &&
                            r.type !== 'repeat' &&
                            r.type !== 'rest';

                        if (hasMusicalAction) {

                            const count =
                                r.count > 1
                                    ? r.count
                                    : '';

                            const symbol = this.symbol(r);

                            const register =
                                r.register === 'low'
                                    ? 'ₗ'
                                    : r.register === 'high'
                                        ? 'ʰ'
                                        : '';

                            $cell.text(
                                `${count}${symbol}${register}`
                            );
                        }

                        $grid.append($cell);
                    }

                    // ==========================================
                    // LEGACY REPEAT
                    // ==========================================

                    if (r.type === 'repeat') {

                        $grid.append(
                            $('<span>', {
                                class: 'rondin-editor__repeat'
                            }).text(
                                `↶ ×${r.count} · ${r.start}–${r.end}`
                            )
                        );
                    }

                    // ==========================================
                    // ROW CONFIGURATION BUTTON
                    // ==========================================

                    const $rowMenu = $('<button>', {
                        type: 'button',
                        class: 'rondin-editor__row-menu',
                        'aria-label': 'Configurar acción',
                        'aria-expanded': 'false'
                    }).append(
                        $('<i>', {
                            class: 'bi bi-three-dots-vertical',
                            'aria-hidden': 'true'
                        })
                    );

                    // ==========================================
                    // RESPONSIVE ROW CONTROLS
                    // ==========================================

                    const $controls = this.buildRowControls(r, i);

                    $controls.prop('hidden', true);

                    // ==========================================
                    // BUILD COMPLETE MUSICAL ROW
                    // ==========================================

                    $row.append(
                        $grid,
                        $rowMenu,
                        $controls
                    );

                    // ==========================================
                    // APPEND ROW TO SCORE
                    // ==========================================

                    $list.append($row);

                });
            }

            bindEvents() {
                let self = this, $r = this.$root;
                $r.on(
                    'click.rondin',
                    '.rondin-editor__row-menu',
                    function () {

                        if (self.mode !== 'edit') return;

                        const $row = $(this).closest('[data-row]');

                        const rowIndex = Number(
                            $row.attr('data-row')
                        );

                        const isHidden = $row
                            .find('.rondin-editor__row-controls')
                            .prop('hidden');

                        self.setRowControlsVisible(
                            rowIndex,
                            isHidden
                        );
                    }
                );
                $r.on('click.rondin', '[data-tool]', function () {
                    self.tool = this.dataset.tool;
                    $r.find('[data-tool]').removeClass('is-selected');
                    $(this).addClass('is-selected');
                }).on('dragstart.rondin', '[data-tool]', function (e) {
                    e.originalEvent.dataTransfer.setData('text/plain', this.dataset.tool);
                }).on('dragover.rondin', '[data-cell], .rondin-editor__paper', e => e.preventDefault())
                    .on('drop.rondin', '[data-cell]', function (e) {

                        e.preventDefault();

                        if (self.mode !== 'edit') return;

                        const transfer = e.originalEvent.dataTransfer;

                        if (transfer.files.length) return;

                        e.stopPropagation();

                        const tool = transfer.getData('text/plain');

                        const rowIndex = Number(
                            $(this).closest('[data-row]').attr('data-row')
                        );

                        const cell = Number(this.dataset.cell);

                        if (!self.rows[rowIndex]) return;

                        if (![
                            'blow',
                            'draw',
                            'blow-slide',
                            'draw-slide',
                            'rest',
                            'repeat'
                        ].includes(tool)) return;

                        self.place(rowIndex, cell, tool);

                        self.setRowControlsVisible(rowIndex, true);
                }).on('click.rondin', '[data-cell]', function () {
                    if (self.mode !== 'edit') return;
                    const rowIndex = Number(
                        $(this).closest('[data-row]').attr('data-row')
                    );
                    const cell = Number(this.dataset.cell);
                    self.handleCellClick(rowIndex, cell);
                }).on('change.rondin', '[data-field]', function () {
                    if (self.mode !== 'edit') return;

                    const rowIndex = Number(
                        $(this).closest('[data-row]').attr('data-row')
                    );

                    const field = this.dataset.field;

                    if (!self.rows[rowIndex]) return;

                    self.stop();

                    // UPDATE FIELD VALUE

                    self.rows[rowIndex][field] =
                        this.type === 'number'
                            ? Math.max(
                                +this.min,
                                Math.min(
                                    +this.max,
                                    +this.value || +this.min
                                )
                            )
                            : this.value;

                    // RENDER MUSICAL ACTIONS

                    self.renderRows();

                    // KEEP CONFIGURATION OPEN

                    self.setRowControlsVisible(rowIndex, true);
                }).on('input.rondin', '[data-role="title"]', function () {
                    $r.find('[data-role="heading"]').text(this.value || 'Nueva melodía');
                }).on('input.rondin', '[data-role="author"]', function () {
                    $r.find('[data-role="author-heading"]').text(this.value);
                }).on('click.rondin', '[data-action]', function (e) {
                    e.preventDefault();
                    let i = +$(this).closest('[data-row]').attr('data-row');
                    const action = this.dataset.action;
                    self.emit('action:' + action, {action, rowIndex: ['insert', 'delete'].includes(action) ? i : null});
                    self.emit('action', {action, rowIndex: ['insert', 'delete'].includes(action) ? i : null});
                    switch (this.dataset.action) {
                        case 'status-close':

                            self.hideStatus();

                            break;
                        case 'configuration':

                            self.toggleConfiguration();

                            break;
                        case 'row-controls-close':

                            self.setRowControlsVisible(null, false);

                            break;
                        case 'configuration-close':

                            self.setConfigurationVisible(false);

                            break;
                        case 'edit':
                            self.setMode('edit');
                            break;
                        case 'view':
                            self.setMode('view');
                            break;
                        case 'add':
                            self.addRow();
                            break;
                        case 'insert':
                            self.addRow(i + 1);
                            break;
                        case 'delete':
                            self.deleteRow(i);
                            break;
                        case 'play':
                            self.play();
                            break;
                        case 'stop':
                            self.stop();
                            break;
                        case 'save':
                            self.save();
                            break;
                        case 'load':
                            self.load();
                            break;
                        case 'export':
                            self.export();
                            break;
                        case 'print':
                            window.print();
                            break;


                    }
                }).on('change.rondin', '[data-role="image"]', function () {
                    self.addImage(this.files[0]);
                    this.value = '';
                }).on('drop.rondin', '.rondin-editor__paper', function (e) {

                    e.preventDefault();

                    if (self.mode !== 'edit') return;

                    const transfer = e.originalEvent.dataTransfer;

                    if (!transfer.files.length) return;

                    self.addImage(
                        transfer.files[0],
                        e.originalEvent.clientX,
                        e.originalEvent.clientY
                    );



                });
            }

            place(i, c, t) {
                if (!['blow', 'draw', 'blow-slide', 'draw-slide', 'repeat', 'rest'].includes(t)) return;
                this.stop();
                Object.assign(this.rows[i], {
                    type: t,
                    cell: c,
                    target: Math.max(1, Math.min(this.total, c + (t === 'draw-slide' ? -1 : 1)))
                });
                if (t === 'repeat') Object.assign(this.rows[i], {
                    start: Math.max(1, i - 1),
                    end: Math.max(1, i),
                    count: 2
                });
                this.renderRows();
            }

            addRow(i = this.rows.length) {
                this.stop();
                this.rows.splice(i, 0, this.newRow());
                this.renderRows();
            }

            deleteRow(i) {
                this.stop();
                this.rows.splice(i, 1);
                this.renderRows();
            }

            /**
             * COMPONENT: StatusComponent
             *
             * Display a floating notification.
             *
             * @param {String} message
             * @param {String} type
             * @param {Object} options
             * @returns {RondinEditor}
             */
            status(message, type = 'info', options = {}) {

                const configuration = {

                    success: {
                        title: 'Operación exitosa',
                        icon: 'bi-check-circle-fill',
                        duration: 4000
                    },

                    error: {
                        title: 'No se pudo completar',
                        icon: 'bi-exclamation-circle-fill',
                        duration: 0
                    },

                    warning: {
                        title: 'Verifica la información',
                        icon: 'bi-exclamation-triangle-fill',
                        duration: 6000
                    },

                    info: {
                        title: 'Información',
                        icon: 'bi-info-circle-fill',
                        duration: 4000
                    },

                    loading: {
                        title: 'Procesando',
                        icon: 'bi-arrow-repeat',
                        duration: 0
                    }

                };

                const statusType = Object.prototype.hasOwnProperty.call(
                    configuration, type
                ) ? type : 'info';

                const settings = {
                    ...configuration[statusType],
                    ...options
                };

                const $status = this.$root.find('[data-role="status"]');

                clearTimeout(this.statusTimer);

                if (!message) {
                    return this.hideStatus();
                }

                // STATUS TYPE

                $status.attr('data-status-type', statusType);

                // STATUS ICON

                $status.find('[data-role="status-icon"]')
                    .attr('class', `bi ${settings.icon}`);

                // STATUS TITLE

                $status.find('[data-role="status-title"]')
                    .text(settings.title);

                // STATUS MESSAGE

                $status.find('[data-role="status-message"]')
                    .text(message);

                // SHOW NOTIFICATION

                $status.prop('hidden', false);

                // AUTO DISMISS

                if (settings.duration > 0) {

                    this.statusTimer = setTimeout(() => {

                        this.hideStatus();

                    }, settings.duration);

                }

                return this;
            }
            /**
             * COMPONENT: StatusComponent
             *
             * Hide the current notification.
             */
            hideStatus() {

                clearTimeout(this.statusTimer);

                this.statusTimer = null;

                this.$root
                    .find('[data-role="status"]')
                    .prop('hidden', true);

                return this;
            }
            addImage(file, clientX, clientY) {

                if (this.destroyed || this.mode !== 'edit') {
                    return;
                }

                if (
                    !file ||
                    !['image/png', 'image/jpeg', 'image/webp']
                        .includes(file.type) ||
                    file.size > 2000000
                ) {

                    this.status(
                        'Imagen inválida o mayor a 2 MB',
                        'warning'
                    );

                    return;
                }

                const paper = this.$root.find(
                    '.rondin-editor__paper'
                )[0];

                if (!paper) return;

                const rect = paper.getBoundingClientRect();

                const reader = new FileReader();

                // REGISTER PENDING READER

                this.pendingReaders.add(reader);

                reader.onload = () => {

                    if (this.destroyed) return;

                    this.images.push({

                        src: reader.result,

                        x: clientX == null || !rect.width
                            ? 75
                            : Math.max(
                                0,
                                Math.min(
                                    80,
                                    (clientX - rect.left) /
                                    rect.width * 100
                                )
                            ),

                        y: clientY == null || !rect.height
                            ? 45
                            : Math.max(
                                0,
                                Math.min(
                                    80,
                                    (clientY - rect.top) /
                                    rect.height * 100
                                )
                            ),

                        width: 20

                    });

                    this.renderImages();
                };

                reader.onerror = () => {

                    if (this.destroyed) return;

                    this.status(
                        'No se pudo procesar la imagen.',
                        'error'
                    );
                };

                reader.onloadend = () => {

                    this.pendingReaders.delete(reader);
                };

                reader.readAsDataURL(file);
            }

            renderImages() {
                const $area = this.$root.find('[data-role="images"]').empty();
                this.images.forEach((im, i) => {
                    im.width = Math.max(5, Math.min(80, Number(im.width) || 20));
                    const $box = $('<div class="rondin-editor__image">');
                    const $img = $('<img draggable="false" alt="Imagen de la partitura">').attr('src', im.src);
                    const $resize = $('<button type="button" class="rondin-image-resize" aria-label="Cambiar tamaño">↘</button>');
                    const $delete = $('<button type="button" aria-label="Eliminar imagen">✕</button>').on('click', () => {
                        if (this.mode !== 'edit') return;
                        this.images.splice(i, 1);
                        this.renderImages();
                    });
                    const paint = () => $box.css({left: im.x + '%', top: im.y + '%', width: im.width + '%'});
                    $box.append($img, $delete, $resize);
                    $area.append($box);
                    paint();
                    const clamp = () => {
                        const r = $area[0].getBoundingClientRect();
                        if (!r.width || !r.height) return;
                        im.x = Math.max(0, Math.min(Number(im.x) || 0, 100 - im.width));
                        im.y = Math.max(0, Math.min(Number(im.y) || 0, 100 - $box[0].offsetHeight / r.height * 100));
                        paint();
                    };
                    $img.on('load', clamp);
                    if ($img[0].complete) clamp();
                    $box.on('pointerdown', e => {
                        const p = e.originalEvent, resize = e.target === $resize[0];
                        if (this.mode !== 'edit' || (!resize && e.target.tagName === 'BUTTON')) return;
                        e.preventDefault();
                        e.stopPropagation();
                        const el = $box[0], r = $area[0].getBoundingClientRect();
                        const start = {x: im.x, y: im.y, width: im.width};
                        el.setPointerCapture(p.pointerId);
                        el.onpointermove = m => {
                            if (m.pointerId !== p.pointerId) return;
                            const dx = (m.clientX - p.clientX) / r.width * 100,
                                dy = (m.clientY - p.clientY) / r.height * 100;
                            if (resize) im.width = Math.max(5, Math.min(80, 100 - start.x, start.width + dx));
                            else {
                                im.x = start.x + dx;
                                im.y = start.y + dy;
                            }
                            paint();
                            clamp();
                        };
                        el.onpointerup = el.onpointercancel = el.onlostpointercapture = () => {
                            el.onpointermove = null;
                        };
                    });
                });
            }

            getData() {
                return {
                    title: this.$root.find('[data-role="title"]').val(),
                    author: this.$root.find('[data-role="author"]').val(),
                    bpm: +this.$root.find('[data-role="bpm"]').val(),
                    tuning: this.options.tuning,
                    rows: this.rows,
                    images: this.images
                };
            }

            save() {
                try {
                    localStorage.setItem(this.options.storageKey, JSON.stringify(this.getData()));
                    this.status('Guardado localmente');
                } catch (e) {
                    this.status('No se pudo guardar: almacenamiento lleno o bloqueado');
                }
            }

            load() {
                try {
                    let d = JSON.parse(localStorage.getItem(this.options.storageKey));
                    if (!d) return;
                    this.stop();
                    this.rows = d.rows;
                    this.images = d.images || [];
                    for (let k of ['title', 'author', 'bpm']) this.$root.find(`[data-role="${k}"]`).val(d[k]);
                    this.$root.find('[data-role="title"]').trigger('input');
                    this.$root.find('[data-role="author"]').trigger('input');
                    this.renderRows();
                    this.renderImages();
                } catch (e) {
                    this.status('No se pudo abrir');
                }
            }

            export() {
                let url = URL.createObjectURL(new Blob([JSON.stringify(this.getData(), null, 2)], {type: 'application/json'}));
                let a = document.createElement('a');
                a.href = url;
                a.download = 'rondin.json';
                a.click();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            }

            stop() {
                this.run++;
                this.playing = false;
                if (this.osc) {
                    try {
                        this.osc.stop();
                    } catch (e) {
                    }
                    this.osc = null;
                }
                this.$root.find('.is-playing').removeClass('is-playing');
            }

            async play() {
                this.stop();
                let token = this.run;
                this.playing = true;
                let sequence = [];
                this.rows.forEach((r, i) => {
                    if (r.type === 'repeat') {
                        let start = Math.max(0, r.start - 1), end = Math.min(i, r.end);
                        for (let n = 1; n < r.count; n++) for (let j = start; j < end; j++) if (this.rows[j].type !== 'repeat') sequence.push(j);
                    } else {
                        sequence.push(i);
                        for (const b of this.repeats.filter(b => b.end === i)) {
                            for (let n = 1; n < b.count; n++) for (let j = b.start; j <= b.end; j++) if (this.rows[j].type !== 'repeat') sequence.push(j);
                        }
                    }
                });
                let bpm = Math.max(30, Math.min(240, +this.getData().bpm || 90));
                let wait = ms => new Promise(r => setTimeout(r, ms));
                this.status('Reproducción visual; audio solo con mapa de notas configurado');
                for (let i of sequence) {
                    if (token !== this.run) return;
                    let r = this.rows[i];
                    this.$root.find('.is-playing').removeClass('is-playing');
                    this.$root.find(`[data-row="${i}"]`).addClass('is-playing');
                    for (let n = 0; n < r.count; n++) {
                        if (token !== this.run) return;
                        let cells = r.type.includes('slide') ? Array.from({length: Math.abs(r.target - r.cell) + 1}, (_, j) => r.cell + j * Math.sign(r.target - r.cell)) : [r.cell];
                        for (let c of cells) {
                            if (token !== this.run) return;
                            this.$root.find('[data-hole]').removeClass('is-playing');
                            if (r.type !== 'rest') this.$root.find(`[data-hole="${c}"]`).addClass('is-playing');
                            await wait(60000 / bpm * r.beats / cells.length);
                        }
                    }
                }
                if (token === this.run) {
                    this.stop();
                    this.status('Reproducción finalizada');
                }
            }
        }

        const proto = RondinEditor.prototype;
        /**
         * Build responsive musical row configuration.
         *
         * @param {Object} row
         * @param {number} rowIndex
         * @returns {jQuery}
         */
        proto.buildRowControls = function (row, rowIndex) {

            const self = this;

            const actionLabels = {
                rest: 'Silencio',
                blow: 'Soplar',
                draw: 'Inhalar',
                'blow-slide': 'Soplar y mover',
                'draw-slide': 'Inhalar y mover',
                repeat: 'Repetir'
            };

            const $controls = $(`
        <div class="rondin-editor__row-controls" hidden>

            <header class="rondin-editor__row-controls-header">

                <div class="rondin-editor__row-controls-identity">

                    <div class="rondin-editor__row-controls-symbol"></div>

                    <div class="rondin-editor__row-controls-heading">

                        <strong data-role="row-action-name"></strong>

                        <small data-role="row-action-description"></small>

                    </div>

                </div>

                <button
                    type="button"
                    data-action="row-controls-close"
                    class="rondin-editor__row-controls-close"
                    aria-label="Cerrar configuración">

                    <i class="bi bi-x-lg"></i>

                </button>

            </header>

            <div class="rondin-editor__row-controls-body"></div>

            <footer class="rondin-editor__row-controls-footer">

                <button type="button" data-action="insert">

                    <i class="bi bi-plus-lg"></i>

                    <span>Insertar fila</span>

                </button>

                <button type="button" data-action="delete">

                    <i class="bi bi-trash3"></i>

                    <span>Eliminar fila</span>

                </button>

            </footer>

        </div>
    `);

            // ==========================================
            // HEADER INFORMATION
            // ==========================================

            $controls
                .find('.rondin-editor__row-controls-symbol')
                .text(this.symbol(row));

            $controls
                .find('[data-role="row-action-name"]')
                .text(actionLabels[row.type] || 'Acción musical');

            $controls
                .find('[data-role="row-action-description"]')
                .text(
                    row.type === 'rest' || row.type === 'repeat'
                        ? `Fila ${rowIndex + 1}`
                        : `Fila ${rowIndex + 1} · Celda ${row.cell}`
                );

            const $body = $controls.find(
                '.rondin-editor__row-controls-body'
            );

            // ==========================================
            // FIELD CONTAINER
            // ==========================================

            const createField = (
                key,
                label,
                icon,
                $input
            ) => {

                const $field = $('<label>', {
                    class: 'rondin-editor__row-field',
                    'data-row-field': key
                });

                const $label = $('<span>', {
                    class: 'rondin-editor__row-field-label'
                });

                $label.append(
                    $('<i>', {
                        class: `bi ${icon}`
                    }),
                    $('<span>').text(label)
                );

                $field.append($label, $input);

                return $field;
            };

            // ==========================================
            // SELECT FIELD
            // ==========================================

            const field = (key, label, icon, values) => {

                const $select = $('<select>').attr({
                    'data-field': key,
                    'aria-label': label
                });

                values.forEach(([value, text]) => {

                    $select.append(
                        $('<option>')
                            .val(value)
                            .text(text)
                    );

                });

                $select.val(String(row[key]));

                return createField(
                    key,
                    label,
                    icon,
                    $select
                );
            };

            // ==========================================
            // NUMERIC FIELD
            // ==========================================

            const num = (
                key,
                label,
                icon,
                min,
                max,
                step = 1
            ) => {

                const $input = $('<input>', {
                    type: 'number',
                    'data-field': key,
                    'aria-label': label,
                    min,
                    max,
                    step
                }).val(row[key]);

                return createField(
                    key,
                    label,
                    icon,
                    $input
                );
            };

            // ==========================================
            // MUSICAL ACTION TYPE
            // ==========================================

            $body.append(
                field(
                    'type',
                    'Acción musical',
                    'bi-music-note-beamed',
                    [
                        ['rest', '— Silencio'],
                        ['blow', '↓ Soplar'],
                        ['draw', '↑ Inhalar'],
                        ['blow-slide', '↓→ Soplar y mover'],
                        ['draw-slide', '←↑ Inhalar y mover'],

                        ...(row.type === 'repeat'
                            ? [['repeat', 'Repetir (anterior)']]
                            : [])
                    ]
                )
            );

            // ==========================================
            // LEGACY REPEAT CONFIGURATION
            // ==========================================

            if (row.type === 'repeat') {

                $body.append(
                    num(
                        'start',
                        'Desde fila',
                        'bi-arrow-bar-up',
                        1,
                        rowIndex || 1
                    ),

                    num(
                        'end',
                        'Hasta fila',
                        'bi-arrow-bar-down',
                        1,
                        rowIndex || 1
                    ),

                    num(
                        'count',
                        'Repeticiones',
                        'bi-repeat',
                        2,
                        16
                    )
                );

            } else {

                // ==========================================
                // REGISTER
                // ==========================================

                $body.append(
                    field(
                        'register',
                        'Registro',
                        'bi-soundwave',
                        [
                            ['normal', 'Normal'],
                            ['low', 'Grave'],
                            ['high', 'Aguda']
                        ]
                    ),

                    // ==========================================
                    // ACTION COUNT
                    // ==========================================

                    num(
                        'count',
                        'Veces',
                        'bi-repeat',
                        1,
                        16
                    ),

                    // ==========================================
                    // ACTION DURATION
                    // ==========================================

                    num(
                        'beats',
                        'Pulsos',
                        'bi-clock',
                        0.25,
                        16,
                        0.25
                    )
                );

            }

            // ==========================================
            // SLIDE DESTINATION
            // ==========================================

            if (row.type.includes('slide')) {

                $body.append(
                    num(
                        'target',
                        'Celda destino',
                        'bi-arrow-left-right',
                        1,
                        self.total
                    )
                );

            }

            return $controls;
        };
        /**
         * Manage musical cell interaction.
         *
         * - Empty cell: place selected musical action.
         * - Existing action: open its configuration.
         * - Selected cell: toggle configuration.
         *
         * @param {number} rowIndex
         * @param {number} cell
         * @returns {RondinEditor}
         */
        proto.handleCellClick = function (rowIndex, cell) {

            if (this.mode !== 'edit') {
                return this;
            }

            const row = this.rows[rowIndex];

            if (!row || cell < 1 || cell > this.total) {
                return this;
            }

            // ==========================================
            // VERIFY EXISTING MUSICAL ACTION
            // ==========================================

            const hasAction =
                row.cell === cell &&
                row.type !== 'rest' &&
                row.type !== 'repeat';

            // ==========================================
            // VERIFY CURRENT CONFIGURATION STATE
            // ==========================================

            const $currentRow = this.$root.find(
                `[data-row="${rowIndex}"]`
            );

            const isOpen = !$currentRow
                .find('.rondin-editor__row-controls')
                .prop('hidden');

            // ==========================================
            // EXISTING ACTION
            // ==========================================

            if (hasAction) {

                this.setRowControlsVisible(
                    rowIndex,
                    !isOpen
                );

                return this;
            }

            // ==========================================
            // PLACE NEW MUSICAL ACTION
            // ==========================================

            this.place(
                rowIndex,
                cell,
                this.tool
            );

            // ==========================================
            // OPEN CONFIGURATION AFTER RENDER
            // ==========================================

            this.setRowControlsVisible(
                rowIndex,
                true
            );

            return this;
        };
        /**
         * Manage musical row configuration visibility.
         *
         * @param {number} rowIndex
         * @param {boolean} visible
         * @returns {RondinEditor}
         */
        /**
         * Manage musical row configuration visibility.
         *
         * @param {number|null} rowIndex
         * @param {boolean} visible
         * @returns {RondinEditor}
         */
        proto.setRowControlsVisible = function (
            rowIndex,
            visible = true
        ) {

            const $r = this.$root;

            const $row = $r.find(
                `[data-row="${rowIndex}"]`
            );

            const isVisible =
                Boolean(visible) &&
                this.mode === 'edit' &&
                $row.length > 0;

            // ==========================================
            // RESET ALL ROWS
            // ==========================================

            $r.find('.rondin-editor__row-controls')
                .prop('hidden', true);

            $r.find('.rondin-editor__row-menu')
                .attr('aria-expanded', 'false');

            $r.find('.rondin-editor__row')
                .removeClass('is-configuring');

            $r.find('.rondin-editor__cell')
                .removeClass('is-active-cell');

            // ==========================================
            // CLOSE CONFIGURATION
            // ==========================================

            if (!isVisible) {

                this.renderRepeats();

                return this;
            }

            // ==========================================
            // OPEN SELECTED ROW
            // ==========================================

            $row.find('.rondin-editor__row-controls')
                .prop('hidden', false);

            $row.find('.rondin-editor__row-menu')
                .attr('aria-expanded', 'true');

            $row.addClass('is-configuring');

            // ==========================================
            // HIGHLIGHT SELECTED CELL
            // ==========================================

            const row = this.rows[rowIndex];

            if (row) {

                $row.find(`[data-cell="${row.cell}"]`)
                    .addClass('is-active-cell');
            }

            // ==========================================
            // UPDATE REPEAT POSITIONS
            // ==========================================

            this.renderRepeats();

            return this;
        };
        /**
         * Load external score configuration.
         *
         * Supports:
         * - Database persistence.
         * - AJAX responses.
         * - JSON configuration.
         * - Existing score editing.
         *
         * Does not use localStorage.
         */
        proto.loadData = function (data = null) {
            if (this.destroyed) {

                return {
                    success: false,
                    loaded: false,
                    errors: {
                        load: [
                            'La instancia del editor fue destruida.'
                        ]
                    },
                    data: null
                };
            }
            let step = 1;
            let stepName = 'VALIDATE_DATA';

            try {

                // ==========================================
                // STEP 1 - NORMALIZE DATA
                // ==========================================

                if (typeof data === 'string') {

                    data = JSON.parse(data);
                }

                if (data === null) {

                    return {
                        success: true,
                        loaded: false,
                        errors: {}
                    };
                }

                if (
                    typeof data !== 'object' ||
                    Array.isArray(data) ||
                    !Array.isArray(data.rows) ||
                    data.rows.length === 0
                ) {

                    throw new Error(
                        'La configuración de la partitura es inválida.'
                    );
                }

                // ==========================================
                // STEP 2 - VALIDATE CATALOGS
                // ==========================================

                step = 2;
                stepName = 'VALIDATE_CATALOGS';

                const selection = {

                    instrumentKey: data.instrumentKey,

                    tuningKey: data.tuningKey || data.tuning,

                    groupingKey: data.groupingKey

                };

                const catalogs = [

                    ['instruments', 'instrumentKey'],

                    ['tunings', 'tuningKey'],

                    ['groupings', 'groupingKey']

                ];

                for (const [catalog, key] of catalogs) {

                    const exists = this.options[catalog].some(
                        item => item.key === selection[key]
                    );

                    if (!exists) {

                        throw new Error(
                            `Configuración no disponible: ${key} = ${selection[key]}`
                        );
                    }
                }

                const instrument = this.options.instruments.find(
                    item => item.key === selection.instrumentKey
                );

                const totalCells = Number(instrument.totalCells);

                // ==========================================
                // STEP 3 - PREPARE ACTIONS
                // ==========================================

                step = 3;
                stepName = 'PREPARE_ACTIONS';

                const rows = data.rows.map((row, index) => {

                    const item = {

                        ...this.newRow(),

                        ...row,

                        cell: Number(row.cell),

                        target: Number(row.target ?? row.cell),

                        count: Number(row.count ?? 1),

                        beats: Number(row.beats ?? 1),

                        start: Number(row.start ?? 1),

                        end: Number(row.end ?? 1)

                    };

                    if (
                        !Number.isInteger(item.cell) ||
                        item.cell < 1 ||
                        item.cell > totalCells
                    ) {

                        throw new Error(
                            `Celda inválida en la fila ${index + 1}.`
                        );
                    }

                    if (
                        item.type.includes('slide') &&
                        (
                            !Number.isInteger(item.target) ||
                            item.target < 1 ||
                            item.target > totalCells
                        )
                    ) {

                        throw new Error(
                            `Destino inválido en la fila ${index + 1}.`
                        );
                    }

                    return item;

                });

                // ==========================================
                // STEP 4 - PREPARE REPEATS
                // ==========================================

                step = 4;
                stepName = 'PREPARE_REPEATS';

                const repeats = (data.repeats ?? []).map(
                    (repeat, index) => {

                        const item = {

                            start: Number(repeat.start),

                            end: Number(repeat.end),

                            x: Number(repeat.x),

                            count: Number(repeat.count)

                        };

                        if (
                            !Number.isInteger(item.start) ||
                            !Number.isInteger(item.end) ||
                            item.start < 0 ||
                            item.end < item.start ||
                            item.end >= rows.length
                        ) {

                            throw new Error(
                                `Repetición inválida: ${index + 1}.`
                            );
                        }

                        return item;

                    }
                );

                // ==========================================
                // STEP 5 - PREPARE IMAGES
                // ==========================================

                step = 5;
                stepName = 'PREPARE_IMAGES';

                const images = (data.images ?? []).map(image => ({

                    id: image.id ?? null,

                    src: image.src,

                    x: Number(image.x ?? 0),

                    y: Number(image.y ?? 0),

                    width: Number(image.width ?? 20)

                }));

                // ==========================================
                // STEP 6 - PREPARE MEDIA
                // ==========================================

                step = 6;
                stepName = 'PREPARE_MEDIA';

                const youtube = {

                    enabled: false,

                    url: '',

                    position: 'bottom',

                    autoplay: false,

                    allowFullscreen: true,

                    ...(data.media?.youtube ?? {}),

                    available: this.options.media.youtube.available

                };

                if (
                    youtube.url &&
                    !this.getYouTubeId(youtube.url)
                ) {

                    throw new Error(
                        'El enlace guardado de YouTube es inválido.'
                    );
                }

                // ==========================================
                // STEP 7 - APPLY CONFIGURATION
                // ==========================================

                step = 7;
                stepName = 'APPLY_CONFIGURATION';

                this.stop();

                this.resolveConfiguration(selection);

                this.options.noteMap =
                    data.noteMap ?? this.options.noteMap;

                this.options.bpm =
                    Number(data.bpm ?? 90);

                this.rows = rows;

                this.repeats = repeats;

                this.images = images;

                // ==========================================
                // STEP 8 - APPLY SCORE INFORMATION
                // ==========================================

                step = 8;
                stepName = 'APPLY_SCORE_INFORMATION';

                this.$root
                    .find('[data-role="title"]')
                    .val(data.title ?? '')
                    .trigger('input');

                this.$root
                    .find('[data-role="author"]')
                    .val(data.author ?? '')
                    .trigger('input');

                this.$root
                    .find('[data-role="bpm"]')
                    .val(this.options.bpm);

                // ==========================================
                // STEP 9 - PERSISTENCE CONTEXT
                // ==========================================

                step = 9;
                stepName = 'PERSISTENCE_CONTEXT';

                this.setPersistenceContext(
                    data.id

                        ? {
                            id: Number(data.id),

                            uuid: data.uuid,

                            revision: Number(data.revision)
                        }

                        : {}
                );

                // ==========================================
                // STEP 10 - RENDER EDITOR
                // ==========================================

                step = 10;
                stepName = 'RENDER_EDITOR';

                this.syncInstrumentSettings();

                this.renderInstrument();

                this.renderRows();

                this.renderImages();

                this.renderRepeats();

                this.setYouTube(youtube);

                this.updateSaveState();

                // ==========================================
                // STEP 11 - SUCCESS
                // ==========================================

                step = 11;
                stepName = 'SUCCESS';

                this.status(
                    'Partitura cargada correctamente.'
                );

                const result = {

                    success: true,

                    loaded: true,

                    step,

                    stepName,

                    errors: {},

                    data: this.getData(),

                    persistenceContext: this.persistenceContext

                };

                this.emit('load:success', result);

                return result;

            } catch (error) {

                const result = {

                    success: false,

                    loaded: false,

                    step,

                    stepName,

                    errors: {

                        load: [error.message]

                    },

                    data: null

                };

                this.status(
                    'No se pudo cargar la partitura.'
                );

                this.emit('load:error', result);

                console.error(
                    '[RondinEditor] Load error:',
                    result
                );

                return result;
            }
        };
        /**
         * Build Rondin Studio layout.
         *
         * - Sticky toolbar.
         * - Configuration offcanvas.
         * - Score workspace.
         * - YouTube integration.
         * - Fixed responsive musical tools.
         *
         * @returns {RondinEditor}
         */
        /**
         * Build and initialize all Rondin Studio components.
         *
         * @returns {RondinEditor}
         */
        proto.buildStudio = function () {

            const $root = this.$root;

            // ==========================================
            // COMPONENT REFERENCES
            // ==========================================

            const $toolbar = $root.find(
                '.rondin-editor__toolbar'
            );

            const $musicalTools = $root.find(
                '.rondin-editor__tools'
            );

            const $scoreScroll = $root.find(
                '.rondin-editor__scroll'
            );

            const $imageSettings = $root.children('label');

            // ==========================================
            // SCORE METADATA COMPONENT
            // ==========================================

            const $scoreMetadata =
                this.buildScoreMetadata($toolbar);

            // ==========================================
            // IMAGE SETTINGS COMPONENT
            // ==========================================

            this.buildImageSettings($imageSettings);

            // ==========================================
            // CONFIGURATION SIDEBAR COMPONENT
            // ==========================================

            const $sidebar = this.buildConfigurationSidebar(
                $scoreMetadata,
                $imageSettings
            );

            // ==========================================
            // TOOLBAR COMPONENT
            // ==========================================

            this.buildToolbar($toolbar);

            // ==========================================
            // WORKSPACE COMPONENT
            // ==========================================

            this.buildWorkspace(
                $sidebar,
                $scoreScroll
            );

            // ==========================================
            // YOUTUBE COMPONENT
            // ==========================================

            this.buildYouTube(
                $sidebar,
                $scoreScroll
            );

            // ==========================================
            // CONFIGURATION SIDEBAR LAYOUT
            // ==========================================

            this.buildConfigurationSidebarLayout($sidebar);

            // ==========================================
            // CONFIGURATION BACKDROP COMPONENT
            // ==========================================

            this.buildConfigurationBackdrop();

            // ==========================================
            // STATUS COMPONENT
            // ==========================================

            this.buildStatus();

            // ==========================================
            // SCORE ACTIONS COMPONENT
            // ==========================================

            this.buildScoreActions();

            // ==========================================
            // INITIAL CONFIGURATION STATE
            // ==========================================

            this.setConfigurationVisible(false);

            // ==========================================
            // MUSICAL TOOLS COMPONENT
            // Desktop / Tablet / Mobile
            // ==========================================

            this.buildMusicalTools($musicalTools);

            return this;
        };
        /**
         * Build score metadata component.
         *
         * @param {jQuery} $toolbar
         * @returns {jQuery}
         */
        proto.buildScoreMetadata = function ($toolbar) {

            const $metadata = $('<div>', {
                class: 'rondin-editor__meta'
            });

            const fields = [
                {
                    key: 'title',
                    label: 'Título de la melodía'
                },
                {
                    key: 'author',
                    label: 'Autor'
                }
            ];

            fields.forEach(field => {

                const $input = $toolbar.find(
                    `[data-role="${field.key}"]`
                );

                const $label = $('<label>')
                    .text(field.label)
                    .append($input);

                $metadata.append($label);

            });

            return $metadata;
        };
        /**
         * Build image settings component.
         *
         * @param {jQuery} $imageSettings
         * @returns {RondinEditor}
         */
        proto.buildImageSettings = function ($imageSettings) {

            $imageSettings.contents().filter(function () {

                return this.nodeType === 3;

            }).remove();

            $imageSettings.prepend('Agregar imagen ');

            return this;
        };
        /**
         * Build configuration sidebar component.
         *
         * @param {jQuery} $scoreMetadata
         * @param {jQuery} $imageSettings
         * @returns {jQuery}
         */
        proto.buildConfigurationSidebar = function (
            $scoreMetadata,
            $imageSettings
        ) {

            const $sidebar = $(`
        <aside
            class="rondin-editor__sidebar"
            aria-label="Configuración"
            hidden
        ></aside>
    `);

            // ==========================================
            // INSTRUMENT SETTINGS COMPONENT
            // ==========================================

            this.buildInstrumentSettings($sidebar);

            // ==========================================
            // SCORE METADATA COMPONENT
            // ==========================================

            $sidebar.append(
                '<h3>Melodía</h3>',
                $scoreMetadata
            );

            // ==========================================
            // IMAGE SETTINGS COMPONENT
            // ==========================================

            $sidebar.append(
                '<h3>Imagen / QR</h3>',
                $imageSettings
            );

            return $sidebar;
        };
        /**
         * Build configuration sidebar layout.
         *
         * @param {jQuery} $sidebar
         * @returns {RondinEditor}
         */
        proto.buildConfigurationSidebarLayout = function ($sidebar) {

            // ==========================================
            // SIDEBAR CONTENT
            // ==========================================

            const $content = $('<div>', {
                class: 'rondin-editor__sidebar-content'
            });

            $content.append(
                $sidebar.contents()
            );

            // ==========================================
            // SIDEBAR HEADER
            // ==========================================

            const $header = $(`
        <header class="rondin-editor__sidebar-header">

            <div class="rondin-editor__sidebar-heading">

                <i class="bi bi-sliders"
                   aria-hidden="true"></i>

                <span>Configuración</span>

                <button
                    type="button"
                    data-action="configuration-close"
                    aria-label="Cerrar configuración"
                    title="Cerrar configuración"
                >
                    <i class="bi bi-x-lg"
                       aria-hidden="true"></i>
                </button>

            </div>

            <p>Personaliza tu instrumento y partitura.</p>

        </header>
    `);

            // ==========================================
            // BUILD SIDEBAR LAYOUT
            // ==========================================

            $sidebar.append(
                $header,
                $content
            );

            return this;
        };
        /**
         * Build configuration backdrop component.
         *
         * @returns {RondinEditor}
         */
        proto.buildConfigurationBackdrop = function () {

            const $backdrop = $(`
        <div
            class="rondin-editor__sidebar-backdrop"
            data-action="configuration-close"
            hidden
        ></div>
    `);

            this.$root.append($backdrop);

            return this;
        };
        /**
         * Build main workspace component.
         *
         * @param {jQuery} $sidebar
         * @param {jQuery} $scoreScroll
         * @returns {RondinEditor}
         */
        proto.buildWorkspace = function (
            $sidebar,
            $scoreScroll
        ) {

            const $workspace = $('<div>', {
                class: 'rondin-editor__workspace'
            });

            $workspace.append(
                $sidebar,
                $scoreScroll
            );

            this.$root.append($workspace);

            return this;
        };
        /**
         * Build editor status component.
         *
         * @returns {RondinEditor}
         */
        proto.buildStatus = function () {

            const $status = this.$root.find(
                '[data-role="status"]'
            );

            this.$root.append($status);

            return this;
        };
        /**
         * Build score actions component.
         *
         * @returns {RondinEditor}
         */
        proto.buildScoreActions = function () {

            const $addButton = this.$root.find(
                '[data-action="add"]'
            );

            $addButton.empty().append(

                $('<i>', {
                    class: 'bi bi-plus-lg',
                    'aria-hidden': 'true'
                }),

                $('<span>').text('Agregar acción')

            );

            $addButton.attr({
                type: 'button',
                title: 'Agregar acción musical',
                'aria-label': 'Agregar acción musical'
            });

            return this;
        };
        /**
         * ==========================================
         * COMPONENT: ToolbarComponent
         * ==========================================
         *
         * Responsibilities:
         * - Brand identity.
         * - Configuration access.
         * - Editor modes.
         * - Playback controls.
         * - Document actions.
         * - Responsive layout.
         *
         * @param {jQuery} $toolbar
         * @returns {RondinEditor}
         */
        proto.buildToolbar = function ($toolbar) {

            // ==========================================
            // BRAND COMPONENT
            // ==========================================

            const $brand = $(`
        <div class="rondin-editor__brand">
            <strong>Rondín Studio</strong>
            <small>Editor de tablaturas</small>
        </div>
    `);

            // ==========================================
            // CONFIGURATION BUTTON
            // ==========================================

            const $configuration = $(`
        <button
            type="button"
            class="rondin-editor__configuration-toggle"
            data-action="configuration"
            aria-expanded="false"
            aria-label="Configuración"
            title="Configuración"
        >
            <i class="bi bi-gear" aria-hidden="true"></i>
        </button>
    `);

            // ==========================================
            // ACTION DEFINITIONS
            // ==========================================

            const actions = [
                {
                    action: 'edit',
                    icon: 'bi-pencil-square',
                    label: 'Editar'
                },
                {
                    action: 'view',
                    icon: 'bi-eye',
                    label: 'Ver'
                },
                {
                    action: 'play',
                    icon: 'bi-play-fill',
                    label: 'Reproducir'
                },
                {
                    action: 'stop',
                    icon: 'bi-stop-fill',
                    label: 'Detener'
                },
                {
                    action: 'save',
                    icon: 'bi-floppy',
                    label: 'Guardar',
                    showLabel: true
                },
                {
                    action: 'load',
                    icon: 'bi-folder2-open',
                    label: 'Abrir',
                    showLabel: true
                },
                {
                    action: 'export',
                    icon: 'bi-filetype-json',
                    label: 'Exportar JSON',
                    hidden: true
                },
                {
                    action: 'print',
                    icon: 'bi-printer',
                    label: 'Imprimir',
                    hidden: true
                }
            ];

            // ==========================================
            // BUILD ACTION BUTTONS
            // ==========================================

            const buttons = {};

            actions.forEach(config => {

                const $button = $toolbar.find(
                    `[data-action="${config.action}"]`
                );

                $button.empty();

                $button.attr({
                    type: 'button',
                    title: config.label,
                    'aria-label': config.label
                });

                $button.addClass(
                    config.showLabel
                        ? 'rondin-editor__toolbar-button'
                        : 'rondin-editor__toolbar-icon'
                );

                $button.append(
                    $('<i>', {
                        class: `bi ${config.icon}`,
                        'aria-hidden': 'true'
                    })
                );

                if (config.showLabel) {

                    $button.append(
                        $('<span>').text(config.label)
                    );

                }

                $button.prop(
                    'hidden',
                    Boolean(config.hidden)
                );

                buttons[config.action] = $button;

            });

            // ==========================================
            // BPM COMPONENT
            // ==========================================

            const $bpm = $toolbar
                .find('[data-role="bpm"]')
                .closest('label')
                .addClass('rondin-editor__toolbar-bpm');

            $bpm.find('input').attr({
                'aria-label': 'Pulsos por minuto',
                title: 'Pulsos por minuto'
            });

            // ==========================================
            // MODE COMPONENT
            // ==========================================

            const $mode = $('<div>', {
                class: 'rondin-editor__toolbar-mode'
            }).append(
                $configuration,
                buttons.edit,
                buttons.view
            );

            // ==========================================
            // PLAYBACK COMPONENT
            // ==========================================

            const $playback = $('<div>', {
                class: 'rondin-editor__toolbar-playback'
            }).append(
                $bpm,
                buttons.play,
                buttons.stop
            );

            // ==========================================
            // DOCUMENT COMPONENT
            // ==========================================

            const $document = $('<div>', {
                class: 'rondin-editor__toolbar-document'
            }).append(
                buttons.save,
                buttons.load,
                buttons.export,
                buttons.print
            );

            // ==========================================
            // BUILD TOOLBAR LAYOUT
            // ==========================================

            $toolbar.empty().append(
                $brand,
                $mode,
                $playback,
                $document
            );

            return this;
        };
        /**
         * Build permanent musical tools panel.
         *
         * @param {jQuery} $tools
         * @returns {RondinEditor}
         */
        proto.buildMusicalTools = function ($tools) {

            if (!$tools || !$tools.length) {
                return this;
            }

            const $sheet = $(`
        <section class="rondin-editor__musical-sheet">

            <header class="rondin-editor__musical-sheet-header">

                <i class="bi bi-music-note-beamed"></i>

                <span>Acciones musicales</span>

            </header>

            <div class="rondin-editor__musical-sheet-content">
            </div>

        </section>
    `);

            // MOVE EXISTING MUSICAL TOOLS

            $sheet
                .find('.rondin-editor__musical-sheet-content')
                .append($tools);

            // ADD TO EDITOR ROOT

            this.$root.append($sheet);

            // RESERVE AVAILABLE SPACE

            this.initMusicalToolsLayout();

            return this;
        };
        /**
         * Synchronize musical tools height with editor layout.
         *
         * @returns {RondinEditor}
         */
        proto.initMusicalToolsLayout = function () {

            const root = this.$root[0];

            const sheet = this.$root
                .find('.rondin-editor__musical-sheet')[0];

            if (!root || !sheet) {
                return this;
            }

            // CLEAN PREVIOUS OBSERVER

            if (this.musicalToolsObserver) {

                this.musicalToolsObserver.disconnect();

            }

            const updateLayout = () => {
                if (this.destroyed) return;
                const height = Math.ceil(
                    sheet.getBoundingClientRect().height
                );

                root.style.setProperty(
                    '--musical-sheet-height',
                    `${height}px`
                );

            };

            // OBSERVE RESPONSIVE HEIGHT CHANGES

            this.musicalToolsObserver = new ResizeObserver(
                updateLayout
            );

            this.musicalToolsObserver.observe(sheet);

            updateLayout();

            return this;
        };
        /**
         * Show or hide the configuration sidebar.
         *
         * @param {boolean} visible
         * @returns {RondinEditor}
         */
        proto.setConfigurationVisible = function (visible = false) {

            const isVisible =
                Boolean(visible) && this.mode === 'edit';

            this.configurationVisible = isVisible;

            // ROOT STATE

            this.$root.toggleClass(
                'rondin-editor--configuration-open',
                isVisible
            );

            // SIDEBAR

            this.$root
                .find('.rondin-editor__sidebar')
                .prop('hidden', !isVisible);

            // BACKDROP

            this.$root
                .find('.rondin-editor__sidebar-backdrop')
                .prop('hidden', !isVisible);

            // CONFIGURATION BUTTON

            this.$root
                .find('[data-action="configuration"]')
                .attr('aria-expanded', String(isVisible))
                .toggleClass('is-active', isVisible);

            return this;
        };
        /**
         * Toggle the configuration sidebar.
         *
         * @returns {RondinEditor}
         */
        proto.toggleConfiguration = function () {

            return this.setConfigurationVisible(
                !this.configurationVisible
            );

        };
        const oldInit = proto.init, oldRender = proto.renderRows, oldData = proto.getData, oldLoad = proto.load,
            oldAdd = proto.addRow, oldDelete = proto.deleteRow;
        proto.init = function () {
            this.repeats = [];
            oldInit.call(this);
            if (window.ResizeObserver) {
                this.repeatObserver = new ResizeObserver(() => this.renderRepeats());
                this.repeatObserver.observe(this.$root.find('[data-role=rows]')[0]);
            }
            const $r = this.$root;
            $r.find('[data-tool=repeat]').remove();
            $r.find('.rondin-editor__tools').append('<label class="rondin-editor__repeat-config">Repeticiones <input data-role="repeat-count" type="number" min="2" max="16" value="2"></label><button type="button" data-repeat-add>［ ×N Arrastrar o tocar</button>');
            const el = $r.find('[data-repeat-add]')[0];
            el.addEventListener('pointerdown', e => {
                if (this.mode !== 'edit') return;
                e.preventDefault();
                el.setPointerCapture(e.pointerId);
                let moved = false;
                const move = m => {
                    moved = true;
                };
                const end = m => {
                    el.removeEventListener('pointermove', move);
                    el.removeEventListener('pointerup', end);
                    el.removeEventListener('pointercancel', cancel);
                    if (moved) {
                        const rect = $r.find('[data-role=rows]')[0].getBoundingClientRect();
                        if (m.clientX >= rect.left && m.clientX <= rect.right && m.clientY >= rect.top && m.clientY <= rect.bottom) this.createRepeat(m.clientX, m.clientY);
                    } else this.createRepeat();
                };
                const cancel = () => {
                    el.removeEventListener('pointermove', move);
                    el.removeEventListener('pointerup', end);
                    el.removeEventListener('pointercancel', cancel);
                };
                el.addEventListener('pointermove', move);
                el.addEventListener('pointerup', end);
                el.addEventListener('pointercancel', cancel);
            });
            el.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.createRepeat();
                }
            });
        };
        proto.createRepeat = function (x, y) {
            if (!this.rows.length) this.addRow();
            this.stop();
            const grids = this.$root.find('.rondin-editor__grid').toArray();
            let start = 0;
            if (y !== undefined) {
                let distances = grids.map(g => Math.abs(y - (g.getBoundingClientRect().top + g.offsetHeight / 2)));
                start = distances.indexOf(Math.min(...distances));
            }
            let rect = grids[0].getBoundingClientRect();
            this.repeats.push({
                start,
                end: Math.min(start + 2, this.rows.length - 1),
                x: x === undefined ? 35 : Math.max(5, Math.min(95, (x - rect.left) / rect.width * 100)),
                count: Math.max(2, Math.min(16, +this.$root.find('[data-role=repeat-count]').val() || 2))
            });
            this.renderRepeats();
        };

        proto.renderRows = function () {

            if (this.destroyed) return;

            oldRender.call(this);

            this.renderRepeats();
        };
        proto.renderRepeats = function () {
            if (this.destroyed) return;
            const list = this.$root.find('[data-role=rows]')[0];
            if (!list) return;
            $(list).children('.rondin-repeat-layer').remove();
            const grids = $(list).find('.rondin-editor__grid').toArray();
            if (!grids.length) return;
            const layer = $('<div class="rondin-repeat-layer">').appendTo(list);
            const base = list.getBoundingClientRect();
            const bounds = () => grids.map(g => {
                const r = g.getBoundingClientRect();
                return {
                    top: r.top - list.getBoundingClientRect().top,
                    bottom: r.bottom - list.getBoundingClientRect().top,
                    mid: (r.top + r.bottom) / 2
                };
            });
            this.repeats.forEach((r, i) => {
                const b = $('<div class="rondin-bracket"><span class="rondin-bracket__count"></span><button type="button" class="rondin-bracket__handle top" aria-label="Ajustar inicio"></button><button type="button" class="rondin-bracket__handle bottom" aria-label="Ajustar final"></button><button type="button" class="rondin-bracket__delete" aria-label="Eliminar repetición">×</button></div>').appendTo(layer);
                b.find('span').text('×' + r.count);
                const update = () => {
                    let a = bounds();
                    b.css({
                        left: r.x + '%',
                        top: a[r.start].top + 4,
                        height: Math.max(12, a[r.end].bottom - a[r.start].top - 8)
                    });
                };
                update();
                b.find('.rondin-bracket__delete').on('click', () => {
                    this.stop();
                    this.repeats.splice(i, 1);
                    this.renderRepeats();
                });
                b[0].addEventListener('pointerdown', e => {
                    if (this.mode !== 'edit' || e.target.closest('.rondin-bracket__delete')) return;
                    e.preventDefault();
                    this.stop();
                    const mode = e.target.classList.contains('top') ? 'top' : e.target.classList.contains('bottom') ? 'bottom' : 'move';
                    const initial = {...r}, y = e.clientY, x = e.clientX;
                    const node = b[0];
                    node.setPointerCapture(e.pointerId);
                    const nearest = v => {
                        let a = bounds().map(q => Math.abs(q.mid - v));
                        return a.indexOf(Math.min(...a));
                    };
                    const move = m => {
                        if (mode === 'top') r.start = Math.min(r.end, nearest(m.clientY)); else if (mode === 'bottom') r.end = Math.max(r.start, nearest(m.clientY)); else {
                            let a = bounds(), span = initial.end - initial.start;
                            r.start = Math.max(0, Math.min(grids.length - 1 - span, nearest(a[initial.start].mid + m.clientY - y)));
                            r.end = r.start + span;
                            r.x = Math.max(5, Math.min(95, initial.x + (m.clientX - x) / list.clientWidth * 100));
                        }
                        update();
                    };
                    const end = () => {
                        node.removeEventListener('pointermove', move);
                        node.removeEventListener('pointerup', end);
                        node.removeEventListener('pointercancel', end);
                    };
                    node.addEventListener('pointermove', move);
                    node.addEventListener('pointerup', end);
                    node.addEventListener('pointercancel', end);
                });
            });
        };
        const oldMode = proto.setMode;
        proto.setMode = function (m) {
            oldMode.call(this, m);
            this.renderRepeats();
            return this;
        };
        proto.addRow = function (i = this.rows.length) {
            this.repeats.forEach(r => {
                if (i <= r.start) r.start++;
                if (i <= r.end) r.end++;
            });
            oldAdd.call(this, i);
        };
        proto.deleteRow = function (i) {
            this.repeats = this.repeats.filter(r => !(r.start === i && r.end === i));
            this.repeats.forEach(r => {
                if (i < r.start) r.start--;
                if (i <= r.end) r.end--;
            });
            oldDelete.call(this, i);
        };
        proto.getData = function () {
            return {
                ...oldData.call(this),
                repeats: this.repeats,
                instrumentKey: this.options.instrumentKey,
                tuningKey: this.options.tuningKey,
                groupingKey: this.options.groupingKey,
                media: {youtube: {...this.youtube}}
            };
        };
        proto.load = function () {
            try {
                const d = JSON.parse(localStorage.getItem(this.options.storageKey));
                if (!d) return;
                if (!Array.isArray(d.rows)) throw new Error('Filas inválidas');
                const previous = {
                    instrumentKey: this.options.instrumentKey,
                    tuningKey: this.options.tuningKey,
                    groupingKey: this.options.groupingKey
                };
                this.resolveConfiguration({
                    instrumentKey: d.instrumentKey,
                    tuningKey: d.tuningKey || d.tuning,
                    groupingKey: d.groupingKey
                });
                if (d.rows.some(r => r.type !== 'rest' && r.type !== 'repeat' && (r.cell > this.total || (r.type.includes('slide') && r.target > this.total)))) {
                    this.resolveConfiguration(previous);
                    throw new Error('Celdas fuera de rango');
                }
                this.syncInstrumentSettings();
                this.renderInstrument();
                this.repeats = (d.repeats || []).filter(r => Number.isInteger(r.start) && Number.isInteger(r.end) && r.start >= 0 && r.end >= r.start && r.end < d.rows.length);
                oldLoad.call(this);
                this.setYouTube({enabled: false, url: "", position: "bottom", ...(d.media?.youtube || {})});
                this.renderRepeats();
            } catch (e) {
                this.status('No se pudo abrir');
            }
        };


        proto.resolveConfiguration = function (selection = {}) {
            const o = this.options;
            const pick = (catalog, key) => catalog.find(v => v.key === key) || catalog[0];
            const instrument = pick(o.instruments, selection.instrumentKey || o.instrumentKey);
            const tuning = pick(o.tunings, selection.tuningKey || o.tuningKey);
            const grouping = pick(o.groupings, selection.groupingKey || o.groupingKey);
            if (!instrument || !tuning || !grouping) throw new Error('Catálogos de instrumento requeridos');
            if (!Number.isInteger(instrument.totalCells) || instrument.totalCells < 1 || !Number.isInteger(grouping.cellsPerGroup) || grouping.cellsPerGroup < 1) throw new Error('Configuración inválida');
            o.instrumentKey = instrument.key;
            o.tuningKey = tuning.key;
            o.groupingKey = grouping.key;
            o.tuning = tuning.key;
            this.total = instrument.totalCells;
            o.cellsPerGroup = grouping.cellsPerGroup;
            o.groups = Math.ceil(this.total / o.cellsPerGroup);
        };
        proto.buildInstrumentSettings = function ($side) {
            const $config = $('<div class="rondin-editor__meta rondin-editor__configuration">');
            for (const [key, catalog, label] of [['instrumentKey', 'instruments', 'Tipo de rondín'], ['tuningKey', 'tunings', 'Tonalidad / afinación'], ['groupingKey', 'groupings', 'Agrupación']]) {
                const $select = $('<select>').attr('data-config', key);
                this.options[catalog].forEach(item => $select.append($('<option>').val(item.key).text(item.label)));
                $select.val(this.options[key]);
                $select.on('change', () => this.setInstrumentConfiguration({[key]: $select.val()}));
                $config.append($('<label>').text(label).append($select));
            }
            $config.append($('<small>').attr('data-role', 'instrument-summary'));
            $side.append('<h3>Configuración del instrumento</h3>', $config);
            this.syncInstrumentSettings($config);
        };
        proto.syncInstrumentSettings = function ($scope = this.$root) {
            for (const key of ['instrumentKey', 'tuningKey', 'groupingKey']) $scope.find(`[data-config="${key}"]`).val(this.options[key]);
            $scope.find('[data-role="instrument-summary"]').text(`${this.total} celdas · ${this.options.groups} grupos`);
        };
        proto.setInstrumentConfiguration = function (selection) {
            const previous = {
                instrumentKey: this.options.instrumentKey,
                tuningKey: this.options.tuningKey,
                groupingKey: this.options.groupingKey
            };
            this.resolveConfiguration(selection);
            if (this.rows.some(r => r.type !== 'rest' && r.type !== 'repeat' && (r.cell > this.total || (r.type.includes('slide') && r.target > this.total)))) {
                this.resolveConfiguration(previous);
                this.syncInstrumentSettings();
                this.status('No se puede reducir: existen acciones fuera del nuevo rango.');
                return false;
            }
            this.stop();
            this.rows.forEach(r => {
                if (r.type === 'rest') r.cell = Math.min(r.cell, this.total);
                r.target = Math.min(r.target, this.total);
            });
            this.syncInstrumentSettings();
            this.renderInstrument();
            this.renderRows();
            return true;
        };

        // Optional YouTube reference player.
        proto.getYouTubeId = function (value) {
            try {
                const u = new URL(String(value).trim());
                if (!['https:', 'http:'].includes(u.protocol)) return null;
                const host = u.hostname.toLowerCase();
                let id = null;
                if (host === 'youtu.be') id = u.pathname.split('/')[1];
                else if (['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'].includes(host)) {
                    if (u.pathname === '/watch') id = u.searchParams.get('v');
                    else if (/^\/(shorts|embed|live)\//.test(u.pathname)) id = u.pathname.split('/')[2];
                }
                return /^[A-Za-z0-9_-]{11}$/.test(id || '') ? id : null;
            } catch (_) {
                return null;
            }
        };
        proto.setYouTube = function (selection = {}) {
            const next = {...this.youtube, ...selection};
            next.enabled = Boolean(next.enabled);
            next.url = String(next.url || '').trim();
            next.position = ['top', 'bottom', 'side'].includes(next.position) ? next.position : 'bottom';
            if (next.url && !this.getYouTubeId(next.url)) {
                this.status('Introduce un enlace válido de YouTube.');
                return false;
            }
            this.youtube = next;
            this.syncYouTube();
            this.renderYouTube();
            return true;
        };
        proto.buildYouTube = function ($side, $scroll) {
            if (!this.options.media.youtube.available) return;
            const $settings = $('<div class="rondin-editor__media-settings">').append(
                $('<label class="rondin-editor__media-toggle">').append($('<input type="checkbox" data-media="enabled">'), ' Incluir video de YouTube'),
                $('<div data-media="fields">').append(
                    $('<label>').text('Enlace de YouTube').append($('<input type="url" data-media="url" placeholder="https://youtu.be/…">')),
                    $('<label>').text('Ubicación').append($('<select data-media="position">').append(
                        $('<option value="top">Sobre la partitura</option>'), $('<option value="bottom">Debajo de la partitura</option>'), $('<option value="side">Panel lateral</option>'))),
                    $('<button type="button" data-media="apply">Aplicar video</button>'),
                    $('<button type="button" data-media="remove">Eliminar enlace</button>')));
            $side.append('<h3>Recursos multimedia</h3>', $settings);
            const $stage = $('<div class="rondin-editor__media-stage">');
            $scroll.before($stage);
            $stage.append($scroll);
            this.$mediaStage = $stage;
            this.$mediaPanel = $('<section class="rondin-editor__video" aria-label="Video de referencia" hidden>');
            $stage.append(this.$mediaPanel);
            $settings.on('change', '[data-media="enabled"]', e => this.setYouTube({enabled: e.target.checked}));
            $settings.on('change', '[data-media="position"]', e => this.setYouTube({position: e.target.value}));
            $settings.on('click', '[data-media="apply"]', () => this.setYouTube({
                url: $settings.find('[data-media="url"]').val(),
                enabled: true
            }));
            $settings.on('click', '[data-media="remove"]', () => this.setYouTube({url: '', enabled: false}));
            this.syncYouTube();
            this.renderYouTube();
        };
        proto.syncYouTube = function () {
            const $r = this.$root;
            $r.find('[data-media="enabled"]').prop('checked', this.youtube.enabled);
            $r.find('[data-media="fields"]').prop('hidden', !this.youtube.enabled);
            $r.find('[data-media="url"]').val(this.youtube.url);
            $r.find('[data-media="position"]').val(this.youtube.position);
        };
        proto.renderYouTube = function () {
            if (!this.$mediaPanel) return;
            const y = this.youtube, id = y.enabled && this.getYouTubeId(y.url);
            const $p = this.$mediaPanel;
            this.$mediaStage.attr('data-position', id ? y.position : 'none');
            $p.prop('hidden', !id);
            if (!id) {
                $p.empty();
                this.activeVideoId = null;
                return;
            }
            if (this.activeVideoId === id) return;
            this.activeVideoId = id;
            const url = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=' + (y.autoplay ? '1' : '0') + '&playsinline=1';
            const $frame = $('<iframe>').attr({
                src: url,
                title: 'Video de referencia de YouTube',
                allow: 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; web-share',
                referrerpolicy: 'strict-origin-when-cross-origin'
            });
            if (y.allowFullscreen) $frame.attr('allowfullscreen', '');
            $p.empty().append($('<h3>').text('Video de referencia'), $('<div class="rondin-editor__video-frame">').append($frame), $('<a>').attr({
                href: 'https://www.youtube.com/watch?v=' + id,
                target: '_blank',
                rel: 'noopener noreferrer'
            }).text('Abrir en YouTube'));
        };

        // Persistence adapter: no HTTP dependency.
        proto.on = function (name, fn) {

            if (this.destroyed) return this;

            this.$root.on(
                'rondin:' + name + '.rondinExternal',
                fn
            );

            return this;
        };

        proto.off = function (name, fn) {

            if (!name) {

                this.$root.off('.rondinExternal');

                return this;
            }

            this.$root.off(
                'rondin:' + name + '.rondinExternal',
                fn
            );

            return this;
        };

        proto.emit = function (name, data) {

            if (this.destroyed) return this;

            this.$root.triggerHandler(
                'rondin:' + name,
                [data, this]
            );

            return this;
        };
        proto.hasMusicalActions = function () {
            return this.rows.some(r => ['blow', 'draw', 'blow-slide', 'draw-slide'].includes(r.type));
        };
        proto.updateSaveState = function () {
            const enabled = this.mode === 'edit' && !this.saving && this.hasMusicalActions();
            this.$root.find('[data-action=save]').prop('disabled', !enabled).attr('aria-disabled', String(!enabled));
            return enabled;
        };
        /**
         * COMPONENT: ScorePersistenceComponent
         *
         * Manage persistence loading state.
         */
        proto.setSaving = function (value) {

            this.saving = Boolean(value);

            this.updateSaveState();

            if (this.saving) {

                this.status(
                    'Estamos guardando tu partitura.',
                    'loading',
                    {
                        title: 'Guardando partitura'
                    }
                );

            } else {

                const $status = this.$root.find(
                    '[data-role="status"]'
                );

                if ($status.attr('data-status-type') === 'loading') {

                    this.hideStatus();

                }

            }

            return this;
        };
        proto.setPersistenceContext = function (value = {}) {
            this.persistenceContext = {...value};
            return this;
        };
        proto.validate = function () {
            const d = this.getData(), errors = {};
            const fail = (key, msg) => {
                (errors[key] ||= []).push(msg);
            };
            const integer = (v, min, max) => Number.isInteger(v) && v >= min && v <= max;
            const number = (v, min, max) => typeof v === 'number' && Number.isFinite(v) && v >= min && v <= max;
            if (!this.hasMusicalActions()) fail('rows', 'Agrega al menos una acción musical.');
            if (!String(d.title || '').trim() || String(d.title).trim().length > 200) fail('title', 'Ingresa un título de hasta 200 caracteres.');
            if (String(d.author || '').length > 200) fail('author', 'Máximo 200 caracteres.');
            if (!integer(d.bpm, 30, 240)) fail('bpm', 'BPM debe estar entre 30 y 240.');
            for (const [catalog, key] of [['instruments', 'instrumentKey'], ['tunings', 'tuningKey'], ['groupings', 'groupingKey']]) {
                if (!this.options[catalog].some(x => x.key === d[key] && integer(Number(x.id), 1, 2147483647))) fail(key, 'Catálogo o ID inválido.');
            }
            d.rows.forEach((r, i) => {
                const p = 'rows.' + i + '.';
                if (!['rest', 'blow', 'draw', 'blow-slide', 'draw-slide', 'repeat'].includes(r.type)) fail(p + 'type', 'Acción inválida.');
                if (!integer(r.cell, 1, this.total)) fail(p + 'cell', 'Celda fuera de rango.');
                if (String(r.type).includes('slide') && !integer(r.target, 1, this.total)) fail(p + 'target', 'Destino fuera de rango.');
                if (!integer(r.count, 1, 16)) fail(p + 'count', 'Cantidad inválida.');
                if (!number(r.beats, .25, 16)) fail(p + 'beats', 'Duración inválida.');
                if (!['normal', 'low', 'high'].includes(r.register)) fail(p + 'register', 'Registro inválido.');
                if (r.type === 'repeat' && (!integer(r.start, 1, i) || !integer(r.end, r.start, i) || r.count < 2)) fail(p + 'start', 'Repetición antigua inválida.');
            });
            d.repeats.forEach((r, i) => {
                if (!integer(r.start, 0, d.rows.length - 1) || !integer(r.end, r.start, d.rows.length - 1) || !integer(r.count, 2, 16) || !number(r.x, 0, 100)) fail('repeats.' + i, 'Corchete inválido.');
            });
            d.images.forEach((r, i) => {
                if (!r.src || !number(r.x, 0, 100) || !number(r.y, 0, 100) || !number(r.width ?? 20, 5, 80) || r.x + (r.width ?? 20) > 100.001) fail('images.' + i, 'Imagen o posición inválida.');
            });
            const y = d.media.youtube;
            const $url = this.$root.find('[data-media=url]');
            if (y.available && $url.length && String($url.val() || '').trim() !== y.url) fail('media.youtube.url', 'Aplica o elimina el enlace de YouTube antes de guardar.');
            if (y.available && (y.enabled || y.url) && !this.getYouTubeId(y.url)) fail('media.youtube.url', 'Enlace de YouTube inválido.');
            return {success: !Object.keys(errors).length, errors};
        };
        proto.getPersistenceData = function () {
            const validation = this.validate();
            if (!validation.success) return {...validation, data: null};
            const d = this.getData(), o = this.options, ctx = this.persistenceContext || {};
            const find = (list, key) => list.find(x => x.key === key);
            const instrument = find(o.instruments, d.instrumentKey), tuning = find(o.tunings, d.tuningKey),
                grouping = find(o.groupings, d.groupingKey);
            const y = d.media.youtube;
            const data = {
                rondin_score: {
                    ...ctx,
                    title: d.title.trim(),
                    author: d.author || null,
                    bpm: d.bpm,
                    rondin_instrument_id: Number(instrument.id),
                    rondin_tuning_id: Number(tuning.id),
                    rondin_grouping_id: Number(grouping.id),
                    schema_version: 1,
                    configuration: {
                        instrumentKey: d.instrumentKey,
                        tuningKey: d.tuningKey,
                        groupingKey: d.groupingKey,
                        totalCells: this.total,
                        cellsPerGroup: o.cellsPerGroup,
                        noteMap: o.noteMap
                    }
                },
                rondin_score_action: d.rows.map((r, i) => ({
                    sort_order: i,
                    type: r.type,
                    cell: r.cell,
                    target_cell: r.type.includes('slide') ? r.target : null,
                    count: r.count,
                    register: r.register,
                    beats: r.beats,
                    configuration: {start: r.start, end: r.end, target: r.target}
                })),
                rondin_score_repeat: d.repeats.map((r, i) => ({
                    sort_order: i,
                    start_action_index: r.start,
                    end_action_index: r.end,
                    repeat_count: r.count,
                    position_x: r.x
                })),
                rondin_score_image: d.images.map((r, i) => ({
                    id: r.id ?? null,
                    type: 'IMAGE',
                    src: r.src,
                    position_x: r.x,
                    position_y: r.y,
                    width: r.width ?? 20,
                    height: null,
                    z_index: i
                })),
                rondin_score_media: y.available && y.url ? [{
                    type: 'VIDEO',
                    provider: 'YOUTUBE',
                    external_id: this.getYouTubeId(y.url),
                    url: y.url,
                    position: y.position,
                    enabled: !!y.enabled,
                    autoplay: !!y.autoplay,
                    allow_fullscreen: !!y.allowFullscreen,
                    sort_order: 0
                }] : []
            };
            return {success: true, errors: {}, data: JSON.parse(JSON.stringify(data))};
        };
        const localSave = proto.save;
        proto.saveLocal = function () {
            return localSave.call(this);
        };
        /**
         * COMPONENT: ScorePersistenceComponent
         *
         * Validate and request score persistence.
         */
        proto.requestSave = function () {
            if (this.destroyed) {

                return {
                    success: false,
                    errors: {
                        save: [
                            'La instancia del editor fue destruida.'
                        ]
                    },
                    data: null
                };
            }
            if (this.saving || this.mode !== 'edit') {

                return {
                    success: false,
                    errors: {
                        save: ['Guardado no disponible.']
                    },
                    data: null
                };

            }

            const result = this.getPersistenceData();

            // ==========================================
            // VALIDATION ERROR
            // ==========================================

            if (!result.success) {

                this.status(
                    Object.values(result.errors).flat().join('\n'),
                    'error',
                    {
                        title: 'No se pudo guardar'
                    }
                );

                this.emit('save:error', result);

                return result;

            }

            // ==========================================
            // LOCAL PERSISTENCE
            // ==========================================

            if (this.options.persistenceMode !== 'external') {

                this.saveLocal();

            }

            // ==========================================
            // PERSISTENCE EVENT
            // ==========================================

            this.emit('save:request', result);

            return result;
        };
        proto.save = function () {
            return this.requestSave();
        };
        const renderBeforePersistence = proto.renderRows;
        proto.renderRows = function () {
            if (this.destroyed) return;

            renderBeforePersistence.call(this);
            this.updateSaveState();
        };
        const modeBeforePersistence = proto.setMode;

        /**
         * Manage editor mode, configuration visibility
         * and persistence state.
         */
        proto.setMode = function (mode) {
            if (this.destroyed) return this;
            // ==========================================
            // ORIGINAL MODE MANAGEMENT
            // ==========================================

            modeBeforePersistence.call(this, mode);

            const isEdit = this.mode === 'edit';

            // ==========================================
            // CONFIGURATION BUTTON VISIBILITY
            // ==========================================

            this.$root
                .find('[data-action="configuration"]')
                .prop('hidden', !isEdit);

            // ==========================================
            // CONFIGURATION SIDEBAR
            // ==========================================

            if (!isEdit) {
                this.setConfigurationVisible(false);

                this.setRowControlsVisible(null, false);
            }

            // ==========================================
            // PERSISTENCE STATE
            // ==========================================

            this.updateSaveState();

            return this;
        };
        /**
         * Destroy the current RondinEditor instance.
         *
         * - Stop musical playback.
         * - Disconnect observers.
         * - Cancel timers.
         * - Abort pending image readers.
         * - Remove internal and external events.
         * - Remove generated HTML.
         * - Reset persistence context.
         * - Release instance references.
         *
         * @returns {RondinEditor}
         */
        proto.destroy = function () {

            // ==========================================
            // PREVENT MULTIPLE DESTRUCTIONS
            // ==========================================

            if (this.destroyed) {

                return this;

            }

            this.destroyed = true;

            const $root = this.$root;

            // ==========================================
            // STOP MUSICAL PLAYBACK
            // ==========================================

            this.stop();

            // ==========================================
            // CLEAR STATUS TIMER
            // ==========================================

            clearTimeout(this.statusTimer);

            this.statusTimer = null;

            // ==========================================
            // DISCONNECT MUSICAL TOOLS OBSERVER
            // ==========================================

            if (this.musicalToolsObserver) {

                this.musicalToolsObserver.disconnect();

                this.musicalToolsObserver = null;

            }

            // ==========================================
            // DISCONNECT REPEAT OBSERVER
            // ==========================================

            if (this.repeatObserver) {

                this.repeatObserver.disconnect();

                this.repeatObserver = null;

            }

            // ==========================================
            // ABORT PENDING IMAGE READERS
            // ==========================================

            if (this.pendingReaders) {

                this.pendingReaders.forEach(reader => {

                    reader.onload = null;

                    reader.onerror = null;

                    reader.onabort = null;

                    reader.onloadend = null;

                    if (reader.readyState === FileReader.LOADING) {

                        reader.abort();

                    }

                });

                this.pendingReaders.clear();

            }

            // ==========================================
            // REMOVE PLUGIN EVENTS
            // ==========================================

            $root.off('.rondin');

            $root.off('.rondinExternal');

            // ==========================================
            // REMOVE YOUTUBE PLAYER
            // ==========================================

            $root.find('iframe').remove();

            // ==========================================
            // RESET ROOT CLASSES
            // ==========================================

            $root.removeClass([

                'rondin-editor--view',

                'rondin-editor--edit',

                'rondin-editor--configuration-open'

            ].join(' '));

            // ==========================================
            // REMOVE CSS CUSTOM PROPERTIES
            // ==========================================

            const root = $root[0];

            if (root) {

                root.style.removeProperty('--cells');

                root.style.removeProperty('--musical-sheet-height');

            }

            // ==========================================
            // REMOVE GENERATED COMPONENTS
            // ==========================================

            $root.empty();

            // ==========================================
            // RESET MUSICAL DATA
            // ==========================================

            this.rows = [];

            this.repeats = [];

            this.images = [];

            this.youtube = null;

            this.tool = null;

            // ==========================================
            // RESET PERSISTENCE CONTEXT
            // ==========================================

            this.persistenceContext = {};

            this.configurationVisible = false;

            this.playing = false;

            this.saving = false;

            // ==========================================
            // REMOVE REGISTERED INSTANCE
            // ==========================================

            if ($root.data('rondinEditor') === this) {

                $root.removeData('rondinEditor');

            }

            return this;

        };
        /**
         * COMPONENT: RondinEditorLifecycle
         *
         * Format a new editor instance.
         *
         * @param {String} selector
         * @param {Object} params
         * @returns {RondinEditor}
         */
        RondinEditor.format = function (selector, params = {}) {

            const {
                options = {},
                data = null,
                mode = 'edit',
                events = {}
            } = params;

            // ==========================================
            // NORMALIZE EXTERNAL DATA
            // ==========================================

            let scoreData = data;

            if (
                data &&
                typeof data === 'object' &&
                Object.prototype.hasOwnProperty.call(
                    data,
                    'success'
                )
            ) {

                if (!data.success || !data.data) {

                    throw new Error(
                        'No se pudo obtener la partitura.'
                    );
                }

                scoreData = data.data;
            }

            // ==========================================
            // CREATE NEW INSTANCE
            // Constructor destroys previous instance.
            // ==========================================

            const editor = new RondinEditor(

                selector,

                $.extend(true, {}, options, {

                    mode: 'edit',

                    persistenceMode: 'external'

                })

            );

            try {

                // ==========================================
                // REGISTER EXTERNAL EVENTS
                // ==========================================

                Object.entries(events).forEach(
                    ([name, callback]) => {

                        if (typeof callback === 'function') {

                            editor.on(name, callback);

                        }

                    }
                );

                // ==========================================
                // LOAD SCORE DATA
                // ==========================================

                if (scoreData !== null) {

                    const result = editor.loadData(scoreData);

                    if (!result.success) {

                        throw new Error(

                            Object.values(result.errors || {})
                                .flat()
                                .join('\n') ||

                            'No se pudo cargar la partitura.'

                        );
                    }

                }

                // ==========================================
                // APPLY FINAL MODE
                // ==========================================

                editor.setMode(mode);

                return editor;

            } catch (error) {

                editor.destroy();

                throw error;
            }

        };


        /**
         * Get current instance by selector.
         */
        RondinEditor.getInstance = function (selector) {

            const instance = $(selector).data('rondinEditor');

            return instance && !instance.destroyed

                ? instance

                : null;

        };


        /**
         * Destroy current instance by selector.
         */
        RondinEditor.destroy = function (selector) {

            const instance = RondinEditor.getInstance(selector);

            if (instance) {

                instance.destroy();

            }

            return RondinEditor;

        };
        window.RondinEditor = RondinEditor;
    })(jQuery);


</script>
