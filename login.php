
<?php
session_start();

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin123") {

        $_SESSION['admin'] = $username;

        header("Location: index.php");
        exit();

    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>
        body {
            font-family: Arial;
            background: #eaf2f8;
            text-align: center;
        }

        .login-box {
            background: white;
            width: 320px;
            margin: 100px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #aaa;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 10px;
        }

        button {
            background: #2874a6;
            color: white;
            padding: 12px 30px;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>Admin Login</h2>

    <p class="error"><?php echo $error; ?></p>

    <form method="POST">

        <input type="text" name="username"
        placeholder="Enter Username" required>

        <input type="password" name="password"
        placeholder="Enter Password" required>

        <br>

        <button type="submit" name="login">
            Login
        </button>

    </form>

</div>

</body>
</html>
