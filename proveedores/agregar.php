<?php

//Create de Proveedores

require_once __DIR__ . '/../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idproveedor    = trim($_POST['idproveedor']);
    $nomproveedor   = trim($_POST['nomproveedor']);
    $rucproveedor   = trim($_POST['rucproveedor']);
    $dirproveedor   = trim($_POST['dirproveedor']);
    $telproveedor   = trim($_POST['telproveedor']);
    $emailproveedor = trim($_POST['emailproveedor']);

    if ($idproveedor === '' || $nomproveedor === '') {
        $error = 'El ID y el nombre del proveedor son obligatorios.';
    } else {
        $stmt = $conexion->prepare(
            "INSERT INTO Proveedores (idproveedor, nomproveedor, rucproveedor, dirproveedor, telproveedor, emailproveedor)
             VALUES (:id, :nombre, :ruc, :dir, :tel, :email)"
        );
        $stmt->execute([
            ':id'     => $idproveedor,
            ':nombre' => $nomproveedor,
            ':ruc'    => $rucproveedor,
            ':dir'    => $dirproveedor,
            ':tel'    => $telproveedor,
            ':email'  => $emailproveedor,
        ]);

        header('Location: listar.php?msg=Proveedor agregado correctamente');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Nuevo proveedor</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-3">
        <label class="form-label">ID (3 caracteres)</label>
        <input type="text" name="idproveedor" maxlength="3" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomproveedor" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">RUC</label>
        <input type="text" name="rucproveedor" maxlength="11" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Dirección</label>
        <input type="text" name="dirproveedor" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telproveedor" maxlength="9" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">Email</label>
        <input type="email" name="emailproveedor" class="form-control">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
