<?php
require_once __DIR__ . '/db.php';

// Borrar si viene ?delete=ID con método POST para mayor seguridad
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM productos WHERE idProducto = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=Producto%20eliminado");
    exit;
}

// Obtener productos (JOIN con marcas)
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT p.idProducto, p.producto, p.idMarca, p.descripcion AS descripcion, p.precio_costo, p.precio_venta, p.existencia, m.marca AS marca 
                           FROM productos p 
                           LEFT JOIN marcas m ON m.idMarca = p.idMarca
                           WHERE p.producto LIKE :q OR p.descripcion LIKE :q OR m.marca LIKE :q
                           ORDER BY p.idProducto DESC");
    $stmt->execute([':q' => "%{$search}%"]);
} else {
    $stmt = $pdo->query("SELECT p.idProducto, p.producto, p.idMarca, p.descripcion AS descripcion, p.precio_costo, p.precio_venta, p.existencia, m.marca AS marca 
                         FROM productos p 
                         LEFT JOIN marcas m ON m.idMarca = p.idMarca
                         ORDER BY p.idProducto DESC");
}
$productos = $stmt->fetchAll();

include __DIR__ . '/partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="m-0">Productos</h2>
  <a class="btn btn-success" href="producto_nuevo.php">+ Nuevo producto</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
  <div class="col-md-6">
    <input type="text" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Buscar por nombre, descripción o marca">
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-info w-100" type="submit">Buscar</button>
  </div>
  <div class="col-md-2">
    <a class="btn btn-outline-light w-100" href="index.php">Limpiar</a>
  </div>
</form>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= h($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Producto</th>
          <th>Marca</th>
          <th>Descripción</th>
          <th>Costo</th>
          <th>Venta</th>
          <th>Existencia</th>
          <th style="width:160px;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($productos as $p): ?>
          <tr>
            <td><?= h($p['idProducto']) ?></td>
            <td><?= h($p['producto']) ?></td>
            <td><?= h($p['marca']) ?></td>
            <td><?= h($p['descripcion']) ?></td>
            <td>Q<?= h(number_format($p['precio_costo'], 2)) ?></td>
            <td>Q<?= h(number_format($p['precio_venta'], 2)) ?></td>
            <td><?= h($p['existencia']) ?></td>
            <td>
              <a class="btn btn-sm btn-primary" href="producto_editar.php?id=<?= h($p['idProducto']) ?>">Editar</a>
              <form method="post" action="index.php" class="d-inline" onsubmit="return confirm('¿Eliminar este producto?')">
                <input type="hidden" name="delete_id" value="<?= h($p['idProducto']) ?>">
                <button class="btn btn-sm btn-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
