<?php

// Permite al usuario logueado cambiar su propia contraseña,
// validando la contraseña actual antes de guardar la nueva (hasheada).

require_once __DIR__ . '/../config/conexion.php';

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['actual'];
    $nueva  = $_POST['nueva'];
    $repite = $_POST['repite'];

    $stmt = $conexion->prepare("SELECT password FROM Usuarios WHERE idusuario = :id");
    $stmt->execute([':id' => $_SESSION['idusuario']]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($actual, $usuario['password'])) {
        $error = 'La contraseña actual no es correcta.';
    } elseif ($nueva === '' || strlen($nueva) < 4) {
        $error = 'La nueva contraseña debe tener al menos 4 caracteres.';
    } elseif ($nueva !== $repite) {
        $error = 'La nueva contraseña y su confirmación no coinciden.';
    } else {
        $stmt = $conexion->prepare("UPDATE Usuarios SET password = :hash WHERE idusuario = :id");
        $stmt->execute([
            ':hash' => password_hash($nueva, PASSWORD_DEFAULT),
            ':id'   => $_SESSION['idusuario'],
        ]);
        $exito = 'Contraseña actualizada correctamente.';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Cambiar contraseña</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success"><?= htmlspecialchars($exito) ?></div>
<?php endif; ?>

<form method="post" class="row g-3" style="max-width:400px">
    <div class="col-12">
        <label class="form-label">Contraseña actual</label>
        <input type="password" name="actual" class="form-control" required>
    </div>
    <div class="col-12">
        <label class="form-label">Nueva contraseña</label>
        <input type="password" name="nueva" class="form-control" required>
    </div>
    <div class="col-12">
        <label class="form-label">Repetir nueva contraseña</label>
        <input type="password" name="repite" class="form-control" required>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
