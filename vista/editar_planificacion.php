<?php
require_once __DIR__ . '/../procesamiento/auth_check.php';
require_once __DIR__ . '/../procesamiento/planificacion_service.php';

// 1. Obtener el ID de la planificación a editar
$planificacion_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$planificacion_id) {
    $_SESSION['error_message'] = "ID de planificación no válido.";
    header('Location: inicio_pa.php');
    exit;
}

// 2. Obtener los datos de la planificación específica
function getPlanificacionParaEdicion($id) {
    $pdo = getPdoConnection();
    $sql = "SELECT p.*, hp.dia, hp.hora_id, hp.aula_id 
            FROM planificaciones p 
            JOIN horarios_planificados hp ON p.id = hp.planificacion_id 
            WHERE p.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $planificacion = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$planificacion) {
        throw new Exception("No se encontró la planificación con ID: $id");
    }
    return $planificacion;
}

try {
    $planificacion_actual = getPlanificacionParaEdicion($planificacion_id);
} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    header('Location: inicio_pa.php');
    exit;
}

// 3. Obtener todos los catálogos para los menús desplegables
$formData = getAllDataForForms();

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Planificación</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="estilos/styles_forms.css">
  <script>
    const allData = <?php echo json_encode($formData); ?>;
    const currentPlan = <?php echo json_encode($planificacion_actual); ?>;

    document.addEventListener('DOMContentLoaded', function() {
        const sedeSelect = document.getElementById('sede');
        const aulaSelect = document.getElementById('aula');
        const pnfSelect = document.getElementById('pnf');
        const ucSelect = document.getElementById('unidad_curricular');

        function filtrarAulas(selectedSedeId) {
            const aulasFiltradas = allData.aulas.filter(aula => aula.sede_id == selectedSedeId);
            aulaSelect.innerHTML = '<option value="">-- Seleccione un aula --</option>';
            aulasFiltradas.forEach(aula => {
                const option = new Option(aula.nombre, aula.id);
                aulaSelect.add(option);
            });
        }

        function filtrarUCs(selectedPnfId) {
            const ucsFiltradas = allData.unidades_curriculares.filter(uc => uc.pnf_id == selectedPnfId);
            ucSelect.innerHTML = '<option value="">-- Seleccione una materia --</option>';
            ucsFiltradas.forEach(uc => {
                const option = new Option(uc.nombre, uc.id);
                ucSelect.add(option);
            });
        }

        // Event Listeners
        sedeSelect.addEventListener('change', () => filtrarAulas(sedeSelect.value));
        pnfSelect.addEventListener('change', () => filtrarUCs(pnfSelect.value));

        // --- Precargar datos ---
        // 1. Seleccionar los valores guardados
        if (currentPlan.sede_id) sedeSelect.value = currentPlan.sede_id;
        if (currentPlan.pnf_id) pnfSelect.value = currentPlan.pnf_id;
        
        // 2. Disparar los filtros para llenar los select dependientes
        filtrarAulas(currentPlan.sede_id);
        filtrarUCs(currentPlan.pnf_id);

        // 3. Seleccionar los valores en los select dependientes (necesita un pequeño delay)
        setTimeout(() => {
            if (currentPlan.aula_id) aulaSelect.value = currentPlan.aula_id;
            if (currentPlan.uc_id) ucSelect.value = currentPlan.uc_id;
        }, 100); // 100ms es suficiente para que el DOM se actualice
    });
  </script>
</head>
<body>
  <?php require_once __DIR__ . '/componentes/header.php'; ?>

  <main class="container">
    <h1>Editar Planificación (ID: <?php echo htmlspecialchars($planificacion_id); ?>)</h1>

    <?php if (isset($_SESSION['form_error'])): ?>
      <div class="error-banner"><?php echo htmlspecialchars($_SESSION['form_error']); unset($_SESSION['form_error']); ?></div>
    <?php endif; ?>

    <form class="form-creacion" action="../procesamiento/editar_planificacion_action.php" method="post">
      <input type="hidden" name="planificacion_id" value="<?php echo htmlspecialchars($planificacion_id); ?>">
      
      <div class="form-grid">
        <!-- Todos los campos del formulario, con el valor actual seleccionado -->
        <div class="form-group">
          <label for="periodo">Periodo Académico</label>
          <input type="text" id="periodo" name="periodo" value="<?php echo htmlspecialchars($planificacion_actual['periodo_id']); ?>" readonly>
        </div>

        <div class="form-group">
          <label for="sede">Sede</label>
          <select id="sede" name="sede" required>
            <option>-- Seleccione --</option>
            <?php foreach ($formData['sedes'] as $sede): ?>
              <option value="<?php echo $sede['id']; ?>" <?php echo ($sede['id'] == $planificacion_actual['sede_id']) ? 'selected' : ''; ?> >
                <?php echo htmlspecialchars($sede['nombre']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="form-group">
          <label for="pnf">Programa de Formación (PNF)</label>
          <select id="pnf" name="pnf" required>
             <option>-- Seleccione --</option>
            <?php foreach ($formData['pnfs'] as $pnf): ?>
              <option value="<?php echo $pnf['id']; ?>" <?php echo ($pnf['id'] == $planificacion_actual['pnf_id']) ? 'selected' : ''; ?> >
                <?php echo htmlspecialchars($pnf['descripcion']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="unidad_curricular">Unidad Curricular</label>
          <select id="unidad_curricular" name="unidad_curricular" required>
            <option>-- Se llena con JS --</option>
          </select>
        </div>

        <div class="form-group">
          <label for="docente">Docente</label>
          <select id="docente" name="docente" required>
            <option>-- Seleccione --</option>
            <?php foreach ($formData['docentes'] as $docente): ?>
              <option value="<?php echo $docente['id']; ?>" <?php echo ($docente['id'] == $planificacion_actual['docente_id']) ? 'selected' : ''; ?> >
                <?php echo htmlspecialchars($docente['apellido'].', '.$docente['nombre']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="aula">Aula</label>
          <select id="aula" name="aula" required>
            <option>-- Se llena con JS --</option>
          </select>
        </div>

        <div class="form-group">
            <label for="dia">Día</label>
            <select id="dia" name="dia" required>
                <option value="LUNES" <?php echo ($planificacion_actual['dia'] == 'LUNES') ? 'selected' : ''; ?>>Lunes</option>
                <option value="MARTES" <?php echo ($planificacion_actual['dia'] == 'MARTES') ? 'selected' : ''; ?>>Martes</option>
                <option value="MIERCOLES" <?php echo ($planificacion_actual['dia'] == 'MIERCOLES') ? 'selected' : ''; ?>>Miércoles</option>
                <option value="JUEVES" <?php echo ($planificacion_actual['dia'] == 'JUEVES') ? 'selected' : ''; ?>>Jueves</option>
                <option value="VIERNES" <?php echo ($planificacion_actual['dia'] == 'VIERNES') ? 'selected' : ''; ?>>Viernes</option>
                <option value="SABADO" <?php echo ($planificacion_actual['dia'] == 'SABADO') ? 'selected' : ''; ?>>Sábado</option>
            </select>
        </div>

        <div class="form-group">
            <label for="hora">Bloque Horario</label>
            <select id="hora" name="hora" required>
                <?php foreach ($formData['horas'] as $hora): ?>
                    <option value="<?php echo $hora['id']; ?>" <?php echo ($hora['id'] == $planificacion_actual['hora_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($hora['hora_academica']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
          <label for="semana">Tipo de Semana</label>
          <select id="semana" name="semana">
            <option value="T" <?php echo ($planificacion_actual['semana_id'] == 'T') ? 'selected' : ''; ?>>Todas las semanas</option>
            <?php foreach ($formData['semanas'] as $semana): ?>
              <option value="<?php echo $semana['id']; ?>" <?php echo ($semana['id'] == $planificacion_actual['semana_id']) ? 'selected' : ''; ?> >
                <?php echo htmlspecialchars($semana['descripcion']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="cantidad_estimada">Estudiantes Estimados</label>
          <input type="number" id="cantidad_estimada" name="cantidad_estimada" min="1" max="100" value="<?php echo htmlspecialchars($planificacion_actual['cant_estudiantes']); ?>">
        </div>

      </div>

      <div class="form-actions">
        <a href="inicio_pa.php" class="btn-cancelar">Cancelar</a>
        <button type="submit">Guardar Cambios</button>
      </div>

    </form>
  </main>
</body>
</html>
