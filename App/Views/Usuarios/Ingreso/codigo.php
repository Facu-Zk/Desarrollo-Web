<?php
$codigo_ingresado = isset($_POST['codigo']) ? $_POST['codigo'] : ['', '', '', '', '', ''];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$tiempo_restante = 15 * 60; // default 15 minutes in seconds
if (isset($_SESSION['fecha_expiracion_codigo'])) {
    $tiempo_restante = max(0, $_SESSION['fecha_expiracion_codigo'] - time());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outlet Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex justify-content-center align-items-center bg-light vh-100">
        <div class="card d-flex flex-column justify-content-center align-items-center p-5 gap-3 border-0 shadow-lg rounded-4 bg-white w-100" style="max-width: 450px;">
            <div class="d-flex flex-column justify-content-center align-items-center w-100">
                <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" class="img-fluid w-50" alt="logo">
                <div class="text-center mt-2">
                    <h4 class="fw-bold text-dark">Recuperación de Cuenta</h4>
                    <span class="fs-6 text-secondary">Ingrese El Código Que Envíamos A Su Correo</span>
                    <div class="mt-2 fw-bold text-danger">
                        Tiempo restante: <span id="temporizador">15:00</span>
                    </div>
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

            <form id="form-codigo" class="d-flex flex-column justify-content-center align-items-center gap-2 w-100" action="<?php echo BASE_URL; ?>Recuperacion/verificarCodigo" method="post" novalidate>
                <div class="d-flex justify-content-center gap-2 mb-4" id="codigo-inputs">
                    <input type="text" name="codigo[]" class="form-control text-center code-input" maxlength="1" inputmode="numeric" style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;" value="<?= htmlspecialchars($codigo_ingresado[0] ?? '') ?>">
                    <input type="text" name="codigo[]" class="form-control text-center code-input" maxlength="1" inputmode="numeric" style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;" value="<?= htmlspecialchars($codigo_ingresado[1] ?? '') ?>">
                    <input type="text" name="codigo[]" class="form-control text-center code-input" maxlength="1" inputmode="numeric" style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;" value="<?= htmlspecialchars($codigo_ingresado[2] ?? '') ?>">
                    <input type="text" name="codigo[]" class="form-control text-center code-input" maxlength="1" inputmode="numeric" style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;" value="<?= htmlspecialchars($codigo_ingresado[3] ?? '') ?>">
                    <input type="text" name="codigo[]" class="form-control text-center code-input" maxlength="1" inputmode="numeric" style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;" value="<?= htmlspecialchars($codigo_ingresado[4] ?? '') ?>">
                    <input type="text" name="codigo[]" class="form-control text-center code-input" maxlength="1" inputmode="numeric" style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;" value="<?= htmlspecialchars($codigo_ingresado[5] ?? '') ?>">
                </div>
                <div class="w-100">
                    <input id="btn-verificar" class="btn btn-primary w-100 py-2" type="submit" name="enviar" value="Verificar Código">
                </div>
            </form>
            <div class="d-flex justify-content-between align-items-center gap-2 w-100 mt-2">
                <a class="small text-decoration-none text-primary-emphasis" href="<?php echo BASE_URL; ?>Login/index">Volver al Login</a>
                <a class="small text-decoration-none text-primary-emphasis" href="<?php echo BASE_URL; ?>Recuperacion/index">Volver a Poner Correo</a>
            </div>
        </div>
    </div>

    <script>
        /* =========================================
           1. Lógica de salto entre inputs (MEJORADA)
           ========================================= */
        const inputs = document.querySelectorAll('.code-input');

        inputs.forEach((input, index) => {
            // 1. Salto automático hacia adelante al escribir
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            // 2. Salto automático hacia atrás al borrar (Backspace)
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace') {
                    if (input.value === '' && index > 0) {
                        inputs[index - 1].focus();
                        inputs[index - 1].value = ''; // Esto vacía la cajita anterior
                    }
                }
            });

            // 3. (EXTRA UX) Seleccionar el texto al hacer clic
            input.addEventListener('focus', () => {
                input.select();
            });
            // 4. Lógica para cuando el usuario pega el código (Ctrl+V) - mismo criterio que recuperacion.php y modal_verificacion_correo.php
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const textoPegado = (e.clipboardData || window.clipboardData).getData('text').trim();
                if (/^[0-9]{6}$/.test(textoPegado)) {
                    inputs.forEach((inp, i) => {
                        inp.value = textoPegado[i] || '';
                    });
                    inputs[5].focus();
                }
            });
        });

        /* =========================================
           2. Lógica del Temporizador (Sincronizado)
           ========================================= */
        const spanTemporizador = document.getElementById('temporizador');
        const btnVerificar = document.getElementById('btn-verificar');
        let tiempoRestante = <?php echo $tiempo_restante; ?>;

        const actualizarTemporizador = () => {
            // Si el tiempo llega a cero
            if (tiempoRestante <= 0) {
                clearInterval(intervalo);
                spanTemporizador.innerHTML = "00:00 (Expirado)";
                spanTemporizador.classList.replace('text-danger', 'text-muted');
                
                // Opcional: Deshabilitar los inputs y el botón para que no puedan enviar
                inputs.forEach(input => input.disabled = true);
                btnVerificar.disabled = true;
                return;
            }

            // Cálculos matemáticos para sacar minutos y segundos
            let minutos = Math.floor(tiempoRestante / 60);
            let segundos = tiempoRestante % 60;

            // Le agregamos un "0" adelante si es menor a 10 (Ej: 09:05)
            minutos = minutos < 10 ? '0' + minutos : minutos;
            segundos = segundos < 10 ? '0' + segundos : segundos;

            // Lo imprimimos en el HTML
            spanTemporizador.innerHTML = `${minutos}:${segundos}`;

            // Restamos 1 segundo
            tiempoRestante--;
        };

        // Ejecutar inmediatamente para evitar el parpadeo de "15:00"
        actualizarTemporizador();

        const intervalo = setInterval(actualizarTemporizador, 1000); // Se ejecuta cada 1000 milisegundos (1 segundo)
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#form-codigo').on('submit', function(e) {
                let isValid = true;
                let errors = [];

                $('#error-list').empty();
                $('#error-container').addClass('d-none');
                $('.code-input').removeClass('is-invalid');

                let codigoCompleto = true;
                $('.code-input').each(function() {
                    if ($(this).val().trim() === '') {
                        codigoCompleto = false;
                        $(this).addClass('is-invalid');
                    }
                });

                if (!codigoCompleto) {
                    isValid = false;
                    errors.push('Debe ingresar los 6 dígitos del código.');
                } else {
                    let todosNumeros = true;
                    $('.code-input').each(function() {
                        if (!/^\d$/.test($(this).val().trim())) {
                            todosNumeros = false;
                            $(this).addClass('is-invalid');
                        }
                    });
                    if (!todosNumeros) {
                        isValid = false;
                        errors.push('El código debe contener solo números.');
                    }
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