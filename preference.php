<?php
if (isset($_POST['save'])) {
    $theme = $_POST['theme'];
    setcookie("theme", $theme, time() + 86400 * 30);
    header("Location: dashboard.php");
}
?>

<h2>Select Theme</h2>

<form method="POST">
    <select name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
    </select><br><br>

    <input type="submit" name="save" value="Save">
</form>
