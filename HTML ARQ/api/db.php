<?php
// api/db.php
// Ajusta estos valores a tu entorno:
$DB_HOST = '127.0.0.1';
$DB_NAME = 'tareas';   // ← Nombre de tu base de datos
$DB_USER = 'root';
$DB_PASS = '';         // XAMPP por defecto ''

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8";
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
  http_response_code(500);
  header('Content-Type: application/json');
  echo json_encode(['ok' => false, 'error' => 'DB connection failed', 'details' => $e->getMessage()]);
  exit;
}
