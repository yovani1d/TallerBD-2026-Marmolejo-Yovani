<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}
require_once 'conexion.php';

$mensaje = '';

// REGISTRAR NUEVO PRÉSTAMO (INSERT + UPDATE estado equipo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'prestar') {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO prestamos (id_equipo, id_solicitante, id_usuario_entrega, fecha_devolucion_prevista, observaciones) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['id_equipo'],
            $_POST['id_solicitante'],
            $_SESSION['id_usuario'],
            $_POST['fecha_devolucion_prevista'],
            trim($_POST['observaciones'])
        ]);

        $upd = $pdo->prepare("UPDATE equipos SET estado = 'prestado' WHERE id_equipo = ?");
        $upd->execute([$_POST['id_equipo']]);

        $pdo->commit();
        $mensaje = "Préstamo registrado y equipo marcado como prestado.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $mensaje = "Error al registrar préstamo: " . $e->getMessage();
    }
}

// REGISTRAR DEVOLUCIÓN DE EQUIPO (UPDATE préstamo + UPDATE estado equipo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'devolver') {
    $pdo->beginTransaction();
    try {
        $condicion = $_POST['condicion_devolucion'];
        $stmt = $pdo->prepare("UPDATE prestamos SET fecha_devolucion_real = NOW(), condicion_devolucion = ? WHERE id_prestamo = ?");
        $stmt->execute([$condicion, $_POST['id_prestamo']]);

        $nuevoEstado = ($condicion === 'con_falla') ? 'mantenimiento' : 'disponible';
        $upd = $pdo->prepare("UPDATE equipos SET estado = ? WHERE id_equipo = ?");
        $upd->execute([$nuevoEstado, $_POST['id_equipo']]);

        $pdo->commit();
        $mensaje = "Devolución registrada. Estado del equipo actualizado a: $nuevoEstado.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $mensaje = "Error al procesar devolución.";
    }
}

$equiposDisponibles = $pdo->query("SELECT id_equipo, codigo_inventario, descripcion FROM equipos WHERE estado = 'disponible'")->fetchAll();
$solicitantesActivos = $pdo->query("SELECT id_solicitante, num_empleado, nombre_completo FROM solicitantes WHERE activo = 1")->fetchAll();

// CONSULTA MULTITABLA CON INNER JOIN (4 TABLAS)
$prestamos = $pdo->query("
    SELECT p.*, e.codigo_inventario, e.descripcion AS equipo_desc,
           s.nombre_completo AS solicitante_nombre, s.departamento,
           u.nombre AS usuario_entrega
    FROM prestamos p
    INNER JOIN equipos e ON p.id_equipo = e.id_equipo
    INNER JOIN solicitantes s ON p.id_solicitante = s.id_solicitante
    INNER JOIN usuarios_sistema u ON p.id_usuario_entrega = u.id_usuario
    ORDER BY p.id_prestamo DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Préstamos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header style="padding: 15px 25px; background: #1e293b; color: white; display: flex; justify-content: space-between; align-items: center;">
        <h1>Control de Préstamos y Devoluciones</h1>
        <nav>
            <a href="dashboard.php" style="color: white; margin-right: 15px;">Inicio</a>
            <a href="equipos.php" style="color: white; margin-right: 15px;">Equipos</a>
            <a href="solicitantes.php" style="color: white; margin-right: 15px;">Solicitantes</a>
            <a href="prestamos.php" style="color: white; margin-right: 15px;">Préstamos</a>
            <a href="consultas.php" style="color: white; margin-right: 15px;">Consultas JOIN</a>
            <a href="logout.php" style="color: #fca5a5;">Salir</a>
        </nav>
    </header>
    <main style="padding: 25px; max-width: 1150px; margin: auto;">
        <?php if ($mensaje): ?>
            <p style="padding: 10px; background: #dcfce7; color: #166534; border-radius: 4px;"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <h3>Registrar Nuevo Préstamo</h3>
        <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 6px;">
            <input type="hidden" name="accion" value="prestar">
            <select name="id_equipo" required>
                <option value="">Equipo disponible...</option>
                <?php foreach ($equiposDisponibles as $eq): ?>
                    <option value="<?= $eq['id_equipo'] ?>"><?= htmlspecialchars($eq['codigo_inventario'] . ' - ' . $eq['descripcion']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="id_solicitante" required>
                <option value="">Solicitante...</option>
                <?php foreach ($solicitantesActivos as $sol): ?>
                    <option value="<?= $sol['id_solicitante'] ?>"><?= htmlspecialchars($sol['num_empleado'] . ' - ' . $sol['nombre_completo']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="datetime-local" name="fecha_devolucion_prevista" required>
            <input type="text" name="observaciones" placeholder="Observaciones (opcional)">
            <button type="submit">Asignar Préstamo</button>
        </form>

        <h3>Historial de Préstamos (JOIN: Préstamos + Equipos + Solicitantes + Usuarios)</h3>
        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead style="background: #e2e8f0;">
                <tr>
                    <th>ID</th>
                    <th>Equipo</th>
                    <th>Solicitante</th>
                    <th>Entregó</th>
                    <th>Salida / Prevista</th>
                    <th>Devolución</th>
                    <th>Registrar Entrega</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prestamos as $pr): ?>
                <tr>
                    <td><?= $pr['id_prestamo'] ?></td>
                    <td><strong><?= htmlspecialchars($pr['codigo_inventario']) ?></strong><br><?= htmlspecialchars($pr['equipo_desc']) ?></td>
                    <td><?= htmlspecialchars($pr['solicitante_nombre']) ?><br><small><?= htmlspecialchars($pr['departamento']) ?></small></td>
                    <td><?= htmlspecialchars($pr['usuario_entrega']) ?></td>
                    <td><?= $pr['fecha_prestamo'] ?><br><small>Prev: <?= $pr['fecha_devolucion_prevista'] ?></small></td>
                    <td>
                        <?php if ($pr['fecha_devolucion_real']): ?>
                            <?= $pr['fecha_devolucion_real'] ?> (<?= htmlspecialchars($pr['condicion_devolucion']) ?>)
                        <?php else: ?>
                            <span style="color: #d97706; font-weight: bold;">En préstamo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$pr['fecha_devolucion_real']): ?>
                            <form method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="accion" value="devolver">
                                <input type="hidden" name="id_prestamo" value="<?= $pr['id_prestamo'] ?>">
                                <input type="hidden" name="id_equipo" value="<?= $pr['id_equipo'] ?>">
                                <select name="condicion_devolucion">
                                    <option value="buena">Buena</option>
                                    <option value="con_falla">Con falla</option>
                                </select>
                                <button type="submit">Devolver</button>
                            </form>
                        <?php else: ?>
                            Cerrado
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>