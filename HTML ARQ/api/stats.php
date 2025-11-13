<?php
// api/stats.php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

try {
  // Total de tareas
  $total = (int)$pdo->query("SELECT COUNT(*) FROM tareas")->fetchColumn();

  // Tareas completadas
  $completadas = (int)$pdo->query("SELECT COUNT(*) FROM tareas WHERE estado='completada'")->fetchColumn();

  // Pendientes o en progreso
  $activas = (int)$pdo->query("SELECT COUNT(*) FROM tareas WHERE estado IN ('pendiente','en_progreso')")->fetchColumn();

  // Tareas con fecha dentro de la semana actual
  $stmt = $pdo->prepare("
    SELECT COUNT(*) FROM tareas
    WHERE YEARWEEK(fecha, 1) = YEARWEEK(CURDATE(), 1)
  ");
  $stmt->execute();
  $semana = (int)$stmt->fetchColumn();

  // Porcentaje de cumplimiento
  $cumplimiento = $total > 0 ? round(($completadas / $total) * 100, 1) : 0;

  // Equipos colaborando (valor simulado, p.ej. 1 cada 5 tareas activas)
  $equipos = max(1, ceil($activas / 5));

  echo json_encode([
    'ok' => true,
    'data' => [
      'proyectos_activos' => $activas,
      'tareas_semana' => $semana,
      'cumplimiento' => $cumplimiento,
      'equipos' => $equipos
    ]
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
