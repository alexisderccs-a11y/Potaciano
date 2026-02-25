<?php
require_once __DIR__ . '/../procesamiento/session_manager.php';
start_secure_session();

$login_error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Acceso al Sistema</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="estilos/styles_login.css">
</head>
<body>
  <div class="login-container">
    <h1>Planificación Académica</h1>
    <p class="subtitle">Por favor, inicie sesión para continuar</p>

    <?php if ($login_error): ?>
      <div class="login-error"><?php echo htmlspecialchars($login_error); ?></div>
    <?php endif; ?>

    <form method="post" action="../procesamiento/login_action.php" autocomplete="off">
      <div class="form-group">
        <label for="username">Usuario</label>
        <input type="text" id="username" name="username" placeholder="nombre.apellido" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="login-button">Entrar</button>
    </form>
  </div>
</body>
</html>
