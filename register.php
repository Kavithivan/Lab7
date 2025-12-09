<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "Lab_7";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = $conn->real_escape_string($_POST["matric"]);
    $name = $conn->real_escape_string($_POST["name"]);
    $password = $_POST["password"];
    $role = $conn->real_escape_string($_POST["role"]);

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES ('$matric', '$name', '$hash', '$role')";

    if ($conn->query($sql)) {
        $message = "Registration successful! <a href='login.php'>Login here</a>";
    } else {
        $message = "Error: " . $conn->error;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title></head>
    <link rel="stylesheet" href="style.css">

<body>
<h2>Register</h2>

<form method="POST">
    Matric:<br><input type="text" name="matric" required><br><br>
    Name:<br><input type="text" name="name" required><br><br>
    Password:<br><input type="password" name="password" required><br><br>
    Role:<br>
    <select name="role">
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
    </select><br><br>
    
    <button type="submit">Register</button>
</form>

<p><?= $message ?></p>

</body>
</html>
