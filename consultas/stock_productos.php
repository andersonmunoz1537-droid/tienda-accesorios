<?php

// Consulta: nivel de stock actual de todos los productos activos.

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$sql = "SELECT p.idproducto, p.nomproducto, p.stock,
               c.nomcategoria AS subcategoria, raiz.nomcategoria AS genero
        FROM Productos p
        LEFT JOIN Categorias c ON p.idcategoria = c.idcategoria
        LEFT JOIN Categorias raiz ON c.idcategoriapadre = raiz.idcategoria
        WHERE p.estado = '1'
        ORDER BY p.stock ASC";
$productos = $conexion->query($sql)->fetchAll();
?>

<h3>Consulta: Stock de productos</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Género / Categoría</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($productos as $p): ?>
        <tr class="<?= $p['stock'] <= 5 ? 'table-danger' : ($p['stock'] <= 15 ? 'table-warning' : '') ?>">
            <td><?= htmlspecialchars($p['idproducto']) ?></td>
            <td><?= htmlspecialchars($p['nomproducto']) ?></td>
            <td><?= htmlspecialchars($p['genero'] ?? '—') ?> / <?= htmlspecialchars($p['subcategoria'] ?? '—') ?></td>
            <td><?= (int)$p['stock'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="text-muted">Rojo: stock crítico (≤ 5). Amarillo: stock bajo (≤ 15).</p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
