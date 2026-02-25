<?php
require_once __DIR__ . '/db_pdo.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function get_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        if (function_exists('random_bytes')) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        else $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

function csrf_input_field() {
    $t = htmlspecialchars(get_csrf_token(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="csrf_token" value="' . $t . '">';
}

function validate_csrf($token, $max_age = 3600) {
    if (empty($token) || empty($_SESSION['csrf_token'])) return false;
    if (!empty($_SESSION['csrf_token_time']) && (time() - $_SESSION['csrf_token_time'] > $max_age)) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

function approvePlanificacion($cod_grupo) {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        echo '<div style="color:#900">Token CSRF inválido.</div>'; return false;
    }
    $cod_grupo = intval($cod_grupo);
    if ($cod_grupo <= 0) { echo '<div style="color:#900">Código inválido.</div>'; return false; }
    try {
        $pdo = getPdoConnection();
        $pdo->beginTransaction();
        $sel = $pdo->prepare("SELECT aprobado FROM planificacion_academica WHERE cod_grupo = :cg");
        $sel->execute(array(':cg' => $cod_grupo));
        $row = $sel->fetch();
        if (!$row) { $pdo->rollBack(); echo '<div style="color:#900">Planificación no encontrada.</div>'; return false; }
        if ($row['aprobado']) { $pdo->rollBack(); echo '<div>Ya aprobada.</div>'; return false; }
        
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $dateFunction = ($driver === 'sqlite') ? "datetime('now')" : "NOW()";

        $sql = "UPDATE planificacion_academica SET aprobado = 1, fecha = {$dateFunction} WHERE cod_grupo = :cg";
        $upd = $pdo->prepare($sql);
        $upd->execute(array(':cg' => $cod_grupo));
        $pdo->commit();
        echo '<div style="color:green">Planificación aprobada correctamente.</div>'; return true;
    } catch (PDOException $e) {
        if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
        error_log('approvePlanificacion PDOException: ' . $e->getMessage());
        echo '<div style="color:#900">Error al aprobar. Contacte al administrador.</div>'; return false;
    }
}