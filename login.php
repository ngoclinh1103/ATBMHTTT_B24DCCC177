<?php
session_start();

if(isset($_POST['username'])){
    $_SESSION['user']=$_POST['username'];

    setcookie("user_session",session_id());

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h2>Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>