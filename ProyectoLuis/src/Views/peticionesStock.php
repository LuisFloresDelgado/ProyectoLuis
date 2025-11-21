<?php
// Views/peticionesStock.php
$peticiones = $peticiones ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="bi bi-cart-check"></i> Gestión de Peticiones de Stock
        </h1>
        <p class="text-muted">Aprueba, rechaza y gestiona las peticiones de material</p>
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
    <div class="card-header bg-primary text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list-ul"></i> Todas las Peticiones
            </h5>
            <span class="badge bg-light text-dark">Total: <?= count($peticiones) ?></span>
        </div>
    </div>
    <div class="card-body">
        
        <?php if (empty($peticiones)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No hay peticiones registradas en el sistema.
            </div>
        <?php else: ?>
            
            <div class="alert alert-warning">
                <strong><i class="bi bi-info-circle"></i> Workflow de Peticiones:</strong>
                <ol class="mb-0 mt-2">
                    <li><strong>Solicitada:</strong> Usuario hace la petición</li>
                    <li><strong>Aprobada:</strong> Administrador acepta la petición</li>
                    <li><strong>Comprada:</strong> Se ha realizado el pedido al proveedor</li>
                    <li><strong>Recibida:</strong> El material ha llegado y está disponible</li>
                    <li><strong>Rechazada:</strong> Petición denegada</li>
                </ol>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Solicitante</th>
                            <th>Material</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                            <th>Fecha Petición</th>
                            <th>Justificación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($peticiones as $pet): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= $pet->id_peticion ?></span></td>
                            <td>
                                <i class="bi bi-person"></i> 
                                <?= htmlspecialchars($pet->solicitante) ?>
                            </td>
                            <td><strong><?= htmlspecialchars($pet->consumible) ?></strong></td>
                            <td class="text-center">
                                <span class="badge bg-primary fs-6"><?= $pet->cantidad_solicitada ?></span>
                            </td>
                            <td>
                                <?php
                                $badge_class = match($pet->estado) {
                                    'Solicitada' => 'bg-secondary',
                                    'Aprobada' => 'bg-success',
                                    'Comprada' => 'bg-info',
                                    'Recibida' => 'bg-primary',
                                    'Rechazada' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $badge_class ?>"><?= $pet->estado ?></span>
                            </td>
                            <td>
                                <small>
                                    <i class="bi bi-calendar"></i> 
                                    <?= date('d/m/Y', strtotime($pet->fecha_peticion)) ?>
                                </small>
                            </td>
                            <td>
                                <?php if (!empty($pet->justificacion)): ?>
                                    <button type="button" class="btn btn-sm btn-outline-info" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalJustificacion<?= $pet->id_peticion ?>">
                                        <i class="bi bi-eye"></i> Ver
                                    </button>
                                    
                                    <!-- Modal de Justificación -->
                                    <div class="modal fade" id="modalJustificacion<?= $pet->id_peticion ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Justificación</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Material:</strong> <?= htmlspecialchars($pet->consumible) ?></p>
                                                    <p><strong>Solicitante:</strong> <?= htmlspecialchars($pet->solicitante) ?></p>
                                                    <hr>
                                                    <p><?= htmlspecialchars($pet->justificacion) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <small class="text-muted">Sin justificación</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($pet->estado !== 'Rechazada' && $pet->estado !== 'Recibida'): ?>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-success dropdown-toggle" data-bs-toggle="dropdown">
                                            Cambiar Estado
                                        </button>
                                        <ul class="dropdown-menu">
                                            <?php if ($pet->estado === 'Solicitada'): ?>
                                                <li>
                                                    <form method="POST" action="index.php?ruta=cambiarEstadoPeticion" class="d-inline">
                                                        <input type="hidden" name="id_peticion" value="<?= $pet->id_peticion ?>">
                                                        <input type="hidden" name="nuevo_estado" value="Aprobada">
                                                        <button type="submit" class="dropdown-item text-success">
                                                            <i class="bi bi-check-circle"></i> Aprobar
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form method="POST" action="index.php?ruta=cambiarEstadoPeticion" class="d-inline">
                                                        <input type="hidden" name="id_peticion" value="<?= $pet->id_peticion ?>">
                                                        <input type="hidden" name="nuevo_estado" value="Rechazada">
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bi bi-x-circle"></i> Rechazar
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <?php if ($pet->estado === 'Aprobada'): ?>
                                                <li>
                                                    <form method="POST" action="index.php?ruta=cambiarEstadoPeticion" class="d-inline">
                                                        <input type="hidden" name="id_peticion" value="<?= $pet->id_peticion ?>">
                                                        <input type="hidden" name="nuevo_estado" value="Comprada">
                                                        <button type="submit" class="dropdown-item text-info">
                                                            <i class="bi bi-cart-check"></i> Marcar como Comprada
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <?php if ($pet->estado === 'Comprada'): ?>
                                                <li>
                                                    <form method="POST" action="index.php?ruta=cambiarEstadoPeticion" class="d-inline">
                                                        <input type="hidden" name="id_peticion" value="<?= $pet->id_peticion ?>">
                                                        <input type="hidden" name="nuevo_estado" value="Recibida">
                                                        <button type="submit" class="dropdown-item text-primary">
                                                            <i class="bi bi-box-seam"></i> Marcar como Recibida
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Cerrada</span>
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