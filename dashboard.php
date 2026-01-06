<?php
session_start();

// Logout if logout button pressed
if(isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Protect page
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Welcome message
$message = "Welcome " . ($_SESSION['username'] ?? 'Student');

// Check theme cookie
$theme = $_COOKIE['theme'] ?? 'light';
$bgColor = ($theme === 'dark') ? '#222' : '#fff';
$textColor = ($theme === 'dark') ? '#fff' : '#000';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
</head>
<body style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>;">
    <h1><?php echo $message; ?></h1>

    
    <p>Have a great day! Remember to keep your credentials safe.</p>

    <a href="preference.php">Change Theme</a><br><br>

    <form method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>
</body>
</html>
