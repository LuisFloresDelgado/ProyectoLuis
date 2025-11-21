<?php
// Views/mantenimiento.php
$expedientes = $expedientes ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="bi bi-tools"></i> Gestión de Mantenimientos
        </h1>
        <p class="text-muted">Control de expedientes y reparaciones de equipos</p>
        <hr>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <strong>✓</strong> <?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>⚠️</strong> <?= htmlspecialchars($_GET['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list-check"></i> Expedientes de Mantenimiento
            </h5>
            <span class="badge bg-dark">Total: <?= count($expedientes) ?></span>
        </div>
    </div>
    <div class="card-body">
        
        <?php if (empty($expedientes)): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> No hay expedientes de mantenimiento abiertos.
            </div>
        <?php else: ?>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Equipo</th>
                            <th>Ubicación</th>
                            <th>Descripción Falla</th>
                            <th>Estado</th>
                            <th>Prioridad</th>
                            <th>Técnico</th>
                            <th>Fecha Apertura</th>
                            <th>Días Abierto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expedientes as $exp): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= $exp->id_mantenimiento ?></span></td>
                            <td><strong><?= htmlspecialchars($exp->equipo) ?></strong></td>
                            <td>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($exp->ubicacion) ?>
                                </small>
                            </td>
                            <td>
                                <small><?= htmlspecialchars(substr($exp->descripcion_falla, 0, 50)) ?><?= strlen($exp->descripcion_falla) > 50 ? '...' : '' ?></small>
                            </td>
                            <td>
                                <?php
                                $badge_class = match($exp->estado) {
                                    'Pendiente' => 'bg-secondary',
                                    'En Curso' => 'bg-primary',
                                    'Finalizado' => 'bg-success',
                                    'Cancelado' => 'bg-dark',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $badge_class ?>"><?= $exp->estado ?></span>
                            </td>
                            <td>
                                <?php
                                $prioridad_class = match($exp->prioridad) {
                                    'Crítica' => 'bg-danger',
                                    'Alta' => 'bg-warning text-dark',
                                    'Media' => 'bg-info',
                                    'Baja' => 'bg-secondary',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $prioridad_class ?>">
                                    <?= $exp->prioridad ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($exp->tecnico_asignado): ?>
                                    <i class="bi bi-person-check"></i> <?= htmlspecialchars($exp->tecnico_asignado) ?>
                                <?php else: ?>
                                    <span class="text-muted">Sin asignar</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small><?= date('d/m/Y', strtotime($exp->fecha_apertura)) ?></small>
                            </td>
                            <td>
                                <?php if ($exp->dias_abierto > 7): ?>
                                    <span class="badge bg-danger"><?= $exp->dias_abierto ?></span>
                                <?php elseif ($exp->dias_abierto > 3): ?>
                                    <span class="badge bg-warning text-dark"><?= $exp->dias_abierto ?></span>
                                <?php else: ?>
                                    <span class="badge bg-info"><?= $exp->dias_abierto ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($exp->estado !== 'Finalizado' && $exp->estado !== 'Cancelado'): ?>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                            Cambiar Estado
                                        </button>
                                        <ul class="dropdown-menu">
                                            <?php if ($exp->estado === 'Pendiente'): ?>
                                                <li>
                                                    <form method="POST" action="index.php?ruta=cambiarEstadoMantenimiento" class="d-inline">
                                                        <input type="hidden" name="id_mantenimiento" value="<?= $exp->id_mantenimiento ?>">
                                                        <input type="hidden" name="nuevo_estado" value="En Curso">
                                                        <button type="submit" class="dropdown-item">
                                                            <i class="bi bi-play-circle"></i> Iniciar
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <?php if ($exp->estado === 'En Curso'): ?>
                                                <li>
                                                    <form method="POST" action="index.php?ruta=cambiarEstadoMantenimiento" class="d-inline">
                                                        <input type="hidden" name="id_mantenimiento" value="<?= $exp->id_mantenimiento ?>">
                                                        <input type="hidden" name="nuevo_estado" value="Finalizado">
                                                        <button type="submit" class="dropdown-item text-success">
                                                            <i class="bi bi-check-circle"></i> Finalizar
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <li>
                                                <form method="POST" action="index.php?ruta=cambiarEstadoMantenimiento" class="d-inline">
                                                    <input type="hidden" name="id_mantenimiento" value="<?= $exp->id_mantenimiento ?>">
                                                    <input type="hidden" name="nuevo_estado" value="Cancelado">
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-x-circle"></i> Cancelar
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Cerrado</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
        <?php endif; ?>
        
    </div>
    <div class="card-footer">
        <a href="index.php?ruta=dashboard" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>