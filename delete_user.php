<?php
session_start();
if (!isset($_SESSION["matric"])) { header("Location: login.php"); exit; }

$conn = new mysqli("localhost", "root", "", "Lab_7");

$id = $_GET["id"];
$conn->query("DELETE FROM users WHERE id=$id");

header("Location: view_users.php");
exit;
?>
