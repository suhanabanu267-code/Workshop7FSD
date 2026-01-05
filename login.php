<?php
session_start();
require "dp.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT password, name FROM students WHERE student_id=?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($storedHash, $name);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $storedHash)) {
            $_SESSION["logged_in"] = true;
            $_SESSION["name"] = $name;
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Invalid login credentials!";
}
?>

<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Login</h2>
    <?php if(!empty($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="POST">
        Student ID: <input type="text" name="student_id" required>
        Password: <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p style="text-align:center;">Don't have an account? <a href="register.php">Register</a></p>
</div>
