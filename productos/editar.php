<?php

// Alta/edición de productos (accesorios). El select de categoría solo
// muestra subcategorías (nunca las raíces Hombre/Mujer directamente),
// para que cada producto quede clasificado en el nivel correcto.

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomproducto = trim($_POST['nomproducto']);
    $idproveedor = $_POST['idproveedor'];
    $idcategoria = $_POST['idcategoria'];
    $unimed      = trim($_POST['unimed']);
    $stock       = (int)$_POST['stock'];
    $cosuni      = (float)$_POST['cosuni'];
    $preuni      = (float)$_POST['preuni'];
    $estado      = $_POST['estado'];

    if ($nomproducto === '') {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $conexion->prepare(
            "UPDATE Productos
             SET nomproducto = :nombre, idproveedor = :prov, idcategoria = :cat,
                 unimed = :unimed, stock = :stock, cosuni = :cosuni, preuni = :preuni, estado = :estado
             WHERE idproducto = :id"
        );
        $stmt->execute([
            ':nombre' => $nomproducto,
            ':prov'   => $idproveedor,
            ':cat'    => $idcategoria,
            ':unimed' => $unimed,
            ':stock'  => $stock,
            ':cosuni' => $cosuni,
            ':preuni' => $preuni,
            ':estado' => $estado,
            ':id'     => $id,
        ]);

        header('Location: listar.php?msg=Producto actualizado correctamente');
        exit;
    }
}

$stmt = $conexion->prepare("SELECT * FROM Productos WHERE idproducto = :id");
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: listar.php?msg=Producto no encontrado');
    exit;
}

$proveedores = $conexion->query("SELECT idproveedor, nomproveedor FROM Proveedores ORDER BY nomproveedor")->fetchAll();
$categorias = $conexion->query(
    "SELECT c.idcategoria, c.nomcategoria, raiz.nomcategoria AS nomgenero
     FROM Categorias c
     JOIN Categorias raiz ON c.idcategoriapadre = raiz.idcategoria
     ORDER BY raiz.nomcategoria, c.nomcategoria"
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Editar producto — <?= htmlspecialchars($producto['idproducto']) ?></h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomproducto" class="form-control"
               value="<?= htmlspecialchars($producto['nomproducto']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Categoría (género / subcategoría)</label>
        <select name="idcategoria" class="form-select" required>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= htmlspecialchars($c['idcategoria']) ?>"
                    <?= $c['idcategoria'] === $producto['idcategoria'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nomgenero']) ?> / <?= htmlspecialchars($c['nomcategoria']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
            <option value="1" <?= $producto['estado'] === '1' ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= $producto['estado'] === '0' ? 'selected' : '' ?>>Inactivo</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Proveedor</label>
        <select name="idproveedor" class="form-select" required>
            <?php foreach ($proveedores as $p): ?>
                <option value="<?= htmlspecialchars($p['idproveedor']) ?>"
                    <?= $p['idproveedor'] === $producto['idproveedor'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nomproveedor']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Unidad medida</label>
        <input type="text" name="unimed" class="form-control" value="<?= htmlspecialchars($producto['unimed']) ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" value="<?= (int)$producto['stock'] ?>" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Costo unitario</label>
        <input type="number" step="0.01" name="cosuni" class="form-control" value="<?= htmlspecialchars($producto['cosuni']) ?>" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Precio venta</label>
        <input type="number" step="0.01" name="preuni" class="form-control" value="<?= htmlspecialchars($producto['preuni']) ?>" required>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
