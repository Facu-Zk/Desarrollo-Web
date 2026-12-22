<?php
    /*

     * Recuperamos los datos enviados por POST.

     * Así, si PHP vuelve a cargar la página por un error,

     * los campos quedan cargados.

     *

     * Las contraseñas NO se recuperan.

     */
    $tipo_usuario = isset($_POST['tipo_usuario']) ? htmlspecialchars($_POST['tipo_usuario']) : 'persona';
    $correo = isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '';
    $cuit_cuil_ingresado = isset($_POST['cuit_cuil']) ? htmlspecialchars($_POST['cuit_cuil']) : '';
    $telefono = isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : '';
    $nombre = isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '';
    $apellido = isset($_POST['apellido']) ? htmlspecialchars($_POST['apellido']) : '';
    $razon_social = isset($_POST['razon_social']) ? htmlspecialchars($_POST['razon_social']) : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outlet Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <!-- 
      CONTENEDOR PRINCIPAL:
      - Cambié `vh-100` por `min-vh-100`: Si en un celular la pantalla es muy bajita, vh-100 cortaba el formulario. min-vh-100 permite que la pantalla crezca si hay que hacer scroll hacia abajo.
      - Agregué `py-4`: Da un espaciado (padding) arriba y abajo para que la tarjeta no choque contra el techo del celular al scrollear.
    -->
    <div class="d-flex justify-content-center align-items-center bg-light min-vh-100 py-4">
        
        <!-- 
          TARJETA DEL FORMULARIO:
          - Cambié `p-5` por `p-4 p-md-5`: En celulares usa p-4 (padding un poco más chico para ganar espacio horizontal para los inputs). En pantallas medianas y grandes (md) vuelve a usar p-5 para que se vea espacioso.
          - Agregué `mx-3`: Asegura que siempre haya un margen a la izquierda y derecha en el celular, evitando que la tarjeta blanca se pegue a los bordes físicos del teléfono.
          - El `rounded-4` lo mantuvimos porque esos bordes redondeados le dan el toque moderno a la interfaz.
        -->
        <div class="card d-flex flex-column justify-content-center align-items-center p-4 p-md-5 gap-3 border-0 shadow-lg rounded-4 bg-white w-100 mx-3" style="max-width: 900px;">
            
            <div class="d-flex flex-column justify-content-center align-items-center w-100">
                <!-- 
                  LOGO:
                  - Agregué `mb-3` (margin-bottom) para separarlo un poco del título.
                  - Agregué `style="min-width: 80px;"`: Previene que el logo se haga microscópico en pantallas demasiado angostas.
                -->
                <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" class="img-fluid w-25 mb-3" alt="logo" style="min-width: 80px;">
                <div class="text-center pb-3">
                    <h4 class="fw-bold text-dark">Registrar un Usuario</h4>
                    <span class="fs-6 text-secondary">Ingrese sus Datos</span>
                </div>

                <select class="form-select text-primary fw-bold" id="tipo_usuario">
                    <option value="persona" <?= $tipo_usuario === 'persona' ? 'selected' : '' ?>>USUARIO</option>
                    <option value="empresa" <?= $tipo_usuario === 'empresa' ? 'selected' : '' ?>>EMPRESA</option>
                </select>
            </div>

            <div id="error-container" class="alert alert-danger w-100 text-center <?php echo empty($errores) ? 'd-none' : ''; ?>" role="alert">
                <ul id="error-list" class="mb-0 list-unstyled">
                    <?php if (!empty($errores)): ?>
                        <?php foreach ($errores as $err): ?>
                            <li><?php echo $err; ?></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>

            <?php if (!empty($mensajes)): ?>
                <div class="alert alert-success w-100 text-center" role="alert">
                    <ul class="mb-0 list-unstyled">
                        <?php foreach ($mensajes as $msg): ?>
                            <li><?php echo htmlspecialchars($msg); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="registro-form" class="w-100" action="<?php echo BASE_URL; ?>Registro/registrar" method="post">
                <input type="hidden" name="tipo_usuario" id="tipo_usuario_enviado" value="<?= $tipo_usuario ?>">
                <div class="row g-3">

                    <!-- Correo: Se mantiene col-12 porque queremos que ocupe todo el ancho siempre -->
                    <div class="col-12">
                        <div class="form-floating">
                            <input class="form-control" type="email" name="correo" id="correo" placeholder="Correo" value="<?= $correo ?>">
                            <label for="correo">Correo</label>
                        </div>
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
                            <i class="fa-solid fa-circle-check me-1"></i>Correo verificado correctamente
                        </div>
                    </div>

                    <!-- 
                      A PARTIR DE AQUÍ APLICAMOS LA MAGIA RESPONSIVE:
                      - Cambié `col-6` por `col-12 col-md-6`.
                      - `col-12`: En celulares (y pantallas pequeñas), cada campo ocupará una fila entera (el 100% del ancho). Así ya no quedan apretados.
                      - `col-md-6`: A partir de pantallas medianas (md = tablets, notebooks), ocuparán la mitad (50%) poniéndose uno al lado del otro.
                    -->

                    <!-- CUIL / CUIT -->
                    <div class="col-12 col-md-6">
                        <div class="form-floating">
                            <input class="form-control" type="text" name="cuit_cuil" id="cuit_cuil" placeholder="CUIL" value="<?= $cuit_cuil_ingresado ?>" maxlength="11" inputmode="numeric">
                            <label for="cuit_cuil" id="label_cuit_cuil">CUIL:</label>
                        </div>
                    </div>

                    <!-- Teléfono -->
                    <div class="col-12 col-md-6">
                        <div class="form-floating">
                            <input class="form-control" type="text" name="telefono" id="telefono" placeholder="Telefono" value="<?= $telefono ?>" maxlength="13" inputmode="numeric">
                            <label for="telefono">Teléfono</label>
                        </div>
                    </div>

                    <!-- Nombre -->
                    <div class="col-12 col-md-6" id="campo_nombre">
                        <div class="form-floating">
                            <input class="form-control" type="text" name="nombre" id="nombre" placeholder="Nombre" value="<?= $nombre ?>">
                            <label for="nombre">Nombre</label>
                        </div>
                    </div>

                    <!-- Apellido -->
                    <div class="col-12 col-md-6" id="campo_apellido">
                        <div class="form-floating">
                            <input class="form-control" type="text" name="apellido" id="apellido" placeholder="Apellido" value="<?= $apellido ?>">
                            <label for="apellido">Apellido</label>
                        </div>
                    </div>

                    <!-- Razón Social: Se mantiene col-12 porque suele ser un texto largo -->
                    <div class="col-12 d-none" id="campo_razon_social">
                        <div class="form-floating">
                            <input class="form-control" type="text" name="razon_social" id="razon_social" placeholder="Razón Social" value="<?= $razon_social ?>">
                            <label for="razon_social">Razón Social</label>
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div class="col-12 col-md-6">
                        <div class="input-group">
                            <div class="form-floating flex-grow-1">
                                <input class="form-control rounded-start" type="password" name="contrasena" id="contrasena" placeholder="Contraseña Nueva:">
                                <label for="contrasena">Contraseña Nueva:</label>
                            </div>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#contrasena">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Repetir contraseña -->
                    <div class="col-12 col-md-6">
                        <div class="input-group">
                            <div class="form-floating flex-grow-1">
                                <input class="form-control rounded-start" type="password" name="rep-contrasena" id="rep-contrasena" placeholder="Repetir Contraseña">
                                <label for="rep-contrasena">Repetir Contraseña:</label>
                            </div>
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#rep-contrasena">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 mt-2">
                        <div class="alert alert-info bg-info-subtle mb-0 py-2">
                            <ul class="mb-0 small ps-3">
                                <li><strong>CUIL/CUIT y Teléfono:</strong> Deben contener solamente números, sin espacios ni símbolos.</li>
                                <li><strong>Contraseña:</strong> Debe tener al menos 8 caracteres, incluyendo una letra mayúscula, una minúscula, un número y un carácter especial.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 
                      BOTÓN DE REGISTRO:
                      - Agregué `mt-4` (margin-top): Lo separa un poquito más de los campos de contraseña para que respire.
                      - Agregué `py-3` (padding-y): Hace el botón más alto y fácil de tocar con el dedo en un celular.
                      - Agregué `fw-bold`: Pone la letra en negrita.
                      - Agregué `rounded-3`: Suaviza las esquinas del botón acompañando las curvas de la tarjeta principal.
                    -->
                    <div class="col-12 mt-4">
                        <input class="btn btn-primary w-100 py-3 fw-bold rounded-3" type="submit" name="enviar" value="Registrar">
                    </div>

                </div>
            </form>

            <!-- 
              ENLACES INFERIORES:
              - Agregué `mt-2`: Da una pequeña separación con el botón principal.
              - Agregué `fw-semibold`: Hace la fuente un poquito más gruesa para que los enlaces se lean más fácilmente.
            -->
            <div class="d-flex justify-content-between align-items-center gap-2 w-100 mt-2">
                <a class="small text-decoration-none text-primary fw-semibold" href="<?php echo BASE_URL; ?>Recuperacion/index">Recuperar Contraseña</a>
                <a class="small text-decoration-none text-primary fw-semibold" href="<?php echo BASE_URL; ?>Login/index">Iniciar Sesión</a>
            </div>
            
        </div>
    </div>

<!-- El script se mantiene igual -->
<script>
    const tipoUsuario = document.getElementById('tipo_usuario');
    const tipoUsuarioEnviado = document.getElementById('tipo_usuario_enviado');

    function cambiarTipoUsuario() {
        // Actualizamos el campo hidden para que PHP reciba
        // el tipo de usuario seleccionado
        tipoUsuarioEnviado.value = tipoUsuario.value;

        // Si es EMPRESA
        if (tipoUsuario.value === 'empresa') {
            // Ocultamos Nombre y Apellido
            document.getElementById('campo_nombre').classList.add('d-none');
            document.getElementById('campo_apellido').classList.add('d-none');

            // Limpiamos Nombre y Apellido
            document.getElementById('nombre').value = '';
            document.getElementById('apellido').value = '';

            // Mostramos Razón Social
            document.getElementById('campo_razon_social').classList.remove('d-none');

            // Cambiamos CUIL por CUIT
            document.getElementById('label_cuit_cuil').textContent = 'CUIT:';


        } else {
            // Mostramos Nombre y Apellido
            document.getElementById('campo_nombre').classList.remove('d-none');
            document.getElementById('campo_apellido').classList.remove('d-none');

            // Ocultamos Razón Social
            document.getElementById('campo_razon_social').classList.add('d-none');

            // Limpiamos Razón Social
            document.getElementById('razon_social').value = '';

            // Cambiamos CUIT por CUIL
            document.getElementById('label_cuit_cuil').textContent = 'CUIL:';

        }
    }

    // Cuando el usuario cambia el selector
    tipoUsuario.addEventListener('change', cambiarTipoUsuario);

    // Cuando PHP termina de cargar la página
    cambiarTipoUsuario();
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        // Toggle password visibility
        $('.toggle-password').on('click', function() {
            const target = $($(this).data('target'));
            const icon = $(this).find('i');
            if (target.attr('type') === 'password') {
                target.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                target.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        $('#registro-form').on('submit', function(e) {
            let isValid = true;
            let errors = [];

            // Clean up previous state
            $('#registro-form input').removeClass('is-invalid');
            $('#error-list').empty();
            $('#error-container').addClass('d-none');

            const tipoUser = $('#tipo_usuario').val();
            const correo = $('#correo').val().trim();
            const cuit = $('#cuit_cuil').val().trim();
            const telefono = $('#telefono').val().trim();
            const pass = $('#contrasena').val();
            const repPass = $('#rep-contrasena').val();

            // Email Validation
            if (correo === '') {
                isValid = false;
                $('#correo').addClass('is-invalid');
                errors.push('El campo Correo es requerido.');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
                isValid = false;
                $('#correo').addClass('is-invalid');
                errors.push('El formato de correo no es válido.');
            }

            // CUIL/CUIT Validation
            if (cuit === '') {
                isValid = false;
                $('#cuit_cuil').addClass('is-invalid');
                errors.push('El campo ' + (tipoUser === 'empresa' ? 'CUIT' : 'CUIL') + ' es requerido.');
            } else if (!/^[0-9]+$/.test(cuit)) {
                isValid = false;
                $('#cuit_cuil').addClass('is-invalid');
                errors.push('El ' + (tipoUser === 'empresa' ? 'CUIT' : 'CUIL') + ' no debe contener símbolos ni espacios.');
            } else if (cuit.length !== 11) {
                isValid = false;
                $('#cuit_cuil').addClass('is-invalid');
                errors.push('El ' + (tipoUser === 'empresa' ? 'CUIT' : 'CUIL') + ' debe contener exactamente 11 números.');
            }

            // Conditional Required Fields Validation
            if (tipoUser === 'empresa') {
                const razon = $('#razon_social').val().trim();
                if (razon === '') {
                    isValid = false;
                    $('#razon_social').addClass('is-invalid');
                    errors.push('El campo Razón Social es requerido.');
                } else if (!/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,&-]+$/.test(razon)) {
                    isValid = false;
                    $('#razon_social').addClass('is-invalid');
                    errors.push('La Razón Social contiene caracteres no válidos.');
                }
            } else {
                const nombre = $('#nombre').val().trim();
                const apellido = $('#apellido').val().trim();
                if (nombre === '') {
                    isValid = false;
                    $('#nombre').addClass('is-invalid');
                    errors.push('El campo Nombre es requerido.');
                } else if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/.test(nombre)) {
                    isValid = false;
                    $('#nombre').addClass('is-invalid');
                    errors.push('El Nombre solo debe contener letras y espacios.');
                }
                if (apellido === '') {
                    isValid = false;
                    $('#apellido').addClass('is-invalid');
                    errors.push('El campo Apellido es requerido.');
                } else if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/.test(apellido)) {
                    isValid = false;
                    $('#apellido').addClass('is-invalid');
                    errors.push('El Apellido solo debe contener letras y espacios.');
                }
            }

            // Telefono validation (optional, numeric, up to 13 digits — same criterion as backend, perfil and lista_usuarios)
            if (telefono !== '' && !/^[0-9]{1,13}$/.test(telefono)) {
                isValid = false;
                $('#telefono').addClass('is-invalid');
                errors.push('El Teléfono debe contener solo números, sin espacios ni símbolos (hasta 13 dígitos).');
            }

            // Password Validation
            if (pass === '') {
                isValid = false;
                $('#contrasena').addClass('is-invalid');
                errors.push('El campo Contraseña es requerido.');
            } else if (!/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/.test(pass)) {
                isValid = false;
                $('#contrasena').addClass('is-invalid');
                errors.push('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.');
            }

            if (repPass === '') {
                isValid = false;
                $('#rep-contrasena').addClass('is-invalid');
                errors.push('Debes repetir la contraseña.');
            } else if (pass !== repPass) {
                isValid = false;
                $('#rep-contrasena').addClass('is-invalid');
                errors.push('Las contraseñas no coinciden.');
            }

            if (!isValid) {
                e.preventDefault();
                errors.forEach(function(error) {
                    $('#error-list').append('<li>' + error + '</li>');
                });
                $('#error-container').removeClass('d-none');

                // Scroll to top to show errors
                window.scrollTo(0, 0);
                return;
            }

            // Validación de verificación de correo electrónico
            if (!window.VerificadorCorreo.correoVerificado) {
                e.preventDefault();

                var formActual = obtenerSnapshotFormulario();
                var formularioModificado = (datosFormularioAlSolicitar !== null && formActual !== datosFormularioAlSolicitar);

                // Si hay un código activo, para el mismo correo y NO hubo modificaciones en el formulario, reabrimos el modal
                if (window.VerificadorCorreo.codigoActivo && window.VerificadorCorreo.correoObjetivo === correo && !formularioModificado) {
                    window.VerificadorCorreo.reabrirModal();
                } else {
                    // Si cambiaron datos o es un nuevo intento, reseteamos el estado anterior
                    window.VerificadorCorreo.cancelarCodigo();

                    var submitBtn = $('#registro-form input[type="submit"]');
                    var textoOriginalBtn = submitBtn.val();
                    submitBtn.prop('disabled', true).val('Enviando código...');

                    window.VerificadorCorreo.solicitarCodigo(correo, function(res) {
                        submitBtn.prop('disabled', false).val(textoOriginalBtn);
                        datosFormularioAlSolicitar = obtenerSnapshotFormulario();
                    }, function(errorMsg) {
                        submitBtn.prop('disabled', false).val(textoOriginalBtn);
                        $('#error-list').append('<li>' + errorMsg + '</li>');
                        $('#error-container').removeClass('d-none');
                        window.scrollTo(0, 0);
                    });
                }
            }
        });

        var datosFormularioAlSolicitar = null;

        function obtenerSnapshotFormulario() {
            return $('#registro-form').serialize();
        }

        // Si el usuario cambia el correo, cancelamos inmediatamente el código pendiente previo
        $('#correo').on('input', function() {
            var nuevoCorreo = $(this).val().trim();
            if (window.VerificadorCorreo.correoObjetivo && nuevoCorreo.toLowerCase() !== window.VerificadorCorreo.correoObjetivo.toLowerCase()) {
                window.VerificadorCorreo.cancelarCodigo();
                datosFormularioAlSolicitar = null;
            }
        });

        // Si el usuario modifica cualquier dato del formulario mientras había un código pendiente
        $('#registro-form').on('input change', 'input, select', function() {
            if (window.VerificadorCorreo.codigoActivo && datosFormularioAlSolicitar !== null) {
                if (obtenerSnapshotFormulario() !== datosFormularioAlSolicitar) {
                    // Si los datos difieren de cuando se solicitó el código, ocultamos la alerta de reabrir código viejo
                    $('#alerta-codigo-activo').addClass('d-none');
                } else if (!window.VerificadorCorreo.correoVerificado) {
                    // Si el usuario revirtió los cambios y dejó exactamente los mismos datos, volvemos a mostrar la alerta
                    $('#alerta-codigo-activo').removeClass('d-none');
                }
            }
        });

        // Inicializar el verificador de correo para registro
        window.VerificadorCorreo.init({
            contexto: 'registro',
            onVerificado: function(correoVerificado) {
                // Al verificarse exitosamente, enviamos el formulario
                $('#registro-form').submit();
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once __DIR__ . '/../../Includes/modal_verificacion_correo.php'; ?>
</body>
</html>