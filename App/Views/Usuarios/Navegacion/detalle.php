<?php include __DIR__ . "/../../Includes/header.php"; ?>

<div class="container my-5 min-vh-100">
    <div class="mb-4">
        <a href="<?php echo BASE_URL; ?>Historial/index" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Historial
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold"><?php echo date("d/m/Y H:i:s", strtotime($lista["fecha_creacion"])); ?></h4>
            <span class="badge <?php
                echo $lista["id_estado_lista"] == 1 ? "bg-warning text-dark" :
                    ($lista["id_estado_lista"] == 2 ? "bg-info" :
                    ($lista["id_estado_lista"] == 3 ? "bg-success" : "bg-danger"));
            ?> fs-6">
                <?php echo htmlspecialchars($lista["nombre_estado"]); ?>
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Producto</th>
                            <th class="text-center">Precio al Momento</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-end pe-4">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($detalles as $detalle):
                            $subtotal = $detalle["precio_al_momento"] * $detalle["cantidad"];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <?php if (!empty($detalle["url_imagen_producto"])): ?>
                                            <img src="<?php echo BASE_URL . htmlspecialchars($detalle["url_imagen_producto"]); ?>" alt="Img" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex justify-content-center align-items-center me-3" style="width: 50px; height: 50px;">
                                                <i class="fa-solid fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <h6 class="mb-0 fw-bold">
                                                <a href="<?php echo BASE_URL; ?>Catalogo/detalle?id=<?php echo htmlspecialchars($detalle['id_producto']); ?>" class="text-decoration-none text-dark transition-hover">
                                                    <?php echo htmlspecialchars($detalle["nombre_producto"]); ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted">Cód: <?php echo htmlspecialchars($detalle["codigo_local"]); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center text-secondary">
                                    <?php $unidadDetalle = !empty($detalle['simbolo_unidad']) ? $detalle['simbolo_unidad'] : (!empty($detalle['nombre_unidad']) ? $detalle['nombre_unidad'] : 'un'); ?>
                                    <?php if (isset($detalle['en_oferta']) && $detalle['en_oferta'] == 1 && isset($detalle['precio_oferta']) && $detalle['precio_al_momento'] == $detalle['precio_oferta']): ?>
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="text-muted text-decoration-line-through small">$<?php echo number_format($detalle['precio_original'], 2, ',', '.'); ?> / <?php echo htmlspecialchars($unidadDetalle); ?></span>
                                            <span class="fw-bold text-success">$<?php echo number_format($detalle['precio_al_momento'], 2, ',', '.'); ?> / <?php echo htmlspecialchars($unidadDetalle); ?></span>
                                        </div>
                                    <?php else: ?>
                                        $<?php echo number_format($detalle["precio_al_momento"], 2, ",", "."); ?> / <?php echo htmlspecialchars($unidadDetalle); ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-semibold">
                                    <?php echo htmlspecialchars($detalle["cantidad"]); ?> <?php echo htmlspecialchars($unidadDetalle); ?>
                                </td>
                                <td class="text-end pe-4 fw-bold text-dark">
                                    $<?php echo number_format($subtotal, 2, ",", "."); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-light">
                        <tr>
                            <td colspan="3" class="text-end pe-4 py-3 fs-5 text-muted">Total de la Lista:</td>
                            <td class="text-end pe-4 py-3 fs-5 fw-bold text-primary">$<?php echo number_format($total, 2, ",", "."); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <?php if ($lista["id_estado_lista"] == 1): ?>
    <div class="text-center">
        <a href="<?php echo BASE_URL; ?>Historial/reabrir?id=<?php echo htmlspecialchars($lista["id"]); ?>" class="btn btn-outline-success btn-lg px-5">
            <i class="fa-solid fa-rotate-left me-2"></i>Reabrir Lista
        </a>
        <p class="text-muted small mt-2">Reabrir la lista cargará estos productos a tu Lista Actual.</p>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . "/../../Includes/footer.php"; ?>
