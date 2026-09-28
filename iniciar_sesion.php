<?php
session_start();
require_once 'conexion.php';

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_usuario = $_POST['tipo_usuario'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($tipo_usuario) || empty($username) || empty($password)) {
        $error = "Por favor, completa todos los campos.";
    } else {
        $tabla = "";
        

        switch ($tipo_usuario) {
            case 'paciente':
                $tabla = 'pacientes';
                break;
            case 'especialista':
                $tabla = 'especialistas';
                break;
            case 'consultorio':
                $tabla = 'consultorios';
                break;
            case 'clinica':
                $tabla = 'clinicas';
                break;
            default:
                $error = "Tipo de usuario no valido.";
                break;
        }

        if (empty($error)) {
            $stmt = $conn->prepare("SELECT id, nombre, email, password FROM $tabla WHERE email = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();

                if ($password === $row['password']) {
                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"] = $row['id'];
                    $_SESSION["username"] = $row['nombre'];
                    $_SESSION["tipo_usuario"] = $tipo_usuario;

                    header("location: inicio.html");
                    exit;
                } else {
                    $error = "Contraseña incorrecta.";
                }
            } else {
                $error = "No existe una cuenta registrada con ese email.";
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCoast® - Iniciar Sesión</title>
</head>
<body>

    <h2>Bienvenido de nuevo a Medcoast</h2>
    <p>Inicia sesión con tu cuenta para continuar</p>
    
<?php if (!empty($error)) : ?>
        <p style="color: red; font-weight: bold; background-color: #ffe6e6; padding: 10px; border: 1px solid red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        
        <label for="tipo_usuario">Tipo de Cuenta:</label>
        <select id="tipo_usuario" name="tipo_usuario" required>
            <option value="" disabled selected>Selecciona tu tipo de cuenta</option>
            <option value="paciente">Paciente</option>
            <option value="especialista">Especialista</option>
            <option value="consultorio">Consultorio</option>
            <option value="clinica">Clínica</option>
        </select><br><br>

        <label for="username">Email o Nombre:</label>
        <input type="email" id="username" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required><br><br>
        
        <label for="password-input">Contraseña:</label>
        <input type="password" id="password-input" name="password" required><br><br>
        
        <input type="checkbox" id="show-password-check">
        <label for="show-password-check">Mostrar Contraseña</label><br><br>
        
        <input type="submit" class="btn-primary" value="Ingresar">
    </form>

    <p class="link-text">¿No tenés una cuenta? <a href="registros.php">Registrate acá</a>.</p>

</body>
</html>