<?php
include 'connection.php';

$Employee_ID = $_GET['Employee_ID'];

$stmt = $conn->prepare("DELETE FROM Employee_List WHERE Employee_ID=?");
$stmt->bind_param("i", $Employee_ID);
$stmt->execute();

header("Location: read.php");
?>
