<?php include "config.php"; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['usuario'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (usuario,password) VALUES (?,?)");
    $stmt->bind_param("ss", $user, $pass);

    if ($stmt->execute()) {
        echo "<p>Usuario creado correctamente</p>";
    } else {
        echo "<p>Error al crear usuario</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registro</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
<div class="card">
<h2>Crear cuenta</h2>
<form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button class="btn">Registrarse</button>
</form>
<p><a href="login.php">Volver al login</a></p>
</div>
</div>

</body>
</html>
