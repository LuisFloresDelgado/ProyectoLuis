<?php
// Views/footer.php
?>
    </div>
    
    <footer class="bg-dark text-white pt-4 pb-2 mt-auto">
        <div class="container">
            <div class="row">
                
                <div class="col-md-4 mb-3">
                    <h5 class="text-warning">
                        <i class="bi bi-laptop"></i> S.I.G.E.M.
                    </h5>
                    <p class="text-muted small">
                        Sistema Integrado de Gestión de Equipos y Mantenimiento.
                        <br>TFG ASIR - IES Albarregas
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5 class="text-warning">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li>
                            <a href="index.php?ruta=dashboard" class="text-white text-decoration-none">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="index.php?ruta=equipos" class="text-white text-decoration-none">
                                <i class="bi bi-laptop"></i> Gestión de Equipos
                            </a>
                        </li>
                        <li>
                            <a href="index.php?ruta=mantenimientos" class="text-white text-decoration-none">
                                <i class="bi bi-tools"></i> Mantenimiento
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4 mb-3">
                    <h5 class="text-warning">Contacto</h5>
                    <ul class="list-unstyled text-muted small">
                        <li><i class="bi bi-envelope"></i> soporte@sigem.com</li>
                        <li><i class="bi bi-telephone"></i> +34 924 009 856</li>
                        <li><i class="bi bi-geo-alt"></i> IES Albarregas, Mérida</li>
                    </ul>
                </div>
                
            </div>
            
            <hr class="text-secondary">
            
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-muted small mb-0">
                        &copy; <?= date("Y") ?> Proyecto Fin de Ciclo ASIR - Luis Flores Delgado
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>