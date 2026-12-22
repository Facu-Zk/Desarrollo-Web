<?php
// Incluimos el header específico de administración
include_once __DIR__ . '/../Includes/header_admin.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Listado de Pedidos (Listas de Clientes)</h2>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body py-2">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2 flex-grow-1">
                    <span class="fw-bold me-2">Filtros:</span>
                    <select id="filtroEstado" class="form-select form-select-sm w-auto">
                        <option value="">Estado (Todos)</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="En Proceso">En Proceso</option>
                        <option value="Finalizada">Finalizada</option>
                        <option value="Rechazada">Rechazada</option>
                    </select>
                </div>
                <div id="controls-container" class="d-flex flex-wrap align-items-center gap-3">
                    <!-- DataTable Buttons and Search will go here -->
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tablaPedidos" class="table table-striped table-hover table-bordered w-100">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="bg-primary text-white">Nº Lista</th>
                            <th class="bg-primary text-white">Cliente</th>
                            <th class="bg-primary text-white">Fecha Solicitud</th>
                            <th class="bg-primary text-white">Total Est.</th>
                            <th class="bg-primary text-white">Estado</th>
                            <th class="bg-primary text-white">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($pedidos)): foreach($pedidos as $pedido):
                            $badgeClass = 'bg-secondary';
                            switch($pedido['nombre_estado']) {
                                case 'Pendiente': $badgeClass = 'bg-warning text-dark'; break;
                                case 'En Proceso': $badgeClass = 'bg-info'; break;
                                case 'Finalizada': $badgeClass = 'bg-success'; break;
                                case 'Rechazada': $badgeClass = 'bg-danger'; break;
                            }
                        ?>
                        <tr>
                            <td>#<?php echo str_pad($pedido['id'], 5, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($pedido['cliente']); ?></td>
                            <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($pedido['fecha_creacion']))); ?></td>
                            <td>$<?php echo number_format($pedido['total_estimado'], 2, ',', '.'); ?></td>
                            <td>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($pedido['nombre_estado']); ?></span>
                            </td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>PedidosAdmin/detalle?id=<?php echo htmlspecialchars($pedido['id']); ?>" class="btn btn-sm btn-info" title="Ver Detalles y Editar Estado"><i class="fa-solid fa-eye text-white"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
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
        var dt = $('#tablaPedidos').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json',
            },
            columnDefs: [
                { orderable: false, targets: [5] }
            ],
            dom: '<"d-none"B><"d-none"f>rt<"d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3"ip>',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa-solid fa-file-excel me-1"></i>Excel',
                    className: 'btn btn-success btn-sm',
                    filename: function() {
                        const date = new Date();
                        const pad = (n) => n.toString().padStart(2, '0');
                        return 'lista_pedidos_' + date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()) + '_' + pad(date.getHours()) + '-' + pad(date.getMinutes()) + '-' + pad(date.getSeconds());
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

        $('#filtroEstado').on('change', function() {
            var val = $.fn.dataTable.util.escapeRegex(this.value);
            dt.column(4).search(val ? '^' + val + '$' : '', true, false).draw();
        });
    });
</script>
</body>
</html>