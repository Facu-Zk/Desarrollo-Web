<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Estilos de DataTables compatibles con Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <style>
        .dataTables_paginate .pagination {
            flex-wrap: wrap;
            gap: 0.25rem;
            margin-bottom: 0;
        }
    </style>
    <title>Outlet Virtual</title>
</head>
<body>

<header>
    <nav class="navbar navbar-expand-xxl navbar-dark bg-primary px-3 px-md-4 py-3 shadow-lg">
        <div class="container-fluid">

            <!-- LOGO Y TÍTULO -->
            <div class="d-flex align-items-center">
                <a class="navbar-brand d-flex align-items-center me-2 me-xl-4" href="<?php echo BASE_URL; ?>StaffAdmin/index">
                    <img
                        src="<?php echo BASE_URL; ?>Img/Sistema/logo.png"
                        alt="Logo"
                        width="50"
                        height="50"
                        class="me-2 me-sm-3 rounded-circle bg-white p-1"
                    >
                    <span class="fs-4 fs-sm-3 fw-bold text-nowrap">
                        Panel de Staff
                    </span>
                </a>

                <?php if (isset($_SESSION['nombre_usuario']) && !empty($_SESSION['nombre_usuario'])): ?>
                <span class="d-none d-xl-inline text-white fs-5 ms-2 border-start border-white ps-3 text-nowrap">
                    Hola, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>
                </span>
                <?php endif; ?>
            </div>

            <!-- BOTÓN HAMBURGUESA -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuNavegacion"
                aria-controls="menuNavegacion"
                aria-expanded="false"
                aria-label="Abrir menú"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- ENLACES DE NAVEGACIÓN -->
            <div
                class="collapse navbar-collapse justify-content-end"
                id="menuNavegacion"
            >
                <div class="navbar-nav d-flex align-items-center gap-2 mt-3 mt-xxl-0">
                    <?php if (isset($_SESSION['nombre_usuario']) && !empty($_SESSION['nombre_usuario'])): ?>
                    <span class="d-xl-none text-white fw-semibold mb-1">
                        Hola, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>
                    </span>
                    <?php endif; ?>

                    <span class="text-white me-xxl-2 fw-bold text-nowrap">
                        <i class="fa-solid fa-user-shield me-1"></i> Rol: <?php echo htmlspecialchars(implode(', ', $_SESSION['roles'] ?? ['Desconocido'])); ?>
                    </span>

                    <!-- USUARIOS -->
                    <a class="nav-link px-2 text-nowrap" href="<?php echo BASE_URL; ?>StaffAdmin/index">
                        <i class="fa-solid fa-users me-1"></i>Usuarios
                    </a>

                    <!-- PRODUCTOS -->
                    <a class="nav-link px-2 text-nowrap" href="<?php echo BASE_URL; ?>ProductosAdmin/index">
                        <i class="fa-solid fa-box me-1"></i>Productos
                    </a>

                    <!-- PEDIDOS -->
                    <a class="nav-link px-2 text-nowrap" href="<?php echo BASE_URL; ?>PedidosAdmin/index">
                        <i class="fa-solid fa-clipboard-list me-1"></i>Pedidos
                    </a>

                    <!-- IR AL OUTLET (CATÁLOGO PÚBLICO) -->
                    <a
                        class="btn btn-warning btn-sm ms-xxl-2 fw-bold text-dark text-nowrap"
                        href="<?php echo BASE_URL; ?>Catalogo/index"
                        title="Ir a la tienda Outlet Virtual"
                    >
                        <i class="fa-solid fa-store me-1"></i>Ir al Outlet
                    </a>

                    <!-- BOTÓN CONTROL INGRESO (SOLO ADMIN) -->
                    <?php
                        require_once __DIR__ . '/../../Models/ConfiguracionModel.php';
                        if (!isset($db_connection_header)) {
                            $db_connection_header = (new Database())->getConnection();
                        }
                        $configModel = new ConfiguracionModel($db_connection_header);
                        $estado_ingreso_abierto = ($configModel->obtenerValor('ingreso_abierto') === '1');

                        $is_admin = isset($_SESSION['roles']) && in_array('Administrador', $_SESSION['roles']);
                    ?>
                    <?php if ($is_admin): ?>
                    <button class="btn btn-sm ms-xxl-2 text-nowrap <?php echo $estado_ingreso_abierto ? 'btn-success' : 'btn-secondary'; ?>" id="btnControlIngreso" title="Habilitar/Deshabilitar Registro y Login">
                        <i class="fa-solid <?php echo $estado_ingreso_abierto ? 'fa-door-open' : 'fa-door-closed'; ?> me-1"></i>
                        <span class="btn-text"><?php echo $estado_ingreso_abierto ? 'Ingreso Abierto' : 'Ingreso Cerrado'; ?></span>
                    </button>
                    <?php endif; ?>

                    <!-- SALIR -->
                    <a
                        class="btn btn-danger btn-sm ms-xxl-2 text-nowrap"
                        href="<?php echo BASE_URL; ?>AdminLogin/logout"
                    >
                        <i class="fa-solid fa-right-from-bracket me-1"></i>Salir del Panel
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnControlIngreso = document.getElementById('btnControlIngreso');
    if (btnControlIngreso) {
        btnControlIngreso.addEventListener('click', function() {
            fetch('<?php echo BASE_URL; ?>ConfigAdmin/toggle_ingreso', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const icon = btnControlIngreso.querySelector('i');
                    const textSpan = btnControlIngreso.querySelector('.btn-text');

                    if (data.nuevo_estado === '1') {
                        btnControlIngreso.classList.remove('btn-secondary');
                        btnControlIngreso.classList.add('btn-success');
                        icon.classList.remove('fa-door-closed');
                        icon.classList.add('fa-door-open');
                        textSpan.textContent = 'Ingreso Abierto';
                    } else {
                        btnControlIngreso.classList.remove('btn-success');
                        btnControlIngreso.classList.add('btn-secondary');
                        icon.classList.remove('fa-door-open');
                        icon.classList.add('fa-door-closed');
                        textSpan.textContent = 'Ingreso Cerrado';
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ocurrió un error al cambiar el estado del ingreso.');
            });
        });
    }
});
</script>