<?php

// Delete de Clientes

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

// No permitir borrar si el cliente tiene facturas registradas
$stmt = $conexion->prepare("SELECT COUNT(*) FROM Facturas WHERE idcliente = :id");
$stmt->execute([':id' => $id]);
if ($stmt->fetchColumn() > 0) {
    header('Location: listar.php?msg=No se puede eliminar: el cliente tiene ventas registradas');
    exit;
}

$stmt = $conexion->prepare("DELETE FROM Clientes WHERE idcliente = :id");
$stmt->execute([':id' => $id]);

header('Location: listar.php?msg=Cliente eliminado correctamente');
exit;