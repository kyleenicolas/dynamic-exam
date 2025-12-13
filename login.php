<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid login";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Login</h2>
<?php if (isset($error)) echo $error; ?>
<form method="POST">
    <input name="username" required>
    <input name="password" type="password" required>
    <button type="submit">Login</button>
</form>
    <!-- BACK TO HOME -->
    <a href="index.php" class="btn-home">Back to Home</a>

    <!-- CREATE ACCOUNT -->
    <a href="register.php" class="btn-register">Create New Account</a>
</body>
</html>
