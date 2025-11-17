<?php
session_start();

if (!isset($_SESSION["cart"])){
    $_SESSION["cart"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $item = $_POST["item"];
    $_SESSION["cart"][] = $item;
}
?>

<form method="POST">
    Add item: <input type="text" name="item">
    <button>Add to Cart</button>
</form>

<h3>Your Cart:</h3>
<ul>
    <?php
    foreach ($_SESSION["cart"] as $c) {
        echo "<li>$c</li>";
    }
    ?>
</ul>
