<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outlet Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="d-flex justify-content-center align-items-center bg-light vh-100">
        <div class="card d-flex flex-column justify-content-center align-items-center p-5 gap-3 border-0 shadow-lg rounded-4 bg-white w-100" style="max-width: 450px;">
            <div class="d-flex flex-column justify-content-center align-items-center w-100">
                <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" class="img-fluid w-50" alt="logo">
                <div class="text-center mt-2">
                    <h4 class="fw-bold text-dark">Ingrese Su Nueva Contraseña</h4>
                </div>
            </div>

            <?php if (!empty($errores)): ?>
                <div class="alert alert-danger w-100 text-center" role="alert">
                    <ul class="mb-0 list-unstyled">
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div id="error-container" class="alert alert-danger w-100 text-center d-none" role="alert">
                <ul id="error-list" class="mb-0 list-unstyled"></ul>
            </div>

            <form id="form-nueva-contrasena" class="d-flex flex-column justify-content-center align-items-center gap-2 w-100" action="<?php echo BASE_URL; ?>Recuperacion/guardarNuevaContrasena" method="post" novalidate>
                <div class="w-100 input-group">
                    <div class="form-floating flex-grow-1">
                        <input class="form-control rounded-start" type="password" name="contrasena" id="contrasena" placeholder="Contraseña Nueva:" required>
                        <label class="form-label" for="contrasena">Contraseña Nueva:</label>
                    </div>
                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#contrasena">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
                <div class="w-100 input-group">
                    <div class="form-floating flex-grow-1">
                        <input class="form-control rounded-start" type="password" name="rep-contrasena" id="rep-contrasena" placeholder="Repetir Contraseña" required>
                        <label class="form-label" for="rep-contrasena">Repetir Contraseña:</label>
                    </div>
                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#rep-contrasena">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
                <div class="w-100">
                    <input class="btn btn-primary w-100 py-2" type="submit" name="enviar" value="Guardar y Continuar">
                </div>
            </form>
            <div class="d-flex justify-content-between align-items-center gap-2 w-100 mt-2">
                <a class="small text-decoration-none text-primary-emphasis" href="<?php echo BASE_URL; ?>Login/index">Volver al Login</a>
                <a class="small text-decoration-none text-primary-emphasis" href="<?php echo BASE_URL; ?>Registro/index">Volver al Registro</a>
            </div>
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

            $('#form-nueva-contrasena').on('submit', function(e) {
                let isValid = true;
                let errors = [];

                const contrasena = $('#contrasena').val();
                const repContrasena = $('#rep-contrasena').val();

                $('#contrasena, #rep-contrasena').removeClass('is-invalid');
                $('#error-list').empty();
                $('#error-container').addClass('d-none');

                if (contrasena === '') {
                    isValid = false;
                    $('#contrasena').addClass('is-invalid');
                    errors.push('La contraseña es requerida.');
                } else if (!/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/.test(contrasena)) {
                    isValid = false;
                    $('#contrasena').addClass('is-invalid');
                    errors.push('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.');
                }

                if (repContrasena === '') {
                    isValid = false;
                    $('#rep-contrasena').addClass('is-invalid');
                    errors.push('Debe repetir la contraseña.');
                } else if (contrasena !== repContrasena) {
                    isValid = false;
                    $('#contrasena, #rep-contrasena').addClass('is-invalid');
                    errors.push('Las contraseñas no coinciden.');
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