<?php
session_start();
include("dbconnection.php");

if(!isset($_SESSION['patientid'])) {
    header('Content-Type: application/json');
    die(json_encode(["error" => "Access denied"]));
}

$departmentid = isset($_POST['departmentid']) ? $_POST['departmentid'] : (isset($_GET['departmentid']) ? $_GET['departmentid'] : '');

if($departmentid) {
    $departmentid = mysqli_real_escape_string($con, $departmentid);
    
    $sql = "SELECT doctorid, doctorname FROM doctor WHERE departmentid='$departmentid' AND status='Active'";
    $result = mysqli_query($con, $sql);
    
    $doctors = array();
    while($row = mysqli_fetch_array($result)) {
        $doctors[] = array(
            'doctorid' => $row['doctorid'],
            'doctorname' => $row['doctorname']
        );
    }
    
    header('Content-Type: application/json');
    echo json_encode($doctors);
} else {
    header('Content-Type: application/json');
    echo json_encode(["error" => "Department ID is required"]);
}
?>
