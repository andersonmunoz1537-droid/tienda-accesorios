<?php

// Delete de proveedores

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

// No permitir borrar si tiene productos asociados
$stmt = $conexion->prepare("SELECT COUNT(*) FROM Productos WHERE idproveedor = :id");
$stmt->execute([':id' => $id]);
if ($stmt->fetchColumn() > 0) {
    header('Location: listar.php?msg=No se puede eliminar: el proveedor tiene productos asociados');
    exit;
}

$stmt = $conexion->prepare("DELETE FROM Proveedores WHERE idproveedor = :id");
$stmt->execute([':id' => $id]);

header('Location: listar.php?msg=Proveedor eliminado correctamente');
exit;
