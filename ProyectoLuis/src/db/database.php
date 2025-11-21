<?php

class Database {
    private static $host = 'mariadb';        
    private static $dbname = 'gestor_equipos'; // ¡CORREGIDO!
    private static $user = 'usuario';         
    private static $pass = '1234';       
    private static $connection = null;

    // Método para abrir la conexión
    public static function open_connection() {
        if (self::$connection === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4";
                self::$connection = new PDO($dsn, self::$user, self::$pass);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
        return self::$connection;
    }

    // Método para cerrar la conexión
    public static function close_connection() {
        self::$connection = null;
    }
}

?>