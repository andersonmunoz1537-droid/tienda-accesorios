<?php

// Read de Usuarios

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$usuarios = $conexion->query("SELECT idusuario, nomusuario, apellidos, nombres, email, estado FROM Usuarios ORDER BY nombres")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Usuarios</h3>
    <a href="agregar.php" class="btn btn-primary">Nuevo usuario</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Nombres y apellidos</th>
            <th>Email</th>
            <th>Estado</th>
            <th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['idusuario']) ?></td>
            <td><?= htmlspecialchars($u['nomusuario']) ?></td>
            <td><?= htmlspecialchars($u['nombres'] . ' ' . $u['apellidos']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
                <?= $u['estado'] === '1'
                    ? '<span class="badge bg-success">Activo</span>'
                    : '<span class="badge bg-secondary">Inactivo</span>' ?>
            </td>
            <td class="text-end">
                <a href="editar.php?id=<?= urlencode($u['idusuario']) ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= urlencode($u['idusuario']) ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Eliminar al usuario <?= htmlspecialchars($u['nomusuario']) ?>?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
