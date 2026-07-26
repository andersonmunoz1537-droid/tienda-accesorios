<?php

// Inicio de sesión: valida usuario/contraseña con password_verify()
// y guarda idusuario y nomusuario en $_SESSION.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/conexion.php';

if (isset($_SESSION['idusuario'])) {
    header('Location: /tienda_accesorios/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomusuario = trim($_POST['nomusuario']);
    $password   = $_POST['password'];

    $stmt = $conexion->prepare("SELECT * FROM Usuarios WHERE nomusuario = :usuario AND estado = '1'");
    $stmt->execute([':usuario' => $nomusuario]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['idusuario']  = $usuario['idusuario'];
        $_SESSION['nomusuario'] = $usuario['nomusuario'];
        header('Location: /tienda_accesorios/index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión — Tienda de Accesorios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/tienda_accesorios/assets/css/agency.css">
    <style>
        header.masthead {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background-color: #212529;
        }
        .login-card {
            max-width: 380px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 0.375rem;
            padding: 2rem;
            text-align: left;
            color: #212529;
        }
        .login-card h4,
        .login-card label {
            color: #212529;
            font-family: "Montserrat", sans-serif;
        }
        .login-card h4 { font-weight: 700; }
    </style>
</head>
<body>

<header class="masthead">
    <div class="container">
        <div class="masthead-subheading">Bienvenido de nuevo</div>
        <div class="masthead-heading text-uppercase">Tienda de Accesorios</div>

        <div class="login-card mt-4">
            <h4 class="mb-3 text-center">Iniciar sesión</h4>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="nomusuario" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-xl text-uppercase w-100">Ingresar</button>
            </form>
        </div>
    </div>
</header>

</body>
</html>