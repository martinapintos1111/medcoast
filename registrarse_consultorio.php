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
        $stmt = $conn->prepare("INSERT INTO consultorios (nombre, telefono, imagen, habilitacion, email, descripcion, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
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
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar consultorio | Med Coast</title>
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

/* ---------- Página ---------- */
.auth{
  min-height:calc(100vh - 67px);
  display:flex;justify-content:center;
  padding:48px 20px 72px;
  background:
    radial-gradient(900px 380px at 85% -10%,var(--soft),transparent 70%),
    linear-gradient(180deg,var(--mist),#fff 70%);
}

.auth-card{
  width:100%;max-width:580px;height:fit-content;
  padding:clamp(24px,5vw,40px);
  background:#fff;border:1px solid var(--line);border-radius:24px;
  box-shadow:0 20px 50px rgba(16,48,61,.08);
}

.auth-card h1{font-size:1.7rem;font-weight:800;letter-spacing:-.02em;line-height:1.2;margin-bottom:8px}
.auth-card .lead{color:var(--muted);margin-bottom:26px}

/* ---------- Mensaje de error ---------- */
.error-msg{
  margin-bottom:20px;padding:12px 16px;
  background:var(--error-bg);border:1px solid var(--error-line);border-radius:12px;
  color:var(--error-ink);font-size:.92rem;font-weight:600;
}

/* ---------- Formulario ---------- */
.field{margin-bottom:18px}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}

.field label{display:block;font-size:.85rem;font-weight:700;margin-bottom:6px}
.field .opt{font-weight:500;color:var(--muted)}
.field .hint{margin-top:6px;font-size:.8rem;color:var(--muted)}

.field input[type="text"],
.field input[type="email"],
.field input[type="tel"],
.field input[type="password"],
.field select,
.field textarea{
  width:100%;padding:13px 16px;
  border:1px solid var(--line);border-radius:12px;background:#fff;
  font:inherit;font-size:.95rem;color:var(--ink);
  transition:border-color .2s,box-shadow .2s;
}

.field textarea{resize:vertical;min-height:120px;line-height:1.5}
.field ::placeholder{color:#93a8b0}

.field input:hover,
.field select:hover,
.field textarea:hover{border-color:#b9d3d4}

.field input:focus,
.field select:focus,
.field textarea:focus{
  outline:none;border-color:var(--teal);
  box-shadow:0 0 0 4px rgba(15,139,141,.15);
}

.field select{
  padding-right:42px;cursor:pointer;
  appearance:none;-webkit-appearance:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%230f8b8d' stroke-width='2' stroke-linecap='round'%3E%3Cpath d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 16px center;
}

/* Subir imagen */
.field input[type="file"]{
  width:100%;padding:8px;
  border:1px dashed #b9d3d4;border-radius:12px;background:var(--mist);
  font:inherit;font-size:.9rem;color:var(--muted);cursor:pointer;
}
.field input[type="file"]::file-selector-button{
  margin-right:12px;padding:9px 16px;
  border:0;border-radius:999px;background:var(--soft);color:var(--teal-dark);
  font:inherit;font-weight:700;font-size:.88rem;cursor:pointer;transition:background .2s,color .2s;
}
.field input[type="file"]::file-selector-button:hover{background:var(--teal);color:#fff}

/* Mostrar contraseña */
.show-password{
  display:flex;align-items:center;gap:10px;
  margin:-4px 0 24px;font-size:.9rem;color:var(--muted);cursor:pointer;
}
.show-password input{width:18px;height:18px;accent-color:var(--teal);cursor:pointer}

/* ---------- Para los campos que hoy están comentados ---------- */

/* Enlace "Seleccionar ubicación en Google Maps" */
.map-link{
  display:inline-flex;align-items:center;gap:8px;
  padding:11px 18px;border:1px solid var(--line);border-radius:999px;
  color:var(--teal-dark);font-weight:700;font-size:.92rem;text-decoration:none;
  transition:background .2s,border-color .2s;
}
.map-link:hover{background:var(--mist);border-color:var(--teal)}

/* Lista de especialistas del consultorio */
.especialistas-fields{display:grid;gap:10px}

/* ---------- Botón y enlaces ---------- */
.btn-primary{
  width:100%;padding:14px 20px;
  border:0;border-radius:999px;cursor:pointer;
  background:var(--teal);color:#fff;
  font:inherit;font-size:1rem;font-weight:700;
  transition:background .2s,transform .1s;
}
.btn-primary:hover{background:var(--teal-dark)}
.btn-primary:active{transform:scale(.99)}

.link-text{margin-top:24px;text-align:center;font-size:.93rem;color:var(--muted)}
.link-text a{color:var(--teal-dark);font-weight:700;text-underline-offset:3px}
.link-text a:hover{color:var(--teal)}

/* ---------- Responsive ---------- */
@media(max-width:600px){
  .header-content{padding:12px 16px}
  .nav{gap:14px}
  .nav a{font-size:.85rem}
  .nav .register-btn{padding:8px 14px}
  .auth{padding:32px 16px 56px}
  .field-row{grid-template-columns:1fr;gap:0}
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
                <a href="iniciar_sesion.php" class="register-btn">Iniciar sesión</a>
            </nav>
        </div>
    </header>

    <main class="auth">
        <div class="auth-card">

            <h1>Registrá tu consultorio</h1>
            <p class="lead">Completá los datos para crear la cuenta de tu consultorio en Med Coast.</p>

            <?php if (!empty($message)) : ?>
                <p class="error-msg" role="alert"><?php echo $message; ?></p>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">

                <div class="field">
                    <label for="nombre">Nombre del consultorio</label>
                    <input type="text" id="nombre" name="nombre" autocomplete="organization" value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="telefono">Teléfono <span class="opt">(opcional)</span></label>
                        <input type="tel" id="telefono" name="telefono" autocomplete="tel" inputmode="tel" value="<?php echo htmlspecialchars($telefono); ?>">
                    </div>

                    <div class="field">
                        <label for="habilitacion">Habilitación <span class="opt">(opcional)</span></label>
                        <input type="text" id="habilitacion" name="habilitacion" value="<?php echo htmlspecialchars($habilitacion); ?>">
                    </div>
                </div>

                <div class="field">
                    <label for="imagen">Imagen <span class="opt">(opcional)</span></label>
                    <input type="file" name="imagen" id="imagen" accept="image/*">
                    <p class="hint">Un logo o una foto del consultorio.</p>
                </div>

                <div class="field">
                    <label for="descripcion">Descripción del consultorio <span class="opt">(opcional)</span></label>
                    <textarea name="descripcion" id="descripcion" rows="5" placeholder="Escribí una descripción del consultorio..."><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="consultorio@ejemplo.com" autocomplete="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required>
                </div>

                <label class="show-password" for="show-password-check">
                    <input type="checkbox" id="show-password-check">
                    Mostrar contraseña
                </label>

                <button type="submit" class="btn-primary">Registrarme como consultorio</button>
            </form>

            <p class="link-text">¿Ya tenés una cuenta? <a href="iniciar_sesion.php">Iniciá sesión</a>.</p>

        </div>
    </main>

    <script>
        const passwordInput = document.getElementById("password");
        document.getElementById("show-password-check").addEventListener("change", function () {
            passwordInput.type = this.checked ? "text" : "password";
        });
    </script>

</body>
</html>
<!--
 agregar redes sociales
        <label for="obras_sociales">Obras sociales:</label>
        <select name="obras_sociales" id="obras_sociales">
                <option value="" disabled selected>Seleccionar obra social</option>
                <option value="osea">OSEA</option>
                <option value="pami">PAMI</option>
                <option value="galeno">Galeno</option>
                <option value="otra">Otra</option>
        </select><br><br>


        <a href="https://www.google.com/maps" target="_blank">
                <p>Seleccionar ubicación en Google Maps</p>
        </a><br><br>

    <label for="especialidad">Especialistas</label>
        <input type="text" id="apellido" name="apellido"><br><br>
        <input type="text" id="apellido" name="apellido"><br><br>
            <input type="text" id="apellido" name="apellido"><br><br>
-->
