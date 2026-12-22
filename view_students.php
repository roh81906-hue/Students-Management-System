
<?php
include 'db.php';

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
</head>
<body>

<h2>Student Management System</h2>
<h3>All Student Details</h3>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Roll Number</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['roll_no']); ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td><?php echo htmlspecialchars($row['course']); ?></td>
    <td>
        <td>
    <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>

    <a href="delete_student.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this student?');">
       Delete
    </a>
</td>
        <a href="edit_student.php?id=<?php echo (int) $row['id']; ?>">Edit</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
