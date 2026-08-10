// Cerrar el popup
$('body').on('click', '#cerrarPopup', function () {
    $('#popupMensaje').remove();
});

const registroCampos = [
    { selector: '#name', label: 'Nombre de contacto', type: 'text', min: 3 },
    { selector: '#phone', label: 'Telefono de contacto', type: 'phone' },
    { selector: '#relacion', label: 'Relacion con la escuela', type: 'select' },
    { selector: '#email', label: 'Correo', type: 'email' },
    { selector: '#school', label: 'Nombre del colegio o clave de escuela', type: 'text', min: 3 },
    { selector: '#entidad', label: 'Entidad', type: 'select' },
    { selector: '#municipio', label: 'Municipio', type: 'text', min: 2 },
    { selector: '#localidad', label: 'Localidad', type: 'text', min: 2 },
    { selector: '#nivel', label: 'Nivel educativo', type: 'select' },
    { selector: '#turno', label: 'Turno', type: 'select' },
    { selector: '#sostenimiento', label: 'Sector', type: 'select' }
];

function asegurarMensajesRegistro() {
    if (!$('#registroMensaje').length) {
        $('#contact-form-registro').prepend('<div id="registroMensaje" class="registro-mensaje" role="alert" aria-live="polite"></div>');
    }

    registroCampos.forEach(function (campo) {
        const $campo = $(campo.selector);
        if ($campo.length && !$campo.next('.campo-error').length) {
            $campo.after('<small class="campo-error" aria-live="polite"></small>');
        }
    });
}

function limpiarErrorCampo($campo) {
    $campo.removeClass('campo-invalido').removeAttr('aria-invalid');
    $campo.next('.campo-error').text('');
}

function mostrarErrorCampo($campo, mensaje) {
    $campo.addClass('campo-invalido').attr('aria-invalid', 'true');
    $campo.next('.campo-error').text(mensaje);
}

function validarCampoRegistro(campo) {
    const $campo = $(campo.selector);
    const valor = String($campo.val() || '').trim();
    let mensaje = '';

    if (campo.type === 'select' && (!valor || valor === '0')) {
        mensaje = 'Selecciona ' + campo.label.toLowerCase() + '.';
    } else if (!valor) {
        mensaje = 'Completa ' + campo.label.toLowerCase() + '.';
    } else if (campo.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) {
        mensaje = 'Ingresa un correo valido.';
    } else if (campo.type === 'phone') {
        const digitos = valor.replace(/\D/g, '');
        if (digitos.length !== 10) {
            mensaje = 'Ingresa un telefono de 10 digitos.';
        }
    } else if (campo.min && valor.length < campo.min) {
        mensaje = campo.label + ' debe tener al menos ' + campo.min + ' caracteres.';
    }

    if (mensaje) {
        mostrarErrorCampo($campo, mensaje);
    } else {
        limpiarErrorCampo($campo);
    }

    return mensaje;
}

function validarFormularioRegistro() {
    asegurarMensajesRegistro();

    const errores = registroCampos
        .map(validarCampoRegistro)
        .filter(Boolean);

    if (errores.length) {
        $('#registroMensaje')
            .removeClass('exito')
            .addClass('error')
            .text('Revisa los campos pendientes antes de enviar el registro.');

        const primerCampo = $('.campo-invalido').first();
        if (primerCampo.length) {
            primerCampo.focus();
        }
    } else {
        $('#registroMensaje').removeClass('error exito').text('');
    }

    return errores.length === 0;
}

function mostrarErroresServidor(errores) {
    if (!errores) {
        return;
    }

    const mapaCampos = {
        name: '#name',
        phone: '#phone',
        relacion: '#relacion',
        email: '#email',
        school: '#school',
        entidad: '#entidad',
        municipio: '#municipio',
        localidad: '#localidad',
        nivel: '#nivel',
        turno: '#turno',
        sostenimiento: '#sostenimiento'
    };

    Object.keys(errores).forEach(function (key) {
        const selector = mapaCampos[key];
        if (selector) {
            mostrarErrorCampo($(selector), errores[key]);
        }
    });
}

function cambiarEstadoEnvio(enviando) {
    $('#loader_contacto .loader').css('display', enviando ? 'block' : 'none');
    $('#boton_enviar_registro').prop('disabled', enviando).text(enviando ? 'ENVIANDO...' : 'ENVIAR');
}

$(function () {
    asegurarMensajesRegistro();

    $('#phone').on('input', function () {
        this.value = this.value.replace(/[^\d\s()+-]/g, '').slice(0, 12);
    });

    registroCampos.forEach(function (campo) {
        $(campo.selector).on('input change blur', function () {
            validarCampoRegistro(campo);
            if (!$('.campo-invalido').length) {
                $('#registroMensaje').removeClass('error').text('');
            }
        });
    });
});

$('.enviar_formulario_registro').on('submit', function (e) {
    e.preventDefault();

    if (!validarFormularioRegistro()) {
        return;
    }

    let formData = new FormData(this);
    formData.append('accion', 'insertar');
    let url = window.location.origin;
    let correoUrl = new URL('php/correo_escuela.php', window.location.href).href;

    cambiarEstadoEnvio(true);

    $.ajax({
        url: url + '/apiAppEscolarv2/escuelas_registradas.php',
        type: 'POST',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (response) {
            const registroCorrecto = response.resultado === 'success' || response.status === 'ok';

            if (registroCorrecto) {
                const name = formData.get('name');
                const school = formData.get('school');
                const email = formData.get('email');

                $('#contact-form-registro')[0].reset();
                $('.campo-error').text('');
                $('.campo-invalido').removeClass('campo-invalido').removeAttr('aria-invalid');
                $('#registroMensaje')
                    .removeClass('error')
                    .addClass('exito')
                    .text('Registro enviado. Tus datos seran revisados y te contactaremos por correo.');

                $('body').append(`
                    <div id="popupMensaje" class="popup">
                        <div class="popup-content">
                            <p>REGISTRO ENVIADO</p>
                            <p style="font-size: 12px; color:gray;">Tus datos seran revisados. Revisa spam si el mensaje no se encuentra en recibidos.</p>
                            <button id="cerrarPopup">Cerrar</button>
                        </div>
                    </div>
                `);

                $.ajax({
                    type: 'POST',
                    url: correoUrl,
                    data: {
                        name: response.name || name,
                        school: response.school || school,
                        email: response.email || email
                    },
                    dataType: 'json',
                    error: function (xhr) {
                        console.error('Error al enviar el correo:', xhr.responseText);
                    }
                });

            } else {
                mostrarErroresServidor(response.errors);
                $('#registroMensaje')
                    .removeClass('exito')
                    .addClass('error')
                    .text(response.msg || response.message || 'Hubo un error en el registro, intentalo nuevamente.');
            }
        },
        error: function (xhr) {
            const mensaje = xhr.responseJSON && (xhr.responseJSON.msg || xhr.responseJSON.message)
                ? xhr.responseJSON.msg || xhr.responseJSON.message
                : 'Hubo un error en el registro, intentalo nuevamente.';

            mostrarErroresServidor(xhr.responseJSON && xhr.responseJSON.errors);

            $('#registroMensaje')
                .removeClass('exito')
                .addClass('error')
                .text(mensaje);

            console.error('Error en el registro:', xhr.responseText);
        },
        complete: function () {
            cambiarEstadoEnvio(false);
        }
    });
});
