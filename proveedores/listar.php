<?php

// Read de proveedores

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$proveedores = $conexion->query("SELECT * FROM Proveedores ORDER BY nomproveedor")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Proveedores</h3>
    <a href="agregar.php" class="btn btn-primary">Nuevo proveedor</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>RUC</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($proveedores as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['idproveedor']) ?></td>
            <td><?= htmlspecialchars($p['nomproveedor']) ?></td>
            <td><?= htmlspecialchars($p['rucproveedor']) ?></td>
            <td><?= htmlspecialchars($p['dirproveedor']) ?></td>
            <td><?= htmlspecialchars($p['telproveedor']) ?></td>
            <td><?= htmlspecialchars($p['emailproveedor']) ?></td>
            <td class="text-end">
                <a href="editar.php?id=<?= urlencode($p['idproveedor']) ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= urlencode($p['idproveedor']) ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Eliminar el proveedor <?= htmlspecialchars($p['nomproveedor']) ?>?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
