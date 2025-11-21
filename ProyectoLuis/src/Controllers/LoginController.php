<?php
// Controllers/LoginController.php

require_once 'Views/Views.php'; 
require_once 'Models/UsuarioDAO.php'; 

class LoginController {

    private $usuarioDAO;

    public function __construct() {
        $this->usuarioDAO = new UsuariosDAO(); 
    }

    public function verForm() {
        $data = [];
        
        if (isset($_GET['error'])) {
            $data['error_login'] = htmlspecialchars($_GET['error']);
        }
        if (isset($_GET['msg'])) {
            $data['success_msg'] = htmlspecialchars($_GET['msg']);
        }
        
        View::show('login', $data); 
    }

    public function autenticacion() {
        
        if (!isset($_POST['username']) || !isset($_POST['password'])) {
            header('Location: index.php?ruta=login&error=Faltan credenciales');
            exit;
        }

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            header('Location: index.php?ruta=login&error=Usuario y contraseña obligatorios');
            exit;
        }
        
        $usuario = $this->usuarioDAO->autenticarUsuario($username, $password);

        if ($usuario) {
            $_SESSION['user_id'] = $usuario->id;
            $_SESSION['username'] = $usuario->username;
            $_SESSION['user_rol'] = $usuario->rol;
            
            header('Location: index.php?ruta=dashboard');
            exit;

        } else {
            header('Location: index.php?ruta=login&error=Credenciales incorrectas');
            exit;
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        
        header('Location: index.php?ruta=login&msg=Sesión cerrada correctamente');
        exit;
    }
}
?>