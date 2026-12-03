<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
include "connect.php";

$id = (int) ($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM school WHERE id = $id"));
if (!$row) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Record</title></head>
<body>
<h1>Edit Record</h1>
<form action="process.php" method="post">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <table>
        <tr><td>Enter Code:</td><td><input type="text" name="code" value="<?= htmlspecialchars($row['code']) ?>" required></td></tr>
        <tr><td>Enter Description:</td><td><input type="text" name="description" value="<?= htmlspecialchars($row['description']) ?>" required></td></tr>
        <tr><td>Enter Address:</td><td><input type="text" name="address" value="<?= htmlspecialchars($row['address']) ?>" required></td></tr>
        <tr><td></td><td><input type="submit" name="subEdit" value="Update"> <a href="index.php">Cancel</a></td></tr>
    </table>
</form>
</body>
</html>
