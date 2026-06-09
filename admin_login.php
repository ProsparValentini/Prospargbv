<?php
session_start();
include "connection.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "admin123"){
        $_SESSION['admin'] = true;

        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Invalid login";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="mystyle.css">
</head>
<body>

<form method="POST" class="login-form">
    
    <h2>Admin Login</h2>
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit">Login</button>

</form>
<div class="nav-links">
    <a href="index.html" class="back-btn">← Back to Main Site</a>
</div>

</body>
</html>