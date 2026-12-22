<?php
// Incluimos el header específico de administración
include_once __DIR__ . '/../Includes/header_admin.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Listado de Clientes / Usuarios</h2>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($errores as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-body py-2">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                    <span class="fw-bold me-2">Filtros:</span>
                    <select id="filtroRol" class="form-select form-select-sm w-auto">
                        <option value="">Rol (Todos)</option>
                        <option value="Administrador">Administrador</option>
                        <option value="Secretario">Secretario</option>
                        <option value="Vendedor">Vendedor</option>
                        <option value="Persona">Persona</option>
                        <option value="Empresa">Empresa</option>
                    </select>

                    <select id="filtroEstado" class="form-select form-select-sm w-auto">
                        <option value="">Estado (Todos)</option>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
                <div id="controls-container" class="d-flex flex-wrap align-items-center gap-3">
                    <!-- DataTable Buttons and Search will go here -->
                </div>
                <?php if (in_array('Administrador', $_SESSION['roles'])): ?>
                <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalUsuarioCrear()">
                    <i class="fa-solid fa-user-plus me-1"></i>Nuevo Usuario
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tablaUsuarios" class="table table-striped table-hover table-bordered w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white text-nowrap">ID</th>
                            <th class="bg-primary text-white text-nowrap">Rol</th>
                            <th class="bg-primary text-white text-nowrap">CUIT / CUIL</th>
                            <th class="bg-primary text-white text-nowrap">Razón Social / Nombre</th>
                            <th class="bg-primary text-white text-nowrap">Email</th>
                            <th class="bg-primary text-white text-nowrap">Teléfono</th>
                            <th class="bg-primary text-white text-nowrap">Estado</th>
                            <th class="bg-primary text-white text-nowrap">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($usuarios) && is_array($usuarios)): ?>
                            <?php foreach ($usuarios as $u): ?>
                                <tr>
                                    <td><?php echo $u['id']; ?></td>
                                    <td>
                                        <?php if ($u['nombre_rol'] === 'Empresa'): ?>
                                            <span class="badge bg-info text-dark">Empresa</span>
                                        <?php elseif ($u['nombre_rol'] === 'Persona'): ?>
                                            <span class="badge bg-primary">Persona</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($u['nombre_rol']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($u['cuil_cuit']); ?></td>
                                    <td>
                                        <?php
                                            if (!empty($u['razon_social'])) {
                                                echo htmlspecialchars($u['razon_social']);
                                            } else {
                                                echo htmlspecialchars($u['nombre'] . ' ' . $u['apellido']);
                                            }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($u['correo_electronico']); ?></td>
                                    <td><?php echo htmlspecialchars($u['telefono']); ?></td>
                                    <td>
                                        <?php if ($u['id_estado'] == 1 || $u['nombre_estado'] === 'Activo'): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $isAdmin = in_array('Administrador', $_SESSION['roles']);
                                            $isSelf = ((int)$u['id'] === (int)$_SESSION['usuario_id']);
                                            $isSuperAdmin = ((int)$u['id'] === 1);

                                            // Vendedores y Secretarios solo pueden editar sus propios datos
                                            // Los Administradores secundarios (ID != 1) no pueden editar ningún dato del Admin Principal (ID 1)
                                            $canEdit = $isSuperAdmin ? $isSelf : ($isAdmin || $isSelf);

                                            // Solo Admins pueden eliminar (baja/reactivar)
                                            // Admins no pueden eliminar a SuperAdmin (ID 1)
                                            // Admins no pueden eliminarse a sí mismos
                                            $canDelete = $isAdmin && !$isSuperAdmin && !$isSelf;
                                        ?>
                                        <?php if ($canEdit): ?>
                                        <button class="btn btn-sm btn-primary" onclick='abrirModalUsuarioEditar(<?php echo htmlspecialchars(json_encode($u), ENT_QUOTES, 'UTF-8'); ?>)' title="Editar"><i class="fa-solid fa-pen"></i></button>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <?php if ($u['id_estado'] == 1 || $u['nombre_estado'] === 'Activo'): ?>
                                                <form action="<?php echo BASE_URL; ?>StaffAdmin/procesar" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de dar de baja este usuario?');">
                                                    <input type="hidden" name="action" value="baja">
                                                    <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Dar de baja"><i class="fa-solid fa-trash"></i></button>
                                                </form>
                                            <?php else: ?>
                                                <form action="<?php echo BASE_URL; ?>StaffAdmin/procesar" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de reactivar este usuario?');">
                                                    <input type="hidden" name="action" value="reactivar">
                                                    <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-success" title="Reactivar"><i class="fa-solid fa-rotate-left"></i></button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-labelledby="modalUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?php echo BASE_URL; ?>StaffAdmin/procesar" method="POST" id="formUsuario">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalUsuarioLabel">Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div id="modal-usuario-error" class="alert alert-danger d-none" role="alert">
                        <ul id="modal-usuario-error-list" class="mb-0"></ul>
                    </div>

                    <input type="hidden" name="action" id="usuario_action" value="crear">
                    <input type="hidden" name="id" id="usuario_id" value="">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="usuario_rol" class="form-label">Tipo de Usuario / Rol</label>
                            <select class="form-select" id="usuario_rol" name="rol" onchange="cambiarTipoUsuarioModal()">
                                <option value="Persona">Persona</option>
                                <option value="Empresa">Empresa</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Vendedor">Vendedor</option>
                                <option value="Secretario">Secretario</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="usuario_cuit" class="form-label" id="label_modal_cuit_cuil">CUIL</label>
                            <input type="text" class="form-control" id="usuario_cuit" name="cuit_cuil" maxlength="11" inputmode="numeric" placeholder="Ej: 20123456789 (solo números)">
                        </div>

                        <div class="col-md-6">
                            <label for="usuario_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="usuario_email" name="email" placeholder="Ej: correo@ejemplo.com">
                        </div>

                        <div class="col-md-6">
                            <label for="usuario_telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="usuario_telefono" name="telefono" maxlength="13" inputmode="numeric" placeholder="Ej: 1123456789">
                        </div>

                        <div class="col-12 mt-2">
                            <div class="alert alert-info mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>El CUIL/CUIT y el Teléfono deben ingresarse sin puntos, espacios ni símbolos (solo números).
                            </div>
                        </div>

                        <div class="col-md-6" id="campo_modal_nombre">
                            <label for="usuario_nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="usuario_nombre" name="nombre" placeholder="Ej: Juan">
                        </div>

                        <div class="col-md-6" id="campo_modal_apellido">
                            <label for="usuario_apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="usuario_apellido" name="apellido" placeholder="Ej: Pérez">
                        </div>

                        <div class="col-12 d-none" id="campo_modal_razon_social">
                            <label for="usuario_razon_social" class="form-label">Razón Social</label>
                            <input type="text" class="form-control" id="usuario_razon_social" name="razon_social" placeholder="Ej: Mi Empresa S.A.">
                        </div>

                        <!-- Mensaje al crear -->
                        <div class="col-12" id="mensaje_password_default">
                            <div class="alert alert-info mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>La contraseña por defecto para el nuevo usuario será <strong>123456</strong>, la cual podrá ser cambiada luego por el mismo usuario.
                            </div>
                        </div>

                        <!-- Campos de contraseña al editar -->
                        <div class="col-12 d-none" id="campos_password_editar">
                            <hr class="my-2">
                            <h6 class="mb-3">Cambiar Contraseña (Opcional)</h6>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label for="admin_password" class="form-label">Tu Contraseña Actual (para autorizar el cambio)</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="admin_password" name="admin_password" placeholder="Su contraseña actual">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" aria-label="Mostrar contraseña" data-target="#admin_password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="nueva_password" name="nueva_password" placeholder="Nueva contraseña">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" aria-label="Mostrar contraseña" data-target="#nueva_password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="repetir_password" class="form-label">Repetir Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="repetir_password" name="repetir_password" placeholder="Repetir nueva contraseña">
                                        <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" aria-label="Mostrar contraseña" data-target="#repetir_password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        var dt = $('#tablaUsuarios').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json',
            },
            dom: '<"d-none"B><"d-none"f>rt<"d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3"ip>',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa-solid fa-file-excel me-1"></i>Excel',
                    className: 'btn btn-success btn-sm',
                    filename: function() {
                        const date = new Date();
                        const pad = (n) => n.toString().padStart(2, '0');
                        return 'lista_usuarios_' + date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()) + '_' + pad(date.getHours()) + '-' + pad(date.getMinutes()) + '-' + pad(date.getSeconds());
                    },
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fa-solid fa-print me-1"></i>Imprimir',
                    className: 'btn btn-secondary btn-sm',
                    exportOptions: {
                        columns: ':not(:last-child)'
                    }
                }
            ],
            initComplete: function() {
                var searchContainer = $('<div>').addClass('dataTables_filter_custom d-flex align-items-center');
                var searchInput = $('<input>').attr({
                    type: 'search',
                    class: 'form-control form-control-sm',
                    placeholder: 'Buscar...'
                });
                searchContainer.append(searchInput);

                searchInput.on('keyup', function() {
                    dt.search(this.value).draw();
                });

                var btns = $('.dt-buttons').detach();
                btns.removeClass('btn-group');
                btns.addClass('d-flex flex-wrap gap-2');
                $('#controls-container').append(searchContainer).append(btns);
            }
        });

        $('#filtroRol').on('change', function() {
            var val = $.fn.dataTable.util.escapeRegex(this.value);
            dt.column(1).search(val ? '^' + val + '$' : '', true, false).draw();
        });

        $('#filtroEstado').on('change', function() {
            var val = $.fn.dataTable.util.escapeRegex(this.value);
            dt.column(6).search(val ? '^' + val + '$' : '', true, false).draw();
        });
    });

    function cambiarTipoUsuarioModal() {
        const rol = document.getElementById('usuario_rol').value;
        const campoNombre = document.getElementById('campo_modal_nombre');
        const campoApellido = document.getElementById('campo_modal_apellido');
        const campoRazon = document.getElementById('campo_modal_razon_social');
        const labelCuitCuil = document.getElementById('label_modal_cuit_cuil');

        if (rol === 'Empresa') {
            campoNombre.classList.add('d-none');
            campoApellido.classList.add('d-none');
            campoRazon.classList.remove('d-none');
            labelCuitCuil.textContent = 'CUIT';
        } else {
            campoNombre.classList.remove('d-none');
            campoApellido.classList.remove('d-none');
            campoRazon.classList.add('d-none');
            labelCuitCuil.textContent = 'CUIL';
        }
    }

    let modalUsuarioInstance;
    document.addEventListener("DOMContentLoaded", function() {
        modalUsuarioInstance = new bootstrap.Modal(document.getElementById('modalUsuario'));
    });

    function abrirModalUsuarioCrear() {
        document.getElementById('formUsuario').reset();
        document.getElementById('usuario_action').value = 'crear';
        document.getElementById('usuario_id').value = '';
        document.getElementById('modalUsuarioLabel').innerText = 'Nuevo Usuario';

        document.getElementById('mensaje_password_default').classList.remove('d-none');
        document.getElementById('campos_password_editar').classList.add('d-none');

        const selectRol = document.getElementById('usuario_rol');
        selectRol.disabled = false;
        const sessionUserId = <?php echo isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : 'null'; ?>;

        // Administradores (excepto id 1) no pueden crear otros Administradores
        for (let i = 0; i < selectRol.options.length; i++) {
            if (selectRol.options[i].value === 'Administrador') {
                selectRol.options[i].disabled = (sessionUserId != 1);
            }
        }

        let hiddenRol = document.getElementById('hidden_usuario_rol');
        if (hiddenRol) hiddenRol.disabled = true;

        cambiarTipoUsuarioModal();
        modalUsuarioInstance.show();
    }

    function abrirModalUsuarioEditar(u) {
        const sessionUserId = <?php echo isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 'null'; ?>;
        const isAdmin = <?php echo in_array('Administrador', $_SESSION['roles'] ?? []) ? 'true' : 'false'; ?>;

        // Bloqueo defensivo: nadie salvo el propio Administrador Principal (ID 1) puede editar sus datos
        if (Number(u.id) === 1 && Number(sessionUserId) !== 1) {
            return;
        }

        document.getElementById('formUsuario').reset();
        document.getElementById('usuario_action').value = 'editar';
        document.getElementById('usuario_id').value = u.id;

        let rolVal = u.nombre_rol;

        const selectRol = document.getElementById('usuario_rol');
        for (let i = 0; i < selectRol.options.length; i++) {
            selectRol.options[i].disabled = false;
            if (selectRol.options[i].value === rolVal) {
                selectRol.selectedIndex = i;
            }
        }

        selectRol.disabled = false;

        if (!isAdmin) {
            // Vendedores y Secretarios no pueden editar su rol
            selectRol.disabled = true;
        } else {
            // Es Administrador
            if (u.id == 1) {
                // Nadie puede cambiar el rol del Admin 1
                selectRol.disabled = true;
            } else if (sessionUserId != 1 && (u.id == sessionUserId || rolVal === 'Administrador')) {
                // Admins secundarios no pueden cambiar su propio rol ni degradar a otros Administradores
                selectRol.disabled = true;
            }

            // Admins secundarios no pueden promover a nadie a Administrador
            for (let i = 0; i < selectRol.options.length; i++) {
                if (selectRol.options[i].value === 'Administrador') {
                    if (sessionUserId != 1 && rolVal !== 'Administrador') {
                        selectRol.options[i].disabled = true;
                    } else {
                        selectRol.options[i].disabled = false;
                    }
                }
            }
        }

        // Input hidden de respaldo cuando el select está disabled
        let hiddenRol = document.getElementById('hidden_usuario_rol');
        if (!hiddenRol) {
            hiddenRol = document.createElement('input');
            hiddenRol.type = 'hidden';
            hiddenRol.id = 'hidden_usuario_rol';
            hiddenRol.name = 'rol';
            document.getElementById('formUsuario').appendChild(hiddenRol);
        }

        if (selectRol.disabled) {
            hiddenRol.value = rolVal;
            hiddenRol.disabled = false;
        } else {
            hiddenRol.disabled = true;
        }

        document.getElementById('usuario_cuit').value = u.cuil_cuit || '';
        document.getElementById('usuario_email').value = u.correo_electronico || '';
        document.getElementById('usuario_telefono').value = u.telefono || '';
        document.getElementById('usuario_nombre').value = u.nombre || '';
        document.getElementById('usuario_apellido').value = u.apellido || '';
        document.getElementById('usuario_razon_social').value = u.razon_social || '';

        document.getElementById('modalUsuarioLabel').innerText = 'Editar Usuario';
        document.getElementById('mensaje_password_default').classList.add('d-none');

        // Solo el Administrador Principal (ID 1) puede abrir su propia edición y cambiar su contraseña
        if (Number(u.id) === 1 && Number(sessionUserId) !== 1) {
            document.getElementById('campos_password_editar').classList.add('d-none');
        } else {
            document.getElementById('campos_password_editar').classList.remove('d-none');
        }

        cambiarTipoUsuarioModal();
        modalUsuarioInstance.show();
    }

    // Toggle password visibility (mismo criterio data-target="#id" en todas las vistas)
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const targetSelector = this.getAttribute('data-target');
            const input = document.querySelector(targetSelector);
            const icon = this.querySelector('i');

            if (input && input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else if (input) {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    $(document).ready(function() {
        $('#formUsuario').on('submit', function(e) {
            let isValid = true;
            let errors = [];

            $('#formUsuario input, #formUsuario select').removeClass('is-invalid');
            $('#modal-usuario-error-list').empty();
            $('#modal-usuario-error').addClass('d-none');

            const rol = $('#usuario_rol').val();
            const cuit = $('#usuario_cuit').val().trim();
            const email = $('#usuario_email').val().trim();
            const telefono = $('#usuario_telefono').val().trim();

            if (rol === '') {
                isValid = false;
                $('#usuario_rol').addClass('is-invalid');
                errors.push('Debe seleccionar un Rol.');
            }

            if (cuit === '') {
                isValid = false;
                $('#usuario_cuit').addClass('is-invalid');
                errors.push('El campo CUIL/CUIT es requerido.');
            } else if (!/^[0-9]+$/.test(cuit)) {
                isValid = false;
                $('#usuario_cuit').addClass('is-invalid');
                errors.push('El CUIL/CUIT no debe contener símbolos ni espacios.');
            } else if (cuit.length !== 11) {
                isValid = false;
                $('#usuario_cuit').addClass('is-invalid');
                errors.push('El CUIL/CUIT debe contener exactamente 11 números.');
            }

            if (email === '') {
                isValid = false;
                $('#usuario_email').addClass('is-invalid');
                errors.push('El campo Email es requerido.');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                isValid = false;
                $('#usuario_email').addClass('is-invalid');
                errors.push('El formato de Email no es válido.');
            }

            if (telefono !== '' && !/^[0-9]{1,13}$/.test(telefono)) {
                isValid = false;
                $('#usuario_telefono').addClass('is-invalid');
                errors.push('El Teléfono debe contener solo números (hasta 13 dígitos).');
            }

            if (rol === 'Empresa') {
                const razon = $('#usuario_razon_social').val().trim();
                if (razon === '') {
                    isValid = false;
                    $('#usuario_razon_social').addClass('is-invalid');
                    errors.push('El campo Razón Social es requerido.');
                } else if (!/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,&-]+$/.test(razon)) {
                    isValid = false;
                    $('#usuario_razon_social').addClass('is-invalid');
                    errors.push('La Razón Social contiene caracteres inválidos.');
                }
            } else {
                const nombre = $('#usuario_nombre').val().trim();
                const apellido = $('#usuario_apellido').val().trim();
                const regexNombre = /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/;
                if (nombre === '') {
                    isValid = false;
                    $('#usuario_nombre').addClass('is-invalid');
                    errors.push('El campo Nombre es requerido.');
                } else if (!regexNombre.test(nombre)) {
                    isValid = false;
                    $('#usuario_nombre').addClass('is-invalid');
                    errors.push('El Nombre solo puede contener letras y espacios.');
                }
                if (apellido === '') {
                    isValid = false;
                    $('#usuario_apellido').addClass('is-invalid');
                    errors.push('El campo Apellido es requerido.');
                } else if (!regexNombre.test(apellido)) {
                    isValid = false;
                    $('#usuario_apellido').addClass('is-invalid');
                    errors.push('El Apellido solo puede contener letras y espacios.');
                }
            }

            const isEditing = $('#usuario_action').val() === 'editar';
            if (isEditing) {
                const adminPass = $('#admin_password').val();
                const newPass = $('#nueva_password').val();
                const repPass = $('#repetir_password').val();

                if (newPass !== '' || repPass !== '' || adminPass !== '') {
                    if (adminPass === '') {
                        isValid = false;
                        $('#admin_password').addClass('is-invalid');
                        errors.push('Se requiere tu contraseña actual para autorizar el cambio.');
                    }
                    if (newPass === '') {
                        isValid = false;
                        $('#nueva_password').addClass('is-invalid');
                        errors.push('Debe ingresar la nueva contraseña.');
                    } else if (!/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/.test(newPass)) {
                        isValid = false;
                        $('#nueva_password').addClass('is-invalid');
                        errors.push('La nueva contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.');
                    }

                    if (repPass === '') {
                        isValid = false;
                        $('#repetir_password').addClass('is-invalid');
                        errors.push('Debe repetir la nueva contraseña.');
                    } else if (newPass !== repPass) {
                        isValid = false;
                        $('#nueva_password, #repetir_password').addClass('is-invalid');
                        errors.push('Las contraseñas nuevas no coinciden.');
                    }
                }
            }

            if (!isValid) {
                e.preventDefault();
                errors.forEach(function(error) {
                    $('#modal-usuario-error-list').append('<li>' + error + '</li>');
                });
                $('#modal-usuario-error').removeClass('d-none');
                $('#modalUsuario').animate({ scrollTop: 0 }, 'fast');
            }
        });
    });
</script>