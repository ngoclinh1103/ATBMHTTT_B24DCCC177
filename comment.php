<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Comment</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="comment-box">

<h2>Comment Page</h2>

<form method="GET">

<input type="text" name="msg" placeholder="Write comment">

<button type="submit">Send</button>

</form>

<hr>

<?php

if(isset($_GET['msg'])){

echo "<b>User comment:</b> ";

echo $_GET['msg'];  // LỖ HỔNG XSS

}

?>

</div>

</body>
</html>