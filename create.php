<?php
include 'connection.php';

if (isset($_POST['submit'])) {
    $Employee_Name = $_POST['Employee_Name'];
    $Email = $_POST['Email'];
    $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT); // 🔐 SAFE
    $Salary = $_POST['Salary'];
    $Joining_Date = $_POST['Joining_Date'];

    $stmt = $conn->prepare(
        "INSERT INTO Employee_List 
        (Employee_Name, Email, Password, Salary, Joining_Date)
        VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssis", $Employee_Name, $Email, $Password, $Salary, $Joining_Date);
    $stmt->execute();

    header("Location: read.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>

<h2>Add Employee</h2>

<form method="POST">
    <input type="text" name="Employee_Name" placeholder="Name" required><br><br>
    <input type="email" name="Email" placeholder="Email" required><br><br>
    <input type="password" name="Password" placeholder="Password" required><br><br>
    <input type="number" name="Salary" placeholder="Salary" required><br><br>
    <input type="date" name="Joining_Date" required><br><br>
    <button type="submit" name="submit">Save</button>
</form>

<a href="read.php">View Employees</a>

</body>
</html>
