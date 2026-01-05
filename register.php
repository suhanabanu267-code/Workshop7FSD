<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "dp.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $student_id, $name, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Registration failed! Student ID might already exist.";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Register</h2>
    <?php if($error) { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="POST">
        Student ID:
        <input type="text" name="student_id" required>
        Name:
        <input type="text" name="name" required>
        Password:
        <input type="password" name="password" required>
        <button type="submit">Register</button>
    </form>
    <p style="text-align:center;">Already have an account? <a href="login.php">Login</a></p>
</div>
