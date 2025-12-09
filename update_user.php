<?php
session_start();
if (!isset($_SESSION["matric"])) { header("Location: login.php"); exit; }

$conn = new mysqli("localhost", "root", "", "Lab_7");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $matric = $_POST["matric"];
    $name = $_POST["name"];
    $role = $_POST["role"];

    $sql = "UPDATE users SET matric='$matric', name='$name', role='$role'
            WHERE id=$id";
    $conn->query($sql);

    header("Location: view_users.php");
    exit;
}

$id = $_GET["id"];
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head><
    title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    Matric:<br>
    <input type="text" name="matric" value="<?= $user['matric'] ?>"><br><br>

    Name:<br>
    <input type="text" name="name" value="<?= $user['name'] ?>"><br><br>

    Role:<br>
    <select name="role">
        <option value="student" <?= $user["role"]=="student"?"selected":"" ?>>Student</option>
        <option value="lecturer" <?= $user["role"]=="lecturer"?"selected":"" ?>>Lecturer</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
