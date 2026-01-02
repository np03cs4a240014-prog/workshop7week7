<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Read theme cookie
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$background = $theme === 'dark' ? '#222' : '#fff';
$color = $theme === 'dark' ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
    <h1>Welcome, <?= $_SESSION['student_name'] ?? 'Student' ?>!</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a> |
        <a href="preference.php">Preferences</a> |
    
    </nav>

</body>
</html>
