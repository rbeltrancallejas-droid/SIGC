<?php
require_once __DIR__ . "/../../config/config.php";

$id = $_GET["id"];

$sql = "SELECT * FROM clientes WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $id);
$stmt->execute();
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe el cliente, redirigir
if (!$cliente) {
    header("Location: readcliente.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST["nombre"];
    $email  = $_POST["email"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];

    // Imagen NUEVA o mantener la misma
    if (!empty($_FILES["imagen"]["name"])) {
        $imagen = time() . "_" . $_FILES["imagen"]["name"];
        move_uploaded_file($_FILES["imagen"]["tmp_name"], "../../imagen/" . $imagen);
    } else {
        $imagen = $cliente["imagen"];
    }

    $sql = "UPDATE clientes SET nombre=:nombre, email=:email, telefono=:telefono, direccion=:direccion, imagen=:imagen WHERE id=:id";
    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":nombre", $nombre);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":telefono", $telefono);
    $stmt->bindParam(":direccion", $direccion);
    $stmt->bindParam(":imagen", $imagen);
    $stmt->bindParam(":id", $id);

    if ($stmt->execute()) {
        header("Location: readcliente.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width:720px;">
        
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Actualizar Cliente</h5>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?= htmlspecialchars($cliente['email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" 
                           value="<?= htmlspecialchars($cliente['telefono']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <textarea name="direccion" class="form-control" rows="3" required><?= htmlspecialchars($cliente['direccion']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagen actual</label>
                    <?php if (!empty($cliente['imagen'])): ?>
                        <div class="mb-2">
                            <img src="../../imagen/<?= htmlspecialchars($cliente['imagen']) ?>" 
                                 alt="Imagen actual" class="img-thumbnail" style="max-width: 200px;">
                        </div>
                    <?php endif; ?>
                    <label class="form-label">Cambiar imagen (opcional)</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">Actualizar</button>
                    <a href="readcliente.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>

    </div>
</div>

</body>
</html>