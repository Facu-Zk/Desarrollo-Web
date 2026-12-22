<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="d-flex justify-content-center align-items-center bg-light vh-100">
        <div class="card d-flex flex-column justify-content-center align-items-center p-5 gap-3 border-0 shadow-lg rounded-4 bg-white w-100" style="max-width: 900px;">
            <div class="d-flex flex-column justify-content-center align-items-center w-100">
                <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" class="img-fluid w-25" alt="logo">
                <div class="text-center mt-2">
                    <h4 class="fw-bold text-dark mb-0">Bienvenido Al Panel de Staff</h4>
                    <span class="fs-6 text-secondary">Ingresá tus Credenciales Para Acceder al Sistema</span>
                </div>
            </div>
            <div id="error-container" class="alert alert-danger w-100 text-center <?php echo empty($errores) ? 'd-none' : ''; ?>" role="alert">
                <ul id="error-list" class="mb-0 list-unstyled">
                    <?php if (!empty($errores)): ?>
                        <?php foreach ($errores as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            <form id="admin-login-form" class="d-flex flex-column justify-content-center align-items-center gap-2 w-100" action="<?php echo BASE_URL; ?>AdminLogin/autenticar" method="post">
                <div class="form-floating w-100">
                    <input class="form-control" type="text" name="cuit_cuil" id="cuit_cuil" placeholder="Ej: 20123456789" value="<?php echo isset($cuit_cuil_ingresado) ? htmlspecialchars($cuit_cuil_ingresado) : ''; ?>" maxlength="11" inputmode="numeric">
                    <label for="cuit_cuil">CUIL (Ej: 20123456789):</label>
                </div>
                <div class="input-group w-100">
                    <div class="form-floating flex-grow-1">
                        <input class="form-control rounded-start" type="password" name="contrasena" id="contrasena" placeholder="Contraseña">
                        <label for="contrasena">Contraseña:</label>
                    </div>
                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#contrasena">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
                <div class="w-100">
                    <input class="btn btn-primary w-100 py-2" type="submit" name="enviar" value="Ingresar" id="">
                </div>
            </form>
        </div>
    </div>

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

            $('#admin-login-form').on('submit', function(e) {
                let isValid = true;
                let errors = [];

                const cuil = $('#cuit_cuil').val().trim();
                const pass = $('#contrasena').val();

                $('#admin-login-form input').removeClass('is-invalid');
                $('#error-list').empty();
                $('#error-container').addClass('d-none');

                if (cuil === '') {
                    isValid = false;
                    $('#cuit_cuil').addClass('is-invalid');
                    errors.push('El campo CUIL es requerido.');
                } else if (!/^[0-9]+$/.test(cuil)) {
                    isValid = false;
                    $('#cuit_cuil').addClass('is-invalid');
                    errors.push('El CUIL no debe incluir símbolos ni espacios, solo números.');
                } else if (cuil.length !== 11) {
                    isValid = false;
                    $('#cuit_cuil').addClass('is-invalid');
                    errors.push('El CUIL debe contener exactamente 11 números.');
                }

                if (pass === '') {
                    isValid = false;
                    $('#contrasena').addClass('is-invalid');
                    errors.push('El campo Contraseña es requerido.');
                }

                if (!isValid) {
                    e.preventDefault();
                    errors.forEach(function(error) {
                        $('#error-list').append('<li>' + error + '</li>');
                    });
                    $('#error-container').removeClass('d-none');
                }
            });
        });
    </script>
</body>
</html>
