<?php
include 'db.php';

if (isset($_POST['submit'])) {

    $roll = $_POST['roll_no'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students
    (roll_no, name, email, phone, course)
    VALUES ('$roll', '$name', '$email', '$phone', '$course')";

    if (mysqli_query($conn, $sql)) {
        echo "Student added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Add Student Details</h2>

<form method="POST">
    Roll Number: <input type="text" name="roll_no" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Course: <input type="text" name="course"><br><br>

    <button type="submit" name="submit">Add Student</button>
</form>