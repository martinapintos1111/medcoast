Iniciar sesion
 · PHP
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
    <title>Iniciar sesión | Med Coast</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<style>
:root{
  --ink:#10303d;
  --muted:#5b7580;
  --teal:#0f8b8d;
  --teal-dark:#0a6c6e;
  --mist:#f3f9f9;
  --soft:#e2f2f1;
  --line:#d9e7e8;
  --error-bg:#fff4f1;
  --error-line:#f3c9bf;
  --error-ink:#8a2c1b;
  --radius:18px;
  --font:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",sans-serif;
}

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}

body{
  font-family:var(--font);
  color:var(--ink);
  background:#fff;
  line-height:1.55;
  overflow-x:hidden;
}

:focus-visible{outline:3px solid var(--teal);outline-offset:3px;border-radius:8px}

/* ---------- Header ---------- */
.header{background:#fff;border-bottom:1px solid var(--line)}

.header-content{
  max-width:1120px;margin:auto;padding:12px 24px;
  display:flex;justify-content:space-between;align-items:center;gap:16px;
}

.brand{
  display:flex;align-items:center;gap:10px;
  text-decoration:none;color:var(--ink);font-weight:800;font-size:1.15rem;
}

.logo{width:42px;height:42px;object-fit:contain}

.nav{display:flex;align-items:center;gap:26px}
.nav a{color:var(--ink);text-decoration:none;font-weight:600;font-size:.93rem}
.nav a:hover{color:var(--teal)}
.nav .register-btn{
  background:var(--teal);color:#fff;padding:10px 20px;border-radius:999px;transition:background .2s;
}
.nav .register-btn:hover{background:var(--teal-dark);color:#fff}

/* ---------- Contenedor de la página ---------- */
.auth{
  min-height:calc(100vh - 67px);
  display:flex;align-items:center;justify-content:center;
  padding:48px 20px;
  background:
    radial-gradient(900px 380px at 85% -10%,var(--soft),transparent 70%),
    linear-gradient(180deg,var(--mist),#fff 70%);
}

.auth-card{
  width:100%;max-width:440px;
  padding:clamp(24px,5vw,40px);
  background:#fff;border:1px solid var(--line);border-radius:24px;
  box-shadow:0 20px 50px rgba(16,48,61,.08);
}

.auth-card h1{
  font-size:1.7rem;font-weight:800;letter-spacing:-.02em;line-height:1.2;margin-bottom:8px;
}

.auth-card .lead{color:var(--muted);margin-bottom:26px}

/* ---------- Mensaje de error ---------- */
.error-msg{
  margin-bottom:20px;padding:12px 16px;
  background:var(--error-bg);border:1px solid var(--error-line);border-radius:12px;
  color:var(--error-ink);font-size:.92rem;font-weight:600;
}

/* ---------- Formulario ---------- */
.field{margin-bottom:18px}

.field label{display:block;font-size:.85rem;font-weight:700;margin-bottom:6px}

.field input[type="email"],
.field input[type="password"],
.field input[type="text"],
.field select{
  width:100%;padding:13px 16px;
  border:1px solid var(--line);border-radius:12px;background:#fff;
  font:inherit;font-size:.95rem;color:var(--ink);
  transition:border-color .2s,box-shadow .2s;
}

.field input::placeholder{color:#93a8b0}

.field input:hover,
.field select:hover{border-color:#b9d3d4}

.field input:focus,
.field select:focus{
  outline:none;border-color:var(--teal);
  box-shadow:0 0 0 4px rgba(15,139,141,.15);
}

.field select{
  padding-right:42px;cursor:pointer;
  appearance:none;-webkit-appearance:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%230f8b8d' stroke-width='2' stroke-linecap='round'%3E%3Cpath d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 16px center;
}

/* Mostrar contraseña */
.show-password{
  display:flex;align-items:center;gap:10px;
  margin:-4px 0 24px;font-size:.9rem;color:var(--muted);cursor:pointer;
}
.show-password input{
  width:18px;height:18px;accent-color:var(--teal);cursor:pointer;
}

/* Botón principal */
.btn-primary{
  width:100%;padding:14px 20px;
  border:0;border-radius:999px;cursor:pointer;
  background:var(--teal);color:#fff;
  font:inherit;font-size:1rem;font-weight:700;
  transition:background .2s,transform .1s;
}
.btn-primary:hover{background:var(--teal-dark)}
.btn-primary:active{transform:scale(.99)}

/* Link inferior */
.link-text{margin-top:24px;text-align:center;font-size:.93rem;color:var(--muted)}
.link-text a{color:var(--teal-dark);font-weight:700;text-underline-offset:3px}
.link-text a:hover{color:var(--teal)}

/* ---------- Responsive ---------- */
@media(max-width:600px){
  .header-content{padding:12px 16px}
  .nav{gap:14px}
  .nav a{font-size:.85rem}
  .nav .register-btn{padding:8px 14px}
  .auth{padding:32px 16px;align-items:flex-start}
}

@media(prefers-reduced-motion:reduce){
  *{transition:none!important}
}
</style>

<body>
 
    <header class="header">
        <div class="header-content">
            <a href="index.html" class="brand" aria-label="Med Coast, inicio">
                <img src="img/logo.png" alt="" class="logo" width="42" height="42">
                Med Coast
            </a>
            <nav class="nav" aria-label="Principal">
                <a href="especialistas.php">Especialistas</a>
                <a href="registros.html" class="register-btn">Registrate</a>
            </nav>
        </div>
    </header>
 
    <main class="auth">
        <div class="auth-card">
 
            <h1>Bienvenido de nuevo</h1>
            <p class="lead">Iniciá sesión con tu cuenta para continuar.</p>
 
            <?php if (!empty($error)) : ?>
                <p class="error-msg" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>
 
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
 
                <div class="field">
                    <label for="tipo_usuario">Tipo de cuenta</label>
                    <select id="tipo_usuario" name="tipo_usuario" required>
                        <option value="" disabled <?php echo empty($tipo_usuario ?? '') ? 'selected' : ''; ?>>Seleccioná tu tipo de cuenta</option>
                        <option value="paciente" <?php echo ($tipo_usuario ?? '') === 'paciente' ? 'selected' : ''; ?>>Paciente</option>
                        <option value="especialista" <?php echo ($tipo_usuario ?? '') === 'especialista' ? 'selected' : ''; ?>>Especialista</option>
                        <option value="consultorio" <?php echo ($tipo_usuario ?? '') === 'consultorio' ? 'selected' : ''; ?>>Consultorio</option>
                        <option value="clinica" <?php echo ($tipo_usuario ?? '') === 'clinica' ? 'selected' : ''; ?>>Clínica</option>
                    </select>
                </div>
 
                <div class="field">
                    <label for="username">Email</label>
                    <input type="email" id="username" name="username" placeholder="tuemail@ejemplo.com" autocomplete="email" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
                </div>
 
                <div class="field">
                    <label for="password-input">Contraseña</label>
                    <input type="password" id="password-input" name="password" autocomplete="current-password" required>
                </div>
 
                <label class="show-password" for="show-password-check">
                    <input type="checkbox" id="show-password-check">
                    Mostrar contraseña
                </label>
 
                <button type="submit" class="btn-primary">Ingresar</button>
            </form>
 
            <p class="link-text">¿No tenés una cuenta? <a href="registros.php">Registrate acá</a>.</p>
 
        </div>
    </main>
 
    <script>
        const passwordInput = document.getElementById("password-input");
        document.getElementById("show-password-check").addEventListener("change", function () {
            passwordInput.type = this.checked ? "text" : "password";
        });
    </script>
 
</body>
</html>
 