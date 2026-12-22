<?php
// Asegurarnos de que el header no lance errores si se llama directamente
if (!isset($categorias)) {
    $categorias = [];
}
if (!isset($productos)) {
    $productos = [];
}
if (!isset($categoriaSeleccionada)) {
    $categoriaSeleccionada = 'ofertas';
}
?>
<?php include __DIR__ . '/../../Includes/header.php'; ?>

<!-- Hero Section -->
<div class="bg-light py-5 mb-5 border-bottom">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-primary mb-3">Bienvenido a Outlet Virtual</h1>
        <p class="lead text-muted mb-0">Encontrá los mejores productos y ofertas en revestimientos y más.</p>
    </div>
</div>

<div class="container mb-5 min-vh-100">
    <!-- Navegación de Categorías -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded-3 mb-4 p-2">
        <div class="container-fluid">
            <span class="navbar-brand d-lg-none fw-bold text-primary">Categorías</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#categoriasNav" aria-controls="categoriasNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="categoriasNav">
                <ul class="navbar-nav nav-pills nav-fill w-100">
                    <li class="nav-item">
                        <a class="nav-link fw-bold <?php echo ($categoriaSeleccionada === 'ofertas') ? 'active' : ''; ?>"
                           href="?categoria=ofertas">
                           <i class="fa-solid fa-tags me-2"></i>Ofertas
                        </a>
                    </li>
                    <?php foreach ($categorias as $cat): ?>
                        <li class="nav-item">
                            <a class="nav-link fw-bold <?php echo ($categoriaSeleccionada == $cat['id']) ? 'active' : ''; ?>"
                               href="?categoria=<?php echo htmlspecialchars($cat['id']); ?>">
                               <?php echo htmlspecialchars($cat['nombre_categoria']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Grilla de Productos -->
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        <?php if (empty($productos)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    No se encontraron productos para esta categoría.
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($productos as $producto): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 transition-hover">
                        <!-- Etiqueta de Oferta -->
                        <?php if ($producto['en_oferta'] == 1 && $producto['id_estado_producto'] != 2): ?>
                            <div class="position-absolute top-0 end-0 bg-success text-white px-3 py-1 rounded-bl-3 fw-bold shadow-sm" style="z-index: 2; border-bottom-left-radius: 0.5rem;">
                                ¡Oferta!
                            </div>
                        <?php endif; ?>

                        <!-- Etiqueta de Stock -->
                        <?php if ($producto['id_estado_producto'] == 2): ?>
                            <div class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 fw-bold shadow-sm" style="z-index: 2; border-bottom-right-radius: 0.5rem; font-size: 0.8rem;">
                                Sin Stock
                            </div>
                        <?php else: ?>
                            <div class="position-absolute top-0 start-0 bg-success text-white px-2 py-1 fw-bold shadow-sm" style="z-index: 2; border-bottom-right-radius: 0.5rem; font-size: 0.8rem;">
                                Disponible
                            </div>
                        <?php endif; ?>

                        <!-- Imagen -->
                        <div class="bg-light d-flex align-items-center justify-content-center p-3" style="height: 200px;">
                            <?php if (!empty($producto['url_imagen_producto'])): ?>
                                <img src="<?php echo BASE_URL; ?><?php echo htmlspecialchars($producto['url_imagen_producto']); ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($producto['nombre_producto']); ?>" style="max-height: 100%; width: auto;">
                            <?php else: ?>
                                <i class="fa-solid fa-image text-muted" style="font-size: 4rem;"></i>
                            <?php endif; ?>
                        </div>

                        <!-- Cuerpo -->
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start"><?php echo htmlspecialchars($producto['nombre_categoria'] ?? 'Sin Categoría'); ?></span>
                            <h5 class="card-title text-truncate" title="<?php echo htmlspecialchars($producto['nombre_producto']); ?>">
                                <?php echo htmlspecialchars($producto['nombre_producto']); ?>
                            </h5>

                            <div class="mt-auto pt-3">
                                <?php $unidadTexto = !empty($producto['simbolo_unidad']) ? $producto['simbolo_unidad'] : (!empty($producto['nombre_unidad']) ? $producto['nombre_unidad'] : 'un'); ?>
                                <?php if ($producto['en_oferta'] == 1 && $producto['id_estado_producto'] != 2): ?>
                                    <div class="d-flex flex-wrap align-items-baseline column-gap-2 row-gap-1">
                                        <span class="text-muted text-decoration-line-through small text-break">$<?php echo number_format($producto['precio'], 2, ',', '.'); ?> / <?php echo htmlspecialchars($unidadTexto); ?></span>
                                        <span class="fs-5 fw-bold text-success text-break">$<?php echo number_format($producto['precio_oferta'], 2, ',', '.'); ?> <span class="fs-6 fw-semibold">/ <?php echo htmlspecialchars($unidadTexto); ?></span></span>
                                    </div>
                                <?php else: ?>
                                    <span class="fs-5 fw-bold text-primary text-break d-inline-block">$<?php echo number_format($producto['precio'], 2, ',', '.'); ?> <span class="fs-6 fw-semibold">/ <?php echo htmlspecialchars($unidadTexto); ?></span></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="card-footer bg-transparent border-top-0 pb-3">
                            <a href="<?php echo BASE_URL; ?>Catalogo/detalle?id=<?php echo htmlspecialchars($producto['id']); ?>" class="btn btn-outline-primary w-100">
                                Ver Detalles
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.transition-hover {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.transition-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
.rounded-bl-3 {
    border-bottom-left-radius: 0.5rem;
}
</style>

<?php include __DIR__ . '/../../Includes/footer.php'; ?>
