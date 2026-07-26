<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$sql = "SELECT p.idproducto, p.nomproducto, p.stock, p.preuni, p.estado,
               pr.nomproveedor,
               c.nomcategoria AS nomsubcategoria,
               raiz.nomcategoria AS nomgenero
        FROM Productos p
        LEFT JOIN Proveedores pr ON p.idproveedor = pr.idproveedor
        LEFT JOIN Categorias c ON p.idcategoria = c.idcategoria
        LEFT JOIN Categorias raiz ON c.idcategoriapadre = raiz.idcategoria
        ORDER BY p.nomproducto";
$productos = $conexion->query($sql)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Productos</h3>
    <a href="agregar.php" class="btn btn-primary">Nuevo producto</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Género / Categoría</th>
            <th>Proveedor</th>
            <th>Stock</th>
            <th>Precio</th>
            <th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($productos as $p): ?>
        <tr class="<?= $p['stock'] <= 5 ? 'table-warning' : '' ?>">
            <td><?= htmlspecialchars($p['idproducto']) ?></td>
            <td><?= htmlspecialchars($p['nomproducto']) ?></td>
            <td>
                <?= htmlspecialchars($p['nomgenero'] ?? '—') ?>
                / <?= htmlspecialchars($p['nomsubcategoria'] ?? '—') ?>
            </td>
            <td><?= htmlspecialchars($p['nomproveedor'] ?? '—') ?></td>
            <td><?= (int)$p['stock'] ?></td>
            <td>S/ <?= number_format((float)$p['preuni'], 2) ?></td>
            <td class="text-end">
                <a href="editar.php?id=<?= urlencode($p['idproducto']) ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= urlencode($p['idproducto']) ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Eliminar el producto <?= htmlspecialchars($p['nomproducto']) ?>?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="text-muted">Las filas resaltadas tienen stock bajo (≤ 5 unidades).</p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
