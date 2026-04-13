<?php include "config.php"; ?>
<?php 
// Filtramos la consulta para que no traiga registros vacíos de la base de datos
$result = $conn->query("SELECT * FROM productos WHERE nombre IS NOT NULL AND nombre != ''"); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ferretería</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<nav>
    <h2>🛠️ Ferretería</h2>
    <div>
        <?php if(isset($_SESSION['usuario'])): ?>
            <span>👤 <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
            <a href="logout.php">Salir</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
        <a href="carrito.php">🛒</a>
    </div>
</nav>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;padding:30px;">

<?php while($row = $result->fetch_assoc()): ?>
    <div class="card">
        <div class="product-image">
            <?php 
            // Validación de imagen: si no existe o está vacío, usa default.jpg
            $img = (!empty($row['imagen'])) ? $row['imagen'] : 'default.jpg'; 
            ?>
            <img src="img/<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['nombre']); ?>" style="width:100%; height:150px; object-fit:contain;">
        </div>
        
        <h3><?php echo htmlspecialchars($row['nombre']); ?></h3>
        <p class="price">$<?php echo number_format($row['precio'], 2); ?></p>
        <a class="btn" href="agregar.php?id=<?php echo $row['id']; ?>">Agregar</a>
    </div>
<?php endwhile; ?>

</div>

</body>
</html>