<?php

// Update de Clientes

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomcliente   = trim($_POST['nomcliente']);
    $rucliente    = trim($_POST['rucliente']);
    $dircliente   = trim($_POST['dircliente']);
    $telcliente   = trim($_POST['telcliente']);
    $emailcliente = trim($_POST['emailcliente']);

    if ($nomcliente === '') {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $conexion->prepare(
            "UPDATE Clientes
             SET nomcliente = :nombre, rucliente = :ruc, dircliente = :dir,
                 telcliente = :tel, emailcliente = :email
             WHERE idcliente = :id"
        );
        $stmt->execute([
            ':nombre' => $nomcliente,
            ':ruc'    => $rucliente,
            ':dir'    => $dircliente,
            ':tel'    => $telcliente,
            ':email'  => $emailcliente,
            ':id'     => $id,
        ]);

        header('Location: listar.php?msg=Cliente actualizado correctamente');
        exit;
    }
}

$stmt = $conexion->prepare("SELECT * FROM Clientes WHERE idcliente = :id");
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    header('Location: listar.php?msg=Cliente no encontrado');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Editar cliente — <?= htmlspecialchars($cliente['idcliente']) ?></h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomcliente" class="form-control"
               value="<?= htmlspecialchars($cliente['nomcliente']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">RUC / DNI</label>
        <input type="text" name="rucliente" maxlength="11" class="form-control"
               value="<?= htmlspecialchars($cliente['rucliente']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Dirección</label>
        <input type="text" name="dircliente" class="form-control"
               value="<?= htmlspecialchars($cliente['dircliente']) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telcliente" maxlength="9" class="form-control"
               value="<?= htmlspecialchars($cliente['telcliente']) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Email</label>
        <input type="email" name="emailcliente" class="form-control"
               value="<?= htmlspecialchars($cliente['emailcliente']) ?>">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>