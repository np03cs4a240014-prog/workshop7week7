<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $password = $_POST['password'];

    if ($student_id && $password) {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :student_id");
        $stmt->execute([':student_id' => $student_id]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['student_name'] = $user['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<p style='color:red;'>Invalid student ID or password</p>";
        }
    } else {
        echo "<p style='color:red;'>Please fill in all fields!</p>";
    }
}
?>

<link rel="stylesheet" href="style.css">
<h2>Login</h2>
<div class ="container">
<form method="POST" action="">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Log In</button>
</form>
</div>
