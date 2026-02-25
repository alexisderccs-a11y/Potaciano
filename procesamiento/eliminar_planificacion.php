<?php

require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/db_pdo.php';

// Iniciar sesión y verificar autenticación
start_secure_session();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../vista/login.php');
    exit;
}

// Obtener el ID de la planificación de la URL
$planificacion_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($planificacion_id === false || $planificacion_id === null) {
    $_SESSION['error_message'] = "ID de planificación inválido.";
    header('Location: ../vista/inicio_pa.php');
    exit;
}

// Intentar eliminar la planificación
$pdo = getPdoConnection();
try {
    // Gracias al ON DELETE CASCADE en la tabla horarios_planificados,
    // al borrar una planificación, sus horarios se borrarán automáticamente.
    $sql = "DELETE FROM planificaciones WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $planificacion_id]);

    // Verificar si realmente se borró algo
    if ($stmt->rowCount() > 0) {
        $_SESSION['success_message'] = "Planificación eliminada con éxito.";
    } else {
        $_SESSION['error_message'] = "No se encontró la planificación a eliminar.";
    }

} catch (PDOException $e) {
    error_log("Error al eliminar planificación: " . $e->getMessage());
    $_SESSION['error_message'] = "Ocurrió un error de base de datos al intentar eliminar la planificación.";
}

// Redirigir de vuelta al panel de control
header('Location: ../vista/inicio_pa.php');
exit;

?>
