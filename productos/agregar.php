<?php

// Alta/edición de productos (accesorios). El select de categoría solo
// muestra subcategorías (nunca las raíces Hombre/Mujer directamente),
// para que cada producto quede clasificado en el nivel correcto.

require_once __DIR__ . '/../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idproducto  = trim($_POST['idproducto']);
    $nomproducto = trim($_POST['nomproducto']);
    $idproveedor = $_POST['idproveedor'];
    $idcategoria = $_POST['idcategoria'];
    $unimed      = trim($_POST['unimed']);
    $stock       = (int)$_POST['stock'];
    $cosuni      = (float)$_POST['cosuni'];
    $preuni      = (float)$_POST['preuni'];

    if ($idproducto === '' || $nomproducto === '') {
        $error = 'El ID y el nombre del producto son obligatorios.';
    } else {
        $stmt = $conexion->prepare(
            "INSERT INTO Productos (idproducto, idproveedor, nomproducto, unimed, stock, cosuni, preuni, idcategoria, estado)
             VALUES (:id, :prov, :nombre, :unimed, :stock, :cosuni, :preuni, :cat, '1')"
        );
        $stmt->execute([
            ':id'     => $idproducto,
            ':prov'   => $idproveedor,
            ':nombre' => $nomproducto,
            ':unimed' => $unimed,
            ':stock'  => $stock,
            ':cosuni' => $cosuni,
            ':preuni' => $preuni,
            ':cat'    => $idcategoria,
        ]);

        header('Location: listar.php?msg=Producto agregado correctamente');
        exit;
    }
}

$proveedores = $conexion->query("SELECT idproveedor, nomproveedor FROM Proveedores ORDER BY nomproveedor")->fetchAll();

// Solo subcategorías, mostrando el género al que pertenecen
$categorias = $conexion->query(
    "SELECT c.idcategoria, c.nomcategoria, raiz.nomcategoria AS nomgenero
     FROM Categorias c
     JOIN Categorias raiz ON c.idcategoriapadre = raiz.idcategoria
     ORDER BY raiz.nomcategoria, c.nomcategoria"
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Nuevo producto</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-3">
        <label class="form-label">ID</label>
        <input type="text" name="idproducto" maxlength="10" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomproducto" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Categoría (género / subcategoría)</label>
        <select name="idcategoria" class="form-select" required>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= htmlspecialchars($c['idcategoria']) ?>">
                    <?= htmlspecialchars($c['nomgenero']) ?> / <?= htmlspecialchars($c['nomcategoria']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Proveedor</label>
        <select name="idproveedor" class="form-select" required>
            <?php foreach ($proveedores as $p): ?>
                <option value="<?= htmlspecialchars($p['idproveedor']) ?>">
                    <?= htmlspecialchars($p['nomproveedor']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Unidad medida</label>
        <input type="text" name="unimed" class="form-control" value="UND">
    </div>
    <div class="col-md-2">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" value="0" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Costo unitario</label>
        <input type="number" step="0.01" name="cosuni" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Precio venta</label>
        <input type="number" step="0.01" name="preuni" class="form-control" required>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
