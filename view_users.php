<?php
session_start();
if (!isset($_SESSION["matric"])) { header("Location: login.php"); exit; }

$conn = new mysqli("localhost", "root", "", "Lab_7");

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" href="style.css">

<script>
function confirmDelete(id) {
    if (confirm("Delete this user?"))
        window.location = "delete_user.php?id=" + id;
}
</script>
</head>
<body>

<h2>User List</h2>

<p>Welcome, <?= $_SESSION["name"] ?> | <a href="logout.php">Logout</a></p>

<table border="1" cellpadding="5">
<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row["matric"] ?></td>
    <td><?= $row["name"] ?></td>
    <td><?= $row["role"] ?></td>
    <td>
        <a href="update_user.php?id=<?= $row['id'] ?>">Update</a> |
        <a href="#" onclick="confirmDelete(<?= $row['id'] ?>)">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>

<?php $conn->close(); ?>
