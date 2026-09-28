<?php
require_once 'conexion.php'; 

$message = "";
$nombre = "";
$telefono = "";
$habilitacion = "";
$email = "";
$descripcion = "";
$password = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $habilitacion = trim($_POST['habilitacion'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    $nombre_imagen = "";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
        $nombre_imagen = basename($_FILES['imagen']['name']);
    }

    if (empty($nombre) || empty($email) || empty($password)) {
        $message = "Error: Hay campos obligatorios sin completar.";
    } else {
        $stmt = $conn->prepare("INSERT INTO clinicas (nombre, telefono, imagen, habilitacion, email, descripcion, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $nombre, $telefono, $nombre_imagen, $habilitacion, $email, $descripcion, $password);
        
        try {
            if ($stmt->execute()) {
                $nombre = $apellido = $email = $password = "";
header("Location: iniciar_sesion.php");
                exit();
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
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MedCoast®</title>
</head>
<body>
        
    <?php if (!empty($message)) echo "<p><strong>$message</strong></p>"; ?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"><br><br>

        <label for="telefono">Teléfono:</label>
        <input type="number" id="telefono" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>"><br><br>
    
        <label for="imagen">Imagen:</label>
        <input type="file" name="imagen" id="imagen"><br><br>

        <label for="habilitacion">Habilitación:</label>
        <input type="text" id="habilitacion" name="habilitacion" value="<?php echo htmlspecialchars($habilitacion); ?>"><br><br>
               
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>

        <label for="descripcion">Descripción del consultorio:</label>
        <textarea name="descripcion" id="descripcion" rows="5" placeholder="Escribí una descripción del consultorio..."><?php echo htmlspecialchars($descripcion); ?></textarea><br><br>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>"><br><br>

        <input type="submit" value="Registrarme como especialista"><br><br>
</form>
</body>
</html>
<!--agregar redes sociales, especialistas, ubicaciones, obras sociales-->