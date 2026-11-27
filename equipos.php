<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}
require_once 'conexion.php';

$mensaje = '';

// INSERTAR NUEVO EQUIPO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $stmt = $pdo->prepare("INSERT INTO equipos (codigo_inventario, descripcion, marca_modelo, id_categoria, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        trim($_POST['codigo_inventario']),
        trim($_POST['descripcion']),
        trim($_POST['marca_modelo']),
        $_POST['id_categoria'],
        $_POST['estado']
    ]);
    $mensaje = "Equipo registrado correctamente.";
}

// ACTUALIZAR ESTADO DEL EQUIPO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'actualizar_estado') {
    $stmt = $pdo->prepare("UPDATE equipos SET estado = ? WHERE id_equipo = ?");
    $stmt->execute([$_POST['estado'], $_POST['id_equipo']]);
    $mensaje = "Estado del equipo actualizado.";
}

// ELIMINAR EQUIPO (si no tiene préstamos asociados)
if (isset($_GET['eliminar'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM equipos WHERE id_equipo = ?");
        $stmt->execute([$_GET['eliminar']]);
        $mensaje = "Equipo eliminado correctamente.";
    } catch (PDOException $e) {
        $mensaje = "No se puede eliminar: el equipo tiene historial de préstamos.";
    }
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
$equipos = $pdo->query("
    SELECT e.*, c.nombre AS categoria_nombre
    FROM equipos e
    INNER JOIN categorias c ON e.id_categoria = c.id_categoria
    ORDER BY e.id_equipo DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Equipos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header style="padding: 15px 25px; background: #1e293b; color: white; display: flex; justify-content: space-between; align-items: center;">
        <h1>Gestión de Equipos</h1>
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

        <h3>Registrar Nuevo Equipo</h3>
        <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 6px;">
            <input type="hidden" name="accion" value="crear">
            <input type="text" name="codigo_inventario" placeholder="Código (ej. INV-2026-005)" required>
            <input type="text" name="descripcion" placeholder="Descripción" required>
            <input type="text" name="marca_modelo" placeholder="Marca y Modelo" required>
            <select name="id_categoria" required>
                <option value="">Selecciona categoría...</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="estado">
                <option value="disponible">Disponible</option>
                <option value="mantenimiento">Mantenimiento</option>
                <option value="baja">Baja</option>
            </select>
            <button type="submit">Guardar Equipo</button>
        </form>

        <h3>Inventario de Equipos (Consulta con INNER JOIN)</h3>
        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead style="background: #e2e8f0;">
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Marca/Modelo</th>
                    <th>Categoría</th>
                    <th>Estado (Actualizar)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipos as $eq): ?>
                <tr>
                    <td><?= $eq['id_equipo'] ?></td>
                    <td><?= htmlspecialchars($eq['codigo_inventario']) ?></td>
                    <td><?= htmlspecialchars($eq['descripcion']) ?></td>
                    <td><?= htmlspecialchars($eq['marca_modelo']) ?></td>
                    <td><?= htmlspecialchars($eq['categoria_nombre']) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="accion" value="actualizar_estado">
                            <input type="hidden" name="id_equipo" value="<?= $eq['id_equipo'] ?>">
                            <select name="estado" onchange="this.form.submit()">
                                <?php foreach (['disponible', 'prestado', 'mantenimiento', 'baja'] as $est): ?>
                                    <option value="<?= $est ?>" <?= $eq['estado'] === $est ? 'selected' : '' ?>><?= ucfirst($est) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="equipos.php?eliminar=<?= $eq['id_equipo'] ?>" onclick="return confirm('¿Eliminar este equipo?');" style="color: #dc2626;">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>