<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Hashes SIGEM</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 900px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #333; color: white; }
        textarea { width: 100%; padding: 10px; font-family: monospace; font-size: 11px; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔐 Hashes Generados para SIGEM</h2>
        
        <?php
        $usuarios = [
            'admin' => 'Admin@123',
            'jperez' => 'Tecnic#1a',
            'mgarcia' => 'Profe_123',
            'clopez' => 'Tecnic#2a'
        ];
        ?>
        
        <table>
            <tr>
                <th>Usuario</th>
                <th>Contraseña</th>
                <th>Hash</th>
            </tr>
            <?php foreach ($usuarios as $user => $pass): ?>
                <?php $hash = password_hash($pass, PASSWORD_DEFAULT); ?>
                <tr>
                    <td><strong><?php echo $user; ?></strong></td>
                    <td><code><?php echo $pass; ?></code></td>
                    <td style="font-size: 10px; word-break: break-all;"><?php echo $hash; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        
        <h3>📋 SQL Completo - Copia y pega en HeidiSQL:</h3>
        <textarea rows="15" onclick="this.select()">USE gestor_equipos;

<?php foreach ($usuarios as $user => $pass): ?>
<?php $hash = password_hash($pass, PASSWORD_DEFAULT); ?>
UPDATE usuarios SET password_hash = '<?php echo $hash; ?>' WHERE username = '<?php echo $user; ?>';
<?php endforeach; ?>

-- Verificar
SELECT username, rol FROM usuarios;
</textarea>
        
        <br><br>
        <p style="color: red; font-weight: bold;">⚠️ IMPORTANTE: Después de copiar el SQL, BORRA ESTE ARCHIVO por seguridad.</p>
    </div>
</body>
</html>