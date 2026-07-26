<?php

// Consulta: ventas registradas en el día seleccionado

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$fecha = $_GET['fecha'] ?? date('Y-m-d');

$stmt = $conexion->prepare(
    "SELECT f.idfactura, f.fecha, cl.nomcliente, u.nomusuario, cv.nomcondicion,
            f.valorventa, f.igv, (f.valorventa + f.igv) AS total
     FROM Facturas f
     JOIN Clientes cl ON f.idcliente = cl.idcliente
     JOIN Usuarios u ON f.idusuario = u.idusuario
     JOIN CondicionVenta cv ON f.idcondicion = cv.idcondicion
     WHERE f.fecha = :fecha
     ORDER BY f.idfactura DESC"
);
$stmt->execute([':fecha' => $fecha]);
$ventas = $stmt->fetchAll();

$totalDia = array_sum(array_column($ventas, 'total'));
?>

<h3>Consulta: Ventas por día</h3>

<form method="get" class="row g-3 mb-3">
    <div class="col-md-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control" value="<?= htmlspecialchars($fecha) ?>">
    </div>
    <div class="col-md-2 align-self-end">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th># Factura</th>
            <th>Cliente</th>
            <th>Vendedor</th>
            <th>Condición</th>
            <th>Valor venta</th>
            <th>IGV</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ventas as $v): ?>
        <tr>
            <td><?= (int)$v['idfactura'] ?></td>
            <td><?= htmlspecialchars($v['nomcliente']) ?></td>
            <td><?= htmlspecialchars($v['nomusuario']) ?></td>
            <td><?= htmlspecialchars($v['nomcondicion']) ?></td>
            <td>S/ <?= number_format($v['valorventa'], 2) ?></td>
            <td>S/ <?= number_format($v['igv'], 2) ?></td>
            <td>S/ <?= number_format($v['total'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($ventas)): ?>
        <tr><td colspan="7" class="text-center text-muted">No hay ventas registradas en esta fecha.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<h5 class="text-end">Total del día: S/ <?= number_format($totalDia, 2) ?></h5>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
