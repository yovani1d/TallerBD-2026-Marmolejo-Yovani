<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}
require_once 'conexion.php';

$mensaje = '';

// INSERTAR NUEVO SOLICITANTE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    try {
        $stmt = $pdo->prepare("INSERT INTO solicitantes (num_empleado, nombre_completo, departamento, activo) VALUES (?, ?, ?, 1)");
        $stmt->execute([
            trim($_POST['num_empleado']),
            trim($_POST['nombre_completo']),
            trim($_POST['departamento'])
        ]);
        $mensaje = "Solicitante registrado correctamente.";
    } catch (PDOException $e) {
        $mensaje = "Error: El número de empleado ya existe.";
    }
}

// CAMBIAR ESTATUS (ACTIVO / INACTIVO)
if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE solicitantes SET activo = IF(activo = 1, 0, 1) WHERE id_solicitante = ?");
    $stmt->execute([$_GET['toggle']]);
    $mensaje = "Estatus del solicitante actualizado.";
}

// ELIMINAR SOLICITANTE
if (isset($_GET['eliminar'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM solicitantes WHERE id_solicitante = ?");
        $stmt->execute([$_GET['eliminar']]);
        $mensaje = "Solicitante eliminado correctamente.";
    } catch (PDOException $e) {
        $mensaje = "No se puede eliminar: tiene préstamos registrados en el historial.";
    }
}

$solicitantes = $pdo->query("SELECT * FROM solicitantes ORDER BY id_solicitante DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Solicitantes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header style="padding: 15px 25px; background: #1e293b; color: white; display: flex; justify-content: space-between; align-items: center;">
        <h1>Gestión de Solicitantes</h1>
        <nav>
            <a href="dashboard.php" style="color: white; margin-right: 15px;">Inicio</a>
            <a href="equipos.php" style="color: white; margin-right: 15px;">Equipos</a>
            <a href="solicitantes.php" style="color: white; margin-right: 15px;">Solicitantes</a>
            <a href="prestamos.php" style="color: white; margin-right: 15px;">Préstamos</a>
            <a href="consultas.php" style="color: white; margin-right: 15px;">Consultas JOIN</a>
            <a href="logout.php" style="color: #fca5a5;">Salir</a>
        </nav>
    </header>
    <main style="padding: 25px; max-width: 1100px; margin: auto;">
        <?php if ($mensaje): ?>
            <p style="padding: 10px; background: #dcfce7; color: #166534; border-radius: 4px;"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <h3>Registrar Nuevo Solicitante</h3>
        <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 6px;">
            <input type="hidden" name="accion" value="crear">
            <input type="text" name="num_empleado" placeholder="Núm. Empleado (ej. EMP-104)" required>
            <input type="text" name="nombre_completo" placeholder="Nombre completo" required>
            <input type="text" name="departamento" placeholder="Departamento / Área" required>
            <button type="submit">Guardar Solicitante</button>
        </form>

        <h3>Directorio de Solicitantes</h3>
        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead style="background: #e2e8f0;">
                <tr>
                    <th>ID</th>
                    <th>Núm. Empleado</th>
                    <th>Nombre Completo</th>
                    <th>Departamento</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($solicitantes as $sol): ?>
                <tr>
                    <td><?= $sol['id_solicitante'] ?></td>
                    <td><?= htmlspecialchars($sol['num_empleado']) ?></td>
                    <td><?= htmlspecialchars($sol['nombre_completo']) ?></td>
                    <td><?= htmlspecialchars($sol['departamento']) ?></td>
                    <td><?= $sol['activo'] ? 'Activo' : 'Inactivo' ?></td>
                    <td>
                        <a href="solicitantes.php?toggle=<?= $sol['id_solicitante'] ?>" style="margin-right: 10px;">Cambiar Estatus</a>
                        <a href="solicitantes.php?eliminar=<?= $sol['id_solicitante'] ?>" onclick="return confirm('¿Eliminar solicitante?');" style="color: #dc2626;">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>