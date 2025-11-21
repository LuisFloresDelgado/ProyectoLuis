<?php
// Views/dashboard.php
$estadisticas = $estadisticas ?? (object)['total_equipos' => 0, 'equipos_operativos' => 0, 'equipos_reparacion' => 0, 'mantenimientos_activos' => 0];
$alertas_stock = $alertas_stock ?? [];
$mantenimientos_recientes = $mantenimientos_recientes ?? [];
$rol_usuario = $_SESSION['user_rol'] ?? 'invitado';
$nombre_usuario = $_SESSION['username'] ?? 'Usuario';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-4">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h1>
        <p class="lead text-muted">Bienvenido al Sistema de Gestión de Equipos, <strong><?= htmlspecialchars($nombre_usuario) ?></strong></p>
        <hr>
    </div>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>⚠️ Error:</strong> <?= htmlspecialchars($_GET['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>✓ Éxito:</strong> <?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- TARJETAS DE ESTADÍSTICAS -->
<div class="row mb-4">
    
    <div class="col-md-3 mb-3">
        <div class="card border-primary shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4 text-primary mb-2">
                    <i class="bi bi-laptop"></i>
                </div>
                <h5 class="card-title text-muted">Total Equipos</h5>
                <p class="display-5 fw-bold text-primary mb-0">
                    <?= $estadisticas->total_equipos ?? 0 ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-success shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4 text-success mb-2">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h5 class="card-title text-muted">Operativos</h5>
                <p class="display-5 fw-bold text-success mb-0">
                    <?= $estadisticas->equipos_operativos ?? 0 ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-warning shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4 text-warning mb-2">
                    <i class="bi bi-tools"></i>
                </div>
                <h5 class="card-title text-muted">En Reparación</h5>
                <p class="display-5 fw-bold text-warning mb-0">
                    <?= $estadisticas->equipos_reparacion ?? 0 ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-danger shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4 text-danger mb-2">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h5 class="card-title text-muted">Mantenimientos</h5>
                <p class="display-5 fw-bold text-danger mb-0">
                    <?= $estadisticas->mantenimientos_activos ?? 0 ?>
                </p>
            </div>
        </div>
    </div>
    
</div>

<!-- CONTENIDO EN DOS COLUMNAS -->
<div class="row">
    
    <!-- ALERTAS DE STOCK -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-exclamation-circle"></i> Alertas de Stock Bajo
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($alertas_stock)): ?>
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle"></i> No hay alertas de stock. ¡Todo está bien abastecido!
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Material</th>
                                    <th class="text-center">Stock Actual</th>
                                    <th class="text-center">Mínimo</th>
                                    <th class="text-center">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($alertas_stock as $alerta): ?>
                                <tr>
                                    <td><?= htmlspecialchars($alerta->nombre) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-danger"><?= $alerta->stock_actual ?></span>
                                    </td>
                                    <td class="text-center"><?= $alerta->stock_minimo ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-exclamation-triangle"></i> Crítico
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if ($rol_usuario === 'administrador'): ?>
                        <div class="mt-3 text-end">
                            <a href="index.php?ruta=stock" class="btn btn-sm btn-warning">
                                <i class="bi bi-box-seam"></i> Gestionar Stock
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- MANTENIMIENTOS RECIENTES -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-wrench"></i> Mantenimientos Recientes
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($mantenimientos_recientes)): ?>
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> No hay mantenimientos registrados recientemente.
                    </div>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($mantenimientos_recientes as $mant): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold"><?= htmlspecialchars($mant->equipo) ?></h6>
                                    <p class="mb-1 small text-muted"><?= htmlspecialchars(substr($mant->descripcion_falla, 0, 60)) ?>...</p>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> <?= date('d/m/Y H:i', strtotime($mant->fecha_apertura)) ?>
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <?php
                                    $badge_class = match($mant->estado) {
                                        'Pendiente' => 'bg-secondary',
                                        'En Curso' => 'bg-primary',
                                        'Finalizado' => 'bg-success',
                                        'Cancelado' => 'bg-dark',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $badge_class ?>"><?= $mant->estado ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($rol_usuario === 'administrador' || $rol_usuario === 'tecnico'): ?>
                        <div class="mt-3 text-end">
                            <a href="index.php?ruta=mantenimientos" class="btn btn-sm btn-info">
                                <i class="bi bi-list-ul"></i> Ver Todos
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
</div>

<!-- ACCESOS RÁPIDOS -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    <i class="bi bi-lightning"></i> Accesos Rápidos
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    
                    <?php if ($rol_usuario === 'administrador' || $rol_usuario === 'tecnico'): ?>
                    <div class="col-md-3">
                        <a href="index.php?ruta=equipos" class="btn btn-outline-primary btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center p-4">
                            <i class="bi bi-laptop display-4 mb-2"></i>
                            <span>Gestión de Equipos</span>
                        </a>
                    </div>
                    
                    <div class="col-md-3">
                        <a href="index.php?ruta=mantenimientos" class="btn btn-outline-warning btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center p-4">
                            <i class="bi bi-tools display-4 mb-2"></i>
                            <span>Mantenimientos</span>
                        </a>
                    </div>
                    
                    <div class="col-md-3">
                        <a href="index.php?ruta=historialEquipo" class="btn btn-outline-info btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center p-4">
                            <i class="bi bi-clock-history display-4 mb-2"></i>
                            <span>Historial de Auditoría</span>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($rol_usuario === 'administrador'): ?>
                    <div class="col-md-3">
                        <a href="index.php?ruta=stock" class="btn btn-outline-success btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center p-4">
                            <i class="bi bi-box-seam display-4 mb-2"></i>
                            <span>Gestión de Stock</span>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($rol_usuario === 'profesor'): ?>
                    <div class="col-md-6">
                        <a href="index.php?ruta=misPeticiones" class="btn btn-outline-primary btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center p-4">
                            <i class="bi bi-cart-plus display-4 mb-2"></i>
                            <span>Solicitar Material</span>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?ruta=misPeticiones" class="btn btn-outline-info btn-lg w-100 h-100 d-flex flex-column justify-content-center align-items-center p-4">
                            <i class="bi bi-list-check display-4 mb-2"></i>
                            <span>Mis Peticiones</span>
                        </a>
                    </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>