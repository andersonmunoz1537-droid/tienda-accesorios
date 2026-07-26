<?php

//Create de Clientes

require_once __DIR__ . '/../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idcliente    = trim($_POST['idcliente']);
    $nomcliente   = trim($_POST['nomcliente']);
    $rucliente    = trim($_POST['rucliente']);
    $dircliente   = trim($_POST['dircliente']);
    $telcliente   = trim($_POST['telcliente']);
    $emailcliente = trim($_POST['emailcliente']);

    if ($idcliente === '' || $nomcliente === '') {
        $error = 'El ID y el nombre del cliente son obligatorios.';
    } else {
        $stmt = $conexion->prepare(
            "INSERT INTO Clientes (idcliente, nomcliente, rucliente, dircliente, telcliente, emailcliente)
             VALUES (:id, :nombre, :ruc, :dir, :tel, :email)"
        );
        $stmt->execute([
            ':id'     => $idcliente,
            ':nombre' => $nomcliente,
            ':ruc'    => $rucliente,
            ':dir'    => $dircliente,
            ':tel'    => $telcliente,
            ':email'  => $emailcliente,
        ]);

        header('Location: listar.php?msg=Cliente agregado correctamente');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Nuevo cliente</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-3">
        <label class="form-label">ID (10 caracteres)</label>
        <input type="text" name="idcliente" maxlength="10" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomcliente" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">RUC / DNI</label>
        <input type="text" name="rucliente" maxlength="11" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Dirección</label>
        <input type="text" name="dircliente" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telcliente" maxlength="9" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">Email</label>
        <input type="email" name="emailcliente" class="form-control">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>