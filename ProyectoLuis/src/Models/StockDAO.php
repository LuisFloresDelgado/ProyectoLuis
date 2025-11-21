<?php
require_once 'db/database.php';

class StockDAO {

    public function getAllConsumibles() {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    id_consumible, 
                    nombre, 
                    referencia,
                    stock_actual, 
                    stock_minimo, 
                    proveedor, 
                    precio,
                    CASE 
                        WHEN stock_actual < stock_minimo THEN 'BAJO'
                        WHEN stock_actual = stock_minimo THEN 'CRÍTICO'
                        ELSE 'OK'
                    END AS estado_stock
                FROM consumibles 
                ORDER BY nombre
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al listar consumibles: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }

    public function getAlertasBajoMinimo() {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    nombre, 
                    stock_actual, 
                    stock_minimo,
                    (stock_minimo - stock_actual) AS deficit
                FROM consumibles 
                WHERE stock_actual < stock_minimo 
                ORDER BY deficit DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al generar alertas: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }

    public function actualizarStock($id_consumible, $nueva_cantidad) {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                UPDATE consumibles 
                SET stock_actual = stock_actual + :cantidad 
                WHERE id_consumible = :id
            ");
            $stmt->bindParam(':cantidad', $nueva_cantidad, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id_consumible, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar stock: " . $e->getMessage());
            return false;
        } finally {
            Database::close_connection();
        }
    }

    public function crearPeticion($id_consumible, $id_usuario, $cantidad, $justificacion = '') {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                INSERT INTO peticiones_stock 
                (id_consumible, id_usuario, cantidad_solicitada, estado, justificacion, fecha_peticion)
                VALUES (:id_consumible, :id_usuario, :cantidad, 'Solicitada', :justificacion, NOW())
            ");
            $stmt->bindParam(':id_consumible', $id_consumible, PDO::PARAM_INT);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
            $stmt->bindParam(':justificacion', $justificacion);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al crear petición: " . $e->getMessage());
            return false;
        } finally {
            Database::close_connection();
        }
    }

    public function getPeticionesUsuario($id_usuario) {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    p.id_peticion,
                    c.nombre AS consumible,
                    p.cantidad_solicitada,
                    p.estado,
                    p.justificacion,
                    p.fecha_peticion,
                    p.fecha_aprobacion
                FROM peticiones_stock p
                JOIN consumibles c ON p.id_consumible = c.id_consumible
                WHERE p.id_usuario = :id_usuario
                ORDER BY p.fecha_peticion DESC
            ");
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al listar peticiones del usuario: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }

    public function getTodasPeticiones() {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    p.id_peticion,
                    c.nombre AS consumible,
                    u.nombre AS solicitante,
                    p.cantidad_solicitada,
                    p.estado,
                    p.justificacion,
                    p.fecha_peticion,
                    p.fecha_aprobacion
                FROM peticiones_stock p
                JOIN consumibles c ON p.id_consumible = c.id_consumible
                JOIN usuarios u ON p.id_usuario = u.id_usuario
                ORDER BY 
                    FIELD(p.estado, 'Solicitada', 'Aprobada', 'Comprada', 'Recibida', 'Rechazada'),
                    p.fecha_peticion DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al listar todas las peticiones: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }

    public function cambiarEstadoPeticion($id_peticion, $nuevo_estado) {
        $pdo = Database::open_connection();
        try {
            $fecha_aprobacion = in_array($nuevo_estado, ['Aprobada', 'Rechazada']) ? 'NOW()' : 'NULL';
            
            $stmt = $pdo->prepare("
                UPDATE peticiones_stock 
                SET estado = :estado, 
                    fecha_aprobacion = $fecha_aprobacion
                WHERE id_peticion = :id
            ");
            $stmt->bindParam(':estado', $nuevo_estado);
            $stmt->bindParam(':id', $id_peticion, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al cambiar estado de petición: " . $e->getMessage());
            return false;
        } finally {
            Database::close_connection();
        }
    }
}
?>