<?php

// Read de Clientes

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$clientes = $conexion->query("SELECT * FROM Clientes ORDER BY nomcliente")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Clientes</h3>
    <a href="agregar.php" class="btn btn-primary">Nuevo cliente</a>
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
    <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['idcliente']) ?></td>
            <td><?= htmlspecialchars($c['nomcliente']) ?></td>
            <td><?= htmlspecialchars($c['rucliente']) ?></td>
            <td><?= htmlspecialchars($c['dircliente']) ?></td>
            <td><?= htmlspecialchars($c['telcliente']) ?></td>
            <td><?= htmlspecialchars($c['emailcliente']) ?></td>
            <td class="text-end">
                <a href="editar.php?id=<?= urlencode($c['idcliente']) ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= urlencode($c['idcliente']) ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Eliminar el cliente <?= htmlspecialchars($c['nomcliente']) ?>?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>