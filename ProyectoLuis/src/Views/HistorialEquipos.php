<?php
// Views/HistorialEquipos.php
$historial = $historial ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="bi bi-clock-history"></i> Historial de Auditoría
        </h1>
        <p class="text-muted">Registro completo de todos los movimientos de equipos</p>
        <hr>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <strong>✓</strong> <?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">
            <i class="bi bi-list-ul"></i> Movimientos Registrados
        </h5>
    </div>
    <div class="card-body">
        
        <?php if (empty($historial)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No hay movimientos registrados todavía.
            </div>
        <?php else: ?>
            
            <div class="alert alert-warning">
                <strong><i class="bi bi-shield-check"></i> Auditoría Activa:</strong> 
                Todos los movimientos son registrados automáticamente por el trigger de la base de datos.
                Este historial es <strong>inmutable</strong> y no puede ser modificado.
            </div>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Equipo</th>
                            <th>Ubicación Anterior</th>
                            <th>Ubicación Nueva</th>
                            <th>Fecha y Hora</th>
                            <th>Realizado Por</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historial as $registro): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= $registro->id_historial ?></span></td>
                            <td>
                                <strong><?= htmlspecialchars($registro->nombre_equipo) ?></strong>
                                <br>
                                <small class="text-muted">ID: <?= $registro->id_equipo ?></small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($registro->ubicacion_anterior) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-primary">
                                    <i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($registro->ubicacion_nueva) ?>
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-calendar-event"></i> 
                                <?= date('d/m/Y', strtotime($registro->fecha_movimiento)) ?>
                                <br>
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> 
                                    <?= date('H:i:s', strtotime($registro->fecha_movimiento)) ?>
                                </small>
                            </td>
                            <td>
                                <i class="bi bi-person-badge"></i> 
                                <?= htmlspecialchars($registro->usuario_auditor) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                <p class="text-muted small">
                    <i class="bi bi-info-circle"></i> 
                    Mostrando los últimos 100 movimientos. Total de registros en el historial: <?= count($historial) ?>
                </p>
            </div>
            
        <?php endif; ?>
        
    </div>
    <div class="card-footer">
        <a href="index.php?ruta=equipos" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver a Gestión de Equipos
        </a>
    </div>
</div>