<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$usn = isset($_GET['usn']) ? trim($_GET['usn']) : '';

if ($usn === '') {
  echo json_encode(['error' => 'USN required']);
  exit;
}

$stmt = $conn->prepare('SELECT usn, name, class, phone FROM students WHERE usn = ? LIMIT 1');
$stmt->bind_param('s', $usn);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  echo json_encode([
    'usn' => $row['usn'],
    'name' => $row['name'],
    'class' => $row['class'],
    'phone' => $row['phone'],
  ]);
} else {
  echo json_encode(['error' => 'Student not found']);
}

$stmt->close();
?>


