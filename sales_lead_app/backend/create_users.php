<?php
include("db.php");

$admin_email = 'admin@example.com';
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);

$sales_email = 'salesman1@example.com';
$sales_pass = password_hash('sales123', PASSWORD_DEFAULT);

// Insert admin user
pg_query($conn, "INSERT INTO users (email, password, role)
VALUES ('$admin_email', '$admin_pass', 'admin')
ON CONFLICT (email) DO UPDATE SET password = EXCLUDED.password");

// Insert salesman user
pg_query($conn, "INSERT INTO users (email, password, role)
VALUES ('$sales_email', '$sales_pass', 'salesman')
ON CONFLICT (email) DO UPDATE SET password = EXCLUDED.password");

echo "✅ New hashed users inserted (skipped if already exists)";
?>
