<?php

require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/planificacion_service.php';

// 1. Verificación de seguridad
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../vista/inicio_pa.php');
    exit;
}

start_secure_session();

// 2. Recoger todos los datos del formulario de edición
$planificacion_id = filter_input(INPUT_POST, 'planificacion_id', FILTER_VALIDATE_INT);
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

// Validar que el ID es correcto
if (!$planificacion_id) {
    $_SESSION['form_error'] = 'ID de planificación faltante o inválido.';
    header('Location: ../vista/inicio_pa.php');
    exit;
}

// 3. Definir la función de actualización en el servicio
function updatePlanificacion($id, array $formData) {
    // 3.1. Validar datos
    $data = validateAndGetData($formData);

    // 3.2. Comprobar conflictos, excluyendo la planificación actual
    if (checkConflict($data['periodo_id'], $data['hora_id'], $data['dia'], $data['docente_id'], $data['aula_id'], $id)) {
        throw new Exception('Conflicto de horario: El docente o el aula ya están ocupados en ese día y hora.');
    }

    // 3.3. Ejecutar la actualización transaccional
    $pdo = getPdoConnection();
    try {
        $pdo->beginTransaction();

        // Actualizar la tabla principal `planificaciones`
        $sql_plan = "UPDATE planificaciones SET 
                        periodo_id = :periodo_id, 
                        uc_id = :uc_id, 
                        docente_id = :docente_id, 
                        pnf_id = :pnf_id, 
                        sede_id = :sede_id, 
                        semana_id = :semana_id, 
                        cant_estudiantes = :cant_estudiantes
                     WHERE id = :id";
        $stmt_plan = $pdo->prepare($sql_plan);
        $stmt_plan->execute([
            ':periodo_id' => $data['periodo_id'],
            ':uc_id'      => $data['uc_id'],
            ':docente_id' => $data['docente_id'],
            ':pnf_id'     => $data['pnf_id'],
            ':sede_id'    => $data['sede_id'],
            ':semana_id'  => $data['semana_id'],
            ':cant_estudiantes' => $data['cant_estudiantes'],
            ':id'         => $id
        ]);

        // Actualizar el detalle del horario en `horarios_planificados`
        $sql_horario = "UPDATE horarios_planificados SET 
                            dia = :dia, 
                            hora_id = :hora_id, 
                            aula_id = :aula_id
                        WHERE planificacion_id = :planificacion_id";
        $stmt_horario = $pdo->prepare($sql_horario);
        $stmt_horario->execute([
            ':dia'              => $data['dia'],
            ':hora_id'          => $data['hora_id'],
            ':aula_id'          => $data['aula_id'],
            ':planificacion_id' => $id
        ]);

        $pdo->commit();

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Error en updatePlanificacion: ' . $e->getMessage());
        throw new Exception('Ocurrió un error interno al guardar los cambios.');
    }
}

// 4. Intentar procesar la actualización
try {
    updatePlanificacion($planificacion_id, $formData);
    $_SESSION['success_message'] = "¡Planificación (ID: {$planificacion_id}) actualizada con éxito!";
    header('Location: ../vista/inicio_pa.php');
    exit;

} catch (Exception $e) {
    $_SESSION['form_error'] = 'Error al actualizar: ' . $e->getMessage();
    // Redirigir de vuelta al formulario de EDICIÓN para corregir el error
    header('Location: ../vista/editar_planificacion.php?id=' . $planificacion_id);
    exit;
}

?>
