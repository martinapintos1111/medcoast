<?php

require_once 'conexion.php'; 

$message = "";
$nombre = "";
$apellido = "";
$email = "";
$password = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');


    if (empty($nombre) || empty($apellido) || empty($email) || empty($password)) {
        $message = "Error: Todos los campos son obligatorios.";
    } else {

        $stmt = $conn->prepare("INSERT INTO pacientes (nombre, apellido, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $apellido, $email, $password);
        
        try {
            if ($stmt->execute()) {
                $nombre = $apellido = $email = $password = "";
header("Location: iniciar_sesion.php");
            } else {
                $message = "Error al guardar el registro: " . $stmt->error;
            }
        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() === 1062) {
                $message = "Error: El email '" . htmlspecialchars($email) . "' ya se encuentra registrado.";
            } else {
                $message = "Error de base de datos: (" . $e->getCode() . ") " . $e->getMessage();
            }
        }
        
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCoast® - Registro</title>
</head>
<body>
    
    <!-- Mostrar mensaje de éxito o error -->
    <?php if (!empty($message)) echo "<p><strong>$message</strong></p>"; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"><br><br>
        
        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($apellido); ?>"><br><br>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>
        
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>"><br><br>
        
        <input type="submit" value="Enviar">
    </form>
    
</body>
</html>