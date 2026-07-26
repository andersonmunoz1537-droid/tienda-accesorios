<?php

// Elimina un producto solo si no tiene ventas registradas en DetalleFactura.

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

// No permitir borrar si el producto ya está en alguna venta (DetalleFactura)
$stmt = $conexion->prepare("SELECT COUNT(*) FROM DetalleFactura WHERE idproducto = :id");
$stmt->execute([':id' => $id]);
if ($stmt->fetchColumn() > 0) {
    header('Location: listar.php?msg=No se puede eliminar: el producto tiene ventas registradas');
    exit;
}

$stmt = $conexion->prepare("DELETE FROM Productos WHERE idproducto = :id");
$stmt->execute([':id' => $id]);

header('Location: listar.php?msg=Producto eliminado correctamente');
exit;
