<?php
$host = "localhost";
$port = "5000";
$dbname = "sales_leads_db";
$user = "postgres";  // your pgAdmin username
$password = "Manju@15";  // your pgAdmin password

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
  die("Connection failed: " . pg_last_error());
}
?>
