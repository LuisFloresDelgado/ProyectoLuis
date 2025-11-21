<?php 
// Views/login.php
// Variables pasadas desde el controlador vía View::show()
$error_login = $error_login ?? null; 
$success_msg = $success_msg ?? null; 
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h3 class="mb-0">Bienvenido al SIGEM</h3>
            </div>
            <div class="card-body">
                <p class="text-center text-muted">Inicia sesión en tu cuenta</p>
                
                <?php if ($error_login): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error_login; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success_msg): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>
                
                <form action="index.php?ruta=autenticacion" method="POST">
                    
                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold">Nombre de Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text">👤</span>
                            <input type="text" 
                                   class="form-control" 
                                   id="username" 
                                   name="username" 
                                   placeholder="Introduce tu usuario" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text">🔒</span>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Contraseña" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Iniciar Sesión</button>
                    </div>
                </form>
                
            </div>
            <div class="card-footer text-center">
                <a href="#" class="text-muted small">¿Problemas de acceso? Contacta con el administrador</a>
            </div>
        </div>
        
    </div>
</div>