<?php

// Edición de categorías. Valida que una categoría no pueda ser su propio
// padre, para no romper la jerarquía Hombre/Mujer → subcategoría.

require_once __DIR__ . '/../config/conexion.php';

$id = $_GET['id'] ?? '';
if ($id === '') {
    header('Location: listar.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomcategoria     = trim($_POST['nomcategoria']);
    $idcategoriapadre = $_POST['idcategoriapadre'] !== '' ? $_POST['idcategoriapadre'] : null;

    if ($idcategoriapadre === $id) {
        $error = 'Una categoría no puede ser su propia categoría padre.';
    } elseif ($nomcategoria === '') {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $conexion->prepare(
            "UPDATE Categorias SET nomcategoria = :nombre, idcategoriapadre = :padre
             WHERE idcategoria = :id"
        );
        $stmt->execute([
            ':nombre' => $nomcategoria,
            ':padre'  => $idcategoriapadre,
            ':id'     => $id,
        ]);

        header('Location: listar.php?msg=Categoría actualizada correctamente');
        exit;
    }
}

$stmt = $conexion->prepare("SELECT * FROM Categorias WHERE idcategoria = :id");
$stmt->execute([':id' => $id]);
$categoria = $stmt->fetch();

if (!$categoria) {
    header('Location: listar.php?msg=Categoría no encontrada');
    exit;
}

// Categorías raíz distintas de la propia (para no crear ciclos de un solo nivel)
$stmt = $conexion->prepare(
    "SELECT idcategoria, nomcategoria FROM Categorias WHERE idcategoriapadre IS NULL AND idcategoria != :id"
);
$stmt->execute([':id' => $id]);
$raices = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h3>Editar categoría — <?= htmlspecialchars($categoria['idcategoria']) ?></h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="row g-3">
    <div class="col-md-5">
        <label class="form-label">Nombre</label>
        <input type="text" name="nomcategoria" class="form-control"
               value="<?= htmlspecialchars($categoria['nomcategoria']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Categoría padre</label>
        <select name="idcategoriapadre" class="form-select">
            <option value="">— Ninguna (categoría raíz) —</option>
            <?php foreach ($raices as $r): ?>
                <option value="<?= htmlspecialchars($r['idcategoria']) ?>"
                    <?= $r['idcategoria'] === $categoria['idcategoriapadre'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['nomcategoria']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
