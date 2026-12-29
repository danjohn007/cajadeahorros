/**
 * Avisos, indicadores de carga y protección contra doble envío.
 */
(function () {
    'use strict';

    /* ---------- Token CSRF en las peticiones propias que modifican datos ---------- */
    var meta = document.querySelector('meta[name="csrf-token"]');
    if (meta && window.fetch) {
        var fetchOriginal = window.fetch.bind(window);
        window.fetch = function (entrada, opciones) {
            var peticion = entrada instanceof Request ? entrada : null;
            var metodo = ((opciones && opciones.method) || (peticion && peticion.method) || 'GET').toUpperCase();
            var destino = new URL(peticion ? peticion.url : entrada, window.location.href);
            // Solo al propio sitio: el token no debe salir a terceros
            if (metodo !== 'GET' && metodo !== 'HEAD' && destino.origin === window.location.origin) {
                opciones = Object.assign({}, opciones);
                var cabeceras = new Headers(opciones.headers || (peticion && peticion.headers) || {});
                cabeceras.set('X-CSRF-Token', meta.content);
                opciones.headers = cabeceras;
            }
            return fetchOriginal(entrada, opciones);
        };
    }

    var ICONOS = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };

    /* ---------- Barra de progreso ---------- */
    var barra = document.createElement('div');
    barra.className = 'barra-carga';
    document.body.appendChild(barra);
    var pendientes = 0;
    var seguro;

    function iniciarCarga() {
        barra.classList.remove('lista');
        barra.classList.add('activa');
        clearTimeout(seguro);
        // Una descarga no cambia de página: la barra se retira sola
        seguro = setTimeout(terminarCarga, 8000);
    }

    function terminarCarga() {
        if (!barra.classList.contains('activa')) return;
        barra.classList.remove('activa');
        barra.classList.add('lista');
    }

    window.addEventListener('beforeunload', iniciarCarga);

    /* ---------- Avisos ---------- */
    var zona = document.getElementById('avisos');

    function cerrar(aviso) {
        aviso.classList.add('sale');
        setTimeout(function () { aviso.remove(); }, 200);
    }

    function activar(aviso) {
        aviso.querySelector('.aviso-cerrar').addEventListener('click', function () { cerrar(aviso); });
        // Los errores se quedan hasta que se cierren
        if (aviso.dataset.aviso === 'error') return;
        var espera;
        var programar = function () { espera = setTimeout(function () { cerrar(aviso); }, 5000); };
        aviso.addEventListener('mouseenter', function () { clearTimeout(espera); });
        aviso.addEventListener('mouseleave', programar);
        programar();
    }

    function avisar(mensaje, tipo) {
        if (!zona) return;
        tipo = ICONOS[tipo] ? tipo : 'info';
        var aviso = document.createElement('div');
        aviso.className = 'aviso aviso-' + tipo;
        aviso.dataset.aviso = tipo;
        aviso.setAttribute('role', tipo === 'error' ? 'alert' : 'status');
        aviso.innerHTML = '<i class="fas ' + ICONOS[tipo] + '" aria-hidden="true"></i><p></p>' +
            '<button type="button" class="aviso-cerrar" aria-label="Cerrar aviso">&times;</button>';
        aviso.querySelector('p').textContent = mensaje;
        zona.appendChild(aviso);
        activar(aviso);
    }

    function tipoDe(mensaje) {
        if (/error|no se pudo|no se puede|inv[aá]lid|requerid|seleccione|ingrese|capture|falt/i.test(mensaje)) return 'error';
        if (/correct|[eé]xito|exitos|guardad|actualizad|cread|eliminad|enviad/i.test(mensaje)) return 'success';
        return 'info';
    }

    if (zona) {
        Array.prototype.forEach.call(zona.querySelectorAll('.aviso'), activar);

        // Sustituye las ventanas alert() por avisos. Se guardan un momento por si
        // la pantalla se recarga justo después de mostrarlos.
        var CLAVE = 'avisoPendiente';
        try {
            var previo = JSON.parse(sessionStorage.getItem(CLAVE) || 'null');
            sessionStorage.removeItem(CLAVE);
            if (previo && Date.now() - previo.hora < 4000) avisar(previo.mensaje, tipoDe(previo.mensaje));
        } catch (e) { /* almacenamiento no disponible */ }

        window.alert = function (mensaje) {
            mensaje = String(mensaje);
            avisar(mensaje, tipoDe(mensaje));
            try {
                sessionStorage.setItem(CLAVE, JSON.stringify({ mensaje: mensaje, hora: Date.now() }));
                setTimeout(function () { sessionStorage.removeItem(CLAVE); }, 1500);
            } catch (e) { /* almacenamiento no disponible */ }
        };
    }

    window.avisar = avisar;

    /* ---------- Envío de formularios ---------- */
    function liberar() {
        Array.prototype.forEach.call(document.querySelectorAll('.enviando'), function (boton) {
            boton.classList.remove('enviando');
            boton.removeAttribute('aria-busy');
        });
        Array.prototype.forEach.call(document.querySelectorAll('form[data-enviando]'), function (form) {
            delete form.dataset.enviando;
        });
    }

    // En window: corre después de las validaciones propias de cada pantalla
    window.addEventListener('submit', function (e) {
        var form = e.target;
        if (e.defaultPrevented || form.target === '_blank' || (form.method || '').toLowerCase() !== 'post') return;
        if (form.dataset.enviando) {
            e.preventDefault();
            return;
        }
        form.dataset.enviando = '1';
        iniciarCarga();
        var boton = e.submitter;
        if (boton && boton.tagName === 'BUTTON') {
            // El color del giro sigue al texto del botón
            boton.style.setProperty('--ui-giro', getComputedStyle(boton).color);
            // Se marca después de enviar para no perder el nombre y valor del botón
            setTimeout(function () {
                boton.classList.add('enviando');
                boton.setAttribute('aria-busy', 'true');
            }, 0);
        }
        setTimeout(function () { liberar(); terminarCarga(); }, 15000);
    });

    // Al volver con "Atrás" los botones deben quedar disponibles
    window.addEventListener('pageshow', function () { liberar(); terminarCarga(); });

    /* ---------- Peticiones en segundo plano ---------- */
    if (window.fetch) {
        var original = window.fetch;
        window.fetch = function (recurso) {
            var url = typeof recurso === 'string' ? recurso : (recurso && recurso.url) || '';
            if (url.indexOf('api/notificaciones') !== -1) return original.apply(this, arguments);
            pendientes++;
            iniciarCarga();
            var fin = function () { if (--pendientes === 0) terminarCarga(); };
            return original.apply(this, arguments).then(
                function (r) { fin(); return r; },
                function (err) { fin(); throw err; }
            );
        };
    }
})();
