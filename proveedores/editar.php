<?php

// Update de proveedores

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomproveedor   = trim($_POST['nomproveedor']);
    $rucproveedor   = trim($_POST['rucproveedor']);
    $dirproveedor   = trim($_POST['dirproveedor']);
    $telproveedor   = trim($_POST['telproveedor']);
    $emailproveedor = trim($_POST['emailproveedor']);

    if ($nomproveedor === '') {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $conexion->prepare(
            "UPDATE Proveedores
             SET nomproveedor = :nombre, rucproveedor = :ruc, dirproveedor = :dir,
                 telproveedor = :tel, emailproveedor = :email
             WHERE idproveedor = :id"
        );
        $stmt->execute([
            ':nombre' => $nomproveedor,
            ':ruc'    => $rucproveedor,
            ':dir'    => $dirproveedor,
            ':tel'    => $telproveedor,
            ':email'  => $emailproveedor,
            ':id'     => $id,
        ]);

        header('Location: listar.php?msg=Proveedor actualizado correctamente');
        exit;
    }
}

$stmt = $conexion->prepare("SELECT * FROM Proveedores WHERE idproveedor = :id");
$stmt->execute([':id' => $id]);
$proveedor = $stmt->fetch();

if (!$proveedor) {
    header('Location: listar.php?msg=Proveedor no encontrado');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Editar proveedor — <?= htmlspecialchars($proveedor['idproveedor']) ?></h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomproveedor" class="form-control"
               value="<?= htmlspecialchars($proveedor['nomproveedor']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">RUC</label>
        <input type="text" name="rucproveedor" maxlength="11" class="form-control"
               value="<?= htmlspecialchars($proveedor['rucproveedor']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Dirección</label>
        <input type="text" name="dirproveedor" class="form-control"
               value="<?= htmlspecialchars($proveedor['dirproveedor']) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telproveedor" maxlength="9" class="form-control"
               value="<?= htmlspecialchars($proveedor['telproveedor']) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Email</label>
        <input type="email" name="emailproveedor" class="form-control"
               value="<?= htmlspecialchars($proveedor['emailproveedor']) ?>">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
