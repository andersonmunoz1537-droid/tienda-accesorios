<?php

// Consulta: ventas registradas entre un rango de fechas.

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

$stmt = $conexion->prepare(
    "SELECT f.idfactura, f.fecha, cl.nomcliente, u.nomusuario, cv.nomcondicion,
            f.valorventa, f.igv, (f.valorventa + f.igv) AS total
     FROM Facturas f
     JOIN Clientes cl ON f.idcliente = cl.idcliente
     JOIN Usuarios u ON f.idusuario = u.idusuario
     JOIN CondicionVenta cv ON f.idcondicion = cv.idcondicion
     WHERE f.fecha BETWEEN :desde AND :hasta
     ORDER BY f.fecha, f.idfactura"
);
$stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
$ventas = $stmt->fetchAll();

$totalRango = array_sum(array_column($ventas, 'total'));
?>

<h3>Consulta: Ventas entre fechas</h3>

<form method="get" class="row g-3 mb-3">
    <div class="col-md-3">
        <label class="form-label">Desde</label>
        <input type="date" name="desde" class="form-control" value="<?= htmlspecialchars($desde) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="<?= htmlspecialchars($hasta) ?>">
    </div>
    <div class="col-md-2 align-self-end">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th># Factura</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Vendedor</th>
            <th>Condición</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ventas as $v): ?>
        <tr>
            <td><?= (int)$v['idfactura'] ?></td>
            <td><?= htmlspecialchars($v['fecha']) ?></td>
            <td><?= htmlspecialchars($v['nomcliente']) ?></td>
            <td><?= htmlspecialchars($v['nomusuario']) ?></td>
            <td><?= htmlspecialchars($v['nomcondicion']) ?></td>
            <td>S/ <?= number_format($v['total'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($ventas)): ?>
        <tr><td colspan="6" class="text-center text-muted">No hay ventas en ese rango de fechas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<h5 class="text-end">Total del rango: S/ <?= number_format($totalRango, 2) ?></h5>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
