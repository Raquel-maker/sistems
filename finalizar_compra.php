<?php
include "config.php";

// 1. Verificamos que el usuario haya iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    echo "<script>alert('Debes iniciar sesión para comprar'); window.location='login.php';</script>";
    exit;
}

// 2. Verificamos que el carrito no esté vacío
if (empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$total = 0;
$nombres_productos = [];

// 3. Obtenemos los detalles de los productos para el registro
foreach ($_SESSION['carrito'] as $id) {
    $stmt = $conn->prepare("SELECT nombre, precio FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($p = $res->fetch_assoc()) {
        $total += $p['precio'];
        $nombres_productos[] = $p['nombre'];
    }
}

$lista_final = implode(", ", $nombres_productos);

// 4. Insertamos en la tabla 'pedidos' (tu 4ta tabla)
$stmt = $conn->prepare("INSERT INTO pedidos (usuario_id, productos, total) VALUES (?, ?, ?)");
$stmt->bind_param("isd", $usuario_id, $lista_final, $total);

if ($stmt->execute()) {
    // 5. Vaciamos el carrito después de la compra exitosa
    unset($_SESSION['carrito']);
    echo "<script>alert('¡Compra realizada con éxito! Gracias por su preferencia.'); window.location='index.php';</script>";
} else {
    echo "Error al procesar el pedido: " . $conn->error;
}
?>