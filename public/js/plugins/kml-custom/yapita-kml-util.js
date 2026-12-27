/**
 * YapitaKmlUtil v1.0.0
 *
 * Compatible con:
 * - Wikiloc
 * - Geo Tracker
 * - Google Earth (geometrías compatibles)
 * - KML 2.0, 2.1 y 2.2
 *
 * No requiere jQuery ni Google Maps.
 */

(function (root, factory) {

    "use strict";

    var util = factory();

    if (typeof module === "object" && module.exports) {

        module.exports = util;

    } else {

        root.YapitaKmlUtil = util;

    }

}(typeof globalThis !== "undefined" ? globalThis : this, function () {

    "use strict";

    var VERSION = "1.0.0";

    var KML_NAMESPACES = [
        "",
        "http://earth.google.com/kml/2.0",
        "http://earth.google.com/kml/2.1",
        "http://www.opengis.net/kml/2.2"
    ];

    var GX = "http://www.google.com/kml/ext/2.2";

    // ==========================================
    // 1. CONTROL DE ERRORES
    // ==========================================

    function error(code, message) {

        var e = new Error(message);

        e.name = "YapitaKmlError";

        e.code = code;

        return e;

    }

    // ==========================================
    // 2. UTILIDADES XML
    // ==========================================

    function tag(node) {

        return node

            ? String(
                node.localName ||
                node.nodeName ||
                ""
            ).split(":").pop().toLowerCase()

            : "";

    }

    function children(node, name) {

        return Array.from(
            node
                ? node.childNodes || []
                : []
        ).filter(function (n) {

            return n.nodeType === 1 &&
                (!name || tag(n) === name.toLowerCase());

        });

    }

    function child(node, name) {

        return children(node, name)[0] || null;

    }

    function descendants(node, name) {

        return Array.from(
            node
                ? node.getElementsByTagName("*")
                : []
        ).filter(function (n) {

            return tag(n) === name.toLowerCase();

        });

    }

    function value(node, name) {

        var n = child(node, name);

        return n
            ? String(n.textContent || "").trim()
            : "";

    }

    // ==========================================
    // 3. SEGURIDAD HTML
    // ==========================================

    function escapeHtml(s) {

        return String(s == null ? "" : s)

            .replace(/&/g, "&amp;")

            .replace(/</g, "&lt;")

            .replace(/>/g, "&gt;")

            .replace(/"/g, "&quot;")

            .replace(/'/g, "&#39;");

    }

    function safeUrl(s) {

        try {

            var u = new URL(
                String(s || "").trim()
            );

            return /^https?:$/.test(u.protocol)
                ? u.href
                : "";

        } catch (_) {

            return "";

        }

    }

    // ==========================================
    // 4. SANITIZAR DESCRIPCIONES KML
    // ==========================================

    function sanitizeDescription(raw, options) {

        options = options || {};

        raw = String(raw || "").trim();

        if (
            !raw ||
            /^(undefined|null)$/i.test(raw)
        ) {

            return "";

        }

        if (
            typeof document === "undefined" ||
            !document.createElement
        ) {

            return escapeHtml(raw);

        }

        var template = document.createElement("template");

        template.innerHTML = raw;

        var allowed = new Set([

            "a",
            "b",
            "strong",
            "i",
            "em",
            "u",
            "br",
            "p",
            "div",
            "span",
            "ul",
            "ol",
            "li",
            "table",
            "thead",
            "tbody",
            "tr",
            "th",
            "td",
            "hr",
            "blockquote",
            "h1",
            "h2",
            "h3",
            "h4",
            "img"

        ]);

        var discard = new Set([

            "script",
            "style",
            "iframe",
            "object",
            "embed",
            "svg",
            "math",
            "template",
            "form",
            "input",
            "button",
            "link",
            "meta",
            "base"

        ]);

        function clean(node) {

            if (node.nodeType === 3) {

                return escapeHtml(node.nodeValue);

            }

            if (node.nodeType !== 1) {

                return "";

            }

            var name = tag(node);

            if (discard.has(name)) {

                return "";

            }

            var inner = Array.from(
                node.childNodes || []
            ).map(clean).join("");

            if (!allowed.has(name)) {

                return inner;

            }

            // ==============================
            // ENLACES
            // ==============================

            if (name === "a") {

                var href = safeUrl(
                    node.getAttribute("href")
                );

                return href

                    ? '<a href="' +
                    escapeHtml(href) +
                    '" target="_blank" rel="noopener noreferrer">' +
                    inner +
                    "</a>"

                    : inner;

            }

            // ==============================
            // IMÁGENES
            // ==============================

            if (name === "img") {

                if (!options.allowRemoteImages) {

                    return "";

                }

                var src = safeUrl(
                    node.getAttribute("src")
                );

                return src

                    ? '<img src="' +
                    escapeHtml(src) +
                    '" alt="' +
                    escapeHtml(
                        node.getAttribute("alt") || ""
                    ) +
                    '" loading="lazy" referrerpolicy="no-referrer">'

                    : "";

            }

            if (
                name === "br" ||
                name === "hr"
            ) {

                return "<" + name + ">";

            }

            return "<" + name + ">" +
                inner +
                "</" + name + ">";

        }

        return Array.from(
            template.content.childNodes
        ).map(clean).join("");

    }

    // ==========================================
    // 5. LEER Y VALIDAR XML ORIGINAL
    // ==========================================

    function readXML(input) {

        var xml;

        var raw;

        if (typeof input === "string") {

            raw = input
                .replace(/^\uFEFF/, "")
                .trim();

            // ======================================
            // SOPORTE PARA RESPUESTAS JSON
            // ======================================

            if (raw.charAt(0) === '"') {

                try {

                    raw = JSON.parse(raw);

                } catch (_) {

                    throw error(
                        "INVALID_INPUT",
                        "La cadena KML está entrecomillada o incompleta."
                    );

                }

                if (typeof raw !== "string") {

                    throw error(
                        "INVALID_INPUT",
                        "Se esperaba texto KML."
                    );

                }

                raw = raw
                    .replace(/^\uFEFF/, "")
                    .trim();

            }

            // ======================================
            // VALIDAR CONTENIDO
            // ======================================

            if (!raw) {

                throw error(
                    "EMPTY_FILE",
                    "El archivo KML está vacío."
                );

            }

            if (/<!DOCTYPE\b|<!ENTITY\b/i.test(raw)) {

                throw error(
                    "UNSAFE_XML",
                    "No se permiten DTD ni entidades XML externas."
                );

            }

            if (typeof DOMParser === "undefined") {

                throw error(
                    "NO_XML_PARSER",
                    "Se necesita DOMParser del navegador."
                );

            }

            xml = new DOMParser().parseFromString(
                raw,

                "application/xml"
            );

        } else {

            // ======================================
            // SOPORTE PARA XML DOCUMENT Y JQUERY
            // ======================================

            if (
                input &&
                !input.nodeType &&
                input.length === 1
            ) {

                input = input[0];

            }

            var isXML = input && input.nodeType && (

                input.nodeType === 9

                    ? input.contentType

                    : input.ownerDocument &&
                    input.ownerDocument.contentType

            );

            if (

                !input ||

                (
                    input.nodeType !== 9 &&
                    input.nodeType !== 1
                ) ||

                isXML === "text/html" ||

                tag(input) === "html"

            ) {

                throw error(
                    "INVALID_INPUT",

                    "Envía el XML original, no el resultado de $.parseHTML()."
                );

            }

            if (input.nodeType === 9) {

                xml = input;

                if (xml.doctype) {

                    throw error(
                        "UNSAFE_XML",

                        "No se permiten DTD."
                    );

                }

            } else {

                if (tag(input) !== "kml") {

                    throw error(
                        "INVALID_INPUT",

                        "Se esperaba el nodo raíz KML."
                    );

                }

                return readXML(
                    new XMLSerializer()
                        .serializeToString(input)
                );

            }

            raw = new XMLSerializer()
                .serializeToString(xml);

        }

        // ==========================================
        // VALIDAR ESTRUCTURA KML
        // ==========================================

        var kml = xml && xml.documentElement;

        if (

            !kml ||

            tag(kml) === "parsererror" ||

            descendants(xml, "parsererror").length

        ) {

            throw error(
                "INVALID_XML",

                "El archivo KML no es XML válido o está incompleto."
            );

        }

        if (

            tag(kml) !== "kml" ||

            !KML_NAMESPACES.includes(
                kml.namespaceURI || ""
            )

        ) {

            throw error(
                "NOT_KML",

                "El archivo no es un KML reconocido."
            );

        }

        return {

            xml: xml,

            root: kml,

            raw: raw

        };

    }

    // ==========================================
    // 6. VALIDAR COORDENADA INDIVIDUAL
    // ==========================================

    function point(parts, context) {

        if (

            parts.length < 2 ||

            parts.length > 3 ||

            !parts[0].trim() ||

            !parts[1].trim()

        ) {

            throw error(
                "INVALID_COORDINATES",

                "Coordenada incompleta: " + context
            );

        }

        var lng = Number(parts[0]);

        var lat = Number(parts[1]);

        if (

            !Number.isFinite(lat) ||

            !Number.isFinite(lng) ||

            Math.abs(lat) > 90 ||

            Math.abs(lng) > 180

        ) {

            throw error(
                "INVALID_COORDINATES",

                "Latitud/longitud inválida: " + context
            );

        }

        if (

            parts.length === 3 &&

            parts[2].trim() &&

            !Number.isFinite(Number(parts[2]))

        ) {

            throw error(
                "INVALID_COORDINATES",

                "Altitud inválida: " + context
            );

        }

        return {

            lat: lat,

            lng: lng

        };

    }

    // ==========================================
    // 7. COORDENADAS KML ESTÁNDAR / WIKILOC
    // ==========================================
    //
    // Formato:
    // longitude,latitude,altitude
    //
    // Separados por espacios, tabulaciones
    // o saltos de línea.
    // ==========================================

    function coordinates(text, context) {

        text = String(text || "").trim();

        if (!text) {

            return [];

        }

        return text.split(/\s+/).map(
            function (tuple, i) {

                return point(
                    tuple.split(","),

                    context + " #" + (i + 1)
                );

            }
        );

    }

    // ==========================================
    // 8. COORDENADAS GEO TRACKER
    // ==========================================
    //
    // Formato:
    // <gx:coord>
    // longitude latitude altitude
    // </gx:coord>
    // ==========================================

    function trackCoordinates(track, context) {

        return children(
            track,

            "coord"
        ).map(function (n, i) {

            var text = String(
                n.textContent || ""
            ).trim();

            return point(
                text
                    ? text.split(/\s+/)
                    : [],

                context + " #" + (i + 1)
            );

        });

    }

    // ==========================================
    // 9. CONVERTIR COLOR KML
    // ==========================================
    //
    // KML: AABBGGRR
    // Google Maps: #RRGGBB + opacity
    // ==========================================

    function color(s) {

        s = String(s || "")

            .trim()

            .replace(/^#/, "");

        if (!/^[a-f\d]{8}$/i.test(s)) {

            return null;

        }

        return {

            color: (

                "#" +

                s.slice(6, 8) +

                s.slice(4, 6) +

                s.slice(2, 4)

            ).toUpperCase(),

            opacity: parseInt(
                s.slice(0, 2),

                16
            ) / 255

        };

    }

    // ==========================================
    // 10. LECTOR DE ESTILOS KML
    // ==========================================

    function makeStyleReader(xml, warn) {

        var index = new Map();

        descendants(xml, "style")

            .concat(
                descendants(xml, "stylemap")
            )

            .forEach(function (node) {

                var id = node.getAttribute("id");

                if (id && !index.has(id)) {

                    index.set(id, node);

                }

            });

        // ======================================
        // ESTILOS REFERENCIADOS
        // ======================================

        function referenced(url, visited) {

            if (!url || url.charAt(0) !== "#") {

                return [];

            }

            var id = url.slice(1);

            if (visited.has(id)) {

                warn(
                    "Referencia circular de estilo: " + id
                );

                return [];

            }

            var node = index.get(id);

            if (!node) {

                warn(
                    "Estilo local no encontrado: " + id
                );

                return [];

            }

            visited.add(id);

            if (tag(node) === "style") {

                return [node];

            }

            // ==================================
            // STYLE MAP
            // ==================================

            var pair = children(
                node,

                "pair"
            ).find(function (p) {

                return value(p, "key")
                    .toLowerCase() === "normal";

            });

            if (!pair) {

                return [];

            }

            var base = referenced(
                value(pair, "styleurl"),

                visited
            );

            if (child(pair, "style")) {

                base.push(
                    child(pair, "style")
                );

            }

            return base;

        }

        // ======================================
        // OBTENER ESTILO DE PLACEMARK
        // ======================================

        return function (placemark) {

            var result = {

                strokeColor: "#000000",

                strokeOpacity: 1,

                strokeWeight: 4

            };

            var styleNodes = referenced(
                value(placemark, "styleurl"),

                new Set()
            );

            styleNodes = styleNodes.concat(
                children(placemark, "style")
            );

            styleNodes.forEach(function (s) {

                // ==================================
                // LINE STYLE
                // ==================================

                var ls = child(s, "linestyle");

                if (ls) {

                    var c = color(
                        value(ls, "color")
                    );

                    var width = value(
                        ls,

                        "width"
                    );

                    if (c) {

                        result.strokeColor = c.color;

                        result.strokeOpacity = c.opacity;

                    }

                    if (

                        width &&

                        Number.isFinite(Number(width)) &&

                        Number(width) >= 0

                    ) {

                        result.strokeWeight = Number(width);

                    }

                }

                // ==================================
                // ICON STYLE
                // ==================================

                var icon = safeUrl(
                    value(
                        child(
                            child(s, "iconstyle"),

                            "icon"
                        ),

                        "href"
                    )
                );

                if (icon) {

                    result.icon = icon;

                }

            });

            return result;

        };

    }

    // ==========================================
    // 11. OBTENER GEOMETRÍAS RECURSIVAMENTE
    // ==========================================

    function getGeometries(node, out, warn, title) {

        children(node).forEach(function (n) {

            var name = tag(n);

            // ======================================
            // WIKILOC / GEO TRACKER
            // ======================================

            if (

                name === "multigeometry" ||

                name === "multitrack"

            ) {

                getGeometries(
                    n,

                    out,

                    warn,

                    title
                );

            } else if (

                name === "linestring" ||

                name === "point" ||

                name === "track"

            ) {

                out.push(n);

            } else if (

                [

                    "polygon",

                    "linearring",

                    "model"

                ].includes(name)

            ) {

                warn(
                    "Geometría no importada como ruta: " +

                    name +

                    " (" + title + "). " +

                    "Se conserva en el XML."
                );

            }

        });

    }








    function getKMLDescriptionData(params) {

        var raw = String(
            params.description || ""
        ).trim();

        var title = String(
            params.title || ""
        ).trim();

        var result = {

            content: "",

            statistics: {},

            source: {},

            media: []

        };

        if (!raw) {

            return result;

        }

        // ==========================================
        // 1. INTERPRETAR DESCRIPCIÓN
        // ==========================================

        var template = document.createElement("template");

        template.innerHTML = raw;

        var container = template.content;

        // Eliminar elementos no útiles o peligrosos.

        container.querySelectorAll(

            "script, style, iframe, object, embed, svg, form, template"

        ).forEach(function (element) {

            element.remove();

        });

        // ==========================================
        // 2. IDENTIFICAR FUENTE
        // ==========================================

        container.querySelectorAll("a[href]")

            .forEach(function (element) {

                var href = element.getAttribute("href");

                var url;

                try {

                    url = new URL(href);

                } catch (error) {

                    return;

                }

                if (url.protocol !== "https:" &&
                    url.protocol !== "http:") {

                    return;

                }

                var hostname = url.hostname.toLowerCase();

                if (

                    hostname !== "wikiloc.com" &&

                    !hostname.endsWith(".wikiloc.com")

                ) {

                    return;

                }

                result.source.provider = "wikiloc";

                // ======================================
                // AUTOR
                // ======================================

                if (url.pathname.includes("user.do")) {

                    result.source.author =

                        element.textContent.trim();

                    result.source.author_url = url.href;

                    result.source.author_id =

                        url.searchParams.get("id");

                    element.remove();

                    return;

                }

                // ======================================
                // PUBLICIDAD Y ENLACES DE CARGA
                // ======================================

                if (

                    url.pathname.includes("upload.do") ||

                    url.pathname === "/"

                ) {

                    element.remove();

                    return;

                }

                // ======================================
                // FOTOGRAFÍAS
                // ======================================

                if (url.pathname.includes("/photo-")) {

                    var image = element.querySelector("img");

                    var imageUrl = image

                        ? safeUrl(image.getAttribute("src"))

                        : "";

                    if (imageUrl) {

                        result.media.push({

                            type: "image",

                            url: imageUrl,

                            source: "wikiloc",

                            reference_url: url.href

                        });

                    }

                    element.remove();

                    return;

                }

                // ======================================
                // ID DE RUTA
                // ======================================

                var routeMatch = url.pathname.match(

                    /-(\d+)\/?$/

                );

                if (routeMatch) {

                    result.source.route_id = routeMatch[1];

                    result.source.url = url.href;

                    var waypointMatch = url.hash.match(

                        /wp-(\d+)/

                    );

                    if (waypointMatch) {

                        result.source.external_id =

                            waypointMatch[1];

                    }

                    element.remove();

                }

            });

        // ==========================================
        // 3. ELIMINAR IMÁGENES DECORATIVAS
        // ==========================================

        container.querySelectorAll("img")

            .forEach(function (element) {

                element.remove();

            });

        // ==========================================
        // 4. CONSERVAR SEPARACIÓN DE LÍNEAS
        // ==========================================

        container.querySelectorAll("br")

            .forEach(function (element) {

                element.replaceWith(

                    document.createTextNode("\n")

                );

            });

        container.querySelectorAll(

            "p, div, tr, td, li"

        ).forEach(function (element) {

            element.appendChild(

                document.createTextNode("\n")

            );

        });

        var text = container.textContent || "";

        // ==========================================
        // 5. EXTRAER ESTADÍSTICAS DE WIKILOC
        // ==========================================

        function getNumber(regex) {

            var match = text.match(regex);

            if (!match) {

                return null;

            }

            var number = Number(

                match[1].replace(",", ".")

            );

            return Number.isFinite(number)

                ? number

                : null;

        }

        if (result.source.provider === "wikiloc") {

            var distanceKm = getNumber(

                /Walking distance:[^\n]*?(\d+(?:[.,]\d+)?)\s*km/i

            );

            var statistics = {

                source_distance_m:

                    distanceKm !== null

                        ? distanceKm * 1000

                        : null,

                elevation_min_m: getNumber(

                    /Elevation min:\s*(\d+(?:[.,]\d+)?)/i

                ),

                elevation_max_m: getNumber(

                    /Elevation max:\s*(\d+(?:[.,]\d+)?)/i

                ),

                elevation_gain_m: getNumber(

                    /Uphill:\s*(\d+(?:[.,]\d+)?)/i

                ),

                elevation_loss_m: getNumber(

                    /down:\s*(\d+(?:[.,]\d+)?)/i

                ),

                reported_elevation_m: getNumber(

                    /Elevation:\s*(\d+(?:[.,]\d+)?)/i

                )

            };

            Object.keys(statistics).forEach(function (key) {

                if (statistics[key] !== null) {

                    result.statistics[key] = statistics[key];

                }

            });

            var routeType = text.match(

                /Type:\s*(One way|Loop)/i

            );

            if (routeType) {

                result.statistics.route_type =

                    routeType[1].toLowerCase() === "loop"

                        ? "loop"

                        : "one_way";

            }

        }

        // ==========================================
        // 6. OBTENER DESCRIPCIÓN ÚTIL
        // ==========================================

        var lines = text.split(/\r?\n/)

            .map(function (line) {

                return line.trim();

            })

            .filter(function (line) {

                if (!line) {

                    return false;

                }

                if (

                    line.toLowerCase() === title.toLowerCase()

                ) {

                    return false;

                }

                // Solo aplicar estos filtros al formato
                // reconocido de Wikiloc.

                if (result.source.provider === "wikiloc") {

                    if (

                        /^(Walking distance:|Elevation min:|Elevation max:|Elevation:|Elevación:|Coordinates|Uphill:|down:|Type:|near\s|by(?:\s|$))/i

                            .test(line)

                    ) {

                        return false;

                    }

                }

                return true;

            });

        result.content = lines.join("\n").trim();

        return result;

    }



    // ==========================================
    // 12. PROCESAMIENTO PRINCIPAL KML
    // ==========================================

    function parse(input, options) {

        options = options || {};

        // ======================================
        // LEER ARCHIVO ORIGINAL
        // ======================================

        var source = readXML(input);

        var warnings = [];

        function warn(s) {

            if (!warnings.includes(s)) {

                warnings.push(s);

            }

        }

        var readStyle = makeStyleReader(
            source.xml,

            warn
        );

        var doc =

            child(source.root, "document") ||

            descendants(source.root, "document")[0] ||

            source.root;

        // ======================================
        // OBTENER PLACEMARKS
        // ======================================

        var placemarks = descendants(
            source.root,

            "placemark"
        );

        if (!placemarks.length) {

            throw error(
                "NO_PLACEMARKS",

                "No se encontraron Placemark."
            );

        }

        // ======================================
        // INICIALIZAR RESULTADOS
        // ======================================

        var layers = [];

        var routeStyle = null;

        var vertexCount = 0;

        var markerCount = 0;

        var lineCount = 0;

        var firstRoute = null;

        var formats = {

            lineString: 0,

            gxTrack: 0

        };

        // ======================================
        // PROCESAR CADA PLACEMARK
        // ======================================

        placemarks.forEach(function (pm, index) {

            var title = value(pm, "name");

            var descriptionData = getKMLDescriptionData({

                description: value(pm, "description"),

                title: value(pm, "name")

            });

            var description = descriptionData.content;

            var context = title ||

                ("Placemark " + (index + 1));

            var geometries = [];

            // ==================================
            // EXTRAER GEOMETRÍAS
            // ==================================

            getGeometries(
                pm,

                geometries,

                warn,

                context
            );

            if (!geometries.length) {

                return;

            }

            var style = readStyle(pm);

            // ==================================
            // PROCESAR CADA GEOMETRÍA
            // ==================================

            geometries.forEach(function (g) {

                var name = tag(g);

                var path = name === "track"

                    ? trackCoordinates(
                        g,

                        context
                    )

                    : coordinates(
                        value(g, "coordinates"),

                        context
                    );

                // ==================================
                // MARKER
                // ==================================

                if (name === "point") {

                    if (path.length !== 1) {

                        throw error(
                            "INVALID_POINT",

                            "El marcador requiere una coordenada: " +

                            context
                        );

                    }

                    var marker = {

                        position: path[0],

                        type: "marker",

                        title: title,

                        content: description

                    };

                    if (

                        options.allowRemoteIcons &&

                        style.icon

                    ) {

                        marker.icon = style.icon;

                    }

                    layers.push(marker);

                    markerCount++;

                } else {

                    // ==============================
                    // POLYLINE
                    // ==============================

                    if (path.length < 2) {

                        throw error(
                            "EMPTY_POLYLINE",

                            "La ruta requiere al menos dos vértices: " +

                            context
                        );

                    }

                    layers.push({

                        path: path,

                        geodesic: true,

                        type: "polyline",

                        title: title || "POLILINE",

                        content: description,

                        strokeColor: style.strokeColor,

                        strokeOpacity: style.strokeOpacity,

                        strokeWeight: style.strokeWeight

                    });

                    // ==============================
                    // ESTILO PRINCIPAL DE LA RUTA
                    // ==============================

                    if (!routeStyle) {

                        routeStyle = {

                            strokeColor: style.strokeColor,

                            strokeOpacity: style.strokeOpacity,

                            strokeWeight: style.strokeWeight

                        };

                        firstRoute = pm;

                    }

                    // ==============================
                    // ESTADÍSTICAS
                    // ==============================

                    if (name === "track") {

                        formats.gxTrack++;

                    } else {

                        formats.lineString++;

                    }

                    vertexCount += path.length;

                    lineCount++;

                }

            });

        });

        // ======================================
        // VALIDACIONES FINALES
        // ======================================

        if (

            options.requirePolyline &&

            !lineCount

        ) {

            throw error(
                "NO_POLYLINE",

                "El archivo no contiene una ruta GPS válida."
            );

        }

        if (!layers.length) {

            throw error(
                "NO_LAYERS",

                "No se encontraron capas compatibles."
            );

        }

        // ======================================
        // INFORMACIÓN DE LA RUTA
        // ======================================

        var infoSource = firstRoute ||

            placemarks[0];

        var metadata = {

            nameRoute:

                value(doc, "name") ||

                value(placemarks[0], "name") ||

                value(infoSource, "name"),

            descriptionRoute: sanitizeDescription(
                value(doc, "description") ||

                value(placemarks[0], "description") ||

                value(infoSource, "description"),

                options
            ),

            styleRoute: routeStyle || {}

        };

        // ======================================
        // COMPATIBILIDAD CON TU SISTEMA ANTERIOR
        // ======================================

        if (routeStyle) {

            metadata.style = {

                color: routeStyle.strokeColor,

                widthCurrent: routeStyle.strokeWeight

            };

        }

        // ======================================
        // RETORNAR ESTRUCTURA ORIGINAL DE YAPITA
        // ======================================

        return {

            kmlString: source.raw,

            object: layers,

            optionsKml: metadata,

            diagnostics: {

                namespace:
                    source.root.namespaceURI || "",

                placemarks: placemarks.length,

                markers: markerCount,

                polylines: lineCount,

                vertices: vertexCount,

                formats: formats,

                warnings: warnings

            }

        };

    }

    // ==========================================
    // 13. COMPATIBILIDAD GET KML UPLOAD
    // ==========================================

    function getKMLUpload(params) {

        if (

            !params ||

            !("haystack" in params)

        ) {

            throw error(
                "INVALID_INPUT",

                "Falta params.haystack con el XML original."
            );

        }

        return parse(
            params.haystack,

            params.options || {}
        );

    }

    // ==========================================
    // 14. OBTENER CENTRO DE POLYLINE
    // ==========================================
    //
    // Compatible con:
    // Google Maps Polyline
    // MVCArray
    // Array normal
    // Objeto plano con path
    // ==========================================

    function getPolylineCenter(polyline) {

        var path =

            polyline &&

            typeof polyline.getPath === "function"

                ? polyline.getPath()

                : (polyline && polyline.path) ||

                polyline;

        var count =

            path &&

            typeof path.getLength === "function"

                ? path.getLength()

                : Array.isArray(path)

                    ? path.length

                    : 0;

        if (!count) {

            return null;

        }

        var minLat = Infinity;

        var maxLat = -Infinity;

        var minLng = Infinity;

        var maxLng = -Infinity;

        for (var i = 0; i < count; i++) {

            var p =

                typeof path.getAt === "function"

                    ? path.getAt(i)

                    : path[i];

            if (!p) {

                return null;

            }

            var lat =

                typeof p.lat === "function"

                    ? p.lat()

                    : p.lat;

            var lng =

                typeof p.lng === "function"

                    ? p.lng()

                    : p.lng;

            if (

                lat == null ||

                lng == null ||

                lat === "" ||

                lng === "" ||

                !Number.isFinite(Number(lat)) ||

                !Number.isFinite(Number(lng)) ||

                Math.abs(Number(lat)) > 90 ||

                Math.abs(Number(lng)) > 180

            ) {

                return null;

            }

            lat = Number(lat);

            lng = Number(lng);

            minLat = Math.min(minLat, lat);

            maxLat = Math.max(maxLat, lat);

            minLng = Math.min(minLng, lng);

            maxLng = Math.max(maxLng, lng);

        }

        return {

            lat: (minLat + maxLat) / 2,

            lng: (minLng + maxLng) / 2

        };

    }

    // ==========================================
    // 15. MÉTODOS PÚBLICOS
    // ==========================================

    return Object.freeze({

        version: VERSION,

        parse: parse,

        getKMLUpload: getKMLUpload,

        sanitizeDescription: sanitizeDescription,

        getPolylineCenter: getPolylineCenter

    });

}));
