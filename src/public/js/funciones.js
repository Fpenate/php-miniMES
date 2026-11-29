// Shim de desarrollo de las funciones de la plantilla de producción.
// Solo implementa lo que el módulo Slip Production utiliza.
window.APP_BASE_URL = window.APP_BASE_URL || '/';

function base_url(url) {
    let u = String(url || '');
    u = u.replace(/^\/+/, '');
    return window.APP_BASE_URL + u;
}

function entero(input) {
    if (input.dataset && input.dataset.maskEnt === '1') return;
    if (input.dataset) input.dataset.maskEnt = '1';
    input.addEventListener('input', function () {
        this.value = String(this.value).replace(/[^0-9]/g, '');
    });
}

function decimal(input) {
    if (input.dataset && input.dataset.maskDec === '1') return;
    if (input.dataset) input.dataset.maskDec = '1';
    input.addEventListener('input', function () {
        let v = String(this.value).replace(/[^0-9.]/g, '');
        const i = v.indexOf('.');
        if (i !== -1) {
            v = v.slice(0, i + 1) + v.slice(i + 1).replace(/\./g, '');
        }
        this.value = v;
    });
}

function RecorrerForm(formulario) {
    const form = document.getElementById(formulario);
    if (!form) return false;

    const requeridos = form.querySelectorAll('[required]');
    requeridos.forEach(function (item) {
        item.classList.remove('is-invalid');
    });

    let pendientes = 0;
    for (let i = 0; i < requeridos.length; i++) {
        if (String(requeridos[i].value).trim().length === 0) {
            requeridos[i].classList.add('is-invalid');
            pendientes++;
        }
    }

    if (pendientes === 0) {
        return true;
    }
    return false;
}

function mostrarFrame(url, ancho, alto, reload) {
    ancho = ancho || 800;
    alto = alto || 600;
    reload = (reload !== false);

    const modalElement = document.getElementById('capaIframeModal');
    if (!modalElement) {
        window.location.href = url;
        return;
    }
    if (typeof bootstrap === 'undefined') {
        window.location.href = url;
        return;
    }

    const frame = document.getElementById('frameModal');
    const dialog = modalElement.querySelector('.modal-dialog');

    if (dialog) dialog.style.maxWidth = ancho + 'px';
    if (frame) frame.style.height = (30 + alto) + 'px';

    if (frame) {
        frame.removeAttribute('src');
        frame.setAttribute('src', url);
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement, {
        backdrop: 'static', keyboard: false
    });
    modal.show();

    const btnClose = document.getElementById('btnCloseModal');
    const btnCerrar = document.getElementById('btnCerrarModal');

    function cerrar() {
        modal.hide();
        if (reload) {
            window.location.reload();
        }
    }

    if (btnClose) btnClose.onclick = cerrar;
    if (btnCerrar) btnCerrar.onclick = cerrar;
}

function frameJsAlFinal() {
    // Shim: los scripts inline del iframe ya se ejecutan al cargarse.
    // No se hace nada para evitar ejecuciones duplicadas.
}

function cerrarModalYRecargar() {
    const modalElement = document.getElementById('capaIframeModal');
    if (modalElement) {
        try {
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) modal.hide();
        } catch (e) { /* noop */ }
    }
    window.location.reload();
}