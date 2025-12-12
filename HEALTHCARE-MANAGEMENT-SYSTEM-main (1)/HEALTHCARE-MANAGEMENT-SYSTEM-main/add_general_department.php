<?php
include("dbconnection.php");

// Check if General Department already exists
$checkSql = "SELECT * FROM department WHERE departmentname='General Department'";
$checkResult = mysqli_query($con, $checkSql);

if(mysqli_num_rows($checkResult) > 0) {
    echo "General Department already exists in the system.";
} else {
    // Add General Department
    $sql = "INSERT INTO department(departmentname, description, status) VALUES ('General Department', 'General medical services and consultations for common health issues.', 'Active')";
    
    if(mysqli_query($con, $sql)) {
        echo "General Department added successfully.";
    } else {
        echo "Error adding General Department: " . mysqli_error($con);
    }
}

mysqli_close($con);
?>
