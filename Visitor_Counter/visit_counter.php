<?php
session_start();

if (!isset($_SESSION["visits"])) { 
    $_SESSION["visits"] = 0;
}

$_SESSION["visits"]++;
?>
<h2>You have visited this page <?php echo $_SESSION["visits"]; ?> times.</h2>
