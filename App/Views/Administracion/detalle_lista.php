<?php
// Incluimos el header específico de administración
include_once __DIR__ . '/../Includes/header_admin.php';
?>

<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h2 class="mb-0">Detalle de Lista #<?php echo str_pad($lista['id'], 5, '0', STR_PAD_LEFT); ?></h2>
        <a href="<?php echo BASE_URL; ?>PedidosAdmin/index" class="btn btn-secondary text-nowrap"><i class="fa-solid fa-arrow-left me-2"></i>Volver</a>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['mensaje']); unset($_SESSION['mensaje']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['mensaje_exito'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['mensaje_exito']); unset($_SESSION['mensaje_exito']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php
        $disabled = '';
        $is_admin = in_array('Administrador', $_SESSION['roles']);
        $is_vendedor = in_array('Vendedor', $_SESSION['roles']);
        $id_usuario_actual = $_SESSION['usuario_id'];
        $responsable_actual = !empty($lista['bloqueado_por_id']) ? $lista['bloqueado_por_id'] : $lista['id_vendedor_final'];

        if (!$is_admin && !$is_vendedor) {
            $disabled = 'disabled';
        } else if (!$is_admin) {
            if (($lista['id_estado_lista'] == 2 || $lista['id_estado_lista'] == 3) && !empty($responsable_actual) && $responsable_actual != $id_usuario_actual) {
                $disabled = 'disabled';
            }
        }
    ?>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Información de la Lista</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nº Lista:</strong> #<?php echo str_pad($lista['id'], 5, '0', STR_PAD_LEFT); ?></p>
                    <p><strong>Fecha Solicitud:</strong> <?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($lista['fecha_creacion']))); ?></p>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <strong>Estado:</strong>
                        <form action="<?php echo BASE_URL; ?>PedidosAdmin/actualizar_estado" method="POST" class="d-flex flex-wrap align-items-center gap-2">
                            <input type="hidden" name="id_lista" value="<?php echo htmlspecialchars($lista['id']); ?>">
                            <select name="id_estado_lista" class="form-select form-select-sm w-auto d-inline-block" <?php echo $disabled; ?>>
                                <?php foreach ($estados as $est): ?>
                                    <option value="<?php echo $est['id']; ?>" <?php echo $est['id'] == $lista['id_estado_lista'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($est['nombre_estado']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary" <?php echo $disabled; ?>>Actualizar</button>
                        </form>
                    </div>
                    <?php if (isset($ultimo_modificador) && $ultimo_modificador): ?>
                        <p class="mt-2 mb-0 text-muted small">
                            <i class="fa-solid fa-user-edit me-1"></i>Última modificación por:
                            <strong><?php echo htmlspecialchars(!empty($ultimo_modificador['razon_social']) ? $ultimo_modificador['razon_social'] : ($ultimo_modificador['nombre'] . ' ' . $ultimo_modificador['apellido'])); ?></strong>
                            <?php if (!empty($lista['nombre_estado_anterior'])): ?>
                                (pasó de <strong><?php echo htmlspecialchars($lista['nombre_estado_anterior']); ?></strong> a <strong><?php echo htmlspecialchars($lista['nombre_estado']); ?></strong>)
                            <?php else: ?>
                                (estado: <strong><?php echo htmlspecialchars($lista['nombre_estado']); ?></strong>)
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Cliente Asignado</h5>
                </div>
                <div class="card-body">
                    <?php if ($detalle_usuario['razon_social']): ?>
                        <p><strong>Razón Social:</strong> <?php echo htmlspecialchars($detalle_usuario['razon_social']); ?></p>
                    <?php else: ?>
                        <p><strong>Nombre y Apellido:</strong> <?php echo htmlspecialchars($detalle_usuario['nombre'] . ' ' . $detalle_usuario['apellido']); ?></p>
                    <?php endif; ?>
                    <p><strong>CUIT/CUIL:</strong> <?php echo htmlspecialchars($usuario['cuil_cuit']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($detalle_usuario['correo_electronico']); ?></p>
                    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($detalle_usuario['telefono'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Productos en la Lista</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tablaDetalle" class="table table-striped table-hover table-bordered w-100">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Cód. Local</th>
                            <th>Nombre</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        <?php if (!empty($detalles_lista)): foreach ($detalles_lista as $item):
                            $subtotal = $item['cantidad'] * $item['precio_al_momento'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['codigo_local']); ?></td>
                            <td><?php echo htmlspecialchars($item['nombre_producto']); ?></td>
                            <td><?php echo htmlspecialchars($item['cantidad']); ?><?php if (!empty($item['simbolo_unidad'])): ?> <span class="text-muted small"><?php echo htmlspecialchars($item['simbolo_unidad']); ?></span><?php endif; ?></td>
                            <td>$<?php echo number_format($item['precio_al_momento'], 2, ',', '.'); ?><?php if (!empty($item['simbolo_unidad'])): ?> <span class="text-muted small">/ <?php echo htmlspecialchars($item['simbolo_unidad']); ?></span><?php endif; ?></td>
                            <td>$<?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No hay productos en esta lista</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total:</td>
                            <td class="fw-bold fs-5">$<?php echo number_format($total, 2, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div id="controls-container" class="d-flex justify-content-end gap-3 d-print-none mt-3">
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
    $(document).ready(function () {
        var dt = $('#tablaDetalle').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json',
            },
            paging: false,
            info: false,
            searching: false,
            dom: '<"d-none"B>rt',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa-solid fa-file-excel me-1"></i>Exportar a Excel',
                    className: 'btn btn-success btn-sm',
                    filename: function() {
                        const date = new Date();
                        const pad = (n) => n.toString().padStart(2, '0');
                        const idLista = '<?php echo $lista['id']; ?>';
                        return 'detalle_lista_' + idLista + '_' + date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()) + '_' + pad(date.getHours()) + '-' + pad(date.getMinutes()) + '-' + pad(date.getSeconds());
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fa-solid fa-print me-1"></i>Imprimir',
                    className: 'btn btn-primary btn-sm'
                }
            ],
            initComplete: function() {
                var btns = $('.dt-buttons').detach();
                btns.removeClass('btn-group');
                btns.addClass('d-flex flex-wrap gap-2');
                $('#controls-container').append(btns);
            }
        });
    });
</script>
</body>
</html>