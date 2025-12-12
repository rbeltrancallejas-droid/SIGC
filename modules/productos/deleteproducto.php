<?php
session_start();
require_once __DIR__ . "/../../config/config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: readproducto.php");
    exit();
}

try {
    // Verificar si el producto tiene ventas asociadas
    $checkStmt = $conn->prepare("SELECT COUNT(*) as total FROM ventas WHERE producto_id = :id");
    $checkStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $checkStmt->execute();
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if ($result['total'] > 0) {
        $_SESSION['error'] = "No se puede eliminar el producto porque tiene {$result['total']} venta(s) registrada(s).";
        header("Location: readproducto.php");
        exit();
    }

    // Obtener imagen
    $stmt = $conn->prepare("SELECT imagen FROM productos WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $imagen = $row['imagen'];

        // Eliminar producto
        $del = $conn->prepare("DELETE FROM productos WHERE id = :id");
        $del->bindParam(':id', $id, PDO::PARAM_INT);

        if ($del->execute()) {
            // Eliminar imagen física
            if (!empty($imagen) && file_exists("../../imagen/" . $imagen)) {
                @unlink("../../imagen/" . $imagen);
            }
            $_SESSION['success'] = "Producto eliminado correctamente.";
        }
    }
    
} catch (PDOException $e) {
    $_SESSION['error'] = "Error al eliminar: " . $e->getMessage();
}

header("Location: readproducto.php");
exit();
?>
