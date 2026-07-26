<?php

// Consulta: ranking de facturas ordenadas por mayor importe total.

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$sql = "SELECT f.idfactura, f.fecha, cl.nomcliente, u.nomusuario,
               (f.valorventa + f.igv) AS total
        FROM Facturas f
        JOIN Clientes cl ON f.idcliente = cl.idcliente
        JOIN Usuarios u ON f.idusuario = u.idusuario
        ORDER BY total DESC
        LIMIT 20";
$ranking = $conexion->query($sql)->fetchAll();
?>

<h3>Consulta: Ranking de ventas (mayor importe)</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th># Factura</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Vendedor</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ranking as $i => $v): ?>
        <tr class="<?= $i === 0 ? 'table-success' : '' ?>">
            <td><?= $i + 1 ?></td>
            <td><?= (int)$v['idfactura'] ?></td>
            <td><?= htmlspecialchars($v['fecha']) ?></td>
            <td><?= htmlspecialchars($v['nomcliente']) ?></td>
            <td><?= htmlspecialchars($v['nomusuario']) ?></td>
            <td>S/ <?= number_format($v['total'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($ranking)): ?>
        <tr><td colspan="6" class="text-center text-muted">Aún no hay ventas registradas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<p class="text-muted">Se muestran las 20 ventas con mayor importe. La fila resaltada es la venta con mayores ingresos.</p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
