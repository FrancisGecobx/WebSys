<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h1>Login</h1>
<?php if (isset($_GET['error'])) echo "<p>Wrong username or password.</p>"; ?>
<form action="process.php" method="post">
    <table>
        <tr><td>Username:</td><td><input type="text" name="username" required></td></tr>
        <tr><td>Password:</td><td><input type="password" name="password" required></td></tr>
        <tr><td></td><td><input type="submit" name="sub_Login" value="Login"></td></tr>
    </table>
</form>
</body>
</html>
