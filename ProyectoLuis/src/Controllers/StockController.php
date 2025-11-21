<?php
// Controllers/StockController.php

require_once 'Models/StockDAO.php'; 
require_once 'Views/Views.php';

class StockController {

    private $stockDAO;

    public function __construct() {
        $this->stockDAO = new StockDAO();
    }

    public function listarStock() {
        $consumibles = $this->stockDAO->getAllConsumibles();
        $alertas = $this->stockDAO->getAlertasBajoMinimo();
        
        $data = [
            'consumibles' => $consumibles,
            'alertas' => $alertas
        ];
        
        View::show('stock', $data);
    }

    public function actualizarStockAction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?ruta=stock');
            exit;
        }

        $id_consumible = filter_input(INPUT_POST, 'id_consumible', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

        if (!$id_consumible || $cantidad === false) {
            header('Location: index.php?ruta=stock&error=Datos incompletos');
            exit;
        }

        if ($this->stockDAO->actualizarStock($id_consumible, $cantidad)) {
            header('Location: index.php?ruta=stock&msg=Stock actualizado correctamente');
        } else {
            header('Location: index.php?ruta=stock&error=Error al actualizar el stock');
        }
        exit;
    }

    public function misPeticiones() {
        $id_usuario = $_SESSION['user_id'];
        $peticiones = $this->stockDAO->getPeticionesUsuario($id_usuario);
        $consumibles = $this->stockDAO->getAllConsumibles();
        
        $data = [
            'peticiones' => $peticiones,
            'consumibles' => $consumibles
        ];
        
        View::show('misPeticiones', $data);
    }

    public function crearPeticionAction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?ruta=misPeticiones');
            exit;
        }

        $id_consumible = filter_input(INPUT_POST, 'id_consumible', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
        $justificacion = filter_input(INPUT_POST, 'justificacion', FILTER_SANITIZE_SPECIAL_CHARS);
        $id_usuario = $_SESSION['user_id'];

        if (!$id_consumible || !$cantidad || $cantidad <= 0) {
            header('Location: index.php?ruta=misPeticiones&error=Datos incompletos o cantidad inválida');
            exit;
        }

        if ($this->stockDAO->crearPeticion($id_consumible, $id_usuario, $cantidad, $justificacion)) {
            header('Location: index.php?ruta=misPeticiones&msg=Petición creada correctamente');
        } else {
            header('Location: index.php?ruta=misPeticiones&error=Error al crear la petición');
        }
        exit;
    }

    public function peticionesStock() {
        $peticiones = $this->stockDAO->getTodasPeticiones();
        
        $data = ['peticiones' => $peticiones];
        
        View::show('peticionesStock', $data);
    }

    public function cambiarEstadoPeticionAction() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?ruta=peticionesStock');
            exit;
        }

        $id_peticion = filter_input(INPUT_POST, 'id_peticion', FILTER_VALIDATE_INT);
        $nuevo_estado = filter_input(INPUT_POST, 'nuevo_estado', FILTER_SANITIZE_SPECIAL_CHARS);

        if (!$id_peticion || empty($nuevo_estado)) {
            header('Location: index.php?ruta=peticionesStock&error=Datos incompletos');
            exit;
        }

        $estados_validos = ['Solicitada', 'Aprobada', 'Comprada', 'Recibida', 'Rechazada'];
        if (!in_array($nuevo_estado, $estados_validos)) {
            header('Location: index.php?ruta=peticionesStock&error=Estado no válido');
            exit;
        }

        if ($this->stockDAO->cambiarEstadoPeticion($id_peticion, $nuevo_estado)) {
            header('Location: index.php?ruta=peticionesStock&msg=Estado actualizado correctamente');
        } else {
            header('Location: index.php?ruta=peticionesStock&error=Error al actualizar el estado');
        }
        exit;
    }
}
?>