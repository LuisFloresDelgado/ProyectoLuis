<?php
// Views/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIGEM - Sistema de Gestión de Equipos</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content-wrapper {
            flex: 1;
            padding-top: 20px;
            padding-bottom: 80px;
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid container">
        <a class="navbar-brand fs-4" href="index.php?ruta=dashboard">
            <i class="bi bi-laptop"></i> SIGEM 
            <small class="fw-light ms-2">Gestor de Equipos</small>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php include('menu.php'); ?>
                <?php endif; ?>
            </ul>
        </div>

        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">
                <i class="bi bi-person-circle"></i> 
                <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Usuario') ?></strong>
                <span class="badge bg-primary ms-1"><?= strtoupper($_SESSION['user_rol'] ?? 'INVITADO') ?></span>
            </span>
            <a href="index.php?ruta=logout" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
            </a>
        </div>
        <?php endif; ?>
    </div>
</nav>

<div class="container content-wrapper">