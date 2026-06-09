<?php
session_start();
include "connection.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM incidents ORDER BY report_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="mystyle.css">
</head>
<body>
        <a href="logout.php" class="admin-btn">Logout</a>

<h1>GBV Admin Dashboard</h1>

<form method="GET">
    <input type="text" name="search" placeholder="Search victim or location">
    <button type="submit">Search</button>
</form>

<br>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Victim</th>
        <th>Type</th>
        <th>Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?= $row['incident_id'] ?></td>
        <td><?= $row['victim_name'] ?></td>
        <td><?= $row['violence_type'] ?></td>
        <td><?= $row['incident_date'] ?></td>
        <td><?= $row['status'] ?></td>
        <td>
            <a href="view_case.php?id=<?= $row['incident_id'] ?>">View</a>
        </td>
    </tr>

<?php } ?>

</table>