<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    window.YapitaTrackingLinkCatalog = {
        "tracking_sources": [
            {
                "id": 1,
                "uid": "SRC_DEFAULT",
                "code": "default",
                "description": "Fuente de tráfico no identificada",
                "icon_type": "icon",
                "icon_class": "fa fa-question-circle",
                "icon_url": null,
                "is_default": 1
            },
            {
                "id": 2,
                "uid": "SRC_FACEBOOK",
                "code": "facebook",
                "description": "Desde Facebook (publicación, historia o anuncio)",
                "icon_type": "icon",
                "icon_class": "fa fa-facebook",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 3,
                "uid": "SRC_INSTAGRAM",
                "code": "instagram",
                "description": "Desde Instagram (bio, historia o reels)",
                "icon_type": "icon",
                "icon_class": "fa fa-instagram",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 4,
                "uid": "SRC_TIKTOK",
                "code": "tiktok",
                "description": "Desde TikTok (video o perfil)",
                "icon_type": "icon",
                "icon_class": "fa fa-music",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 5,
                "uid": "SRC_WHATSAPP",
                "code": "whatsapp",
                "description": "Enlace compartido por WhatsApp",
                "icon_type": "icon",
                "icon_class": "fa fa-whatsapp",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 6,
                "uid": "SRC_TELEGRAM",
                "code": "telegram",
                "description": "Desde canal o grupo de Telegram",
                "icon_type": "icon",
                "icon_class": "fa fa-telegram",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 7,
                "uid": "SRC_EMAIL",
                "code": "email",
                "description": "Enlace desde correo electrónico",
                "icon_type": "icon",
                "icon_class": "fa fa-envelope",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 8,
                "uid": "SRC_GOOGLE",
                "code": "google",
                "description": "Desde Google Search o Google Ads",
                "icon_type": "icon",
                "icon_class": "fa fa-google",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 9,
                "uid": "SRC_EXTERNAL_SITE",
                "code": "external_site",
                "description": "Desde un sitio web externo no identificado",
                "icon_type": "icon",
                "icon_class": "fa fa-external-link",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 10,
                "uid": "SRC_BANNER_WEB",
                "code": "banner_web",
                "description": "Desde banner en sitio web externo",
                "icon_type": "icon",
                "icon_class": "fa fa-picture-o",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 11,
                "uid": "SRC_REFERRAL",
                "code": "referral",
                "description": "Recomendación directa de otro usuario",
                "icon_type": "icon",
                "icon_class": "fa fa-user-plus",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 12,
                "uid": "SRC_MANUAL",
                "code": "manual",
                "description": "Link escrito o pegado manualmente",
                "icon_type": "icon",
                "icon_class": "fa fa-keyboard-o",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 13,
                "uid": "SRC_MEETCLICK",
                "code": "meetclick",
                "description": "Desde otra sección de la plataforma MeetClic",
                "icon_type": "icon",
                "icon_class": "fa fa-globe",
                "icon_url": null,
                "is_default": 1
            },
            {
                "id": 14,
                "uid": "SRC_QR_ENTRY",
                "code": "qr_entry",
                "description": "Código QR ubicado en la entrada del local",
                "icon_type": "icon",
                "icon_class": "fa fa-qrcode",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 15,
                "uid": "SRC_QR_TABLE",
                "code": "qr_table",
                "description": "Código QR sobre la mesa del cliente",
                "icon_type": "icon",
                "icon_class": "fa fa-qrcode",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 16,
                "uid": "SRC_QR_WALL",
                "code": "qr_wall",
                "description": "Código QR en una pared del negocio",
                "icon_type": "icon",
                "icon_class": "fa fa-qrcode",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 17,
                "uid": "SRC_QR_MENU",
                "code": "qr_menu",
                "description": "Código QR impreso en la carta o menú físico",
                "icon_type": "icon",
                "icon_class": "fa fa-cutlery",
                "icon_url": null,
                "is_default": 1
            },
            {
                "id": 18,
                "uid": "SRC_QR_TICKET",
                "code": "qr_ticket",
                "description": "Código QR en ticket o entrada impresa",
                "icon_type": "icon",
                "icon_class": "fa fa-ticket",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 19,
                "uid": "SRC_QR_STAND",
                "code": "qr_stand",
                "description": "Código QR en stand o tótem publicitario",
                "icon_type": "icon",
                "icon_class": "fa fa-desktop",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 20,
                "uid": "SRC_QR_FLYER",
                "code": "qr_flyer",
                "description": "Código QR en un volante o folleto impreso",
                "icon_type": "icon",
                "icon_class": "fa fa-file-text-o",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 21,
                "uid": "SRC_QR_CAMERA",
                "code": "qr_camera",
                "description": "Código QR visible en cámara o pantalla",
                "icon_type": "icon",
                "icon_class": "fa fa-video-camera",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 22,
                "uid": "SRC_QR_SHOWCASE",
                "code": "qr_showcase",
                "description": "Código QR en vitrina visible desde el exterior",
                "icon_type": "icon",
                "icon_class": "fa fa-eye",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 23,
                "uid": "SRC_QR_CARD",
                "code": "qr_card",
                "description": "Código QR en tarjeta física (presentación o fidelización)",
                "icon_type": "icon",
                "icon_class": "fa fa-id-card",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 24,
                "uid": "SRC_QR_EVENT",
                "code": "qr_event",
                "description": "Código QR mostrado en eventos presenciales",
                "icon_type": "icon",
                "icon_class": "fa fa-calendar-check-o",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 25,
                "uid": "SRC_QR_PACKAGING",
                "code": "qr_packaging",
                "description": "Código QR en envases o etiquetas de producto",
                "icon_type": "icon",
                "icon_class": "fa fa-archive",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 26,
                "uid": "SRC_QR_MUPI",
                "code": "qr_mupi",
                "description": "Código QR en cartel callejero (MUPI, etc.)",
                "icon_type": "icon",
                "icon_class": "fa fa-map",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 27,
                "uid": "SRC_RADIO",
                "code": "radio",
                "description": "Campaña difundida por radio",
                "icon_type": "icon",
                "icon_class": "fa fa-volume-up",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 28,
                "uid": "SRC_TV",
                "code": "tv",
                "description": "Campaña difundida por televisión",
                "icon_type": "icon",
                "icon_class": "fa fa-television",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 29,
                "uid": "SRC_PRESS",
                "code": "press",
                "description": "Mención en prensa escrita o digital",
                "icon_type": "icon",
                "icon_class": "fa fa-newspaper-o",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 30,
                "uid": "SRC_INFLUENCER",
                "code": "influencer",
                "description": "Mención por creador de contenido o influencer",
                "icon_type": "icon",
                "icon_class": "fa fa-user-circle",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 31,
                "uid": "SRC_EVENT",
                "code": "event",
                "description": "Difusión en evento presencial",
                "icon_type": "icon",
                "icon_class": "fa fa-calendar",
                "icon_url": null,
                "is_default": 0
            }
        ],
        "tracking_click_types": [
            {
                "id": 1,
                "uid": "CLK_DEFAULT",
                "code": "default",
                "description": "Tipo de interacción no especificado",
                "icon_type": "icon",
                "icon_class": "fa fa-question",
                "icon_url": null,
                "is_default": 1
            },
            {
                "id": 2,
                "uid": "CLK_CLICK",
                "code": "click",
                "description": "Clic directo en un enlace o botón",
                "icon_type": "icon",
                "icon_class": "fa fa-hand-pointer-o",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 3,
                "uid": "CLK_VIEW",
                "code": "view",
                "description": "Visualización de página o componente",
                "icon_type": "icon",
                "icon_class": "fa fa-eye",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 4,
                "uid": "CLK_SHARE",
                "code": "share",
                "description": "Contenido compartido por el usuario",
                "icon_type": "icon",
                "icon_class": "fa fa-share-alt",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 5,
                "uid": "CLK_REFERRAL",
                "code": "referral",
                "description": "Acceso generado por recomendación",
                "icon_type": "icon",
                "icon_class": "fa fa-user-plus",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 6,
                "uid": "CLK_QR_SCAN",
                "code": "qr_scan",
                "description": "Escaneo de un código QR físico",
                "icon_type": "icon",
                "icon_class": "fa fa-qrcode",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 7,
                "uid": "CLK_WEB_TRACKING",
                "code": "web_tracking",
                "description": "Tracking automatizado desde la web",
                "icon_type": "icon",
                "icon_class": "fa fa-globe",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 8,
                "uid": "CLK_BUTTON_PRESS",
                "code": "button_press",
                "description": "Presión sobre botón interactivo",
                "icon_type": "icon",
                "icon_class": "fa fa-hand-o-up",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 9,
                "uid": "CLK_HOVER",
                "code": "hover",
                "description": "Permanencia del mouse sobre un elemento",
                "icon_type": "icon",
                "icon_class": "fa fa-mouse-pointer",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 10,
                "uid": "CLK_SCROLL",
                "code": "scroll",
                "description": "Desplazamiento en la página o sección",
                "icon_type": "icon",
                "icon_class": "fa fa-arrows-v",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 11,
                "uid": "CLK_FORM_SUBMIT",
                "code": "form_submit",
                "description": "Envío de un formulario de contacto o reserva",
                "icon_type": "icon",
                "icon_class": "fa fa-paper-plane",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 12,
                "uid": "CLK_VIDEO_PLAY",
                "code": "video_play",
                "description": "Reproducción de un video embebido",
                "icon_type": "icon",
                "icon_class": "fa fa-play-circle",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 13,
                "uid": "CLK_WHATSAPP_CLICK",
                "code": "whatsapp_click",
                "description": "Click en botón de contacto por WhatsApp",
                "icon_type": "icon",
                "icon_class": "fa fa-whatsapp",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 14,
                "uid": "CLK_PHONE_CALL",
                "code": "phone_call",
                "description": "Click o tap para llamar por teléfono",
                "icon_type": "icon",
                "icon_class": "fa fa-phone",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 15,
                "uid": "CLK_MAP_OPEN",
                "code": "map_open",
                "description": "Click para ver ubicación en Google Maps",
                "icon_type": "icon",
                "icon_class": "fa fa-map-marker",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 16,
                "uid": "CLK_DOWNLOAD_FILE",
                "code": "download_file",
                "description": "Descarga de documentos o archivos",
                "icon_type": "icon",
                "icon_class": "fa fa-download",
                "icon_url": null,
                "is_default": 0
            },
            {
                "id": 17,
                "uid": "CLK_SHARE_QR",
                "code": "share_qr",
                "description": "El usuario muestra su propio código QR",
                "icon_type": "icon",
                "icon_class": "fa fa-qrcode",
                "icon_url": null,
                "is_default": 0
            }
        ]
    };

</script>
<script>
    (function (global, $) {
        'use strict';
        const placements = {
            qr_entry: ['Letrero principal', 'entrada'],
            qr_table: ['Hablador de mesa', 'mesa'],
            qr_stand: ['Hablador de punto de venta', 'caja'],
            qr_wall: ['Publicidad en pared', 'pared'],
            qr_menu: ['Menú', 'menu'],
            qr_ticket: ['Ticket de compra', 'ticket'],
            qr_flyer: ['Volante publicitario', 'volante'],
            qr_camera: ['QR en cámara o pantalla', 'qr'],
            qr_showcase: ['Vitrina', 'vitrina'],
            qr_card: ['Tarjeta de presentación', 'tarjeta'],
            qr_event: ['Evento', 'evento'],
            qr_packaging: ['Empaque', 'empaque'],
            qr_mupi: ['Mobiliario publicitario', 'mupi']
        };
        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[c]));

        class YapitaTrackingLinkManager {
            constructor(options = {}) {
                this.options = {
                    selector: '#yapita-tracking-link-manager',
                    baseUrl: 'http://localhost/meetclic-manager',
                    businessId: 42,
                    defaultLanguage: 'es',
                    defaultQuantity: 3, ...options
                };
                this.$root = $(this.options.selector);
                this.catalog = global.YapitaTrackingLinkCatalog;
                this.rows = [];
                this.initState();
            }

            initState() {
                this.state = {
                    baseUrl: this.options.baseUrl,
                    businessId: String(this.options.businessId),
                    campaign: 'yapita-' + this.options.businessId,
                    process: 'visit-shop',
                    language: this.options.defaultLanguage,
                    source: 'main',
                    type: 'qr_scan',
                    quantity: String(this.options.defaultQuantity)
                };
                return this;
            }

            getCatalog() {
                return JSON.parse(JSON.stringify(this.catalog));
            }

            init() {
                if (!this.$root.length) throw Error('Contenedor no encontrado');
                if (!this.catalog) throw Error('Catálogo no cargado');
                this.render();
                this.bindEvents();
                this.renderLinks();
                return this;
            }

            render() {
                const s = this.state;
                const field = (key, label, type = 'text') => `<label class="ytlm__field">${label}<input type="${type}" data-field="${key}" value="${esc(s[key])}"></label>`;
                this.$root.addClass('ytlm').html(`<header class="ytlm__header"><i class="bi bi-qr-code"></i><div><strong>Yapita · Tracking Link Manager</strong><small>Generador de enlaces publicitarios</small></div><button type="button" data-action="toggle" aria-expanded="true">−</button></header><div data-role="body">${field('baseUrl', 'URL base del proyecto')}<div class="ytlm__grid">${field('businessId', 'ID de empresa', 'number')}${field('campaign', 'Campaña')}</div>${field('process', 'Código de proceso')}<div class="ytlm__field">Idioma<div class="ytlm__languages" role="group" aria-label="Idioma">${[['es', 'Español'], ['ki', 'Kichwa'], ['en', 'English'], ['all', 'Todos']].map(([v, n]) => `<button type="button" data-lang="${v}" aria-pressed="${s.language === v}">${n}</button>`).join('')}</div></div><label class="ytlm__field">Tipo de publicidad<select data-field="source"><option value="main">Los 3 principales de Yapita</option><option value="qr">Todos los tipos QR</option><option value="all">Todas las fuentes</option>${this.catalog.tracking_sources.map(r => `<option value="${r.code}">${esc(placements[r.code]?.[0] || r.code)} · ID ${r.id}</option>`).join('')}</select></label><div class="ytlm__grid"><label class="ytlm__field">Tipo de interacción<select data-field="type">${this.catalog.tracking_click_types.map(r => `<option value="${r.code}" title="${esc(r.description)}">${r.code} · ID ${r.id}</option>`).join('')}</select></label>${field('quantity', 'Cantidad por tipo', 'number')}</div><div class="ytlm__toolbar"><strong data-role="count"></strong><button type="button" data-action="matrix">Copiar matriz</button><button type="button" data-action="csv">CSV</button><button type="button" data-action="reset">Restablecer</button></div><div data-role="status" role="status"></div><div data-role="links" class="ytlm__links"></div></div>`);
                this.$root.find('[data-field="type"]').val(s.type);
                this.$root.find('[data-field="source"]').val(s.source);
                this.$root.find('[data-field="quantity"]').attr({min: 1, max: 50, step: 1});
                return this;
            }

            validate() {
                const s = this.state;
                let u;
                try {
                    u = new URL(s.baseUrl);
                } catch (e) {
                    throw Error('URL base inválida');
                }
                if (!['http:', 'https:'].includes(u.protocol) || u.search || u.hash || u.username || u.password) throw Error('URL base debe ser HTTP(S), sin parámetros ni credenciales');
                if (!/^[1-9]\d*$/.test(s.businessId)) throw Error('ID de empresa inválido');
                if (!Number.isInteger(+s.quantity) || +s.quantity < 1 || +s.quantity > 50) throw Error('Cantidad entre 1 y 50');
                if (!['es', 'ki', 'en', 'all'].includes(s.language)) throw Error('Idioma inválido');
                if (!this.catalog.tracking_click_types.some(r => r.code === s.type)) throw Error('Interacción inválida');
                if (!['main', 'qr', 'all'].includes(s.source) && !this.catalog.tracking_sources.some(r => r.code === s.source)) throw Error('Fuente inválida');
                if (!s.campaign.trim() || !s.process.trim()) throw Error('Completa campaña y proceso');
            }

            generateUrl(language, source, placement) {
                const s = this.state;
                const u = new URL(s.baseUrl.replace(/\/+$/, '') + '/' + language + '/shop/business/' + s.businessId);
                u.search = new URLSearchParams({
                    'type-process': s.type,
                    'source-process': source,
                    campaign_code: s.campaign.trim(),
                    'code-process': s.process.trim(),
                    'placement-code': placement
                }).toString();
                return u.href;
            }

            generateMatrix() {
                this.validate();
                const s = this.state;
                const sources = this.catalog.tracking_sources.filter(r => s.source === 'all' || (s.source === 'qr' && r.code.startsWith('qr_')) || (s.source === 'main' && ['qr_entry', 'qr_table', 'qr_stand'].includes(r.code)) || s.source === r.code);
                const langs = s.language === 'all' ? ['es', 'ki', 'en'] : [s.language];
                const type = this.catalog.tracking_click_types.find(r => r.code === s.type);
                return sources.flatMap(r => Array.from({length: +s.quantity}, (_, i) => {
                    const placement = (placements[r.code]?.[1] || r.code) + '-' + String(i + 1).padStart(2, '0');
                    return langs.map(language => ({
                        businessId: s.businessId,
                        language,
                        sourceId: r.id,
                        source: r.code,
                        sourceName: placements[r.code]?.[0] || r.code,
                        clickTypeId: type.id,
                        clickType: type.code,
                        campaign: s.campaign.trim(),
                        process: s.process.trim(),
                        placement,
                        url: this.generateUrl(language, r.code, placement)
                    }));
                }).flat());
            }

            renderLinks() {
                try {
                    this.rows = this.generateMatrix();
                    this.status('');
                } catch (e) {
                    this.rows = [];
                    this.status(e.message);
                }
                this.$root.find('[data-role="count"]').text(this.rows.length + ' enlaces generados');
                this.$root.find('[data-role="links"]').html(this.rows.map((r, i) => `<article class="ytlm__item"><div class="ytlm__item-text"><strong>${esc(r.sourceName)} · ${esc(r.placement)} · ${r.language.toUpperCase()}</strong><small>${esc(r.source)} · ID ${r.sourceId} | ${esc(r.clickType)} · ID ${r.clickTypeId}</small><small class="ytlm__url">${esc(r.url)}</small></div><div class="ytlm__actions"><button type="button" data-action="copy" data-index="${i}">Copiar</button><a href="${esc(r.url)}" target="_blank" rel="noopener noreferrer">Probar</a><button type="button" data-action="qr" data-index="${i}">QR</button></div></article>`).join(''));
                return this;
            }

            status(message) {
                this.$root.find('[data-role="status"]').text(message);
            }

            async copyLink(text) {
                try {
                    if (navigator.clipboard && global.isSecureContext) {
                        await navigator.clipboard.writeText(text);
                    } else {
                        const el = document.createElement('textarea');
                        el.value = text;
                        document.body.append(el);
                        el.select();
                        try {
                            if (!document.execCommand('copy')) throw Error();
                        } finally {
                            el.remove();
                        }
                    }
                    this.status('Copiado correctamente');
                } catch (e) {
                    this.status('No se pudo copiar. Selecciona el enlace manualmente.');
                }
            }

            matrix(separator = '\t') {
                const keys = ['businessId', 'language', 'sourceId', 'source', 'sourceName', 'clickTypeId', 'clickType', 'campaign', 'process', 'placement', 'url'];
                const cell = v => {
                    let x = String(v ?? '').replace(/[\r\n\t]/g, ' ');
                    if (/^[=+\-@]/.test(x)) x = "'" + x;
                    return separator === ',' ? '"' + x.replace(/"/g, '""') + '"' : x;
                };
                return [keys.join(separator), ...this.rows.map(r => keys.map(k => cell(r[k])).join(separator))].join('\r\n');
            }

            copyMatrix() {
                return this.copyLink(this.matrix());
            }

            exportCsv() {
                if (!this.rows.length) return;
                const url = URL.createObjectURL(new Blob(['\ufeff', this.matrix(',')], {type: 'text/csv;charset=utf-8'}));
                const a = document.createElement('a');
                a.href = url;
                a.download = 'yapita-tracking-links.csv';
                a.click();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            }

            showQr(index) {
                const row = this.rows[index];
                if (!row) return;
                if (!global.QRCode) {
                    this.status('Carga QRCode.js para generar códigos QR');
                    return;
                }
                const dialog = document.createElement('dialog');
                dialog.className = 'ytlm__dialog';
                const title = document.createElement('strong');
                title.textContent = row.placement + ' · ' + row.language.toUpperCase();
                const box = document.createElement('div');
                const close = document.createElement('button');
                close.textContent = 'Cerrar';
                close.type = 'button';
                const save = document.createElement('button');
                save.textContent = 'Guardar PNG';
                save.type = 'button';
                dialog.append(title, box, save, close);
                this.$root[0].append(dialog);
                dialog.addEventListener('close', () => dialog.remove());
                close.onclick = () => dialog.close();
                try {
                    new global.QRCode(box, {
                        text: row.url,
                        width: 256,
                        height: 256,
                        correctLevel: global.QRCode.CorrectLevel.M
                    });
                    save.onclick = () => {
                        const canvas = box.querySelector('canvas');
                        if (!canvas) return;
                        const a = document.createElement('a');
                        a.href = canvas.toDataURL('image/png');
                        a.download = row.placement + '-' + row.language + '.png';
                        a.click();
                    };
                    dialog.showModal();
                } catch (e) {
                    dialog.remove();
                    this.status('No se pudo generar el QR');
                }
            }

            bindEvents() {
                this.$root.off('.ytlm').on('input.ytlm change.ytlm', '[data-field]', e => {
                    const key = e.currentTarget.dataset.field;
                    const old = this.state.businessId;
                    this.state[key] = e.currentTarget.value;
                    if (key === 'businessId' && this.state.campaign === 'yapita-' + old) {
                        this.state.campaign = 'yapita-' + this.state.businessId;
                        this.$root.find('[data-field="campaign"]').val(this.state.campaign);
                    }
                    this.renderLinks();
                }).on('click.ytlm', '[data-lang]', e => {
                    this.state.language = e.currentTarget.dataset.lang;
                    this.$root.find('[data-lang]').attr('aria-pressed', 'false');
                    $(e.currentTarget).attr('aria-pressed', 'true');
                    this.renderLinks();
                }).on('click.ytlm', '[data-action]', e => {
                    const el = e.currentTarget;
                    const i = +el.dataset.index;
                    switch (el.dataset.action) {
                        case 'toggle': {
                            const body = this.$root.find('[data-role="body"]');
                            body.prop('hidden', !body.prop('hidden'));
                            $(el).attr('aria-expanded', String(!body.prop('hidden'))).text(body.prop('hidden') ? '+' : '−');
                            break;
                        }
                        case 'copy':
                            if (this.rows[i]) this.copyLink(this.rows[i].url);
                            break;
                        case 'matrix':
                            this.copyMatrix();
                            break;
                        case 'csv':
                            this.exportCsv();
                            break;
                        case 'reset':
                            this.reset();
                            break;
                        case 'qr':
                            this.showQr(i);
                            break;
                    }
                });
                return this;
            }

            getData() {
                return JSON.parse(JSON.stringify(this.rows));
            }

            reset() {
                this.initState();
                this.render();
                this.renderLinks();
                return this;
            }

            destroy() {
                this.$root.off('.ytlm').empty().removeClass('ytlm');
                this.rows = [];
                return this;
            }
        }

        global.YapitaTrackingLinkManager = YapitaTrackingLinkManager;
    })(window, window.jQuery);

</script>
