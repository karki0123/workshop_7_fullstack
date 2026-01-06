<?php
session_start();

// Protect page
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Handle theme selection
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    setcookie('theme', $_POST['theme'], time() + 86400*30, "/");
    header("Location: preference.php");
    exit;
}

$currentTheme = $_COOKIE['theme'] ?? 'light';
?>
<!DOCTYPE html>
<html>
<body>
<form method="POST">
    <select name="theme">
        <option value="light" <?php if($currentTheme=='light') echo 'selected'; ?>>Light</option>
        <option value="dark" <?php if($currentTheme=='dark') echo 'selected'; ?>>Dark</option>
    </select>
    <button type="submit">Save</button>
</form>
<a href="dashboard.php">Back</a>
</body>
</html>
