<?php
session_start(); 
require 'db.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        $student_id = $_POST['student_id'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id=?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();

        if (!$student) {
            echo "Register First!";
            header("Refresh:1; url=register.php");
            exit;
        }

        if (!password_verify($password, $student['password_hash'])) {
            echo "Invalid Password!";
            exit;
        }

        $_SESSION['logged_in'] = true; // fixed case
        $_SESSION['username'] = $student['full_name'];

        header("Refresh:1; url=dashboard.php");
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<body>
<form method="POST">
    Student Id: <input type="text" name="student_id" required>
    Password: <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
</body>
</html>
