<?php

// Update de Usuarios

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomusuario = trim($_POST['nomusuario']);
    $password   = $_POST['password'];
    $apellidos  = trim($_POST['apellidos']);
    $nombres    = trim($_POST['nombres']);
    $email      = trim($_POST['email']);
    $estado     = $_POST['estado'];

    if ($nomusuario === '') {
        $error = 'El usuario es obligatorio.';
    } else {
        if ($password !== '') {
            // Se cambió la contraseña
            $stmt = $conexion->prepare(
                "UPDATE Usuarios
                 SET nomusuario = :usuario, password = :password, apellidos = :apellidos,
                     nombres = :nombres, email = :email, estado = :estado
                 WHERE idusuario = :id"
            );
            $stmt->execute([
                ':usuario'   => $nomusuario,
                ':password'  => password_hash($password, PASSWORD_DEFAULT),
                ':apellidos' => $apellidos,
                ':nombres'   => $nombres,
                ':email'     => $email,
                ':estado'    => $estado,
                ':id'        => $id,
            ]);
        } else {
            // Se deja la contraseña actual sin cambios
            $stmt = $conexion->prepare(
                "UPDATE Usuarios
                 SET nomusuario = :usuario, apellidos = :apellidos,
                     nombres = :nombres, email = :email, estado = :estado
                 WHERE idusuario = :id"
            );
            $stmt->execute([
                ':usuario'   => $nomusuario,
                ':apellidos' => $apellidos,
                ':nombres'   => $nombres,
                ':email'     => $email,
                ':estado'    => $estado,
                ':id'        => $id,
            ]);
        }

        header('Location: listar.php?msg=Usuario actualizado correctamente');
        exit;
    }
}

$stmt = $conexion->prepare("SELECT * FROM Usuarios WHERE idusuario = :id");
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: listar.php?msg=Usuario no encontrado');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Editar usuario — <?= htmlspecialchars($usuario['idusuario']) ?></h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Usuario (login)</label>
        <input type="text" name="nomusuario" maxlength="15" class="form-control"
               value="<?= htmlspecialchars($usuario['nomusuario']) ?>" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para no cambiarla">
    </div>
    <div class="col-md-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
            <option value="1" <?= $usuario['estado'] === '1' ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= $usuario['estado'] === '0' ? 'selected' : '' ?>>Inactivo</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nombres</label>
        <input type="text" name="nombres" class="form-control" value="<?= htmlspecialchars($usuario['nombres']) ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Apellidos</label>
        <input type="text" name="apellidos" class="form-control" value="<?= htmlspecialchars($usuario['apellidos']) ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']) ?>">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
