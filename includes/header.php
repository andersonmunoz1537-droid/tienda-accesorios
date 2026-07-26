<?php

// Header común a todas las páginas internas: controla la sesión
// (redirige a login si no hay sesión iniciada) y carga el CSS/fuentes.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['idusuario'])) {
    header('Location: /tienda_accesorios/auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Accesorios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/tienda_accesorios/assets/css/agency.css">
</head>
<body>
<?php require_once __DIR__ . '/navbar.php'; ?>
<div class="container mt-4">