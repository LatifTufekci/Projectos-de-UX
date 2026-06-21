// ================================================================
// INICIO JAVASCRIPT DE LA APLICACION
// Este archivo se carga con "defer", por eso el HTML ya esta listo
// cuando se ejecuta, sin necesidad de esperar a ningun evento de carga.
// ================================================================

// --- Confirmacion antes de eliminar, devolver o cancelar ---
// Buscamos todos los elementos que tengan el atributo data-confirmar
var elementosConfirmar = document.querySelectorAll('[data-confirmar]');
for (var i = 0; i < elementosConfirmar.length; i++) {
    elementosConfirmar[i].addEventListener('click', function (evento) {
        var mensaje = this.getAttribute('data-confirmar');
        if (!confirm(mensaje)) {
            evento.preventDefault();
        }
    });
}

// --- Validacion sencilla de campos obligatorios al enviar el formulario ---
var formularios = document.querySelectorAll('form');
for (var j = 0; j < formularios.length; j++) {
    formularios[j].addEventListener('submit', function (evento) {
        var camposObligatorios = this.querySelectorAll('[required]');
        for (var k = 0; k < camposObligatorios.length; k++) {
            if (camposObligatorios[k].value.trim() === '') {
                evento.preventDefault();
                alert('Por favor, completa todos los campos obligatorios.');
                camposObligatorios[k].focus();
                return;
            }
        }
    });
}

// ================================================================
// FIN JAVASCRIPT DE LA APLICACION
// ================================================================
