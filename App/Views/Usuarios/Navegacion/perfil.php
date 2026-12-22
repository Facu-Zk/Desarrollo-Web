<?php include_once __DIR__ . '/../../Includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white py-3 rounded-top-4">
                    <h4 class="mb-0 fw-bold"><i class="fa-solid fa-user me-2"></i>Mi Perfil</h4>
                </div>
                <div class="card-body p-4">
                    <div id="alert-container"></div>

                    <form id="perfil-form">
                        <div class="mb-3">
                            <label for="cuit_cuil" class="form-label fw-bold">CUIT/CUIL</label>
                            <input type="text" class="form-control" id="cuit_cuil" name="cuit_cuil" value="<?php echo htmlspecialchars($usuario['cuil_cuit'] ?? ''); ?>" maxlength="11" inputmode="numeric">
                        </div>

                        <?php if (in_array('Persona', $roles)): ?>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label fw-bold">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($detalleUsuario['nombre'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="apellido" class="form-label fw-bold">Apellido</label>
                                <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo htmlspecialchars($detalleUsuario['apellido'] ?? ''); ?>">
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (in_array('Empresa', $roles)): ?>
                        <div class="mb-3">
                            <label for="razon_social" class="form-label fw-bold">Razón Social</label>
                            <input type="text" class="form-control" id="razon_social" name="razon_social" value="<?php echo htmlspecialchars($detalleUsuario['razon_social'] ?? ''); ?>">
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="correo_electronico" class="form-label fw-bold">Correo Electrónico</label>
                            <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" value="<?php echo htmlspecialchars($detalleUsuario['correo_electronico'] ?? ''); ?>" data-original="<?php echo htmlspecialchars($detalleUsuario['correo_electronico'] ?? ''); ?>">
                            <div id="alerta-codigo-activo" class="alert alert-warning border-warning d-flex justify-content-between align-items-center py-2 px-3 mt-2 d-none shadow-sm rounded-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-clock text-warning fs-5"></i>
                                    <div>
                                        <strong class="d-block small">Código de verificación pendiente</strong>
                                        <span class="small text-muted">Tiempo restante: <span id="badge-tiempo-restante">15:00</span></span>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary fw-bold" id="btn-reabrir-modal-codigo">
                                    <i class="fa-solid fa-key me-1"></i>Ingresar Código
                                </button>
                            </div>
                            <div id="badge-correo-verificado" class="text-success small fw-bold mt-1 d-none">
                                <i class="fa-solid fa-circle-check me-1"></i>Nuevo correo verificado correctamente
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label fw-bold">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($detalleUsuario['telefono'] ?? ''); ?>" maxlength="13" inputmode="numeric">
                        </div>

                        <hr class="my-4">
                        <h5 class="fw-bold mb-3"><i class="fa-solid fa-lock me-2"></i>Cambiar Contraseña</h5>

                        <div class="mb-3">
                            <label for="password_actual" class="form-label fw-bold">Contraseña Actual</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_actual" name="password_actual">
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_actual">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nueva_password" class="form-label fw-bold">Nueva Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="nueva_password" name="nueva_password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#nueva_password">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="repetir_password" class="form-label fw-bold">Repetir Nueva Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="repetir_password" name="repetir_password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#repetir_password">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold"><i class="fa-solid fa-save me-2"></i>Guardar Cambios</button>
                        </div>

                        <div class="d-grid mt-3">
                            <button type="button" class="btn btn-danger fw-bold" data-bs-toggle="modal" data-bs-target="#modalBajaCuenta">
                                <i class="fa-solid fa-trash-can me-2"></i>Dar de baja mi cuenta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Dar de Baja Cuenta -->
<div class="modal fade" id="modalBajaCuenta" tabindex="-1" aria-labelledby="modalBajaCuentaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalBajaCuentaLabel">Confirmar Baja de Cuenta</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro que deseas dar de baja tu cuenta? Esta acción te desconectará de la sesión y no podrás volver a iniciar sesión.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btn-confirmar-baja">Confirmar Baja</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        // Toggle password visibility
        $('.toggle-password').on('click', function() {
            var input = $($(this).data('target'));
            var icon = $(this).find('i');

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        $('#perfil-form').submit(function(e) {
            e.preventDefault();

            var errores = [];
            $('.form-control').removeClass('is-invalid');

            var cuit = $('#cuit_cuil').val().trim();
            var correo = $('#correo_electronico').val().trim();
            var telefono = $('#telefono').val().trim();

            if (!cuit) {
                $('#cuit_cuil').addClass('is-invalid');
                errores.push("El CUIT/CUIL es requerido.");
            } else if (!/^[0-9]+$/.test(cuit)) {
                $('#cuit_cuil').addClass('is-invalid');
                errores.push("El CUIT/CUIL no debe incluir símbolos ni espacios, solo números.");
            } else if (cuit.length !== 11) {
                $('#cuit_cuil').addClass('is-invalid');
                errores.push("El CUIT/CUIL debe contener exactamente 11 números.");
            }

            if (!correo) {
                $('#correo_electronico').addClass('is-invalid');
                errores.push("El correo electrónico es requerido.");
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
                $('#correo_electronico').addClass('is-invalid');
                errores.push("El formato de correo no es válido.");
            }

            if (telefono && !/^[0-9]{1,13}$/.test(telefono)) {
                $('#telefono').addClass('is-invalid');
                errores.push("El teléfono debe contener solo números, sin espacios ni símbolos (hasta 13 dígitos).");
            }

            <?php if (in_array('Persona', $roles)): ?>
            var nombre = $('#nombre').val().trim();
            var apellido = $('#apellido').val().trim();
            var regexNombre = /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/;

            if (!nombre) {
                $('#nombre').addClass('is-invalid');
                errores.push("El nombre es requerido.");
            } else if (!regexNombre.test(nombre)) {
                $('#nombre').addClass('is-invalid');
                errores.push("El nombre solo puede contener letras y espacios.");
            }

            if (!apellido) {
                $('#apellido').addClass('is-invalid');
                errores.push("El apellido es requerido.");
            } else if (!regexNombre.test(apellido)) {
                $('#apellido').addClass('is-invalid');
                errores.push("El apellido solo puede contener letras y espacios.");
            }
            <?php endif; ?>

            <?php if (in_array('Empresa', $roles)): ?>
            var razon_social = $('#razon_social').val().trim();
            var regexRazonSocial = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,&-]+$/;

            if (!razon_social) {
                $('#razon_social').addClass('is-invalid');
                errores.push("La razón social es requerida.");
            } else if (!regexRazonSocial.test(razon_social)) {
                $('#razon_social').addClass('is-invalid');
                errores.push("La razón social contiene caracteres inválidos.");
            }
            <?php endif; ?>

            // Password validation (mismo criterio que lista_usuarios.php y PanelController)
            var pwdActual = $('#password_actual').val();
            var pwdNueva = $('#nueva_password').val();
            var pwdRepetir = $('#repetir_password').val();

            if (pwdActual || pwdNueva || pwdRepetir) {
                if (!pwdActual) {
                    $('#password_actual').addClass('is-invalid');
                    errores.push("Debe ingresar su contraseña actual para cambiarla.");
                }

                var passRegex = /(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/;
                if (!pwdNueva) {
                    $('#nueva_password').addClass('is-invalid');
                    errores.push("Debe ingresar la nueva contraseña.");
                } else if (!passRegex.test(pwdNueva)) {
                    $('#nueva_password').addClass('is-invalid');
                    errores.push("La nueva contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.");
                }

                if (!pwdRepetir) {
                    $('#repetir_password').addClass('is-invalid');
                    errores.push("Debe repetir la nueva contraseña.");
                } else if (pwdNueva !== pwdRepetir) {
                    $('#nueva_password, #repetir_password').addClass('is-invalid');
                    errores.push("Las contraseñas nuevas no coinciden.");
                }
            }

            if (errores.length > 0) {
                var html = '<div class="alert alert-danger"><ul class="mb-0">';
                errores.forEach(function(err) {
                    html += '<li>' + err + '</li>';
                });
                html += '</ul></div>';
                $('#alert-container').html(html);
                window.scrollTo(0, 0);
                return;
            }

            // Validar si el correo fue modificado y requiere verificación
            var correoOriginal = ($('#correo_electronico').data('original') || '').trim();
            var correoModificado = (correo.toLowerCase() !== correoOriginal.toLowerCase());

            if (correoModificado && !window.VerificadorCorreo.correoVerificado) {
                if (window.VerificadorCorreo.codigoActivo && window.VerificadorCorreo.correoObjetivo.toLowerCase() === correo.toLowerCase()) {
                    window.VerificadorCorreo.reabrirModal();
                } else {
                    window.VerificadorCorreo.solicitarCodigo(correo, null, function(errorMsg) {
                        var html = '<div class="alert alert-danger"><ul class="mb-0"><li>' + errorMsg + '</li></ul></div>';
                        $('#alert-container').html(html);
                        window.scrollTo(0, 0);
                    });
                }
                return;
            }

            $.ajax({
                url: '<?php echo BASE_URL; ?>Panel/actualizarPerfil',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#alert-container').html('<div class="alert alert-success">' + response.message + '</div>');
                        $('#password_actual, #nueva_password, #repetir_password').val('');
                        $('.form-control').removeClass('is-invalid');
                        // Actualizar correo original tras guardado exitoso
                        $('#correo_electronico').data('original', correo);
                        window.VerificadorCorreo.correoVerificado = false;
                        $('#badge-correo-verificado').addClass('d-none');
                        $('#alerta-codigo-activo').addClass('d-none');
                    } else {
                        var html = '<div class="alert alert-danger"><ul class="mb-0">';
                        if (Array.isArray(response.errores)) {
                            response.errores.forEach(function(err) {
                                html += '<li>' + err + '</li>';
                            });
                        } else {
                            html += '<li>' + (response.message || 'Error desconocido') + '</li>';
                        }
                        html += '</ul></div>';
                        $('#alert-container').html(html);
                    }
                    window.scrollTo(0, 0);
                },
                error: function() {
                    $('#alert-container').html('<div class="alert alert-danger">Error de comunicación con el servidor.</div>');
                    window.scrollTo(0, 0);
                }
            });
        });

        // Reiniciar estado de verificación si el correo vuelve al original o cambia (mismo criterio que registro.php)
        $('#correo_electronico').on('input', function() {
            var actual = $(this).val().trim();
            var original = ($(this).data('original') || '').trim();
            if (actual.toLowerCase() === original.toLowerCase()) {
                window.VerificadorCorreo.cancelarCodigo();
            } else if (window.VerificadorCorreo.correoObjetivo && actual.toLowerCase() !== window.VerificadorCorreo.correoObjetivo.toLowerCase()) {
                window.VerificadorCorreo.cancelarCodigo();
            }
        });

        // Inicializar verificador de correo para perfil
        window.VerificadorCorreo.init({
            contexto: 'perfil',
            onVerificado: function(correoVerificado) {
                // Al verificarse, relanzar el submit del perfil
                $('#perfil-form').submit();
            }
        });

        $('#btn-confirmar-baja').click(function() {
            var btn = $(this);
            btn.prop('disabled', true).text('Procesando...');
            $.ajax({
                url: '<?php echo BASE_URL; ?>Panel/darDeBaja',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        window.location.href = '<?php echo BASE_URL; ?>LandingPage/index';
                    } else {
                        $('#modalBajaCuenta').modal('hide');
                        $('#alert-container').html('<div class="alert alert-danger">' + (response.message || 'Error al dar de baja la cuenta.') + '</div>');
                        window.scrollTo(0, 0);
                        btn.prop('disabled', false).text('Confirmar Baja');
                    }
                },
                error: function() {
                    $('#modalBajaCuenta').modal('hide');
                    $('#alert-container').html('<div class="alert alert-danger">Error de comunicación con el servidor.</div>');
                    window.scrollTo(0, 0);
                    btn.prop('disabled', false).text('Confirmar Baja');
                }
            });
        });
    });
</script>

<?php include_once __DIR__ . '/../../Includes/modal_verificacion_correo.php'; ?>
<?php include_once __DIR__ . '/../../Includes/footer.php'; ?>