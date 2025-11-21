<?php
// Views/stock.php
$consumibles = $consumibles ?? [];
$alertas = $alertas ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="bi bi-box-seam"></i> Gestión de Stock
        </h1>
        <p class="text-muted">Inventario de consumibles y materiales</p>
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

<!-- ALERTAS DE STOCK BAJO -->
<?php if (!empty($alertas)): ?>
<div class="alert alert-warning alert-dismissible fade show">
    <h5 class="alert-heading">
        <i class="bi bi-exclamation-triangle"></i> Alertas de Stock Bajo
    </h5>
    <p>Los siguientes materiales están por debajo del stock mínimo:</p>
    <ul class="mb-0">
        <?php foreach ($alertas as $alerta): ?>
            <li>
                <strong><?= htmlspecialchars($alerta->nombre) ?></strong>: 
                Stock actual <span class="badge bg-danger"><?= $alerta->stock_actual ?></span> 
                / Mínimo <span class="badge bg-secondary"><?= $alerta->stock_minimo ?></span>
                (Déficit: <?= $alerta->deficit ?>)
            </li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- TABLA DE CONSUMIBLES -->
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list-ul"></i> Inventario de Consumibles
            </h5>
            <span class="badge bg-light text-dark">Total: <?= count($consumibles) ?> items</span>
        </div>
    </div>
    <div class="card-body">
        
        <?php if (empty($consumibles)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No hay consumibles registrados en el sistema.
            </div>
        <?php else: ?>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Referencia</th>
                            <th>Stock Actual</th>
                            <th>Stock Mínimo</th>
                            <th>Estado</th>
                            <th>Proveedor</th>
                            <th>Precio Unidad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consumibles as $item): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= $item->id_consumible ?></span></td>
                            <td><strong><?= htmlspecialchars($item->nombre) ?></strong></td>
                            <td><small class="text-muted"><?= htmlspecialchars($item->referencia) ?></small></td>
                            <td>
                                <span class="badge <?= $item->stock_actual < $item->stock_minimo ? 'bg-danger' : 'bg-success' ?> fs-6">
                                    <?= $item->stock_actual ?>
                                </span>
                            </td>
                            <td><?= $item->stock_minimo ?></td>
                            <td>
                                <?php
                                $estado_badge = match($item->estado_stock) {
                                    'BAJO' => '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> BAJO</span>',
                                    'CRÍTICO' => '<span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle"></i> CRÍTICO</span>',
                                    'OK' => '<span class="badge bg-success"><i class="bi bi-check-circle"></i> OK</span>',
                                    default => '<span class="badge bg-secondary">N/A</span>'
                                };
                                echo $estado_badge;
                                ?>
                            </td>
                            <td>
                                <small><?= htmlspecialchars($item->proveedor) ?></small>
                            </td>
                            <td>
                                <strong><?= number_format($item->precio, 2) ?>€</strong>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalActualizarStock<?= $item->id_consumible ?>">
                                    <i class="bi bi-plus-circle"></i> Añadir
                                </button>
                            </td>
                        </tr>
                        
                        <!-- MODAL PARA ACTUALIZAR STOCK -->
                        <div class="modal fade" id="modalActualizarStock<?= $item->id_consumible ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-plus-square"></i> Actualizar Stock
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="index.php?ruta=actualizarStockAction">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_consumible" value="<?= $item->id_consumible ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Material:</label>
                                                <p class="form-control-plaintext"><?= htmlspecialchars($item->nombre) ?></p>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Stock Actual:</label>
                                                <p class="form-control-plaintext">
                                                    <span class="badge bg-info fs-6"><?= $item->stock_actual ?> unidades</span>
                                                </p>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="cantidad<?= $item->id_consumible ?>" class="form-label fw-bold">
                                                    Cantidad a Añadir: <span class="text-danger">*</span>
                                                </label>
                                                <input 
                                                    type="number" 
                                                    class="form-control" 
                                                    id="cantidad<?= $item->id_consumible ?>" 
                                                    name="cantidad" 
                                                    min="1" 
                                                    required
                                                    placeholder="Ej: 10">
                                                <small class="text-muted">
                                                    Se sumará al stock actual (no reemplaza).
                                                </small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-save"></i> Actualizar Stock
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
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