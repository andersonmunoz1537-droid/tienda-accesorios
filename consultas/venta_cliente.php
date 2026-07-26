<?php

// Consulta: historial de ventas de un cliente específico.

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$idcliente = $_GET['idcliente'] ?? '';
$clientes = $conexion->query("SELECT idcliente, nomcliente FROM Clientes ORDER BY nomcliente")->fetchAll();

$ventas = [];
if ($idcliente !== '') {
    $stmt = $conexion->prepare(
        "SELECT f.idfactura, f.fecha, cv.nomcondicion, f.valorventa, f.igv, (f.valorventa + f.igv) AS total
         FROM Facturas f
         JOIN CondicionVenta cv ON f.idcondicion = cv.idcondicion
         WHERE f.idcliente = :id
         ORDER BY f.fecha DESC"
    );
    $stmt->execute([':id' => $idcliente]);
    $ventas = $stmt->fetchAll();
}
?>

<h3>Consulta: Ventas por cliente</h3>

<form method="get" class="row g-3 mb-3">
    <div class="col-md-5">
        <label class="form-label">Cliente</label>
        <select name="idcliente" class="form-select" onchange="this.form.submit()">
            <option value="">-- Seleccione un cliente --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= htmlspecialchars($c['idcliente']) ?>" <?= $c['idcliente'] === $idcliente ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nomcliente']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<?php if ($idcliente !== ''): ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th># Factura</th>
            <th>Fecha</th>
            <th>Condición</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ventas as $v): ?>
        <tr>
            <td><?= (int)$v['idfactura'] ?></td>
            <td><?= htmlspecialchars($v['fecha']) ?></td>
            <td><?= htmlspecialchars($v['nomcondicion']) ?></td>
            <td>S/ <?= number_format($v['total'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($ventas)): ?>
        <tr><td colspan="4" class="text-center text-muted">Este cliente no tiene ventas registradas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
