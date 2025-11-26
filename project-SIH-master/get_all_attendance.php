<?php
require_once __DIR__ . '/db.php';
require_login();
$user = current_user();

// Only teachers can access this
if (($user['role'] ?? '') !== 'teacher') {
  http_response_code(403);
  header('Content-Type: application/json');
  echo json_encode(['error' => 'Forbidden']);
  exit;
}

header('Content-Type: application/json');

$start = isset($_GET['start']) ? trim($_GET['start']) : '';
$end = isset($_GET['end']) ? trim($_GET['end']) : '';
$subject = isset($_GET['subject']) ? trim($_GET['subject']) : '';
$date = isset($_GET['date']) ? trim($_GET['date']) : '';

// Build dynamic WHERE clause
$where = [];
$params = [];
$types = '';

if ($start !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) {
  $where[] = 'a.date >= ?';
  $params[] = $start;
  $types .= 's';
}
if ($end !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
  $where[] = 'a.date <= ?';
  $params[] = $end;
  $types .= 's';
}
if ($subject !== '') {
  $where[] = 'a.subject = ?';
  $params[] = $subject;
  $types .= 's';
}
if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
  $where[] = 'a.date = ?';
  $params[] = $date;
  $types .= 's';
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT a.id, a.date, a.subject, a.status, a.created_at,
               s.usn, s.name, s.class
        FROM attendance a
        JOIN students s ON s.id = a.student_id
        $whereClause
        ORDER BY a.date DESC, a.subject ASC, s.usn ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$rows = [];
while ($row = $result->fetch_assoc()) {
  $rows[] = [
    'id' => (int)$row['id'],
    'date' => $row['date'],
    'subject' => $row['subject'],
    'status' => $row['status'],
    'usn' => $row['usn'],
    'name' => $row['name'],
    'class' => $row['class'],
    'created_at' => $row['created_at'],
  ];
}
$stmt->close();

echo json_encode($rows);
?>


