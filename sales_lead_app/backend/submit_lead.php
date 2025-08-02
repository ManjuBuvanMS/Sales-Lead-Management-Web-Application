<?php
session_start();
include("db.php");

// check if logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'salesman') {
  echo "Access Denied";
  exit();
}

// get form data
$sales_count = $_POST['sales_count'];
$priority = pg_escape_string($conn, $_POST['priority']);
$due_date = pg_escape_string($conn, $_POST['due_date']);
$salesman_id = $_SESSION['user_id'];

// validate basic rules
if ($sales_count <= 0 || empty($priority) || empty($due_date)) {
  echo "Invalid input!";
  exit();
}

// insert into leads table
$query = "INSERT INTO leads (salesman_id, sales_count, priority, due_date) 
          VALUES ($salesman_id, $sales_count, '$priority', '$due_date')";

$result = pg_query($conn, $query);

if ($result) {
  // ✅ Success - redirect back to form with message
  echo "<script>
    alert('Lead submitted successfully!');
    window.location.href = '../salesman-lead.html';
  </script>";
} else {
  echo "Database Error: " . pg_last_error($conn);
}
?>
