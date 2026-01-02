<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Set default theme
$theme = $_COOKIE['theme'] ?? 'light';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + 86400*30, "/"); // 30 days
    header("Location: preference.php"); // reload page to apply theme
    exit;
}

$background = $theme === 'dark' ? '#222' : '#fff';
$color = $theme === 'dark' ? '#fff' : '#000';
?>
 <link rel="stylesheet" href="style.css">
<h2>Set Theme Preference</h2>
<form method="POST">
    <label>
        <input type="radio" name="theme" value="light" <?= $theme === 'light' ? 'checked' : '' ?>> Light
    </label>
    <label>
        <input type="radio" name="theme" value="dark" <?= $theme === 'dark' ? 'checked' : '' ?>> Dark
    </label>
    <br><br>
    <button type="submit">Save Preference</button>
</form>

<div style="margin-top:20px; padding:10px; background-color: <?= $background ?>; color: <?= $color ?>;">
    This is how your theme will look!
</div>
