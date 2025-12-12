<?php
require_once __DIR__ . "/../../config/config.php";

// Validar ID recibido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: readcompras.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener compra actual
try {
    $stmt = $conn->prepare("SELECT * FROM compras WHERE id = ?");
    $stmt->execute([$id]);
    $compra = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$compra) {
        header("Location: readcompras.php");
        exit();
    }
} catch (PDOException $e) {
    die("Error al obtener compra: " . htmlspecialchars($e->getMessage()));
}

// Datos antiguos
$old_producto_id = (int) $compra['producto_id'];
$old_cantidad = (int) $compra['cantidad'];

// Obtener lista de productos (para el select del formulario)
try {
    $productos = $conn->query("SELECT id, nombre, precio FROM productos");
} catch (PDOException $e) {
    die("Error al obtener productos: " . htmlspecialchars($e->getMessage()));
}

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Datos enviados
    $producto_id = (int) $_POST['producto_id'];
    $cantidad = (int) $_POST['cantidad'];

    // Validar cantidad
    if ($cantidad < 1) {
        die("Error: Cantidad inválida.");
    }

    try {
        // Empezar transacción
        $conn->beginTransaction();

        // Obtener precio actual del producto seleccionado
        $stmt = $conn->prepare("SELECT precio FROM productos WHERE id = ? FOR UPDATE");
        $stmt->execute([$producto_id]);
        $precio = $stmt->fetchColumn();

        if ($precio === false) {
            throw new Exception("Producto seleccionado no existe.");
        }

        $precio = (float) $precio;
        $total = $precio * $cantidad;

        // Si el producto no cambió, ajustar stock según diferencia (nuevo - antiguo)
        if ($producto_id === $old_producto_id) {
            $diff = $cantidad - $old_cantidad; // si diff >0 => sumar stock; si diff <0 => restar stock
            if ($diff !== 0) {
                $updStock = $conn->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
                $updStock->execute([$diff, $producto_id]);
            }
        } else {
            // Producto cambió:
            // 1) Restar la cantidad anterior del producto viejo (quitar la compra anterior)
            $restarAnt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $restarAnt->execute([$old_cantidad, $old_producto_id]);

            // 2) Sumar la nueva cantidad al producto nuevo
            $sumarNuevo = $conn->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
            $sumarNuevo->execute([$cantidad, $producto_id]);
        }

        // Actualizar la fila de compras con los nuevos valores (precio y total calculados)
        $sql = "UPDATE compras 
                SET producto_id = ?, cantidad = ?, precio = ?, total = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$producto_id, $cantidad, $precio, $total, $id]);

        // Confirmar
        $conn->commit();

        header("Location: readcompras.php");
        exit();

    } catch (Exception $e) {
        // Deshacer en caso de error
        if ($conn->inTransaction()) $conn->rollBack();
        die("Error al actualizar: " . htmlspecialchars($e->getMessage()));
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width:720px;">
        
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Editar Compra #<?= htmlspecialchars($id) ?></h5>
        </div>

        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Producto</label>
                    <select name="producto_id" class="form-control" required>
                        <?php 
                        // Reiniciar el cursor de $productos
                        $productos = $conn->query("SELECT id, nombre, precio FROM productos");
                        while ($row = $productos->fetch(PDO::FETCH_ASSOC)): ?>
                            <option value="<?= $row['id'] ?>" 
                                <?= $row['id'] == $compra['producto_id'] ? "selected" : "" ?>>
                                <?= htmlspecialchars($row['nombre']) ?> — Precio: $<?= number_format($row['precio'], 2) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control" 
                           value="<?= htmlspecialchars($compra['cantidad']) ?>" min="1" required>
                </div>

                <div class="alert alert-info">
                    <strong>Nota:</strong> El precio y total se calcularán automáticamente según el precio actual del producto.
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="readcompras.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>

    </div>
</div>

</body>
</html>