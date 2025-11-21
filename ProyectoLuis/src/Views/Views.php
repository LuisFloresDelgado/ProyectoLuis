<?php
// Views/Views.php

class View {
    
    public static function show($viewName, $data=null) {
        
        // Extrae los datos para que estén disponibles en las vistas
        if (is_array($data)) {
            extract($data); 
        }
        
        // Ruta a la vista específica (ej: 'Views/login.php')
        $viewPath = 'Views/' . $viewName . '.php';
        
        if (file_exists($viewPath)) {
            // Las inclusiones de header y footer son correctas desde la raíz
            include_once("Views/header.php"); 
            include($viewPath);
            include_once("Views/footer.php"); 
        } else {
            // Si la vista no existe, carga una vista de error (o una genérica)
            include_once("Views/header.php");
            echo '<div class="container content-wrapper"><div class="alert alert-danger mt-4"><strong>⚠️ Error Crítico:</strong> Vista \'' . $viewName . '\' no encontrada.</div></div>';
            include_once("Views/footer.php");
        }
    }
}
?>