<?php
require_once __DIR__ . "/../../config/config.php";

$id = $_GET['id'];

// Obtener venta original
$stmt = $conn->prepare("SELECT * FROM ventas WHERE id = ?");
$stmt->execute([$id]);
$venta = $stmt->fetch();

if (!$venta) {
    header("Location: readventas.php");
    exit();
}

$old_cantidad = $venta['cantidad'];
$old_producto = $venta['producto_id'];

// Obtener listas
$productos = $conn->query("SELECT id, nombre, precio, stock FROM productos");
$clientes = $conn->query("SELECT id, nombre FROM clientes");

// Si se envía formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $cliente_id = $_POST['cliente_id'];
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];
    $total = $_POST['total'];
    $estado = $_POST['estado'];

    try {
        // Iniciar transacción
        $conn->beginTransaction();

        // Devolver el stock de la venta anterior
        $devolver = $conn->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
        $devolver->execute([$old_cantidad, $old_producto]);

        // Verificar stock disponible del nuevo producto
        $check = $conn->prepare("SELECT stock FROM productos WHERE id = ? FOR UPDATE");
        $check->execute([$producto_id]);
        $stock = $check->fetchColumn();

        if ($stock < $cantidad) {
            $conn->rollBack();
            die("Error: No hay suficiente stock. Stock disponible: $stock");
        }

        // Actualizar venta
        $sql = "UPDATE ventas SET cliente_id=?, producto_id=?, cantidad=?, total=?, estado=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cliente_id, $producto_id, $cantidad, $total, $estado, $id]);

        // Descontar la nueva cantidad
        $restar = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $restar->execute([$cantidad, $producto_id]);

        // Confirmar transacción
        $conn->commit();

        header("Location: readventas.php");
        exit();
    } catch (PDOException $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        die("Error al actualizar la venta: " . htmlspecialchars($e->getMessage()));
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width:720px;">
        
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Editar Venta #<?= htmlspecialchars($id) ?></h5>
        </div>

        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Cliente</label>
                    <select name="cliente_id" class="form-control" required>
                        <?php foreach ($clientes as $cli): ?>
                            <option value="<?= $cli['id'] ?>" <?= $cli['id']==$venta['cliente_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cli['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Producto</label>
                    <select name="producto_id" class="form-control" required>
                        <?php foreach ($productos as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $p['id']==$venta['producto_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre']) ?> — Precio: $<?= number_format($p['precio'], 2) ?> | Stock: <?= $p['stock'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cantidad" value="<?= htmlspecialchars($venta['cantidad']) ?>" min="1" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total ($)</label>
                        <input type="number" step="0.01" name="total" value="<?= htmlspecialchars($venta['total']) ?>" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="Pendiente" <?= $venta['estado']=="Pendiente"?"selected":"" ?>>Pendiente</option>
                        <option value="Completada" <?= $venta['estado']=="Completada"?"selected":"" ?>>Completada</option>
                        <option value="Cancelada" <?= $venta['estado']=="Cancelada"?"selected":"" ?>>Cancelada</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="readventas.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>

    </div>
</div>

</body>
</html>