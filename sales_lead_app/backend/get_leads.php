<?php
session_start();
include("db.php");

// only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  echo json_encode([]);
  exit();
}

$query = "SELECT leads.sales_count, leads.priority, leads.due_date, users.email 
          FROM leads 
          JOIN users ON leads.salesman_id = users.id";

$result = pg_query($conn, $query);

$leads = [];

while ($row = pg_fetch_assoc($result)) {
  $leads[] = $row;
}

echo json_encode($leads);
?>
