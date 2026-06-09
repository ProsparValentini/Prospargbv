<?php
include "connection.php";

$id = $_POST['id'];
$status = $_POST['status'];

$sql = "UPDATE incidents SET status='$status' WHERE incident_id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: admin_dashboard.php");
} else {
    echo "Error updating status";
}
?>