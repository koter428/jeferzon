<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Verificar si ya está logueado
if (isset($_SESSION['usuario'])) {
    header("Location: menu.php");
    exit;
}

require_once 'conexion/db.php';

$db = new DB();
$pdo = $db->conectar();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['ajax'])) {
        // AJAX request
        header('Content-Type: application/json');
        $response = ['mensaje' => ''];
        try {
            $usuario = trim($_POST['usuario']);
            $pass = $_POST['pass'];

            // Buscar usuario
            $stmt = $pdo->prepare("SELECT * FROM usuario WHERE usuario = ?");
            $stmt->execute([$usuario]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $estado = $user['estado'] ?? 'ACTIVO'; // Default to ACTIVO if column doesn't exist
                if ($estado == 'BLOQUEADO') {
                    $response['mensaje'] = "Usuario bloqueado. Contacte al administrador.";
                } else {
                    if (md5($pass) == $user['password']) {
                        // Login exitoso
                        $_SESSION['usuario'] = $user;
                        // Reset intentos
                        $pdo->prepare("UPDATE usuario SET intentos = 0 WHERE id_usuario = ?")->execute([$user['id_usuario']]);
                        $response['redirect'] = 'menu.php';
                    } else {
                        // Incrementar intentos
                        $intentos = $user['intentos'] + 1;
                        $pdo->prepare("UPDATE usuario SET intentos = ? WHERE id_usuario = ?")->execute([$intentos, $user['id_usuario']]);
                        if ($intentos >= $user['limite_intentos']) {
                            // Check if estado column exists before updating
                            try {
                                $pdo->prepare("UPDATE usuario SET estado = 'BLOQUEADO' WHERE id_usuario = ?")->execute([$user['id_usuario']]);
                            } catch (Exception $e) {
                                // Column might not exist, just increment attempts
                            }
                            $response['mensaje'] = "Usuario bloqueado. Contacte al administrador.";
                        } else {
                            $response['mensaje'] = "Credenciales incorrectas, verifique usuario o contraseña.";
                        }
                    }
                }
            } else {
                $response['mensaje'] = "Usuario no encontrado.";
            }
        } catch (Exception $e) {
            $response['mensaje'] = "Error interno del servidor.";
        }
        echo json_encode($response);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jeferzon | Iniciar sesión</title>
  <!-- Favicon -->
  <link rel="shortcut icon" href="./img/svg/logo.svg" type="image/x-icon">
  <!-- Custom styles -->
  <link rel="stylesheet" href="./css/style.min.css">
</head>

<body>
  <div class="layer"></div>
<main class="page-center">
  <article class="sign-up">
    <h1 class="sign-up__title">Bienvenido</h1>
    <p class="sign-up__subtitle">Inicie sesión en su cuenta para continuar.</p>
    <?php if (!empty($mensaje)): ?>
      <p id="mensaje" style="color: red;"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php else: ?>
      <p id="mensaje" style="color: red;"></p>
    <?php endif; ?>
      <form method="POST" onsubmit="submitForm(event)">
      <label class="form-label-wrapper">
        <p class="form-label">Usuario</p>
        <input class="form-input" type="text" name="usuario" placeholder="Ingrese su nombre de usuario" required>
      </label>
      <label class="form-label-wrapper">
        <p class="form-label">Password</p>
        <input class="form-input" type="password" name="pass" placeholder="Ingrese su contraseña" required>
      </label>
      <!-- <a class="link-info forget-link" href="##">Forgot your password?</a> -->
      <!-- <label class="form-checkbox-wrapper">
        <input class="form-checkbox" type="checkbox" required>
        <span class="form-checkbox-label">Remember me next time</span>
      </label> -->
      <button class="form-btn primary-default-btn transparent-btn">Ingresar</button>
    </form>
  </article>
</main>
<!-- Chart library -->
<script src="./plugins/chart.min.js"></script>
<!-- Icons library -->
<script src="plugins/feather.min.js"></script>
<!-- Custom scripts -->
<script src="js/script.js"></script>
<script>
function submitForm(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    formData.append('ajax', '1');
    document.querySelector('.form-btn').disabled = true;
    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('mensaje').innerHTML = data.mensaje;
        if (data.redirect) {
            window.location.href = data.redirect;
        } else {
            document.querySelector('.form-btn').disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.querySelector('.form-btn').disabled = false;
    });
}
</script>
</body>

</html>