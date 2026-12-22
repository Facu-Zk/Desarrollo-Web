<?php include __DIR__ . "/../../Includes/header.php"; ?>

<div class="container my-5 min-vh-100">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <h2 class="fw-bold mb-0">Mi Lista Actual</h2>
    </div>

    <?php if (isset($_GET["error"]) && $_GET["error"] == 1): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> Ocurrió un error al intentar guardar la lista.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($listaReabiertaVacia)): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> Ninguno de los productos de la lista <strong>#<?php echo str_pad($listaReabiertaVacia, 5, '0', STR_PAD_LEFT); ?></strong> tiene stock disponible actualmente. Tu lista original permanece sin cambios en el historial.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($avisoListaYaTomada)): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-info me-2"></i> La lista <strong>#<?php echo str_pad($avisoListaYaTomada, 5, '0', STR_PAD_LEFT); ?></strong> ya dejó de estar pendiente y está siendo gestionada. Si confirmás este envío, se generará una nueva lista.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($omitidosReapertura)): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> Se omitieron <strong><?php echo (int)$omitidosReapertura; ?></strong> producto(s) sin stock al cargar la lista. Tu lista original no se modificará hasta que guardes los cambios.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($idListaReabierta)): ?>
        <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2" role="alert">
            <div>
                <i class="fa-solid fa-pen-to-square me-2"></i>
                Estás editando la lista <strong>#<?php echo str_pad($idListaReabierta, 5, '0', STR_PAD_LEFT); ?></strong>. La lista original se mantiene intacta en tu historial hasta que confirmes el guardado.
            </div>
            <form action="<?php echo BASE_URL; ?>Lista/cancelarEdicion" method="POST" class="m-0">
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-xmark me-1"></i>Cancelar edición
                </button>
            </form>
        </div>
    <?php endif; ?>

    <?php if (empty($productosEnCarrito)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-cart-arrow-down text-muted mb-3" style="font-size: 5rem;"></i>
            <h4 class="text-muted">La lista está vacía</h4>
            <p class="text-secondary mb-4">¡Explora nuestro catálogo y agrega productos!</p>
            <a href="<?php echo BASE_URL; ?>Catalogo/index" class="btn btn-primary btn-lg">Ir al Catálogo</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Producto</th>
                                        <th class="text-center">Precio</th>
                                        <th class="text-center" style="width: 150px;">Cantidad</th>
                                        <th class="text-center">Subtotal</th>
                                        <th class="text-end pe-4">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($productosEnCarrito as $item): ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($item["url_imagen_producto"])): ?>
                                                        <img src="<?php echo BASE_URL . htmlspecialchars($item["url_imagen_producto"]); ?>" alt="Img" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="bg-light rounded d-flex justify-content-center align-items-center me-3" style="width: 60px; height: 60px;">
                                                            <i class="fa-solid fa-image text-muted fs-4"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <h6 class="mb-0 fw-bold">
                                                            <a href="<?php echo BASE_URL; ?>Catalogo/detalle?id=<?php echo htmlspecialchars($item['id']); ?>" class="text-decoration-none text-dark transition-hover">
                                                                <?php echo htmlspecialchars($item["nombre_producto"]); ?>
                                                            </a>
                                                        </h6>
                                                        <small class="text-muted">Cód: <?php echo htmlspecialchars($item["codigo_local"]); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <?php $unidadItem = !empty($item['simbolo_unidad']) ? $item['simbolo_unidad'] : (!empty($item['nombre_unidad']) ? $item['nombre_unidad'] : 'un'); ?>
                                                <?php if ($item['en_oferta'] == 1 && $item['precio_usado'] == $item['precio_oferta']): ?>
                                                    <div class="d-flex flex-column align-items-center">
                                                        <span class="text-muted text-decoration-line-through small">$<?php echo number_format($item['precio'], 2, ',', '.'); ?> / <?php echo htmlspecialchars($unidadItem); ?></span>
                                                        <span class="fw-bold text-success">$<?php echo number_format($item['precio_usado'], 2, ',', '.'); ?> / <?php echo htmlspecialchars($unidadItem); ?></span>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="fw-semibold text-primary">$<?php echo number_format($item["precio_usado"], 2, ",", "."); ?> / <?php echo htmlspecialchars($unidadItem); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <form action="<?php echo BASE_URL; ?>Lista/actualizar" method="POST" class="d-flex align-items-center justify-content-center">
                                                    <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($item["id"]); ?>">
                                                    <input type="number" name="cantidad" class="form-control form-control-sm text-center me-2" value="<?php echo htmlspecialchars($item["cantidad_carrito"]); ?>" min="1" max="100" style="width: 70px;" onchange="var v = parseInt(this.value, 10); if (isNaN(v) || v < 1) { v = 1; } else if (v > 100) { v = 100; } this.value = v; this.form.submit();">
                                                    <span class="text-muted small"><?php echo htmlspecialchars($unidadItem); ?></span>
                                                </form>
                                            </td>
                                            <td class="text-center fw-bold text-dark">
                                                $<?php echo number_format($item["subtotal"], 2, ",", "."); ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="<?php echo BASE_URL; ?>Lista/eliminar?id=<?php echo htmlspecialchars($item["id"]); ?>" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 bg-light">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2">Resumen de la Lista</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Productos:</span>
                            <span class="fw-semibold"><?php echo array_sum(array_column($productosEnCarrito, "cantidad_carrito")); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fs-5 fw-bold text-dark">Total Estimado:</span>
                            <span class="fs-5 fw-bold text-primary">$<?php echo number_format($total, 2, ",", "."); ?></span>
                        </div>
                        <p class="text-muted small mb-4">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            El precio final puede variar según la disponibilidad y actualizaciones del catálogo al momento de la revisión por parte del vendedor.
                        </p>
                        <a href="<?php echo BASE_URL; ?>Lista/cerrarLista" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                            <i class="fa-solid fa-check me-2"></i><?php echo !empty($idListaReabierta) ? 'Guardar Cambios' : 'Cerrar Lista'; ?>
                        </a>
                        <a href="<?php echo BASE_URL; ?>Catalogo/index" class="btn btn-outline-secondary w-100 mt-2">
                            Seguir Explorando
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . "/../../Includes/footer.php"; ?>
