<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>


    (function ($) {
        'use strict';

        class RondinEditor {
            constructor(selector, options = {}) {
                this.$root = $(selector);
                this.options = $.extend(true, {
                    groups: 8,
                    cellsPerGroup: 3,
                    bpm: 90,
                    tuning: 'Em',
                    noteMap: {},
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
                console.group('[RondinEditor] Constructor');

                console.trace('Origen de la inicialización');

                console.log('Selector:', selector);
                console.log('Options:', options);

                console.log('Instruments:', options.instruments);
                console.log('Tunings:', options.tunings);
                console.log('Groupings:', options.groupings);

                console.groupEnd();
                this.init();
            }

            init() {
                this.$root.html(`<div class="rondin-editor__toolbar"><button type="button" data-action="edit" aria-pressed="true">✎ Editar</button><button type="button" data-action="view" aria-pressed="false">◉ Ver</button><input data-role="title" placeholder="Título"><input data-role="author" placeholder="Autor"><label>BPM <input data-role="bpm" type="number" min="30" max="240" value="${this.options.bpm}"></label><button data-action="play">▶ Play</button><button data-action="stop">■ Stop</button><button data-action="save">Guardar</button><button data-action="load">Abrir</button><button data-action="export">JSON</button><button data-action="print">Imprimir</button></div><div class="rondin-editor__tools"></div><div class="rondin-editor__scroll"><div class="rondin-editor__paper"><h2 data-role="heading">Nueva melodía</h2><p class="rondin-editor__author" data-role="author-heading"></p><div data-role="instrument"></div><div data-role="rows"></div><button data-action="add">＋ Agregar fila</button><div data-role="images" class="rondin-editor__images"></div></div></div><label>Imagen / QR <input type="file" accept="image/png,image/jpeg,image/webp" data-role="image"></label><p data-role="status" aria-live="polite"></p>`);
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

            renderInstrument() {
                let $i = this.$root.find('[data-role="instrument"]').empty();
                let $body = $('<div class="rondin-editor__instrument">');
                for (let i = 1; i <= this.total; i++) $body.append($('<div class="rondin-editor__hole">').attr('data-hole', i).append('<i></i><i></i>').append($('<small>').text(i)));
                $i.append($('<div class="rondin-editor__cap">').text('Rondín · ' + this.options.tuning), $body);
                let $g = $('<div class="rondin-editor__groups">');
                for (let i = 1; i <= this.options.groups; i++) $g.append($('<span>').text(i).css("grid-column", `span ${Math.min(this.options.cellsPerGroup, this.total - (i - 1) * this.options.cellsPerGroup)}`));

                $i.append($g);
                this.$root[0].style.setProperty('--cells', this.total);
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
                let $list = this.$root.find('[data-role="rows"]').empty();
                this.rows.forEach((r, i) => {
                    let $row = $('<div class="rondin-editor__row">').attr('data-row', i);
                    let $grid = $('<div class="rondin-editor__grid">');
                    for (let c = 1; c <= this.total; c++) {
                        let $cell = $('<button type="button" class="rondin-editor__cell">').attr({
                            'data-cell': c,
                            'aria-label': `Fila ${i + 1}, celda ${c}`
                        });
                        if ((c - 1) % this.options.cellsPerGroup === 0) $cell.addClass('is-group');
                        if (r.cell === c && r.type !== 'repeat' && r.type !== 'rest') $cell.text((r.count > 1 ? r.count : '') + this.symbol(r) + (r.register === 'low' ? 'ₗ' : r.register === 'high' ? 'ʰ' : ''));
                        $grid.append($cell);
                    }
                    let $controls = $('<div class="rondin-editor__row-controls">').append($('<b>').text(i + 1 + ' · ' + this.symbol(r)));
                    const field = (key, values) => {
                        let $s = $('<select>').attr('data-field', key);
                        values.forEach(([v, t]) => $s.append($('<option>').val(v).text(t)));
                        return $s.val(String(r[key]));
                    };
                    const num = (key, min, max) => $('<input type="number">').attr({
                        'data-field': key,
                        min,
                        max,
                        title: key,
                        'aria-label': key
                    }).val(r[key]);
                    $controls.append(field('type', [['rest', 'Silencio'], ['blow', 'Soplar'], ['draw', 'Inhalar'], ['blow-slide', 'Soplar →'], ['draw-slide', 'Inhalar ←'], ...(r.type === 'repeat' ? [['repeat', 'Repetir (anterior)']] : [])]));
                    if (r.type === 'repeat') $controls.append(' Desde ', num('start', 1, i || 1), ' hasta ', num('end', 1, i || 1), ' veces ', num('count', 2, 16)); else $controls.append(field('register', [['normal', 'Normal'], ['low', 'Grave'], ['high', 'Aguda']]), ' veces ', num('count', 1, 16), ' pulsos ', num('beats', 0.25, 16).attr('step', '.25'));
                    if (r.type.includes('slide')) $controls.append(' destino ', num('target', 1, this.total));
                    $controls.append('<button data-action="insert">＋</button><button data-action="delete">✕</button>');
                    if (r.type === 'repeat') {
                        $grid.append($('<span class="rondin-editor__repeat">').text('↶ ×' + r.count + ' · ' + r.start + '–' + r.end));
                    }
                    $row.append($grid, $('<button type="button" class="rondin-editor__row-menu" aria-label="Configurar acción" aria-expanded="false">⋮</button>'), $controls.attr('hidden', true));
                    $list.append($row);
                });
            }

            bindEvents() {
                let self = this, $r = this.$root;
                $r.on('click.rondin', '.rondin-editor__row-menu', function () {
                    const $panel = $(this).siblings('.rondin-editor__row-controls');
                    const open = $panel.prop('hidden');
                    $r.find('.rondin-editor__row-controls').prop('hidden', true);
                    $r.find('.rondin-editor__row-menu').attr('aria-expanded', 'false');
                    $panel.prop('hidden', !open);
                    $(this).attr('aria-expanded', String(open));
                });
                $r.on('click.rondin', '[data-tool]', function () {
                    self.tool = this.dataset.tool;
                    $r.find('[data-tool]').removeClass('is-selected');
                    $(this).addClass('is-selected');
                }).on('dragstart.rondin', '[data-tool]', function (e) {
                    e.originalEvent.dataTransfer.setData('text/plain', this.dataset.tool);
                }).on('dragover.rondin', '[data-cell], .rondin-editor__paper', e => e.preventDefault()).on('drop.rondin', '[data-cell]', function (e) {
                    e.preventDefault();
                    if (e.originalEvent.dataTransfer.files.length) return;
                    let t = e.originalEvent.dataTransfer.getData('text/plain');
                    if (self.mode !== 'edit') return;
                    self.place(+$(this).closest('[data-row]').attr('data-row'), +this.dataset.cell, t);
                }).on('click.rondin', '[data-cell]', function () {
                    if (self.mode !== 'edit') return;
                    self.place(+$(this).closest('[data-row]').attr('data-row'), +this.dataset.cell, self.tool);
                }).on('change.rondin', '[data-field]', function () {
                    self.stop();
                    let i = +$(this).closest('[data-row]').attr('data-row'), k = this.dataset.field;
                    self.rows[i][k] = this.type === 'number' ? Math.max(+this.min, Math.min(+this.max, +this.value || +this.min)) : this.value;
                    self.renderRows();
                    self.$root.find(`[data-row="${i}"] .rondin-editor__row-menu`).trigger('click');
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
                    let f = e.originalEvent.dataTransfer.files[0];
                    if (f && self.mode === 'edit') self.addImage(f, e.originalEvent.clientX, e.originalEvent.clientY);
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

            status(t) {
                this.$root.find('[data-role="status"]').text(t);
            }

            addImage(file, clientX, clientY) {
                if (this.mode !== 'edit') return;
                if (!file || !['image/png', 'image/jpeg', 'image/webp'].includes(file.type) || file.size > 2000000) {
                    this.status('Imagen inválida o mayor a 2 MB');
                    return;
                }
                const rect = this.$root.find('.rondin-editor__paper')[0].getBoundingClientRect();
                const reader = new FileReader();
                reader.onload = () => {
                    this.images.push({
                        src: reader.result,
                        x: clientX == null ? 75 : Math.max(0, Math.min(80, (clientX - rect.left) / rect.width * 100)),
                        y: clientY == null ? 45 : Math.max(0, Math.min(80, (clientY - rect.top) / rect.height * 100)),
                        width: 20
                    });
                    this.renderImages();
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
        proto.buildStudio = function () {
            const $r = this.$root, $bar = $r.find('.rondin-editor__toolbar');
            const $tools = $r.find('.rondin-editor__tools');
            const $scroll = $r.find('.rondin-editor__scroll');
            const $image = $r.children('label');
            const $side = $('<aside class="rondin-editor__sidebar">');
            const $meta = $('<div class="rondin-editor__meta">');
            for (const [key, label] of [['title', 'Título de la melodía'], ['author', 'Autor']]) {
                $meta.append($('<label>').text(label).append($bar.find(`[data-role="${key}"]`)));
            }
            this.buildInstrumentSettings($side);
            $side.append('<h3>Melodía</h3>', $meta, '<h3>Acciones musicales</h3>', $tools, '<h3>Imagen / QR</h3>', $image);
            $image.contents().filter(function () {
                return this.nodeType === 3;
            }).remove();
            $image.prepend('Agregar imagen ');
            $bar.prepend('<div class="rondin-editor__brand"><strong>Rondín Studio</strong><small>Editor de tablaturas</small></div>');
            $r.append($('<div class="rondin-editor__workspace">').append($side, $scroll));
            this.buildYouTube($side, $scroll);
            $r.append($r.find('[data-role="status"]'));
            $r.find('[data-action="add"]').text('＋ Agregar acción');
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
            oldRender.call(this);
            this.renderRepeats();
        };
        proto.renderRepeats = function () {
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
            this.$root.on('rondin:' + name, fn);
            return this;
        };
        proto.off = function (name, fn) {
            this.$root.off('rondin:' + name, fn);
            return this;
        };
        proto.emit = function (name, data) {
            this.$root.triggerHandler('rondin:' + name, [data, this]);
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
        proto.setSaving = function (value) {
            this.saving = !!value;
            this.updateSaveState();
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
        proto.requestSave = function () {
            if (this.saving || this.mode !== 'edit') return {
                success: false,
                errors: {save: ['Guardado no disponible.']},
                data: null
            };
            const result = this.getPersistenceData();
            if (!result.success) {
                this.status(Object.values(result.errors).flat().join(' '));
                this.emit('save:error', result);
                return result;
            }
            if (this.options.persistenceMode !== 'external') this.saveLocal();
            this.emit('save:request', result);
            return result;
        };
        proto.save = function () {
            return this.requestSave();
        };
        const renderBeforePersistence = proto.renderRows;
        proto.renderRows = function () {
            renderBeforePersistence.call(this);
            this.updateSaveState();
        };
        const modeBeforePersistence = proto.setMode;
        proto.setMode = function (mode) {
            modeBeforePersistence.call(this, mode);
            this.updateSaveState();
            return this;
        };

        window.RondinEditor = RondinEditor;
    })(jQuery);


</script>
