<?php
require_once 'db/database.php';

class MantenimientoDAO {

    public function getExpedientes() {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    m.id_mantenimiento, 
                    e.nombre AS equipo, 
                    e.ubicacion,
                    m.fecha_apertura, 
                    m.estado, 
                    m.prioridad,
                    u.nombre AS tecnico_asignado, 
                    m.descripcion_falla,
                    DATEDIFF(NOW(), m.fecha_apertura) AS dias_abierto
                FROM mantenimientos m
                JOIN equipos e ON m.id_equipo = e.id_equipo
                LEFT JOIN usuarios u ON m.id_tecnico = u.id_usuario
                ORDER BY 
                    FIELD(m.estado, 'En Curso', 'Pendiente', 'Finalizado', 'Cancelado'),
                    FIELD(m.prioridad, 'Crítica', 'Alta', 'Media', 'Baja'),
                    m.fecha_apertura DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al listar mantenimientos: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }

    public function getMantenimientosRecientes($limite = 5) {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    m.id_mantenimiento,
                    e.nombre AS equipo,
                    m.descripcion_falla,
                    m.estado,
                    m.fecha_apertura
                FROM mantenimientos m
                JOIN equipos e ON m.id_equipo = e.id_equipo
                WHERE m.estado IN ('Pendiente', 'En Curso')
                ORDER BY m.fecha_apertura DESC
                LIMIT :limite
            ");
            $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al listar mantenimientos recientes: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }

    public function updateEstado($id_mantenimiento, $nuevo_estado) {
        $pdo = Database::open_connection();
        try {
            $fecha_cierre = ($nuevo_estado === 'Finalizado' || $nuevo_estado === 'Cancelado') ? 'NOW()' : 'NULL';
            
            $stmt = $pdo->prepare("
                UPDATE mantenimientos 
                SET estado = :estado, 
                    fecha_cierre = $fecha_cierre 
                WHERE id_mantenimiento = :id
            ");
            $stmt->bindParam(':estado', $nuevo_estado);
            $stmt->bindParam(':id', $id_mantenimiento);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar estado: " . $e->getMessage());
            return false;
        } finally {
            Database::close_connection();
        }
    }

    public function asignarTecnico($id_mantenimiento, $id_tecnico) {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                UPDATE mantenimientos 
                SET id_tecnico = :id_tecnico,
                    estado = 'En Curso'
                WHERE id_mantenimiento = :id
            ");
            $stmt->bindParam(':id_tecnico', $id_tecnico);
            $stmt->bindParam(':id', $id_mantenimiento);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al asignar técnico: " . $e->getMessage());
            return false;
        } finally {
            Database::close_connection();
        }
    }
}
?>