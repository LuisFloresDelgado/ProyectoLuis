<?php
// Views/misPeticiones.php
$peticiones = $peticiones ?? [];
$consumibles = $consumibles ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="bi bi-cart-plus"></i> Mis Peticiones de Material
        </h1>
        <p class="text-muted">Solicita material necesario para tus clases o proyectos</p>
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

<div class="row">
    
    <!-- FORMULARIO PARA NUEVA PETICIÓN -->
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle"></i> Nueva Petición
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?ruta=crearPeticionStock">
                    
                    <div class="mb-3">
                        <label for="id_consumible" class="form-label fw-bold">
                            Material Solicitado <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="id_consumible" name="id_consumible" required>
                            <option value="">-- Selecciona un material --</option>
                            <?php foreach ($consumibles as $item): ?>
                                <option value="<?= $item->id_consumible ?>">
                                    <?= htmlspecialchars($item->nombre) ?> 
                                    (Stock actual: <?= $item->stock_actual ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cantidad" class="form-label fw-bold">
                            Cantidad <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="number" 
                            class="form-control" 
                            id="cantidad" 
                            name="cantidad" 
                            min="1" 
                            required
                            placeholder="Ej: 5">
                        <small class="text-muted">Cantidad de unidades que necesitas</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="justificacion" class="form-label fw-bold">
                            Justificación
                        </label>
                        <textarea 
                            class="form-control" 
                            id="justificacion" 
                            name="justificacion" 
                            rows="3"
                            placeholder="Ej: Necesarios para reemplazar teclados defectuosos del Aula 101"></textarea>
                        <small class="text-muted">Explica brevemente para qué necesitas este material</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send"></i> Enviar Petición
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- LISTADO DE MIS PETICIONES -->
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i> Historial de Mis Peticiones
                </h5>
            </div>
            <div class="card-body">
                
                <?php if (empty($peticiones)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No has realizado ninguna petición todavía.
                    </div>
                <?php else: ?>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Material</th>
                                    <th>Cantidad</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Justificación</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($peticiones as $pet): ?>
                                <tr>
                                    <td><span class="badge bg-secondary">#<?= $pet->id_peticion ?></span></td>
                                    <td><strong><?= htmlspecialchars($pet->consumible) ?></strong></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary"><?= $pet->cantidad_solicitada ?></span>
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
                                        <small><?= date('d/m/Y', strtotime($pet->fecha_peticion)) ?></small>
                                    </td>
                                    <td>
                                        <?php if (!empty($pet->justificacion)): ?>
                                            <small class="text-muted">
                                                <?= htmlspecialchars(substr($pet->justificacion, 0, 40)) ?>
                                                <?= strlen($pet->justificacion) > 40 ? '...' : '' ?>
                                            </small>
                                        <?php else: ?>
                                            <small class="text-muted">Sin justificación</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                <?php endif; ?>
                
            </div>
            <div class="card-footer text-muted">
                <small>
                    <i class="bi bi-info-circle"></i> 
                    <strong>Flujo de petición:</strong> Solicitada → Aprobada → Comprada → Recibida
                </small>
            </div>
        </div>
    </div>
    
</div>

<div class="row">
    <div class="col-12">
        <a href="index.php?ruta=dashboard" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>