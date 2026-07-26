<?php

// Create de Usuarios

require_once __DIR__ . '/../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idusuario  = trim($_POST['idusuario']);
    $nomusuario = trim($_POST['nomusuario']);
    $password   = $_POST['password'];
    $apellidos  = trim($_POST['apellidos']);
    $nombres    = trim($_POST['nombres']);
    $email      = trim($_POST['email']);

    if ($idusuario === '' || $nomusuario === '' || $password === '') {
        $error = 'ID, usuario y contraseña son obligatorios.';
    } else {
        $stmt = $conexion->prepare(
            "INSERT INTO Usuarios (idusuario, nomusuario, password, apellidos, nombres, email, estado)
             VALUES (:id, :usuario, :password, :apellidos, :nombres, :email, '1')"
        );
        $stmt->execute([
            ':id'        => $idusuario,
            ':usuario'   => $nomusuario,
            ':password'  => password_hash($password, PASSWORD_DEFAULT),
            ':apellidos' => $apellidos,
            ':nombres'   => $nombres,
            ':email'     => $email,
        ]);

        header('Location: listar.php?msg=Usuario agregado correctamente');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Nuevo usuario</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-3">
        <label class="form-label">ID (3 caracteres)</label>
        <input type="text" name="idusuario" maxlength="3" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Usuario (login)</label>
        <input type="text" name="nomusuario" maxlength="15" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nombres</label>
        <input type="text" name="nombres" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Apellidos</label>
        <input type="text" name="apellidos" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
