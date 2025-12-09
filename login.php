<?php
session_start();

$conn = new mysqli("localhost", "root", "", "Lab_7");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = $conn->real_escape_string($_POST["matric"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["matric"] = $user["matric"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["role"] = $user["role"];

            header("Location: view_users.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Login</h2>

<form method="POST">
    Matric:<br><input type="text" name="matric" required><br><br>
    Password:<br><input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>

<p style="color:red;"><?= $error ?></p>

<p>No account? <a href="register.php">Register here</a></p>

</body>
</html>
