<?php include __DIR__ . "/../../Includes/header.php"; ?>

<div class="container my-5 min-vh-100">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <h2 class="fw-bold mb-0">Historial de Listas</h2>
        <a href="<?php echo BASE_URL; ?>Lista/index" class="btn btn-primary">
            <i class="fa-solid fa-list me-2"></i>Ver Lista Actual
        </a>
    </div>

    <?php if (empty($listas)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-clock-rotate-left text-muted mb-3" style="font-size: 5rem;"></i>
            <h4 class="text-muted">Aún no tienes listas cerradas</h4>
            <p class="text-secondary mb-4">Crea una lista agregando productos y ciérrala para verla aquí.</p>
            <a href="<?php echo BASE_URL; ?>Catalogo/index" class="btn btn-outline-primary">Explorar Catálogo</a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($listas as $lista): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 transition-hover">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                            <span class="badge <?php
                                echo $lista["id_estado_lista"] == 1 ? "bg-warning text-dark" :
                                    ($lista["id_estado_lista"] == 2 ? "bg-info" :
                                    ($lista["id_estado_lista"] == 3 ? "bg-success" : "bg-danger"));
                            ?> fs-6">
                                <?php echo htmlspecialchars($lista["nombre_estado"]); ?>
                            </span>
                            <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?php echo date("d/m/Y", strtotime($lista["fecha_creacion"])); ?></small>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3"><?php echo date("d/m/Y H:i", strtotime($lista["fecha_creacion"])); ?></h5>
                            <p class="card-text text-secondary mb-4">
                                Lista creada el <?php echo date("d/m/Y", strtotime($lista["fecha_creacion"])); ?> a las <?php echo date("H:i", strtotime($lista["fecha_creacion"])); ?>.
                            </p>

                            <div class="d-flex gap-2">
                                <a href="<?php echo BASE_URL; ?>Historial/detalle?id=<?php echo htmlspecialchars($lista["id"]); ?>" class="btn btn-outline-primary flex-grow-1">
                                    <i class="fa-solid fa-eye me-2"></i>Ver Detalles
                                </a>

                                <?php if ($lista["id_estado_lista"] == 1): ?>
                                    <a href="<?php echo BASE_URL; ?>Historial/reabrir?id=<?php echo htmlspecialchars($lista["id"]); ?>" class="btn btn-outline-success" title="Reabrir en Lista Actual">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.transition-hover {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.transition-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
</style>

<?php include __DIR__ . "/../../Includes/footer.php"; ?>
