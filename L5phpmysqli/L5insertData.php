<?php
include "dbconnect.php";

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$gender = $_POST['gender'];

$skills = "";
if (!empty($_POST['skills'])) {
    $skills = implode(",", $_POST['skills']);
}

$sql = "INSERT INTO employees (fname, lname, gender, skills)
VALUES ('$fname', '$lname', '$gender', '$skills')";

if (mysqli_query($conn, $sql)) {
    header("Location: L5index.php");
} else {
    echo "Error";
}
?>