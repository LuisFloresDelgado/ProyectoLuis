<?php
// Views/menu.php

$rol = $_SESSION['user_rol'] ?? 'invitado';
?>

<li class="nav-item">
    <a class="nav-link" href="index.php?ruta=dashboard">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
</li>

<?php if ($rol === 'administrador' || $rol === 'tecnico'): ?>
    <li class="nav-item">
        <a class="nav-link" href="index.php?ruta=equipos">
            <i class="bi bi-laptop"></i> Gestión Equipos
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="index.php?ruta=mantenimientos">
            <i class="bi bi-tools"></i> Mantenimiento
        </a>
    </li>
<?php endif; ?>

<?php if ($rol === 'administrador'): ?>
    <li class="nav-item">
        <a class="nav-link" href="index.php?ruta=stock">
            <i class="bi bi-box-seam"></i> Stock
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="index.php?ruta=peticionesStock">
            <i class="bi bi-cart-check"></i> Peticiones
        </a>
    </li>
<?php endif; ?>

<?php if ($rol === 'profesor' || $rol === 'tecnico'): ?>
    <li class="nav-item">
        <a class="nav-link" href="index.php?ruta=misPeticiones">
            <i class="bi bi-cart-plus"></i> Mis Peticiones
        </a>
    </li>
<?php endif; ?>