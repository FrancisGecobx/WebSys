<?php
session_start();
include "connect.php";

function run($conn, $sql, $types, ...$values) {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$values);
    mysqli_stmt_execute($stmt);
    return $stmt;
}

/* Login */
if (isset($_POST['sub_Login'])) {
    $stmt = run($conn, "SELECT username, password FROM users WHERE username = ?", "s", $_POST['username']);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = $user['username'];
        header("Location: index.php");
    } else {
        header("Location: login.php?error=1");
    }
    exit();
}

/* Logout */
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

/* Everything below needs a login */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

/* Add */
if (isset($_POST['submit'])) {
    run($conn, "INSERT INTO school (code, description, address) VALUES (?, ?, ?)",
        "sss", $_POST['code'], $_POST['description'], $_POST['address']);
}

/* Update */
if (isset($_POST['subEdit'])) {
    run($conn, "UPDATE school SET code = ?, description = ?, address = ? WHERE id = ?",
        "sssi", $_POST['code'], $_POST['description'], $_POST['address'], $_POST['id']);
}

/* Delete */
if (isset($_POST['delete'])) {
    run($conn, "DELETE FROM school WHERE id = ?", "i", $_POST['id']);
}

header("Location: index.php");
exit();
?>
