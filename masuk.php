<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if(isset($_SESSION['username'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login">

    <h2>LOGIN ADMIN</h2>

    <form method="POST" 
    action="proses_login.php"
    autocomplete="off">

        <label>Username</label>

        <input type="text" 
        name="username" 
        class="input"
        autocomplete="off"
        required>

        <label>Password</label>

        <input type="password" 
        name="password" 
        class="input"
        autocomplete="new-password"
        required>

        <button type="submit" class="tombol">
            LOGIN
        </button>

    </form>

</div>

</body>
</html>