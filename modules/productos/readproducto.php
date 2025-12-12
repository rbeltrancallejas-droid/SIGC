<?php
session_start(); // ← AGREGAR ESTO
require_once __DIR__ . "/../../config/config.php";

$sql = "SELECT p.*, pr.nombre AS proveedor 
        FROM productos p
        LEFT JOIN proveedores pr ON p.proveedor_id = pr.id";
$productos = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Lista de Productos</h2>
        <a href="createproducto.php" class="btn btn-primary">Agregar Producto</a>
    </div>

    <!-- ========== MENSAJES DE ALERTA ========== -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error:</strong> <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Éxito:</strong> <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <!-- ======================================== -->

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Proveedor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= $p["id"]; ?></td>
                        <td><img src="../../imagen/<?= $p["imagen"]; ?>" width="70"></td>
                        <td><?= $p["nombre"]; ?></td>
                        <td>$<?= number_format($p["precio"], 2); ?></td>
                        <td><?= $p["stock"]; ?></td>
                        <td><?= $p["proveedor"]; ?></td>
                        <td>
                            <a href="updateproducto.php?id=<?= $p['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="deleteproducto.php?id=<?= $p['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Estás seguro de eliminar este producto?\n\nNota: No se puede eliminar si tiene ventas.');">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- ← AGREGAR ESTE SCRIPT PARA LAS ALERTAS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>