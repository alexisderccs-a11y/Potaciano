<?php
require_once __DIR__ . '/../procesamiento/auth_check.php';
require_once __DIR__ . '/../procesamiento/planificacion_service.php';

function getStatusInfo($status_code) {
    switch ($status_code) {
        case 1:
            return ['text' => 'Aprobado', 'class' => 'aprobado'];
        case 2:
            return ['text' => 'Rechazado', 'class' => 'rechazado'];
        default:
            return ['text' => 'Pendiente', 'class' => 'pendiente'];
    }
}

$periodos = getAllDataForForms()['periodos'];
$periodo_actual = $periodos[0]['id'] ?? date('Y') . '-1';
$planificaciones = getPlanificacionesDetalladas($periodo_actual);

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel de Control - Planificación Académica</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="estilos/styles_panel.css">
</head>
<body>
  <?php require_once __DIR__ . '/componentes/header.php'; ?>

  <main class="container">
    <h1>Carga Académica - Periodo <?php echo htmlspecialchars($periodo_actual); ?></h1>
    
    <div class="toolbar">
      <a href="crear_planificacion.php" class="btn-crear">+ Nueva Planificación</a>
    </div>

    <?php if (empty($planificaciones)): ?>
      <div class="no-data-message">
        <p>No hay planificaciones académicas registradas para este periodo.</p>
        <p>Comience por <a href="crear_planificacion.php">crear una nueva planificación</a>.</p>
      </div>
    <?php else: ?>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Materia / PNF</th>
              <th>Docente</th>
              <th>Horario</th>
              <th>Ubicación</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($planificaciones as $plan): 
                $status_info = getStatusInfo($plan['aprobado']);
            ?>
              <tr>
                <td>
                  <div class="materia-title"><?php echo htmlspecialchars($plan['materia']); ?></div>
                  <div class="pnf-subtitle"><?php echo htmlspecialchars($plan['pnf_desc']); ?></div>
                </td>
                <td><?php echo htmlspecialchars($plan['docente_apellido'] . ', ' . $plan['docente_nombre']); ?></td>
                <td><?php echo htmlspecialchars($plan['dia'] . ' / ' . $plan['bloque_horario']); ?></td>
                <td>
                  <div><?php echo htmlspecialchars($plan['aula']); ?></div>
                  <div class="sede-subtitle">(<?php echo htmlspecialchars($plan['sede']); ?>)</div>
                </td>
                <td>
                  <span class="status status-<?php echo $status_info['class']; ?>">
                    <?php echo $status_info['text']; ?>
                  </span>
                </td>
                <td class="actions">
                  <a href="editar_planificacion.php?id=<?php echo $plan['planificacion_id']; ?>" class="btn-editar">Editar</a>
                  <a href="../procesamiento/eliminar_planificacion.php?id=<?php echo $plan['planificacion_id']; ?>" class="btn-eliminar" onclick="return confirm('¿Está seguro de que desea eliminar esta planificación?');">Borrar</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  </main>
</body>
</html>
