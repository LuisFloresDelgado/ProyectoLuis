<?php
require_once 'db/database.php';

class EquipoDAO {

    public function getEquiposDisponibles() {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    e.id_equipo, 
                    e.nombre, 
                    e.ubicacion, 
                    e.estado,
                    e.modelo,
                    e.tipo_equipo,
                    u.nombre AS responsable
                FROM equipos e
                LEFT JOIN usuarios u ON e.id_responsable = u.id_usuario
                WHERE e.activo = 1 
                ORDER BY e.ubicacion, e.nombre
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al listar equipos: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }

    public function getEstadisticas() {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    COUNT(*) as total_equipos,
                    SUM(CASE WHEN estado = 'operativo' THEN 1 ELSE 0 END) as equipos_operativos,
                    SUM(CASE WHEN estado = 'en_reparacion' THEN 1 ELSE 0 END) as equipos_reparacion,
                    (SELECT COUNT(*) FROM mantenimientos WHERE estado IN ('Pendiente', 'En Curso')) as mantenimientos_activos
                FROM equipos 
                WHERE activo = 1
            ");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al obtener estadísticas: " . $e->getMessage());
            return (object)[
                'total_equipos' => 0,
                'equipos_operativos' => 0,
                'equipos_reparacion' => 0,
                'mantenimientos_activos' => 0
            ];
        } finally {
            Database::close_connection();
        }
    }

    public function moverEquipoConTransaccion($id_equipo, $nueva_ubicacion, $id_usuario_auditor) {
        $pdo = Database::open_connection();
        $pdo->beginTransaction();

        try {
            $pdo->exec("SET @user_id_sigem = $id_usuario_auditor;");

            $stmt = $pdo->prepare("UPDATE equipos SET ubicacion = :nueva_ubicacion WHERE id_equipo = :id");
            $stmt->bindParam(':nueva_ubicacion', $nueva_ubicacion);
            $stmt->bindParam(':id', $id_equipo);
            $stmt->execute();

            $pdo->commit();
            return true;

        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Transacción fallida al mover equipo: " . $e->getMessage());
            return false;
        } finally {
            Database::close_connection();
        }
    }

    public function getHistorialMovimientos() {
        $pdo = Database::open_connection();
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    h.id_historial, 
                    h.id_equipo, 
                    e.nombre AS nombre_equipo,
                    h.ubicacion_anterior, 
                    h.ubicacion_nueva, 
                    h.fecha_movimiento, 
                    u.nombre AS usuario_auditor 
                FROM historial_auditoria h
                JOIN equipos e ON h.id_equipo = e.id_equipo
                JOIN usuarios u ON h.id_usuario = u.id_usuario 
                ORDER BY h.fecha_movimiento DESC
                LIMIT 100
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al consultar historial: " . $e->getMessage());
            return [];
        } finally {
            Database::close_connection();
        }
    }
}
?>