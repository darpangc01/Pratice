<?php
include 'connection.php';

$Employee_ID = $_GET['Employee_ID'];

$stmt = $conn->prepare("SELECT * FROM Employee_List WHERE Employee_ID=?");
$stmt->bind_param("i", $Employee_ID);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (isset($_POST['update'])) {

    $Employee_Name = $_POST['Employee_Name'];
    $Email = $_POST['Email'];
    $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT); // ✅ FIXED
    $Salary = $_POST['Salary'];
    $Joining_Date = $_POST['Joining_Date']; // ✅ FIXED

    $update = $conn->prepare(
        "UPDATE Employee_List 
         SET Employee_Name=?, Email=?, Password=?, Salary=?, Joining_Date=?
         WHERE Employee_ID=?"
    );

    $update->bind_param(
        "sssisi",
        $Employee_Name,
        $Email,
        $Password,
        $Salary,
        $Joining_Date,
        $Employee_ID
    );

    $update->execute();

    header("Location: read.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Employee</title>
</head>
<body>

<h2>Update Employee</h2>

<form method="POST">
    <input type="text" name="Employee_Name" value="<?= htmlspecialchars($data['Employee_Name']); ?>" required><br><br>
    <input type="email" name="Email" value="<?= htmlspecialchars($data['Email']); ?>" required><br><br>
    <input type="password" name="Password" placeholder="New Password" required><br><br>
    <input type="number" name="Salary" value="<?= htmlspecialchars($data['Salary']); ?>" required><br><br>
    <input type="date" name="Joining_Date" value="<?= htmlspecialchars($data['Joining_Date']); ?>" required><br><br>
    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
