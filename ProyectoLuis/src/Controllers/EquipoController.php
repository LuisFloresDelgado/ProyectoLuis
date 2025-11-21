<?php
// Controllers/EquipoController.php

require_once 'Models/EquipoDAO.php'; 
require_once 'Models/StockDAO.php';
require_once 'Models/MantenimientoDAO.php';
require_once 'Views/Views.php';

class EquipoController {

    private $equipoDAO;
    private $stockDAO;
    private $mantenimientoDAO;

    public function __construct() {
        $this->equipoDAO = new EquipoDAO();
        $this->stockDAO = new StockDAO();
        $this->mantenimientoDAO = new MantenimientoDAO();
    }

    public function dashboard() {
        $estadisticas = $this->equipoDAO->getEstadisticas();
        $alertas_stock = $this->stockDAO->getAlertasBajoMinimo();
        $mantenimientos_recientes = $this->mantenimientoDAO->getMantenimientosRecientes(5);
        
        $data = [
            'estadisticas' => $estadisticas,
            'alertas_stock' => $alertas_stock,
            'mantenimientos_recientes' => $mantenimientos_recientes
        ];
        
        View::show('dashboard', $data);
    }
    
    public function gestionEquipos() {
        $equipos = $this->equipoDAO->getEquiposDisponibles();
        
        $data = ['equipos' => $equipos];
        
        View::show('GestionEquipos', $data); 
    }

    public function moverEquipoAction() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?ruta=login');
            exit;
        }

        $id_equipo = filter_input(INPUT_POST, 'id_equipo', FILTER_VALIDATE_INT);
        $nueva_ubicacion = filter_input(INPUT_POST, 'nueva_ubicacion', FILTER_SANITIZE_SPECIAL_CHARS);
        $id_usuario = $_SESSION['user_id']; 

        if (!$id_equipo || empty($nueva_ubicacion)) {
            header('Location: index.php?ruta=equipos&error=Datos incompletos');
            exit;
        }

        if ($this->equipoDAO->moverEquipoConTransaccion($id_equipo, $nueva_ubicacion, $id_usuario)) {
            header('Location: index.php?ruta=equipos&msg=Movimiento registrado y auditado correctamente');
        } else {
            header('Location: index.php?ruta=equipos&error=Error al mover el equipo');
        }
        exit;
    }

    public function verHistorial() {
        $historial = $this->equipoDAO->getHistorialMovimientos();
        
        $data = ['historial' => $historial];
        
        View::show('HistorialEquipos', $data);
    }
}
?>