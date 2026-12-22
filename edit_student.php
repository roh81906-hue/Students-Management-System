
<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $sql = "SELECT * FROM students WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    $student = mysqli_fetch_assoc($result);

    if (!$student) {
        die("Student not found!");
    }
}

if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $roll = $_POST['roll_no'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET
        roll_no='$roll',
        name='$name',
        email='$email',
        phone='$phone',
        course='$course'
        WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_students.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Edit Student Details</h2>

<form method="POST">
    <input type="hidden" name="id"
        value="<?php echo $student['id']; ?>">

    Roll Number:
    <input type="text" name="roll_no"
        value="<?php echo htmlspecialchars($student['roll_no']); ?>" required><br><br>

    Name:
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($student['name']); ?>" required><br><br>

    Email:
    <input type="email" name="email"
        value="<?php echo htmlspecialchars($student['email']); ?>"><br><br>

    Phone:
    <input type="text" name="phone"
        value="<?php echo htmlspecialchars($student['phone']); ?>"><br><br>

    Course:
    <input type="text" name="course"
        value="<?php echo htmlspecialchars($student['course']); ?>"><br><br>

    <button type="submit" name="update">Update Student</button>
</form>
