<?php
include 'connection.php';
$result = $conn->query("SELECT * FROM Employee_List");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee List</title>
    <style>
        table { width:100%; border-collapse:collapse; }
        th, td { border:1px solid #ccc; padding:8px; }
        th { background:#f2f2f2; }
    </style>
</head>
<body>

<h2>Employee List</h2>
<a href="create.php">+ Add Employee</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Salary</th>
        <th>Joining Date</th>
        <th>Actions</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?= htmlspecialchars($row['Employee_ID'], ENT_QUOTES, 'UTF-8'); ?></td>
    <td><?= htmlspecialchars($row['Employee_Name'], ENT_QUOTES, 'UTF-8'); ?></td>
    <td><?= htmlspecialchars($row['Email'], ENT_QUOTES, 'UTF-8'); ?></td>
    <td>********</td>
    <td><?= htmlspecialchars($row['Salary'], ENT_QUOTES, 'UTF-8'); ?></td>
    <td><?= htmlspecialchars($row['Joining_Date'], ENT_QUOTES, 'UTF-8'); ?></td>
    <td>
        <a href="update.php?Employee_ID=<?= $row['Employee_ID']; ?>">Update</a>
        <a href="delete.php?Employee_ID=<?= $row['Employee_ID']; ?>"
           onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='7'>No records found</td></tr>";
}
?>
</table>

</body>
</html>
