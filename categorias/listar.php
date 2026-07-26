<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

// Traemos todas las categorías junto con el nombre de su padre (si tiene)
$sql = "SELECT c.idcategoria, c.nomcategoria, c.idcategoriapadre,
               p.nomcategoria AS nompadre
        FROM Categorias c
        LEFT JOIN Categorias p ON c.idcategoriapadre = p.idcategoria
        ORDER BY COALESCE(c.idcategoriapadre, c.idcategoria), c.idcategoriapadre IS NULL DESC";
$categorias = $conexion->query($sql)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Categorías</h3>
    <a href="agregar.php" class="btn btn-primary">Nueva categoría</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría padre</th>
            <th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($categorias as $cat): ?>
        <tr>
            <td><?= htmlspecialchars($cat['idcategoria']) ?></td>
            <td>
                <?php if (empty($cat['idcategoriapadre'])): ?>
                    <strong><?= htmlspecialchars($cat['nomcategoria']) ?></strong>
                <?php else: ?>
                    &nbsp;&nbsp;↳ <?= htmlspecialchars($cat['nomcategoria']) ?>
                <?php endif; ?>
            </td>
            <td><?= $cat['nompadre'] ? htmlspecialchars($cat['nompadre']) : '<span class="text-muted">— raíz —</span>' ?></td>
            <td class="text-end">
                <a href="editar.php?id=<?= urlencode($cat['idcategoria']) ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= urlencode($cat['idcategoria']) ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Eliminar la categoría <?= htmlspecialchars($cat['nomcategoria']) ?>?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
