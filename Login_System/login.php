<?php
session_start();
$correct_user = "paul";
$correct_pass = "1234";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user === $correct_user && $pass === $correct_pass){
        $_SESSION["username"] = $user;
        header("Location: dashboard.php");
        exit;
    }
    else{
        $error = "Incorrect username or password";
    }
}
?>

<form method="POST">
    username: <input type="text" name="username"><br><br>
    password: <input type="password" name="password"><br><br>
    <button type="submit">Login</button>
</form>
<?php if(!empty($error)) echo $error;?>