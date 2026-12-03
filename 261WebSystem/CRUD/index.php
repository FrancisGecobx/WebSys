    <?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
include "connect.php";

$search = $_GET['search'] ?? "";
$sort = $_GET['sort'] ?? "id_asc";

$sorts = [
    "id_asc"    => ["ID: Lowest to Highest", "id ASC"],
    "id_desc"   => ["ID: Highest to Lowest", "id DESC"],
    "code_asc"  => ["Code: A to Z", "code ASC"],
    "code_desc" => ["Code: Z to A", "code DESC"],
];
if (!isset($sorts[$sort])) $sort = "id_asc";

$like = "%$search%";
$stmt = mysqli_prepare($conn, "SELECT * FROM school
    WHERE code LIKE ? OR description LIKE ? OR address LIKE ?
    ORDER BY " . $sorts[$sort][1]);
mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head><title>School Records</title></head>
<body>
<p>Logged in as <?= htmlspecialchars($_SESSION['login']) ?> | <a href="process.php?logout=1">Logout</a></p>

<form action="process.php" method="post">
    <table>
        <tr><td>Enter Code:</td><td><input type="text" name="code" placeholder="enter code" required></td></tr>
        <tr><td>Enter Description:</td><td><input type="text" name="description" placeholder="enter description" required></td></tr>
        <tr><td>Enter Address:</td><td><input type="text" name="address" placeholder="enter address" required></td></tr>
        <tr><td></td><td><input type="submit" name="submit" value="Submit"></td></tr>
    </table>
</form>

<form method="get">
    <input type="text" name="search" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
    <select name="sort">
        <?php foreach ($sorts as $key => $s): ?>
            <option value="<?= $key ?>" <?= $key == $sort ? "selected" : "" ?>><?= $s[0] ?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" value="Search">
</form>
<br>

<table border="1">
    <tr><th>ID</th><th>Code</th><th>Description</th><th>Address</th><th colspan="2">Action</th></tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['code']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td>
            <form action="process.php" method="post" style="margin:0" onsubmit="return confirm('Are you sure you want to delete this record?')">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="submit" name="delete" value="Delete">
            </form>
        </td>
        <td><button type="button" onclick="location.href='edit.php?id=<?= $row['id'] ?>'">Edit</button></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
