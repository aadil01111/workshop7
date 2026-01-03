<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

if (isset($_POST['register'])) {

    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash)
            VALUES ('$student_id', '$name', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Register</h2>

<form method="POST">
    Student ID:<br>
    <input type="text" name="student_id" required><br><br>

    Full Name:<br>
    <input type="text" name="name" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <input type="submit" name="register" value="Register">
</form>
