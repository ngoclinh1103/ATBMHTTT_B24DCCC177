<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<p>You are logged in.</p>

<div class="link">
<a href="comment.php">Go to Comment Page</a>
</div>

</div>

</body>
</html>