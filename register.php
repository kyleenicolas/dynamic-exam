<?php
session_start();
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $_SESSION['user']=$_POST['username'];
    header('Location: index.php');
}
?>
<form method="post">
<input name="username" placeholder="Username">
<input type="password" placeholder="Password">
<button>Register</button>
</form>
