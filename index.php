<?php
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/header.php';

$totalProductos = $conexion->query("SELECT COUNT(*) FROM Productos WHERE estado = '1'")->fetchColumn();
$totalClientes  = $conexion->query("SELECT COUNT(*) FROM Clientes")->fetchColumn();
$stockBajo      = $conexion->query("SELECT COUNT(*) FROM Productos WHERE stock <= 5 AND estado = '1'")->fetchColumn();
$ventasHoy      = $conexion->query("SELECT COUNT(*) FROM Facturas WHERE fecha = CURDATE()")->fetchColumn();
$totalHoy       = $conexion->query("SELECT COALESCE(SUM(valorventa + igv), 0) FROM Facturas WHERE fecha = CURDATE()")->fetchColumn();
?>
</div>

<section class="page-section" id="dashboard">
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading text-uppercase">Bienvenido, <?= htmlspecialchars($_SESSION['nomusuario']) ?></h2>
            <h3 class="section-subheading text-muted">Panel general de la tienda</h3>
        </div>

        <div class="row text-center">
            <div class="col-md-3">
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-primary"></i>
                    <i class="fas fa-tags fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Productos activos</h4>
                <p class="text-muted fs-3 mb-0"><?= (int)$totalProductos ?></p>
            </div>
            <div class="col-md-3">
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-primary"></i>
                    <i class="fas fa-users fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Clientes</h4>
                <p class="text-muted fs-3 mb-0"><?= (int)$totalClientes ?></p>
            </div>
            <div class="col-md-3">
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x <?= $stockBajo > 0 ? 'text-danger' : 'text-primary' ?>"></i>
                    <i class="fas fa-triangle-exclamation fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Stock crítico (≤5)</h4>
                <p class="text-muted fs-3 mb-0"><?= (int)$stockBajo ?></p>
            </div>
            <div class="col-md-3">
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-primary"></i>
                    <i class="fas fa-cash-register fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Ventas de hoy</h4>
                <p class="text-muted fs-3 mb-0"><?= (int)$ventasHoy ?></p>
                <small class="text-muted">S/ <?= number_format($totalHoy, 2) ?></small>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="/tienda_accesorios/ventas/registrar.php" class="btn btn-primary btn-xl text-uppercase">Registrar venta</a>
            <a href="/tienda_accesorios/consultas/stock_productos.php" class="btn btn-dark btn-xl text-uppercase">Ver stock</a>
            <a href="/tienda_accesorios/consultas/ranking_ventas.php" class="btn btn-dark btn-xl text-uppercase">Ver ranking</a>
        </div>
    </div>
</section>

<div class="container mt-4">

<?php require_once __DIR__ . '/includes/footer.php'; ?>