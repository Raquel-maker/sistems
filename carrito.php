<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Carrito</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<nav>
    <h2>🛒 Carrito</h2>
    <a href="index.php">Volver</a>
</nav>

<div class="container">
    <div class="card">
        <ul>
        <?php
        $total = 0;
        if (!empty($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $id) {
               
                $stmt = $conn->prepare("SELECT nombre, precio FROM productos WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $res = $stmt->get_result();
                
                if ($p = $res->fetch_assoc()) {
                    echo "<li><span>{$p['nombre']}</span> <strong>$ {$p['precio']}</strong></li>";
                    $total += $p['precio'];
                    
if ($p = $res->fetch_assoc()) {
    echo "<li>
            <div style='display:flex; align-items:center; gap:10px;'>
                <img src='img/{$p['imagen']}' style='width:40px; height:40px; border-radius:5px;'>
                <span>{$p['nombre']}</span>
            </div>
            <strong>$ {$p['precio']}</strong>
          </li>";
    $total += $p['precio'];
}
                }
            }
           
        } else {
            echo "<p>Carrito vacío</p>";
        }
        ?>
        </ul>
        <h3 class="total">Total: $<?php echo number_format($total, 2); ?></h3>
    </div>
    <div class="card">
    <ul>
        </ul>
    <h3 class="total">Total: $<?php echo number_format($total, 2); ?></h3>

    <?php if ($total > 0): ?>
        <a href="finalizar_compra.php" class="btn" style="background: #22c55e; color: white; width: 100%; text-align: center; margin-top: 20px;">
            ✅ Finalizar Compra
        </a>
    <?php endif; ?>
</div>
</div>

</body>
</html>
