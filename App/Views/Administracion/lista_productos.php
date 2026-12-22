<?php
// Incluimos el header específico de administración
include_once __DIR__ . '/../Includes/header_admin.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Listado de Productos</h2>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php foreach ($errores as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-body py-2">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                    <span class="fw-bold me-2">Filtros:</span>
                    <select id="filtroCategoria" class="form-select form-select-sm w-auto">
                        <option value="">Categoría (Todas)</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['nombre_categoria']); ?>"><?php echo htmlspecialchars($cat['nombre_categoria']); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select id="filtroOferta" class="form-select form-select-sm w-auto">
                        <option value="">Oferta (Todas)</option>
                        <option value="en_oferta">En Oferta</option>
                        <option value="sin_oferta">Sin Oferta</option>
                    </select>

                    <select id="filtroEstado" class="form-select form-select-sm w-auto">
                        <option value="">Estado (Todos)</option>
                        <option value="En Stock">En Stock</option>
                        <option value="Sin Stock">Sin Stock</option>
                        <option value="Dado de Baja">Dado de Baja</option>
                    </select>
                </div>
                <div id="controls-container" class="d-flex flex-wrap align-items-center gap-3">
                    <!-- DataTable Buttons and Search will go here -->
                </div>
                <?php $puede_editar = in_array('Administrador', $_SESSION['roles']) || in_array('Secretario', $_SESSION['roles']); ?>
                <?php if ($puede_editar): ?>
                <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalCrear()">
                    <i class="fa-solid fa-plus me-1"></i>Nuevo Producto
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tablaProductos" class="table table-striped table-hover table-bordered w-100">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="bg-primary text-white text-nowrap">ID</th>
                            <th class="bg-primary text-white text-nowrap">Cód. Local</th>
                            <th class="bg-primary text-white text-nowrap">Imagen</th>
                            <th class="bg-primary text-white text-nowrap">Nombre</th>
                            <th class="bg-primary text-white text-nowrap">Categoría</th>
                            <th class="bg-primary text-white text-nowrap">Precio</th>
                            <th class="bg-primary text-white text-nowrap">Oferta</th>
                            <th class="bg-primary text-white text-nowrap">Estado</th>
                            <th class="bg-primary text-white text-nowrap">Proveedor</th>
                            <th class="bg-primary text-white text-center text-nowrap">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($productos) && !empty($productos)): ?>
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($producto['id']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['codigo_local']); ?></td>
                                    <td>
                                        <?php if (!empty($producto['url_imagen_producto'])): ?>
                                            <img src="<?php echo BASE_URL . htmlspecialchars($producto['url_imagen_producto']); ?>" alt="Prod" width="50" onerror="this.src='https://via.placeholder.com/50'">
                                        <?php else: ?>
                                            <img src="https://via.placeholder.com/50" alt="Prod" width="50">
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($producto['nombre_producto']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['nombre_categoria']); ?></td>
                                    <td>$<?php echo number_format($producto['precio'], 2, ',', '.'); ?><?php if (!empty($producto['simbolo_unidad'])): ?> <span class="text-muted small">/ <?php echo htmlspecialchars($producto['simbolo_unidad']); ?></span><?php endif; ?></td>
                                    <td>
                                        <?php if ($producto['en_oferta']): ?>
                                            <?php
                                                $porcentaje = 0;
                                                if ($producto['precio'] > 0) {
                                                    $porcentaje = (($producto['precio'] - $producto['precio_oferta']) / $producto['precio']) * 100;
                                                }
                                                $porcentajeFormateado = round($porcentaje);
                                            ?>
                                            <span class="badge bg-warning text-dark"><?php echo $porcentajeFormateado; ?>%</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $badgeClass = 'bg-secondary';
                                        if ($producto['id_estado_producto'] == 1) $badgeClass = 'bg-success'; // En Stock
                                        if ($producto['id_estado_producto'] == 2) $badgeClass = 'bg-warning text-dark'; // Sin Stock
                                        if ($producto['id_estado_producto'] == 3) $badgeClass = 'bg-danger'; // Dado de Baja
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($producto['nombre_estado']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($producto['proveedor'] ?? ''); ?></td>
                                    <td class="text-center">
                                        <?php if ($puede_editar): ?>
                                        <button class="btn btn-sm btn-primary" onclick="abrirModalEditar(this)"
                                                data-id="<?php echo $producto['id']; ?>"
                                                data-codigo="<?php echo htmlspecialchars($producto['codigo_local']); ?>"
                                                data-nombre="<?php echo htmlspecialchars($producto['nombre_producto']); ?>"
                                                data-categoria="<?php echo htmlspecialchars($producto['id_categoria']); ?>"
                                                data-unidad="<?php echo htmlspecialchars($producto['id_unidad_venta'] ?? ''); ?>"
                                                data-precio="<?php echo htmlspecialchars($producto['precio']); ?>"
                                                data-estado="<?php echo htmlspecialchars($producto['id_estado_producto']); ?>"
                                                data-oferta="<?php echo $producto['en_oferta']; ?>"
                                                data-precio-oferta="<?php echo htmlspecialchars($producto['precio_oferta']); ?>"
                                                data-descripcion="<?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?>"
                                                data-detalles="<?php echo htmlspecialchars($producto['detalles_tecnicos'] ?? ''); ?>"
                                                data-proveedor="<?php echo htmlspecialchars($producto['proveedor'] ?? ''); ?>"
                                                data-imagen="<?php echo htmlspecialchars($producto['url_imagen_producto'] ?? ''); ?>"
                                                title="Editar">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>

                                        <?php if ($producto['id_estado_producto'] != 3): ?>
                                            <form action="<?php echo BASE_URL; ?>ProductosAdmin/procesar" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de dar de baja este producto?');">
                                                <input type="hidden" name="action" value="baja">
                                                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" title="Dar de baja"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        <?php else: ?>
                                            <form action="<?php echo BASE_URL; ?>ProductosAdmin/procesar" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de reactivar este producto?');">
                                                <input type="hidden" name="action" value="reactivar">
                                                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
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

<!-- Modal Producto -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-labelledby="modalProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?php echo BASE_URL; ?>ProductosAdmin/procesar" method="POST" id="formProducto" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalProductoLabel">Producto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div id="modal-producto-error" class="alert alert-danger d-none" role="alert">
                        <ul id="modal-producto-error-list" class="mb-0"></ul>
                    </div>

                    <input type="hidden" name="action" id="producto_action" value="crear">
                    <input type="hidden" name="id" id="producto_id" value="">
                    <input type="hidden" name="url_imagen_actual" id="url_imagen_actual" value="">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="producto_codigo_local" class="form-label">Código Local</label>
                            <input type="text" class="form-control" id="producto_codigo_local" name="codigo_local">
                        </div>

                        <div class="col-md-6">
                            <label for="producto_nombre" class="form-label">Nombre del Producto</label>
                            <input type="text" class="form-control" id="producto_nombre" name="nombre_producto">
                        </div>

                        <div class="col-md-6">
                            <label for="producto_categoria" class="form-label">Categoría</label>
                            <select class="form-select" id="producto_categoria" name="id_categoria">
                                <option value="">Seleccione...</option>
                                <?php foreach($categorias as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat['id']); ?>"><?php echo htmlspecialchars($cat['nombre_categoria']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="producto_unidad" class="form-label">Unidad de Venta</label>
                            <select class="form-select" id="producto_unidad" name="id_unidad_venta">
                                <option value="">Seleccione...</option>
                                <?php if (isset($unidades_venta) && !empty($unidades_venta)): ?>
                                    <?php foreach($unidades_venta as $uv): ?>
                                        <option value="<?php echo htmlspecialchars($uv['id']); ?>"><?php echo htmlspecialchars($uv['nombre_unidad'] . ' (' . $uv['simbolo_unidad'] . ')'); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="producto_estado" class="form-label">Estado</label>
                            <select class="form-select" id="producto_estado" name="id_estado_producto">
                                <option value="1">En Stock</option>
                                <option value="2">Sin Stock</option>
                                <option value="3" id="opcion_estado_baja">Dado de Baja</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="producto_precio" class="form-label">Precio Original</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" id="producto_precio" name="precio">
                            </div>
                        </div>

                        <div class="col-md-12" id="contenedor_oferta" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="producto_en_oferta" name="en_oferta" value="1" onchange="togglePrecioOferta()">
                                        <label class="form-check-label" for="producto_en_oferta">En Oferta</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="producto_precio_oferta" class="form-label text-muted" id="label_precio_oferta">Porcentaje Oferta</label>
                                    <div class="input-group">
                                        <input type="number" step="1" min="1" max="99" class="form-control" id="producto_precio_oferta" name="porcentaje_oferta" disabled>
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="producto_descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="producto_descripcion" name="descripcion" rows="2"></textarea>
                        </div>

                        <div class="col-12">
                            <label for="producto_detalles" class="form-label">Detalles Técnicos</label>
                            <textarea class="form-control" id="producto_detalles" name="detalles_tecnicos" rows="2"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="producto_proveedor" class="form-label">Proveedor</label>
                            <input type="text" class="form-control" id="producto_proveedor" name="proveedor">
                        </div>

                        <div class="col-md-6">
                            <label for="producto_imagen" class="form-label">Subir Imagen</label>
                            <input type="file" class="form-control" id="producto_imagen" name="imagen_producto" accept="image/*">
                            <small class="form-text text-muted" id="current_image_text" style="display: none;">Imagen actual cargada.</small>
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
        var dt = $('#tablaProductos').DataTable({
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
                        return 'lista_productos_' + date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()) + '_' + pad(date.getHours()) + '-' + pad(date.getMinutes()) + '-' + pad(date.getSeconds());
                    },
                    exportOptions: {
                        columns: [0, 1, 3, 4, 5, 6, 7, 8]
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fa-solid fa-print me-1"></i>Imprimir',
                    className: 'btn btn-secondary btn-sm',
                    exportOptions: {
                        columns: [0, 1, 3, 4, 5, 6, 7, 8]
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

        $('#filtroCategoria').on('change', function() {
            var val = $.fn.dataTable.util.escapeRegex(this.value);
            dt.column(4).search(val ? '^' + val + '$' : '', true, false).draw();
        });

        $('#filtroOferta').on('change', function() {
            var val = this.value;
            if (val === 'en_oferta') {
                dt.column(6).search('%', false, false).draw();
            } else if (val === 'sin_oferta') {
                dt.column(6).search('^No$', true, false).draw();
            } else {
                dt.column(6).search('', false, false).draw();
            }
        });

        $('#filtroEstado').on('change', function() {
            var val = $.fn.dataTable.util.escapeRegex(this.value);
            dt.column(7).search(val ? '^' + val + '$' : '', true, false).draw();
        });
    });


    function togglePrecioOferta() {
        const checkbox = document.getElementById('producto_en_oferta');
        const inputOferta = document.getElementById('producto_precio_oferta');
        const labelOferta = document.getElementById('label_precio_oferta');

        if (checkbox.checked) {
            inputOferta.disabled = false;
            labelOferta.classList.remove('text-muted');
        } else {
            inputOferta.disabled = true;
            inputOferta.value = '';
            labelOferta.classList.add('text-muted');
            inputOferta.classList.remove('is-invalid');
        }
    }

    let modalProductoInstance;
    document.addEventListener("DOMContentLoaded", function() {
        modalProductoInstance = new bootstrap.Modal(document.getElementById('modalProducto'));
    });

    function abrirModalCrear() {
        document.getElementById('formProducto').reset();
        document.getElementById('producto_action').value = 'crear';
        document.getElementById('producto_id').value = '';
        document.getElementById('url_imagen_actual').value = '';
        document.getElementById('current_image_text').style.display = 'none';
        document.getElementById('modalProductoLabel').innerText = 'Nuevo Producto';
        document.getElementById('producto_categoria').value = '';
        document.getElementById('producto_unidad').value = '';

        // Hide offer section and Baja state for new products
        document.getElementById('contenedor_oferta').style.display = 'none';
        document.getElementById('opcion_estado_baja').disabled = true;
        document.getElementById('opcion_estado_baja').style.display = 'none';
        document.getElementById('producto_estado').value = "1"; // Default En Stock

        togglePrecioOferta(); // Reset offer fields
        modalProductoInstance.show();
    }

    function abrirModalEditar(btn) {
        document.getElementById('formProducto').reset();
        document.getElementById('producto_action').value = 'editar';
        document.getElementById('producto_id').value = btn.getAttribute('data-id');
        document.getElementById('producto_codigo_local').value = btn.getAttribute('data-codigo');
        document.getElementById('producto_nombre').value = btn.getAttribute('data-nombre');
        document.getElementById('producto_categoria').value = btn.getAttribute('data-categoria');
        document.getElementById('producto_unidad').value = btn.getAttribute('data-unidad') || '';
        document.getElementById('producto_estado').value = btn.getAttribute('data-estado');

        let rawPrice = btn.getAttribute('data-precio');
        if (rawPrice) {
            let floatPrice = parseFloat(rawPrice);
            if (!isNaN(floatPrice)) {
                // format correctly to show the thousands dots and comma
                let parts = floatPrice.toFixed(2).split('.');
                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                document.getElementById('producto_precio').value = parts.join(',');
            } else {
                document.getElementById('producto_precio').value = rawPrice;
            }
        } else {
            document.getElementById('producto_precio').value = '';
        }

        document.getElementById('producto_descripcion').value = btn.getAttribute('data-descripcion');
        document.getElementById('producto_detalles').value = btn.getAttribute('data-detalles');
        document.getElementById('producto_proveedor').value = btn.getAttribute('data-proveedor');
        document.getElementById('url_imagen_actual').value = btn.getAttribute('data-imagen');

        if (btn.getAttribute('data-imagen')) {
            document.getElementById('current_image_text').style.display = 'block';
        } else {
            document.getElementById('current_image_text').style.display = 'none';
        }

        // Show offer section for editing
        document.getElementById('contenedor_oferta').style.display = 'block';

        // Allow selection of current state even if it's Baja
        document.getElementById('opcion_estado_baja').disabled = false;
        document.getElementById('opcion_estado_baja').style.display = 'block';

        let enOferta = btn.getAttribute('data-oferta') === '1';
        document.getElementById('producto_en_oferta').checked = enOferta;

        if (enOferta) {
            let precio = parseFloat(btn.getAttribute('data-precio'));
            let precioOferta = parseFloat(btn.getAttribute('data-precio-oferta'));
            let porcentaje = 0;
            if (precio > 0) {
                porcentaje = ((precio - precioOferta) / precio) * 100;
            }
            document.getElementById('producto_precio_oferta').value = Math.round(porcentaje);
        }

        togglePrecioOferta();

        document.getElementById('modalProductoLabel').innerText = 'Editar Producto';
        modalProductoInstance.show();
    }

    $(document).ready(function() {

        // Auto-format precio input
        $('#producto_precio').on('keypress', function(e) {
            if (e.key === '.') {
                e.preventDefault();
                let start = this.selectionStart;
                let end = this.selectionEnd;
                let val = $(this).val();
                $(this).val(val.substring(0, start) + ',' + val.substring(end));
                this.selectionStart = this.selectionEnd = start + 1;
                $(this).trigger('input');
            }
        });

        $('#producto_precio').on('input', function() {
            let val = $(this).val();
            // Remove all dots (thousands separators)
            val = val.replace(/\./g, '');
            // Remove everything except numbers and comma
            val = val.replace(/[^0-9,]/g, '');

            // Allow only one comma
            let commaCount = (val.match(/,/g) || []).length;
            if (commaCount > 1) {
                val = val.substring(0, val.lastIndexOf(','));
            }

            if (val.includes(',')) {
                let parts = val.split(',');
                // Format integer part with thousands separators
                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                // Limit decimal part to 2 digits
                if (parts[1].length > 2) {
                    parts[1] = parts[1].substring(0, 2);
                }
                $(this).val(parts[0] + ',' + parts[1]);
            } else {
                $(this).val(val.replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            }
        });

        // Restringir porcentaje de oferta a enteros únicamente
        $('#producto_precio_oferta').on('keydown', function(e) {
            if (['.', ',', 'e', 'E', '+', '-'].includes(e.key)) {
                e.preventDefault();
            }
        });

        $('#producto_precio_oferta').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        $('#formProducto').on('submit', function(e) {
            let isValid = true;
            let errors = [];

            // Clean up old errors
            $('#formProducto input, #formProducto select').removeClass('is-invalid');
            $('#modal-producto-error-list').empty();
            $('#modal-producto-error').addClass('d-none');

            const codigo = $('#producto_codigo_local').val().trim();
            const nombre = $('#producto_nombre').val().trim();
            const categoria = $('#producto_categoria').val();
            const unidad = $('#producto_unidad').val();
            const estado = $('#producto_estado').val();
            const precioStr = $('#producto_precio').val();
            // Convert back to float for validation
            let precioFloat = 0;
            if (precioStr !== '') {
                precioFloat = parseFloat(precioStr.replace(/\./g, '').replace(',', '.'));
            }

            const ofertaChecked = $('#producto_en_oferta').is(':checked');
            const porcOferta = $('#producto_precio_oferta').val();

            if (codigo === '') {
                isValid = false;
                $('#producto_codigo_local').addClass('is-invalid');
                errors.push('El Código Local es requerido.');
            }
            if (nombre === '') {
                isValid = false;
                $('#producto_nombre').addClass('is-invalid');
                errors.push('El Nombre del Producto es requerido.');
            }
            if (categoria === '') {
                isValid = false;
                $('#producto_categoria').addClass('is-invalid');
                errors.push('Debe seleccionar una Categoría.');
            }
            if (unidad === '') {
                isValid = false;
                $('#producto_unidad').addClass('is-invalid');
                errors.push('Debe seleccionar una Unidad de Venta.');
            }
            if (estado === '') {
                isValid = false;
                $('#producto_estado').addClass('is-invalid');
                errors.push('Debe seleccionar un Estado.');
            }
            if (precioStr === '' || isNaN(precioFloat) || precioFloat <= 0) {
                isValid = false;
                $('#producto_precio').addClass('is-invalid');
                errors.push('El Precio debe ser mayor a 0.');
            }

            if (ofertaChecked) {
                const porcNum = Number(porcOferta);
                if (porcOferta === '' || isNaN(porcNum) || !Number.isInteger(porcNum) || porcNum <= 0 || porcNum >= 100) {
                    isValid = false;
                    $('#producto_precio_oferta').addClass('is-invalid');
                    errors.push('El Porcentaje de Oferta debe ser un número entero mayor a 0 y menor a 100.');
                }
            }

            if (!isValid) {
                e.preventDefault();
                errors.forEach(function(error) {
                    $('#modal-producto-error-list').append('<li>' + error + '</li>');
                });
                $('#modal-producto-error').removeClass('d-none');

                // Scroll to top of modal
                $('#modalProducto').animate({ scrollTop: 0 }, 'fast');
            }
        });
    });

</script>