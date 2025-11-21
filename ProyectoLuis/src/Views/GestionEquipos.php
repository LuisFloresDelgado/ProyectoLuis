<?php
// Views/GestionEquipos.php
// $equipos es pasado desde EquipoController::gestionEquipos()
$equipos = $equipos ?? [];
?>

<h1 class="mb-4">Gestión de Equipos y Movimientos</h1>

<div class="row">
    <div class="col-md-4">
        <h2 class="h4">Registrar Movimiento (Auditoría)</h2>
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form action="index.php?ruta=moverEquipoAction" method="POST">
            <div class="mb-3">
                <label for="id_equipo" class="form-label">Equipo a Mover</label>
                <select class="form-select" id="id_equipo" name="id_equipo" required>
                    <option value="">Seleccione un equipo</option>
                    <?php if (!empty($equipos)): ?>
                        <?php foreach ($equipos as $eq): ?>
                            <option value="<?= $eq->id_equipo ?>">
                                <?= htmlspecialchars($eq->nombre) ?> (Ubicación actual: <?= htmlspecialchars($eq->ubicacion) ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="nueva_ubicacion" class="form-label">Nueva Ubicación</label>
                <input type="text" class="form-control" id="nueva_ubicacion" name="nueva_ubicacion" required placeholder="Ej: Sala 101 / Almacén">
            </div>
            <button type="submit" class="btn btn-success w-100">Ejecutar Movimiento y Auditar</button>
        </form>
        
        <hr class="my-4">
        
        <a href="index.php?ruta=historialEquipo" class="btn btn-outline-info w-100">Ver Historial de Movimientos</a>
    </div>
    
    <div class="col-md-8">
        <h2 class="h4">Listado de Equipos Disponibles</h2>
        
        <?php if (empty($equipos)): ?>
            <div class="alert alert-warning">No hay equipos activos registrados en el sistema.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Ubicación Actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($equipos as $eq): ?>
                        <tr>
                            <td><?= htmlspecialchars($eq->id_equipo) ?></td>
                            <td><?= htmlspecialchars($eq->nombre) ?></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($eq->ubicacion) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>