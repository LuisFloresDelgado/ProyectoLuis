<?php
// Controllers/MantenimientoController.php

require_once 'Models/MantenimientoDAO.php'; 
require_once 'Views/Views.php';

class MantenimientoController {

    private $mantenimientoDAO;

    public function __construct() {
        $this->mantenimientoDAO = new MantenimientoDAO();
    }

    public function listaMantenimientos() {
        $expedientes = $this->mantenimientoDAO->getExpedientes(); 
        
        $data = ['expedientes' => $expedientes];
        
        View::show('mantenimiento', $data);
    }

    public function cambiarEstadoAction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?ruta=mantenimientos');
            exit;
        }

        $id_mantenimiento = filter_input(INPUT_POST, 'id_mantenimiento', FILTER_VALIDATE_INT);
        $nuevo_estado = filter_input(INPUT_POST, 'nuevo_estado', FILTER_SANITIZE_SPECIAL_CHARS);

        if (!$id_mantenimiento || empty($nuevo_estado)) {
            header('Location: index.php?ruta=mantenimientos&error=Datos incompletos');
            exit;
        }

        $estados_validos = ['Pendiente', 'En Curso', 'Finalizado', 'Cancelado'];
        if (!in_array($nuevo_estado, $estados_validos)) {
            header('Location: index.php?ruta=mantenimientos&error=Estado no válido');
            exit;
        }

        if ($this->mantenimientoDAO->updateEstado($id_mantenimiento, $nuevo_estado)) {
            header('Location: index.php?ruta=mantenimientos&msg=Estado actualizado correctamente');
        } else {
            header('Location: index.php?ruta=mantenimientos&error=Error al actualizar el estado');
        }
        exit;
    }

    public function asignarTecnicoAction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?ruta=mantenimientos');
            exit;
        }

        $id_mantenimiento = filter_input(INPUT_POST, 'id_mantenimiento', FILTER_VALIDATE_INT);
        $id_tecnico = $_SESSION['user_id'];

        if (!$id_mantenimiento) {
            header('Location: index.php?ruta=mantenimientos&error=Datos incompletos');
            exit;
        }

        if ($this->mantenimientoDAO->asignarTecnico($id_mantenimiento, $id_tecnico)) {
            header('Location: index.php?ruta=mantenimientos&msg=Te has asignado correctamente al mantenimiento');
        } else {
            header('Location: index.php?ruta=mantenimientos&error=Error al asignarte');
        }
        exit;
    }
}
?>