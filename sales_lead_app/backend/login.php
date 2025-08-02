<?php
session_start();
include("db.php");

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

$query = "SELECT * FROM users WHERE email = '$email' AND role = '$role'";
$result = pg_query($conn, $query);

if ($user = pg_fetch_assoc($result)) {
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if ($role === 'salesman') {
            header("Location: ../salesman-lead.html");
        } else {
            header("Location: ../admin-dashboard.html");
        }
        exit();
    } else {
        echo "❌ Incorrect password!";
    }
} else {
    echo "❌ User not found!";
}
?>
