<?php
?>

<footer class="text-white pt-5 pb-4 bg-primary">
    <div class="container">
        <!-- ¡AQUÍ ESTÁ LA SOLUCIÓN! Abrimos el row -->
        <div class="row"> 
            
            <!-- Columna 1: Marca y Descripción -->
            <div class="col-md-4 mb-4">
                <div class="d-flex align-items-center mb-2">
                <img src="<?php echo BASE_URL; ?>Img/Sistema/logo.png" alt="Logo" width="55" height="55" class="me-3 rounded-circle bg-white p-1">
                    <h5 class="mb-0 fw-bold">Outlet Virtual</h5>
                </div>
                <small class="d-block mb-3 text-white-50">Revestimientos</small>
                <p class="small pe-md-4">Encontrá las mejores ofertas en revestimientos para tus proyectos.</p>
            </div>

            <!-- Columna 2: Redes Sociales -->
            <div class="col-md-4 mb-4 d-flex flex-column align-items-md-center">
                <h6 class="text-white-50 mb-3">Seguinos</h6>
                <div class="d-flex gap-3">
                    <a href="https://www.facebook.com" target="_blank" class="text-white border border-white rounded-circle p-2 d-flex align-items-center justify-content-center transition-hover" style="width: 40px; height: 40px; text-decoration: none;">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com" target="_blank" class="text-white border border-white rounded-circle p-2 d-flex align-items-center justify-content-center transition-hover" style="width: 40px; height: 40px; text-decoration: none;">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.whatsapp.com" target="_blank" class="text-white border border-white rounded-circle p-2 d-flex align-items-center justify-content-center transition-hover" style="width: 40px; height: 40px; text-decoration: none;">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <a href="mailto:info@outletvirtual.com.ar" class="text-white border border-white rounded-circle p-2 d-flex align-items-center justify-content-center transition-hover" style="width: 40px; height: 40px; text-decoration: none;">
                        <i class="fa-solid fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Columna 3: Contacto -->
            <div class="col-md-4 mb-4 d-flex flex-column align-items-md-end">
                <div class="w-100 text-md-start" style="max-width: 250px;">
                    <h6 class="text-white-50 mb-3">Contacto</h6>
                        <ul class="list-unstyled small m-0">
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fa-solid fa-phone me-3 fs-5"></i> 
                                <span>11 1234 5678</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fa-solid fa-envelope me-3 fs-5"></i> 
                                <span>info@outletvirtual.com.ar</span>
                            </li>
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fa-solid fa-location-dot me-3 fs-5 mt-1"></i> 
                                <span>Av. Siempre Viva 1234,<br>CABA, Argentina</span>
                            </li>
                        </ul>
                </div>
            </div>
                        
        </div> <!-- ¡No olvides cerrar el row aquí! -->

        <!-- Divisor -->
        <hr class="border-light opacity-25 my-4">
        <!-- Fila Inferior: Copyright y Firma -->
        <div class="row text-center text-md-start small text-white-50 align-items-center">
            <div class="col-md-6 mb-2 mb-md-0">
                &copy; 2026 Outlet Virtual. Todos los derechos reservados.
            </div>
            <div class="col-md-6 text-md-end">
                Desarrollado por <span class="text-white fw-semibold">innovative bytes</span>
            </div>
        </div>
    </div>
</footer>
<!-- Script al final para que la página cargue rápido y no se trabe el HTML -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>