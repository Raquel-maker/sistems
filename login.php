<?php include "config.php"; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();

       // Dentro de login.php, cuando la contraseña es correcta:
if (password_verify($pass, $data['password'])) {
    $_SESSION['usuario'] = $user;
    $_SESSION['usuario_id'] = $data['id']; // <--- ESTA LÍNEA ES VITAL
    header("Location: index.php");
} else {
            echo "<p>Contraseña incorrecta</p>";
        }
    } else {
        echo "<p>Usuario no existe</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
<div class="card">
<h2>Iniciar sesión</h2>
<form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button class="btn">Ingresar</button>
</form>
<p><a href="register.php">Crear cuenta</a></p>
</div>
</div>

</body>
</html>

