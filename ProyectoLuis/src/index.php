<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'Controllers/LoginController.php';
require_once 'Controllers/EquipoController.php';
require_once 'Controllers/MantenimientoController.php';
require_once 'Controllers/StockController.php';
// 4. OBTENER LA RUTA desde la URL
$ruta = $_GET['ruta'] ?? 'login'; 

//Comprueba si el usuario ha iniciado sesión.
//Si no, lo redirige al login.

function verificarSesion() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?ruta=login&error=Debes iniciar sesión');
        exit;
    }
}


 // Comprueba si el usuario tiene el rol adecuado.
 
function verificarRol($roles_permitidos = []) {
    verificarSesion(); // Primero verificar que esté logueado
    
    $rol_usuario = $_SESSION['user_rol'] ?? 'invitado';
    
    if (!in_array($rol_usuario, $roles_permitidos)) {
        header('Location: index.php?ruta=dashboard&error=No tienes permisos');
        exit;
    }
}

/**
 * ROUTER PRINCIPAL
 * Aquí decidimos qué hacer según la ruta solicitada.
 */

switch ($ruta) {
    
    // ==========================================
    // RUTAS PÚBLICAS (sin necesidad de login)
    // ==========================================
    
    case 'login':
        // Mostrar el formulario de login
        $controller = new LoginController();
        $controller->verForm();
        break;
    
    case 'autenticacion':
        // Procesar el login (verificar usuario y contraseña)
        $controller = new LoginController();
        $controller->autenticacion();
        break;
    
    case 'logout':
        // Cerrar sesión
        $controller = new LoginController();
        $controller->logout();
        break;
    
    // ==========================================
    // RUTAS PROTEGIDAS - DASHBOARD
    // ==========================================
    
    case 'dashboard':
        verificarSesion(); // Solo usuarios logueados
        $controller = new EquipoController();
        $controller->dashboard();
        break;
    
    // ==========================================
    // GESTIÓN DE EQUIPOS
    // ==========================================
    
    case 'equipos':
        // Solo administradores y técnicos pueden gestionar equipos
        verificarRol(['administrador', 'tecnico']);
        $controller = new EquipoController();
        $controller->gestionEquipos();
        break;
    
    case 'moverEquipoAction':
        // Mover un equipo (con auditoría automática)
        verificarRol(['administrador', 'tecnico']);
        $controller = new EquipoController();
        $controller->moverEquipoAction();
        break;
    
    case 'historialEquipo':
        // Ver el historial de movimientos (auditoría)
        verificarRol(['administrador', 'tecnico']);
        $controller = new EquipoController();
        $controller->verHistorial();
        break;
    
    // ==========================================
    // GESTIÓN DE MANTENIMIENTOS
    // ==========================================
    
    case 'mantenimientos':
        verificarRol(['administrador', 'tecnico']);
        $controller = new MantenimientoController();
        $controller->listaMantenimientos();
        break;
    
    case 'cambiarEstadoMantenimiento':
        verificarRol(['administrador', 'tecnico']);
        $controller = new MantenimientoController();
        $controller->cambiarEstadoAction();
        break;
    
    // ==========================================
    // GESTIÓN DE STOCK
    // ==========================================
    
    case 'stock':
        verificarRol(['administrador']); // Solo administradores
        $controller = new StockController();
        $controller->listarStock();
        break;
    
    case 'actualizarStockAction':
        verificarRol(['administrador']);
        $controller = new StockController();
        $controller->actualizarStockAction();
        break;
    
    case 'misPeticiones':
        verificarSesion();
        $controller = new StockController();
        $controller->misPeticiones();
        break;
    
    case 'crearPeticionStock':
        verificarSesion();
        $controller = new StockController();
        $controller->crearPeticionAction();
        break;
    
    case 'peticionesStock':
        verificarRol(['administrador']);
        $controller = new StockController();
        $controller->peticionesStock();
        break;
    
    case 'cambiarEstadoPeticion':
        verificarRol(['administrador']);
        $controller = new StockController();
        $controller->cambiarEstadoPeticionAction();
        break;
    
    // ==========================================
    // RUTA NO ENCONTRADA (404)
    // ==========================================
    
    default:
        // Si la ruta no existe, redirigir
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?ruta=dashboard');
        } else {
            header('Location: index.php?ruta=login');
        }
        exit;
}

?>