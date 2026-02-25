<?php
require_once __DIR__ . '/db_pdo.php';

function getAllDataForForms() {
    $pdo = getPdoConnection();
    $data = [];
    
    $tables = [
        'sedes' => 'SELECT id, nombre, nucleo_id FROM sedes ORDER BY nombre',
        'aulas' => 'SELECT id, nombre, sede_id FROM aulas ORDER BY nombre',
        'docentes' => 'SELECT id, nombre, apellido FROM docente ORDER BY apellido, nombre',
        'pnfs' => 'SELECT id, descripcion FROM pnf ORDER BY descripcion',
        'unidades_curriculares' => 'SELECT id, nombre, pnf_id FROM unidad_curricular ORDER BY nombre',
        'periodos' => 'SELECT id FROM periodo_academico ORDER BY id DESC',
        'horas' => 'SELECT id, hora_academica FROM horario_academico ORDER BY id',
        'semanas' => 'SELECT id, descripcion FROM semana_clase ORDER BY id'
    ];

    foreach ($tables as $key => $sql) {
        $stmt = $pdo->query($sql);
        $data[$key] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    return $data;
}

function getPlanificacionesDetalladas($periodo) {
    $pdo = getPdoConnection();
    try {
        $sql = "
            SELECT 
                p.id as planificacion_id,
                p.aprobado,
                uc.nombre as materia,
                d.nombre as docente_nombre,
                d.apellido as docente_apellido,
                hp.dia,
                h.hora_academica as bloque_horario,
                a.nombre as aula,
                s.nombre as sede,
                pnf.descripcion as pnf_desc
            FROM 
                planificaciones p
            LEFT JOIN 
                horarios_planificados hp ON p.id = hp.planificacion_id
            LEFT JOIN 
                unidad_curricular uc ON p.uc_id = uc.id
            LEFT JOIN 
                docente d ON p.docente_id = d.id
            LEFT JOIN 
                horario_academico h ON hp.hora_id = h.id
            LEFT JOIN 
                aulas a ON hp.aula_id = a.id
            LEFT JOIN 
                sedes s ON p.sede_id = s.id
            LEFT JOIN
                pnf ON p.pnf_id = pnf.id
            WHERE 
                p.periodo_id = :periodo
            ORDER BY
                s.nombre, pnf.descripcion, uc.nombre, hp.dia, h.id;
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['periodo' => $periodo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Error en getPlanificacionesDetalladas: " . $e->getMessage());
        return [];
    }
}
