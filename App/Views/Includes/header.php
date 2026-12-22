<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Outlet Virtual</title>
</head>
<body>

<header>
    <nav class="navbar navbar-expand-xl navbar-dark bg-primary px-3 px-md-4 py-3 shadow-lg">
        <div class="container-fluid">
            
            <!-- LOGO Y TÍTULO -->
            <div class="d-flex align-items-center">
                <a class="navbar-brand d-flex align-items-center me-2 me-xl-4" href="<?php echo BASE_URL; ?>Catalogo/index">
                    <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" alt="Logo" width="50" height="50" class="me-2 me-sm-3 rounded-circle bg-white p-1">
                    <span class="fs-4 fs-sm-3 fw-bold text-nowrap">Outlet Virtual <span class="d-none d-sm-inline">Revestimientos</span></span>
                </a>

                <?php if (isset($_SESSION['nombre_usuario']) && !empty($_SESSION['nombre_usuario'])): ?>
                <span class="d-none d-xl-inline text-white fs-5 ms-2 border-start border-white ps-3 text-nowrap">
                    Hola, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>
                </span>
                <?php endif; ?>
            </div>

            <!-- BOTÓN HAMBURGUESA -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavegacion" aria-controls="menuNavegacion" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- ENLACES / BOTONES -->
            <div class="collapse navbar-collapse justify-content-end" id="menuNavegacion">
                <div class="navbar-nav d-flex align-items-center gap-2 mt-3 mt-xl-0">
                    <?php if (isset($_SESSION['nombre_usuario']) && !empty($_SESSION['nombre_usuario'])): ?>
                    <span class="d-xl-none text-white fw-semibold mb-1">
                        Hola, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>
                    </span>
                    <?php endif; ?>

                    <?php 
                        $es_cliente = isset($_SESSION['roles']) && !empty(array_intersect($_SESSION['roles'], ['Persona', 'Empresa']));
                        $es_staff = isset($_SESSION['roles']) && !empty(array_intersect($_SESSION['roles'], ['Administrador', 'Vendedor', 'Secretario']));
                    ?>

                    <a class="nav-link px-2 text-nowrap" href="<?php echo BASE_URL; ?>Catalogo/index">
                        <i class="fa-solid fa-box me-1"></i>Productos
                    </a>
                    <a class="nav-link px-2 text-nowrap" href="<?php echo BASE_URL; ?>Lista/index">
                        <i class="fa-solid fa-list me-1"></i>Lista Actual
                    </a>
                    <a class="nav-link px-2 text-nowrap" href="<?php echo BASE_URL; ?>Historial/index">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i>Historial
                    </a>

                    <?php if ($es_cliente): ?>
                    <a class="nav-link px-2 text-nowrap" href="<?php echo BASE_URL; ?>Panel/perfil">
                        <i class="fa-solid fa-user me-1"></i>Perfil
                    </a>
                    <?php endif; ?>
                    
                    <?php if ($es_staff): ?>
                    <a class="btn btn-warning btn-sm ms-xl-2 fw-bold text-dark text-nowrap" href="<?php echo BASE_URL; ?>StaffAdmin/index">
                        <i class="fa-solid fa-user-shield me-1"></i>Panel Staff
                    </a>
                    <?php endif; ?>

                    <a class="btn btn-danger btn-sm ms-xl-2 text-nowrap" href="<?php echo BASE_URL; ?>Login/logout">
                        <i class="fa-solid fa-right-from-bracket me-1"></i>Cerrar sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>