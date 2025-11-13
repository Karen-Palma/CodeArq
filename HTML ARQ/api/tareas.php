<?php
// api/tareas.php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

// Estructura BD según dump: id, titulo, prioridad, estado, fecha, recordatorio (:contentReference[oaicite:1]{index=1})

function json_input() {
  $raw = file_get_contents('php://input');
  if (!$raw) return [];
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? null;
$body   = array_merge($_POST, json_input());

// Normalizamos valores
function norm_estado($e) {
  $e = strtolower(trim($e));
  $map = ['pendiente','en_progreso','completada'];
  return in_array($e, $map, true) ? $e : 'pendiente';
}
function norm_prioridad($p) {
  $p = strtolower(trim($p));
  $map = ['alta','media','baja'];
  return in_array($p, $map, true) ? $p : 'media';
}
function norm_fecha($f) {
  if (!$f) return null;
  $f = trim($f);
  return preg_match('/^\d{4}-\d{2}-\d{2}$/', $f) ? $f : null;
}

try {
  if ($method === 'GET') {
    // /api/tareas.php?estado=...&prioridad=...&q=...
    $estado = $_GET['estado'] ?? null;
    $priori = $_GET['prioridad'] ?? null;
    $q      = $_GET['q'] ?? null;

    $sql = "SELECT id, titulo, prioridad, estado, fecha, recordatorio
            FROM tareas WHERE 1=1";
    $params = [];
    if ($estado && $estado !== 'all') { $sql .= " AND estado=?";    $params[] = $estado; }
    if ($priori && $priori !== 'all') { $sql .= " AND prioridad=?"; $params[] = $priori; }
    if ($q) {
      $sql .= " AND (LOWER(titulo) LIKE ? OR LOWER(recordatorio) LIKE ?)";
      $params[] = '%'.strtolower($q).'%';
      $params[] = '%'.strtolower($q).'%';
    }
    $sql .= " ORDER BY (fecha IS NULL), fecha ASC, id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['ok' => true, 'data' => $stmt->fetchAll()]);
    exit;
  }

  if ($method === 'POST' && !$action) {
    // Crear
    $titulo       = trim($body['titulo'] ?? '');
    $prioridad    = norm_prioridad($body['prioridad'] ?? 'media');
    $estado       = norm_estado($body['estado'] ?? 'pendiente');
    $fecha        = norm_fecha($body['fecha'] ?? null);
    $recordatorio = trim($body['recordatorio'] ?? '') ?: null;

    if ($titulo === '') {
      http_response_code(400);
      echo json_encode(['ok' => false, 'error' => 'El campo "titulo" es obligatorio.']);
      exit;
    }

    $stmt = $pdo->prepare("INSERT INTO tareas (titulo, prioridad, estado, fecha, recordatorio) VALUES (?,?,?,?,?)");
    $stmt->execute([$titulo, $prioridad, $estado, $fecha, $recordatorio]);

    echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
    exit;
  }

  if ($method === 'POST' && $action === 'update') {
    // Actualizar título/prioridad/estado/fecha/recordatorio
    $id           = (int)($body['id'] ?? 0);
    $titulo       = trim($body['titulo'] ?? '');
    $prioridad    = norm_prioridad($body['prioridad'] ?? 'media');
    $estado       = norm_estado($body['estado'] ?? 'pendiente');
    $fecha        = norm_fecha($body['fecha'] ?? null);
    $recordatorio = trim($body['recordatorio'] ?? '') ?: null;

    if ($id <= 0 || $titulo === '') {
      http_response_code(400);
      echo json_encode(['ok' => false, 'error' => 'Faltan id o titulo.']);
      exit;
    }
    $stmt = $pdo->prepare("UPDATE tareas SET titulo=?, prioridad=?, estado=?, fecha=?, recordatorio=? WHERE id=?");
    $stmt->execute([$titulo, $prioridad, $estado, $fecha, $recordatorio, $id]);
    echo json_encode(['ok' => true]);
    exit;
  }

  if ($method === 'POST' && $action === 'update_state') {
    $id     = (int)($body['id'] ?? 0);
    $estado = norm_estado($body['estado'] ?? 'pendiente');
    if ($id <= 0) {
      http_response_code(400);
      echo json_encode(['ok' => false, 'error' => 'Falta id.']);
      exit;
    }
    $stmt = $pdo->prepare("UPDATE tareas SET estado=? WHERE id=?");
    $stmt->execute([$estado, $id]);
    echo json_encode(['ok' => true]);
    exit;
  }

  if ($method === 'POST' && $action === 'delete') {
    $id = (int)($body['id'] ?? 0);
    if ($id <= 0) {
      http_response_code(400);
      echo json_encode(['ok' => false, 'error' => 'Falta id.']);
      exit;
    }
    $stmt = $pdo->prepare("DELETE FROM tareas WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]);
    exit;
  }

  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'Método/acción no soportados.']);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Server error', 'details' => $e->getMessage()]);
}
