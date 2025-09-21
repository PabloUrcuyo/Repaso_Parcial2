<?php
require_once __DIR__ . '/db.php';

// Crear marca
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nueva_marca'])) {
    $nombre = trim($_POST['nueva_marca']);
    if ($nombre !== '') {
        $stmt = $pdo->prepare("INSERT INTO marcas (marca) VALUES (?)");
        $stmt->execute([$nombre]);
        header("Location: marcas.php?msg=Marca%20creada");
        exit;
    }
}

// Eliminar marca (solo si no está en uso)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_idmarca'])) {
    $id = (int)$_POST['delete_idmarca'];
    try {
        $pdo->beginTransaction();
        // Verificar uso
        $enUso = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE idMarca = ?");
        $enUso->execute([$id]);
        if ($enUso->fetchColumn() > 0) {
            throw new Exception("No se puede eliminar: hay productos usando esta marca.");
        }
        $del = $pdo->prepare("DELETE FROM marcas WHERE idmarca = ?");
        $del->execute([$id]);
        $pdo->commit();
        header("Location: marcas.php?msg=Marca%20eliminada");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

$marcas = $pdo->query("SELECT idMarca AS idmarca, marca FROM marcas ORDER BY marca")->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="m-0">Marcas</h2>
  <a class="btn btn-outline-light" href="index.php">Volver a productos</a>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= h($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= h($error) ?></div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-3">
      <h5>Agregar marca</h5>
      <form method="post" class="d-flex gap-2">
        <input type="text" name="nueva_marca" class="form-control" placeholder="Nombre de la marca" maxlength="50" required>
        <button class="btn btn-success">Guardar</button>
      </form>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <h5>Listado</h5>
      <table class="table table-dark table-striped align-middle">
        <thead><tr><th>ID</th><th>Marca</th><th>Acciones</th></tr></thead>
        <tbody>
          <?php foreach ($marcas as $m): ?>
            <tr>
              <td><?= h($m['idmarca']) ?></td>
              <td><?= h($m['marca']) ?></td>
              <td>
                <form method="post" class="d-inline" onsubmit="return confirm('¿Eliminar esta marca?');">
                  <input type="hidden" name="delete_idmarca" value="<?= h($m['idmarca']) ?>">
                  <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
