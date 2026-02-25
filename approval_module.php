<?php
require_once __DIR__ . '/procesamiento/auth_check.php';
require_once __DIR__ . '/procesamiento/planificacion_service.php';
require_once __DIR__ . '/procesamiento/csrf.php';
require_once __DIR__ . '/procesamiento/approval_actions.php';
ensureAuthenticated();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_cod_grupo'])) {
    approvePlanificacion($_POST['approve_cod_grupo']);
}

$rows = fetchPlanificaciones(array('cod_pa'=>!empty($_GET['periodo'])?$_GET['periodo']:getCurrentPeriod()), 1000, 0);
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Aprobaciones</title></head>
<body>
<?php include 'vista/componentes/header.php'; ?>
<main style="padding:1rem;max-width:1100px;margin:1rem auto;background:#fff;border-radius:6px;">
  <h2>Planificaciones</h2>
  <?php if (empty($rows)): ?>
    <p>No hay planificaciones disponibles.</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0" style="width:100%;border-collapse:collapse">
      <thead><tr><th>Cod</th><th>UC</th><th>Duración</th><th>Docente</th><th>Día</th><th>Inicio</th><th>Fin</th><th>Aula</th><th>Est</th><th>Acción</th></tr></thead>
      <tbody>
      <?php foreach($rows as $r):
        $cg = (int)$r['cod_grupo'];
      ?>
        <tr>
          <td><?php echo htmlspecialchars($cg); ?></td>
          <td><?php echo htmlspecialchars($r['nom_uc'] ?? $r['cod_uc']); ?></td>
          <td><?php echo htmlspecialchars($r['duc_text'] ?? 'Desconocida'); ?></td>
          <td><?php echo htmlspecialchars((isset($r['docente_apellido'])?$r['docente_apellido']:'').' '.(isset($r['docente_nombre'])?$r['docente_nombre']:'')); ?></td>
          <td><?php echo htmlspecialchars($r['dia'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($r['id_ha_inicio'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($r['id_ha_fin'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($r['cod_aula'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($r['cant_estudiantes'] ?? 0); ?></td>
          <td>
            <form method="post" style="display:inline">
              <?php echo csrf_input_field(); ?>
              <input type="hidden" name="approve_cod_grupo" value="<?php echo htmlspecialchars($cg); ?>">
              <button type="submit">Aprobar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>
</body>
</html>