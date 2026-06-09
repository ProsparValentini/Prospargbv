<?php
include "connection.php";

$reporter_name = $_POST['reporter_name'];
$reporter_phone = $_POST['reporter_phone'];
$reporter_email = $_POST['reporter_email'];
$report_type = $_POST['report_type'];

$victim_name = $_POST['victim_name'];
$victim_gender = $_POST['victim_gender'];
$victim_age = $_POST['victim_age'];

$violence_type = $_POST['violence_type'];
$incident_date = $_POST['incident_date'];
$incident_location = $_POST['incident_location'];
$incident_description =
$_POST['incident_description'];

$suspect_name = $_POST['suspect_name'];

$relationship_to_victim =
$_POST['relationship_to_victim'];

$assistance_needed =
$_POST['assistance_needed'];

$filename = "";

if(isset($_FILES['evidence']) && $_FILES['evidence']['name'] != ""){
$filename = time() . "_" . $_FILES['evidence']['name'];
move_uploaded_file($_FILES['evidence']['tmp_name'], "uploads/" . $filename);
}

$sql = "INSERT INTO incidents(

reporter_name,
reporter_phone,
reporter_email,
report_type,
victim_name,
victim_gender,
victim_age,
violence_type,
incident_date,
incident_location,
incident_description,
suspect_name,
relationship_to_victim,
assistance_needed,
evidence_file

)

VALUES(

'$reporter_name',
'$reporter_phone',
'$reporter_email',
'$report_type',
'$victim_name',
'$victim_gender',
'$victim_age',
'$violence_type',
'$incident_date',
'$incident_location',
'$incident_description',
'$suspect_name',
'$relationship_to_victim',
'$assistance_needed',
'$filename'

)";

if(mysqli_query($conn, $sql)){
    echo "success";
} else {
    echo "error";
}
?>