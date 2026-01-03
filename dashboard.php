<?php
session_start();

/* STEP 1: Check login */
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

/* STEP 2: Theme cookie */
$theme = "light";   // default theme

if (isset($_COOKIE['theme'])) {
    $theme = $_COOKIE['theme'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            background-color: <?php echo ($theme == "dark") ? "black" : "white"; ?>;
            color: <?php echo ($theme == "dark") ? "white" : "black"; ?>;
            font-family: Arial;
        }
    </style>
</head>

<body>

<h2>Welcome to Dashboard</h2>

<p>You are logged in.</p>

<a href="preference.php">Change Theme</a><br><br>

<a href="logout.php">Logout</a>

</body>
</html>
