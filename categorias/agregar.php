<?php

// Alta de categorías. La tabla Categorias es jerárquica (idcategoriapadre):
// el select de "categoría padre" solo muestra las categorías raíz (Hombre, Mujer),
// así se evita anidar más de un nivel.

require_once __DIR__ . '/../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idcategoria      = trim($_POST['idcategoria']);
    $nomcategoria     = trim($_POST['nomcategoria']);
    $idcategoriapadre = $_POST['idcategoriapadre'] !== '' ? $_POST['idcategoriapadre'] : null;

    if ($idcategoria === '' || $nomcategoria === '') {
        $error = 'El ID y el nombre de la categoría son obligatorios.';
    } else {
        $stmt = $conexion->prepare(
            "INSERT INTO Categorias (idcategoria, nomcategoria, idcategoriapadre)
             VALUES (:id, :nombre, :padre)"
        );
        $stmt->execute([
            ':id'     => $idcategoria,
            ':nombre' => $nomcategoria,
            ':padre'  => $idcategoriapadre,
        ]);

        header('Location: listar.php?msg=Categoría agregada correctamente');
        exit;
    }
}

// Solo se muestran como "padre" las categorías raíz (Hombre / Mujer, etc.)
$raices = $conexion->query(
    "SELECT idcategoria, nomcategoria FROM Categorias WHERE idcategoriapadre IS NULL"
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Nueva categoría</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-3">
        <label class="form-label">ID (2 caracteres)</label>
        <input type="text" name="idcategoria" maxlength="2" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomcategoria" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Categoría padre</label>
        <select name="idcategoriapadre" class="form-select">
            <option value="">— Ninguna (categoría raíz) —</option>
            <?php foreach ($raices as $r): ?>
                <option value="<?= htmlspecialchars($r['idcategoria']) ?>">
                    <?= htmlspecialchars($r['nomcategoria']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="form-text">Deja "Ninguna" si esta categoría es un género raíz (ej. Hombre, Mujer).</div>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
