<?php
require_once __DIR__ . "/../../config/config.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $empresa = $_POST['empresa'] ?? '';

    // manejo de imagen
    $imagenNombre = '';
    if (!empty($_FILES['imagen']['name'])) {
        $imagenNombre = time() . '_' . basename($_FILES['imagen']['name']);
        $destino = "../../imagen/" . $imagenNombre;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $destino);
    }

    $sql = "INSERT INTO proveedores (nombre, email, telefono, direccion, empresa, imagen)
            VALUES (:nombre, :email, :telefono, :direccion, :empresa, :imagen)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre' => $nombre,
        ':email' => $email,
        ':telefono' => $telefono,
        ':direccion' => $direccion,
        ':empresa' => $empresa,
        ':imagen' => $imagenNombre
    ]);

    header("Location: readproveedor.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Nuevo Proveedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card shadow-sm mx-auto" style="max-width:720px;">
    <div class="card-header bg-success text-white">
      <h5 class="mb-0">Registrar proveedor</h5>
    </div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nombre</label>
            <input name="nombre" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Empresa</label>
            <input name="empresa" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Teléfono</label>
            <input name="telefono" class="form-control" required>
          </div>
          <div class="col-12 mb-3">
            <label class="form-label">Dirección</label>
            <input name="direccion" class="form-control" required>
          </div>
          <div class="col-12 mb-3">
            <label class="form-label">Imagen</label>
            <input name="imagen" type="file" class="form-control">
          </div>
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-success">Guardar</button>
          <a href="readproveedor.php" class="btn btn-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
