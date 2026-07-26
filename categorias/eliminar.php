<?php

// Elimina una categoría solo si no tiene subcategorías hijas ni productos
// asociados, para no dejar referencias rotas en la base de datos.

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

// No permitir borrar si tiene subcategorías hijas
$stmt = $conexion->prepare("SELECT COUNT(*) FROM Categorias WHERE idcategoriapadre = :id");
$stmt->execute([':id' => $id]);
if ($stmt->fetchColumn() > 0) {
    header('Location: listar.php?msg=No se puede eliminar: tiene subcategorías asociadas');
    exit;
}

// No permitir borrar si hay productos usando esta categoría
$stmt = $conexion->prepare("SELECT COUNT(*) FROM Productos WHERE idcategoria = :id");
$stmt->execute([':id' => $id]);
if ($stmt->fetchColumn() > 0) {
    header('Location: listar.php?msg=No se puede eliminar: hay productos en esta categoría');
    exit;
}

$stmt = $conexion->prepare("DELETE FROM Categorias WHERE idcategoria = :id");
$stmt->execute([':id' => $id]);

header('Location: listar.php?msg=Categoría eliminada correctamente');
exit;
