<?php

// Delete de Usuarios

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

// No permitir borrar si el usuario tiene facturas registradas
$stmt = $conexion->prepare("SELECT COUNT(*) FROM Facturas WHERE idusuario = :id");
$stmt->execute([':id' => $id]);
if ($stmt->fetchColumn() > 0) {
    header('Location: listar.php?msg=No se puede eliminar: el usuario tiene ventas registradas');
    exit;
}

$stmt = $conexion->prepare("DELETE FROM Usuarios WHERE idusuario = :id");
$stmt->execute([':id' => $id]);

header('Location: listar.php?msg=Usuario eliminado correctamente');
exit;
