<?php
if (!isset($producto)) {
    header('Location: ' . BASE_URL . 'Catalogo/index');
    exit();
}
?>
<?php include __DIR__ . '/../../Includes/header.php'; ?>

<div class="bg-light py-4 mb-4 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>Catalogo/index" class="text-decoration-none">Catálogo</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($producto['nombre_producto']); ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mb-5 min-vh-100">
    <?php if (isset($_GET['limite']) && (int)$_GET['limite'] === 1): ?>
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            Ya alcanzaste el límite máximo de <strong>100</strong> unidades de este producto en tu lista actual.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($_GET['agregado']) && (int)$_GET['agregado'] > 0): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            Agregado <strong><?php echo htmlspecialchars((string)(int)$_GET['agregado']); ?></strong> producto/s a la lista actual.
            <?php if (isset($_GET['tope']) && (int)$_GET['tope'] === 1): ?>
                <span class="ms-1">(Se alcanzó el máximo permitido de 100 unidades para este producto).</span>
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row gx-lg-5">
        <!-- Imagen del producto -->
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="bg-white rounded-3 shadow-sm p-4 d-flex align-items-center justify-content-center h-100 position-relative">
                <?php if ($producto['en_oferta'] == 1 && $producto['id_estado_producto'] == 1): ?>
                    <div class="position-absolute top-0 end-0 bg-success text-white px-3 py-2 rounded-bl-3 fw-bold shadow-sm" style="z-index: 2; border-bottom-left-radius: 0.5rem; border-top-right-radius: 0.3rem;">
                        ¡Oferta Especial!
                    </div>
                <?php endif; ?>

                <?php if ($producto['id_estado_producto'] == 2): ?>
                    <div class="position-absolute top-0 start-0 bg-warning text-dark px-3 py-2 fw-bold shadow-sm" style="z-index: 2; border-bottom-right-radius: 0.5rem; border-top-left-radius: 0.3rem;">
                        Sin Stock
                    </div>
                <?php elseif ($producto['id_estado_producto'] == 3): ?>
                    <div class="position-absolute top-0 start-0 bg-danger text-white px-3 py-2 fw-bold shadow-sm" style="z-index: 2; border-bottom-right-radius: 0.5rem; border-top-left-radius: 0.3rem;">
                        Dado de Baja
                    </div>
                <?php else: ?>
                    <div class="position-absolute top-0 start-0 bg-success text-white px-3 py-2 fw-bold shadow-sm" style="z-index: 2; border-bottom-right-radius: 0.5rem; border-top-left-radius: 0.3rem;">
                        Disponible
                    </div>
                <?php endif; ?>

                <?php if (!empty($producto['url_imagen_producto'])): ?>
                    <img src="<?php echo BASE_URL; ?><?php echo htmlspecialchars($producto['url_imagen_producto']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($producto['nombre_producto']); ?>" style="max-height: 500px; object-fit: contain;">
                <?php else: ?>
                    <i class="fa-solid fa-image text-muted" style="font-size: 8rem;"></i>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detalles del producto -->
        <div class="col-lg-6">
            <div class="ps-lg-3">
                <span class="badge bg-secondary mb-2 fs-6"><?php echo htmlspecialchars($producto['nombre_categoria'] ?? 'Sin Categoría'); ?></span>
                <h1 class="display-6 fw-bold mb-3 text-dark"><?php echo htmlspecialchars($producto['nombre_producto']); ?></h1>

                <p class="text-muted mb-4 small">
                    <i class="fa-solid fa-barcode me-1"></i> Código: <?php echo htmlspecialchars($producto['codigo_local']); ?> |
                    <i class="fa-solid fa-truck me-1"></i> Proveedor: <?php echo htmlspecialchars($producto['proveedor']); ?>
                </p>

                <?php $unidadTexto = !empty($producto['simbolo_unidad']) ? $producto['simbolo_unidad'] : (!empty($producto['nombre_unidad']) ? $producto['nombre_unidad'] : 'un'); ?>
                <div class="mb-4 bg-light p-3 rounded-3 border precio-box">
                    <?php if ($producto['en_oferta'] == 1 && $producto['id_estado_producto'] == 1): ?>
                        <div class="d-flex flex-wrap align-items-baseline column-gap-3 row-gap-1">
                            <span class="precio-item text-muted precio-original">
                                <span class="text-decoration-line-through"><span id="precio_original_display">$<?php echo number_format($producto['precio'], 2, ',', '.'); ?></span> <span class="precio-unidad-texto" id="unidad_original_display">/ <?php echo htmlspecialchars($unidadTexto); ?></span></span>
                            </span>
                            <span class="precio-item fw-bold text-success precio-principal mb-0">
                                <span id="precio_oferta_display">$<?php echo number_format($producto['precio_oferta'], 2, ',', '.'); ?></span>
                                <span class="precio-unidad precio-unidad-texto" id="unidad_oferta_display">/ <?php echo htmlspecialchars($unidadTexto); ?></span>
                            </span>
                        </div>
                        <div class="text-success small fw-bold mt-2"><i class="fa-solid fa-tag me-1"></i>Precio de oferta aplicado</div>
                    <?php else: ?>
                        <span class="precio-item fw-bold text-primary precio-principal mb-0">
                            <span id="precio_normal_display">$<?php echo number_format($producto['precio'], 2, ',', '.'); ?></span>
                            <span class="precio-unidad precio-unidad-texto" id="unidad_normal_display">/ <?php echo htmlspecialchars($unidadTexto); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold mb-2 border-bottom pb-2">Descripción</h5>
                    <p class="text-secondary" style="white-space: pre-wrap;"><?php echo htmlspecialchars($producto['descripcion'] ?? 'Sin descripción disponible.'); ?></p>
                </div>

                <?php if (!empty($producto['detalles_tecnicos'])): ?>
                <div class="mb-4">
                    <h5 class="fw-bold mb-2 border-bottom pb-2">Detalles Técnicos</h5>
                    <p class="text-secondary small" style="white-space: pre-wrap;"><?php echo htmlspecialchars($producto['detalles_tecnicos']); ?></p>
                </div>
                <?php endif; ?>

                <?php $noComprable = ($producto['id_estado_producto'] != 1); ?>
                <!-- Formulario agregar al carrito -->
                <div class="card border-0 bg-light mt-5">
                    <div class="card-body">
                        <form action="<?php echo BASE_URL; ?>Lista/agregar" method="POST" <?php echo $noComprable ? 'onsubmit="return false;"' : ''; ?>>
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['id']); ?>">
                            <div class="row g-3 align-items-center">
                                <div class="col-auto">
                                    <label for="cantidad" class="col-form-label fw-bold">Cantidad (<?php echo htmlspecialchars($unidadTexto); ?>):</label>
                                </div>
                                <div class="col-auto">
                                    <div class="input-group" style="width: 140px;">
                                        <button class="btn btn-outline-secondary" type="button" id="btn-minus" <?php echo $noComprable ? 'disabled' : ''; ?>><i class="fa-solid fa-minus"></i></button>
                                        <input type="number" id="cantidad" name="cantidad" class="form-control text-center" value="1" min="1" max="100" style="appearance: textfield;" <?php echo $noComprable ? 'disabled' : ''; ?>>
                                        <button class="btn btn-outline-secondary" type="button" id="btn-plus" <?php echo $noComprable ? 'disabled' : ''; ?>><i class="fa-solid fa-plus"></i></button>
                                    </div>
                                </div>
                                <div class="col-12 col-sm">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm <?php echo $noComprable ? 'disabled' : ''; ?>" <?php echo $noComprable ? 'disabled style="cursor: not-allowed; opacity: 0.6;"' : ''; ?>>
                                        <i class="fa-solid fa-cart-plus me-2"></i><?php echo ($producto['id_estado_producto'] == 2) ? 'Sin Stock' : (($producto['id_estado_producto'] == 3) ? 'No disponible' : 'Agregar al Carrito'); ?>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .precio-box {
        overflow: hidden;
    }
    .precio-item {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: baseline;
        column-gap: 0.35rem;
        row-gap: 0.1rem;
        max-width: 100%;
        min-width: 0;
    }
    .precio-principal {
        font-size: clamp(1.35rem, 5vw, 2.5rem);
        line-height: 1.15;
        overflow-wrap: anywhere;
    }
    .precio-original {
        font-size: clamp(0.95rem, 3.2vw, 1.35rem);
        line-height: 1.2;
        overflow-wrap: anywhere;
    }
    .precio-unidad {
        font-size: 0.68em;
        font-weight: 600;
        white-space: nowrap;
    }
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cantidadInput = document.getElementById('cantidad');
        const btnMinus = document.getElementById('btn-minus');
        const btnPlus = document.getElementById('btn-plus');
        if (!cantidadInput) return;

        const precioBase = <?php echo (float)($producto['precio']); ?>;
        const enOferta = <?php echo ($producto['en_oferta'] == 1 && $producto['id_estado_producto'] == 1) ? 1 : 0; ?>;
        const precioOfertaBase = <?php echo (float)($producto['precio_oferta'] ?? 0); ?>;
        const unidadTexto = <?php echo json_encode($unidadTexto, JSON_UNESCAPED_UNICODE); ?>;

        const precioNormalDisplay = document.getElementById('precio_normal_display');
        const precioOriginalDisplay = document.getElementById('precio_original_display');
        const precioOfertaDisplay = document.getElementById('precio_oferta_display');
        const unidadDisplays = document.querySelectorAll('.precio-unidad-texto');

        function formatCurrency(amount) {
            return '$' + amount.toLocaleString('es-AR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function formatUnitLabel(cantidad) {
            return cantidad >= 2 ? `x ${cantidad}/${unidadTexto}` : `/ ${unidadTexto}`;
        }

        function updatePrices() {
            let cantidad = parseInt(cantidadInput.value, 10);
            if (isNaN(cantidad) || cantidad <= 0) {
                cantidad = 1;
            } else if (cantidad > 100) {
                cantidad = 100;
                cantidadInput.value = 100;
            }

            if (enOferta === 1) {
                if (precioOriginalDisplay) {
                    precioOriginalDisplay.innerText = formatCurrency(precioBase * cantidad);
                }
                if (precioOfertaDisplay) {
                    precioOfertaDisplay.innerText = formatCurrency(precioOfertaBase * cantidad);
                }
            } else {
                if (precioNormalDisplay) {
                    precioNormalDisplay.innerText = formatCurrency(precioBase * cantidad);
                }
            }

            const unitLabel = formatUnitLabel(cantidad);
            unidadDisplays.forEach(function(el) {
                el.innerText = unitLabel;
            });
        }

        btnMinus.addEventListener('click', function() {
            let val = parseInt(cantidadInput.value, 10) || 1;
            if (val > 1) {
                cantidadInput.value = val - 1;
                updatePrices();
            }
        });

        btnPlus.addEventListener('click', function() {
            let val = parseInt(cantidadInput.value, 10) || 1;
            if (val < 100) {
                cantidadInput.value = val + 1;
                updatePrices();
            }
        });

        cantidadInput.addEventListener('input', function() {
            updatePrices();
        });

        cantidadInput.addEventListener('change', function() {
            let val = parseInt(cantidadInput.value, 10);
            if (isNaN(val) || val < 1) {
                cantidadInput.value = 1;
            } else if (val > 100) {
                cantidadInput.value = 100;
            }
            updatePrices();
        });

        updatePrices();
    });
</script>

<?php include __DIR__ . '/../../Includes/footer.php'; ?>