<?php
require_once __DIR__ . '/../config.php';
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body { background:#0b0c10; color:#fff; }

.card { background:#1f2833; border-color:#1f2833; }
a, a:visited { color:#66fcf1; }
.navbar { background:#1f2833; }

/* Campos de formulario */
label { color:#ffffff; }  /* <-- etiqueta en blanco */
.form-label { color:#ffffff; } /* si usas la clase de Bootstrap */

/* Color de texto dentro de los campos */
.form-control,
.form-select {
    background:#0b0c10;
    color:#ffffff;        /* <-- texto blanco */
    border-color:#3a3f44;
}

.form-control::placeholder {
    color:#cccccc;        /* <-- placeholder gris claro */
}

.form-control:focus,
.form-select:focus {
    box-shadow:none;
    border-color:#66fcf1;
}

/* ----- Fix solo para la página Marcas ----- */
h2, h5, label.form-label {
    color: #ffffff;
}

    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg mb-4">
      <div class="container">
        <a class="navbar-brand text-light" href="index.php">CRUD Productos</a>
        <div class="navbar-nav">
          <a class="nav-link text-light" href="index.php">Productos</a>
          <a class="nav-link text-light" href="marcas.php">Marcas</a>
                  </div>
      </div>
    </nav>
    <main class="container">
