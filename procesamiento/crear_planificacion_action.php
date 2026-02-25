<?php

require_once __DIR__ . '/session_manager.php'; // Para manejar sesiones de forma segura
require_once __DIR__ . '/planificacion_service.php'; // El cerebro de la operación

// 1. Verificación de seguridad básica: solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirigir si se intenta acceder al script directamente
    header('Location: ../vista/crear_planificacion.php');
    exit;
}

// 2. Iniciar sesión de forma segura
start_secure_session();

// 3. Recoger todos los datos del nuevo formulario hiper-mejorado
$formData = [
    'periodo'             => $_POST['periodo'] ?? null,
    'sede'                => $_POST['sede'] ?? null,
    'pnf'                 => $_POST['pnf'] ?? null,
    'unidad_curricular'   => $_POST['unidad_curricular'] ?? null,
    'docente'             => $_POST['docente'] ?? null,
    'aula'                => $_POST['aula'] ?? null,
    'dia'                 => $_POST['dia'] ?? null,
    'hora'                => $_POST['hora'] ?? null,
    'semana'              => $_POST['semana'] ?? null,
    'cantidad_estimada'   => $_POST['cantidad_estimada'] ?? 0
];

// 4. Intentar procesar la creación
try {
    // Llamar a la función principal del servicio de planificación
    $planificacion_id = createPlanificacion($formData);

    // Si la función se ejecuta sin errores, significa que todo salió bien.
    $_SESSION['form_success'] = "¡Planificación creada con éxito! (ID de Planificación: {$planificacion_id})";

} catch (Exception $e) {
    // Si ocurre cualquier error (conflicto, datos inválidos, error de BD), se captura aquí.
    // El mensaje de error de la excepción es específico y claro.
    $_SESSION['form_error'] = 'Error al crear: ' . $e->getMessage();
}

// 5. Redirigir de vuelta al formulario
// El formulario se encargará de mostrar el mensaje de éxito o error que hemos guardado en la sesión.
header('Location: ../vista/crear_planificacion.php');
exit;

?>
