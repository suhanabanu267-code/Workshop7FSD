<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST["theme"])) {
    setcookie("theme", $_POST["theme"], time() + 86400 * 30, "/");
    header("Location: dashboard.php");
    exit();
}

$theme = $_COOKIE["theme"] ?? "light";
?>

<link rel="stylesheet" href="style.css">
<body class="<?= $theme ?>">
<div class="container dashboard">
    <h2>Welcome, <?= $_SESSION["name"] ?> 🎓</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a> |
        <a href="logout.php">Logout</a>
    </nav>

    <hr><br>

    <form method="POST">
        <select name="theme">
            <option value="light" <?= $theme=="light"?"selected":"" ?>>Light Mode</option>
            <option value="dark" <?= $theme=="dark"?"selected":"" ?>>Dark Mode</option>
        </select>
        <button type="submit">Save Theme</button>
    </form>
</div>
</body>
