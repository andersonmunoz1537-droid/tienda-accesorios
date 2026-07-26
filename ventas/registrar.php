<?php

// Registro de ventas: inserta la cabecera (Facturas) y el detalle
// (DetalleFactura), y descuenta el stock de cada producto vendido.
// Todo el proceso va dentro de una transacción (beginTransaction/commit/rollBack)
// para evitar que quede una venta a medias si falta stock de algún producto.

require_once __DIR__ . '/../config/conexion.php';

$error = '';
$IGV = 0.18; // 18%

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idcliente   = $_POST['idcliente'];
    $idusuario   = $_SESSION['idusuario'];
    $idcondicion = $_POST['idcondicion'];
    $fecha       = $_POST['fecha'];
    $idsproducto = $_POST['idproducto'] ?? [];
    $cantidades  = $_POST['cant'] ?? [];

    // Filtramos filas vacías (por si el usuario dejó espacios sin usar)
    $items = [];
    foreach ($idsproducto as $i => $idp) {
        $cant = (int)($cantidades[$i] ?? 0);
        if ($idp !== '' && $cant > 0) {
            $items[] = ['idproducto' => $idp, 'cant' => $cant];
        }
    }

    if ($idcliente === '' || empty($items)) {
        $error = 'Selecciona un cliente y al menos un producto con cantidad mayor a 0.';
    } else {
        try {
            $conexion->beginTransaction();

            // Traemos precio y stock actual de cada producto, y validamos stock disponible
            $stmtProd = $conexion->prepare("SELECT preuni, cosuni, stock FROM Productos WHERE idproducto = :id FOR UPDATE");
            $detalles = [];
            $valorventa = 0;

            foreach ($items as $item) {
                $stmtProd->execute([':id' => $item['idproducto']]);
                $prod = $stmtProd->fetch();

                if (!$prod) {
                    throw new Exception("El producto {$item['idproducto']} no existe.");
                }
                if ($prod['stock'] < $item['cant']) {
                    throw new Exception("Stock insuficiente para el producto {$item['idproducto']} (disponible: {$prod['stock']}).");
                }

                $subtotal = $prod['preuni'] * $item['cant'];
                $valorventa += $subtotal;

                $detalles[] = [
                    'idproducto' => $item['idproducto'],
                    'cant'       => $item['cant'],
                    'cosuni'     => $prod['cosuni'],
                    'preuni'     => $prod['preuni'],
                ];
            }

            $igv = round($valorventa * $IGV, 4);

            // Cabecera de la factura
            $stmt = $conexion->prepare(
                "INSERT INTO Facturas (fecha, idcliente, idusuario, idcondicion, valorventa, igv)
                 VALUES (:fecha, :cliente, :usuario, :condicion, :valorventa, :igv)"
            );
            $stmt->execute([
                ':fecha'      => $fecha,
                ':cliente'    => $idcliente,
                ':usuario'    => $idusuario,
                ':condicion'  => $idcondicion,
                ':valorventa' => $valorventa,
                ':igv'        => $igv,
            ]);
            $idfactura = $conexion->lastInsertId();

            // Detalle + descuento de stock
            $stmtDetalle = $conexion->prepare(
                "INSERT INTO DetalleFactura (idfactura, idproducto, cant, cosuni, preuni)
                 VALUES (:factura, :producto, :cant, :cosuni, :preuni)"
            );
            $stmtStock = $conexion->prepare(
                "UPDATE Productos SET stock = stock - :cant WHERE idproducto = :id"
            );

            foreach ($detalles as $d) {
                $stmtDetalle->execute([
                    ':factura'  => $idfactura,
                    ':producto' => $d['idproducto'],
                    ':cant'     => $d['cant'],
                    ':cosuni'   => $d['cosuni'],
                    ':preuni'   => $d['preuni'],
                ]);
                $stmtStock->execute([
                    ':cant' => $d['cant'],
                    ':id'   => $d['idproducto'],
                ]);
            }

            $conexion->commit();

            header("Location: registrar.php?msg=Venta registrada correctamente (Factura #$idfactura)");
            exit;

        } catch (Exception $e) {
            $conexion->rollBack();
            $error = $e->getMessage();
        }
    }
}

$clientes = $conexion->query("SELECT idcliente, nomcliente FROM Clientes ORDER BY nomcliente")->fetchAll();
$condiciones = $conexion->query("SELECT idcondicion, nomcondicion FROM CondicionVenta")->fetchAll();
$productos = $conexion->query("SELECT idproducto, nomproducto, preuni, stock FROM Productos WHERE estado = '1' ORDER BY nomproducto")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Registrar venta</h3>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" id="formVenta" class="row g-3">

    <div class="col-md-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Cliente</label>
        <select name="idcliente" class="form-select" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= htmlspecialchars($c['idcliente']) ?>"><?= htmlspecialchars($c['nomcliente']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Vendedor</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['nomusuario']) ?>" disabled>
    </div>
    <div class="col-md-2">
        <label class="form-label">Condición</label>
        <select name="idcondicion" class="form-select" required>
            <?php foreach ($condiciones as $cv): ?>
                <option value="<?= htmlspecialchars($cv['idcondicion']) ?>"><?= htmlspecialchars($cv['nomcondicion']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <hr class="mt-4">
    <h5>Productos</h5>

    <table class="table" id="tablaDetalle">
        <thead>
            <tr>
                <th>Producto</th>
                <th style="width:120px">Cantidad</th>
                <th style="width:120px">Precio</th>
                <th style="width:120px">Subtotal</th>
                <th style="width:60px"></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <button type="button" id="btnAgregarFila" class="btn btn-outline-secondary btn-sm">+ Agregar producto</button>

    <div class="col-12 text-end mt-3">
        <h5>Valor venta: S/ <span id="lblValorVenta">0.00</span></h5>
        <h5>IGV (18%): S/ <span id="lblIgv">0.00</span></h5>
        <h4>Total: S/ <span id="lblTotal">0.00</span></h4>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Registrar venta</button>
        <a href="/tienda_accesorios/index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<script>
const productos = <?= json_encode($productos) ?>;

const tbody = document.querySelector('#tablaDetalle tbody');

function crearFila() {
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="idproducto[]" class="form-select select-producto">
                <option value="">-- Producto --</option>
                ${productos.map(p => `<option value="${p.idproducto}" data-precio="${p.preuni}" data-stock="${p.stock}">${p.nomproducto} (stock: ${p.stock})</option>`).join('')}
            </select>
        </td>
        <td><input type="number" name="cant[]" min="1" value="1" class="form-control input-cant"></td>
        <td class="precio-unit">0.00</td>
        <td class="subtotal">0.00</td>
        <td><button type="button" class="btn btn-sm btn-danger btn-quitar">X</button></td>
    `;
    tbody.appendChild(tr);
    actualizarFila(tr);
}

function actualizarFila(tr) {
    const select = tr.querySelector('.select-producto');
    const cantInput = tr.querySelector('.input-cant');
    const opt = select.selectedOptions[0];
    const precio = opt ? parseFloat(opt.dataset.precio || 0) : 0;
    const cant = parseInt(cantInput.value || 0);
    const subtotal = precio * cant;
    tr.querySelector('.precio-unit').textContent = precio.toFixed(2);
    tr.querySelector('.subtotal').textContent = subtotal.toFixed(2);
    actualizarTotales();
}

function actualizarTotales() {
    let valorventa = 0;
    document.querySelectorAll('.subtotal').forEach(td => valorventa += parseFloat(td.textContent || 0));
    const igv = valorventa * 0.18;
    document.getElementById('lblValorVenta').textContent = valorventa.toFixed(2);
    document.getElementById('lblIgv').textContent = igv.toFixed(2);
    document.getElementById('lblTotal').textContent = (valorventa + igv).toFixed(2);
}

document.getElementById('btnAgregarFila').addEventListener('click', crearFila);

tbody.addEventListener('change', (e) => {
    if (e.target.classList.contains('select-producto') || e.target.classList.contains('input-cant')) {
        actualizarFila(e.target.closest('tr'));
    }
});

tbody.addEventListener('click', (e) => {
    if (e.target.classList.contains('btn-quitar')) {
        e.target.closest('tr').remove();
        actualizarTotales();
    }
});

crearFila();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
