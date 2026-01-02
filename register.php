<?php
require 'db.php'; // PDO connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($student_id && $name && $password) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO students (`student_id`, `full_name`, `password_hash`) 
                 VALUES (:student_id, :full_name, :password_hash)"
            );

            $stmt->execute([
                ':student_id' => $student_id,
                ':full_name'  => $name,
                ':password_hash' => $hashedPassword
            ]);

            // Redirect to login page after success
            header("Location: login.php");
            exit;

        } catch (PDOException $e) {
            echo "<p style='color:red;'>Registration failed: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color:red;'>All fields are required!</p>";
    }
}
?>
 <link rel="stylesheet" href="style.css">

<h2>Register</h2>
<div class="container">
<form method="POST" action="">
    Student ID: <input type="text" name="student_id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>
</div>

