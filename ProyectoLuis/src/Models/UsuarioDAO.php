<?php
include_once(__DIR__ . '/../db/database.php');

class UsuariosDAO {
    private $dbh;

    public function __construct() {
        $this->dbh = Database::open_connection();
    }

    public function getAllUsers() {
        try {
            $stmt = $this->dbh->prepare("
                SELECT 
                    id_usuario, 
                    nombre, 
                    username,
                    email, 
                    rol, 
                    fecha_registro 
                FROM usuarios
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Error al recuperar usuarios: " . $e->getMessage());
            return [];
        }
    }

    public function addUser($nombre, $username, $email, $password, $rol='profesor') {
        try {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $this->dbh->prepare("
                INSERT INTO usuarios (nombre, username, email, password_hash, rol, fecha_registro) 
                VALUES (:nombre, :username, :email, :password, :rol, NOW())
            ");
            
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password_hashed);
            $stmt->bindParam(':rol', $rol);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al añadir usuario: " . $e->getMessage());
            return false;
        }
    }

    public function autenticarUsuario($username, $password) {
        try {
            $stmt = $this->dbh->prepare("
                SELECT id_usuario AS id, username, email, rol, password_hash 
                FROM usuarios 
                WHERE username = :username AND activo = 1
            ");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            $usuario = $stmt->fetch(PDO::FETCH_OBJ);
            
            if (!$usuario) {
                return false;
            }
            
            if (password_verify($password, $usuario->password_hash)) {
                return $usuario;
            }
            
            return false;
        } catch (PDOException $e) {
            error_log("Error en la autenticación: " . $e->getMessage());
            return false;
        }
    }

    public function updateUserRole($id_usuario, $nuevo_rol) {
        try {
            $stmt = $this->dbh->prepare("
                UPDATE usuarios SET rol = :rol WHERE id_usuario = :id
            ");
            $stmt->bindParam(':rol', $nuevo_rol);
            $stmt->bindParam(':id', $id_usuario);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar rol de usuario: " . $e->getMessage());
            return false;
        }
    }

    public function deleteUser($id_usuario) {
        try {
            $stmt = $this->dbh->prepare("
                DELETE FROM usuarios WHERE id_usuario = :id
            ");
            $stmt->bindParam(':id', $id_usuario);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar usuario: " . $e->getMessage());
            return false;
        }
    }

    public function checkUserExists($username, $email) {
        try {
            $stmt = $this->dbh->prepare("
                SELECT COUNT(*) FROM usuarios 
                WHERE username = :username OR email = :email
            ");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar usuario existente: " . $e->getMessage());
            return false;
        }
    }
}
?>