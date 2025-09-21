<?php
require_once __DIR__ . '/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM productos WHERE idProducto = ?");
$stmt->execute([$id]);
$productoRow = $stmt->fetch();
if (!$productoRow) { header("Location: index.php"); exit; }

$marcas = $pdo->query("SELECT idMarca AS idmarca, marca FROM marcas ORDER BY marca")->fetchAll();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = trim($_POST['producto'] ?? '');
    $idMarca = $_POST['idMarca'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio_costo = $_POST['precio_costo'] ?? '';
    $precio_venta = $_POST['precio_venta'] ?? '';
    $existencia = $_POST['existencia'] ?? '';

    if ($producto === '') $errors[] = "El nombre del producto es obligatorio.";
    if ($idMarca === '' || !ctype_digit($idMarca)) $errors[] = "Seleccione una marca válida.";
    if (!is_numeric($precio_costo)) $errors[] = "Costo inválido.";
    if (!is_numeric($precio_venta)) $errors[] = "Precio de venta inválido.";
    if (!ctype_digit((string)$existencia)) $errors[] = "Existencia inválida.";

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE productos SET producto=?, idMarca=?, descripcion=?, precio_costo=?, precio_venta=?, existencia=? WHERE idProducto=?");
        $stmt->execute([$producto, (int)$idMarca, $descripcion, (float)$precio_costo, (float)$precio_venta, (int)$existencia, $id]);
        header("Location: index.php?msg=Producto%20actualizado");
        exit;
    }
}

include __DIR__ . '/partials/header.php';
?>

<h2>Editar producto #<?= h($id) ?></h2>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul class="m-0">
      <?php foreach ($errors as $e) echo '<li>' . h($e) . '</li>'; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card p-3">
  <form method="post">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Producto</label>
        <input type="text" name="producto" class="form-control" maxlength="50" required value="<?= h($_POST['producto'] ?? $productoRow['producto']) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Marca</label>
        <select name="idMarca" class="form-select" required>
          <option value="">Seleccione...</option>
          <?php foreach ($marcas as $m): ?>
            <option value="<?= h($m['idmarca']) ?>" <?= (($productoRow['idMarca'] == $m['idmarca']) || (($_POST['idMarca'] ?? '') == $m['idmarca'])) ? 'selected' : '' ?>>
              <?= h($m['marca']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-12">
        <label class="form-label">Descripción</label>
        <input type="text" name="descripcion" class="form-control" maxlength="100" value="<?= h($_POST['descripcion'] ?? $productoRow['descripcion']) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Precio costo (Q)</label>
        <input type="number" step="0.01" name="precio_costo" class="form-control" required value="<?= h($_POST['precio_costo'] ?? $productoRow['precio_costo']) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Precio venta (Q)</label>
        <input type="number" step="0.01" name="precio_venta" class="form-control" required value="<?= h($_POST['precio_venta'] ?? $productoRow['precio_venta']) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Existencia</label>
        <input type="number" name="existencia" class="form-control" required value="<?= h($_POST['existencia'] ?? $productoRow['existencia']) ?>">
      </div>
    </div>
    <div class="mt-3">
      <a class="btn btn-secondary" href="index.php">Cancelar</a>
      <button class="btn btn-primary">Actualizar</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
