<?php
require_once __DIR__ . "/../../config/config.php";

$stmt = $conn->query("
    SELECT v.*, c.nombre AS cliente, p.nombre AS producto 
    FROM ventas v
    LEFT JOIN clientes c ON v.cliente_id = c.id
    LEFT JOIN productos p ON v.producto_id = p.id
    ORDER BY v.id DESC
");
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ventas Registradas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-4">

    <div class="d-flex justify-content-between mb-3">
        <h3 class="m-0">Ventas Registradas</h3>
        <a href="createventas.php" class="btn btn-success">+ Nueva Venta</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($ventas) === 0): ?>
                            <tr><td colspan="8" class="text-center p-4">No hay ventas registradas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ventas as $v): ?>
                                <tr>
                                    <td class="text-center"><?= $v['id'] ?></td>
                                    <td><?= htmlspecialchars($v['cliente']) ?></td>
                                    <td><?= htmlspecialchars($v['producto']) ?></td>
                                    <td class="text-center"><?= $v['cantidad'] ?></td>
                                    <td>$<?= number_format($v['total'], 2) ?></td>
                                    <td><?= htmlspecialchars($v['estado']) ?></td>
                                    <td><?= $v['fecha_venta'] ?></td>

                                    <td class="text-center">
                                        <a href="updateventas.php?id=<?= $v['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="deleteventas.php?id=<?= $v['id'] ?>" class="btn btn-danger btn-sm"
                                           onclick="return confirm('¿Eliminar venta?')">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
</body>
</html>
