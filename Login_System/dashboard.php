<?php
session_start();

if(!isset($_SESSION["username"])){
    header("Location: login.php");
    exit;
}
?>

<H2>WELCOME, <?php echo$_SESSION["username"];?>!</H2>
<a href="logout.php">Logout</a>

