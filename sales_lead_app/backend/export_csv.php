<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  die("Access denied");
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="leads.csv"');

$output = fopen("php://output", "w");
fputcsv($output, ['Salesman Email', 'Sales Count', 'Priority', 'Due Date']);

$query = "SELECT users.email, leads.sales_count, leads.priority, leads.due_date 
          FROM leads 
          JOIN users ON leads.salesman_id = users.id";
$result = pg_query($conn, $query);

while ($row = pg_fetch_assoc($result)) {
  fputcsv($output, $row);
}

fclose($output);
?>
