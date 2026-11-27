<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}
require_once 'conexion.php';

$totalEquipos = $pdo->query("SELECT COUNT(*) FROM equipos")->fetchColumn();
$disponibles  = $pdo->query("SELECT COUNT(*) FROM equipos WHERE estado = 'disponible'")->fetchColumn();
$prestados    = $pdo->query("SELECT COUNT(*) FROM equipos WHERE estado = 'prestado'")->fetchColumn();
$activos      = $pdo->query("SELECT COUNT(*) FROM prestamos WHERE fecha_devolucion_real IS NULL")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Préstamos Tecnológicos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header style="padding: 15px 25px; background: #1e293b; color: white; display: flex; justify-content: space-between; align-items: center;">
        <h1>Sistema de Préstamos Tecnológicos</h1>
        <nav>
            <a href="dashboard.php" style="color: white; margin-right: 15px;">Inicio</a>
            <a href="equipos.php" style="color: white; margin-right: 15px;">Equipos</a>
            <a href="solicitantes.php" style="color: white; margin-right: 15px;">Solicitantes</a>
            <a href="prestamos.php" style="color: white; margin-right: 15px;">Préstamos</a>
            <a href="consultas.php" style="color: white; margin-right: 15px;">Consultas JOIN</a>
            <a href="logout.php" style="color: #fca5a5;">Salir (<?= htmlspecialchars($_SESSION['nombre']) ?>)</a>
        </nav>
    </header>
    <main style="padding: 25px; max-width: 1100px; margin: auto;">
        <h2>Resumen del Inventario en Tiempo Real</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-top: 20px;">
            <div style="padding: 20px; background: #f8fafc; border-left: 5px solid #2563eb; border-radius: 6px;">
                <h3>Total de Equipos</h3>
                <p style="font-size: 2em; font-weight: bold;"><?= $totalEquipos ?></p>
            </div>
            <div style="padding: 20px; background: #f8fafc; border-left: 5px solid #16a34a; border-radius: 6px;">
                <h3>Equipos Disponibles</h3>
                <p style="font-size: 2em; font-weight: bold;"><?= $disponibles ?></p>
            </div>
            <div style="padding: 20px; background: #f8fafc; border-left: 5px solid #d97706; border-radius: 6px;">
                <h3>Equipos Prestados</h3>
                <p style="font-size: 2em; font-weight: bold;"><?= $prestados ?></p>
            </div>
            <div style="padding: 20px; background: #f8fafc; border-left: 5px solid #7c3aed; border-radius: 6px;">
                <h3>Préstamos Activos</h3>
                <p style="font-size: 2em; font-weight: bold;"><?= $activos ?></p>
            </div>
        </div>
    </main>
</body>
</html>