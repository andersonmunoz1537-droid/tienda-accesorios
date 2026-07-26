<?php

// Consulta: historial de ventas de un producto específico.

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/header.php';

$idproducto = $_GET['idproducto'] ?? '';
$productos = $conexion->query("SELECT idproducto, nomproducto FROM Productos ORDER BY nomproducto")->fetchAll();

$ventas = [];
if ($idproducto !== '') {
    $stmt = $conexion->prepare(
        "SELECT f.idfactura, f.fecha, cl.nomcliente, d.cant, d.preuni, (d.cant * d.preuni) AS subtotal
         FROM DetalleFactura d
         JOIN Facturas f ON d.idfactura = f.idfactura
         JOIN Clientes cl ON f.idcliente = cl.idcliente
         WHERE d.idproducto = :id
         ORDER BY f.fecha DESC"
    );
    $stmt->execute([':id' => $idproducto]);
    $ventas = $stmt->fetchAll();
}

$totalUnidades = array_sum(array_column($ventas, 'cant'));
?>

<h3>Consulta: Ventas por producto</h3>

<form method="get" class="row g-3 mb-3">
    <div class="col-md-5">
        <label class="form-label">Producto</label>
        <select name="idproducto" class="form-select" onchange="this.form.submit()">
            <option value="">-- Seleccione un producto --</option>
            <?php foreach ($productos as $p): ?>
                <option value="<?= htmlspecialchars($p['idproducto']) ?>" <?= $p['idproducto'] === $idproducto ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nomproducto']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<?php if ($idproducto !== ''): ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th># Factura</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Cantidad</th>
            <th>Precio unitario</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ventas as $v): ?>
        <tr>
            <td><?= (int)$v['idfactura'] ?></td>
            <td><?= htmlspecialchars($v['fecha']) ?></td>
            <td><?= htmlspecialchars($v['nomcliente']) ?></td>
            <td><?= (int)$v['cant'] ?></td>
            <td>S/ <?= number_format($v['preuni'], 2) ?></td>
            <td>S/ <?= number_format($v['subtotal'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($ventas)): ?>
        <tr><td colspan="6" class="text-center text-muted">Este producto no tiene ventas registradas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<h5 class="text-end">Total de unidades vendidas: <?= (int)$totalUnidades ?></h5>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
