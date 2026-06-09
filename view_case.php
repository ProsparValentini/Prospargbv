<?php
include "connection.php";

$id = $_GET['id'];

$sql = "SELECT * FROM incidents WHERE incident_id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="mystyle.css">
</head>
<body>
<h2>Case Details</h2>

<p><b>Victim:</b> <?= $row['victim_name'] ?></p>
<p><b>Gender:</b> <?= $row['victim_gender'] ?></p>
<p><b>Age:</b> <?= $row['victim_age'] ?></p>
<p><b>Type:</b> <?= $row['violence_type'] ?></p>
<p><b>Date:</b> <?= $row['incident_date'] ?></p>
<p><b>Location:</b> <?= $row['incident_location'] ?></p>
<p><b>Description:</b> <?= $row['incident_description'] ?></p>

<hr>

<h3>Update Status</h3>

<form method="POST" action="update_status.php">
    <input type="hidden" name="id" value="<?= $row['incident_id'] ?>">

    <select name="status">
        <option>Pending</option>
        <option>Under Review</option>
        <option>Resolved</option>
    </select>

    <button type="submit">Update</button>
</form>
</body>
</html>