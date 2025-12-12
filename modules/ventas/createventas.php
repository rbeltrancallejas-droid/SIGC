<?php
require_once __DIR__ . "/../../config/config.php";

// Cuando el formulario se envía
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $cliente_id = $_POST['cliente_id'];
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];
    $total = $_POST['total'];
    $estado = $_POST['estado'];

    try {
        // Iniciar transacción
        $conn->beginTransaction();

        // Verificar stock
        $check = $conn->prepare("SELECT stock FROM productos WHERE id = ? FOR UPDATE");
        $check->execute([$producto_id]);
        $stock = $check->fetchColumn();

        if ($stock < $cantidad) {
            $conn->rollBack();
            die("Error: No hay suficiente stock disponible. Stock actual: $stock");
        }

        // Insertar venta
        $sql = "INSERT INTO ventas (cliente_id, producto_id, cantidad, total, estado)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cliente_id, $producto_id, $cantidad, $total, $estado]);

        // Restar stock
        $updateStock = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $updateStock->execute([$cantidad, $producto_id]);

        // Confirmar transacción
        $conn->commit();

        header("Location: readventas.php");
        exit();
    } catch (PDOException $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        die("Error al registrar la venta: " . htmlspecialchars($e->getMessage()));
    }
}

// Obtener productos y clientes
$productos = $conn->query("SELECT id, nombre, precio, stock FROM productos");
$clientes = $conn->query("SELECT id, nombre FROM clientes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width:720px;">
        
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Registrar Venta</h5>
        </div>

        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Cliente</label>
                    <select name="cliente_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($clientes as $cli): ?>
                            <option value="<?= $cli['id'] ?>"><?= htmlspecialchars($cli['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Producto</label>
                    <select name="producto_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($productos as $prod): ?>
                            <option value="<?= $prod['id'] ?>">
                                <?= htmlspecialchars($prod['nombre']) ?> 
                                — Precio: $<?= $prod['precio'] ?> | Stock: <?= $prod['stock'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" min="1" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total ($)</label>
                        <input type="number" step="0.01" name="total" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="Pendiente">Pendiente</option>
                        <option value="Completada">Completada</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Guardar</button>
                    <a href="readventas.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>

    </div>
</div>

</body>
</html>