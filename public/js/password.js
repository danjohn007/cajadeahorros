/**
 * Botón para ver u ocultar en todos los campos de contraseña.
 * Se omiten los que ya traen su propio botón (usan :type de Alpine).
 */
(function () {
    'use strict';

    function agregarOjo(campo) {
        if (campo.dataset.ojo || campo.hasAttribute(':type') || campo.hasAttribute('x-bind:type')) return;
        campo.dataset.ojo = '1';

        var caja = document.createElement('div');
        caja.style.cssText = 'position:relative;width:100%';
        campo.parentNode.insertBefore(caja, campo);
        caja.appendChild(campo);
        campo.style.paddingRight = '2.75rem';

        var boton = document.createElement('button');
        boton.type = 'button';
        boton.style.cssText = 'position:absolute;top:0;bottom:0;right:0;width:2.75rem;color:#6b7280;cursor:pointer';
        var icono = document.createElement('i');
        icono.setAttribute('aria-hidden', 'true');
        boton.appendChild(icono);

        function pintar() {
            var visible = campo.type === 'text';
            icono.className = 'fas ' + (visible ? 'fa-eye-slash' : 'fa-eye');
            boton.setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña');
            boton.setAttribute('aria-pressed', visible ? 'true' : 'false');
        }

        boton.addEventListener('click', function () {
            campo.type = campo.type === 'password' ? 'text' : 'password';
            pintar();
        });
        pintar();
        caja.appendChild(boton);
    }

    function iniciar() {
        document.querySelectorAll('input[type="password"]').forEach(agregarOjo);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar);
    } else {
        iniciar();
    }
})();
