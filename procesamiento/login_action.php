<?php
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/db_pdo.php';

function findUserByUsername($username) {
    $pdo = getPdoConnection();
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :username");
    $stmt->execute(['username' => $username]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function selfHealAndVerifyPassword($user, $password) {
    $pdo = getPdoConnection();
    $is_legacy_password = (substr($user['clave'], 0, 9) !== '$argon2id$');

    if ($is_legacy_password) {
        if ($user['clave'] === $password) {
            $new_hash = password_hash($password, PASSWORD_ARGON2ID);
            $stmt = $pdo->prepare("UPDATE usuarios SET clave = :hash WHERE id = :id");
            $stmt->execute(['hash' => $new_hash, 'id' => $user['id']]);
            return true;
        }
        return false;
    } 
    return password_verify($password, $user['clave']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../vista/login.php');
    exit;
}

start_secure_session();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['login_error'] = 'Usuario y contraseña son obligatorios.';
    header('Location: ../vista/login.php');
    exit;
}

$user = findUserByUsername($username);

if (!$user || !selfHealAndVerifyPassword($user, $password)) {
    $_SESSION['login_error'] = 'Credenciales incorrectas.';
    header('Location: ../vista/login.php');
    exit;
}

regenerate_session();
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['usuario'];

header('Location: ../vista/inicio_pa.php');
exit;
?>
