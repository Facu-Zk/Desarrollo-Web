<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outlet Virtual - Revestimientos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .landing-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?php echo BASE_URL; ?>Img/Sistema/landing_bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body>
    <div class="landing-bg vh-100 d-flex justify-content-center align-items-center">
        <div class="card d-flex flex-column justify-content-center align-items-center p-4 p-md-5 gap-3 border-0 shadow-lg rounded-4 bg-white w-100 mx-3 text-center" style="max-width: 600px;">
            <div class="d-flex flex-column justify-content-center align-items-center w-100">
                <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" class="img-fluid w-25 mb-3" alt="logo" style="min-width: 80px;">
                <h2 class="fw-bold text-primary mb-2">Bienvenido a Outlet Virtual</h2>
                <h5 class="text-dark fw-semibold">Tu mejor opción en revestimientos</h5>

                <p class="text-secondary mt-3 fs-6">
                    Encuentra las mejores oportunidades y ofertas en productos de outlet para tu hogar o empresa.
                    Navega por nuestro catálogo, arma tu lista de productos de interés y nos pondremos en contacto
                    contigo para concretar la venta de forma fácil y segura.
                </p>
            </div>

            <?php if (isset($ingreso_abierto) && !$ingreso_abierto): ?>
                <div class="alert alert-danger w-100 mt-3 mb-0 fw-bold" role="alert">
                    <i class="fa-solid fa-lock me-2"></i> Ingreso Cerrado Temporalmente
                </div>
            <?php endif; ?>

            <div class="d-flex flex-column flex-sm-row gap-3 w-100 mt-3">
                <?php if (isset($ingreso_abierto) && !$ingreso_abierto): ?>
                    <button class="btn btn-secondary w-100 py-3 fw-bold rounded-3" disabled>
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Iniciar Sesión
                    </button>
                    <button class="btn btn-outline-secondary w-100 py-3 fw-bold rounded-3" disabled>
                        <i class="fa-solid fa-user-plus me-2"></i> Registrarse
                    </button>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>Login/index" class="btn btn-primary w-100 py-3 fw-bold rounded-3">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Iniciar Sesión
                    </a>
                    <a href="<?php echo BASE_URL; ?>Registro/index" class="btn btn-outline-primary w-100 py-3 fw-bold rounded-3">
                        <i class="fa-solid fa-user-plus me-2"></i> Registrarse
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </div>
</body>
</html>
