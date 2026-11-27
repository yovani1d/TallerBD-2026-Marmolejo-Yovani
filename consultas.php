<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}
require_once 'conexion.php';

$filtroDepto = trim($_GET['departamento'] ?? '');

// REPORTE 1: INNER JOIN de las 5 tablas con filtro parametrizado por departamento
$sqlDetalle = "
    SELECT p.id_prestamo, e.codigo_inventario, e.descripcion AS equipo, c.nombre AS categoria,
           s.nombre_completo AS solicitante, s.departamento, u.nombre AS responsable_entrega,
           p.fecha_prestamo, p.fecha_devolucion_prevista, p.fecha_devolucion_real
    FROM prestamos p
    INNER JOIN equipos e ON p.id_equipo = e.id_equipo
    INNER JOIN categorias c ON e.id_categoria = c.id_categoria
    INNER JOIN solicitantes s ON p.id_solicitante = s.id_solicitante
    INNER JOIN usuarios_sistema u ON p.id_usuario_entrega = u.id_usuario
";

if ($filtroDepto !== '') {
    $sqlDetalle .= " WHERE s.departamento LIKE ? ORDER BY p.fecha_prestamo DESC";
    $stmt = $pdo->prepare($sqlDetalle);
    $stmt->execute(["%$filtroDepto%"]);
    $reporteGeneral = $stmt->fetchAll();
} else {
    $sqlDetalle .= " ORDER BY p.fecha_prestamo DESC";
    $reporteGeneral = $pdo->query($sqlDetalle)->fetchAll();
}

// REPORTE 2: LEFT JOIN + GROUP BY (Conteo de equipos y préstamos por categoría)
$resumenCategorias = $pdo->query("
    SELECT c.nombre AS categoria,
           COUNT(DISTINCT e.id_equipo) AS total_equipos,
           SUM(CASE WHEN e.estado = 'disponible' THEN 1 ELSE 0 END) AS disponibles,
           COUNT(p.id_prestamo) AS total_prestamos_historicos
    FROM categorias c
    LEFT JOIN equipos e ON c.id_categoria = e.id_categoria
    LEFT JOIN prestamos p ON e.id_equipo = p.id_equipo
    GROUP BY c.id_categoria, c.nombre
    ORDER BY total_equipos DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultas Avanzadas JOIN</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header style="padding: 15px 25px; background: #1e293b; color: white; display: flex; justify-content: space-between; align-items: center;">
        <h1>Consultas Relacionales (JOIN)</h1>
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
        <h3>1. Resumen por Categoría (LEFT JOIN + GROUP BY)</h3>
        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
            <thead style="background: #e2e8f0;">
                <tr>
                    <th>Categoría</th>
                    <th>Total Equipos</th>
                    <th>Disponibles</th>
                    <th>Préstamos Históricos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resumenCategorias as $cat): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['categoria']) ?></td>
                    <td><?= $cat['total_equipos'] ?></td>
                    <td><?= $cat['disponibles'] ?></td>
                    <td><?= $cat['total_prestamos_historicos'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>2. Trazabilidad Completa de Préstamos (INNER JOIN de las 5 Tablas)</h3>
        <form method="GET" style="margin-bottom: 15px;">
            <input type="text" name="departamento" value="<?= htmlspecialchars($filtroDepto) ?>" placeholder="Filtrar por departamento..." style="padding: 6px; width: 260px;">
            <button type="submit" style="padding: 6px 12px;">Filtrar</button>
            <?php if ($filtroDepto !== ''): ?>
                <a href="consultas.php" style="margin-left: 10px;">Limpiar filtro</a>
            <?php endif; ?>
        </form>

        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead style="background: #e2e8f0;">
                <tr>
                    <th>Folio</th>
                    <th>Código</th>
                    <th>Equipo</th>
                    <th>Categoría</th>
                    <th>Solicitante</th>
                    <th>Departamento</th>
                    <th>Entregó</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reporteGeneral as $row): ?>
                <tr>
                    <td>#<?= $row['id_prestamo'] ?></td>
                    <td><?= htmlspecialchars($row['codigo_inventario']) ?></td>
                    <td><?= htmlspecialchars($row['equipo']) ?></td>
                    <td><?= htmlspecialchars($row['categoria']) ?></td>
                    <td><?= htmlspecialchars($row['solicitante']) ?></td>
                    <td><?= htmlspecialchars($row['departamento']) ?></td>
                    <td><?= htmlspecialchars($row['responsable_entrega']) ?></td>
                    <td><?= $row['fecha_devolucion_real'] ? 'Devuelto' : 'Activo' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>