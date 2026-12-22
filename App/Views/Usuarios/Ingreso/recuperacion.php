<?php
$tiempo_restante_codigo = isset($tiempo_restante_codigo) ? $tiempo_restante_codigo : 0;
$correo_codigo_activo = isset($correo_codigo_activo) ? $correo_codigo_activo : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outlet Virtual - Recuperación de Cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="d-flex justify-content-center align-items-center bg-light min-vh-100 py-4">
        <div class="card d-flex flex-column justify-content-center align-items-center p-4 p-md-5 gap-3 border-0 shadow-lg rounded-4 bg-white w-100 mx-3" style="max-width: 480px;">
            <div class="d-flex flex-column justify-content-center align-items-center w-100 text-center">
                <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" class="img-fluid w-50 mb-3" alt="logo" style="max-width: 150px;">
                <h4 class="fw-bold text-dark mb-1">Recuperación de Cuenta</h4>
                <span class="fs-6 text-secondary">Ingresá tu correo para recibir un código de recuperación</span>
            </div>

            <div id="error-container" class="alert alert-danger w-100 text-center d-none py-2" role="alert">
                <ul id="error-list" class="mb-0 list-unstyled small"></ul>
            </div>

            <form id="form-recuperacion" class="d-flex flex-column justify-content-center align-items-center gap-2 w-100" action="<?php echo BASE_URL; ?>Recuperacion/enviarCodigo" method="post" novalidate>
                <div class="w-100">
                    <div class="form-floating">
                        <input class="form-control" type="email" name="correo" id="correo" placeholder="Correo a Recuperar" value="<?= htmlspecialchars($correo_codigo_activo) ?>">
                        <label for="correo">Correo a Recuperar</label>
                    </div>

                    <!-- Alerta de reapertura si el usuario cerró el modal mientras el código sigue activo -->
                    <div id="alerta-codigo-activo" class="alert alert-warning border-warning d-flex justify-content-between align-items-center py-2 px-3 mt-2 <?= ($tiempo_restante_codigo > 0) ? '' : 'd-none' ?> shadow-sm rounded-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clock text-warning fs-5"></i>
                            <div>
                                <strong class="d-block small">Código de recuperación activo</strong>
                                <span class="small text-muted">Tiempo restante: <span id="badge-tiempo-restante"><?= sprintf('%02d:%02d', floor($tiempo_restante_codigo / 60), $tiempo_restante_codigo % 60) ?></span></span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary fw-bold" id="btn-reabrir-modal-codigo">
                            <i class="fa-solid fa-key me-1"></i>Ingresar Código
                        </button>
                    </div>
                </div>

                <div class="w-100 mt-2">
                    <button id="btn-enviar-codigo" class="btn btn-primary w-100 py-3 fw-bold rounded-3" type="submit">
                        <i class="fa-solid fa-paper-plane me-2"></i>Enviar Código
                    </button>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center gap-2 w-100 mt-2">
                <a class="small text-decoration-none text-primary fw-semibold" href="<?php echo BASE_URL; ?>Login/index">
                    <i class="fa-solid fa-arrow-left me-1"></i>Ir al Login
                </a>
                <a class="small text-decoration-none text-primary fw-semibold" href="<?php echo BASE_URL; ?>Registro/index">
                    Registrarme<i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Modal de Código de Recuperación -->
    <div class="modal fade" id="modalRecuperacionCodigo" tabindex="-1" aria-labelledby="modalRecuperacionCodigoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-primary text-white py-3 rounded-top-4">
                    <h5 class="modal-title fw-bold" id="modalRecuperacionCodigoLabel">
                        <i class="fa-solid fa-shield-halved me-2"></i>Recuperación de Contraseña
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btn-cerrar-modal-recup"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <div class="mb-2">
                            <i class="fa-solid fa-envelope-open-text fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Ingresá el código de recuperación</h5>
                        <p class="text-secondary small mb-1">
                            Enviamos un código temporal de 6 dígitos a:
                        </p>
                        <p class="fw-bold text-primary mb-2" id="texto-correo-destino-modal"><?= htmlspecialchars($correo_codigo_activo) ?></p>
                        <div class="fw-semibold text-danger small">
                            Tiempo restante: <span id="temporizador-modal-recup"><?= sprintf('%02d:%02d', floor($tiempo_restante_codigo / 60), $tiempo_restante_codigo % 60) ?></span>
                        </div>
                    </div>

                    <div id="alerta-modal-recup" class="alert alert-danger d-none py-2 small text-start" role="alert"></div>

                    <form id="form-codigo-modal" onsubmit="return false;">
                        <div class="d-flex justify-content-center gap-2 mb-3" id="inputs-codigo-modal-recup">
                            <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                            <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                            <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                            <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                            <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                            <input type="text" maxlength="1" class="form-control text-center code-input-modal fw-bold fs-4" style="width: 46px; height: 50px;" inputmode="numeric">
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="button" id="btn-confirmar-codigo-modal" class="btn btn-primary py-2 fw-bold">
                                <i class="fa-solid fa-circle-check me-2"></i>Verificar Código
                            </button>
                            <button type="button" id="btn-reenviar-codigo-modal" class="btn btn-link text-decoration-none small text-secondary">
                                <i class="fa-solid fa-rotate-right me-1"></i>¿No recibiste el código? Reenviar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            var modalEl = document.getElementById('modalRecuperacionCodigo');
            var modalInstance = new bootstrap.Modal(modalEl);

            var correoActivo = '<?= htmlspecialchars($correo_codigo_activo) ?>';
            var tiempoRestante = <?= (int)$tiempo_restante_codigo ?>;
            var codigoActivo = (tiempoRestante > 0 && correoActivo !== '');
            var temporizadorInterval = null;

            function actualizarReloj() {
                var min = Math.floor(tiempoRestante / 60);
                var sec = tiempoRestante % 60;
                var texto = (min < 10 ? '0' : '') + min + ':' + (sec < 10 ? '0' : '') + sec;
                $('#temporizador-modal-recup').text(texto);
                $('#badge-tiempo-restante').text(texto);
            }

            function iniciarTemporizador(segundos) {
                clearInterval(temporizadorInterval);
                tiempoRestante = segundos;
                actualizarReloj();

                temporizadorInterval = setInterval(function() {
                    tiempoRestante--;
                    if (tiempoRestante <= 0) {
                        clearInterval(temporizadorInterval);
                        codigoActivo = false;
                        $('#temporizador-modal-recup').text('00:00');
                        $('#badge-tiempo-restante').text('00:00');
                        $('#alerta-modal-recup').removeClass('d-none').text('El código ha expirado. Por favor, solicita uno nuevo.');
                        $('#alerta-codigo-activo').addClass('d-none');
                    } else {
                        actualizarReloj();
                    }
                }, 1000);
            }

            if (codigoActivo) {
                iniciarTemporizador(tiempoRestante);
            }

            // Lógica de inputs de 6 dígitos (salto, backspace y paste)
            var codeInputs = document.querySelectorAll('.code-input-modal');
            codeInputs.forEach(function(input, index) {
                input.addEventListener('input', function() {
                    if (input.value.length === 1 && index < codeInputs.length - 1) {
                        codeInputs[index + 1].focus();
                    }
                });
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && input.value === '' && index > 0) {
                        codeInputs[index - 1].focus();
                        codeInputs[index - 1].value = '';
                    }
                });
                input.addEventListener('focus', function() {
                    input.select();
                });
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    var data = (e.clipboardData || window.clipboardData).getData('text').trim();
                    if (/^[0-9]{6}$/.test(data)) {
                        codeInputs.forEach(function(inp, i) {
                            inp.value = data[i] || '';
                        });
                        codeInputs[5].focus();
                    }
                });
            });

            function limpiarInputsCodigo() {
                $('.code-input-modal').val('').first().focus();
                $('#alerta-modal-recup').addClass('d-none').text('');
            }

            function abrirModal() {
                limpiarInputsCodigo();
                $('#alerta-codigo-activo').addClass('d-none');
                $('#texto-correo-destino-modal').text(correoActivo);
                modalInstance.show();
            }

            // Al cerrar el modal, si el código está activo, mostrar el aviso para reabrir
            modalEl.addEventListener('hidden.bs.modal', function () {
                if (codigoActivo) {
                    $('#alerta-codigo-activo').removeClass('d-none');
                } else {
                    $('#alerta-codigo-activo').addClass('d-none');
                }
            });

            // Reabrir modal desde la opción en el formulario
            $('#btn-reabrir-modal-codigo').on('click', function() {
                abrirModal();
            });

            // Enviar correo de recuperación
            function solicitarCodigo(correo) {
                var btn = $('#btn-enviar-codigo');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Enviando código...');
                $('#error-container').addClass('d-none');
                $('#error-list').empty();

                $.ajax({
                    url: '<?php echo BASE_URL; ?>Recuperacion/enviarCodigo',
                    type: 'POST',
                    data: { correo: correo, ajax: 1 },
                    dataType: 'json',
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane me-2"></i>Enviar Código');
                        if (res.success) {
                            correoActivo = correo;
                            codigoActivo = true;
                            iniciarTemporizador(res.expira_en || 900);
                            abrirModal();
                        } else {
                            $('#error-list').html('<li>' + (res.message || 'Error al enviar código') + '</li>');
                            $('#error-container').removeClass('d-none');
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane me-2"></i>Enviar Código');
                        $('#error-list').html('<li>Error de conexión al enviar el código.</li>');
                        $('#error-container').removeClass('d-none');
                    }
                });
            }

            $('#form-recuperacion').on('submit', function(e) {
                e.preventDefault();

                var correo = $('#correo').val().trim();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                $('#correo').removeClass('is-invalid');
                $('#error-list').empty();
                $('#error-container').addClass('d-none');

                if (correo === '') {
                    $('#correo').addClass('is-invalid');
                    $('#error-list').append('<li>El campo Correo es requerido.</li>');
                    $('#error-container').removeClass('d-none');
                    return;
                }

                if (!emailRegex.test(correo)) {
                    $('#correo').addClass('is-invalid');
                    $('#error-list').append('<li>El formato del correo electrónico no es válido.</li>');
                    $('#error-container').removeClass('d-none');
                    return;
                }

                // Si ya hay un código activo para este mismo correo, reabrir el modal directamente
                if (codigoActivo && correoActivo.toLowerCase() === correo.toLowerCase()) {
                    abrirModal();
                } else {
                    solicitarCodigo(correo);
                }
            });

            // Reenviar código desde el modal
            $('#btn-reenviar-codigo-modal').on('click', function() {
                if (correoActivo) {
                    var btnReenviar = $(this);
                    btnReenviar.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Reenviando...');

                    $.ajax({
                        url: '<?php echo BASE_URL; ?>Recuperacion/enviarCodigo',
                        type: 'POST',
                        data: { correo: correoActivo, ajax: 1 },
                        dataType: 'json',
                        success: function(res) {
                            btnReenviar.prop('disabled', false).html('<i class="fa-solid fa-rotate-right me-1"></i>¿No recibiste el código? Reenviar');
                            if (res.success) {
                                iniciarTemporizador(res.expira_en || 900);
                                limpiarInputsCodigo();
                                $('#alerta-modal-recup').removeClass('d-none').removeClass('alert-danger').addClass('alert-success').text('Nuevo código enviado con éxito.');
                                setTimeout(function() {
                                    $('#alerta-modal-recup').addClass('d-none').removeClass('alert-success').addClass('alert-danger');
                                }, 3000);
                            } else {
                                $('#alerta-modal-recup').removeClass('d-none').text(res.message);
                            }
                        },
                        error: function() {
                            btnReenviar.prop('disabled', false).html('<i class="fa-solid fa-rotate-right me-1"></i>¿No recibiste el código? Reenviar');
                            $('#alerta-modal-recup').removeClass('d-none').text('Error de conexión al reenviar código.');
                        }
                    });
                }
            });

            // Verificar código desde el modal
            $('#btn-confirmar-codigo-modal').on('click', function() {
                var codigo = '';
                $('.code-input-modal').each(function() {
                    codigo += $(this).val();
                });

                if (!/^[0-9]{6}$/.test(codigo)) {
                    $('#alerta-modal-recup').removeClass('d-none').text('El código debe contener exactamente 6 dígitos numéricos.');
                    return;
                }

                var btnVerif = $(this);
                btnVerif.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Verificando...');
                $('#alerta-modal-recup').addClass('d-none').text('');

                $.ajax({
                    url: '<?php echo BASE_URL; ?>Recuperacion/verificarCodigo',
                    type: 'POST',
                    data: { correo: correoActivo, codigo: codigo, ajax: 1 },
                    dataType: 'json',
                    success: function(res) {
                        btnVerif.prop('disabled', false).html('<i class="fa-solid fa-circle-check me-2"></i>Verificar Código');
                        if (res.success) {
                            codigoActivo = false;
                            clearInterval(temporizadorInterval);
                            window.location.href = res.redirect || ('<?php echo BASE_URL; ?>Recuperacion/nuevaContrasena');
                        } else {
                            $('#alerta-modal-recup').removeClass('d-none').text(res.message);
                        }
                    },
                    error: function() {
                        btnVerif.prop('disabled', false).html('<i class="fa-solid fa-circle-check me-2"></i>Verificar Código');
                        $('#alerta-modal-recup').removeClass('d-none').text('Error de conexión al verificar el código.');
                    }
                });
            });
        });
    </script>
</body>
</html>
