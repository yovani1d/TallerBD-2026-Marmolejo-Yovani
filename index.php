<?php
session_start();
require_once 'conexion.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios_sistema WHERE username = ? AND activo = 1");
    $stmt->execute([$username]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password_hash'])) {
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Control de Préstamos Tecnológicos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="contenedor-login" style="max-width: 400px; margin: 80px auto; padding: 24px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h2>Control de Préstamos</h2>
        <p>Inicia sesión con tu cuenta del sistema</p>
        <?php if ($error): ?>
            <p style="color: #b91c1c; background: #fee2e2; padding: 10px; border-radius: 4px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="POST" action="index.php">
            <div style="margin-bottom: 12px;">
                <label>Usuario:</label><br>
                <input type="text" name="username" required placeholder="Ej. admin" style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 16px;">
                <label>Contraseña:</label><br>
                <input type="password" name="password" required placeholder="Ej. password" style="width: 100%; padding: 8px;">
            </div>
            <button type="submit" style="width: 100%; padding: 10px; cursor: pointer;">Ingresar al Sistema</button>
        </form>
        <p style="font-size: 0.85em; color: #666; margin-top: 15px;">Demo: usuario <strong>admin</strong> / contraseña <strong>password</strong></p>
    </main>
</body>
</html>