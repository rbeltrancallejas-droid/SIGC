<?php
require_once __DIR__ . "/../../config/config.php";

$id = $_GET["id"];

// Obtener producto
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute([":id" => $id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe el producto, redirigir
if (!$p) {
    header("Location: readproducto.php");
    exit();
}

// Obtener proveedores
$proveedores = $conn->query("SELECT * FROM proveedores")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    $proveedor_id = $_POST["proveedor_id"];
    $imagen = $p["imagen"]; 

    if (!empty($_FILES["imagen"]["name"])) {
        $nombreImagen = time() . "_" . $_FILES["imagen"]["name"];
        $ruta = "../../imagen/" . $nombreImagen;

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta)) {
            // Eliminar imagen anterior si existe
            if (!empty($p['imagen']) && file_exists("../../imagen/" . $p['imagen'])) {
                @unlink("../../imagen/" . $p['imagen']);
            }
            $imagen = $nombreImagen;
        }
    }

    $sql = "UPDATE productos SET 
                nombre=:nombre,
                descripcion=:descripcion,
                precio=:precio,
                stock=:stock,
                imagen=:imagen,
                proveedor_id=:proveedor_id
            WHERE id=:id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":nombre" => $nombre,
        ":descripcion" => $descripcion,
        ":precio" => $precio,
        ":stock" => $stock,
        ":imagen" => $imagen,
        ":proveedor_id" => $proveedor_id,
        ":id" => $id
    ]);

    header("Location: readproducto.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width:720px;">
        
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Editar Producto</h5>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="<?= htmlspecialchars($p['nombre']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($p['descripcion']) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio ($)</label>
                        <input type="number" step="0.01" name="precio" class="form-control" 
                               value="<?= htmlspecialchars($p['precio']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" 
                               value="<?= htmlspecialchars($p['stock']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Proveedor</label>
                    <select name="proveedor_id" class="form-control" required>
                        <?php foreach ($proveedores as $prov): ?>
                            <option value="<?= $prov['id'] ?>" <?= $prov["id"] == $p["proveedor_id"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($prov["nombre"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagen actual</label>
                    <?php if (!empty($p['imagen']) && file_exists("../../imagen/".$p['imagen'])): ?>
                        <div class="mb-2">
                            <img src="../../imagen/<?= htmlspecialchars($p['imagen']) ?>" 
                                 alt="Imagen actual" class="img-thumbnail" style="max-width: 200px;">
                        </div>
                    <?php else: ?>
                        <div class="text-muted small mb-2">Sin imagen</div>
                    <?php endif; ?>
                    <label class="form-label">Cambiar imagen (opcional)</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="readproducto.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>

    </div>
</div>

</body>
</html>