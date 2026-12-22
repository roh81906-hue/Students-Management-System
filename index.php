
<?php
include 'db.php';

$query = "SELECT COUNT(*) AS total FROM students";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
$total = $data['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            font-family: Arial;
            background: #eef2f7;
            margin: 0;
        }

        .header {
            background: #24527a;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 85%;
            margin: 40px auto;
            text-align: center;
        }

        .card {
            background: white;
            padding: 30px;
            width: 250px;
            margin: 20px auto;
            border-radius: 12px;
            box-shadow: 0 3px 12px #ccc;
        }

        .card h2 {
            color: #2874a6;
            font-size: 40px;
        }

        .buttons a {
            display: inline-block;
            background: #2874a6;
            color: white;
            padding: 14px 25px;
            margin: 12px;
            text-decoration: none;
            border-radius: 7px;
        }

        .buttons a:hover {
            background: #154360;
        }

        .logout {
            background: #c0392b !important;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Student Management System</h1>
    <p>Admin Dashboard</p>
</div>

<div class="container">

    <h2>Welcome Admin!</h2>

    <div class="card">
        <h3>Total Students</h3>
        <h2><?php echo $total; ?></h2>
    </div>

    <div class="buttons">

        <a href="add_student.php">Add Student</a>

        <a href="view_students.php">View Students</a>

        <a href="logout.php" class="logout">Logout</a>

    </div>

</div>

</body>
</html>

