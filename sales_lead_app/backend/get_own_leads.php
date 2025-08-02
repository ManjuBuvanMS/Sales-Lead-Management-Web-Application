<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'salesman') {
  echo json_encode([]);
  exit();
}

$id = $_SESSION['user_id'];
$query = "SELECT * FROM leads WHERE salesman_id = $id";
$result = pg_query($conn, $query);

$leads = [];

while ($row = pg_fetch_assoc($result)) {
  $leads[] = $row;
}

echo json_encode($leads);
?>
